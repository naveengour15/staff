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
        Schema::create('fsr_customers', function (Blueprint $table) {
            $table->id();

            $table->string('customer_id')->nullable()->index();
            $table->string('customer_name')->nullable();
            $table->string('mobile')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();

            $table->string('product_type')->nullable();

            $table->string('imei1')->nullable();
            $table->string('imei2')->nullable();
            $table->string('serial_number')->nullable();

            $table->string('city')->nullable();

            $table->string('guarantor_name')->nullable();
            $table->string('guarantor_mobile')->nullable();

            $table->string('profile_photo')->nullable();
            $table->string('signature_photo')->nullable();

            $table->string('tax_identity1_front_photo')->nullable();
            $table->string('tax_identity1_back_photo')->nullable();
            $table->string('tax_identity2_front_photo')->nullable();
            $table->string('tax_identity2_back_photo')->nullable();

            $table->enum('status', ['active', 'inactive'])
                  ->default('inactive');
            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fsr_customers');
    }
};