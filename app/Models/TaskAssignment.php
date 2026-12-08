<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
         'tenant_id',
        'task_id',
        'description',
        'assigned_by',
        'employee_id',
        'work_date',
        'start_date',
        'due_date',
        'priority',
        'status',
        'progress',
        'reassigned_from',
        'department_id',

        'inprogress_date',
        'completed_date',
        'cancelled_date',

        'inprogress_updated_by',
        'completed_updated_by',
        'cancelled_updated_by',
    ];

    protected $casts = [
        'work_date' => 'date',
        'start_date' => 'datetime',
        'due_date' => 'datetime',
    ];
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
    
    public function assignedTo()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

     public function assignedBy()
    {
        return $this->belongsTo(AdminUser::class, 'assigned_by');
    }
    
    public function getIsCompletedAttribute()
    {
        return $this->status === 'completed';
    }   
}   