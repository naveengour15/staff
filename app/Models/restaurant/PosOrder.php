<?php

namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PosOrder extends Model
{
     protected $connection = 'mysql_restaurant';
    protected $table = 'pos_orders';

    protected $fillable = [
        'tenant_id',
        'order_type',
        'order_id',
        'order_datetime',
        'order_from',
        'by_method',
        'customer_id',
        'customer_name',
        'waiter_name',
        'table_name',
        'room_name',
        'order_date',
        'token_no',
        'items_count',
        'subtotal',
        'tax',
        'delivery_amount',
        'total',
        'status',
        'zone_id',
        'notes',
        'meta',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',

        'offer_type',
        'offer_id',
        'discount_type',
        'discount_value',
        'discount_amount'
    ];

    protected $casts = [
        'order_datetime' => 'datetime',
        'order_date' => 'datetime',
        'meta' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PosOrderItemDetail::class, 'order_id');
    }
    
    public function orderItems()
    {
        return $this->hasMany(PosOrderItemDetail::class, 'order_id');
    }

    public function customer()
    {
        return $this->belongsTo(CrCustomer::class, 'customer_id', 'id');
    }

    public function transactions()
    {
        return $this->hasMany(OrderTransaction::class, 'order_id');
    }

    public function itemsDetails()
    {
        return $this->hasMany(CrItem::class, 'id');
    }

     public function category()
    {
        return $this->hasMany(CrCategory::class, 'id');
    }
    public function sub_category()
    {
        return $this->belongsTo(CrSubCategory::class, 'sub_category_id');
    }

    public function tables()
    {
        return $this->hasMany(CrTable::class, 'id');
    }

    public function zone()
    {
        return $this->belongsTo(CrDeliveryZone::class, 'zone_id');
    }

    public function crItem()
    {
        return $this->hasMany(CrItem::class, 'id');
    }

    public function latestTransaction()
    {
        return $this->hasOne(OrderTransaction::class, 'order_id')->latestOfMany();
    }
     public function CrTable()
    {
        return $this->hasMany(CrTable::class, 'id');
    }
    public function cart()
{
    return $this->hasOne(PosCart::class, 'order_id', 'order_id');
}
}
