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
        Schema::create('appraisals', function (Blueprint $table) {
            $table->id(); // Primary key - never nullable
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->string('employee_code')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('current_role_id')->nullable();
            $table->date('effective_date')->nullable();
            $table->decimal('current_salary', 10, 2)->nullable();
            $table->decimal('new_salary', 10, 2)->nullable();
            $table->enum('promotion', ['Yes', 'No'])->default('No')->nullable();
            $table->unsignedBigInteger('updated_role_id')->nullable();
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending')->nullable();
            $table->unsignedBigInteger('reporting_manager_id')->nullable();
            $table->unsignedBigInteger('updated_by_id')->nullable();
            $table->string('updated_by_name')->nullable();
            $table->unsignedBigInteger('updated_by_role_id')->nullable();
            $table->timestamp('updated_date')->useCurrent()->nullable();
            $table->text('promotion_remark')->nullable();
            $table->string('region')->nullable();
            $table->timestamps(); // created_at & updated_at - handled separately
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appraisals');
    }
};