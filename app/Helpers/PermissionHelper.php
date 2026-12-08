<?php

namespace App\Helpers;

use App\Models\Employee;
use App\Models\ModuleRolePermission;
use App\Models\servicecenter\ServiceCenterStaff;
use App\Models\servicecenter\ServiceCenter;
use App\Models\servicecenter\ServiceTicket;

class PermissionHelper
{
    public static function checkPermission($module, $permission)
    {
        $user = auth()->user();
        $tenantId = getTenantId();

        if (!$user) {
            return false;
        }

        if ($user->role_id == 1) {
            return true;
        }

        $modulePermission = ModuleRolePermission::where('employee_id', $user->id)
            ->where('module_name', $module)
            ->where('tenant_id', $tenantId)
            ->whereNull('deleted_at')
            ->first();
           

        if (!$modulePermission) {
            return false;
        }

        return (int) $modulePermission->$permission === 1;
    }

    public static function getModule($module)
    {
        $user = auth()->user();
        $tenantId = getTenantId();

        if (!$user) {
            return null;
        }

        if ($user->role_id == 1) {
            return (object)[
                'view' => 1,
                'add' => 1,
                'edit' => 1,
                'delete' => 1,
                'import' => 1,
                'export' => 1,
            ];
        }

        return ModuleRolePermission::where('employee_id', $user->id)
            ->where('module_name', $module)
            ->where('tenant_id', $tenantId)
            ->first();
    }


    
   /** Check Reporting Manager */
    public static function isReportingManager()
    {
        $admin = auth()->user();
        $tenantId = getTenantId();

        if (!$admin) {
            return false;
        }

        $loginEmployee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();

        if (!$loginEmployee) {
            return false;
        }

        return Employee::where('reporting_manager_id', $loginEmployee->id)->where('tenant_id', $tenantId)->exists();
    }

    public static function getSubordinateIds($employeeId, &$ids = [])
    {
        $tenantId = getTenantId();
        $managerIds = is_array($employeeId) ? $employeeId : [$employeeId];

        $employees = Employee::whereIn('status', [
                    'upcoming',
                    'probation',
                    'active',
                    'notice_period'
                ])->whereIn('reporting_manager_id', $managerIds)->where('tenant_id', $tenantId)->get();

        foreach ($employees as $employee) {
            if (!in_array($employee->id, $ids, true)) {
                $ids[] = $employee->id;

                // recursive child employees
                self::getSubordinateIds($employee->id, $ids);
            }
        }

        return $ids;
    }

    public static function getAllowedEmployeeIds()
    {
        $admin = auth()->user();
        $tenantId = getTenantId();

        if (!$admin) {
            return [];
        }

        // SUPER ADMIN
        if ($admin->role_id == 1) {
            return Employee::whereIn('status', [
                    'upcoming',
                    'probation',
                    'active',
                    'notice_period',
                    'exited'
                ])->where('tenant_id', $tenantId)->pluck('id')->toArray();
        }

        $loginEmployee = Employee::whereIn('status', [
                    'upcoming',
                    'probation',
                    'active',
                    'notice_period',
                ])->where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();

        if (!$loginEmployee) {
            return [];
        }

        // self included
        $ids = [$loginEmployee->id];

        // all hierarchy employees
        $subordinates = self::getSubordinateIds($loginEmployee->id);

        $ids = array_merge($ids, $subordinates);

        return array_unique($ids);


    }

    public static function getManageableEmployeeIds()
    {
        $admin = auth()->user();
        $tenantId = getTenantId();

        if (!$admin) {
            return [];
        }

        // Super Admin
        if ($admin->role_id == 1) {
            return Employee::where('tenant_id', $tenantId)->pluck('id')->toArray();
        }

        $loginEmployee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();

        if (!$loginEmployee) {
            return [];
        }

        // Subordinates
        $subordinates = self::getSubordinateIds($loginEmployee->id);

        // If manager
        if (!empty($subordinates)) {
            return $subordinates; // self NOT included
        }

        // Normal Employee
        return [$loginEmployee->id];
    }


      /**
     * Can Manage Attendance
     *
     * Only Super Admin Can:
     * - Add
     * - Edit
     * - Delete
     */
    public static function canManageAttendance()
    {
        $user = auth()->user();

        if (!$user) {
            return false;
        }

        // Super Admin
        if ($user->role_id == 1) {
            return true;
        }

        // Reporting Manager
        if (self::isReportingManager()) {
            return false;
        }

        // Employee
        return false;
    }


    public static function getEmployeeDepartmentId()
    {
        $admin = auth()->user();
        $tenantId = getTenantId();

        if (!$admin) {
            return [];
        }

        if ($admin->role_id != 1) {
            $employee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();
        
            return $employee->department_id;            
        }
    }

    public static function getDepartmentEmployee()
    {
        $tenantId = getTenantId();
        $employeeIds = Employee::whereIn('status', ['probation', 'active', 'notice_period'])->where('tenant_id', $tenantId)->pluck('id');            
      
        $admin = auth()->user();

        if ($admin->role_id != 1) {
            $employee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();
        
            $employeeIds = Employee::whereIn('status', ['probation', 'active', 'notice_period'])->where('department_id', $employee->department_id)->where('tenant_id', $tenantId)->pluck('id');            
        }
        return $employeeIds;
    }


    public static function getServiceCenterStaffPermission($panel='Admin')
    { 
        $staff = auth()->guard('service-center')->user(); 
        $tenantId = getTenantId();

        if (!$staff) {
            return [];
        }
        
        $staff = ServiceCenterStaff::where('tenant_id', $tenantId)->where('mobile_no', $staff->mobile_no)->first();

        if (!$staff) {
            return false;
        }

        if ($staff->designation == $panel) {
            return true;
        }

        return false;
    }
}