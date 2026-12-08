<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffTicket extends Model
{
    protected $table = 'staff_tickets';

    protected $casts = [
        'file' => 'array',
    ];

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'subject',
        'type',
        'request_details',
        'status',
        'bussiness_impact',
        'expected_resolution_time',
        'department_id',
        'assigned_to',
        'file',
        'category_id',
        'additional_note',
        'closed_at',
        'closed_by'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function messages()
    {
        return $this->hasMany(StaffTicketMessage::class, 'ticket_id');
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_to');
    }
}
