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
        Schema::create('product_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('headline');
            $table->boolean('hidden')->default(false);
            $table->integer('sort_order');
            $table->timestamps();
        });

        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('description')->nullable();
            $table->string('type');
            $table->integer('value');
            $table->boolean('recurring')->default(false);
            $table->integer('recur_for')->default(0); // How many times will it recur
            $table->foreignId('product_group_id')->constrained()->onDelete('cascade');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->integer('max_uses')->default(0);
            $table->integer('max_uses_per_user')->default(0);
            $table->integer('current_uses')->default(0);
            $table->boolean('applies_to_upgrades')->default(true);
            $table->text('internal_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('product_groups')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->boolean('hidden')->default(false);
            $table->boolean('track_stock')->default(false);
            $table->integer('qty_on_hand')->default(0);
            $table->boolean('prorata_billing')->default(false);
            $table->integer('prorata_day')->default(0);
            $table->integer('prorata_charge_next_month_day')->default(0);
            $table->string('pay_type');
            $table->integer('qty_allowed')->default(1);
            $table->string('auto_setup')->nullable();
            $table->boolean('includes_support_time')->default(false);
            $table->integer('support_time')->default(0); // In Minutes
            $table->boolean('overages_enabled')->default(false);
            $table->integer('overage_cost')->default(0);
            $table->string('overage_interval')->default('month');
            $table->boolean('collect_taxes')->default(false);
            $table->boolean('affiliate_pay_enabled')->default(true);
            $table->string('affiliate_pay_type')->default('percentage'); // percentage or one-time
            $table->integer('affiliate_pay_amount')->default(10); // In Percentage or Pennies $1 = 100 || Default is 10%
            $table->integer('sort_order')->default(0);
            $table->boolean('is_retired')->default(false);
            $table->string('retired_message')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('tagline')->nullable();
            $table->text('short_description')->nullable();
            $table->timestamps();
        });

        Schema::create('pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('billing_cycle'); // once, monthly, quarterly, semi-annually, annually, biennially, triennially, four-year, five-year, six-year, seven-year, eight-year, nine-year, ten-year
            $table->integer('setup_fee')->nullable(); // in cents $2.50 = 250
            $table->integer('price')->nullable();
            $table->integer('monthly_setup_fee')->nullable();
            $table->integer('monthly_price')->nullable();
            $table->integer('quarterly_setup_fee')->nullable();
            $table->integer('quarterly_price')->nullable();
            $table->integer('semi_annual_setup_fee')->nullable();
            $table->integer('semi_annual_price')->nullable();
            $table->integer('annual_setup_fee')->nullable();
            $table->integer('annual_price')->nullable();
            $table->integer('biennial_setup_fee')->nullable();
            $table->integer('biennial_price')->nullable();
            $table->integer('triennial_setup_fee')->nullable();
            $table->integer('triennial_price')->nullable();
            $table->integer('four_year_setup_fee')->nullable();
            $table->integer('four_year_price')->nullable();
            $table->integer('five_year_setup_fee')->nullable();
            $table->integer('five_year_price')->nullable();
            $table->integer('six_year_setup_fee')->nullable();
            $table->integer('six_year_price')->nullable();
            $table->integer('seven_year_setup_fee')->nullable();
            $table->integer('seven_year_price')->nullable();
            $table->integer('eight_year_setup_fee')->nullable();
            $table->integer('eight_year_price')->nullable();
            $table->integer('nine_year_setup_fee')->nullable();
            $table->integer('nine_year_price')->nullable();
            $table->integer('ten_year_setup_fee')->nullable();
            $table->integer('ten_year_price')->nullable();
            $table->timestamps();
        });

        Schema::create('order_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('color');
            $table->boolean('show_pending')->default(false);
            $table->boolean('show_active')->default(false);
            $table->boolean('show_canceled')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        DB::table('order_statuses')->insert([
            ['name' => 'Pending', 'color' => '#cc0000', 'show_pending' => true, 'sort_order' => 10],
            ['name' => 'Active', 'color' => '#779500', 'show_active' => true, 'sort_order' => 20],
            ['name' => 'Canceled', 'color' => '#888888', 'show_canceled' => true, 'sort_order' => 30],
            ['name' => 'Fraud', 'color' => '#000000', 'show_canceled' => true, 'sort_order' => 40],
            ['name' => 'Building', 'color' => '#ffc403', 'show_pending' => true, 'sort_order' => 15]
        ]);
        
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
        
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('order_number')->unique();
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->dateTime('date');
            $table->foreignId('promo_code_id')->nullable()->constrained('promo_codes')->onDelete('set null');
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->text('client_notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->foreignId('status_id')->constrained('order_statuses')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('team_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('domain_id')->constrained('domains')->onDelete('cascade');
            $table->foreignId('promo_code_id')->nullable()->constrained('promo_codes')->onDelete('set null');
            $table->integer('qty')->default(1);
            $table->integer('first_payment')->default(0);
            $table->integer('amount')->default(0);
            $table->integer('billing_cycle')->default(0);
            $table->date('next_due_date');
            $table->date('next_invoice_date');
            $table->boolean('is_terminated')->default(false);
            $table->date('termination_date');
            $table->string('status');
            $table->text('invoice_notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->integer('promo_count')->default(0); // How many times has the promo code been applied to the service?
            $table->boolean('is_suspended')->default(false);
            $table->text('suspend_reason')->nullable();
            $table->boolean('override_auto_suspend')->default(false);
            $table->date('override_suspend_until');
            $table->timestamps();
        });

        Schema::create('user_interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_groups_id')->constrained('product_groups')->onDelete('cascade');
            $table->integer('views')->default(0);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_interests');
        Schema::dropIfExists('team_services');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('order_statuses');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('pricing');
        Schema::dropIfExists('products');
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('product_groups');
    }
};
