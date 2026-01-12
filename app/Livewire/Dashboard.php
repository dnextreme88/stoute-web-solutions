<?php

namespace App\Livewire;

use App\Models\Team;
use App\Models\License;
use Carbon\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public $team;
    public $licenses;
    public $upcomingHolidays;

    public function mount(Team $team)
    {
        $this->team = $team;
    }

    public function render()
    {
        // Fetch licenses that need renewal within the next 45 days
        $this->licenses = License::where('team_id', $this->team->id)
            ->where('next_renewal', '<=', Carbon::now()->addDays(45))
            ->where('renewal_length', '=', 365)
            ->get();

        // Fetch upcoming holidays within the next 90 days, sorted by date (nearest first)
        $this->upcomingHolidays = $this->team->holidays()
            ->whereBetween('date', [Carbon::now(), Carbon::now()->addDays(30)])
            ->orderBy('date', 'asc') // Sort by date, nearest first
            ->get();

        return view('livewire.dashboard', [
            'upcomingHolidays' => $this->upcomingHolidays,
            'licenses' => $this->licenses,
        ]);
    }
}
