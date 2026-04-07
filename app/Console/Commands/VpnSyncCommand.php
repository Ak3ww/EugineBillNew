<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\VpnService;

class VpnSyncCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vpn:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Force synchronization of VPN chap-secrets from all system routers';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(VpnService $vpnService)
    {
        $this->info('🚀 Initiating Aggressive VPN Secrets Sync (v24.59 - LATEST)...');
        
        try {
            $vpnService->syncVpnSecrets();
            $this->info('✅ SUCCESS: chap-secrets has been rewritten.');
            return 0;
        } catch (\Exception $e) {
            $this->error('❌ FAILED: ' . $e->getMessage());
            return 1;
        }
    }
}
