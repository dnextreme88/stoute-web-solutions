<?php

namespace App\Models;

use App\Models\HolidayCountry;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Holiday extends Model
{
    public $incrementing = false;
    
    protected $keyType = 'string';
    protected $fillable = [
        'id',
        'name',
        'date',
        'observed_date',
        'is_public',
        'country_id',
        'about',
    ];
    
    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) { 
                $model->id = (string) Str::uuid();
            }
        });
    } 
    
    public function country() { 
        return $this->belongsTo(HolidayCountry::class);
    }
    
}