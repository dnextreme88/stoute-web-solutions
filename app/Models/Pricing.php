<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pricing extends Model
{
    protected $fillable = [
        'product_id',
        'billing_cycle',
        'setup_fee',
        'price',
        'monthly_setup_fee',
        'monthly_price',
        'quarterly_setup_fee',
        'quarterly_price',
        'semi_annual_setup_fee',
        'semi_annual_price',
        'annual_setup_fee',
        'annual_price',
        'biennial_setup_fee',
        'biennial_price',
        'triennial_setup_fee',
        'triennial_price',
        'four_year_setup_fee',
        'four_year_price',
        'five_year_setup_fee',
        'five_year_price',
        'six_year_setup_fee',
        'six_year_price',
        'seven_year_setup_fee',
        'seven_year_price',
        'eight_year_setup_fee',
        'eight_year_price',
        'nine_year_setup_fee',
        'nine_year_price',
        'ten_year_setup_fee',
        'ten_year_price',
    ];

    /**
     * Get the product that owns the pricing.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Products::class);
    }
}
