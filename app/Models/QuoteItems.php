<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteItems extends Model
{
    // Fillables
    protected $fillable = [
        'quote_id',
        'description',
        'quantity',
        'unit_price',
        'discount',
        'taxable',
        'sort_order',
    ];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }
}
