<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoCode extends Model
{
    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'recurring',
        'recur_for',
        'product_group_id',
        'start_date',
        'end_date',
        'max_uses',
        'max_uses_per_user',
        'current_uses',
        'applies_to_upgrades',
        'internal_notes',
    ];

    protected $casts = [
        'recurring' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'applies_to_upgrades' => 'boolean',
    ];

    /**
     * Get the product group that owns the promo code.
     */
    public function productGroup(): BelongsTo
    {
        return $this->belongsTo(ProductGroups::class);
    }
}
