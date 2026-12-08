<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ── CREATE PERMISSIONS ──────────────────────────────────────
        
        $permissions = [
            // Employee Management
            ['name' => 'View Employees', 'slug' => 'view-employees', 'group' => 'employees', 'module' => 'employees', 'action' => 'view', 'description' => 'Can view employee list and details'],
            ['name' => 'Create Employee', 'slug' => 'create-employees', 'group' => 'employees', 'module' => 'employees', 'action' => 'create', 'description' => 'Can create new employees'],
            ['name' => 'Edit Employee', 'slug' => 'edit-employees', 'group' => 'employees', 'module' => 'employees', 'action' => 'edit', 'description' => 'Can edit employee information'],
            ['name' => 'Delete Employee', 'slug' => 'delete-employees', 'group' => 'employees', 'module' => 'employees', 'action' => 'delete', 'description' => 'Can delete employees'],
            ['name' => 'Export Employees', 'slug' => 'export-employees', 'group' => 'employees', 'module' => 'employees', 'action' => 'export', 'description' => 'Can export employee data'],

            // Leave Management
            ['name' => 'View Leaves', 'slug' => 'view-leaves', 'group' => 'leaves', 'module' => 'leaves', 'action' => 'view', 'description' => 'Can view leave requests'],
            ['name' => 'Create Leave', 'slug' => 'create-leaves', 'group' => 'leaves', 'module' => 'leaves', 'action' => 'create', 'description' => 'Can create leave requests'],
            ['name' => 'Edit Leaves', 'slug' => 'edit-leaves', 'group' => 'leaves', 'module' => 'leaves', 'action' => 'edit', 'description' => 'Can edit leave requests'],
            ['name' => 'Delete Leaves', 'slug' => 'delete-leaves', 'group' => 'leaves', 'module' => 'leaves', 'action' => 'delete', 'description' => 'Can delete leave requests'],
            ['name' => 'Approve Leaves', 'slug' => 'approve-leaves', 'group' => 'leaves', 'module' => 'leaves', 'action' => 'approve', 'description' => 'Can approve/reject leave requests'],

            // Payroll Management
            ['name' => 'View Payroll', 'slug' => 'view-payroll', 'group' => 'payroll', 'module' => 'payroll', 'action' => 'view', 'description' => 'Can view payroll information'],
            ['name' => 'Create Payroll', 'slug' => 'create-payroll', 'group' => 'payroll', 'module' => 'payroll', 'action' => 'create', 'description' => 'Can create payroll entries'],
            ['name' => 'Edit Payroll', 'slug' => 'edit-payroll', 'group' => 'payroll', 'module' => 'payroll', 'action' => 'edit', 'description' => 'Can edit payroll entries'],
            ['name' => 'Delete Payroll', 'slug' => 'delete-payroll', 'group' => 'payroll', 'module' => 'payroll', 'action' => 'delete', 'description' => 'Can delete payroll entries'],
            ['name' => 'Export Payroll', 'slug' => 'export-payroll', 'group' => 'payroll', 'module' => 'payroll', 'action' => 'export', 'description' => 'Can export payroll data'],

            // Attendance Management
            ['name' => 'View Attendance', 'slug' => 'view-attendance', 'group' => 'attendance', 'module' => 'attendance', 'action' => 'view', 'description' => 'Can view attendance records'],
            ['name' => 'Create Attendance', 'slug' => 'create-attendance', 'group' => 'attendance', 'module' => 'attendance', 'action' => 'create', 'description' => 'Can create attendance entries'],
            ['name' => 'Edit Attendance', 'slug' => 'edit-attendance', 'group' => 'attendance', 'module' => 'attendance', 'action' => 'edit', 'description' => 'Can edit attendance records'],
            ['name' => 'Delete Attendance', 'slug' => 'delete-attendance', 'group' => 'attendance', 'module' => 'attendance', 'action' => 'delete', 'description' => 'Can delete attendance records'],
            ['name' => 'Export Attendance', 'slug' => 'export-attendance', 'group' => 'attendance', 'module' => 'attendance', 'action' => 'export', 'description' => 'Can export attendance data'],

            // Travel Claims
            ['name' => 'View Travel', 'slug' => 'view-travel', 'group' => 'travel', 'module' => 'travel', 'action' => 'view', 'description' => 'Can view travel claims'],
            ['name' => 'Create Travel', 'slug' => 'create-travel', 'group' => 'travel', 'module' => 'travel', 'action' => 'create', 'description' => 'Can create travel claims'],
            ['name' => 'Edit Travel', 'slug' => 'edit-travel', 'group' => 'travel', 'module' => 'travel', 'action' => 'edit', 'description' => 'Can edit travel claims'],
            ['name' => 'Delete Travel', 'slug' => 'delete-travel', 'group' => 'travel', 'module' => 'travel', 'action' => 'delete', 'description' => 'Can delete travel claims'],
            ['name' => 'Approve Travel', 'slug' => 'approve-travel', 'group' => 'travel', 'module' => 'travel', 'action' => 'approve', 'description' => 'Can approve travel claims'],

            // Performance Management
            ['name' => 'View Performance', 'slug' => 'view-performance', 'group' => 'performance', 'module' => 'performance', 'action' => 'view', 'description' => 'Can view performance records'],
            ['name' => 'Create Performance', 'slug' => 'create-performance', 'group' => 'performance', 'module' => 'performance', 'action' => 'create', 'description' => 'Can create performance reviews'],
            ['name' => 'Edit Performance', 'slug' => 'edit-performance', 'group' => 'performance', 'module' => 'performance', 'action' => 'edit', 'description' => 'Can edit performance records'],
            ['name' => 'Delete Performance', 'slug' => 'delete-performance', 'group' => 'performance', 'module' => 'performance', 'action' => 'delete', 'description' => 'Can delete performance records'],

            // Compliance & Legal
            ['name' => 'View Compliance', 'slug' => 'view-compliance', 'group' => 'compliance', 'module' => 'compliance', 'action' => 'view', 'description' => 'Can view compliance records'],
            ['name' => 'Edit Compliance', 'slug' => 'edit-compliance', 'group' => 'compliance', 'module' => 'compliance', 'action' => 'edit', 'description' => 'Can edit compliance records'],
            ['name' => 'Export Compliance', 'slug' => 'export-compliance', 'group' => 'compliance', 'module' => 'compliance', 'action' => 'export', 'description' => 'Can export compliance data'],

            // Disputes
            ['name' => 'View Disputes', 'slug' => 'view-disputes', 'group' => 'disputes', 'module' => 'disputes', 'action' => 'view', 'description' => 'Can view disputes'],
            ['name' => 'Create Dispute', 'slug' => 'create-disputes', 'group' => 'disputes', 'module' => 'disputes', 'action' => 'create', 'description' => 'Can create disputes'],
            ['name' => 'Edit Disputes', 'slug' => 'edit-disputes', 'group' => 'disputes', 'module' => 'disputes', 'action' => 'edit', 'description' => 'Can edit disputes'],
            ['name' => 'Delete Disputes', 'slug' => 'delete-disputes', 'group' => 'disputes', 'module' => 'disputes', 'action' => 'delete', 'description' => 'Can delete disputes'],

            // Reports
            ['name' => 'View Reports', 'slug' => 'view-reports', 'group' => 'reports', 'module' => 'reports', 'action' => 'view', 'description' => 'Can view reports'],
            ['name' => 'Export Reports', 'slug' => 'export-reports', 'group' => 'reports', 'module' => 'reports', 'action' => 'export', 'description' => 'Can export reports'],

            // User & Role Management
            ['name' => 'View Users', 'slug' => 'view-users', 'group' => 'users', 'module' => 'users', 'action' => 'view', 'description' => 'Can view users'],
            ['name' => 'Create Users', 'slug' => 'create-users', 'group' => 'users', 'module' => 'users', 'action' => 'create', 'description' => 'Can create users'],
            ['name' => 'Edit Users', 'slug' => 'edit-users', 'group' => 'users', 'module' => 'users', 'action' => 'edit', 'description' => 'Can edit users'],
            ['name' => 'Delete Users', 'slug' => 'delete-users', 'group' => 'users', 'module' => 'users', 'action' => 'delete', 'description' => 'Can delete users'],
            ['name' => 'View Roles', 'slug' => 'view-roles', 'group' => 'roles', 'module' => 'roles', 'action' => 'view', 'description' => 'Can view roles'],
            ['name' => 'Create Roles', 'slug' => 'create-roles', 'group' => 'roles', 'module' => 'roles', 'action' => 'create', 'description' => 'Can create roles'],
            ['name' => 'Edit Roles', 'slug' => 'edit-roles', 'group' => 'roles', 'module' => 'roles', 'action' => 'edit', 'description' => 'Can edit roles'],
            ['name' => 'Delete Roles', 'slug' => 'delete-roles', 'group' => 'roles', 'module' => 'roles', 'action' => 'delete', 'description' => 'Can delete roles'],

            // Offboarding
            ['name' => 'View Offboarding', 'slug' => 'view-offboarding', 'group' => 'offboarding', 'module' => 'offboarding', 'action' => 'view', 'description' => 'Can view offboarding records'],
            ['name' => 'Create Offboarding', 'slug' => 'create-offboarding', 'group' => 'offboarding', 'module' => 'offboarding', 'action' => 'create', 'description' => 'Can create offboarding entries'],
            ['name' => 'Edit Offboarding', 'slug' => 'edit-offboarding', 'group' => 'offboarding', 'module' => 'offboarding', 'action' => 'edit', 'description' => 'Can edit offboarding records'],
            ['name' => 'Delete Offboarding', 'slug' => 'delete-offboarding', 'group' => 'offboarding', 'module' => 'offboarding', 'action' => 'delete', 'description' => 'Can delete offboarding records'],
            ['name' => 'Approve Offboarding', 'slug' => 'approve-offboarding', 'group' => 'offboarding', 'module' => 'offboarding', 'action' => 'approve', 'description' => 'Can approve offboarding'],

            // Communication
            ['name' => 'View Communication', 'slug' => 'view-communication', 'group' => 'communication', 'module' => 'communication', 'action' => 'view', 'description' => 'Can view communications'],
            ['name' => 'Create Communication', 'slug' => 'create-communication', 'group' => 'communication', 'module' => 'communication', 'action' => 'create', 'description' => 'Can create communications'],
            ['name' => 'Delete Communication', 'slug' => 'delete-communication', 'group' => 'communication', 'module' => 'communication', 'action' => 'delete', 'description' => 'Can delete communications'],
        ];

        foreach ($permissions as $perm) {
            Permission::create($perm);
        }

        $this->command->info('✓ Permissions created: ' . Permission::count());

        // ── CREATE ROLES ────────────────────────────────────────────

        // Super Admin (system role - has all permissions)
        $superAdmin = Role::create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'description' => 'Full system access with all permissions',
            'hierarchy_level' => 100,
            'is_system' => true,
        ]);
        $superAdmin->syncPermissions(Permission::all()->pluck('id')->toArray());

        // HR Manager
        $hrManager = Role::create([
            'name' => 'HR Manager',
            'slug' => 'hr-manager',
            'description' => 'Full HR department access with management permissions',
            'hierarchy_level' => 80,
            'is_system' => true,
        ]);
        
        $hrPermissions = Permission::whereIn('module', [
            'employees', 'leaves', 'payroll', 'attendance', 'travel',
            'performance', 'compliance', 'disputes', 'reports', 'offboarding', 'communication'
        ])->pluck('id')->toArray();
        
        $hrManager->syncPermissions($hrPermissions);

        // Manager
        $manager = Role::create([
            'name' => 'Manager',
            'slug' => 'manager',
            'description' => 'Can view and approve team-related activities',
            'hierarchy_level' => 60,
            'is_system' => true,
        ]);

        $managerPermissions = Permission::whereIn('action', ['view', 'approve'])
            ->pluck('id')->toArray();
        
        $manager->syncPermissions($managerPermissions);

        // HR Executive
        $hrExecutive = Role::create([
            'name' => 'HR Executive',
            'slug' => 'hr-executive',
            'description' => 'Can perform day-to-day HR operations',
            'hierarchy_level' => 40,
            'is_system' => true,
        ]);

        $hrExecPermissions = Permission::whereIn('module', [
            'employees', 'leaves', 'attendance', 'communication'
        ])->whereIn('action', ['view', 'create', 'edit'])
            ->pluck('id')->toArray();
        
        $hrExecutive->syncPermissions($hrExecPermissions);

        // Read Only
        $readOnly = Role::create([
            'name' => 'Read Only',
            'slug' => 'read-only',
            'description' => 'Can only view data, no editing permissions',
            'hierarchy_level' => 10,
            'is_system' => true,
        ]);

        $readOnlyPermissions = Permission::where('action', 'view')
            ->pluck('id')->toArray();
        
        $readOnly->syncPermissions($readOnlyPermissions);

        $this->command->info('✓ Roles created: ' . Role::count());
        $this->command->info('✓ RBAC setup completed successfully!');
    }
}
