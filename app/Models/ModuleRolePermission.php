<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class ModuleRolePermission extends Model
{
    // use SoftDeletes;

    protected $table = 'module_role_permissions';

    protected $fillable = [
        'tenant_id',
        'role_id',
        'employee_id',
        'module_name',
        'view',
        'add',
        'edit',
        'delete',
        'import',
        'export',
    ];

    protected $casts = [
        'view' => 'boolean',
        'add' => 'boolean',
        'edit' => 'boolean',
        'delete' => 'boolean',
        'import' => 'boolean',
        'export' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function user()
    {
        return $this->belongsTo(AdminUser::class, 'employee_id', 'id');
    }
}
