<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class EcomDepartment extends Model
{
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_departments';

    protected $fillable = [
        'tenant_id',
        'title',
    ];
    
    public function permissions()
    {
        return $this->hasMany(EcomDepartmentPermission::class, 'department_id');
    }
}
