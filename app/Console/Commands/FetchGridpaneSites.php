<?php

namespace App\Console\Commands;

use App\Models\HostedSite;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchGridpaneSites extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gridpane:fetch-sites';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command fetches the sites directly from Gridpane API and updates the hosted sites table in the database.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $apiKey = config('services.gridpane.key');
        $baseUrl = config('services.gridpane.url') . '/site';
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
                $sites = $response->json()['data'];
                $meta = $response->json()['meta'];

                foreach ($sites as $site) {
                    HostedSite::updateOrCreate(
                        ['gridpane_id' => $site['id']],
                        [
                            'url' => $site['url'],
                            'is_wsod' => $site['is_wsod'],
                            'is_sso' => $site['is_sso'],
                            'is_ssl' => $site['is_ssl'],
                            'ssl_status' => $site['ssl_status'],
                            'server_id' => $site['server_id'],
                            'gridpane_user_id' => $site['user_id'],
                            'system_user_id' => $site['system_user_id'],
                            'bundle_id' => $site['bundle_id'],
                            'domain_id' => $site['domain_id'],
                            'resolved_at' => $site['resolved_at'],
                            'failover_set_at' => $site['failover_set_at'],
                            'auto_update_status' => $site['auto_update_status'],
                            'auto_update_result_link' => $site['auto_update_result_link'],
                            'multisites' => $site['multisites'],
                            'php_version' => $site['php_version'],
                            'www' => $site['www'],
                            'root' => $site['root'],
                            'waf' => $site['waf'],
                            'remote_bup' => $site['remote_bup'],
                            'local_bup' => $site['local_bup'],
                            'local_bup_threshold' => $site['local_bup_threshold'],
                            'automatic_updates' => $site['automatic_updates'],
                            'http_auth' => $site['http_auth'],
                            'dbport_open' => $site['dbport_open'],
                            'nginx_caching' => $site['nginx_caching'],
                            'subdirectory_multi_user' => $site['subdirectory_multi_user'],
                            'subdomain_multi_user' => $site['subdomain_multi_user'],
                            'sendgrid_provider' => $site['sendgrid_provider'],
                            'wp_config' => $site['wp_config'],
                            'is_debug' => $site['is_debug'],
                            'built_at' => $site['built_at'],
                            'clickjacking_protection' => $site['clickjacking_protection'],
                            'gp_ultimo' => $site['gp_ultimo'],
                            'staging_site_built_at' => $site['staging_site_built_at'],
                            'update_site_built_at' => $site['update_site_built_at'],
                            'type' => $site['type'],
                            'is_monitored' => $site['is_monitored'],
                            'monitor_status' => $site['monitor_status'],
                            'wp_vulns_found' => $site['wp_vulns_found'],
                            'pm' => $site['pm'],
                            'date_timezone' => $site['date_timezone'],
                            'max_execution_time' => $site['max_execution_time'],
                            'max_file_uploads' => $site['max_file_uploads'],
                            'max_input_time' => $site['max_input_time'],
                            'max_input_vars' => $site['max_input_vars'],
                            'memory_limit' => $site['memory_limit'],
                            'post_max_size' => $site['post_max_size'],
                            'default_socket_timeout' => $site['default_socket_timeout'],
                            'session_cookie_lifetime' => $site['session_cookie_lifetime'],
                            'session_gc_maxlifetime' => $site['session_gc_maxlifetime'],
                            'short_open_tag' => $site['short_open_tag'],
                            'upload_max_filesize' => $site['upload_max_filesize'],
                            'pm_max_children' => $site['pm_max_children'],
                            'pm_start_servers' => $site['pm_start_servers'],
                            'pm_max_spare_servers' => $site['pm_max_spare_servers'],
                            'pm_min_spare_servers' => $site['pm_min_spare_servers'],
                            'pm_max_requests' => $site['pm_max_requests'],
                            'pm_process_idle_timeout' => $site['pm_process_idle_timeout'],
                            'lsapi' => $site['lsapi'],
                            'lsapi_max_connections' => $site['lsapi_max_connections'],
                            'lsapi_children' => $site['lsapi_children'],
                            'lsapi_initial_request_timeout' => $site['lsapi_initial_request_timeout'],
                            'lsapi_retry_timeout' => $site['lsapi_retry_timeout'],
                            'lsapi_app_instances' => $site['lsapi_app_instances'],
                            'lsapi_max_reqs' => $site['lsapi_max_reqs'],
                            'lsapi_max_idle' => $site['lsapi_max_idle'],
                            'ls_page_caching' => $site['ls_page_caching'],
                            'ls_redis_object_caching' => $site['ls_redis_object_caching'],
                            'grace_period_up_to' => $site['grace_period_up_to'],
                            'php_settings_synced_at' => $site['php_settings_synced_at'],
                            'is_git_configured' => $site['is_git_configured'],
                            'is_git_full_configured' => $site['is_git_full_configured'],
                            'fortress' => $site['fortress'],
                            'fortress_was_enabled' => $site['fortress_was_enabled'],
                            'object_cache_pro' => $site['object_cache_pro'],
                            'object_cache_pro_was_enabled' => $site['object_cache_pro_was_enabled'],
                            'object_cache_pro_unlicensed' => $site['object_cache_pro_unlicensed'],
                            'ephemeral_duration' => $site['ephemeral_duration'],
                            'ephemeral_build_date' => $site['ephemeral_build_date'],
                            'site_security_settings' => $site['site_security_settings'],
                            'site_customizer' => $site['site_customizer'],
                        ]
                    );
                }

                $page++;
            } else {
                if ($response->status() == 429) {
                    $this->warn('Rate limit exceeded. Waiting for 60 seconds before retrying...');
                    sleep(60);
                } else {
                    $this->error('Failed to fetch sites from Gridpane API.');
                    Log::error('Gridpane API error: ' . $response->body());
                    break;
                }
            }
        } while ($page <= $meta['last_page']);

        $this->info('Gridpane sites fetched and stored successfully.');
    }
}
