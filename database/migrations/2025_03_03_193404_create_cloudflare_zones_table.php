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
        Schema::create('cloudflare_zones', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('status');
            $table->boolean('paused');
            $table->string('type');
            $table->json('name_servers');
            $table->json('original_name_servers');
            $table->string('original_registrar')->nullable();
            $table->string('original_dnshost')->nullable();
            $table->json('meta');
            $table->json('owner');
            $table->json('account');
            $table->json('permissions');
            $table->json('plan');

            $table->datetime('created_on');
            $table->datetime('modified_on');
            $table->datetime('activated_on');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cloudflare_zones');
    }
};
