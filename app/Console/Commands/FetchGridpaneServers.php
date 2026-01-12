<?php

namespace App\Console\Commands;

use App\Models\Server;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchGridpaneServers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gridpane:fetch-servers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command fetches the servers directly from Gridpane API and updates the servers table in the database.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $apiKey = config('services.gridpane.key');
        $baseUrl = config('services.gridpane.url') . '/server';
        $perPage = 20;
        $page = 1;

        do {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->get($baseUrl, [
                'per_page' => $perPage,
                'page' => $page,
            ]);

            if ($response->successful()) {
                $servers = $response->json()['data'];
                $meta = $response->json()['meta'];

                foreach ($servers as $server) {
                    Server::updateOrCreate(
                        ['gridpane_id' => $server['id']],
                        [
                            'label' => $server['label'],
                            'ip' => $server['ip'],
                            'region' => $server['region'],
                            'sub_id' => $server['sub_id'],
                            'subdomain' => $server['subdomain'],
                            'database' => $server['database'],
                            'webserver' => $server['webserver'],
                            'os_version' => $server['os_version'],
                            'status' => $server['status'],
                            'cpu' => $server['cpu'],
                            'ram' => $server['ram'],
                            'region_label' => $server['region_label'],
                            'user_id' => $server['user_id'],
                            'provider_id' => $server['provider_id'],
                            'failover_id' => $server['failover_id'],
                            'high_availability_sync_interval' => $server['high_availability_sync_interval'],
                            'high_availability_synced_at' => $server['high_avaibility_synced_at'],
                            'high_availability_sync_status' => $server['high_avaibility_sync_status'],
                            'temp_pass' => $server['temp_pass'],
                            'callback_token' => $server['callback_token'],
                            'is_wsod' => $server['is_wsod'],
                            'record_id' => $server['record_id'],
                            'uuid' => $server['uuid'],
                            'us_enabled' => $server['us_enabled'],
                            'us_frequency' => $server['us_frequency'],
                            'is_mysql_slow_query_log' => $server['is_mysql_slow_query_log'],
                            'mysql_long_query_time' => $server['mysql_long_query_time'],
                            'is_mysql_restarted_after_changing_params' => $server['is_mysql_restarted_after_changing_params'],
                            'is_health_check_running' => $server['is_health_check_running'],
                            'is_paired' => $server['is_paired'],
                            'is_preemptive_support_on' => $server['is_preemptive_support_on'],
                            'is_multisite_preemptive_support_on' => $server['is_multisite_preemptive_support_on'],
                            'server_key' => $server['server_key'],
                            'update_backups' => $server['update_backups'],
                            'beta_server' => $server['beta_server'],
                        ]
                    );
                }

                $page++;
            } else {
                if ($response->status() == 429) {
                    $this->warn('Rate limit exceeded. Waiting for 60 seconds before retrying...');
                    sleep(60);
                } else {
                    $this->error('Failed to fetch servers from Gridpane API.');
                    Log::error('Gridpane API error: ' . $response->body());
                    break;
                }
            }
        } while ($page <= $meta['last_page']);

        $this->info('Gridpane servers fetched and stored successfully.');
    }
}
