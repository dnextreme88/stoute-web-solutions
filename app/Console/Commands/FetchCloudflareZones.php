<?php

namespace App\Console\Commands;

use App\Models\CloudflareZone;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchCloudflareZones extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cloudflare:fetch-zones';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command fetches the Cloudflare zones that we have access to.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $apiKey = config('services.cloudflare.key');
        $email = config('services.cloudflare.email');
        $baseUrl = config('services.cloudflare.url');

        $page = 1;
        $perPage = 20;

        do {
            $response = Http::withHeaders([
                'X-Auth-Email' => $email,
                'X-Auth-Key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->get($baseUrl, [
                'page' => $page,
                'per_page' => $perPage,
            ]);

            if ($response->successful()) {
                $zones = $response->json()['result'];
                $resultInfo = $response->json()['result_info'];

                foreach ($zones as $zone) {
                    CloudflareZone::updateOrCreate(
                        ['zone_id' => $zone['id']],
                        [
                            'name' => $zone['name'],
                            'status' => $zone['status'],
                            'paused' => $zone['paused'],
                            'type' => $zone['type'],
                            'development_mode' => $zone['development_mode'],
                            'name_servers' => json_encode($zone['name_servers']),
                            'original_name_servers' => json_encode($zone['original_name_servers']),
                            'original_registrar' => $zone['original_registrar'],
                            'original_dnshost' => $zone['original_dnshost'],
                            'meta' => json_encode($zone['meta']),
                            'owner' => json_encode($zone['owner']),
                            'account' => json_encode($zone['account']),
                            'permissions' => json_encode($zone['permissions']),
                            'plan' => json_encode($zone['plan']),
                            'created_on' => Carbon::parse($zone['created_on'])->format('Y-m-d H:i:s'),
                            'modified_on' => Carbon::parse($zone['modified_on'])->format('Y-m-d H:i:s'),
                            'activated_on' => Carbon::parse($zone['activated_on'])->format('Y-m-d H:i:s'),
                        ]
                    );
                }

                $page++;
            } else {
                $this->error('Failed to fetch Cloudflare zones.');
                break;
            }
        } while ($page <= $resultInfo['total_pages']);

        $this->info('Cloudflare zones fetched and stored successfully.');
    }
}
