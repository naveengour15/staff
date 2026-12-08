<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;



class RoleController extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index()
    {
        $tenantId = getTenantId();
        $query = Role::with(['department'])
            ->withCount('permissions')
            ->withCount('adminUsers')
            ->where('tenant_id', $tenantId)
            ->byHierarchy();
            // ->paginate(20);
            // Apply filters
            if (request('search')) {
                $search = request('search');

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    // ->orWhere('description', 'like', "%{$search}%")
                    ;
                });
            }

            if (request('department')) {
                $query->whereHas('department', function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)
                    ->where('name', request('department'));
                });
            }

            if (request('status') !== null && request('status') !== '') {

                $status = request('status') == '1' ? 1 : 0;

                $query->where('is_active', $status);
            }

            $roles = $query->paginate(20)->withQueryString();
       
            
       $departments = Department::where('tenant_id', $tenantId)->active()->ordered()->pluck('name');


        return view('admin.roles.index', compact('roles', 'departments'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        $tenantId = getTenantId();
        $permissions = Permission::active()
            ->where('tenant_id', $tenantId)
            ->orderBy('group')
            ->orderBy('name')
            ->get()
            ->groupBy('group');


          $department = Department::select('id', 'name')
            ->where('tenant_id', $tenantId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
           
        return view('admin.roles.create', compact('permissions', 'department'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request)
    {  
        $tenantId = getTenantId();
        $validated = $request->validate([
           'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
           'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9\-]+$/',Rule::unique('roles', 'slug')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'description' => ['nullable', 'string'],
            'hierarchy_level' => ['required', 'integer', 'min:0'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
            'department_id' => [
            'nullable',
            Rule::exists('departments', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId)),
           ],
        ]);

        $restrictedRoles = [
            'super admin',
            'Super Admin',
            'superadmin',
            'super_admin',
            'super-admin'
        ];

        if (in_array(strtolower(trim($validated['name'])), $restrictedRoles) || in_array(strtolower(trim($validated['slug'])), $restrictedRoles)) {
            return back()->withErrors(['name' => 'Super Admin role cannot be created.'])->withInput();
        }

        $role = Role::create([
            'tenant_id' => $tenantId,
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'hierarchy_level' => $validated['hierarchy_level'],
            'department_id' => $validated['department_id'] ?? null,
        ]);

        // Assign permissions if provided
        if (!empty($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified role.
     */
    public function show(Role $role)
    {
        $tenantId = getTenantId();
       // $role->load(['permissions', 'adminUsers']);
        $role = Role::where('tenant_id', $tenantId)
            ->with(['permissions', 'adminUsers'])
            ->findOrFail($role->id);
        return view('admin.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role)
    {
        $tenantId = getTenantId();
        // Prevent editing system roles
        $permissions = Permission::active()
            ->where('tenant_id', $tenantId)
            ->orderBy('group')
            ->orderBy('name')
            ->get()
            ->groupBy('group');

        $department = Department::select('id', 'name')
            ->where('tenant_id', $tenantId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $rolePermissions = $role->permissions->pluck('id')->toArray();
     
        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions','department'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $role)
    {
       $tenantId = getTenantId();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')
                ->where(fn ($q) => $q->where('tenant_id', $tenantId))
                ->ignore($role->id)],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9\-]+$/',
            Rule::unique('roles', 'slug')
                ->where(fn ($q) => $q->where('tenant_id', $tenantId))
                ->ignore($role->id)],
            'description' => ['nullable', 'string'],
            'hierarchy_level' => ['required', 'integer', 'min:0'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
            'department_id' => ['nullable', Rule::exists('departments', 'id')
                ->where(fn ($q) => $q->where('tenant_id', $tenantId))],
        ]);

        $role->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'hierarchy_level' => $validated['hierarchy_level'],
            'department_id' => $validated['department_id'] ?? null,
        ]);

        Employee::where('role_id', $role->id)
            ->update([
                'position' => $validated['name']
            ]);

        // Sync permissions
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('admin.roles.index', ['page' => $request->page ])
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role)
    {
        // Prevent deleting system roles
        if ($role->is_system) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Cannot delete system roles.');
        }

        // Check if role has users
        if ($role->adminUsers()->count() > 0) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Cannot delete role that has assigned users.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    /**
     * Toggle role active status
     */
    public function toggleStatus(Role $role)
    {
         
        if ($role->is_system) {
            return response()->json(['error' => 'Cannot toggle system roles'], 403);
        }

        $role->update(['is_active' => !$role->is_active]);

        return response()->json(['success' => true, 'is_active' => $role->is_active]);
    }
}
