<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamService extends Model
{
    protected $fillable = [
        'team_id',
        'order_id',
        'product_id',
        'domain_id',
        'promo_code_id',
        'qty',
        'first_payment',
        'amount',
        'billing_cycle',
        'next_due_date',
        'next_invoice_date',
        'is_terminated',
        'termination_date',
        'status',
        'invoice_notes',
        'internal_notes',
        'promo_count',
        'is_suspended',
        'suspend_reason',
        'override_auto_suspend',
        'override_suspend_until',
    ];

    protected $casts = [
        'next_due_date' => 'date',
        'next_invoice_date' => 'date',
        'is_terminated' => 'boolean',
        'termination_date' => 'date',
        'is_suspended' => 'boolean',
        'override_auto_suspend' => 'boolean',
        'override_suspend_until' => 'date',
    ];

    /**
     * Get the team that owns the service.
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Get the order that owns the service.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product that owns the service.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the domain that owns the service.
     */
    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    /**
     * Get the promo code that owns the service.
     */
    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }
}
