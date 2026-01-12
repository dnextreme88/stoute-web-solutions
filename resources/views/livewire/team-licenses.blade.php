<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <flux:heading size="xl" level="1">Licenses available for {{ $team->name }}</flux:heading>

    @if($licenses->isEmpty())
        <flux:subheading size="lg" class="mb-6">No licenses found. Add your first below!</flux:subheading>
    @else
        <flux:subheading size="lg" class="mb-6">Current Licenses</flux:subheading>

        <flux:table :paginate="$licenses">
            <flux:table.columns>
                <flux:table.column>Name</flux:table.column>
                <flux:table.column>Type</flux:table.column>
                <flux:table.column>License Key</flux:table.column>
                <flux:table.column>Description</flux:table.column>
                <flux:table.column>File</flux:table.column>
                <flux:table.column>Sites Allowed</flux:table.column>
                <flux:table.column>Next Renewal</flux:table.column>
                <flux:table.column>Renewal Cost</flux:table.column>
                <flux:table.column>Renewal Length</flux:table.column>
                <flux:table.column>Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($licenses as $license)
                    <flux:table.row :key="$license->id">
                        <flux:table.cell>{{ $license->name }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($license->type === 'plugin')
                                <flux:badge color="emerald" inline>{{ $license->type }}</flux:badge>
                            @elseif ($license->type === 'theme')
                                <flux:badge color="sky" inline>{{ $license->type }}</flux:badge>
                            @else
                                <flux:badge inline>{{ $license->type }}</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell><flux:input type="password" value="{{ $license->decrypted_license_key }}" viewable/></flux:table.cell>
                        <flux:table.cell>{{ $license->description }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($license->file)
                                <flux:button href="{{ Storage::disk('s3')->temporaryUrl($license->file, now()->addMinutes(5)) }}" icon="arrow-down-tray" size="sm" target="_BLANK">Download</flux:button>
                            @else
                                <flux:button size="sm" disabled>No File Found</flux:button>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $license->sites_allowed }}</flux:table.cell>
                        <flux:table.cell>{{ $license->next_renewal }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($license->company_owned)
                                ${{ number_format($license->price / 100, 2) }}
                            @else
                                ${{ number_format($license->renewal_cost / 100, 2) }}
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($license->renewal_length === 365)
                                <flux:badge color="emerald" inline>Annual</flux:badge>
                            @elseif ($license->renewal_length === 30)
                                <flux:badge color="sky" inline>Monthly</flux:badge>
                            @else
                                <flux:badge inline>Lifetime</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:button.group>
                                <flux:button wire:click="editLicense({{ $license->id }})">Edit</flux:button>
                                <flux:button variant="danger" wire:click="deleteLicense({{ $license->id }})">Delete</flux:button>
                            </flux:button.group>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>

        {{ $licenses->links() }}

        <flux:separator variant="subtle" />
    @endif

    <form wire:submit.prevent="{{ $licenseId ? 'updateLicense' : 'addLicense' }}" class="my-6 w-full space-y-6" enctype="multipart/form-data">

        <div class="grid grid-cols-4 gap-4">
                
            <flux:input wire:model="name" label="Name*" required/>

            <flux:input wire:model="file" type="file" label="File (Optional)"/>

            <div class="col-span-2">
                <flux:input wire:model="license_key" type="password" label="License Key*" viewable required/>
            </div>

            <flux:select wire:model="type" variant="listbox" label="License Type*" placeholder="Select One" required>
                <flux:select.option value="plugin">Plugin</flux:select.option>
                <flux:select.option value="theme">Theme</flux:select.option>
                <flux:select.option value="other">Other</flux:select.option>
            </flux:select>

            <flux:field>
                <flux:label>
                    @if ($team->id == 1)
                        Cost to Client
                    @else
                        Renewal Cost
                    @endif
                </flux:label>
                <flux:input.group>
                    <flux:input.group.prefix>$</flux:input.group.prefix>
                    <flux:input wire:model="price" type="number" placeholder="99" step="0.01"/>
                    <flux:select wire:model="renewal_length" variant="listbox" class="max-w-fit" placeholder="Select One" required>
                        <flux:select.option value="365">per year</flux:select.option>
                        <flux:select.option value="30">per month</flux:select.option>
                        <flux:select.option value="0">once time</flux:select.option>
                    </flux:select>
                </flux:input.group>
            </flux:field>
            
            @if ($team->id == 1)
                <flux:input wire:model="renewal_cost" type="number" label="Renewal Cost (Internal Cost)" step="0.01"/>
            @endif

            <flux:date-picker wire:model="next_renewal" label="License Renewal Date (Optional)">
                <x-slot name="trigger">
                    <flux:date-picker.input />
                </x-slot>
            </flux:date-picker>

            <flux:input wire:model="sites_allowed" type="number" label="Sites Allowed (Optional)"/>

        </div>

        <flux:textarea wire:model="description" label="Description (Optional)" placeholder="What does this license add or do?" rows="2"/>

        <flux:separator variant="subtle" />

        <flux:button variant="primary" type="submit">{{ $licenseId ? 'Update' : 'Add' }} License</flux:button>
        <flux:button variant="danger" type="button" wire:click="cancelEdit" class="ml-6">Cancel</flux:button>

        <x-action-message class="me-3" on="license-saved">
            {{ __('Saved.') }}
        </x-action-message>
    </form>
</div>