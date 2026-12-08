<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationHistory extends Model
{
    use HasFactory;

    protected $connection = 'mysql_appointments';
    protected $table = 'notification_history';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'notification_type',
        'notification_type_id',
        'type',
        'send_to',
        'title',
        'body',
        'status',
    ];

    
}
