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
        Schema::create('checkout_settings', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('tenant_id');

            // Checkout Options
            $table->enum('store_purchase', ['active', 'inactive'])->default('active');
            $table->enum('cash', ['active', 'inactive'])->default('active');
            $table->enum('cod', ['active', 'inactive'])->default('active');
            $table->enum('book_now', ['active', 'inactive'])->default('active');
            $table->enum('emi', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checkout_settings');
    }
};
