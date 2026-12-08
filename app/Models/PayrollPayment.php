<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PayrollPayment extends Model
{
    use HasFactory;
    
    protected $table = 'payroll_payments';
    protected $fillable = [
        'tenant_id',
        'payroll_id',
        'amount',
        'payment_date',
        'payment_method',
        'paid_by',
        'notes',
    ];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function payer()
    {
        return $this->belongsTo(AdminUser::class, 'paid_by');
    }
}
