<?php

namespace App\Repositories\Admin;

use App\Models\Role;
use App\Models\Employee;
use App\Models\AdminUser;
use App\Models\ModuleRolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Admin\AccessRepositoryInterface;
use App\Models\Module;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Repositories\Admin\WhatsAppReporitoryInterface;
use App\Repositories\Admin\ActionTrailRepositoryInterface;


class AccessRepository implements AccessRepositoryInterface
{
    protected WhatsAppReporitoryInterface $whatsAppReporitory;

    protected ActionTrailRepositoryInterface $actionTrailRepository;

    public function __construct(WhatsAppReporitoryInterface $whatsAppReporitory, ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->whatsAppReporitory = $whatsAppReporitory;
        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function getAll(Request $request)
    {
        $search = $request->input('search');
        $tenantId = getTenantId();

        return AdminUser::with('assignedRole')
            ->where('tenant_id', $tenantId)
            ->where('role', '!=', 'superadmin')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('admin_users.name', 'like', "%{$search}%")
                      ->orWhere('admin_users.email', 'like', "%{$search}%")
                      ->orWhere('admin_users.employee_code', 'like', "%{$search}%")
                      ->orWhere('admin_users.mobile', 'like', "%{$search}%");
                });
            })
            ->orderBy('admin_users.name')
            ->paginate(20)
            ->withQueryString();
    }

    public function getCreateData()
    {
        $tenantId = getTenantId();
        return [
            'employees' => Employee::where('tenant_id', $tenantId)->where('status', '!=', 'exited')->orderBy('full_name')->get(),
            'roles' => Role::active()->where('tenant_id', $tenantId)->orderBy('hierarchy_level', 'desc')->get(),           
            'modules' => Module::where('status', 'active')->where('tenant_id', $tenantId)->orderBy('name')->get(),
        ];
    }


    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $tenantId = getTenantId();
           
            $employee = Employee::where('tenant_id', $tenantId)->findOrFail($request->employee_id);

            $user = AdminUser::create([
                'tenant_id'             => $tenantId,
                'name'                  => $employee->full_name,
                'email'                 => $employee->email,
                'mobile'                => $request->mobile ?? $employee->phone,
                'employee_code'         => $employee->employee_code,
                'role_id'               => $request->role_id,
                'role'                  => 'readonly',
                'is_active'             => $request->has('is_active'),
                'can_login'             => $request->has('can_login'),
                'otp_enabled'           => $request->has('otp_enabled'),
                'manual_module_access'  => $request->modules ?? [],
                'login_method'          => 'otp',
                'password'              => Hash::make(str()->random(16)),
            ]);

            // ✅ Action Trail for Admin User Creation
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'admin_users',
                'tenant_id'    => $tenantId,
                'reference_id' => $user->id,
                'action'       => 'add',
                'details'      => $user->toArray(),
            ]);

            // Save module permissions
            if ($request->has('permissions') && $request->has('modules')) {

                foreach ($request->permissions as $moduleName => $perms) {

                    if (in_array($moduleName, $request->modules)) {

                        $permission = ModuleRolePermission::updateOrCreate([
                            'tenant_id'   => $user->tenant_id,
                            'role_id'     => $user->role_id,
                            'employee_id' => $user->id,
                            'module_name' => $moduleName,

                            'view'   => isset($perms['view']),
                            'add'    => isset($perms['add']),
                            'edit'   => isset($perms['edit']),
                            'delete' => isset($perms['delete']),
                            'import' => isset($perms['import']),
                            'export' => isset($perms['export']),
                        ]);

                         // ✅ Action Trail for Module Permission (har permission ke liye)
                        $this->actionTrailRepository->storeActionTrail([
                            'table_name'   => 'module_role_permissions',
                            'tenant_id'    => $tenantId,
                            'reference_id' => $permission->id,
                            'action'       => 'add',
                            'details'      => $permission->toArray(),
                        ]);
                    }
                }
            }

            DB::commit();
            $parameters = [
                [
                    "name" => "customer_name",
                    "value" => $employee->name ?? 'Employee'
                ],
                [
                    "name" => "mobile_number",
                    "value" => $employee->phone ?? '0'
                ] 
            ];
            $this->whatsAppReporitory->sendWhatsAppMessage($employee->phone, 'CHALO_STAFF_CREADENDIAL_APPROVED', $parameters);
            
           
            Log::info('Admin User Created Successfully', [
                'admin_user_id' => $user->id,
                'employee_id'   => $employee->id,
                'role_id'       => $user->role_id,
                'modules'       => $request->modules ?? [],
                'created_by'    => auth()->id(),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Admin user credentials have been sent to the employee successfully.',
                'data'    => $employee
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Admin User Creation Failed', [
                'message'      => $e->getMessage(),
                'line'         => $e->getLine(),
                'file'         => $e->getFile(),
                'employee_id'  => $request->employee_id ?? null,
                'request_data' => $request->all(),
                'created_by'   => auth()->id(),
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Failed to send admin user credentials to the employee',
                'error'   => $e->getMessage(),
            ]);
        }
    }

    public function show(AdminUser $user)
    {
        $user->load('assignedRole');
        $tenantId = getTenantId();

        $permissions = ModuleRolePermission::where('employee_id', $user->id)->where('tenant_id', $tenantId)->get();
      
        return [
            'user' => $user,
            'modules' => Module::where('status', 'active')->where('tenant_id', $tenantId)->orderBy('name')->get(),
            'permissions' => $permissions,
        ];
    }

    public function update(Request $request, AdminUser $user)
    {
        DB::beginTransaction();
        $tenantId = getTenantId();

        try {

            if ($user->isSuperAdmin()) {
                throw new \Exception('Cannot modify Super Admin');
            }
            $oldData = $user->toArray();

            $user->update([
                'can_login'            => $request->has('can_login'),
                'otp_enabled'          => $request->has('otp_enabled'),
                'is_active'            => $request->has('is_active'),
                'mobile'               => $request->mobile ?? $user->mobile,
                'role_id'              => $request->role_id ?? $user->role_id,
                'manual_module_access' => $request->modules ?? [],
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'admin_users',
                'reference_id' => $user->id,
                'tenant_id'    => $tenantId,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $user->fresh()->toArray(),
            ]);

            // Delete old permissions
            ModuleRolePermission::where('employee_id', $user->id)->delete();

            // Save new permissions
            if ($request->has('permissions') && $request->has('modules')) {

                foreach ($request->permissions as $moduleName => $perms) {

                    // Save only selected modules
                    if (in_array($moduleName, $request->modules)) {

                        $permission = ModuleRolePermission::create([
                            'tenant_id'  => $user->tenant_id,
                            'role_id'    => $user->role_id,
                            'employee_id'=> $user->id,
                            'module_name'=> $moduleName,

                            'view'   => isset($perms['view']),
                            'add'    => isset($perms['add']),
                            'edit'   => isset($perms['edit']),
                            'delete' => isset($perms['delete']),
                            'import' => isset($perms['import']),
                            'export' => isset($perms['export']),
                        ]);

                        // ✅ Action Trail for Module Permission (har permission ke liye)
                        $this->actionTrailRepository->storeActionTrail([
                            'table_name'   => 'module_role_permissions',
                            'tenant_id'    => $tenantId,
                            'reference_id' => $permission->id,
                            'action'       => 'add',
                            'details'      => $permission->toArray(),
                        ]);
                    }
                }
            }

            DB::commit();

            Log::info('Admin User Updated Successfully', [
                'user_id'    => $user->id,
                'updated_by' => auth()->id(),
                'modules'    => $request->modules ?? [],
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'User updated successfully.',
                'data'    => $user
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Admin User Update Failed', [
                'user_id'    => $user->id ?? null,
                'updated_by' => auth()->id(),
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
                'request'    => $request->all(),
            ]);

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function bulkUpdate(Request $request)
    {
        $tenantId = getTenantId();
        $users = AdminUser::whereIn('id', $request->user_ids)
            ->where('tenant_id', $tenantId)
            ->where('role', '!=', 'superadmin')
            ->get();

        switch ($request->action) {
            case 'enable_login':
                $users->each(fn($u) => $u->update(['can_login' => true]));
                break;

            case 'disable_login':
                $users->each(fn($u) => $u->update(['can_login' => false]));
                break;

            case 'activate':
                $users->each(fn($u) => $u->update(['is_active' => true]));
                break;

            case 'deactivate':
                $users->each(fn($u) => $u->update(['is_active' => false]));
                break;
        }

        return $users->count();
    }

    public function delete(AdminUser $user)
    {
        if ($user->isSuperAdmin()) {
            throw new \Exception('Cannot delete Super Admin');
        }

        $name = $user->name;
        $user->delete();

        return $name;
    }
}