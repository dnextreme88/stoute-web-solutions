<x-layouts.app>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <flux:heading size="xl" level="1">Add a new domain to {{ $currentTeam->name }}</flux:heading>
        </div>
        <div id="domain-form" class="space-y-4">
            <form action="{{ route('team.domains.store', ['team' => $currentTeam]) }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label>Domain Details</flux:label>
                        <flux:input.group>
                            <flux:input.group.prefix>https://</flux:input.group.prefix>
                            <flux:input name="domain" placeholder="example" required />
                            <flux:select name="tld">
                                <flux:select.option value="com">.com</flux:select.option>
                                <flux:select.option value="net">.net</flux:select.option>
                                <flux:select.option value="org">.org</flux:select.option>
                                <flux:select.option value="co">.co</flux:select.option>
                                <flux:select.option value="io">.io</flux:select.option>
                                <flux:select.option value="ca">.ca</flux:select.option>
                            </flux:select>
                        </flux:input.group>
                    </flux:field>

                    <flux:select name="registrar" label="Who managed this domain?" required>
                        <flux:select.option value="client">Client (you)</flux:select.option>
                        <flux:select.option value="stoute">Stoute.co</flux:select.option>
                    </flux:select>
                </div>
                <flux:button type="submit" variant="primary" class="mt-4 w-full">Add Domain</flux:button>
            </form>
    </div>
</x-layouts.app>