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
        Schema::create('fsr_customer_emi_pendings', function (Blueprint $table) {

            $table->id();

            $table->bigInteger('customer_id')->unique();

            $table->string('customer_name')->nullable();

            $table->string('imei1')->nullable();

            $table->string('imei2')->nullable();

            $table->string('email')->nullable();

            $table->string('mobile')->nullable();

            $table->date('emi_date')->nullable();

            $table->decimal('emi_amount',10,2)->nullable();

            $table->string('emi_status')->nullable();

            $table->integer('reminder_1')->default(0);
            $table->integer('reminder_2')->default(0);
            $table->integer('reminder_3')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fsr_customer_emi_pendings');
    }
};
