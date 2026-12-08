<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class EcomNotificationHistory extends Model
{
    use HasFactory ;
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_notification_history';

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
        'template_id',
        'whatsapp_type',
        'average_cost',
    ];

    public function tenant()
    {
        return $this->belongsTo(EcomTenant::class);
    }

    public function customer()
    {
        return $this->belongsTo(EcomCustomer::class);
    }
}
