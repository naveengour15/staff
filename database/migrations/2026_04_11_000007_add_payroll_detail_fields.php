<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('half_days', 3, 1)->default(0)->after('days_present');
            $table->decimal('leave_days', 3, 1)->default(0)->after('half_days');
            $table->decimal('total_earned_days', 5, 1)->default(0)->after('leave_days');
            $table->decimal('daily_salary', 10, 2)->default(0)->after('total_earned_days');
            
            // Add unique constraint to prevent duplicates
            $table->unique(['employee_id', 'month', 'year'], 'payroll_unique_employee_month_year');
        });
    }

    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropUnique('payroll_unique_employee_month_year');
            $table->dropColumn(['half_days', 'leave_days', 'total_earned_days', 'daily_salary']);
        });
    }
};
