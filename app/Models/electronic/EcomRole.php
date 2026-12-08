<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EcomRole extends Model
{
    use SoftDeletes;
    
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_roles';

    protected $fillable = [
        'tenant_id',
        'name',
        'status'
    ];

    /**
     * Role has many staffs
     */
    public function staffs()
    {
        return $this->hasMany(EmployeeRegistration::class, 'role_id', 'id');
    }

    // public function permissions()
    // {
    //     return $this->hasMany(EcomRolePermission::class, 'role_id');
    // }
    
}