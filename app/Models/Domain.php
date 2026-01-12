<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Domain extends Model
{
    /**
     * Setup Fillables
     */
    protected $fillable = [
        'domain',
        'tld',
        'full_domain',
        'status',
        'domain_created_at',
        'domain_expires_at',
        'whois_privacy',
        'whois_privacy_id',
        'whois_privacy_expires_at',
        'auto_renew',
        'registrar',
    ];

    /**
     * Setup the casts
     */
    protected $casts = [
        'domain_created_at' => 'date',
        'domain_expires_at' => 'date',
        'whois_privacy_expires_at' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Setup Relationships
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function umbrellaProject(): HasOne
    {
        return $this->hasOne(UmbrellaProject::class, 'source_domain', 'full_domain');
    }
}
