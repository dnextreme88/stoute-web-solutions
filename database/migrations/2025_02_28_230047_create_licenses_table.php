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
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->string('name');
            $table->string('type');
            $table->text('license_key');
            $table->integer('renewal_length')->default(0); // 0 = one time purchase || 30 = monthly || 365 = yearly
            $table->date('next_renewal')->nullable();
            $table->text('description')->nullable();
            $table->string('file')->nullable();
            $table->integer('renewal_cost')->default(0)->nullable();
            $table->integer('price')->default(0)->nullable();
            $table->integer('sites_allowed')->default(0)->nullable();
            $table->boolean('company_owned')->default(false);
            $table->timestamps();

            // Add foreign key constraint
            $table->foreign('team_id')->references('id')->on('teams')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('licenses');
    }
};
