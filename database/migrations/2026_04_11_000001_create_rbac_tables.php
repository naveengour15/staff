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
        // Create permissions table
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "View Employees"
            $table->string('slug')->unique(); // e.g., "view-employees"
            $table->string('group'); // e.g., "employees", "payroll", "leaves"
            $table->string('description')->nullable();
            $table->string('module'); // e.g., "employees", "payroll", "attendance"
            $table->enum('action', ['view', 'create', 'edit', 'delete', 'export', 'approve']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['group', 'is_active']);
            $table->index(['module', 'action']);
        });

        // Create roles table
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., "HR Manager"
            $table->string('slug')->unique(); // e.g., "hr-manager"
            $table->string('description')->nullable();
            $table->integer('hierarchy_level')->default(0); // Higher = more powerful
            $table->boolean('is_active')->default(true);
            $table->boolean('is_system')->default(false); // System roles cannot be deleted
            $table->timestamps();
            
            $table->index('hierarchy_level');
        });

        // Create role_permissions pivot table
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            
            $table->unique(['role_id', 'permission_id']);
            $table->index('role_id');
            $table->index('permission_id');
        });

        // Create user_permissions table (for direct user permissions override)
        Schema::create('user_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_user_id')->constrained('admin_users')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_granted')->default(true); // true = grant, false = explicitly deny
            $table->timestamps();
            
            $table->unique(['admin_user_id', 'permission_id']);
            $table->index('admin_user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_permissions');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('permissions');
    }
};
