<?php

namespace App\Models;

use App\Models\Holiday;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class HolidayCountry extends Model
{
    protected $fillable = [
        'name',
        'code',
        'codes',
        'languages',
        'currencies',
        'flag',
        'subdivisions',
        'weekend',
        'is_used',
    ];
    
    public function holidays() {
        return $this->hasMany(Holiday::class);
	}

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_holiday_countries')
                    ->using(TeamHolidayCountry::class)
                    ->withTimestamps();
    }
}