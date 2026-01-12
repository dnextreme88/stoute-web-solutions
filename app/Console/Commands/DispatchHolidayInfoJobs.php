<?php

namespace App\Console\Commands;

use App\Jobs\FetchHolidayInfo;
use App\Models\Holiday;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DispatchHolidayInfoJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'holiday:dispatch-info-jobs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatch jobs to fetch additional information for holidays missing information.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Fetch active country IDs from the team_holiday_countries table
        $activeCountryIds = DB::table('team_holiday_countries')
            ->distinct()
            ->pluck('country_id');

        // Fetch all holidays missing information
        $holidays = Holiday::with('country')
            ->whereNull('about')
            ->whereIn('country_id', $activeCountryIds)
            ->whereBetween('date', [now(), now()->addMonths(4)])
            ->get();

        // Dispatch a job for each holiday
        foreach ($holidays as $holiday) {
            FetchHolidayInfo::dispatch($holiday);
        }

        $this->info('Dispatched jobs for holidays missing information.');

        return 0;
    }
}
