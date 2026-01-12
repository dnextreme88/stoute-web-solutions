<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

use Laravel\Cashier\Billable;
use Laravel\Cashier\Cashier;

class Team extends Model
{
    use Billable;
    
    /**
     * These are fillable attributes
     */
    protected $fillable = [
        'name',
        'accounting_email',
        'unique_id',
        'stripe_id',
        'pm_type', 
        'pm_last_four',
        'trial_ends_at',
    ];

    /**
     * Setup the route key
     */
    public function getRouteKeyName(): string
    {
        return 'unique_id';
    }

    /**
     * Generate the unique_id for each team
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($team) {
            do {
                $unique = Str::random(20);
            } while (self::where('unique_id', $unique)->exists());
    
            $team->unique_id = $unique;
        });

        static::created(function ($team) {
            // Set up customer options
            $options = [
                'name' => $team->name,
                'email' => $team->accounting_email,
                'invoice_prefix' => $team->unique_id,
            ];
            // Create a new Stripe customer
            // $team->createAsStripeCustomer();

            // Add United States as the default holiday country
            $usCountry = HolidayCountry::where('name', 'United States')->first();
            if ($usCountry) {
                $team->holidayCountries()->attach($usCountry->id);
            }
        });
    }
    
    /**
     * Get the owner of the team
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the members of the team
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'team_members', 'team_id', 'user_id')
            ->withPivot([
                'role',
                'notify_send_maintenance_report',
                'notify_send_downtime_notifications',
                'notify_send_team_support_tickets',
                'notify_send_own_support_tickets',
                'notify_send_license_renewals',
                'notify_send_domain_renewals',
                'notify_send_invoice_reminders',
                'notify_send_new_feature_updates',
                'notify_send_security_alerts',
            ]);
    }

    /**
     * Get the domains for the team
     */
    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    /**
     * Get the service groups for the team
     */
    public function serviceGroups(): HasMany
    {
        return $this->hasMany(ServiceGroup::class);
    }

    /**
     * Get the services for the team
     */
    public function services(): HasManyThrough
    {
        return $this->hasManyThrough(Service::class, ServiceGroup::class);
    }

    /**
     * Get the service actives for the team
     */
    public function serviceActives(): HasMany
    {
        return $this->hasMany(ServiceActive::class);
    }

    /**
     * Get the team's holiday countries
     */
    public function holidayCountries(): BelongsToMany
    {
        return $this->belongsToMany(HolidayCountry::class, 'team_holiday_countries', 'team_id', 'country_id')
                    ->using(TeamHolidayCountry::class)
                    ->withTimestamps();
    }

    /**
     * Get the team's holidays based on the team's holiday countries.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function holidays()
    {
        // Fetch the country IDs associated with the team
        $countryIds = $this->holidayCountries()->pluck('country_id');
        Log::info('Country IDs: ', $countryIds->toArray());

        // Fetch holidays where the country_id matches the team's holiday countries
        return Holiday::whereIn('country_id', $countryIds->toArray());
    }
}
