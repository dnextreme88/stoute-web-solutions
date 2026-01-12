<?php

namespace App\Console\Commands;

use App\Models\ServerSystemUser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchGridpaneSystemUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gridpane:fetch-system-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command fetches the system users directly from Gridpane API and updates the system users table in the database.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $apiKey = config('services.gridpane.key');
        $baseUrl = config('services.gridpane.url') . '/system-user';
        $perPage = 20;
        $page = 1;

        do {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->get($baseUrl, [
                'per_page' => $perPage,
                'page' => $page,
            ]);

            if ($response->successful()) {
                $systemUsers = $response->json()['data'];
                $meta = $response->json()['meta'];

                foreach ($systemUsers as $systemUser) {
                    ServerSystemUser::updateOrCreate(
                        ['gridpane_id' => $systemUser['id']],
                        [
                            'server_id' => $systemUser['server_id'],
                            'gridpane_user_id' => $systemUser['user_id'],
                            'username' => $systemUser['username'],
                            'details' => $systemUser['details'],
                            'status' => $systemUser['status'],
                            'public_key' => $systemUser['public_key'],
                            'sudo' => $systemUser['sudo'],
                            'ssh_access' => $systemUser['ssh_access'],
                            'password' => $systemUser['password'],
                        ]
                    );
                }

                $page++;
            } else {
                if ($response->status() == 429) {
                    $this->warn('Rate limit exceeded. Waiting for 60 seconds before retrying...');
                    sleep(60);
                } else {
                    $this->error('Failed to fetch system users from Gridpane API.');
                    Log::error('Gridpane API error: ' . $response->body());
                    break;
                }
            }
        } while ($page <= $meta['last_page']);

        $this->info('Gridpane system users fetched and stored successfully.');
    }
}
