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
        Schema::create('fsr_clients', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('master_distributor')->nullable();

            $table->string('national_distributor')->nullable();

            $table->string('zonal_distributor')->nullable();

            $table->string('super_distributor')->nullable();

            $table->string('super_distributor_name')->nullable();

            $table->string('distributor_name')->nullable();

            $table->string('retailer')->nullable();

            $table->string('mini_retailer')->nullable();

            $table->string('shop_name')->nullable();

            $table->string('mobile')->nullable();

            $table->string('email')->nullable();

            $table->text('address_1')->nullable();

            $table->text('address_2')->nullable();

            $table->integer('city_id')->nullable();
            $table->string('city')->nullable();

            $table->integer('state_id')->nullable();
            $table->string('state')->nullable();

            $table->string('postal_code')->nullable();

            // FL
            $table->decimal('fl_credit', 12, 2)->default(0);

            $table->decimal('fl_return', 12, 2)->default(0);

            $table->decimal('fl_debit', 12, 2)->default(0);

            $table->decimal('fl_activation', 12, 2)->default(0);

            $table->decimal('fl_balance', 12, 2)->default(0);

            // APPLE
            $table->decimal('apple_credit', 12, 2)->default(0);

            $table->decimal('apple_return', 12, 2)->default(0);

            $table->decimal('apple_debit', 12, 2)->default(0);

            $table->decimal('apple_activation', 12, 2)->default(0);

            $table->decimal('apple_balance', 12, 2)->default(0);

            // Status
            $table->integer('uninstall')->default(0);

            $table->integer('inactive')->default(0);

            $table->integer('install')->default(0);

            $table->integer('total_uninstall')->default(0);

            $table->integer('total_inactive')->default(0);

            $table->integer('total_install')->default(0);

            $table->decimal('total_balance', 12, 2)->default(0);
            
            $table->integer('updated_by')->nullable(0);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fsr_clients');
    }
};