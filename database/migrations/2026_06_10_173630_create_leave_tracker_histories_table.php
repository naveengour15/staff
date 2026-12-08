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
        Schema::create('leave_tracker_histories', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('leave_tracker_id')->nullable();

            $table->enum('month', [
                'JAN',
                'FEB',
                'MAR',
                'APR',
                'MAY',
                'JUN',
                'JUL',
                'AUG',
                'SEP',
                'OCT',
                'NOV',
                'DEC'
            ])->nullable();

            $table->unsignedSmallInteger('year')->nullable();

            $table->decimal('carried_fwd', 8, 2)->nullable();
            $table->decimal('total_entitled', 8, 2)->nullable();
            $table->decimal('used', 8, 2)->nullable();
            $table->decimal('pending', 8, 2)->nullable();
            $table->decimal('balance', 8, 2)->nullable();

            $table->enum('status', [
                'Active',
                'Inactive'
            ])->default('Active');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_tracker_histories');
    }
};