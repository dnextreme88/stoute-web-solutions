<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceGroup extends Model
{
    // Fillable attributes
    protected $fillable = [
        'name',
        'description',
        'is_global',
        'team_id',
    ];

    /**
     * Relationship with services | hasMany
     */
    public function services() {
        return $this->hasMany(Service::class);
    }
}
