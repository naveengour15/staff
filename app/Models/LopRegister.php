<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LopRegister extends Model
{
    
    protected $table = 'lop_registers';
    protected $fillable = [        
        'tenant_id',
        'employee_id',
        'date',
        'type',
        'hours_worked',
        'lop_days',
        'reason',
        'salary_impact',
        'added_by',
        'tenant_id'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function adder()
    {
        return $this->belongsTo(AdminUser::class, 'added_by');
    }
}
