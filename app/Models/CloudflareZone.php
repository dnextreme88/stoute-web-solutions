<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CloudflareZone extends Model
{
    protected $fillable = [
        'zone_id',
        'name',
        'status',
        'paused',
        'type',
        'name_servers',
        'original_name_servers',
        'original_registrar',
        'original_dnshost',
        'meta',
        'owner',
        'account',
        'permissions',
        'plan',
        'created_on',
        'modified_on',
        'activated_on',
    ];

    protected $casts = [
        'name_servers' => 'array',
        'original_name_servers' => 'array',
        'meta' => 'array',
        'owner' => 'array',
        'account' => 'array',
        'permissions' => 'array',
        'plan' => 'array',
        'created_on' => 'datetime',
        'modified_on' => 'datetime',
        'activated_on' => 'datetime',
    ];

    /**
     * Setup the relationships
     */
    // public function site(): BelongsTo
    // {
    //     return $this->belongsTo(Site::class);
    // }

    public function pageRules(): HasMany
    {
        return $this->hasMany(CloudflarePageRule::class);
    }

    public function rulesets(): HasMany
    {
        return $this->hasMany(CloudflareRuleset::class);
    }
}
