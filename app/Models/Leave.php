<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = [
           'tenant_id','employee_id', 'type', 'from_date', 'to_date',
        'days', 'reason', 'status', 'approved_by', 'approved_at',
        'rejection_reason','notes',
    ];

    protected $casts = [
        'from_date'   => 'date',
        'to_date'     => 'date',
        'approved_at' => 'datetime',
    ];

    const TYPE_CL = 'casual';
    const TYPE_SL = 'sick';
    const TYPE_PL = 'privilege';
    const TYPE_ML = 'medical';
    const TYPE_UL = 'unpaid';

    const STATUS_PENDING  = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CANCELLED = 'cancelled';

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver()
    {
        return $this->belongsTo(AdminUser::class, 'approved_by');
    }
}
