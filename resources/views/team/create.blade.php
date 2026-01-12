<x-layouts.app>
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Create a New Team</h1>

    <form id="team-form" action="{{ route('teams.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <flux:input label="Team Name" name="name" placeholder="Company or team name" required />
            <flux:input type="email" label="Accounting Email" name="accounting_email" value="{{ auth()->user()->email }}" required />
        </div>

        <flux:button type="submit" variant="primary">Create Team</flux:button>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <flux:callout variant="danger" icon="exclamation-triangle">
                    <flux:callout.heading>Error processing team creation</flux:callout.heading>
                    <flux:callout.text>{{ $error }}</flux:callout.text>
                </flux:callout>
            @endforeach
        @endif
    </form>
</div>
</x-layouts.app>