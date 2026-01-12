<?php

namespace App\Console\Commands;

use App\Models\Holiday;
use App\Models\HolidayCountry;
use Carbon\Carbon;
use DatePeriod;
use DateInterval;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FetchHolidayApiHolidays extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'holiday-api:fetch-holidays';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch the holidays for a specific day.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // lets get started
        $this->info('Fetching the holidays');
        
        // Fetch the list of countries from the database
        $countries = HolidayCountry::whereIn('id', function ($query) {
            $query->select('country_id')
                ->distinct()
                ->from('team_holiday_countries');
        })->get();

        if ($countries->isEmpty()) {
            $this->error('No countries found in the database.');
            return 1;
        }

        // Loop through each country and fetch holidays for both current year and next year
        foreach ($countries as $country) {
            $this->info("Fetching holidays for country: {$country->name} ({$country->code})");

            // Define the start and end dates
            $startDate = Carbon::now();
            $endDate = Carbon::now()->addMonths(4)->endOfMonth();
            
            // Create a DatePeriod to iterate through
            $datePeriod = new DatePeriod(
                $startDate, 
                new DateInterval('P1D'), 
                $endDate
            );

            // Loop through both current year and next year
            foreach ($datePeriod as $date) {

                // Add the date we're about to pull
                $this->info("Fetching holidays for date: {$date->format('Y-m-d')}");

                // parameters
                $params = [
                    'key' => config('services.holidayApi.key'),
                    'country' => $country->code,
                    'year'    => $date->format('Y'),
                    'month'   => $date->format('m'),
                    'day'     => $date->format('d'),
                ];
                
                $url = 'https://holidayapi.com/v1/holidays';
                
                // try it
                try {
                    // the call
                    $response = Http::timeout(120)->get($url, $params);
                
                    if($response->failed()) {
                        $this->error("Failed to retrieve holiday data for country: {$country->name}. Error: " . $response->body());
                        continue;
                    }
                
                    // Decode the JSON response.
                    $data = $response->json();  
                
                    // Check that holiday data exists.
                    if (!isset($data['holidays']) || empty($data['holidays'])) { 
                        $this->error("No holiday data found in the API response for country: {$country->name}."); 
                        continue;
                    }  
                
                    // Loop over the holidays.
                    foreach ($data['holidays'] as $holiday) { 
                        $this->info("Saving holiday: {$holiday['name']} for country: {$country->name}");
                        // save holiday to the database
                        Holiday::updateOrCreate(
                            [
                                'id' => $holiday['uuid'],
                            ],[
                                'name' => $holiday['name'],
                                'date' => $holiday['date'],
                                'observed_date' => $holiday['observed'] ?? null,
                                'is_public' => $holiday['public'],
                                'country_id' => $country->id,
                            ]
                        ); 
                    } 
                } catch (\Exception $e) { 
                    $this->error("An error occurred while fetching holidays for country: {$country->name} for year: {$year}. Error: " . $e->getMessage()); 
                    continue;
                }
            }
        }

        // all done!
        $this->info('Holidays imported');
        return 0;
    }
}