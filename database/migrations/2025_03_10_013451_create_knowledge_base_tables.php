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
        Schema::create('kb_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 128)
                ->unique();
            $table->text('slug');
            $table->timestamps();
        });

        Schema::create('kb_articles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kb_category_id');
            $table->foreign('kb_category_id')
                ->references('id')
                ->on('kb_categories');
            $table->string('title', 128);
            $table->text('slug');
            $table->string('summary', 128)
                ->nullable();
            $table->text('content');
            $table->string('status', 32);
            $table->text('tags')
                ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kb_articles');

        Schema::dropIfExists('kb_categories');
    }
};
