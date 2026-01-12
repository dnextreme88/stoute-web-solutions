<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUselessFactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('useless_facts', function (Blueprint $table) {
            // Use the provided id as the primary key (32-character string)
            $table->string('id', 32)->primary();
            
            // The fact text (using text type for longer strings)
            $table->text('text');
            
            // Source name
            $table->string('source');
            
            // URL from which the fact was taken
            $table->string('source_url');
            
            // Language (assuming a two-character code)
            $table->string('language', 2);
            
            // Permalink to the fact
            $table->string('permalink');
            
            // Optional: timestamps for created_at and updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('useless_facts');
    }
}