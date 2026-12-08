<?php

namespace App\Models\quiz;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $connection = 'mysql_quiz';
      protected $table = 'plan_payments';
    protected $fillable = [
        'tenant_id',
        'contact',
        'user_id',
        'plan_id',
        'payment_type',
        'payment_amount',
        'order_number',
        'order_id',
        'payment_id',
        'signature',
        'status',
        'error_message',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function billing()
    {
        return $this->hasOne(Billing::class, 'payment_table_id', 'id');
    }
}