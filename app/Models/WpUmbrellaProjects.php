<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WpUmbrellaProjects extends Model
{
    // Fillables
    protected $fillable = [
        'id',
        'base_url',
        'name',
        'source_domain',
        'hosting',
        'is_currently_down',
        'count_php_issues',
        'latest_downtime',
        'latest_ping',
        'latest_performance_score',
        'latest_performance_score_mobile',
        'user_id_wp_login',
        'starred',
        'wpu_user_id',
        'labels',
        'plugins',
        'themes',
        'warnings',
        'last_synchronization',
        'vulnerabilities',
    ];
}
