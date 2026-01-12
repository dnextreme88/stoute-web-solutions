<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Products extends Model
{
    protected $fillable = [
        'group_id',
        'name',
        'slug',
        'description',
        'hidden',
        'track_stock',
        'qty_on_hand',
        'prorata_billing',
        'prorata_day',
        'prorata_charge_next_month_day',
        'pay_type',
        'qty_allowed',
        'auto_setup',
        'includes_support_time',
        'support_time',
        'overages_enabled',
        'overage_cost',
        'overage_interval',
        'collect_taxes',
        'affiliate_pay_enabled',
        'affiliate_pay_type',
        'affiliate_pay_amount',
        'sort_order',
        'is_retired',
        'retired_message',
        'is_featured',
        'tagline',
        'short_description',
    ];

    protected $casts = [
        'hidden' => 'boolean',
        'track_stock' => 'boolean',
        'prorata_billing' => 'boolean',
        'includes_support_time' => 'boolean',
        'overages_enabled' => 'boolean',
        'collect_taxes' => 'boolean',
        'affiliate_pay_enabled' => 'boolean',
        'is_retired' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * Get the product group that owns the product.
     */
    public function productGroup(): BelongsTo
    {
        return $this->belongsTo(ProductGroups::class, 'group_id');
    }
}
