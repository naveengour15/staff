<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('offboardings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->unique()->constrained()->cascadeOnDelete();
            $table->date('resignation_date');
            $table->date('last_working_day')->nullable();
            $table->unsignedInteger('notice_days')->default(0);
            $table->unsignedInteger('working_days_served')->default(0);
            $table->boolean('fnf_eligible')->default(false);
            $table->decimal('fnf_amount', 10, 2)->nullable();
            $table->timestamp('fnf_processed_at')->nullable();
            $table->boolean('assets_returned')->default(false);
            $table->boolean('exit_interview_done')->default(false);
            $table->enum('status', ['initiated','notice_period','settled','complete'])->default('initiated');
            $table->foreignId('initiated_by')->nullable()->constrained('admin_users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offboardings');
    }
};