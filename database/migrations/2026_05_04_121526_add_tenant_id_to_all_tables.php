<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'admin_users',
            'attendances',
            'audit_logs',
            'compliances',
            'departments',
            'disputes',
            'documents',
            'employees',
            'employee_breaks',
            'employee_logs',
            'holidays',
            'hr_broadcasts',
            'hr_broadcast_reads',
            'kras',
            'leaves',
            'notification_history',
            'offboardings',
            'otps',
            'payrolls',
            'permissions',
            'roles',
            'role_permissions',
            'shift_times',
            'travel_claims',
            'users',
            'user_permissions',
            'tasks',
            'task_assignments'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'tenant_id')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
                });
            }
        }
    }

    
     public function down(): void
    {
        $tables = [
            'admin_users',
            'attendances',
            'audit_logs',
            'compliances',
            'departments',
            'disputes',
            'documents',
            'employees',
            'employee_breaks',
            'employee_logs',
            'holidays',
            'hr_broadcasts',
            'hr_broadcast_reads',
            'kras',
            'leaves',
            'notification_history',
            'offboardings',
            'otps',
            'payrolls',
            'permissions',
            'roles',
            'role_permissions',
            'shift_times',
            'travel_claims',
            'users',
            'user_permissions',
            'tasks',
            'task_assignments'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'tenant_id')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropColumn('tenant_id');
                });
            }
        }
    }
};

