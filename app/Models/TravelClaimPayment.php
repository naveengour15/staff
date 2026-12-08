<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TravelClaimPayment extends Model
{
    use HasFactory;
    
    protected $table = 'travel_claim_payments';
    protected $fillable = [
        'tenant_id',
        'travel_claim_id',
        'amount',
        'payment_date',
        'payment_method',
        'paid_by',
        'notes',
    ];

    public function claim()
    {
        return $this->belongsTo(TravelClaim::class, 'travel_claim_id');
    }

     public function claimMonthly()
    {
        return $this->belongsTo(TravelClaimMonthly::class, 'travel_claim_id');
    }

    public function payer()
    {
        return $this->belongsTo(AdminUser::class, 'paid_by');
    }
}
