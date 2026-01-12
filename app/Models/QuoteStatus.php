<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteStatus extends Model
{
    // Fillables
    protected $fillable = [
        'name',
        'color',
        'sort_order',
    ];
}
