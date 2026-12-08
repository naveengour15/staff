<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
         'tenant_id','employee_id', 'month', 'year', 'gross_salary',
        'working_days', 'days_present', 'half_days', 'leave_days',
        'total_earned_days', 'daily_salary', 'prorated_salary',
        'ta_approved', 'incentive', 'deductions', 'net_salary',
        'status', 'processed_at', 'processed_by', 'notes', 'holiday_days',  'total_holiday_days',      
        'approved_leave_days',
        'compensate_days',
        'total_compensate_days',
        'absent_days',
        'week_off',
        'total_week_off','pf_amount','esi_amount','professional_tax',  'tds_amount',
        'final_payment','is_final'
    ];

    protected $casts = [
        'month'        => 'integer',
        'year'         => 'integer',
        'gross_salary' => 'decimal:2',
        'net_salary'   => 'decimal:2',
        'final_payment' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    const STATUS_PENDING   = 'pending';
    const STATUS_PROCESSED = 'processed';
    const STATUS_HOLD      = 'on_hold';

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function processor()
    {
        return $this->belongsTo(AdminUser::class, 'processed_by');
    }

    public function payments()
    {
        return $this->hasMany(PayrollPayment::class);
    }

    public function arrearPayment()
    {
        return $this->hasOne(PayrollArrearPayment::class);
    }

    public function getProratedSalaryAttribute(): float
    {
        if (!$this->working_days || $this->working_days == 0) {
            return 0;
        }
        return round(($this->gross_salary / $this->working_days) * $this->days_present, 2);
    }
}
