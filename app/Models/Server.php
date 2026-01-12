<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    protected $fillable = [
        'id',
        'label',
        'ip',
        'region',
        'sub_id',
        'subdomain',
        'database',
        'webserver',
        'os_version',
        'status',
        'cpu',
        'ram',
        'region_label',
        'user_id',
        'provider_id',
        'failover_id',
        'high_availability_sync_interval',
        'high_availability_synced_at',
        'high_availability_sync_status',
        'temp_pass',
        'callback_token',
        'is_wsod',
        'record_id',
        'uuid',
        'us_enabled',
        'us_frequency',
        'is_mysql_slow_query_log',
        'mysql_long_query_time',
        'is_mysql_restarted_after_changing_params',
        'is_health_check_running',
        'is_paired',
        'is_preemptive_support_on',
        'is_multisite_preemptive_support_on',
        'server_key',
        'update_backups',
        'beta_server',
    ];

    protected $casts = [
        'is_wsod' => 'boolean',
        'us_enabled' => 'boolean',
        'is_mysql_slow_query_log' => 'boolean',
        'is_mysql_restarted_after_changing_params' => 'boolean',
        'is_health_check_running' => 'boolean',
        'is_paired' => 'boolean',
        'is_preemptive_support_on' => 'boolean',
        'is_multisite_preemptive_support_on' => 'boolean',
        'update_backups' => 'boolean',
        'beta_server' => 'boolean',
        'high_availability_synced_at' => 'datetime',
    ];
}
