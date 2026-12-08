<?php

namespace App\Models\appointments;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Income extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql_appointments';
    protected $table = 'incomes';

    protected $fillable = [
        'tenant_id',
        'staff_id',
        'customer_id',
        'entry_type',
        'source',
        'source_id',
        'date',
        'amount',
        'payment_by',
        'description',
        'updated_by_id',
        'updated_by_name',
        'updated_by_role_id',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}