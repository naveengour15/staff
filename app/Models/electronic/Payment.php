<?php

namespace App\Models\electronic;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    
    protected $connection = 'mysql_electronic';
    protected $table = 'payments';

    protected $fillable = [
        'tenant_id',
        'contact',
        'user_id',
        'plan_id',
        'order_number',
        'order_id',
        'payment_id',
        'signature',
        'status',
        'error_message',
        'fsr_plan',
        'fsr_imei',
        'order_from',
        'payment_type',
        'payment_amount',
    ];

    protected $casts = [
        'payment_amount' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(EcomPlan::class);
    }


    public function billing()
    {
        return $this->hasOne(EcomBilling::class, 'payment_table_id', 'id');
    }

 
    public function tenant()
    {
        return $this->belongsTo(EcomTenant::class);
    }
}
