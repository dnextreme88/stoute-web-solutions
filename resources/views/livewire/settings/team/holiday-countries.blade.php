<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\HolidayCountry;
use App\Models\Team;

new class extends Component {
    public $selectedCountries = [];

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();
        $currentTeam = $user->currentTeam()->first();
        $this->selectedCountries = $currentTeam->holidayCountries()->pluck('holiday_countries.id')->toArray();
    }

    /**
     * Update the selected countries for the team.
     */
    public function updateSelectedCountries(): void
    {
        $user = Auth::user();
        $currentTeam = $user->currentTeam()->first();

        $currentTeam->holidayCountries()->sync($this->selectedCountries);

        Flux::toast(heading: 'Changes Saved', text: 'Holiday country settings updated successfully.', variant: 'success');
    }

    public function render(): mixed
    {
        $countries = HolidayCountry::all()->sortBy('name');
        $commonCountries = $countries->filter(function ($country) {
            return in_array($country->name, ['United States', 'Canada']);
        });
        $otherCountries = $countries->filter(function ($country) {
            return !in_array($country->name, ['United States', 'Canada']);
        });

        return view('livewire.settings.team.holiday-countries', compact('commonCountries', 'otherCountries'));
    }
}; ?>

<div class="flex flex-col items-start">
    @include('partials.settings-heading')

    <x-settings.layout heading="{{ __('Local Holidays') }}" subheading="{{ __('Select the countries that your team would like to have access to their holidays.') }}">
        <form wire:submit.prevent="updateSelectedCountries" class="my-6 w-full space-y-6">
            <flux:checkbox.group label="Commonly Selected Countries">
                @foreach($commonCountries as $country)
                    <flux:checkbox label="{{ $country->name }}" wire:model="selectedCountries" value="{{ $country->id }}" />
                @endforeach
            </flux:checkbox.group>

            <flux:checkbox.group label="Select Countries (Optional)" class="grid gap-4 grid-cols-1 md:grid-cols-2">
                @foreach($otherCountries as $country)
                    <flux:checkbox label="{{ $country->name }}" wire:model="selectedCountries" value="{{ $country->id }}" />
                @endforeach
            </flux:checkbox.group>

            <flux:button type="submit" variant="primary">Save</flux:button>
        </form>
    </x-settings.layout>
</div>
