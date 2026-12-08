<?php

namespace App\Models\servicecenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceTicket extends Model
{
    use HasFactory, SoftDeletes;
    

    protected $fillable = [
        'tenant_id',
        'serial_no',
        'ticket_number',
        'customer_name',
        'mobile_no',
        'service_center_id',
        'service_center_assign_date',
        'engineer_id',
        'engineer_assign_date',
        'admin_note',
        'close_note',
        'priority',
        'customer_address',
        'issue_detail',
        'bill_photo',
        'status',        
        'created_by',
        'updated_by',
    ];

   
    public function serviceCenter()
    {
        return $this->belongsTo(ServiceCenter::class, 'service_center_id');
    }

 
    public function engineer()
    {
        return $this->belongsTo(ServiceCenterStaff::class, 'engineer_id');
    }

 

    protected function casts(): array
    {
        return [
            'service_center_assign_date' => 'datetime',
            'engineer_assign_date' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function feedbackLogs()
    {
        return $this->hasMany(
            ServiceTicketsEngFeedbackLog::class,
            'service_ticket_id'
        )->latest();
    }
}