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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_name');
            $table->decimal('monthly_plan_price', 10, 2);
            $table->decimal('monthly_offer_price', 10, 2);
            $table->decimal('quarterly_plan_price', 10, 2)->default(0.00);
            $table->decimal('quarterly_offer_price', 10, 2)->default(0.00);
            $table->decimal('annually_plan_price', 10, 2);
            $table->decimal('annually_offer_price', 10, 2);
            $table->integer('sms')->default(0);
            $table->integer('email')->default(0);
            $table->integer('whatsapp')->default(0);
            $table->json('plan_services')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
