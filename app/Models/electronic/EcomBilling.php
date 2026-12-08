<?php
 
namespace App\Models\electronic;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class EcomBilling extends Model
{
    use HasFactory;
    
    protected $connection = 'mysql_electronic';
    protected $table = 'ecom_billings';
 
    protected $fillable = [
        'tenant_id',
        'contact',
        'payment_table_id',
        'plan_id',
        'plan_name',
        'plan_for',
        'validity_days',
        'extra_days',
        'plan_amount',
        'plan_duration',
        'plan_amount',
        'offer_amount',
        'payable_amount',
        'tax',
        'plan_start_date',
        'plan_end_date',
        'invoice_path',
        'payment_status',
        'payment_method',
        'addon_service',
        'addon_service_amount',
        'free_notification',
        'sms',
       'email',
       'whatsapp',
       'sms_status',
       'email_status',
       'whatsapp_status',
       'pay_to',
    ];

    protected $casts = [
        'addon_service' => 'array',
        'plan_start_date' => 'datetime',
        'plan_end_date'   => 'datetime',
    ];
 
    public function tenant()
    {
        return $this->belongsTo(EcomTenant::class);
    }
 
      public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_table_id', 'id');
    }
    public function plan()
    {
        return $this->belongsTo(EcomPlan::class, 'plan_id');
    }
}