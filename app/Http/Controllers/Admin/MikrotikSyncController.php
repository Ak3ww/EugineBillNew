<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MikrotikService;
use App\Models\Customer;
use App\Models\Package;
use App\Models\Router;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class MikrotikSyncController extends Controller
{
    protected $mikrotik;

    public function __construct(MikrotikService $mikrotik)
    {
        $this->mikrotik = $mikrotik;
    }

    /**
     * Main sync dashboard
     */
    public function index(Request $request)
    {
        set_time_limit(60);

        if ($request->isMethod('get')) {
            $request->session()->forget(['sync_report', 'sync_type']);
        }

        $baseData = $this->getSyncBaseData($request->input('router_id'));

        if (!$baseData['connected'] || !$baseData['router']) {
            return view('admin.mikrotik.sync.index', array_merge($baseData, [
                'connected'        => false,
                'error'            => $baseData['router'] ? 'Gagal terhubung ke Mikrotik. Silakan cek IP/Username/Password.' : 'Tidak ada router yang dipilih atau ditemukan.',
                'routerName'       => $baseData['router']?->name ?? 'NAS_OFFLINE',
                'localDataCount'   => $baseData['stats']['local_customers'] ?? 0,
                'routerDataCount'  => 0,
                'syncedCount'      => 0,
            ]));
        }

        return view('admin.mikrotik.sync.index', array_merge($baseData, [
            'routerName'      => $baseData['router']->name,
            'localDataCount'  => $baseData['stats']['local_customers'],
            'routerDataCount' => $baseData['stats']['pppoe_secrets'] + $baseData['stats']['hotspot_users'],
            'syncedCount'     => Customer::where('router_id', $baseData['selectedRouterId'])
                                    ->where(function($q) {
                                        $q->whereNotNull('pppoe_username')->orWhereNotNull('username');
                                    })->count(),
        ]));
    }

    /**
     * Show PPPoE Profiles sync page
     */
    public function profiles(Request $request)
    {
        set_time_limit(120);
        $routerId = $request->input('router_id');
        $baseData = $this->getSyncBaseData($routerId);
        
        if (!$baseData['connected']) {
            return redirect()->route('admin.mikrotik.sync.index', ['router_id' => $routerId])
                ->with('error', 'Tidak dapat terhubung ke Mikrotik');
        }

        $mikrotikProfiles = $this->mikrotik->getPPPoEProfiles();
        $localPackages = Package::all();

        // Check which profiles are already mapped
        foreach ($mikrotikProfiles as &$profile) {
            $mapped = Package::where('pppoe_profile', $profile['name'])
                ->orWhere('mikrotik_profile', $profile['name'])
                ->first();
            $profile['mapped_to'] = $mapped ? $mapped->name : null;
            $profile['mapped_package_id'] = $mapped ? $mapped->id : null;
            
            // Parse rate limit
            $speeds = $this->mikrotik->parseRateLimit($profile['rate_limit']);
            $profile['speed_mbps'] = max($speeds['upload'], $speeds['download']);
        }

        return view('admin.mikrotik.sync.profiles', array_merge($baseData, [
            'mikrotikProfiles' => $mikrotikProfiles,
            'localPackages' => $localPackages,
            'router_id' => $baseData['selectedRouterId'],
        ]));
    }

    /**
     * Sync profiles to packages
     */
    public function syncProfiles(Request $request)
    {
        // BUGFIX: Set router dulu biar getPPPoEProfiles() tidak ambil dari NAS yang salah
        $routerId = $request->input('router_id');
        $router = \App\Models\Router::find($routerId);
        if ($router) $this->mikrotik->setRouter($router);

        $mappings = $request->input('mappings', []);
        $createNew = $request->input('create_new', []);
        $prices = $request->input('prices', []);

        $synced = 0;
        $created = 0;

        DB::beginTransaction();
        try {
            // Update existing package mappings
            foreach ($mappings as $profileName => $packageId) {
                if (!empty($packageId)) {
                    Package::where('id', $packageId)->update([
                        'pppoe_profile' => $profileName,
                        'mikrotik_profile' => $profileName,
                    ]);
                    $synced++;
                }
            }

            // Create new packages from profiles
            $mikrotikProfiles = collect($this->mikrotik->getPPPoEProfiles())
                ->keyBy('name');

            foreach ($createNew as $profileName) {
                $profile = $mikrotikProfiles->get($profileName);
                if ($profile) {
                    $speeds = $this->mikrotik->parseRateLimit($profile['rate_limit']);
                    $speedMbps = max($speeds['upload'], $speeds['download']);
                    
                    Package::create([
                        'name' => $profileName,
                        'speed' => $speedMbps > 0 ? $speedMbps . ' Mbps' : 'Unlimited',
                        'pppoe_profile' => $profileName,
                        'mikrotik_profile' => $profileName,
                        'price' => $prices[$profileName] ?? 0,
                        'is_active' => true,
                        'description' => 'Imported from Mikrotik',
                    ]);
                    $created++;
                }
            }

            DB::commit();

            // BUGFIX: Kirim router_id kembali agar user tetap di NAS yang benar!
            return redirect()->route('admin.mikrotik.sync.profiles', ['router_id' => $routerId])
                ->with('success', "Sukses! {$synced} profile tersinkronisasi dan {$created} paket baru terbuat. Lanjut ke Tahap 2.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Profile sync failed: ' . $e->getMessage());
            return back()->with('error', 'Gagal sync profile: ' . $e->getMessage());
        }
    }


    /**
     * Preview PPPoE Secrets for import
     */
    public function previewSecrets(Request $request)
    {
        set_time_limit(120);
        $routerId = $request->input('router_id');
        $baseData = $this->getSyncBaseData($routerId);

        if (!$baseData['connected']) {
            return redirect()->route('admin.mikrotik.sync.index', ['router_id' => $routerId])
                ->with('error', 'Tidak dapat terhubung ke Mikrotik');
        }

        $secrets = $this->mikrotik->getPPPoESecrets();
        $localPackages = Package::all()->keyBy('pppoe_profile');
        
        // Get existing PPPoE usernames and general UIDs
        $existingUsernames = Customer::whereNotNull('pppoe_username')
            ->pluck('pppoe_username')
            ->toArray();

        // Process secrets
        $toImport = [];
        $existing = [];

        foreach ($secrets as $secret) {
            // Skip non-pppoe services
            if ($secret['service'] !== 'pppoe' && $secret['service'] !== 'any') {
                continue;
            }

            // Detect if this secret name exactly matches an existing PPPoE username in DB
            $isExactDbMatch = in_array($secret['name'], $existingUsernames);

            $secret['exists'] = $isExactDbMatch;
            $secret['package'] = $localPackages->get($secret['profile']);
            
            if ($secret['exists']) {
                $existing[] = $secret;
            } else {
                $toImport[] = $secret;
            }
        }

        return view('admin.mikrotik.sync.secrets', array_merge($baseData, [
            'toImport' => $toImport,
            'existing' => $existing,
            'localPackages' => Package::all(),
            'totalSecrets' => count($secrets),
            'router_id' => $baseData['selectedRouterId'],
        ]));
    }

    /**
     * Import PPPoE Secrets as Customers
     */
    public function importSecrets(Request $request)
    {
        set_time_limit(60);
        $router = \App\Models\Router::find($request->input('router_id'));
        if ($router) $this->mikrotik->setRouter($router);
        
        $selectedSecrets = $request->input('secrets', []);
        $defaultPackageId = $request->input('default_package_id');
        $skipExisting = $request->input('skip_existing', true);

        if (empty($selectedSecrets)) {
            return back()->with('error', 'Tidak ada secret yang dipilih');
        }

        // KRUSIAL: Jangan re-fetch dari Mikrotik! Gunakan data yang sudah di-POST dari form preview.
        // Ini memotong 30+ detik waktu fetch API Mikrotik saat import!
        $secretsData = $request->input('secrets_data', []); // [{name, password, profile, comment, remote_address}]
        
        // Fallback: kalau tidak ada data di POST, fetch dari Mikrotik (untuk backward compat)
        if (empty($secretsData)) {
            $secrets = collect($this->mikrotik->getPPPoESecrets())->keyBy('name');
        } else {
            $secrets = collect($secretsData)->keyBy('name');
        }
        
        $localPackages = Package::all()->keyBy('pppoe_profile');
        $existingUsernames = Customer::whereNotNull('pppoe_username')
            ->pluck('pppoe_username')
            ->toArray();

        $imported = 0;
        $skipped = 0;
        $errors = [];
        $syncReport = [];

        DB::beginTransaction();
        $radius = new \App\Services\RadiusService();
        $radRows   = [];
        $radGroups = [];

        // PRE-GENERATE semua UID sebelum loop (1 query saja, bukan 194x!)
        $prefix = sysPrefix();
        $existingUidNumbers = Customer::where('username', 'LIKE', $prefix . '-%')
            ->pluck('username')
            ->map(fn($u) => (int) explode('-', $u)[1] ?? 0)
            ->sort()->values()->toArray();
        $nextUidNumber = 1;
        $uidCounter = function() use (&$nextUidNumber, &$existingUidNumbers, $prefix) {
            while (in_array($nextUidNumber, $existingUidNumbers)) $nextUidNumber++;
            $uid = $prefix . '-' . str_pad($nextUidNumber, 4, '0', STR_PAD_LEFT);
            $existingUidNumbers[] = $nextUidNumber; // mark as used
            $nextUidNumber++;
            return $uid;
        };

        try {
            Log::info("SYNC_HUB: Starting PPPoE secret import. Selected: " . count($selectedSecrets));

            foreach ($selectedSecrets as $secretName) {
                $secret = $secrets->get($secretName);
                
                if (!$secret) {
                    Log::warning("SYNC_HUB: Secret '{$secretName}' not found in re-fetched/POST data list.");
                    continue;
                }

                // Skip if exists
                if ($skipExisting && in_array($secret['name'], $existingUsernames)) {
                    Log::info("SYNC_HUB: Skipping '{$secret['name']}' - Already exists in database.");
                    $skipped++;
                    continue;
                }

                // Find package by profile
                $package = $localPackages->get($secret['profile']);
                $packageId = $package ? $package->id : $defaultPackageId;

                // 1. Ekstraksi Comment & Data dari Bulk Request (Tanpa panggil API per-user)
                $actualComment = $secret['comment'] ?? '';
                
                // Parse name from comment or fallback to username
                $customerName = $this->parseCustomerName($actualComment, $secret['name']);

                // 2. Generate UID menggunakan counter pre-generated (TANPA query DB per user!)
                $uid = $uidCounter();
                $stanUser = $secret['name'];

                // 3. Create customer
                $customer = Customer::updateOrCreate(
                    ['pppoe_username' => $stanUser], // Cari berdasarkan pppoe_username lama/asli
                    [
                        'username' => $uid, // UID disimpan sebagai ID pencarian billing/payment gateway
                        'pppoe_password' => $secret['password'],
                        'name' => $customerName,
                        'package_id' => $packageId,
                        'router_id' => $router->id ?? null,
                        'static_ip' => $secret['remote-address'] ?? null,
                        'status' => $secret['disabled'] ? 'suspended' : 'active',
                        'join_date' => now(),
                    ]
                );

                // 4. Stamping & Isolir Lokal (Tato Fallback ke NAS)
                try {
                    $nasLabel = $router ? $router->name : 'Unknown NAS';
                    
                    // Bersihkan tag lama jika ada (bekas import dev-wipe sebelumnya)
                    $cleanComment = preg_replace('/\[UID:\s*.*?\]/', '', $actualComment);
                    $cleanComment = preg_replace('/\[NAS:\s*.*?\]/', '', $cleanComment);
                    $cleanComment = str_replace('[RADIUS-FALLBACK]', '', $cleanComment);
                    $cleanComment = trim($cleanComment);

                    $newComment = trim($cleanComment . " [UID: {$uid}] [NAS: {$nasLabel}] [RADIUS-FALLBACK]");
                    
                    // Jangan hit API berulang kali, simpan command-nya untuk eksekusi massal
                    $mikrotikCommands[] = "/ppp/secret set [find name=\"{$stanUser}\"] comment=\"{$newComment}\" disabled=yes;";

                    $syncReport[] = [
                        'old_username' => $secret['name'],
                        'new_uid' => $uid . ' (Legacy PPPoE: ' . $stanUser . ')',
                        'remote_address' => $secret['remote-address'] ?? '-',
                        'customer_name' => $customerName,
                    ];
                } catch (\Exception $e) {
                    Log::warning("Suntik Balik Comment (Tagging) ke NAS gagal: " . $e->getMessage());
                }
                // 4. Kumpulkan untuk RADIUS bulk-insert (tidak insert 1-1 biar cepat!)
                // 4. Kumpulkan untuk RADIUS bulk-insert (tidak insert 1-1 biar cepat!)
                $radRows[] = [
                    'username'  => $stanUser,
                    'attribute' => 'Cleartext-Password',
                    'op'        => ':=',
                    'value'     => $secret['password'],
                ];
                $radGroups[] = [
                    'username'  => $stanUser,
                    'groupname' => $package?->pppoe_profile ?? 'default',
                    'priority'  => 1,
                ];
                
                if (!empty($secret['remote-address'])) {
                    $radReplies[] = [
                        'username'  => $stanUser,
                        'attribute' => 'Framed-IP-Address',
                        'op'        => ':=',
                        'value'     => $secret['remote-address'],
                    ];
                }

                $imported++;
                Log::info("SYNC_HUB: Successfully imported '{$stanUser}' as UID '{$uid}'");
            }

            // 5. RADIUS BULK INSERT (1 Query saja, bukan 194×3 query!)
            if ($radius->isEnabled() && !empty($radRows)) {
                try {
                    // Hapus user lama dulu secara bulk
                    $usernames = collect($radRows)->pluck('username')->toArray();
                    DB::connection('radius')->table('radcheck')->whereIn('username', $usernames)->delete();
                    DB::connection('radius')->table('radusergroup')->whereIn('username', $usernames)->delete();
                    DB::connection('radius')->table('radreply')->where('attribute', 'Framed-IP-Address')->whereIn('username', $usernames)->delete();

                    // Insert baru secara massal
                    DB::connection('radius')->table('radcheck')->insert($radRows);
                    DB::connection('radius')->table('radusergroup')->insert($radGroups);
                    if (!empty($radReplies)) {
                        DB::connection('radius')->table('radreply')->insert($radReplies);
                    }
                } catch (\Exception $e) {
                    Log::warning('RADIUS bulk insert gagal: ' . $e->getMessage());
                }
            }

            // NOTE: Mikrotik batch script (disable/tag secrets) & RADIUS/Netwatch config
            // dijalankan TERPISAH via /fix-mikrotik route agar import tidak timeout.
            // Ini mengikuti pola BillingRadius: Import = Pure DB operation.

            DB::commit();

            $message = "Berhasil import {$imported} customer";
            if ($skipped > 0) {
                $message .= ", {$skipped} dilewati (sudah ada)";
            }

            if (!empty($syncReport)) {
                $request->session()->flash('sync_report', $syncReport);
                $request->session()->flash('sync_type', 'PPPoE');
            }

            return redirect()->route('admin.mikrotik.sync.index', ['router_id' => $router->id])
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Secret import failed: ' . $e->getMessage());
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * Preview Hotspot Users for import
     */
    public function previewHotspot(Request $request)
    {
        set_time_limit(120);
        $routerId = $request->input('router_id');
        $baseData = $this->getSyncBaseData($routerId);

        if (!$baseData['connected']) {
            return redirect()->route('admin.mikrotik.sync.index', ['router_id' => $routerId])
                ->with('error', 'Tidak dapat terhubung ke Mikrotik');
        }

        $users = $this->mikrotik->getHotspotUsers();
        $localPackages = Package::all()->keyBy('hotspot_profile');
        
        // Get existing usernames
        $existingUsernames = Customer::whereNotNull('username')
            ->pluck('username')
            ->toArray();
        
        // Process Hotspot users
        $toImport = [];
        $existing = [];

        foreach ($users as $user) {
            // Detect if this user is already migrated because it has our UID tag
            $hasMigratedTag = isset($user['comment']) && strpos($user['comment'], '[UID:') !== false;

            // Detect if this user exactly matches an existing username in DB
            $isExactDbMatch = in_array($user['name'], $existingUsernames);

            $user['exists'] = $hasMigratedTag || $isExactDbMatch;
            $user['package'] = $localPackages->get($user['profile']);
            
            if ($user['exists']) {
                $existing[] = $user;
            } else {
                $toImport[] = $user;
            }
        }

        return view('admin.mikrotik.sync.hotspot', array_merge($baseData, [
            'toImport' => $toImport,
            'existing' => $existing,
            'localPackages' => Package::all(),
            'totalSecrets' => count($users),
            'router_id' => $baseData['selectedRouterId'],
        ]));
    }

    /**
     * Import Hotspot Users as Customers
     */
    public function importHotspot(Request $request)
    {
        set_time_limit(180);
        $router = \App\Models\Router::find($request->input('router_id'));
        if ($router) $this->mikrotik->setRouter($router);

        $selectedUsers = $request->input('users', []);
        $defaultPackageId = $request->input('default_package_id');
        $skipExisting = $request->input('skip_existing', true);

        if (empty($selectedUsers)) {
            return back()->with('error', 'Tidak ada user yang dipilih');
        }

        // PERSISTENCE LAYER: Prioritize POSTed data from preview
        $usersData = $request->input('users_data', []);
        
        if (empty($usersData)) {
            $users = collect($this->mikrotik->getHotspotUsers())->keyBy('name');
        } else {
            $users = collect($usersData)->keyBy('name');
        }
        
        $localPackages = Package::all()->keyBy('hotspot_profile');
        $existingUsernames = Customer::pluck('username')->toArray();

        $imported = 0;
        $skipped = 0;
        $syncReport = [];

        DB::beginTransaction();
        try {
            Log::info("SYNC_HUB: Starting Hotspot user import. Selected: " . count($selectedUsers));

            foreach ($selectedUsers as $userName) {
                $user = $users->get($userName);
                if (!$user) {
                    Log::warning("SYNC_HUB: Hotspot user '{$userName}' not found in re-fetched/POST data list.");
                    continue;
                }

                if ($skipExisting && in_array($user['name'], $existingUsernames)) {
                    Log::info("SYNC_HUB: Skipping Hotspot '{$user['name']}' - Already exists in database.");
                    $skipped++;
                    continue;
                }

                $package = $localPackages->get($user['profile']);
                $packageId = $package ? $package->id : $defaultPackageId;

                // 1. Ekstraksi Comment Individu secara Eksklusif! 
                $realUser = $this->mikrotik->getSingleHotspotUser($user['name']);
                $actualComment = $realUser ? ($realUser['comment'] ?? '') : '';

                // Parse name from comment or fallback to username
                $customerName = $this->parseCustomerName($actualComment, $user['name']);

                // 2. Generate E2E UID using Zero-Hole Sequence
                $uid = generateCustomerUid();
                $stanUser = $user['name']; // Tetap gunakan username Hotspot asli (Legacy)!

                // 3. Create customer
                Customer::updateOrCreate(
                    ['username' => $uid], // UID murni untuk billing
                    [
                        'pppoe_username' => null,
                        'hotspot_username' => $stanUser, // Simpan username Hotspot asli (Legacy)
                        'pppoe_password' => $user['password'], // as hotspot password if needed later
                        'name' => $customerName,
                        'package_id' => $packageId,
                        'router_id' => $router->id ?? null,
                        'mac_address' => $user['mac_address'] ?? null,
                        'status' => $user['disabled'] ? 'suspended' : 'active',
                        'join_date' => now(),
                    ]
                );
                
                
                // 4. Stamping & Isolir Lokal (Tato Fallback ke NAS)
                try {
                    $nasLabel = $router ? $router->name : 'Unknown NAS';
                    $newComment = trim($actualComment . " [UID: {$uid}] [NAS: {$nasLabel}] [RADIUS-FALLBACK]");

                    $this->mikrotik->updateHotspotUser($stanUser, [
                        'comment' => $newComment,
                        'disabled' => true // WAJIB MATI agar RADIUS nyala! Kalo RADIUS mati, Script Netwatch akan menghidupkannya!
                    ]);

                    $syncReport[] = [
                        'old_username' => $user['name'],
                        'new_uid' => $uid . ' (Legacy Hotspot: ' . $stanUser . ')',
                        'remote_address' => $user['address'] ?? '-',
                        'customer_name' => $customerName,
                    ];
                } catch (\Exception $e) {
                    Log::warning("Suntik Balik Comment (Tagging) Hotspot NAS gagal: " . $e->getMessage());
                }
                $imported++;
                Log::info("SYNC_HUB: Successfully imported Hotspot '{$stanUser}' as UID '{$uid}'");
            }

            // AUTO DEPLOY NETWATCH (Siluman) selagi import
            try {
                // IP Public Server RADIUS Bapak saat ini
                $this->mikrotik->deployNetwatchFallback('10.10.10.2');
            } catch (\Exception $e) {
                Log::warning("Gagal auto-deploy netwatch saat import Hotspot: " . $e->getMessage());
            }

            DB::commit();

            $message = "Berhasil import {$imported} customer hotspot";
            if ($skipped > 0) {
                $message .= ", {$skipped} dilewati (sudah ada)";
            }

            if (!empty($syncReport)) {
                $request->session()->flash('sync_report', $syncReport);
                $request->session()->flash('sync_type', 'Hotspot');
            }

            return redirect()->route('admin.mikrotik.sync.index', ['router_id' => $router->id])
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Hotspot import failed: ' . $e->getMessage());
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * Parse customer name from comment or username
     */
    private function parseCustomerName($comment, $username)
    {
        // Bersihkan dari tag sistem [UID:...] jika ada (menjamin kebersihan)
        $comment = trim(preg_replace('/\[.*?\]/', '', $comment ?? ''));

        if (!empty($comment)) {
            // METODE 1: Analisa format "Pelanggan - Nama" atau "Sesuatu - Nama"
            if (strpos($comment, '-') !== false) {
                $parts = explode('-', $comment);
                
                // Skenario A: Nama ada di bagian TERAKHIR ("12345 - Budi Susanto")
                $nameCandidate = trim(end($parts));
                $lowerCandidate = strtolower($nameCandidate);
                
                // Pastikan bukan kode paket (mbps) atau murni angka
                $isValidName = preg_match('/[A-Za-z]/', $nameCandidate) 
                               && strlen($nameCandidate) > 2
                               && strpos($lowerCandidate, 'mbps') === false
                               && strpos($lowerCandidate, 'paket') === false;
                
                if ($isValidName) {
                    return ucwords(strtolower($nameCandidate));
                }

                // Skenario B: Nama ada di bagian PERTAMA ("Budi Susanto - Paket 1")
                $nameCandidate = trim($parts[0]);
                $lowerCandidate = strtolower($nameCandidate);
                $isValidName = preg_match('/[A-Za-z]/', $nameCandidate) 
                               && strlen($nameCandidate) > 2
                               && strpos($lowerCandidate, 'mbps') === false
                               && strpos($lowerCandidate, 'paket') === false;

                if ($isValidName) {
                    return ucwords(strtolower($nameCandidate));
                }
            }

            // METODE 2: Bila tidak ada simbol "-", anggap full text sebagai nama ("Budi Susanto")
            // Asalkan tidak mengandung kata khusus seperti mbps
            if (strpos(strtolower($comment), 'mbps') === false) {
                $cleanName = trim(preg_replace('/[^A-Za-z\s]/', ' ', $comment));
                $cleanName = preg_replace('/\s+/', ' ', $cleanName); // Hapus spasi ganda
                if (strlen($cleanName) > 2) {
                    return ucwords(strtolower($cleanName));
                }
            }
        }

        // METODE 3: Fallback pakai Username (Bila comment kosong / gagal dianalisa / isinya aneh)
        $name = str_replace(['pppoe-', 'ppp-', '_', '-', '.'], [' ', ' ', ' ', ' ', ' '], $username);
        // Hapus deretan angka di akhir nama (contoh: mulyono123 -> mulyono)
        $name = preg_replace('/[0-9]+$/', '', $name);
        $name = trim($name);
        
        return ucwords(strtolower($name)) ?: $username;
    }

    /**
     * Generate HTML PDF Report Page
     */
    public function reportSecrets(Request $request)
    {
        $reportData = json_decode($request->input('report_data'), true);
        $syncType = $request->input('sync_type', 'PPPoE');

        if (!$reportData) {
            return abort(400, "Format data laporan tidak valid.");
        }

        return view('admin.mikrotik.sync.report', [
            'reportData' => $reportData,
            'syncType' => $syncType,
            'date' => now()->format('d M Y, H:i')
        ]);
    }

    /**
     * "Finalisasi NAS" – Step 4 overview:
     */
    public function finalize(Request $request)
    {
        set_time_limit(120);
        $routerId = $request->input('router_id');
        $baseData = $this->getSyncBaseData($routerId);

        if (!$baseData['connected']) {
            return redirect()->route('admin.mikrotik.sync.index', ['router_id' => $routerId])
                ->with('error', 'Tidak dapat terhubung ke Mikrotik');
        }

        return view('admin.mikrotik.sync.finalize', array_merge($baseData, [
            'router_id' => $baseData['selectedRouterId'],
        ]));
    }

    /**
     * "Finalisasi NAS" – Step 4 final:
     * 1. PPP AAA use-radius + interim-update
     * 2. Deploy Netwatch Fallback
     * 3. Tag+Disable semua imported secrets (via RouterOS Scheduler – fire & forget)
     */
    public function deployNetwatch(Request $request)
    {
        $router = \App\Models\Router::findOrFail($request->input('router_id'));
        $this->mikrotik->setRouter($router);

        if (!$this->mikrotik->isConnected()) {
            return back()->with('error', 'Gagal terhubung ke ' . $router->name . ' untuk finalisasi.');
        }

        $client = $this->mikrotik->getClient();
        $done = [];
        $warn = [];

        // 1. PPP AAA
        try {
            $q = new \RouterOS\Query('/ppp/aaa/set');
            $q->equal('use-radius', 'yes');
            $q->equal('interim-update', '2m');
            $client->query($q)->read();
            $done[] = 'PPP AAA: use-radius=yes, interim-update=2m';
        } catch (\Exception $e) {
            $warn[] = 'PPP AAA: ' . $e->getMessage();
        }

        // 2. Netwatch Fallback & RADIUS Deployment
        try {
            // Standar Baru: Prioritaskan IP VPN EugineBill
            $radiusIp = '192.168.100.1';
            
            // 2.A. Daftarkan NAS ke database RADIUS (Penting agar Auth Jalan!)
            $radiusService = new \App\Services\RadiusService();
            if ($radiusService->isEnabled()) {
                $radiusService->registerNas($router->host, $router->name, 'admin');
                
                // Restart Radius agar mengenali NAS baru
                shell_exec('docker restart euginebill-radius 2>&1');
                $done[] = 'NAS terdaftar di RADIUS DB';
            }

            // 2.B. Tanam IP di Mikrotik
            $this->mikrotik->configureRadius($radiusIp, 'admin');

            if ($this->mikrotik->deployNetwatchFallback($radiusIp)) {
                $done[] = 'Policy RADIUS & Netwatch aktif via VPN (target: ' . $radiusIp . ')';
            }
        } catch (\Exception $e) {
            $warn[] = 'RADIUS/Netwatch: ' . $e->getMessage();
        }

        // 3. Tag secrets via Direct API Loop (Aman dari Syntax Error RouterOS)
        $customers = \App\Models\Customer::where('router_id', $router->id)
            ->whereNotNull('pppoe_username')
            ->get(['pppoe_username', 'username']);

        if ($customers->isNotEmpty()) {
            $successCount = 0;
            $nasLabel = $router->name ?? 'NAS';

            foreach ($customers as $c) {
                try {
                    // Cek comment aslinya secara Live
                    $qPrint = new \RouterOS\Query('/ppp/secret/print');
                    $qPrint->where('name', $c->pppoe_username);
                    $sec = $client->query($qPrint)->read();
                    
                    $currentComment = trim($sec[0]['comment'] ?? '');
                    
                    // Bersihkan kalau sudah pernah ada tag EugineBill biar tidak double
                    $cleanComment = preg_replace('/\[UID:.*?\].*?\[RADIUS-FALLBACK\]/', '', $currentComment);
                    $cleanComment = preg_replace('/\[NAS:.*?\]/', '', $cleanComment);
                    $cleanComment = str_replace('[RADIUS-FALLBACK]', '', $cleanComment);
                    $cleanComment = trim($cleanComment);
                    
                    // Gabung dengan tag (Aman dari Syntax error karena dihitung di PHP)
                    $newComment = $cleanComment . (empty($cleanComment) ? '' : ' ') . "[UID: {$c->username}] [NAS: {$nasLabel}] [RADIUS-FALLBACK]";

                    $q = new \RouterOS\Query('/ppp/secret/set');
                    $q->equal('numbers', $c->pppoe_username);
                    $q->equal('comment', $newComment);
                    $q->equal('disabled', 'yes'); // Tetap coba disable individual
                    $client->query($q)->read();
                    $successCount++;
                } catch (\Exception $e) {
                    // Lanjut kalau ada yang gagal 1
                }
            }
            
            // 4. AKAL-AKALAN: Sapu Bersih (Disable) massal via Native Script agar tidak ada yang terlewat!
            try {
                $scriptName = 'euginebill_mass_disable_' . time();
                $scriptBody = "/ppp/secret disable [find comment~\"UID\"];";
                
                $qAdd = new \RouterOS\Query('/system/script/add');
                $qAdd->equal('name', $scriptName);
                $qAdd->equal('source', $scriptBody);
                $client->query($qAdd)->read();
                
                $qRun = new \RouterOS\Query('/system/script/run');
                $qRun->equal('numbers', $scriptName);
                $client->query($qRun)->read();
                
                $qDel = new \RouterOS\Query('/system/script/remove');
                $qDel->equal('numbers', $scriptName);
                $client->query($qDel)->read();
                
            } catch (\Exception $e) {}

            $done[] = 'Berhasil Tag & Disable ' . $successCount . ' Local Secrets (Direct API + Sapu Bersih!)';
        }

        $summary = implode(' | ', $done);
        if (!empty($warn)) $summary .= ' ⚠️ ' . implode(', ', $warn);

        $request->session()->put('finalized_' . $router->id, true);

        return back()->with('success', '✅ Finalisasi NAS "' . $router->name . '" selesai! ' . $summary);
    }
    /**
     * Get base data for migration wizard (Sidebar)
     */
    private function getSyncBaseData($routerId = null)
    {
        $routers = Router::all();
        $selectedRouterId = $routerId ?? $routers->first()?->id;
        $router = Router::find($selectedRouterId);

        if ($router) {
            $this->mikrotik->setRouter($router);
        }

        $connected = $router && $this->mikrotik->isConnected();
        
        // Lightweight status check
        $localCustomers = Customer::where('router_id', $selectedRouterId)->count();
        $localPackages  = Package::count();
        $finalized      = session('finalized_' . $selectedRouterId, false);

        $step1Done = $localPackages > 0;
        $step2Done = $localCustomers > 0;

        $progress = 0;
        if ($step1Done) $progress += 33;
        if ($step2Done) $progress += 33;
        if ($finalized) $progress = 100;

        return [
            'router'           => $router,
            'routers'          => $routers,
            'selectedRouterId' => $selectedRouterId,
            'connected'        => $connected,
            'step1Done'        => $step1Done,
            'step2Done'        => $step2Done,
            'finalized'        => $finalized,
            'progress'         => $progress,
            'stats'            => [
                'pppoe_secrets'    => $connected ? $this->mikrotik->countPPPoESecrets() : 0,
                'pppoe_profiles'   => $connected ? $this->mikrotik->countPPPoEProfiles() : 0,
                'hotspot_users'    => $connected ? $this->mikrotik->countHotspotUsers() : 0,
                'hotspot_profiles' => $connected ? $this->mikrotik->countHotspotProfiles() : 0,
                'local_customers'  => Customer::where('router_id', $selectedRouterId)->count(),
                'local_packages'   => Package::count(),
            ],
        ];
    }
}

