<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class TeamsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share the teams and currentTeam variables with all views
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $teams = $user->teams->map(function ($team) {
                    $team->member_count = $team->members()->count();
                    return $team;
                });

                $currentTeam = $user->currentTeam;

                $view->with('teams', $teams);
                $view->with('currentTeam', $currentTeam);
            }
        });
    }
}
