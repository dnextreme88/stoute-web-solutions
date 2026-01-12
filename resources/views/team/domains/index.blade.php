<x-layouts.app>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <flux:heading size="xl" level="1">{{ $currentTeam->name }} Domains</flux:heading>
            <flux:button href="{{ route('team.domains.create', ['team' => $currentTeam]) }}" variant="primary" icon="plus">Add Domain</flux:button>
        </div>
        <div class="space-y-4">
            @if($domains->isNotEmpty())
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Domain Name</flux:table.column>
                    <flux:table.column align="center">Status</flux:table.column>
                    <flux:table.column align="center">Renewal Date</flux:table.column>
                    <flux:table.column align="center">Managed By</flux:table.column>
                    <flux:table.column align="end">Actions</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach ($domains as $domain)
                        <flux:table.row>
                            <flux:table.cell>{{ $domain->full_domain }}</flux:table.cell>
                            <flux:table.cell align="center">
                                @if ($domain->domain_expires_at->isPast())
                                    <flux:badge color="red" inset="top bottom">Expired</flux:badge>
                                @elseif ($domain->domain_expires_at->subDays(31)->isFuture())
                                    <flux:badge color="lime" inset="top bottom">Active</flux:badge>
                                @else
                                    <flux:badge color="yellow" inset="top bottom">Ready to Renew</flux:badge>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell align="center">
                                {{ $domain->domain_expires_at->subDays(30)->format('M. d, Y') }} 
                                ({{ floor(abs(now()->diffInDays($domain->domain_expires_at->subDays(30), false))) }} days{{ now()->greaterThan($domain->domain_expires_at->subDays(30)) ? ' ago' : '' }})

                            </flux:table.cell>
                            <flux:table.cell align="center">
                                {{ $domain->registrar === 'client' ? $currentTeam->name : 'Stoute.co' }}
                            </flux:table.cell>
                            <flux:table.cell class="space-x-2" align="end">
                                <flux:tooltip content="Domain Management Coming Soon!">
                                    <div>   
                                        <flux:button variant="primary" size="sm" wire:click="editDomain({{ $domain->id }})" disabled>Edit</flux:button>
                                    </div>
                                </flux:tooltip>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
            @else
                <p>No domains found for this team.</p>
                <flux:button href="{{ route('team.domains.create', ['team' => $currentTeam]) }}" variant="primary" icon="plus">Add Domain</flux:button>
            @endif
        </div>
    </div>
</x-layouts.app>