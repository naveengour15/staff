<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccessController extends Controller
{
    public function index()
    {
        $tenantId = getTenantId();
        $users = AdminUser::where('tenant_id', $tenantId)->latest()->paginate(20);
        return view('admin.access.index', compact('users'));
    }

    public function createUser(Request $request)
    {
        $tenantId = getTenantId();
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'email' => 'required|email|unique:admin_users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:superadmin,hr,manager,readonly',
            'is_active' => 'nullable|boolean',
        ]);

        AdminUser::create([
            'tenant_id' =>$tenantId,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return back()->with('success', 'User created successfully.');
    }

    public function updateUser(Request $request, AdminUser $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'email' => 'required|email|unique:admin_users,email,' . $user->id,
            'role' => 'required|in:superadmin,hr,manager,readonly',
            'is_active' => 'nullable|boolean',
            'password' => 'nullable|min:8|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return back()->with('success', 'User updated successfully.');
    }

    public function deleteUser(AdminUser $user)
    {
        if ($user->role === 'superadmin') {
            return back()->with('error', 'Cannot delete superadmin user.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }
}
