<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Compliance extends Model
{
    use HasFactory;

    protected $fillable = [
           'tenant_id',
        'employee_id',
        'nda_signed', 'nda_signed_at',
        'tnc_signed', 'tnc_signed_at',
        'rule_book_signed', 'rule_book_signed_at',
        'travel_policy_signed', 'travel_policy_signed_at',
        'posh_completed', 'posh_completed_at',
        'police_verification', 'police_verification_at',
        'bg_check_status', 'bg_check_notes',
    ];

    // Append accessors to the model's array/JSON representation
    protected $appends = ['score', 'risk_level'];

    protected $casts = [
        'nda_signed'             => 'boolean',
        'tnc_signed'             => 'boolean',
        'rule_book_signed'       => 'boolean',
        'travel_policy_signed'   => 'boolean',
        'posh_completed'         => 'boolean',
        'police_verification'    => 'boolean',
        'nda_signed_at'          => 'datetime',
        'tnc_signed_at'          => 'datetime',
        'rule_book_signed_at'    => 'datetime',
        'travel_policy_signed_at'=> 'datetime',
        'posh_completed_at'      => 'datetime',
        'police_verification_at' => 'datetime',
    ];

    const RISK_LOW    = 'low';
    const RISK_MEDIUM = 'medium';
    const RISK_HIGH   = 'high';

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getScoreAttribute(): int
    {
        $items = [
            $this->nda_signed,
            $this->tnc_signed,
            $this->rule_book_signed,
            $this->travel_policy_signed,
            $this->posh_completed,
            $this->police_verification,
            in_array($this->bg_check_status, ['clear', 'in_progress']),
        ];
        $done = count(array_filter($items));
        return (int) round(($done / count($items)) * 100);
    }

    public function getRiskLevelAttribute(): string
    {
        $score = $this->score;
        if ($score >= 80) {
            return self::RISK_LOW;
        }
        if ($score >= 50) {
            return self::RISK_MEDIUM;
        }
        return self::RISK_HIGH;
    }
}
