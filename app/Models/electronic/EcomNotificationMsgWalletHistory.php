<?php
namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class EcomNotificationMsgWalletHistory extends Model
{
    use HasFactory ;
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_notification_msg_wallet_history';

    protected $fillable = [
        'tenant_id',
        'ecom_billing_id',
        'plan_id',
        'payments_id',
        'date',
        'type',
        'msg_qty',
        'expiry_date',
        'amount',
        'msg_pack_id',
        'updated_by_id',
    ];

    
}