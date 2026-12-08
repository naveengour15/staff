<?php

namespace App\Models\restaurant;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderTransaction extends Model
{
    use HasFactory;
     protected $connection = 'mysql_restaurant'; 
    protected $table = 'order_transactions';

    protected $fillable = [
        'tenant_id',
        'order_id',
        'payment_method',
        'payment_status',
        'discount',
        'coupon_code',
        'pay_amount',
        'tips_amount',
        'paid_at',
        'reference_id',
        'notes',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
        'meta',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'meta' => 'array',
        'discount' => 'decimal:2',
        'pay_amount' => 'decimal:2',
        'tips_amount' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Order Transaction belongs to Order
    public function order()
    {
        return $this->belongsTo(PosOrder::class, 'order_id');
    }

    // Transaction belongs to Tenant
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    // Updated By User (optional if you have users table)
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }
    
    public function posOrder()
    {
        return $this->belongsTo(\App\Models\PosOrder::class, 'order_id', 'id');
    }
}