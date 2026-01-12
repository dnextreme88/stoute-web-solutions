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
        Schema::create('quote_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('color');
            $table->integer('sort_order');
            $table->timestamps();
        });

        DB::table('quote_statuses')->insert([
            ['name' => 'Draft', 'color' => 'gray', 'sort_order' => 10],
            ['name' => 'Sent', 'color' => 'blue', 'sort_order' => 20],
            ['name' => 'On Hold', 'color' => 'yellow', 'sort_order' => 30],
            ['name' => 'Accepted', 'color' => 'green', 'sort_order' => 40],
            ['name' => 'Declined', 'color' => 'red', 'sort_order' => 50],
            ['name' => 'Expired', 'color' => 'gray', 'sort_order' => 60]
        ]);

        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->foreignId('quote_status_id')->constrained('quote_statuses')->onDelete('cascade');
            $table->dateTime('valid_until');
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->boolean('taxed')->default(false);
            $table->integer('subtotal'); // in cents $1 = 100
            $table->integer('tax'); // in cents $1 = 100
            $table->integer('total'); // in cents $1 = 100
            $table->text('proposal')->nullable();
            $table->text('client_notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->dateTime('sent_at')->nullable();
            $table->dateTime('accepted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained('quotes')->onDelete('cascade');
            $table->string('description');
            $table->integer('quantity');
            $table->integer('unit_price');
            $table->integer('discount');
            $table->boolean('taxable');
            $table->integer('sort_order');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_statuses');
        Schema::dropIfExists('quotes');
        Schema::dropIfExists('quote_items');
    }
};
