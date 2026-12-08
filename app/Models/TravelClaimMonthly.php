<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TravelClaimMonthly extends Model
{
    protected $table = 'travel_claims_monthly';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'month',
        'year',
        'amount_claimed',
        'approved_amount_claimed',
        'remark',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'amount_claimed' => 'decimal:2',
        'approved_amount_claimed' => 'decimal:2',
        'approved_at' => 'datetime',
        'month' => 'integer',
        'year' => 'integer',
    ];

    /**
     * Employee relationship
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Approver relationship
     */
    public function approver()
    {
        return $this->belongsTo(AdminUser::class, 'approved_by');
    }

    public function payments()
    {
        return $this->hasMany(
            TravelClaimPayment::class,
            'travel_claim_id', // foreign key in payments table
            'id'               // local key in monthly claims table
        );
    }

    
}