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
        Schema::create('fsr_customer_guarantors', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('refrensh_id');
            $table->unsignedBigInteger('customer_id');
            $table->string('guarantor_mobile', 20);
            $table->string('guarantor_name');            
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fsr_customer_guarantors');
    }
};