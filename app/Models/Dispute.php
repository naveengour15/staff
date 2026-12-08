<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
          'tenant_id', 'reference', 'employee_id', 'subject', 'type',
        'description', 'raised_at', 'email_thread',
        'status', 'assigned_to', 'resolved_at', 'resolution_notes',
    ];

    protected $casts = [
        'raised_at'   => 'datetime',
        'resolved_at' => 'datetime',
    ];

    const TYPE_SALARY   = 'salary';
    const TYPE_CONDUCT  = 'conduct';
    const TYPE_POSH     = 'posh';
    const TYPE_FNF      = 'fnf';
    const TYPE_GENERAL  = 'general';

    const STATUS_OPEN        = 'open';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_RESOLVED    = 'resolved';
    const STATUS_ESCALATED   = 'escalated';

    protected static function booted()
    {
        static::creating(function ($dispute) {
            $dispute->reference = 'DSP-' . str_pad(
                static::max('id') + 1, 3, '0', STR_PAD_LEFT
            );
        });
    }

    /**
     * Get reference number (alias for reference).
     */
    public function getReferenceNumberAttribute(): string
    {
        return $this->reference ?? 'DSP-N/A';
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function assignee()
    {
        return $this->belongsTo(AdminUser::class, 'assigned_to');
    }
}
