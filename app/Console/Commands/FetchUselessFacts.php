<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\UselessFact;

class FetchUselessFacts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'useless-facts:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch a new useless fact from an external API and store it in the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // The API URL that returns one fact per request.
        $apiUrl = 'https://uselessfacts.jsph.pl/api/v2/facts/random';

        // Send a GET request to the API.
        $response = Http::get($apiUrl);

        if ($response->successful()) {
            // Decode the JSON response (a single fact object)
            $fact = $response->json();

            // Check if the expected fields are present in the response.
            if (isset($fact['id'], $fact['text'], $fact['source'], $fact['source_url'], $fact['language'], $fact['permalink'])) {
                // Use updateOrCreate to avoid duplicate records.
                UselessFact::updateOrCreate(
                    ['id' => $fact['id']],
                    [
                        'text'       => $fact['text'],
                        'source'     => $fact['source'],
                        'source_url' => $fact['source_url'],
                        'language'   => $fact['language'],
                        'permalink'  => $fact['permalink'],
                    ]
                );
                $this->info("Fetched and stored useless fact with ID: {$fact['id']}");
            } else {
                $this->error('API response is missing required fields.');
            }
        } else {
            $this->error('Failed to fetch a useless fact from the API.');
        }

        return 0;
    }
}