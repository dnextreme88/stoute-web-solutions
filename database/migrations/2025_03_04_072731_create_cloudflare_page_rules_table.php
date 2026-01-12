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
        Schema::create('cloudflare_page_rules', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('zone_id');
            $table->foreign('zone_id')->references('id')->on('cloudflare_zones')->onDelete('cascade');
            $table->json('targets');
            $table->json('actions');
            $table->integer('priority');
            $table->string('status');
            $table->datetime('created_on');
            $table->datetime('modified_on');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cloudflare_page_rules');
    }
};
