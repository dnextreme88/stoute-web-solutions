<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Quote extends Model
{
    // Fillables
    protected $fillable = [
        'subject',
        'quote_status_id',
        'valid_until',
        'team_id',
        'user_id',
        'taxed',
        'subtotal',
        'tax',
        'total',
        'proposal',
        'client_notes',
        'internal_notes',
        'sent_at',
        'accepted_at',
    ];

    public function quoteStatus(): BelongsTo
    {
        return $this->belongsTo(QuoteStatus::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
