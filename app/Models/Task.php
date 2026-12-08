<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
         'tenant_id',
        'title',
        'description',
        'start_date',
        'due_date',
        'priority',
        'status',
        'approve_status',
        'is_completed',
        'assigned_by',
        'category',
        'estimated_hours',
        'recurring',
        'tags',
        'success_criteria',
    ];

    protected $casts = [
        'due_date' => 'date',
        'is_completed' => 'boolean',
        'start_date' => 'date',
        'priority' => 'string',
        'status' => 'string',
    ];

    public function assignments()
    {
        return $this->hasMany(TaskAssignment::class);
    }
    
    public function getAssignedEmployeeAttribute()
    {
        return $this->assignments()->first()?->assignedTo;
    }

    public function getWorkDateAttribute()
    {
        return $this->assignments()->first()?->work_date;
    }

    public function assignedBy()
    {
        return $this->belongsTo(AdminUser::class, 'assigned_by');
    }
}   