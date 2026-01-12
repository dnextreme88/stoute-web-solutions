<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    // Fillable attributes
    protected $fillable = [
        'name',
        'description',
        'has_learn_more',
        'learn_more_url',
    ];

    /**
     * Relationship with service group | belongsTo
     */
    public function serviceGroup() {
        return $this->belongsTo(ServiceGroup::class);
    }

    /**
     * Relationship with service fields | hasMany
     */
    public function serviceFields() {
        return $this->hasMany(ServiceField::class);
    }

    /**
     * Relationship with service active | hasMany
     */
    public function serviceActive() {
        return $this->hasMany(ServiceActive::class);
    }
}
