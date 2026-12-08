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
        Schema::create('payroll_arrear_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payroll_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->decimal('amount', 12, 2);
            $table->text('description')->nullable();
            $table->integer('month')->nullable();
            $table->integer('year')->nullable();        
            $table->string('status')->default('paid');
            $table->integer('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_arrear_payments');
    }
};
