<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\TeamController;
use App\Livewire\KnowledgeBase;
use App\Livewire\Pricing;
use App\Livewire\SuccessSubscription;
use App\Livewire\TeamLicenses;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/**
 * Socialite Routes
 */

// Asana
Route::get('/asana/auth/redirect', function () {
    return Socialite::driver('asana')->redirect();
});

Route::get('/asana/auth/callback', function () {
    $user = Socialite::driver('asana')->user();
 
    // $user->id
    // $user->name
    // $user->email
    // $user->avatar
});

// ClickUp
Route::get('/clickup/auth/redirect', function () {
    return Socialite::driver('clickup')->redirect();
});

Route::get('/clickup/auth/callback', function () {
    $user = Socialite::driver('clickup')->user();
 
    // $user->id
    // $user->nickname
    // $user->name // same as nickname
    // $user->email
    // $user->avatar
    // $user->color (optional)
    // $user->initials (optional)
    // $user->weekStartDay (optional)
    // $user->timezone (optional)
    // $user->globalFontSupport (optional)

});

// Facebook
Route::get('/facebook/auth/redirect', function () {
    return Socialite::driver('facebook')->redirect();
});

Route::get('/facebook/auth/callback', function () {
    $user = Socialite::driver('facebook')->user();
 
    // $user->id
    // $user->name
    // $user->email
    // $user->avatar
});

// Google
Route::get('/google/auth/redirect', function () {
    return Socialite::driver('google')->redirect();
});

Route::get('/google/auth/callback', function () {
    $user = Socialite::driver('google')->user();
 
    // $user->id
    // $user->nickname
    // $user->name
    // $user->email
    // $user->avatar
});

// Monday
Route::get('/monday/auth/redirect', function () {
    return Socialite::driver('monday')->redirect();
});

Route::get('/monday/auth/callback', function () {
    $user = Socialite::driver('monday')->user();
 
    // $user->id
    // $user->name
    // $user->email
    // $user->avatar

    /**
     * Raw fields
     * Socialite::driver('monday')->user()->getRaw()
     */

    // birthday
    // country_code
    // created_at
    // join_date
    // enabled
    // is_admin
    // is_guest
    // is_pending
    // is_view_only
    // location
    // mobile_phone
    // phone
    // photo_small
    // photo_thumb
    // photo_thumb_small
    // photo_tiny
    // teams
    // id
    // name
    // picture_url
    // time_zone_identifier
    // title
    // url
    // utc_hours_diff

});

// Todoist
Route::get('/todoist/auth/redirect', function () {
    return Socialite::driver('todoist')->redirect();
});

Route::get('/todoist/auth/callback', function () {
    $user = Socialite::driver('todoist')->user();
 
    // $user->??
});

// Trello
Route::get('/trello/auth/redirect', function () {
    return Socialite::driver('trello')->redirect();
});

Route::get('/trello/auth/callback', function () {
    $user = Socialite::driver('trello')->user();
 
    // $user->id
    // $user->nickname
    // $user->name
    // $user->email
    // $user->avatar

});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // Team Settings Pages
    // Volt::route('team/{team}/settings/details', 'settings.team.details')->name('settings.details');
    // Volt::route('team/{team}/settings/notifications', 'settings.team.notifications')->name('settings.notifications');

    Route::get('/pricing', Pricing::class)->name('pricing');

    Route::group(['prefix' => 'faq', 'as' => 'faq.'], function() {
        Route::get('/', KnowledgeBase::class)->name('index');
    });

    // NOTE: These routes could've been grouped but defining checkout.success after a successful subscription is returning an error.
    // checkout.index works though
    Route::get('/checkout/{plan?}', CheckoutController::class)->name('checkout');
    Route::get('/success', SuccessSubscription::class)->name('success');

    /**
     * Resource Routes
     * GET /identifier → index
     * GET /identifier/create → create
     * POST /identifier → store
     * GET /identifier/{id} → show
     * GET /identifier/{id}/edit → edit
     * PUT/PATCH /identifier/{id} → update
     * DELETE /identifier/{id} → destroy
     */
    Route::resource('teams', TeamController::class);

    /**
    * Team Specific Routes
    */
    Route::name('team.')
        ->prefix('team/{team}')
        ->group(function () {
            // Dashboard
            Route::get('dashboard', [TeamController::class, 'dashboard'])->name('dashboard');

            /**
             * Domain Resource Routes
             * GET          /team/{team}/domains → index
             * GET          /team/{team}/domains/create → create
             * POST         /team/{team}/domains → store
             * GET          /team/{team}/domains/{domain} → show
             * GET          /team/{team}/domains/{domain}/edit → edit
             * PUT/PATCH    /team/{team}/domains/{domain} → update
             * DELETE       /team/{team}/domains/{domain} → destroy
             */
            Route::resource('domains', DomainController::class)->names([
                'index' => 'domains.index',
                'create' => 'domains.create',
                'store' => 'domains.store',
                'show' => 'domains.show',
                'edit' => 'domains.edit',
                'update' => 'domains.update',
                'destroy' => 'domains.destroy',
            ]);
            
            // Hosting
            Route::get('hosting', function () {
                return view('team.hosting.index');
            })->name('hosting');

            // DNS
            Route::get('dns', function () {
                return view('team.dns.index');
            })->name('dns');

            // Projects
            Route::get('projects', function () {
                return view('team.projects.index');
            })->name('projects');

            // Licenses
            Route::get('licenses', TeamLicenses::class)->name('licenses');

            // Team Settings Page
            Volt::route('settings/details', 'settings.team.details')->name('settings.team.details');

            // Team Members Page
            Volt::route('settings/members', 'settings.team.members')->name('settings.team.members');

            // Team Notifications Settings Page
            Volt::route('settings/notifications', 'settings.team.notifications')->name('settings.team.notifications');

            // Team Holiday Settings Page
            Volt::route('settings/holidays', 'settings.team.holiday-countries')->name('settings.team.holiday-countries');

        });

    /**
     * Holiday Routes
     */
    Route::get('holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::get('holidays/{holiday}', [HolidayController::class, 'show'])->name('holidays.show');
});

require __DIR__.'/auth.php';
