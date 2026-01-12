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
        Schema::create('holiday_countries', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->boolean('is_used')->default(false);
            $table->json('codes');
            $table->json('languages');
            $table->json('currencies');
            $table->string('flag');
            $table->json('subdivisions');
            $table->json('weekend');
            $table->timestamps();
        });
        
        Schema::create('holidays', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->boolean('is_public')->default(false);
            $table->date('date');
            $table->date('observed_date');
            $table->unsignedBigInteger('country_id');
            $table->text('about')->nullable();
            $table->timestamps();
            
            $table->foreign('country_id')->references('id')->on('holiday_countries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('holiday_countries');
    }
};
