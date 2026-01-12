<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class ServerSystemUser extends Model
{
    protected $fillable = [
        'id',
        'server_id',
        'gridpane_user_id',
        'username',
        'details',
        'status',
        'public_key',
        'sudo',
        'ssh_access',
        'password',
    ];

    protected $casts = [
        'sudo' => 'boolean',
        'ssh_access' => 'boolean',
    ];

    /**
     * Get the server that owns the system user.
     */
    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    /**
     * Set the user's password.
     *
     * @param  string  $value
     * @return void
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Crypt::encryptString($value);
    }

    /**
     * Get the user's password.
     *
     * @param  string  $value
     * @return string
     */
    public function getPasswordAttribute($value)
    {
        return Crypt::decryptString($value);
    }
}
