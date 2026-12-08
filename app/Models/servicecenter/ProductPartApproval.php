<?php

namespace App\Models\servicecenter;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProductPartApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'ticket_id',
        'service_center_id',
        'engineer_id',
        'part_name',
        'serial_no',
        'warranty',
    ];

    protected $casts = [
        'ticket_id' => 'integer',
        'service_center_id' => 'integer',
        'engineer_id' => 'integer',
        'tenant_id' => 'integer',
    ];

    public function ticket()
    {
        return $this->belongsTo(ServiceTicket::class);
    }


    public function serviceCenter()
    {
        return $this->belongsTo(ServiceCenter::class);
    }

    public function engineer()
    {
        return $this->belongsTo(ServiceCenterStaff::class);
    }
}