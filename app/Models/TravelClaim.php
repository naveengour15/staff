<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TravelClaim extends Model
{
    use HasFactory;

    protected $fillable = [
         'tenant_id','employee_id', 'travel_date', 'purpose', 'mode',
        'distance_km', 'amount_claimed', 'receipt_path',
           'approved_amount',
    'note',
        'status', 'approved_by', 'approved_at', 'rejection_reason',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'approved_at' => 'datetime',
        'amount_claimed' => 'decimal:2',
          'receipt_path' => 'array',
    ];

    
    const RATES = [
        'two_wheeler'  => 4,
        'four_wheeler' => 6,
    ];

    const STATUS_PENDING  = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver()
    {
        return $this->belongsTo(AdminUser::class, 'approved_by');
    }

    public function getCalculatedAmountAttribute(): float
    {
        $rate = self::RATES[$this->mode] ?? 0;
        return $this->distance_km * $rate;
    }

    public function payments()
    {
        return $this->hasMany(TravelClaimPayment::class, 'travel_claim_id');
    }
}
