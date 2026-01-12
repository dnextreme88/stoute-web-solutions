<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceActive extends Model
{
    // Fillable attributes
    protected $fillable = [
        'service_id',
        'team_id',
        'is_active',
    ];

    /**
     * Relationship with service | belongsTo
     */
    public function service() {
        return $this->belongsTo(Service::class);
    }

    /**
     * Relationship with team | belongsTo
     */
    public function team() {
        return $this->belongsTo(Team::class);
    }
}
