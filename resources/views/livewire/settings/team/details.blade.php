<?php

use Livewire\Volt\Component;

use Illuminate\Support\Facades\Auth;

new class extends Component {
    public string $name = '';
    public string $accountingEmail = '';
    
    /**
     * Mount the component.
     */
     public function mount(): void
    {
        $team = Auth::user()->currentTeam()->first();
        $this->name             = $team->name;
        $this->accountingEmail  = $team->accounting_email ?? Auth::user()->email;
    }

    /**
     * Update the team information for the currently authenticated user.
     */
     public function updateTeamInformation(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'accountingEmail' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255'
            ],
        ]);

        $team = Auth::user()->currentTeam()->first();
        $team->fill([
            'name' => $validated['name'],
            'accounting_email' => $validated['accountingEmail']
        ]);

        $team->save();

        
        Flux::toast(heading: 'Changes Saved', text: 'Team settings updated successfully.', variant: 'success');
    }
    
}; ?>

<div class="flex flex-col items-start">
    @include('partials.settings-heading')

    <x-settings.layout heading="{{ __('Team Details') }}" subheading="{{ __('Update the team details') }}">
        <div class="space-y-4">
            <form wire:submit="updateTeamInformation" class="my-6 w-full space-y-6">
                <flux:input wire:model="name" label="{{ __('Team Name') }}" type="text" name="name" required autofocus autocomplete="name" />

                <flux:input wire:model="accountingEmail" label="{{ __('Accounting Email') }}" description="This email will be added to all invoices and payments." type="email" name="accountingEmail" required autocomplete="email" />
            
                <flux:button variant="primary" type="submit">{{ __('Update') }}</flux:button>
            </form>
        </div>
    </x-settings.layout>
</div>