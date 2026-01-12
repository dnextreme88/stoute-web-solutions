<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class License extends Model
{
    protected $fillable = [
        'team_id', // the team the license belongs to
        'name', // Theme or Plugin Name
        'type', // theme or plugin
        'license_key', // the license key
        'renewal_length', // integer in months
        'next_renewal', // date of the next time the license needs to renew
        'description', // the detailed description of the plugin
        'file', // the installable
        'renewal_cost', // how much it costs the company to renew
        'price', // how much we charge the client
        'sites_allowed', // the number of sites our license can support
        'company_owned', // boolean if the company owns the license
    ];

    public static function booted()
    {
        static::saving(function ($license) {
            if ($license->isDirty('license_key')) {
                $license->license_key = Crypt::encryptString($license->license_key);
            }
        });

        static::deleting(function ($license) {
            // Delete the associated file when deleting the license
            if ($license->file && Storage::disk('s3')->exists($license->file)) {
                Storage::disk('s3')->delete($license->file);
            }
        });
    }

    public function getDecryptedLicenseKeyAttribute()
    {
        return Crypt::decryptString($this->license_key);
    }

    /**
     * Setup Relationships
     */
    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }
}
