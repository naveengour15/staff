<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationHistory extends Model
{
    use HasFactory;

    protected $table = 'notification_history';

    protected $fillable = [
        'tenant_id',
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

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
