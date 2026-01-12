<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    // Define your public properties here.
    public string $notify_send_maintenance_report = 'monthly';
    public bool $notify_send_downtime_notifications = true;
    public bool $notify_send_team_support_tickets = true;
    public bool $notify_send_own_support_tickets = true;
    public bool $notify_send_license_renewals = true;
    public bool $notify_send_domain_renewals = true;
    public bool $notify_send_invoice_reminders = true;
    public bool $notify_send_new_feature_updates = true;
    public bool $notify_send_security_alerts = true;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();
        $currentTeam = $user->currentTeam()->first();
        $teamMember = $currentTeam->members()->where('user_id', $user->id)->first();

        $this->notify_send_maintenance_report = $teamMember->pivot->notify_send_maintenance_report;
        $this->notify_send_downtime_notifications = $teamMember->pivot->notify_send_downtime_notifications;
        $this->notify_send_team_support_tickets = $teamMember->pivot->notify_send_team_support_tickets;
        $this->notify_send_own_support_tickets = $teamMember->pivot->notify_send_own_support_tickets;
        $this->notify_send_license_renewals = $teamMember->pivot->notify_send_license_renewals;
        $this->notify_send_domain_renewals = $teamMember->pivot->notify_send_domain_renewals;
        $this->notify_send_invoice_reminders = $teamMember->pivot->notify_send_invoice_reminders;
        $this->notify_send_new_feature_updates = $teamMember->pivot->notify_send_new_feature_updates;
        $this->notify_send_security_alerts = $teamMember->pivot->notify_send_security_alerts;
    }

    /**
     * Update the notification settings for the currently authenticated user.
     */
    public function updateNotificationSettings(): void
    {
        $user = Auth::user();
        $currentTeam = $user->currentTeam()->first();

        $currentTeam->members()->updateExistingPivot($user->id, [
            'notify_send_maintenance_report' => $this->notify_send_maintenance_report,
            'notify_send_downtime_notifications' => $this->notify_send_downtime_notifications,
            'notify_send_team_support_tickets' => $this->notify_send_team_support_tickets,
            'notify_send_own_support_tickets' => $this->notify_send_own_support_tickets,
            'notify_send_license_renewals' => $this->notify_send_license_renewals,
            'notify_send_domain_renewals' => $this->notify_send_domain_renewals,
            'notify_send_invoice_reminders' => $this->notify_send_invoice_reminders,
            'notify_send_new_feature_updates' => $this->notify_send_new_feature_updates,
            'notify_send_security_alerts' => $this->notify_send_security_alerts,
        ]);

        //session()->flash('message', 'Notification settings updated successfully.');
        Flux::toast(heading: 'Changes Saved', text: 'Notification settings updated successfully.', variant: 'success');
    }

    public function render(): mixed
    {
        return view('livewire.settings.team.notifications');
    }
}; ?>

<div class="flex flex-col items-start">
    @include('partials.settings-heading')

    <x-settings.layout heading="{{ __('Notifications') }}" subheading="{{ __('Update the notification settings for your account') }}">
        <form wire:submit.prevent="updateNotificationSettings" class="my-6 w-full space-y-6">
            <flux:select wire:model="notify_send_maintenance_report" label="Send Maintenance Report" placeholder="Select your preferred frequency">
                <flux:select.option value="no">Never</flux:select.option>
                <flux:select.option value="monthly">Monthly</flux:select.option>
                <flux:select.option value="quarterly">Quarterly</flux:select.option>
                <flux:select.option value="semi-annually">Semi-Annually</flux:select.option>
                <flux:select.option value="annually">Annually</flux:select.option>
            </flux:select>
            <flux:checkbox.group label="Notification Subscriptions">
                <flux:checkbox 
                    wire:model="notify_send_downtime_notifications"
                    label="Send Downtime Notifications"
                    description="Receive notifications when a site you are subscribed to experiences downtime."
                />
                <flux:checkbox 
                    wire:model="notify_send_team_support_tickets"
                    label="Send Team Support Tickets"
                    description="Receive notifications when a new support ticket is created by a team member."
                />
                <flux:checkbox 
                    wire:model="notify_send_own_support_tickets"
                    label="Send Own Support Tickets" 
                    description="Receive notifications for support tickets you created."
                />
                <flux:checkbox
                    wire:model="notify_send_license_renewals"
                    label="Send License Renewals"
                    description="Receive notifications when a license is up for renewal."
                />
                <flux:checkbox
                    wire:model="notify_send_domain_renewals"
                    label="Send Domain Renewals"
                    description="Receive notifications when a domain is up for renewal."
                />
                <flux:checkbox
                    wire:model="notify_send_invoice_reminders"
                    label="Send Invoice Reminders"
                    description="Receive notifications when an invoice is created, due, paid, or becomes past due."
                />
                <flux:checkbox
                    wire:model="notify_send_new_feature_updates"
                    label="Send New Feature Updates"
                    description="Receive notifications when new features are added to the platform."
                />
                <flux:checkbox
                    wire:model="notify_send_security_alerts"
                    label="Send Security Alerts"
                    description="Receive notifications when a security alert is triggered."
                />
            </flux:checkbox.group>

            <flux:button type="submit" variant="primary" >Save</flux:button>
        </form>
    </x-settings.layout>
</div>
