<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Optional: for soft deletes

class Appraisal extends Model
{
    use HasFactory;
    
    protected $table = 'appraisals';

  
    protected $fillable = [
        'tenant_id',
        'employee_id',
        'employee_code',
        'department_id',
        'current_role_id',
        'effective_date',
        'current_salary',
        'new_salary',
        'promotion',
        'updated_role_id',
        'status',
        'reporting_manager_id',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
        'updated_date',
        'promotion_remark',
        'region',
    ];

 
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id'); 
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

   
    public function currentRole()
    {
        return $this->belongsTo(Role::class, 'current_role_id');
    }

    public function updatedRole()
    {
        return $this->belongsTo(Role::class, 'updated_role_id');
    }

   
    public function reportingManager()
    {
        return $this->belongsTo(Employee::class, 'reporting_manager_id');
    }

    
    public function updatedBy()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by_id');
    }

   
}