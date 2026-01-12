<x-layouts.app>
    <div class="container mx-auto p-6">
        <div class="bg-white dark:bg-stone-800 rounded-lg shadow-lg p-6">
            <h1 class="text-2xl font-bold">{{ $holiday->name }}</h1>
            <p class="mt-4"><strong>Date:</strong> {{ $holiday->date }}{{ $holiday->date != $holiday->observed_date ? ' Observed: ' . $holiday->observed_date : '' }}</p>
            <p><strong>Country:</strong> {{ $holiday->country->name }}</p>
            <p class="mt-4"><strong>Details:</strong> {{ $holiday->about ?? 'No additional information available.' }}</p>
            <flux:button href="{{ url()->previous() }}" variant="ghost" icon="move-left">Back</flux:button>
        </div>
    </div>
</x-layouts.app>