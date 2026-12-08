<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class EcomTicket extends Model
{
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_tickets';

    protected $casts = [
        'file' => 'array',
    ];

    public function department()
    {
        return $this->belongsTo(EcomDepartment::class, 'department_id');
    }

    public function tenant()
    {
        return $this->belongsTo(EcomTenant::class, 'tenant_id');
    }

    public function messages()
    {
        return $this->hasMany(EcomTicketMessage::class, 'ticket_id');
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(EmployeeRegistration::class, 'assigned_to', 'id');
    }
}
