<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceField extends Model
{
    // Fillable attributes
    protected $fillable = [
        'name',
        'value',
        'is_currency',
        'service_id',
    ];

    /**
     * Relationship with service | belongsTo
     */
    public function service() {
        return $this->belongsTo(Service::class);
    }
}
