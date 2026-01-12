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
        Schema::create('domains', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id')->nullable();
            $table->string('domain');
            $table->string('tld');
            $table->string('full_domain');
            // Creation Date
            $table->date('domain_created_at');
            // Expiration Date
            $table->date('domain_expires_at');
            // Whois Privacy
            $table->boolean('whois_privacy')->nullable();
            $table->string('whois_privacy_id')->nullable();
            $table->date('whois_privacy_expires_at')->nullable();
            // Auto Renew
            $table->boolean('auto_renew')->nullable();
            // Registrar
            $table->string('registrar');
            $table->timestamps();

            // Setup the foreign key
            $table->foreign('team_id')->references('id')->on('teams')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('domains');
    }
};
