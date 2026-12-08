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
        Schema::create('task_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('task_id')->constrained()->cascadeOnDelete();

            $table->integer('employee_id')->nullable();
            $table->integer('assigned_by')->nullable();

            $table->date('work_date');

            $table->enum('status', ['pending', 'in_progress', 'completed', 'reassigned'])
                ->default('pending');

            $table->unsignedBigInteger('reassigned_from')->nullable(); // trail link

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_assignments');
    }
};
