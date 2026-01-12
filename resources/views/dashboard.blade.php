@php
    use Illuminate\Support\Str;
@endphp

<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <livewire:greeting />
    
        <flux:subheading size="lg">Select the team we're working with today.</flux:subheading>
    
        <flux:separator variant="subtle" />
    
        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($teams as $team)
                <!-- Team Details Card -->
                <flux:card class="cursor-pointer" onclick="window.location.href='{{ url('/team/' . $team->unique_id . '/dashboard') }}'">
                    <div class="flex justify-between">
                        <flux:heading size="lg" level="2">{{ $team->name }}</flux:heading>
                        <flux:badge color="emerald">{{ $team->member_count }} {{ Str::plural('Member', $team->member_count) }}</flux:badge>
                    </div>
                    @if (isset($team->accounting_email))
                        <flux:subheading>Accounting Email: {{ $team->accounting_email }}</flux:subheading>
                    @endif
                </flux:card>
            @endforeach
        </div>
</x-layouts.app>
