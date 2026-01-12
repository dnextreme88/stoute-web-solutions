<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <div class="mr-5 flex items-center space-x-2">
                <x-app-logo class="size-8" :href="route('team.dashboard', ['team' => $currentTeam ])"></x-app-logo>
            </div>

            <flux:navlist variant="outline">
                <flux:navlist.group heading="Team: {!! $currentTeam->name !!}" class="grid">
                    <flux:navlist.item icon="house" :href="route('team.dashboard', ['team' => $currentTeam ])" :current="request()->routeIs('team.dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                    <flux:navlist.item icon="cloudy" :href="route('team.domains.index', ['team' => $currentTeam ])" :current="request()->routeIs('team.domains.index')" wire:navigate>{{ __('Domains') }}</flux:navlist.item>
                    {{-- <flux:navlist.item icon="server" :href="route('team.hosting', ['team' => $currentTeam ])" :current="request()->routeIs('team.hosting')" wire:navigate>{{ __('Hosting') }}</flux:navlist.item> --}}
                    {{-- <flux:navlist.item icon="earth" :href="route('team.dns', ['team' => $currentTeam ])" :current="request()->routeIs('team.dns')" wire:navigate>{{ __('DNS') }}</flux:navlist.item> --}}
                    {{-- <flux:navlist.item icon="briefcase-business" :href="route('team.projects', ['team' => $currentTeam ])" :current="request()->routeIs('team.projects')" wire:navigate>{{ __('Projects') }}</flux:navlist.item> --}}
                    <flux:navlist.item icon="key-square" :href="route('team.licenses', ['team' => $currentTeam ])" :current="request()->routeIs('team.licenses')" wire:navigate>{{ __('Licenses') }}</flux:navlist.item>
                    {{-- <flux:navlist.item icon="currency-dollar" :href="route('pricing')" :current="request()->routeIs('pricing')" wire:navigate>{{ __('Pricing') }}</flux:navlist.item> --}}
                    <!-- Team Switcher -->
                    @if ($teams->count() > 1)
                        <flux:navlist.group heading="{{ __('Switch Team') }}" expandable :expanded="false">
                            @foreach ($teams as $team)
                                <flux:navlist.item :href="route('team.dashboard', ['team' => $team ])" :current="$currentTeam->id === $team->id" wire:navigate>{{ $team->name }}</flux:navlist.item>
                            @endforeach
                            <flux:navlist.item icon="plus" :href="route('teams.create')" wire:navigate>{{ __('Create A Team') }}</flux:navlist.item>
                        </flux:navlist.group>
                    @else
                        <flux:navlist.item icon="plus" :href="route('teams.create')" wire:navigate>{{ __('Create A Team') }}</flux:navlist.item>
                    @endif

                    <flux:navlist.item icon="badge-info" :href="route('faq.index')" :current="request()->routeIs('faq.index')" wire:navigate>{{ __('Knowledge Base') }}</flux:navlist.item>
                    <flux:navlist.item icon="currency-dollar" :href="route('pricing')" :current="request()->routeIs('pricing')" wire:navigate>{{ __('Pricing') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            {{-- <flux:navlist variant="outline">
                <flux:navlist.item icon="graduation-cap" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                {{ __('Academy') }}
                </flux:navlist.item>

                <flux:navlist.item icon="book-open-text" href="https://laravel.com/docs/starter-kits" target="_blank">
                {{ __('Documentation') }}
                </flux:navlist.item>
            </flux:navlist> --}}
            
            <livewire:random-useless-fact />

            <!-- Desktop User Menu -->
            <flux:dropdown position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item href="{{ route('pricing') }}" icon="receipt" wire:navigate>{{ __('Team Billing') }}</flux:menu.item>
                    </flux:menu.radio.group>
                    
                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('team.settings.team.details', ['team' => $currentTeam ])" icon="users" wire:navigate>{{ __('Team Settings') }}</flux:menu.item>
                        <flux:menu.item href="/settings/profile" icon="id-card" wire:navigate>{{ __('Profile Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="log-out" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item href="{{ route('pricing') }}" icon="receipt" wire:navigate>Team Billing</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('team.settings.team.details', ['team' => $currentTeam ])" icon="users" wire:navigate>Team Settings</flux:menu.item>
                        <flux:menu.item href="/settings/profile" icon="identification" wire:navigate>Profile Settings</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast />
        @endpersist
        @fluxScripts
        @stack('scripts')
    </body>
</html>