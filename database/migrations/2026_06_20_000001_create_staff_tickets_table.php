<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();
            $table->unsignedBigInteger('employee_id')->nullable()->index(); // who raised the ticket
            $table->string('subject');
            $table->enum('type', [
                'Bug Report', 'Feature Request', 'Incident',
                'Maintenance', 'Question', 'Service Request', 'HR', 'IT', 'General'
            ])->default('General');
            $table->text('request_details')->nullable();
            $table->enum('status', ['open', 'in_progress', 'resolved', 'closed', 'cancelled'])->default('open');
            $table->enum('bussiness_impact', ['low', 'medium', 'high', 'critical'])->nullable();
            $table->string('expected_resolution_time')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable(); // employee_id of assignee
            $table->json('file')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->text('additional_note')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_tickets');
    }
};
