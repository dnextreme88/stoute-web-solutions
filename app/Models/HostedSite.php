<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HostedSite extends Model
{
    protected $fillable = [
        'id',
        'url',
        'is_wsod',
        'is_sso',
        'is_ssl',
        'ssl_status',
        'server_id',
        'gridpane_user_id',
        'system_user_id',
        'bundle_id',
        'domain_id',
        'resolved_at',
        'failover_set_at',
        'auto_update_status',
        'auto_update_result_link',
        'multisites',
        'php_version',
        'www',
        'root',
        'waf',
        'remote_bup',
        'local_bup',
        'local_bup_threshold',
        'automatic_updates',
        'http_auth',
        'dbport_open',
        'nginx_caching',
        'subdirectory_multi_user',
        'subdomain_multi_user',
        'sendgrid_provider',
        'wp_config',
        'is_debug',
        'built_at',
        'clickjacking_protection',
        'gp_ultimo',
        'staging_site_built_at',
        'update_site_built_at',
        'type',
        'is_monitored',
        'monitor_status',
        'wp_vulns_found',
        'pm',
        'date_timezone',
        'max_execution_time',
        'max_file_uploads',
        'max_input_time',
        'max_input_vars',
        'memory_limit',
        'post_max_size',
        'default_socket_timeout',
        'session_cookie_lifetime',
        'session_gc_maxlifetime',
        'short_open_tag',
        'upload_max_filesize',
        'pm_max_children',
        'pm_start_servers',
        'pm_max_spare_servers',
        'pm_min_spare_servers',
        'pm_max_requests',
        'pm_process_idle_timeout',
        'lsapi',
        'lsapi_max_connections',
        'lsapi_children',
        'lsapi_initial_request_timeout',
        'lsapi_retry_timeout',
        'lsapi_app_instances',
        'lsapi_max_reqs',
        'lsapi_max_idle',
        'ls_page_caching',
        'ls_redis_object_caching',
        'grace_period_up_to',
        'php_settings_synced_at',
        'is_git_configured',
        'is_git_full_configured',
        'fortress',
        'fortress_was_enabled',
        'object_cache_pro',
        'object_cache_pro_was_enabled',
        'object_cache_pro_unlicensed',
        'ephemeral_duration',
        'ephemeral_build_date',
        'site_security_settings',
        'site_customizer',
    ];

    protected $casts = [
        'is_wsod' => 'boolean',
        'is_sso' => 'boolean',
        'is_ssl' => 'boolean',
        'remote_bup' => 'boolean',
        'local_bup' => 'boolean',
        'automatic_updates' => 'boolean',
        'http_auth' => 'boolean',
        'dbport_open' => 'boolean',
        'subdirectory_multi_user' => 'boolean',
        'subdomain_multi_user' => 'boolean',
        'sendgrid_provider' => 'boolean',
        'is_debug' => 'boolean',
        'clickjacking_protection' => 'boolean',
        'gp_ultimo' => 'boolean',
        'is_monitored' => 'boolean',
        'wp_vulns_found' => 'boolean',
        'short_open_tag' => 'boolean',
        'ls_page_caching' => 'boolean',
        'ls_redis_object_caching' => 'boolean',
        'is_git_configured' => 'boolean',
        'is_git_full_configured' => 'boolean',
        'fortress' => 'boolean',
        'object_cache_pro' => 'boolean',
        'object_cache_pro_unlicensed' => 'boolean',
        'resolved_at' => 'datetime',
        'failover_set_at' => 'datetime',
        'built_at' => 'datetime',
        'staging_site_built_at' => 'datetime',
        'update_site_built_at' => 'datetime',
        'grace_period_up_to' => 'datetime',
        'php_settings_synced_at' => 'datetime',
        'ephemeral_build_date' => 'datetime',
        'site_security_settings' => 'array',
        'site_customizer' => 'array',
    ];

    /**
     * Get the server that owns the hosted site.
     */
    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    /**
     * Get the system user that owns the hosted site.
     */
    public function systemUser(): BelongsTo
    {
        return $this->belongsTo(ServerSystemUser::class);
    }
}
