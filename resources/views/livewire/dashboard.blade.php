<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <livewire:greeting />

    <flux:subheading size="lg">Here's what's new with {{ $team->name }} today</flux:subheading>

    <flux:separator variant="subtle" />

    <!-- Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Active Services Card -->
        {{-- <flux:card class="space-y-6">
            <div>
                <flux:heading level="2" size="lg" class="mb-4">Active Services</flux:heading>

                <!-- For each active service group add a card -->
                <flux:card class="space-y-4">
                    <div>
                        <flux:heading level="3">Service Name</flux:heading>
                        <flux:subheading>Service Group Name</flux:subheading>
                    </div>
                    <div class="space-y-2">
                    <!-- If the service group has service fields, add a card for each -->
                        <flux:card class="space-y-2">
                            <div class="flex flex-row gap-1">
                                <flux:icon.check-badge variant="solid" class="text-emerald-600 dark:text-emerald-400" />
                                <flux:subheading size="lg">Service Name</flux:subheading>
                            </div>
                            <!-- For each active service, service field add a row -->
                            <div class="flex justify-between border-b border-dotted border-stone-200 dark:border-stone-800">
                                <flux:subheading>Service Field Name</flux:subheading>
                                <span><!-- if field is_currency -->$<!-- End if -->Field Value</span>
                            </div>
                        </flux:card>
                    <!-- End active service loop -->
                        <flux:card class="space-y-2">
                            <div class="flex flex-row gap-1">
                                <flux:icon.check-badge variant="solid" class="text-emerald-600 dark:text-emerald-400" />
                                <flux:subheading size="lg">Service Name</flux:subheading>
                            </div>
                            <!-- For each active service, service field add a row -->
                            <div class="flex justify-between border-b border-dotted border-stone-200 dark:border-stone-800">
                                <flux:subheading>Service Field Name</flux:subheading>
                                <span><!-- if field is_currency -->$<!-- End if -->Field Value</span>
                            </div>
                        </flux:card>
                    </div>
                </flux:card>
            </div>

            <flux:button variant="ghost" class="w-full">Browse All Offered Services</flux:button>
        </flux:card> --}}

        <!-- Support Tickets Card -->
        {{-- <flux:card class="space-y-6">
            <div>
                <flux:heading level="2" size="lg">Support Tickets</flux:heading>
                <flux:subheading>You have <flux:badge color="emerald" inset="top bottom">0</flux:badge> tickets waiting for your response.</flux:subheading>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Ticket</flux:table.column>
                        <flux:table.column>Subject</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                    </flux:table.columns>

                    <flux:table.row class="cursor-pointer hover:bg-stone-50 dark:hover:bg-stone-800">
                        <flux:table.cell>TICKET-0002</flux:table.cell>
                        <flux:table.cell>Can't access my files</flux:table.cell>
                        <flux:table.cell><flux:badge color="indigo" inset="top bottom">Open</flux:badge></flux:table.cell>
                    </flux:table.row>

                    <flux:table.row class="cursor-pointer hover:bg-stone-50 dark:hover:bg-stone-800">
                        <flux:table.cell>TICKET-0001</flux:table.cell>
                        <flux:table.cell>Need help with my account</flux:table.cell>
                        <flux:table.cell><flux:badge color="emerald" inset="top bottom">Closed</flux:badge></flux:table.cell>
                    </flux:table.row>
                </flux:table>
            </div>

            <flux:button variant="ghost" class="w-full">View All Tickets</flux:button>
        </flux:card> --}}

        <!-- Invoices Card -->
        {{-- <flux:card class="space-y-6">
            <div>
                <flux:heading level="2" size="lg">Invoices</flux:heading>
                <flux:subheading>You have <flux:badge color="rose" inset="top bottom">1</flux:badge> past due and <flux:badge color="emerald">0</flux:badge> unpaid invoices.</flux:subheading>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Invoice</flux:table.column>
                        <flux:table.column>Due Date</flux:table.column>
                        <flux:table.column>Amount Due</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                    </flux:table.columns>

                    <flux:table.row class="cursor-pointer hover:bg-stone-50 dark:hover:bg-stone-800">
                        <flux:table.cell>INV-0002</flux:table.cell>
                        <flux:table.cell>April 15, 2022</flux:table.cell>
                        <flux:table.cell>$150.00</flux:table.cell>
                        <flux:table.cell><flux:badge color="emerald" inset="top bottom">Paid</flux:badge></flux:table.cell>
                    </flux:table.row>

                    <flux:table.row class="cursor-pointer hover:bg-stone-50 dark:hover:bg-stone-800">
                        <flux:table.cell>INV-0001</flux:table.cell>
                        <flux:table.cell>March 31, 2022</flux:table.cell>
                        <flux:table.cell>$100.00</flux:table.cell>
                        <flux:table.cell><flux:badge color="rose" inset="top bottom">Past Due</flux:badge></flux:table.cell>
                    </flux:table.row>
                </flux:table>
            </div>

            <flux:button variant="ghost" class="w-full">View All Invoices</flux:button>
        </flux:card> --}}

        <!-- Projects Card -->
        {{-- <flux:card class="space-y-6">
            <div>
                <flux:heading level="2" size="lg">Projects</flux:heading>
                <flux:subheading>You have <flux:badge color="emerald" inset="top bottom">0</flux:badge> tasks waiting on you.</flux:subheading>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Project Name</flux:table.column>
                        <flux:table.column>Type</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                    </flux:table.columns>

                    <flux:table.row class="cursor-pointer hover:bg-stone-50 dark:hover:bg-stone-800">
                        <flux:table.cell>Project X</flux:table.cell>
                        <flux:table.cell>Website Design</flux:table.cell>
                        <flux:table.cell><flux:badge color="emerald" inset="top bottom">In Progress</flux:badge></flux:table.cell>
                    </flux:table.row>

                    <flux:table.row class="cursor-pointer hover:bg-stone-50 dark:hover:bg-stone-800">
                        <flux:table.cell>Project Y</flux:table.cell>
                        <flux:table.cell>SEO</flux:table.cell>
                        <flux:table.cell><flux:badge color="rose" inset="top bottom">On Hold</flux:badge></flux:table.cell>
                    </flux:table.row>
                </flux:table>
            </div>

            <flux:button variant="ghost" class="w-full">View All Projects</flux:button>
        </flux:card> --}}

        <!-- Licenses Card -->
        @if($licenses->isNotEmpty())
            <flux:card class="space-y-6">
                <div>
                    <flux:heading level="2" size="lg">Licenses</flux:heading>
                    <flux:subheading>You have <flux:badge color="amber" inset="top bottom">{{ $licenses->count() }}</flux:badge> annual licenses coming due for renewal.</flux:subheading>

                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>License</flux:table.column>
                            <flux:table.column>Renewal Date</flux:table.column>
                            <flux:table.column>Manager</flux:table.column>
                        </flux:table.columns>

                        @foreach($licenses as $license)
                            <flux:table.row class="cursor-pointer hover:bg-stone-50 dark:hover:bg-stone-800">
                                <flux:table.cell>{{ $license->name }}</flux:table.cell>
                                <flux:table.cell>{{ $license->next_renewal }}</flux:table.cell>
                                <flux:table.cell><flux:badge color="emerald" inset="top bottom">Stoute.co</flux:badge></flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table>
                </div>

                <flux:button variant="ghost" class="w-full">View All Licenses</flux:button>
            </flux:card>
        @endif

        <!-- Upcoming Holidays Card -->
        @if($upcomingHolidays->isNotEmpty())
            <flux:card class="space-y-6">
                <div>
                    <div class="flex flex-row items-center justify-between">
                        <flux:heading level="2" size="lg">Upcoming Holidays (< 30 days)</flux:heading>
                        <flux:badge color="green" inset="top bottom">{{ $upcomingHolidays->count() }}</flux:badge>
                    </div>
                    <flux:subheading>Start planning your marketing for these upcoming holidays.</flux:subheading>
                </div>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Holiday</flux:table.column>
                        <flux:table.column>Date</flux:table.column>
                        <flux:table.column>Related Country</flux:table.column>
                        <flux:table.column></flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @foreach($upcomingHolidays as $holiday)
                            <flux:table.row class="cursor-pointer hover:bg-stone-50 dark:hover:bg-stone-800">
                                <flux:table.cell>{{ $holiday->name }}</flux:table.cell>
                                <flux:table.cell>{{ $holiday->date }}</flux:table.cell>
                                <flux:table.cell>{{ $holiday->country->name }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:button variant="ghost" inset="top bottom" :href="route('holidays.show', $holiday->id)">View</flux:button>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>

                <flux:button variant="ghost" :href="route('holidays.index')" class="w-full">View All Holidays</flux:button>
            </flux:card>
        @endif
    </div>
</div>