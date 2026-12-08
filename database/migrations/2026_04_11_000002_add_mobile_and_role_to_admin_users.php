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
        // Add mobile number and role_id to admin_users table
        Schema::table('admin_users', function (Blueprint $table) {
            $table->string('mobile')->nullable()->after('email');
            $table->foreignId('role_id')->nullable()->after('role')->constrained('roles')->nullOnDelete();
            $table->string('employee_code')->nullable()->after('role_id');
            $table->json('department_access')->nullable()->change();
            
            $table->index('mobile');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['mobile', 'role_id', 'employee_code']);
        });
    }
};
