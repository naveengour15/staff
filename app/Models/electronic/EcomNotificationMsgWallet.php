<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class EcomNotificationMsgWallet extends Model
{
    use HasFactory ;
    protected $connection = 'mysql_electronic';

    protected $table = 'ecom_notification_msg_wallet';

    protected $fillable = [
        'tenant_id',
        'sms',
        'sms_status',
        'email',
        'email_status',
        'whatsapp',
        'whatsapp_status',
        'status',
        'last_update_date',
        'last_wallet_history_id',
    ];

   
}