<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\WpUmbrellaProjects;

class FetchWPUmbrellaProjects extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wp-umbrella-projects:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command fetches the WPUmbrella projects to be stored locally.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $baseUrl = config('services.wpumbrella.url');
        $url = $baseUrl . '/projects';
        $apiKey = config('services.wpumbrella.key');

        do {
            // Fetch the data from WP Umbrella API.
            $response = Http::withToken($apiKey)->get($url);

            if ($response->successful()) {
                $projects = $response->json();

                // Debugging: Log the response
                //$this->info('API Response: ' . print_r($projects, true));

                if (isset($projects['data']) && is_array($projects['data'])) {
                    foreach ($projects['data'] as $project) {
                        WpUmbrellaProjects::updateOrCreate(
                            ['id' => $project['id']],
                            [
                                'base_url' => $project['base_url'],
                                'name' => $project['name'],
                                'source_domain' => $project['source_domain'],
                                'hosting' => $project['hosting'],
                                'is_currently_down' => $project['is_currently_down'],
                                'count_php_issues' => $project['count_php_issues'],
                                'latest_downtime' => Carbon::parse($project['latest_downtime'])->format('Y-m-d H:i:s'),
                                'latest_ping' => $project['latest_ping'],
                                'latest_performance_score' => $project['latest_performance_score'],
                                'latest_performance_score_mobile' => $project['latest_performance_score_mobile'],
                                'user_id_wp_login' => $project['user_id_wp_login'],
                                'starred' => $project['starred'],
                                'wpu_user_id' => $project['userId'],
                                'labels' => json_encode($project['labels']),
                                'plugins' => json_encode($project['plugins']),
                                'themes' => json_encode($project['themes']),
                                'warnings' => json_encode($project['warnings']),
                                'last_synchronization' => json_encode($project['last_synchronization']),
                                'vulnerabilities' => json_encode($project['vulnerabilities']),
                                'maintenanceCustomer' => json_encode($project['maintenanceCustomer']),
                            ]
                        );
                    }

                    $this->info('Projects fetched and stored successfully.');
                } else {
                    $this->error('API response does not contain project data.');
                }

                // Check for the next page link
                $nextUrl = $projects['links']['pagination']['next'] ?? null;
                if ($nextUrl && strpos($nextUrl, '/projects') === false) {
                    $nextUrl = $baseUrl . '/projects' . parse_url($nextUrl, PHP_URL_PATH) . '?' . parse_url($nextUrl, PHP_URL_QUERY);
                }
                $url = $nextUrl;
            } else {
                $this->error('Failed to fetch the projects from the WP Umbrella API.');
                $url = null; // Exit the loop
            }
        } while ($url);
    }
}
