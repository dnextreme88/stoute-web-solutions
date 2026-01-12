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
        Schema::create('wp_umbrella_projects', function (Blueprint $table) {
            $table->id();
            $table->string('base_url');
            $table->string('name');
            $table->string('source_domain');
            $table->string('hosting');
            $table->boolean('is_currently_down');
            $table->integer('count_php_issues');
            $table->datetime('latest_downtime')->nullable();
            $table->float('latest_ping', precision: 6)->nullable();
            $table->decimal('latest_performance_score', total: 4, places: 2)->nullable();
            $table->decimal('latest_performance_score_mobile', total: 4, places: 2)->nullable();
            $table->integer('user_id_wp_login')->nullable();
            $table->boolean('starred');
            $table->integer('wpu_user_id');
            $table->json('labels');
            $table->json('plugins');
            $table->json('themes');
            $table->json('warnings');
            $table->json('last_synchronization');
            $table->json('vulnerabilities');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wp_umbrella_projects');
    }
};
