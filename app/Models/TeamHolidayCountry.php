<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class TeamHolidayCountry extends Pivot
{
    protected $table = 'team_holiday_countries';

    protected $fillable = [
        'team_id',
        'country_id',
    ];
}
