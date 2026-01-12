<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogsEmail extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'message',
        'date',
        'to',
        'cc',
        'bcc',
        'attachments',
        'pending',
        'failed',
        'failure_reason'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
