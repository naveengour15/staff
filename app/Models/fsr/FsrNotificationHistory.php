<?php

namespace App\Models\fsr;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FsrNotificationHistory extends Model
{
    use HasFactory;

    protected $table = 'fsr_notification_histories';

    protected $fillable = [
        'reference_id',
        'employee_id',
        'notification_type',
        'notification_type_id',
        'template_id',
        'type',
        'whatsapp_type',
        'average_cost',
        'send_to',
        'title',
        'body',
        'status',
    ];

    protected $casts = [
        'reference_id' => 'integer',
        'employee_id' => 'integer',
        'notification_type_id' => 'integer',
        'template_id' => 'integer',
        'average_cost' => 'double',
    ];



    public function customer()
    {
        return $this->belongsTo(FsrCustomerEmiPending::class, 'reference_id', 'id');
    }
}
