<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveTracker extends Model
{
     use HasFactory,SoftDeletes;

    protected $table = 'leave_trackers';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'carried_fwd',
        'total_entitled',
        'used',
        'pending',
        'balance',
        'status',
    ];

    /**
     * Relationship: LeaveTracker belongs to Employee
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    
}
