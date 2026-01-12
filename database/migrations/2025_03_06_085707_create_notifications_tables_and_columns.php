<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->boolean('notify_send_newsletters')->default(true); // Send out newsletters
            $table->boolean('notify_send_marketing_emails')->default(true); // Send out marketing emails
            $table->timestamp('marketing_opt_in_at')->nullable(); // When the user opted in to marketing emails
            $table->timestamp('marketing_opt_out_at')->nullable(); // When the user opted out of marketing emails
            $table->timestamps();
        });

        // Add the notifications to the existing teams table
        Schema::table('team_members', function (Blueprint $table) {
            $table->enum('notify_send_maintenance_report', ['no', 'monthly', 'quarterly', 'semi-annually', 'annually'])->default('monthly')->after('role');
            $table->boolean('notify_send_downtime_notifications')->default(true)->after('role');
            $table->boolean('notify_send_team_support_tickets')->default(true)->after('role');
            $table->boolean('notify_send_own_support_tickets')->default(true)->after('role');
            $table->boolean('notify_send_license_renewals')->default(true)->after('role');
            $table->boolean('notify_send_domain_renewals')->default(true)->after('role');
            $table->boolean('notify_send_invoice_reminders')->default(true)->after('role');
            $table->boolean('notify_send_new_feature_updates')->default(true)->after('role');
            $table->boolean('notify_send_security_alerts')->default(true)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};
