<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
          'tenant_id', 'employee_code', 'full_name', 'date_of_birth', 'gender', 'category',
        'blood_group', 'phone', 'email', 'ip_address', 'device', 'latitude', 'longitude',
        'current_address', 'current_city',
        'current_state', 'current_zip', 'current_country',
        'permanent_address', 'permanent_city', 'permanent_state',
        'permanent_zip', 'permanent_country',
        'aadhaar_number', 'pan_number', 'passport_number', 'driving_license_number',
        'aadhar_document', 'pan_document', 'passport_document', 'driving_license_document',
        'address_proof_document', 'offer_letter_document', 'police_clearance_document', 'degree_certificate', 'work_permit', 'profile_image',
        'bank_name', 'account_holder', 'account_number', 'ifsc_code', 'bank_document',
        'nominee_name', 'nominee_relation','role_id','department_id',
        'emergency_name', 'emergency_phone', 'emergency_relation',
        'position', 'department', 'employment_type', 'date_of_joining','reporting_manager_id',
        'reporting_manager', 'gross_salary', 'status',
        'is_fresher', 'last_employer', 'last_job_title', 'previous_employer_address',
        'emp_start_date', 'emp_end_date', 'responsibilities', 'reason_for_leaving',
        'education_details', 'joining_form_declared', 'employment_history_ack',
        'government_id_ack', 'bank_details_ack', 'nominee_emergency_ack',
        'current_step', 'notes','offer_deadline',
        'onboarding_token', 'onboarding_completed_at',
        'probation_end_date', 'confirmed_at','shift_time_id', 'sp', 'pf_number','uan_number','esic_number',
    ];

    protected $casts = [
        'date_of_birth'             => 'date',
        'date_of_joining'           => 'date',
        'emp_start_date'            => 'date',
        'emp_end_date'              => 'date',
        'probation_end_date'        => 'date',
        'confirmed_at'              => 'datetime',
        'onboarding_completed_at'   => 'datetime',
        'is_fresher'                => 'boolean',
        'joining_form_declared'     => 'boolean',
        'employment_history_ack'    => 'boolean',
        'government_id_ack'         => 'boolean',
        'bank_details_ack'          => 'boolean',
        'nominee_emergency_ack'     => 'boolean',
        'latitude'                  => 'decimal:7',
        'longitude'                 => 'decimal:7',
        'current_step'              => 'integer',
        'gross_salary'              => 'decimal:2',
    ];

    protected $hidden = [
        'passport_number', 'driving_license_number',
    ];

    // ── STATUS CONSTANTS ──────────────────────────────────
    const STATUS_ACTIVE        = 'active';
    const STATUS_PROBATION     = 'probation';
    const STATUS_NOTICE        = 'notice_period';
    const STATUS_EXITED        = 'exited';

    // ── RELATIONSHIPS ─────────────────────────────────────
    public function documents()    { return $this->hasMany(Document::class); }
    public function attendances()  { return $this->hasMany(Attendance::class); }
    public function leaves()       { return $this->hasMany(Leave::class); }
    public function payrolls()     { return $this->hasMany(Payroll::class); }
    public function taClaims()     { return $this->hasMany(TravelClaim::class); }
    public function compliance()   { return $this->hasOne(Compliance::class); }
    public function disputes()     { return $this->hasMany(Dispute::class); }
    public function kras()         { return $this->hasMany(Kra::class); }
    public function offboarding()  { return $this->hasOne(Offboarding::class); }

    // ── SCOPES ───────────────────────────────────────────
    public function scopeProbation($q) { return $q->where('status', self::STATUS_PROBATION); }
    public function scopeOrdered($q) { return $q->orderBy('employee_code'); }

    // ── BOOT METHOD FOR AUTO CODE GENERATION ─────────
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employee) {
            if (!$employee->employee_code) {
                $employee->employee_code = static::generateEmployeeCode();
            }
        });
    }

    /**
     * Generate employee code in CHALO0001 format.
     */
    public static function generateEmployeeCode(): string
    {
        $lastEmployee = static::orderBy('id', 'desc')->first();
        
        if ($lastEmployee && preg_match('/CHALO(\d+)/', $lastEmployee->employee_code, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        } else {
            // Check if there are any employees with old format
            $maxId = static::max('id') ?? 0;
            $nextNumber = $maxId + 1;
        }
        
        return 'CHALO' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    // ── ACCESSORS ─────────────────────────────────────────
    public function getTenureAttribute(): string
    {
        return $this->date_of_joining
            ? $this->date_of_joining->diffForHumans(null, true)
            : 'N/A';
    }

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', $this->full_name))
            ->map(fn($w) => strtoupper(substr($w, 0, 1)))
            ->take(2)
            ->implode('');
    }

    public function getMaskedAadhaarAttribute(): string
    {
        return 'XXXX XXXX ' . substr($this->aadhaar_number ?? '', -4);
    }

    public function getMaskedAccountAttribute(): string
    {
        return 'XXXX XXXX ' . substr($this->account_number ?? '', -4);
    }

    // ── FNF ELIGIBILITY ───────────────────────────────────
    public function isFnfEligible(string $lastWorkingDay): bool
    {
        $lwd       = \Carbon\Carbon::parse($lastWorkingDay);
        $today     = now();
        $working   = 0;
        $current   = $today->copy();
        while ($current->lte($lwd)) {
            if (!$current->isWeekend()) $working++;
            $current->addDay();
        }
        return $working >= 14;
    }

    // ── PROBATION CHECK ───────────────────────────────────
    public function isOnProbation(): bool
    {
        return $this->status === self::STATUS_PROBATION
            && $this->probation_end_date
            && now()->lt($this->probation_end_date);
    }

    // ── SALARY CYCLE CHECK ────────────────────────────────
    public function isInCurrentSalaryCycle(): bool
    {
        return $this->date_of_joining
            && $this->date_of_joining->day <= 20;
    }
      
 
   //Employee → Shift
    public function shiftTime()
    {
        return $this->belongsTo(ShiftTime::class, 'shift_time_id');
    }

    
    public function adminUser()
    {
      return $this->hasOne(\App\Models\AdminUser::class, 'mobile', 'phone');
    }

        // ── RELATIONSHIPS ──────────────────────────────────-
    public function department()   { return $this->belongsTo(Department::class, 'department_id'); }
    public function position()     { return $this->belongsTo(Position::class, 'position_id'); }

    // ── SCOPES ───────────────────────────────────────────
    public function scopeByDept($q, $d) { return $q->where('department_id', $d); }

    public function scopeActive($q)
    {
        return $q->whereIn('status', ['active', 'probation', 'notice_period']);
    }
    
    public function appraisals()
    {
        return $this->hasMany(Appraisal::class, 'employee_id');
    }

    public function leaveTracker()
    {
        return $this->hasOne(LeaveTracker::class);
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }
    public function LeaveTrackerHistory()
    {
        return $this->hasOne(LeaveTrackerHistory::class);
    }

   /*public function saleDetails()
    {
        return $this->hasMany(EmployeeSaleDetail::class, 'employees_id');
    }*/

    public function saleDetails()
    {
        return $this->hasOne(EmployeeSaleDetail::class, 'employees_id');
    }

    protected static function booted()
    {
        static::deleting(function ($employee) {
            throw new \Exception('Employee records cannot be deleted.');
        });
    }
}
