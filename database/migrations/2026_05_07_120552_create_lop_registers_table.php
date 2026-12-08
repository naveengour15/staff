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
        Schema::create('lop_registers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->date('date');
            $table->string('type'); // unapproved_absence, below_threshold, probation_absence
            $table->decimal('hours_worked', 5, 2)->nullable();
            $table->decimal('lop_days', 4, 2);
            $table->text('reason')->nullable();
            $table->decimal('salary_impact', 10, 2)->nullable();
            $table->foreignId('added_by')->constrained('admin_users')->onDelete('cascade');
            $table->string('tenant_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lop_registers');
    }
};
