<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use RouterOS\Client;
use RouterOS\Query;

class PingAllCustomers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'euginebill:ping-all-customers {--limit= : Number of customers to ping (default all)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'One-time mass ping sweep for all active customers to verify their WAN Config status and network reachability.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Starting Mass Ping Sweep for Customers...");
        
        $query = Customer::with('router')->where('status', 'active');
        if ($this->option('limit')) {
            $query->limit($this->option('limit'));
        }
        
        $customers = $query->get();
        if($customers->isEmpty()) {
            $this->warn("No active customers found.");
            return;
        }

        $this->info("Found " . $customers->count() . " active customers.");
        $bar = $this->output->createProgressBar($customers->count());
        $bar->start();

        $successCount = 0;
        $failCount = 0;
        $clients = []; // cache mikrotik connections
        $activeSessionsCache = [];

        foreach ($customers as $customer) {
            try {
                $router = $customer->router;
                if(!$router) {
                    $failCount++;
                    $bar->advance();
                    continue;
                }
                
                // Keep persistent mikrotik connections
                if(!isset($clients[$router->id])) {
                    $clients[$router->id] = new Client([
                        'host' => $router->host,
                        'user' => $router->username,
                        'pass' => $router->password,
                        'port' => (int) $router->port,
                    ]);
                    
                    // Pre-fetch all active PPPoE sessions for this router to avoid N+1 querying
                    $activeQuery = new Query('/ppp/active/print');
                    $activeResponse = $clients[$router->id]->query($activeQuery)->read();
                    
                    $activeSessionsCache[$router->id] = [];
                    if(is_array($activeResponse)) {
                        foreach($activeResponse as $sess) {
                            if(isset($sess['name']) && isset($sess['address'])) {
                                $activeSessionsCache[$router->id][$sess['name']] = $sess['address'];
                            }
                        }
                    }
                }
                
                if (!isset($activeSessionsCache[$router->id][$customer->pppoe_username])) {
                    // Customer doesn't have an active PPPoE session; offline.
                    $customer->update([
                        'wan_configured' => false,
                        'status' => 'inactive'
                    ]);
                    $failCount++;
                    $bar->advance();
                    continue;
                }

                $targetIp = $activeSessionsCache[$router->id][$customer->pppoe_username];
                $client = $clients[$router->id];

                // Attempt Ping
                $query = (new Query('/ping'))
                    ->equal('address', $targetIp)
                    ->equal('count', '3')
                    ->equal('interval', '200ms');
                
                $response = $client->query($query)->read();
                
                $isOnline = false;
                if (is_array($response)) {
                    foreach ($response as $res) {
                        if (isset($res['received']) && (int)$res['received'] > 0) {
                            $isOnline = true;
                            break;
                        }
                    }
                }

                if ($isOnline) {
                    $customer->update([
                        'wan_configured' => true,
                        'status' => 'active'
                    ]);
                    $successCount++;
                } else {
                    $customer->update([
                        'wan_configured' => false,
                        'status' => 'inactive'
                    ]);
                    $failCount++;
                }

            } catch (\Exception $e) {
                // Connection or API failure
                $customer->update([
                    'wan_configured' => false,
                    'status' => 'inactive'
                ]);
                $failCount++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Mass Ping Complete.");
        $this->info("✅ Online & Configured: $successCount");
        $this->error("❌ Offline or Unreachable: $failCount");
    }
}
