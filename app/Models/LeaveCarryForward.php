<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveCarryForward extends Model
{
    use HasFactory;

    protected $table = 'leave_carry_forwards';

    protected $fillable = [
        'tenant_id',
        'employee_id',
        'start_date',
        'end_date',
        'carried_leave',
    ];

    // ─────────────────────────────
    // RELATIONSHIP
    // ─────────────────────────────

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // ─────────────────────────────
    // CASTS (important for dates)
    // ─────────────────────────────

    protected $casts = [
        'start_date'    => 'date',
        'end_date'      => 'date',
        'carried_leave' => 'decimal:1',
    ];
}