<div class="flex items-start max-md:flex-col">
    <div class="mr-10 w-full pb-4 md:w-[220px]">
        <flux:navlist>
            <flux:navlist.group heading="Your Settings" class="grid">
                <flux:navlist.item href="{{ route('settings.profile') }}" wire:navigate>{{ __('Profile') }}</flux:navlist.item>
                <flux:navlist.item href="{{ route('settings.password') }}" wire:navigate>{{ __('Password') }}</flux:navlist.item>
                <flux:navlist.item href="{{ route('settings.appearance') }}" wire:navigate>{{ __('Appearance') }}</flux:navlist.item>
            </flux:navlist.group>
        </flux:navlist>

        <flux:spacer />

        <flux:navlist>
            <flux:navlist.group heading="Team Settings" class="grid">
                <flux:navlist.item :href="route('team.settings.team.details', ['team' => $currentTeam->unique_id ])" wire:navigate>{{ __('Team Details') }}</flux:navlist.item>
                <flux:navlist.item :href="route('team.settings.team.members', ['team' => $currentTeam->unique_id ])" wire:navigate>{{ __('Team Members') }}</flux:navlist.item>
                <flux:navlist.item :href="route('team.settings.team.notifications', ['team' => $currentTeam->unique_id ])" wire:navigate>{{ __('Notifications') }}</flux:navlist.item>
                <flux:navlist.item :href="route('team.settings.team.holiday-countries', ['team' => $currentTeam->unique_id ])" wire:navigate>{{ __('Local Holidays') }}</flux:navlist.item>
            </flux:navlist.group>
        </flux:navlist>
    </div>

    <flux:separator class="md:hidden" />

    <div class="flex-1 self-stretch max-md:pt-6">
        <flux:heading>{{ $heading ?? '' }}</flux:heading>
        <flux:subheading>{{ $subheading ?? '' }}</flux:subheading>

        <div class="mt-5 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
