<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\HolidayCountry;

class FetchHolidayApiCountries extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'holiday-api:fetch-countries';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch the countries from HolidayAPI.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // lets get started
        $this->info('Fetching the countries');
        
        // parameters
        $params = [
            'key' => config('services.holidayApi.key'),
        ];
        
        $url = 'https://holidayapi.com/v1/countries';
        
        // try it
        try {
            // the call
            $response = Http::timeout(5)->get($url, $params);
        
            if($response->failed()) {
                $this->error('Failed to retrieve holidayApi data. Error: ' . $response->body());
                return 1;
            }
        
            // Decode the JSON response. 
            $data = $response->json();  
        
            // Check that holiday data exists. 
            if (!isset($data['countries']) || empty($data['countries'])) { 
                $this->error("No holiday data found in the API response."); 
                return 1; 
            }  
        
            // Loop over the holidays. 
            foreach ($data['countries'] as $country) { 
                // save holiday to the database
                HolidayCountry::updateOrCreate(
                    [
                        'code' => $country['code'],
                    ],[
                        'name' => $country['name'],
                        'codes' => json_encode($country['codes']),
                        'languages' => json_encode($country['languages'] ?? []),
                        'currencies' => json_encode($country['currencies']),
                        'flag' => $country['flag'],
                        'subdivisions' => json_encode($country['subdivisions']),
                        'weekend' => json_encode($country['weekend']),
                    ]
                ); 
            } 
        } catch (\Exception $e) { 
            $this->error("An error occurred: " . $e->getMessage()); 
            return 1; 
        }  
        // all done!
        $this->info('Holiday countries imported');
        return 0;
    }
}