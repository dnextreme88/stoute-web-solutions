<div>
@if ($fact)
    <flux:modal.trigger name="random-fact">
        <flux:button class="w-full">Random Fact?</flux:button>
    </flux:modal.trigger>

    <flux:modal name="random-fact" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Did you know?</flux:heading>
                <flux:subheading>{{ $fact->text }}</flux:subheading>
            </div>

            <div class="flex justify-between items-center">
                <flux:subheading size="lg">1 of {{ $factCount }} facts</flux:subheading>
                <flux:button wire:click="fetchRandomFact" variant="primary">New Fact</flux:button>
            </div>
        </div>
    </flux:modal>
@endif
</div>