<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Offboarding extends Model
{
    use HasFactory;

    protected $fillable = [
         'tenant_id','employee_id', 'resignation_date', 'last_working_day',
        'notice_days', 'working_days_served', 'fnf_eligible',
        'fnf_amount', 'fnf_processed_at',
        'assets_returned', 'exit_interview_done',
        'status', 'initiated_by', 'notes',
    ];

    protected $casts = [
        'resignation_date'  => 'date',
        'last_working_day'  => 'date',
        'fnf_processed_at'  => 'datetime',
        'fnf_eligible'      => 'boolean',
        'assets_returned'   => 'boolean',
        'exit_interview_done' => 'boolean',
        'fnf_amount'        => 'decimal:2',
    ];

    const STATUS_INITIATED  = 'initiated';
    const STATUS_NOTICE     = 'notice_period';
    const STATUS_SETTLED    = 'settled';
    const STATUS_COMPLETE   = 'complete';

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function initiatedBy()
    {
        return $this->belongsTo(AdminUser::class, 'initiated_by');
    }
}
