<?php

namespace App\Jobs;

use App\Models\Holiday;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;

class FetchHolidayInfo implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $holiday;

    /**
     * Create a new job instance.
     *
     * @param Holiday $holiday
     */
    public function __construct(Holiday $holiday)
    {
        $this->holiday = $holiday;
    }

    /**
     * Get the unique ID for the job.
     *
     * @return string
     */
    public function uniqueId()
    {
        return $this->holiday->id;
    }

    /**
     * Add the middleware to the job.
     */
    public function middleware(): array
    {
        return [
            new WithoutOverlapping('fetch-holiday-info:' . $this->holiday->id),
            (new RateLimited('fetch-holiday-info'))->allow(50)->everyMinute(), 
        ];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $holiday = $this->holiday;

        Log::info('Starting FetchHolidayInfo job for holiday: ' . $holiday->id);

        try {
            // Fetch additional information from Perplexity API
            $responseAbout = Http::withHeaders([
                'accept' => 'application/json',
                'content-type' => 'application/json',
                'Authorization' => 'Bearer ' . config('services.perplexity.key'),
            ])->post(config('services.perplexity.url') . '/chat/completions', [
                // 'model' => 'sonar-reasoning-pro',
                'model' => 'sonar-reasoning',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Be precise and concise.'
                    ],
                    [
                        'role' => 'user',
                        'content' => 'Tell me about the ' . $holiday->country->name . ' holiday, ' . $holiday->name . '? Also please include any kind of social media trend related to the holiday.'
                    ]
                ]
            ]);

            Log::info('Fetched about information for holiday: ' . $holiday->id);

            // Update the holiday with the newly added additional information
            $holiday->update([
                'about' => $responseAbout['choices'][0]['message']['content'] ?? null,
            ]);

            Log::info('Updated holiday with additional information: ' . $holiday->id);
        } catch (\Exception $e) {
            Log::error('Failed to fetch holiday info for holiday: ' . $holiday->id . '. Error: ' . $e->getMessage());
        }
    }
}
