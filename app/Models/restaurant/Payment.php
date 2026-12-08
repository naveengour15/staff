<?php
namespace App\Models\restaurant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $connection = 'mysql_restaurant'; 
    protected $table = 'payments';

    protected $fillable = [
        'tenant_id',
        'contact',
        'user_id',
        'plan_id',
        'order_from',
        'payment_type',
        'payment_amount',
        'order_number',
        'order_id',
        'payment_id',
        'signature',
        'status',
        'error_message',
    ];

    protected $casts = [
        'payment_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Optional relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function billing()
    {
        return $this->hasOne(Billing::class, 'payment_table_id', 'id');
    }
}