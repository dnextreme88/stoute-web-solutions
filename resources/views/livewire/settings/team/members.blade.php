<div class="flex flex-col items-start">
    @include('partials.settings-heading')

    <x-settings.layout heading="{{ __('Local Holidays') }}" subheading="{{ __('Select the countries that your team would like to have access to their holidays.') }}">
        <div class="my-6 space-y-6">
            <h1 class="text-2xl font-bold mb-4">Manage Team Members</h1>

            <!-- Invite Member -->
            <div class="space-y-4">
                <flux:heading level="2" size="lg">Invite a New Member</flux:heading>
                <form wire:submit.prevent="inviteMember" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <flux:input label="New member's name" type="text" id="name" wire:model="name" placeholder="Enter name" required />
                        <flux:input label="New member's email" type="email" id="email" wire:model="email" placeholder="Enter email address" required />
                    </div>

                    <flux:fieldset>
                        <flux:radio.group wire:model="role" label="Role">
                            <flux:radio value="owner" label="Owner" description="Full access to the team. Including managing team members and billing." />
                            <flux:radio value="member" label="Member" description="Limited access to the team. Cannot manage team members. Cannot manage billing." />
                        </flux:radio.group>
                    </flux:fieldset>
                    
                    <flux:button type="submit" variation="primary">Send Invitation</flux:button>
                </form>
            </div>

            <flux:separator />

            <!-- Team Members List -->
            <div class="space-y-4">
                <flux:heading level="2" size="lg">Active Team Members</flux:heading>
                <ul class="divide-y divide-gray-200">
                    @foreach ($members as $member)
                        <li class="py-2 flex items-center justify-between">
                            <div class="flex items-center gap-8">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $member->name }} @if ($member->id === auth()->id()) (you) @endif
                                    </p>
                                    <p class="text-sm text-gray-500">{{ $member->email }}</p>
                                </div>
                                <flux:badge color="blue" class="mt-2">{{ $member->pivot->role }}</flux:badge>
                            </div>
                            @if($members->count() === 1)
                                <flux:badge color="gray" class="mt-2">Only Member</flux:badge>
                            @elseif ($members->where('pivot.role', 'owner')->count() === 1 && $member->pivot->role === 'owner')
                                <flux:badge color="gray" class="mt-2">Only Owner</flux:badge>
                            @else
                                <flux:button wire:click="removeMember({{ $member->id }})" variation="danger" size="sm">Remove</flux:button>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </x-settings.layout>
</div>
