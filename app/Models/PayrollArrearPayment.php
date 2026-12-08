<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollArrearPayment extends Model
{
    protected $table = 'payroll_arrear_payments';

    protected $fillable = [
        'tenant_id',
        'payroll_id',
        'employee_id',
        'amount',
        'description',
        'month',
        'year',
        'status',
        'updated_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'month' => 'integer',
        'year' => 'integer',
    ];

    // Relationships
    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
