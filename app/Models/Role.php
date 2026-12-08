<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
         'tenant_id',
        'name',
        'slug',
        'description',
        'hierarchy_level',
        'is_active',
        'is_system',
        'department_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_system' => 'boolean',
        'hierarchy_level' => 'integer',
    ];

    /**
     * Permissions assigned to this role
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')
            ->withTimestamps()
            ->orderBy('group')
            ->orderBy('name');
    }

    /**
     * Users with this role
     */
    public function adminUsers()
    {
        return $this->hasMany(AdminUser::class, 'role_id');
    }

    /**
     * Scope to get only active roles
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by hierarchy level
     */
    public function scopeByHierarchy($query)
    {
        return $query->orderByDesc('hierarchy_level');
    }

    /**
     * Check if role has a specific permission
     */
    public function hasPermission(string $permissionSlug): bool
    {
        return $this->permissions()->where('slug', $permissionSlug)->exists();
    }

    /**
     * Check if role has any permission in a group
     */
    public function hasPermissionInGroup(string $group): bool
    {
        return $this->permissions()->where('group', $group)->exists();
    }

    /**
     * Get all permissions for a module
     */
    public function getPermissionsForModule(string $module)
    {
        return $this->permissions()->where('module', $module)->get();
    }

    /**
     * Assign permission to role
     */
    public function assignPermission($permission)
    {
        $permissionId = is_object($permission) ? $permission->id : $permission;
        
        if (!$this->permissions()->where('permission_id', $permissionId)->exists()) {
            $this->permissions()->attach($permissionId);
        }
        
        return $this;
    }

    /**
     * Remove permission from role
     */
    public function removePermission($permission)
    {
        $permissionId = is_object($permission) ? $permission->id : $permission;
        $this->permissions()->detach($permissionId);
        
        return $this;
    }

    /**
     * Sync permissions (remove old, add new)
     */
    public function syncPermissions(array $permissionIds)
    {
        $this->permissions()->sync($permissionIds);
        return $this;
    }

    /**
     * Check if this role can manage another role
     */
    public function canManage(Role $otherRole): bool
    {
        return $this->hierarchy_level > $otherRole->hierarchy_level;
    }

    /**
     * Check if role can perform action on module
     */
    public function can(string $module, string $action): bool
    {
        $slug = "{$action}-{$module}";
        return $this->hasPermission($slug);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }



}
