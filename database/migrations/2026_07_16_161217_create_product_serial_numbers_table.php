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
        Schema::create('product_serial_numbers', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')
                ->nullable();

            $table->unsignedBigInteger('category_id')
                ->nullable();

            $table->unsignedBigInteger('sub_category_id')
                ->nullable();

            $table->unsignedBigInteger('product_id')
                ->nullable();

            $table->unsignedBigInteger('dealer_id')
                ->nullable();

            $table->string('serial_no')->unique();

            $table->enum('status', [
                'in_stock',
                'dispatched',
                'installed',
                'in_service',
            ])->default('in_stock');

            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_serial_numbers');
    }
};