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
        Schema::create('leave_carry_forwards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');

             $table->date('start_date');

             $table->date('end_date');

            $table->decimal('carried_leave', 8, 1)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_carry_forwards');
    }
};
