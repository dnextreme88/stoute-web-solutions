<?php

namespace App\Providers;

use App\Models\Team;
use Laravel\Cashier\Cashier;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register that the team is the cashier model
        Cashier::useCustomerModel(Team::class);

        /**
         * Add listen event for Socialite providers
         */
        Event::listen(function (\SocialiteProviders\Manager\SocialiteWasCalled $event) {
            $event->extendSocialite('asana', \SocialiteProviders\Asana\Provider::class);
            $event->extendSocialite('clickup', \SocialiteProviders\ClickUp\Provider::class);
            $event->extendSocialite('facebook', \SocialiteProviders\Facebook\Provider::class);
            $event->extendSocialite('google', \SocialiteProviders\Google\Provider::class);
            $event->extendSocialite('monday', \SocialiteProviders\Monday\Provider::class);
            $event->extendSocialite('todoist', \SocialiteProviders\Todoist\Provider::class);
            $event->extendSocialite('trello', \SocialiteProviders\Trello\Provider::class);
        });
    }
}
