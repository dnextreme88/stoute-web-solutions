<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductGroups extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'headline',
        'hidden',
        'sort_order',
    ];

    protected $casts = [
        'hidden' => 'boolean',
    ];
}
