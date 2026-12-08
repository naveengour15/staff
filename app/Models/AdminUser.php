<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

#[Fillable(['name', 'email', 'mobile', 'password', 'role', 'role_id', 'employee_code', 'department_access', 'is_active', 'last_login_at', 'login_method', 'manual_module_access', 'can_login', 'otp_enabled', 'session_token'])]    
class AdminUser extends Authenticatable
{
    use Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'admin_users';

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'mobile',
        'password',
        'role',
        'role_id',
        'employee_code',
        'department_access',
        'is_active',
        'last_login_at',
        'login_method',
        'manual_module_access',
        'can_login',
        'otp_enabled',
        'session_token',
        'remember_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        // 'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'can_login' => 'boolean',
            'otp_enabled' => 'boolean',
            'department_access' => 'array',
            'manual_module_access' => 'array',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ── RELATIONSHIPS ─────────────────────────────────────

    /**
     * Get the role assigned to this user
     * Note: We use assignedRole to avoid conflict with the 'role' string column
     */
    public function assignedRole()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Alias for assignedRole (use with caution due to 'role' column conflict)
     */
    public function getRoleRelation()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Get direct permissions (not via role)
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permissions')
            ->withPivot('is_granted')
            ->withTimestamps();
    }

    // ── ROLE & PERMISSION CHECKS ──────────────────────────

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isHR(): bool
    {
        return $this->role === 'hr';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission(string $permissionSlug): bool
    {
        // Super admin has all permissions
        if ($this->isSuperAdmin() || $this->isAdmin()) {
            return true;
        }

        // Check direct permissions
        $directPermission = $this->permissions()
            ->where('slug', $permissionSlug)
            ->where('is_granted', true)
            ->first();

        if ($directPermission) {
            return true;
        }

        // Check role permissions
        if ($this->assignedRole) {
            return $this->assignedRole->hasPermission($permissionSlug);
        }

        return false;
    }

    /**
     * Check if user has any permission in a group
     */
    public function hasPermissionInGroup(string $group): bool
    {
        if ($this->isSuperAdmin() || $this->isAdmin()) {
            return true;
        }

        if ($this->assignedRole) {
            return $this->assignedRole->hasPermissionInGroup($group);
        }

        return false;
    }

    /**
     * Check if user can perform an action on a module
     */
    public function canDo(string $action, string $module): bool
    {
        $slug = "{$action}-{$module}";
        return $this->hasPermission($slug);
    }

    /**
     * Check if user cannot perform an action (alias for blade)
     */
    public function cannotDo(string $action, string $module): bool
    {
        return !$this->canDo($action, $module);
    }

    /**
     * Get all permissions (from role + direct)
     */
    public function getAllPermissions(): Collection
    {
        $permissions = collect();

        // Add role permissions
        if ($this->assignedRole) {
            $permissions = $this->assignedRole->permissions;
        }

        // Add direct permissions (that are granted)
        $directPermissions = $this->permissions()
            ->where('is_granted', true)
            ->get();

        return $permissions->merge($directPermissions)->unique('id');
    }

    /**
     * Get all accessible modules
     */
    public function getAccessibleModules(): array
    {
        return $this->getAllPermissions()
            ->pluck('module')
            ->unique()
            ->toArray();
    }

    /**
     * Get pending tasks for user dashboard
     */
    public function getPendingTasks(): array
    {
        $tasks = [];

        // Pending leaves (if HR or Manager)
        if ($this->canDo('view', 'leaves')) {
            $tasks['pending_leaves'] = Leave::where('status', 'pending')->count();
        }

        // Pending payroll (if HR)
        if ($this->canDo('view', 'payroll')) {
            $tasks['pending_payroll'] = Payroll::where('status', 'pending')->count();
        }

        // Pending travel claims (if Manager)
        if ($this->canDo('view', 'travel')) {
            $tasks['pending_travel'] = TravelClaim::where('status', 'pending')->count();
        }

        // Pending onboarding
        if ($this->canDo('view', 'employees')) {
            $tasks['pending_onboarding'] = Employee::whereNull('onboarding_completed_at')->count();
        }

        // Compliance gaps
        if ($this->canDo('view', 'compliance')) {
            $tasks['compliance_gaps'] = Compliance::where('risk_level', 'high')->count();
        }

        return $tasks;
    }

    // ── HELPERS ───────────────────────────────────────────

    /**
     * Get user initials for avatar display.
     */
    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', $this->name))
            ->map(fn($w) => strtoupper(substr($w, 0, 1)))
            ->take(2)
            ->implode('');
    }

    /**
     * Assign role to user
     */
    public function assignRole($role)
    {
        $roleId = is_object($role) ? $role->id : $role;
        $this->role_id = $roleId;
        $this->save();
        
        return $this;
    }

    /**
     * Grant direct permission to user
     */
    public function grantPermission($permission)
    {
        $permissionId = is_object($permission) ? $permission->id : $permission;
        
        $this->permissions()->updateOrCreate(
            ['permission_id' => $permissionId],
            ['is_granted' => true]
        );
        
        return $this;
    }

    /**
     * Revoke direct permission from user
     */
    public function revokePermission($permission)
    {
        $permissionId = is_object($permission) ? $permission->id : $permission;
        $this->permissions()->detach($permissionId);
        
        return $this;
    }

    // ── MANUAL ACCESS CONTROL ─────────────────────────────

    /**
     * Check if user can access a specific module (manual override)
     */
    public function hasManualAccess(string $module): bool
    {
        $manualAccess = $this->manual_module_access ?? [];
        return in_array($module, $manualAccess);
    }

    /**
     * Grant manual access to a module
     */
    public function grantManualAccess(string $module): self
    {
        $manualAccess = $this->manual_module_access ?? [];
        
        if (!in_array($module, $manualAccess)) {
            $manualAccess[] = $module;
            $this->update(['manual_module_access' => $manualAccess]);
        }
        
        return $this;
    }

    /**
     * Revoke manual access from a module
     */
    public function revokeManualAccess(string $module): self
    {
        $manualAccess = $this->manual_module_access ?? [];
        $manualAccess = array_diff($manualAccess, [$module]);
        $this->update(['manual_module_access' => array_values($manualAccess)]);
        
        return $this;
    }

    /**
     * Get all manually accessible modules
     */
    public function getManualModules(): array
    {
        return $this->manual_module_access ?? [];
    }

    /**
     * Check if user can login (password vs OTP)
     */
    public function shouldUseOtpLogin(): bool
    {
        // Super admin always uses password
        if ($this->isSuperAdmin() || $this->isAdmin()) {
            return false;
        }
        
        return $this->otp_enabled && $this->login_method === 'otp';
    }

    /**
     * Check if user is allowed to login
     */
    public function isAllowedToLogin(): bool
    {
        return $this->is_active && $this->can_login;
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}
