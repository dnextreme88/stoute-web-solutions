<?php

namespace App\Console\Commands;

use App\Models\CloudflareZone;
use App\Models\CloudflarePageRule;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchCloudflarePageRules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cloudflare:fetch-page-rules';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command fetches the Cloudflare page rules to store them locally.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $apiKey = config('services.cloudflare.key');
        $email = config('services.cloudflare.email');
        $baseUrl = config('services.cloudflare.url');

        $zones = CloudflareZone::all();

        foreach ($zones as $zone) {
            $page = 1;
            $perPage = 25;

            do {
                $response = Http::withHeaders([
                    'X-Auth-Email' => $email,
                    'X-Auth-Key' => $apiKey,
                    'Content-Type' => 'application/json',
                ])->get("$baseUrl/zones/{$zone->zone_id}/pagerules", [
                    'page' => $page,
                    'per_page' => $perPage,
                ]);

                if ($response->successful()) {
                    $pageRules = $response->json()['result'];
                    $resultInfo = $response->json()['result_info'];

                    foreach ($pageRules as $pageRule) {
                        CloudflarePageRule::updateOrCreate(
                            ['id' => $pageRule['id']],
                            [
                                'zone_id' => $zone->zone_id,
                                'targets' => json_encode($pageRule['targets']),
                                'actions' => json_encode($pageRule['actions']),
                                'priority' => $pageRule['priority'],
                                'status' => $pageRule['status'],
                                'created_on' => Carbon::parse($pageRule['created_on'])->format('Y-m-d H:i:s'),
                                'modified_on' => Carbon::parse($pageRule['modified_on'])->format('Y-m-d H:i:s'),
                            ]
                        );
                    }

                    $page++;
                } else {
                    $this->error("Failed to fetch page rules for zone {$zone->zone_id}");
                    break;
                }
            } while ($page <= $resultInfo['total_pages']);
        }

        $this->info('Cloudflare page rules fetched and stored successfully.');
    }
}
