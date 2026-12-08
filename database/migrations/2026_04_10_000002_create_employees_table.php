<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code')->unique()->nullable();
            $table->string('full_name');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Non-Binary', 'Prefer not to say'])->nullable();
            $table->string('category')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('phone', 20);
            $table->string('email')->unique();
            $table->text('current_address')->nullable();
            $table->string('current_city')->nullable();
            $table->string('current_state')->nullable();
            $table->string('current_zip', 10)->nullable();
            $table->string('current_country', 60)->default('India');
            $table->text('permanent_address')->nullable();
            $table->string('permanent_city')->nullable();
            $table->string('permanent_state')->nullable();
            $table->string('permanent_zip', 10)->nullable();
            $table->string('permanent_country', 60)->default('India');
            $table->string('aadhaar_number', 20)->nullable();
            $table->string('pan_number', 12)->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_holder')->nullable();
            $table->string('account_number', 25)->nullable();
            $table->string('ifsc_code', 15)->nullable();
            $table->string('nominee_name')->nullable();
            $table->string('nominee_relation')->nullable();
            $table->string('emergency_name')->nullable();
            $table->string('emergency_phone', 20)->nullable();
            $table->string('emergency_relation')->nullable();
            $table->string('position');
            $table->string('department');
            $table->enum('employment_type', ['Full-Time','Part-Time','Contractual','Intern','Probation'])->default('Full-Time');
            $table->date('date_of_joining');
            $table->string('reporting_manager')->nullable();
            $table->decimal('gross_salary', 10, 2)->default(0);
            $table->enum('status', ['active','probation','notice_period','exited'])->default('probation');
            $table->boolean('is_fresher')->default(false);
            $table->string('last_employer')->nullable();
            $table->string('last_job_title')->nullable();
            $table->date('emp_start_date')->nullable();
            $table->date('emp_end_date')->nullable();
            $table->text('responsibilities')->nullable();
            $table->text('reason_for_leaving')->nullable();
            $table->string('onboarding_token')->unique()->nullable();
            $table->timestamp('onboarding_completed_at')->nullable();
            $table->date('probation_end_date')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};