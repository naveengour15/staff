<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrBroadcast extends Model
{
    protected $table = 'hr_broadcasts';

    protected $fillable = [
           'tenant_id',
        'subject',
        'message',
        'recipient_type',
        'department_id',
        'employee_id',
        'sender_id',
        'sender_name',
        'status',
    ];

    /**
     * Relationship: Broadcast belongs to employee (for individual)
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Sender relationship (optional if sender is also employee)
     */
    public function sender()
    {
        return $this->belongsTo(Employee::class, 'sender_id');
    }

    public function reads()
    {
        return $this->hasMany(HrBroadcastRead::class, 'hr_broadcast_id');
    }
}
