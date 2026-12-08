<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveTrackerHistory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'leave_tracker_histories';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'leave_tracker_id',
        'month',
        'year',
        'carried_fwd',
        'total_entitled',
        'used',
        'pending',
        'balance',
        'status',
    ];

   
    /**
     * Employee Relation
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Leave Tracker Relation
     */
    public function leaveTracker()
    {
        return $this->belongsTo(LeaveTracker::class, 'leave_tracker_id');
    }
}