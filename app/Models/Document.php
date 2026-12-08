<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
           'tenant_id','employee_id', 'type', 'file_path', 'original_name',
        'mime_type', 'file_size', 'status', 'verified_at', 'verified_by', 'notes',
        'rejection_reason', 'rejected_at', 'rejected_by', 'resubmitted_at', 'submission_count',
    ];

    protected $casts = [
        'verified_at'    => 'datetime',
        'rejected_at'    => 'datetime',
        'resubmitted_at' => 'datetime',
        'file_size'      => 'integer',
    ];

    const TYPES = [
        'id_proof', 'pan_card', 'address_proof', 'bank_document',
        'passport_photo', 'offer_letter', 'employer_proof',
        'academic_certificates', 'police_verification', 'nda_signed',
        'rule_book_ack', 'travel_policy_ack', 'tnc_signed', 'signature',
        'aadhaar_document', 'pan_document', 'passport_document',
        'bank_passbook_document', 'address_proof_document',
        'last_company_proof', 'last_company_salary_slips','experience_letter','driving_license','profile_image','salary_slip'
    ];

    /**
     * Document types that allow multiple files
     */
    const MULTIPLE_FILE_TYPES = [
        'aadhaar_document',
        'academic_certificates',
        'offer_letter',
        'last_company_proof',
        'last_company_salary_slips',
    ];

    /**
     * Document types that only allow a single file
     */
    const SINGLE_FILE_TYPES = [
        'pan_document',
        'passport_document',
        'bank_passbook_document',
        'address_proof_document',
        'police_verification',
    ];

    const STATUS_PENDING  = 'pending';
    const STATUS_UPLOADED = 'uploaded';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function verifier()
    {
        return $this->belongsTo(AdminUser::class, 'verified_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(AdminUser::class, 'rejected_by');
    }

    /**
     * Scope to get only rejected documents
     */
    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    /**
     * Scope to get only pending resubmission
     */
    public function scopePendingResubmission($query)
    {
        return $query->where('status', self::STATUS_REJECTED)
                     ->whereNull('resubmitted_at');
    }

    /**
     * Check if a document type allows multiple files
     */
    public static function allowsMultipleFiles($type)
    {
        return in_array($type, self::MULTIPLE_FILE_TYPES);
    }

    /**
     * Get the display label for a document type
     */
    public static function getLabel($type)
    {
        $labels = [
            'aadhaar_document' => 'Aadhaar Card',
            'pan_document' => 'PAN Card',
            'passport_document' => 'Passport Photo',
            'bank_passbook_document' => 'Bank Passbook/Cancelled Cheque',
            'address_proof_document' => 'Address Proof',
            'academic_certificates' => 'Academic Certificates',
            'offer_letter' => 'Offer Letter',
            'last_company_proof' => 'Experience/Relieving Letters/Offer Letters',
            'last_company_salary_slips' => 'Salary Slips (Last 3 Months)',
            'police_verification' => 'Police Verification',
            'id_proof' => 'ID Proof',
            'pan_card' => 'PAN Card',
            'address_proof' => 'Address Proof',
            'bank_document' => 'Bank Document',
            'passport_photo' => 'Passport Photo',
            'employer_proof' => 'Employer Proof',
            'nda_signed' => 'NDA Signed',
            'rule_book_ack' => 'Rule Book Acknowledgment',
            'travel_policy_ack' => 'Travel Policy Acknowledgment',
            'tnc_signed' => 'Terms & Conditions',
            'signature' => 'Signature',
        ];

        return $labels[$type] ?? ucfirst(str_replace('_', ' ', $type));
    }
}
