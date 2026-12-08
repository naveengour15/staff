<?php

namespace App\Models\servicecenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceTicketTrail extends Model
{
    use HasFactory, SoftDeletes;
    

    protected $fillable = [
        'service_ticket_id',
        'tenant_id',
        'serial_no',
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

    /**
     * Service Center
     */
    public function serviceCenter()
    {
        return $this->belongsTo(ServiceCenter::class);
    }

    /**
     * Created By User
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Updated By User
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}