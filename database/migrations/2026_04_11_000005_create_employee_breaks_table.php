<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_breaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_id')->constrained('attendances')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->timestamp('break_start');
            $table->timestamp('break_end')->nullable();
            $table->integer('duration_minutes')->default(0);
            $table->timestamps();
            
            $table->index(['attendance_id', 'employee_id']);
            $table->index('break_start');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_breaks');
    }
};
