<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserInterest extends Model
{
    protected $fillable = [
        'user_id',
        'product_groups_id',
        'views',
    ];

    /**
     * Get the user that owns the interest.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product group that owns the interest.
     */
    public function productGroup(): BelongsTo
    {
        return $this->belongsTo(ProductGroups::class, 'product_groups_id');
    }
}
