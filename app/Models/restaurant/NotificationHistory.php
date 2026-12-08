<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationHistory extends Model
{
    use HasFactory;
    protected $connection = 'mysql_restaurant';
    protected $table = 'notification_history';

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'notification_type',
        'notification_type_id',
        'type',
        'send_to',
        'title',
        'body',
        'status',
    ];

    
   
}
