<?php

namespace App\Http\Controllers\Onboarding;

use App\Helpers\BuildSmsHelper;
use App\Http\Controllers\Controller;
use App\Models\Compliance as StaffCompliance;
use App\Models\Department;
use App\Models\Role;

use App\Models\State;
use App\Models\Document as StaffDocument;
use App\Models\Employee as StaffEmployee;
use App\Models\MobileVerification;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Laravel\Facades\Image;
use League\Flysystem\Visibility; 
use Carbon\Carbon;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;

use App\Repositories\Admin\WhatsAppReporitoryInterface;

class StaffOnboardingController extends Controller
{
    private WhatsAppReporitoryInterface $whatsAppReporitory;

    public function __construct(WhatsAppReporitoryInterface $whatsAppReporitory)
    {
        $this->whatsAppReporitory = $whatsAppReporitory;
    }

    const DOCUMENT_TYPES = [
        'aadhaar_document',        // Aadhaar Card - multiple file
        'pan_document',            // PAN Card - single
        'passport_document',       // Passport Photo - single
        'bank_passbook_document',  // Bank Passbook/Cancelled Cheque - single
        'address_proof_document',  // Address Proof - single
        'academic_certificates',   // Academic Certificates - multiple file
        'offer_letter',            // Offer Letter - multiple file
        'last_company_proof',      // Experience/Relieving Letters/Offer Letters - multiple file
        'last_company_salary_slips', // Salary Slips (Last 3 Months) - multiple file
        'police_verification',     // Police Verification - single file
    ];
    
    const DOCUMENT_LABELS = [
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
    ];
    
    const MULTIPLE_FILE_TYPES = [
        'aadhaar_document',
        'academic_certificates',
        'offer_letter',
        'last_company_proof',
        'last_company_salary_slips',
    ];
    const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'rtf', 'odt', 'pdf'];

    private static array $staffTableColumnsCache = [];

    private function detectDeviceType(string $userAgent): string
    {
        $ua = strtolower($userAgent);

        if ($ua === '') {
            return 'Unknown';
        }

        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
            return 'Tablet';
        }

        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'Mobile';
        }

        return 'Desktop';
    }

    private function detectCoordinatesFromIp(string $ipAddress): array
    {
        if (!filter_var($ipAddress, FILTER_VALIDATE_IP)) {
            return [null, null];
        }

        if (in_array($ipAddress, ['127.0.0.1', '::1'], true)) {
            return [null, null];
        }

        try {
            $response = Http::timeout(4)->get("https://ipapi.co/{$ipAddress}/json/");

            if (!$response->ok()) {
                return [null, null];
            }

            $data = $response->json();
            $latitude = isset($data['latitude']) ? (float) $data['latitude'] : null;
            $longitude = isset($data['longitude']) ? (float) $data['longitude'] : null;

            if ($latitude === null || $longitude === null) {
                return [null, null];
            }

            return [$latitude, $longitude];
        } catch (\Throwable $e) {
            Log::warning('Unable to detect coordinates from IP', [
                'ip' => $ipAddress,
                'error' => $e->getMessage(),
            ]);

            return [null, null];
        }
    }

    private function filterStaffPayloadByTable(string $table, array $payload): array
    {
        try {
            if (!isset(self::$staffTableColumnsCache[$table])) {
                self::$staffTableColumnsCache[$table] = Schema::getColumnListing($table);
            }

            $allowed = array_flip(self::$staffTableColumnsCache[$table]);

            return array_intersect_key($payload, $allowed);

        } catch (\Throwable $e) {

            Log::error('FilterStaffPayload Error', [
                'table' => $table,
                'payload_keys' => array_keys($payload),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            // 🔥 fallback (return empty or original payload based on your need)
            return []; 
            // OR return $payload; if you don’t want to lose data
        }
    }

    private function normalizeEmploymentType(?string $employmentType): string
    {
        $type = strtolower(trim((string) $employmentType));

        return match ($type) {
            'part-time', 'part time', 'parttime' => 'Part-Time',
            'contractual', 'contract' => 'Contractual',
            'intern', 'internship' => 'Intern',
            'probation' => 'Probation',
            default => 'Full-Time',
        };
    }

    private function getStaffDocumentType(string $documentType): string
    {
        // New mapping - direct match
        $mapping = [
            'aadhaar_document' => 'aadhaar_document',
            'pan_document' => 'pan_card',
            'passport_document' => 'passport_photo',
            'bank_passbook_document' => 'bank_document',
            'address_proof_document' => 'address_proof',
            'academic_certificates' => 'academic_certificates',
            'offer_letter' => 'offer_letter',
            'last_company_proof' => 'employer_proof',
            'last_company_salary_slips' => 'employer_proof',
            'police_verification' => 'police_verification',
            'signature' => 'signature',
            // Old mapping for backward compatibility
            'aadhar' => 'aadhaar_document',
            'pan' => 'pan_card',
            'bank' => 'bank_document',
            'address_proof' => 'address_proof',
            'passport' => 'passport_photo',
            'driving_license' => 'address_proof',
            'offer_letter' => 'offer_letter',
            'degree' => 'academic_certificates',
            'education_certificate' => 'academic_certificates',
            'work_permit' => 'employer_proof',
            'employment_proof' => 'employer_proof',
            'police_clearance' => 'police_verification',
        ];

        return $mapping[$documentType] ?? $documentType;
    }

    private function getOnboardingDocumentTypeFromStaffType(string $staffType): ?string
    {
        $mapping = [
            'aadhaar_document' => 'aadhaar_document',
            'pan_card' => 'pan_document',
            'passport_photo' => 'passport_document',
            'bank_document' => 'bank_passbook_document',
            'address_proof' => 'address_proof_document',
            'academic_certificates' => 'academic_certificates',
            'offer_letter' => 'offer_letter',
            'employer_proof' => 'last_company_proof',
            'police_verification' => 'police_verification',
        ];

        return $mapping[$staffType] ?? null;
    }

    private function getStepNumber(string $step): int
    {
        return match ($step) {
            'documents' => 14,
            'confirmation' => 15,
            default => 1,
        };
    }

    private function getStepName(?int $step): string
    {
        return match ((int) $step) {
            1 => 'personal',
            2 => 'address',
            3 => 'bank',
            4 => 'documents',
            5 => 'emergency',
            6 => 'confirmation',
            default => 'personal',
        };
    }

    private function getMissingDocuments(StaffEmployee $employee): array
    {
        $requiredDocs = [
            'aadhaar_document',
            'pan_card',
        ];
        $missing = [];

        // Get uploaded documents for this employee
        $uploadedDocTypes = $employee->documents()->pluck('type')->toArray();

        foreach ($requiredDocs as $docType) {
            if (!in_array($docType, $uploadedDocTypes)) {
                $missing[] = $docType;
            }
        }

        return $missing;
    }

    private function ensureStaffComplianceExists(StaffEmployee $employee): void
    {
        try {

            $payload = $this->filterStaffPayloadByTable('compliances', [
                'employee_id' => $employee->id,
                'bg_check_status' => 'pending',
            ]);

            // ⚠️ Guard: if payload becomes empty, don’t run query
            if (empty($payload)) {
                Log::warning('Compliance payload empty', [
                    'employee_id' => $employee->id,
                ]);
                return;
            }

            StaffCompliance::updateOrCreate(
                ['employee_id' => $employee->id],
                $payload
            );

        } catch (\Throwable $e) {

            Log::error('EnsureStaffComplianceExists Error', [
                'employee_id' => $employee->id ?? null,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                // optional:
                // 'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    private function saveStaffComplianceData(StaffEmployee $employee, Request $request): void
    {
        $now = now();
        $complianceData = ['employee_id' => $employee->id];

        // Terms & Conditions
        if ($request->boolean('tnc_signed')) {
            $complianceData['tnc_signed'] = true;
            $complianceData['tnc_signed_at'] = $now;
        }

        // NDA
        if ($request->boolean('nda_signed')) {
            $complianceData['nda_signed'] = true;
            $complianceData['nda_signed_at'] = $now;
        }

        // Rule Book
        if ($request->boolean('rule_book_signed')) {
            $complianceData['rule_book_signed'] = true;
            $complianceData['rule_book_signed_at'] = $now;
        }

        // Travel Policy
        if ($request->boolean('travel_policy_signed')) {
            $complianceData['travel_policy_signed'] = true;
            $complianceData['travel_policy_signed_at'] = $now;
        }

        $payload = $this->filterStaffPayloadByTable('compliances', $complianceData);

        StaffCompliance::updateOrCreate(
            ['employee_id' => $employee->id],
            $payload
        );
    }

    private function markStaffComplianceCompleted(StaffEmployee $employee): void
    {
        $now = Carbon::now();

        $payload = $this->filterStaffPayloadByTable('compliances', [
            'nda_signed' => true,
            'tnc_signed' => true,
            'rule_book_signed' => true,
            'travel_policy_signed' => true,
            'nda_signed_at' => $now,
            'tnc_signed_at' => $now,
            'rule_book_signed_at' => $now,
            'travel_policy_signed_at' => $now,
            'bg_check_status' => 'in_progress',
        ]);

        StaffCompliance::updateOrCreate(
            ['employee_id' => $employee->id],
            $payload
        );
    }

    private function upsertStaffDocument(StaffEmployee $employee, string $documentType, string $filename, Request $request): StaffDocument
    {
        $staffDocumentType = $this->getStaffDocumentType($documentType);

        $payload = [
            'employee_id' => $employee->id,
            'type' => $staffDocumentType,
            'file_path' => $filename,
            'original_name' => $request->file('document_file')?->getClientOriginalName(),
            'mime_type' => $request->file('document_file')?->getClientMimeType(),
            'file_size' => $request->file('document_file')?->getSize(),
            'status' => StaffDocument::STATUS_UPLOADED,
            'verified_at' => null,
            'verified_by' => null,
            'notes' => null,
        ];

        // Add document_id_number if provided
        if ($request->filled('document_id_number')) {
            $payload['notes'] = 'Document ID: ' . $request->input('document_id_number');
        }

        $payload = $this->filterStaffPayloadByTable('documents', $payload);

        return StaffDocument::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'type' => $staffDocumentType,
            ],
            $payload
        );
    }

    private function getDocumentFieldName($documentType)
    {
        $mapping = [
            'aadhaar_document' => 'aadhaar_document',
            'pan_document' => 'pan_document',
            'passport_document' => 'passport_document',
            'bank_passbook_document' => 'bank_passbook_document',
            'address_proof_document' => 'address_proof_document',
            'academic_certificates' => 'academic_certificates',
            'offer_letter' => 'offer_letter',
            'last_company_proof' => 'last_company_proof',
            'last_company_salary_slips' => 'last_company_salary_slips',
            'police_verification' => 'police_verification',
            'signture' => 'signture',
           
        ];

        return $mapping[$documentType] ?? $documentType;
    }

    private function getDocumentIdField($documentType)
    {
        $mapping = [
            'aadhaar_document' => 'aadhaar_number',
            'pan_document' => 'pan_number',
            'passport_document' => 'passport_number',
        ];

        return $mapping[$documentType] ?? null;
    }

    public function generateEmployeeCode($tenant='')
    {
        $prefix = 'CHALO';
        $last = StaffEmployee::where('tenant_id', $tenant->id)->latest('employee_code')->first();

        if($tenant){
            $tenant= $tenant;
            // $prefix = $tenant->prefix ?? 'CHALO';
            $last = StaffEmployee::latest('employee_code')->where('tenant_id',$tenant->id)->first();
        }
        
        if ($tenant) {
            if (!empty($tenant->prefix)) {
                $prefix = strtoupper($tenant->prefix);
            } 
            else {
                $prefix = strtoupper(substr($tenant->name, 0, 4));
            }
        } else {
            $prefix = 'CHALO';
        }
       
        if (!$last || !$last->employee_code) {
            return $prefix . '0001';
        }

        // Extract number
        $number = (int) substr($last->employee_code, -4);
        

        do {
            $number++;
            $newCode = $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);

            // Check if exists
            $exists = StaffEmployee::where('employee_code', $newCode)->exists();
            if($tenant){
                $exists = StaffEmployee::where('employee_code', $newCode)->where('tenant_id',$tenant->id)->exists();
            }

        } while ($exists); // loop until unique
        return $newCode;
    }

    public function index(Request $request, $tenantname='')
    {
        $tenant= Tenant::where('slug',$tenantname)->first();
        if (!$tenant) {
            abort(404, 'Staff Tenant Not Found');
        }
        $tenantId = $tenant->id ?? 1;
        $staffId = $request->query('id');
        $step = $request->query('step', 'personal');
        $departments = Department::active()->where('tenant_id', $tenantId)->ordered()->get(['id', 'name', 'head_name']);
       
        $roles = Role::where('is_active', 1)
            ->where('tenant_id', $tenantId)
            ->where('name', '!=', 'Super Admin')
            ->orderBy('name', 'asc')
            ->get();
        

        $staffOnboarding = null;
        if ($staffId) {
            $staffOnboarding = StaffEmployee::find($staffId);
            if (!$staffOnboarding) {
                return redirect()->route('staff-onboarding'.$tenantname)->with('error', 'Onboarding record not found');
            }
            $step = $this->getStepName((int) $staffOnboarding->current_step);
            $employeeCode = $staffOnboarding->staffOnboarding;
        } else {
            
            $employeeCode = $this->generateEmployeeCode($tenant);

        }
        $states = State::where('status', 'active')->orderBy('name')->get();

        return view('staff-onboarding.index', compact('staffOnboarding', 'step', 'departments', 'employeeCode', 'roles','tenant', 'states'));
    }

    public function getStatus(Request $request)
    {
        $email = trim($request->input('email', ''));
        $phone = trim($request->input('phone', ''));
        $tenantId = trim($request->input('tenant_id', ''));

        if (empty($email) || empty($phone)) {
            return response()->json(['exists' => false]);
        }

        $phone = preg_replace('/\D/', '', $phone);

        if (strlen($phone) !== 10) {
            return response()->json(['exists' => false]);
        }
        $employee = StaffEmployee::whereRaw('LOWER(email) = ?', [strtolower($email)])
            ->where('phone', $phone)
            ->where('tenant_id', $tenantId)
            ->first();
        
        if (!$employee) {
            return response()->json(['exists' => false]);
        }

        $employee->makeVisible([
            'aadhaar_number',
            'pan_number',
            'account_number',
            'passport_number',
            'driving_license_number',
        ]);

        return response()->json([
            'exists' => true,
            'id' => $employee->id,
            'status' => $employee->status,
            'current_step' => $this->getStepName((int) $employee->current_step),
            'current_step_number' => (int) ($employee->current_step ?? 1),
            'data' => $employee,
        ]);
    }

    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile_number' => 'required|digits:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $slug = $request->tenant_name;

        $tenant= Tenant::where('slug',$slug)->first();
       
        if(!$tenant){
            return response()->json(['success' => false, 'errors' => 'Staff Tanant Not Found'], 422);
        }
        $tenantId = $tenant->id ?? 1;

        $mobile = $request->input('mobile_number');
        if (str_starts_with($mobile, '91')) {
            $mobile = substr($mobile, 2);
        }

        $otp = (string) random_int(100000, 999999);
        $tenantName = optional($tenant)->name ?: 'ChaloOnline';

        
        MobileVerification::create([
            'tenant_id' => $tenantId,
            'mobile_number' => $mobile,
            'otp' => $otp,
            'token' => (string) Str::uuid(),
        ]);

        //BuildSmsHelper::sendOtp('staff onboarding verify otp', null, $mobile, $otp, $tenantName);

        $sendMobile = $mobile;
        if (strlen($mobile) == 10 || !str_starts_with($mobile, '91')) {
            $sendMobile = '91' . $mobile;
        }

        $status = 'pending';
        $message = 'OTP sent successfully to your whatsapp.';
        
        $sendWhatsapp = filter_var($request->whatsapp, FILTER_VALIDATE_BOOLEAN);

        if ($sendWhatsapp) {
            $parameters = [
                [
                    'name' => 'otp',
                    'value' => $otp
                ],
                [
                    'name' => 'company_name',
                    'value' => 'Chalo Online'
                ]
            ];
                    
            $buttonParameters = [
                [
                    'index' => 0,
                    'value' => 'verify'
                ]
            ];
            $response = $this->whatsAppReporitory->sendWhatsAppMessage($sendMobile, 'CHALO_OTP', $parameters, $buttonParameters, $tenant);
            
            $responseData = json_decode($response);
            $status = 'failed';
            if (isset($responseData->messages[0]->message_status)) {
                $status = $responseData->messages[0]->message_status == 'accepted' ? 'sent' : $responseData->messages[0]->message_status;
            }
        } else {
            $status = 'failed';
        }

        if($status === 'failed') {
            $smsResponse = BuildSmsHelper::sendOtp('staff onboarding verify otp', null, $sendMobile, $otp, $tenantName);
            $message = 'OTP sent successfully to your mobile no.';
            if (!$smsResponse || (is_array($smsResponse) && empty($smsResponse['status']))) {
            
                Log::error('OTP sent failed to your mobile number', ['mobile' => $mobile]);

                return response()->json([
                    'success' => false,
                    'message' => 'OTP sent failed to your mobile number',
                ]);
            }
        }

        session([
            'staff_onboarding_otp' => $otp,
            'staff_onboarding_otp_mobile' => $mobile,
            'staff_onboarding_otp_sent_at' => time(),
            'staff_onboarding_otp_verified' => false,
        ]);

        Log::info('Staff onboarding OTP generated', ['mobile' => $mobile]);

        return response()->json([
            'success' => true,
            'status' => 'sent',
            'message' => $message,
            'mobile_number' => $mobile,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        $slug = $request->tenant_name;

        $tenant= Tenant::where('slug',$slug)->first();
       
        if(!$tenant){
            return response()->json(['success' => false, 'errors' => 'Staff Tanant Not Found'], 422);
        }
        
        $tenantId = $tenant->id ?? 1;

        $storedOtp = (string) session('staff_onboarding_otp', '');
        $mobile = session('staff_onboarding_otp_mobile');
        $sentAt = (int) session('staff_onboarding_otp_sent_at', 0);

        if (empty($storedOtp) || empty($mobile)) {
            return response()->json([
                'success' => false,
                'message' => 'OTP session expired. Please send OTP again.',
            ], 422);
        }

        if ($sentAt > 0 && (time() - $sentAt) > 600) {
            session()->forget(['staff_onboarding_otp', 'staff_onboarding_otp_sent_at']);
            return response()->json([
                'success' => false,
                'message' => 'OTP expired. Please resend OTP.',
            ], 422);
        }

        if (!hash_equals($storedOtp, (string) $request->input('otp'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP.',
            ], 422);
        }

        session([
            'staff_onboarding_otp_verified' => true,
            'staff_onboarding_verified_mobile' => $mobile,
        ]);

        session()->forget(['staff_onboarding_otp', 'staff_onboarding_otp_sent_at']);
        
        $employee = StaffEmployee::where(['phone' => $mobile, 'tenant_id' => $tenantId])->first();
        
        if($employee) {
            $currentStep = $employee->current_step;
        } else {
            $currentStep = 1;
            $ipAddress = (string) $request->ip();
            $device = $this->detectDeviceType((string) $request->userAgent());
            [$latitude, $longitude] = $this->detectCoordinatesFromIp($ipAddress);
        
            $employee = StaffEmployee::create(
            [
                'employee_code' => $this->generateEmployeeCode($tenant),
                'tenant_id' => $tenantId,
                'phone' => $mobile,
                'current_step' => $currentStep,
                'ip_address' => $ipAddress,
                'device' => $device,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully.',
            'mobile_number' => $mobile,
            'staff_id' => $employee->id,
            'employee_code' => $employee->employee_code,
            'employee' => $employee,
            'current_step' => $employee->current_step
        ]);
    }

    public function resendOtp(Request $request)
    {
        $mobile = session('staff_onboarding_otp_mobile', $request->input('mobile_number'));

        if (!$mobile || !preg_match('/^\d{10}$/', (string) $mobile)) {
            return response()->json([
                'success' => false,
                'message' => 'Mobile number not found. Please enter mobile number again.',
            ], 422);
        }

        $otp = (string) random_int(100000, 999999);

        session([
            'staff_onboarding_otp' => $otp,
            'staff_onboarding_otp_mobile' => $mobile,
            'staff_onboarding_otp_sent_at' => time(),
            'staff_onboarding_otp_verified' => false,
        ]);

        Log::info('Staff onboarding OTP resent', ['mobile' => $mobile]);

        return response()->json([
            'success' => true,
            'message' => 'A new OTP has been sent successfully.',
            'mobile_number' => $mobile,
        ]);
    }

    public function savePersonalInfo(Request $request)
    {
        $fullName = trim((string) $request->input('full_name', $request->input('fullname', '')));
        $firstName = $request->input('first_name');
        $lastName = $request->input('last_name');
        $educationDetails = $request->input('education_details');
        $slug = $request->tenant_name;

        $tenant= Tenant::where('slug',$slug)->first();
       
        if(!$tenant){
            return response()->json(['success' => false, 'errors' => 'Staff Tanant Not Found'], 422);
        }
        $tenantId = $tenant->id ?? 1;
        if (is_string($educationDetails)) {
            $decodedEducationDetails = json_decode($educationDetails, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $educationDetails = $decodedEducationDetails;
            }
        }

        if ((!$firstName || !$lastName) && $fullName !== '') {
            $nameParts = preg_split('/\s+/', $fullName, 2);
            $firstName = $firstName ?: ($nameParts[0] ?? null);
            $lastName = $lastName ?: ($nameParts[1] ?? '');
        }
        $employeeCode = $request->input('emp_id') ?? null; 

        $department = $request->input('department', $request->input('dept'));
        $ipAddress = (string) $request->ip();
        $device = $this->detectDeviceType((string) $request->userAgent());
        [$latitude, $longitude] = $this->detectCoordinatesFromIp($ipAddress);

        $joiningDate = $request->input('date_of_joining', $request->input('doj'));
        $provisionDate = null;
        if (!empty($joiningDate)) {
            $provisionDate = Carbon::parse($joiningDate)
                ->addDays(90)
                ->format('Y-m-d');
        }

        $request->merge([
            'tenant_id' => $tenantId,
            'full_name' => $fullName ?: trim(($firstName ?? '') . ' ' . ($lastName ?? '')),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'department' => $department,
            'ip_address' => $ipAddress,
            'device' => $device,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'dob' => $request->input('dob'),
            'gender' => $request->input('gender'),
            'date_of_joining' => $request->input('date_of_joining', $request->input('doj')),
            'probation_end_date' => $provisionDate,
            'employment_type' => $request->input('employment_type', $request->input('emptype')),
            'reporting_manager' => $request->input('reporting_manager', $request->input('manager')),
            'blood_group' => $request->input('blood_group', $request->input('bloodgroup')),
            'address' => $request->input('address', $request->input('curraddr')),
            'city' => $request->input('city', $request->input('currcity')),
            'state' => $request->input('state', $request->input('currstate')),
            'postal_code' => $request->input('postal_code', $request->input('currzip')),
            'country' => $request->input('country', $request->input('currcountry')),
            'permanent_address' => $request->input('permanent_address', $request->input('permaddr')),
            'permanent_city' => $request->input('permanent_city', $request->input('permcity')),
            'permanent_state' => $request->input('permanent_state', $request->input('permstate')),
            'permanent_postal_code' => $request->input('permanent_postal_code', $request->input('permzip')),
            'permanent_country' => $request->input('permanent_country', $request->input('permcountry')),
            'is_fresher' => $request->boolean('is_fresher', $request->boolean('is-fresher')),
            'last_employer' => $request->input('last_employer', $request->input('lastemployer')),
            'previous_job_title' => $request->input('previous_job_title', $request->input('jobtitle')),
            'previous_employer_address' => $request->input('previous_employer_address', $request->input('empaddr')),
            'previous_employment_start_date' => $request->input('previous_employment_start_date', $request->input('empstart')),
            'previous_employment_end_date' => $request->input('previous_employment_end_date', $request->input('empend')),
            'previous_responsibilities' => $request->input('previous_responsibilities', $request->input('responsibilities')),
            'reason_for_leaving' => $request->input('reason_for_leaving', $request->input('reasonleaving')),
            'aadhar_number' => $request->input('aadhar_number', $request->input('aadhaar')),
            'pan_number' => $request->input('pan_number', $request->input('pan')),
            'account_holder_name' => $request->input('account_holder_name', $request->input('bankname')),
            'bank_name' => $request->input('bank_name', $request->input('bankbankname')),
            'account_number' => $request->input('account_number', $request->input('accountno')),
            'ifsc_code' => $request->input('ifsc_code', $request->input('ifsc')),
            'nominee_name' => $request->input('nominee_name', $request->input('nomname')),
            'nominee_relationship' => $request->input('nominee_relationship', $request->input('nomrelation')),
            'emergency_contact_name' => $request->input('emergency_contact_name', $request->input('emername')),
            'emergency_contact_phone' => $request->input('emergency_contact_phone', $request->input('emerphone')),
            'emergency_contact_relationship' => $request->input('emergency_contact_relationship', $request->input('emerrelation')),
            'joining_form_declared' => $request->boolean('joining_form_declared', $request->boolean('joining-form-declare')),
            'employment_history_ack' => $request->boolean('employment_history_ack'),
            'government_id_ack' => $request->boolean('government_id_ack'),
            'bank_details_ack' => $request->boolean('bank_details_ack'),
            'nominee_emergency_ack' => $request->boolean('nominee_emergency_ack'),
            'education_details' => $educationDetails,
            // Compliance checkboxes
            'tnc_signed' => $request->boolean('tnc_signed'),
            'nda_signed' => $request->boolean('nda_signed'),
            'rule_book_signed' => $request->boolean('rule_book_signed'),
            'travel_policy_signed' => $request->boolean('travel_policy_signed'),
        ]);

        $staffId = $request->input('staff_id') ? (int) $request->input('staff_id') : null;

        if (!$staffId) {
            $existing = StaffEmployee::whereRaw('LOWER(email) = ?', [strtolower($request->input('email', ''))])->first();
            if ($existing) {
                if (!empty($existing->onboarding_completed_at)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This email is already associated with a completed onboarding.',
                        'staff_id' => $existing->id,
                    ], 409);
                }

                $staffId = $existing->id;
            }
        }

        $validator = Validator::make($request->all(), [
            'employment_id' => 'nullable|unique:employees,employee_code,' . $staffId,
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => [
                'required', 'email', 'max:100',
                Rule::unique('employees', 'email')->ignore($staffId),
            ],
             'phone' => ['required', 'digits:10', 'regex:/^[6-9][0-9]{9}$/'],
            'position' => 'required|string|max:100',
            'department' => 'required|string|max:100',
            'ip_address' => 'nullable|ip',
            'device' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $role = Role::where(['name' => $request->input('position'), 'tenant_id' => $tenantId])->first();
       
        if (!$role) {
            return response()->json(['success' => false, 'message' => 'Position not found.'], 404);
        }
         $data['role_id'] = $role->id;
        try {
            $employee = $staffId ? StaffEmployee::findOrFail($staffId) : new StaffEmployee();

            if ($employee->exists && !empty($employee->onboarding_completed_at)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This onboarding has already been completed and cannot be edited.',
                ], 403);
            }
           
            $payload = [
                'tenant_id' => $tenantId,
                'employee_code' => $request->input('employment_id') ?? null,
                'full_name' => trim((string) $request->input('full_name')),
                'date_of_birth' => $request->input('dob'),
                'gender' => $request->input('gender'),
                'category' => $request->input('category'),
                'blood_group' => $request->input('blood_group'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'ip_address' => $request->input('ip_address'),
                'device' => $request->input('device'),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'current_address' => $request->input('address'),
                'current_city' => $request->input('city'),
                'current_state' => $request->input('state'),
                'current_zip' => $request->input('postal_code'),
                'current_country' => $request->input('country'),
                'permanent_address' => $request->input('permanent_address'),
                'permanent_city' => $request->input('permanent_city'),
                'permanent_state' => $request->input('permanent_state'),
                'permanent_zip' => $request->input('permanent_postal_code'),
                'permanent_country' => $request->input('permanent_country'),
                'aadhaar_number' => $request->input('aadhar_number'),
                'pan_number' => $request->input('pan_number'),
                'passport_number' => $request->input('passport_number'),
                'driving_license_number' => $request->input('driving_license_number'),
                'bank_name' => $request->input('bank_name'),
                'account_holder' => $request->input('account_holder_name'),
                'account_number' => $request->input('account_number'),
                'ifsc_code' => $request->input('ifsc_code'),
                'nominee_name' => $request->input('nominee_name'),
                'nominee_relation' => $request->input('nominee_relationship'),
                'emergency_name' => $request->input('emergency_contact_name'),
                'emergency_phone' => $request->input('emergency_contact_phone'),
                'emergency_relation' => $request->input('emergency_contact_relationship'),
                'role_id' => $role->id,
                'position' => $request->input('position'),
                'department' => $request->input('department'),
                'department_id' => $role->department_id,
                'employment_type' => $this->normalizeEmploymentType($request->input('employment_type')),
                'date_of_joining' => $request->input('date_of_joining') ?: now()->toDateString(),
                'reporting_manager' => $request->input('reporting_manager'),
                'status' => $employee->exists ? ($employee->status ?? 'upcoming') : 'upcoming',
                'is_fresher' => (bool) $request->boolean('is_fresher'),
                'last_employer' => $request->input('last_employer'),
                'last_job_title' => $request->input('previous_job_title'),
                'previous_employer_address' => $request->input('previous_employer_address'),
                'emp_start_date' => $request->input('previous_employment_start_date'),
                'emp_end_date' => $request->input('previous_employment_end_date'),
                'responsibilities' => $request->input('previous_responsibilities'),
                'reason_for_leaving' => $request->input('reason_for_leaving'),
                'education_details' => is_array($request->input('education_details'))
                    ? json_encode($request->input('education_details'), JSON_UNESCAPED_UNICODE)
                    : $request->input('education_details'),
                'joining_form_declared' => (bool) $request->boolean('joining_form_declared'),
                'employment_history_ack' => (bool) $request->boolean('employment_history_ack'),
                'government_id_ack' => (bool) $request->boolean('government_id_ack'),
                'bank_details_ack' => (bool) $request->boolean('bank_details_ack'),
                'nominee_emergency_ack' => (bool) $request->boolean('nominee_emergency_ack'),
                'onboarding_token' => $employee->onboarding_token ?: (string) Str::uuid(),
                'current_step' => $this->getStepNumber('personal'),
            ];

            if ($request->hasFile('profile_image')) {
                if ($employee->profile_image && Storage::disk('public')->exists($employee->profile_image)) {
                    Storage::disk('public')->delete($employee->profile_image);
                }

                $image = $request->file('profile_image');
                $filename = 'staff-onboarding/' . uniqid('', true) . '.' . $image->getClientOriginalExtension();

                $img = Image::read($image);
                $img->resize(300, 300, function ($constraint) {
                    $constraint->aspectRatio();
                });

                Storage::disk('public')->put($filename, (string) $img->encode());
                $payload['profile_image'] = $filename;
            }

            $payload = $this->filterStaffPayloadByTable('employees', $payload);
            $employee->fill($payload);
            $employee->save();

            $this->ensureStaffComplianceExists($employee);
            
            // Save compliance checkbox data if provided
            if ($request->anyFilled(['tnc_signed', 'nda_signed', 'rule_book_signed', 'travel_policy_signed'])) {
                $this->saveStaffComplianceData($employee, $request);
            }

            return response()->json([
                'success' => true,
                'message' => 'Personal information saved successfully',
                'staff_id' => $employee->id,
                'employee_id' => $employee->id,
                'next_step' => 'address',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }




    public function saveAddressInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|exists:employees,id',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));

            $payload = $this->filterStaffPayloadByTable('employees', [
                'current_address' => $request->input('address'),
                'current_city' => $request->input('city'),
                'current_state' => $request->input('state'),
                'current_country' => $request->input('country'),
                'current_zip' => $request->input('postal_code'),
                'current_step' => $this->getStepNumber('address'),
            ]);

            $employee->fill($payload);
            $employee->save();

            return response()->json([
                'success' => true,
                'message' => 'Address information saved successfully',
                'employee_id' => $employee->id,
                'next_step' => 'bank',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function saveBankInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|exists:employees,id',
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'ifsc_code' => 'required|string|max:20',
            'account_holder_name' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));

            $payload = $this->filterStaffPayloadByTable('employees', [
                'bank_name' => $request->input('bank_name'),
                'account_number' => $request->input('account_number'),
                'ifsc_code' => $request->input('ifsc_code'),
                'account_holder' => $request->input('account_holder_name'),
                'current_step' => $this->getStepNumber('bank'),
            ]);

            $employee->fill($payload);
            $employee->save();

            return response()->json([
                'success' => true,
                'message' => 'Bank information saved successfully',
                'employee_id' => $employee->id,
                'next_step' => 'documents',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function uploadDocument(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|exists:employees,id',
            'document_type' => 'required|in:' . implode(',', self::DOCUMENT_TYPES),
            'document_file' => 'required|file|mimes:' . implode(',', self::ALLOWED_EXTENSIONS) . '|max:5120',
            'document_id_number' => 'nullable|string|max:100',
        ], [
            'document_file.mimes' => 'Document must be one of: PDF, JPG, JPEG, PNG, DOC, DOCX.',
            'document_file.max' => 'Document size must not be greater than 5 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            $documentType = $request->input('document_type');

            $file = $request->file('document_file');

            if (!$request->hasFile('document_file') || !$file || !$file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Uploaded document is invalid',
                ], 422);
            }

            // Upload file to AWS S3
            $s3 = Storage::disk('s3');
            $filename = 'staff-onboarding/documents/' . uniqid('', true) . '_' . $file->getClientOriginalName();

            $s3->put($filename, file_get_contents($file->getRealPath()), [
                'visibility' => Visibility::PUBLIC,
            ]);

            $fieldName = $this->getDocumentFieldName($documentType);
            $idField = $this->getDocumentIdField($documentType);

            $payload = [
                'current_step' => $this->getStepNumber('documents'),
            ];

            if ($fieldName) {
                if (!empty($employee->{$fieldName}) && $employee->{$fieldName} !== $filename) {
                    $s3->delete($employee->{$fieldName});
                }
                $payload[$fieldName] = $filename;
            }

            if ($idField && $request->filled('document_id_number')) {
                $payload[$idField] = $request->input('document_id_number');
            }

            $payload = $this->filterStaffPayloadByTable('employees', $payload);
            $employee->fill($payload);
            $employee->save();

            $document = $this->upsertStaffDocument($employee, $documentType, $filename, $request);

            // Update current step in employees table
            $employee->update(['current_step' => $this->getStepNumber('documents')]);

            return response()->json([
                'success' => true,
                'message' => ucfirst(str_replace('_', ' ', $documentType)) . ' document uploaded successfully',
                'document' => $document,
                'employee_id' => $employee->id,
                'document_type' => $documentType,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading document: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function saveEmergencyContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|exists:employees,id',
            'emergency_contact_name' => 'required|string|max:100',
            'emergency_contact_phone' => 'required|string|max:20',
            'emergency_contact_relationship' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));

            $payload = $this->filterStaffPayloadByTable('employees', [
                'emergency_name' => $request->input('emergency_contact_name'),
                'emergency_phone' => $request->input('emergency_contact_phone'),
                'emergency_relation' => $request->input('emergency_contact_relationship'),
                'current_step' => $this->getStepNumber('emergency'),
            ]);

            $employee->fill($payload);
            $employee->save();

            return response()->json([
                'success' => true,
                'message' => 'Emergency contact information saved successfully',
                'employee_id' => $employee->id,
                'next_step' => 'confirmation',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function completeOnboarding(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'        => 'required|exists:employees,id',
            'signature_image' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            
            $missing = $this->getMissingDocuments($employee);
            if ($missing !== []) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please upload all required documents: ' . implode(' and ', $missing),
                    'missing_documents' => $missing,
                ], 422);
            }

            // ---- Save drawn signature image ----
            if ($request->filled('signature_image')) {
                $dataUrl = $request->input('signature_image');
                // Strip the base64 header (e.g. "data:image/png;base64,")
                if (str_contains($dataUrl, ',')) {
                    [, $base64Data] = explode(',', $dataUrl, 2);
                } else {
                    $base64Data = $dataUrl;
                }

                $imageData = base64_decode($base64Data);
                if ($imageData !== false) {
                    $s3 = Storage::disk('s3');
                    $filename = 'staff-onboarding/signatures/' . uniqid('sig_', true) . '.png';
                    $s3->put($filename, $imageData, ['visibility' => \League\Flysystem\Visibility::PUBLIC]);

                    // Save signature field on employee record if column exists
                    $sigPayload = $this->filterStaffPayloadByTable('employees', ['signture' => $filename]);
                    if (!empty($sigPayload)) {
                        $employee->fill($sigPayload);
                    }

                    // Store in documents table
                    $staffDocType = $this->getStaffDocumentType('signature');
                    $docPayload = $this->filterStaffPayloadByTable('documents', [
                        'employee_id'   => $employee->id,
                        'type'          => $staffDocType,
                        'file_path'     => $filename,
                        'original_name' => 'signature.png',
                        'mime_type'     => 'image/png',
                        'file_size'     => strlen($imageData),
                        'status'        => StaffDocument::STATUS_UPLOADED,
                        'verified_at'   => null,
                        'verified_by'   => null,
                        'notes'         => null,
                    ]);
                    StaffDocument::updateOrCreate(
                        ['employee_id' => $employee->id, 'type' => $staffDocType],
                        $docPayload
                    );
                } else {
                    Log::warning('Signature base64 decode failed for employee: ' . $employee->id);
                }
            }
            // ------------------------------------

            $payload = $this->filterStaffPayloadByTable('employees', [
                'onboarding_completed_at' => now(),
                'current_step' => $this->getStepNumber('confirmation'),
            ]);

            $employee->fill($payload);
            $employee->save();

            $this->markStaffComplianceCompleted($employee);

            $parameters = [
                [
                    "name" => "customer_name",
                    "value" => $employee->full_name ?? 'Employee'
                ]
            ];
            $this->whatsAppReporitory->sendWhatsAppMessage($employee->phone, 'CHALO_STAFF_ONBOARDING_NEW', $parameters);
        
            return response()->json([
                'success'     => true,
                'message'     => 'Onboarding completed successfully!',
                'staff_id'    => $employee->id,
                'employee_id' => $employee->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }





    public function getData(Request $request)
    {
        $staffId = $request->input('staff_id');

        $employee = StaffEmployee::with('documents')
            ->find($staffId);
        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee record not found',
            ], 422);
        }

        // Make hidden fields visible for onboarding data retrieval
        $employee->makeVisible([
            'aadhaar_number',
            'pan_number',
            'account_number',
            'passport_number',
            'driving_license_number',
        ]);

        return response()->json([
            'success' => true,
            'data' => $employee,
            'documents' => $employee->documents,
        ]);
    }


    public function signatureDocumentUpload(Request $request) {
           
        try {
            
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            $documentType = $request->input('document_type');

            $file = $request->file('document_file');

            if (!$request->hasFile('document_file') || !$file || !$file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Uploaded document is invalid',
                ], 422);
            }

            // Upload file to AWS S3
            $s3 = Storage::disk('s3');
            $filename = 'staff-onboarding/documents/' . uniqid('', true) . '_' . $file->getClientOriginalName();

            $s3->put($filename, file_get_contents($file->getRealPath()), [
                'visibility' => Visibility::PUBLIC,
            ]);

            $fieldName = $this->getDocumentFieldName($documentType);
            $idField = $this->getDocumentIdField($documentType);

            $payload = [
                'current_step' => $this->getStepNumber('documents'),
            ];

            if ($fieldName) {
                if (!empty($employee->{$fieldName}) && $employee->{$fieldName} !== $filename) {
                    $s3->delete($employee->{$fieldName});
                }
                $payload[$fieldName] = $filename;
            }

            if ($idField && $request->filled('document_id_number')) {
                $payload[$idField] = $request->input('document_id_number');
            }

            $payload = $this->filterStaffPayloadByTable('employees', $payload);
            $employee->fill($payload);
            $employee->save();

            $document = $this->upsertStaffDocument($employee, $documentType, $filename, $request);

            // Update current step in employees table
            $employee->update(['current_step' => $this->getStepNumber('documents')]);

            return response()->json([
                'success' => true,
                'message' => ucfirst(str_replace('_', ' ', $documentType)) . ' document uploaded successfully',
                'document' => $document,
                'employee_id' => $employee->id,
                'document_type' => $documentType,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading document: ' . $e->getMessage(),
            ], 500);
        }
    
    }

    public function deleteDocument(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'document_id' => 'required|exists:documents,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $document = StaffDocument::findOrFail($request->input('document_id'));
            $employee = StaffEmployee::find($document->employee_id);

            // Delete file from AWS S3
            if ($document->file_path) {
                try {
                    Storage::disk('s3')->delete($document->file_path);
                } catch (\Exception $e) {
                    Log::error('S3 Delete Error: ' . $e->getMessage());
                }
            }

            // Delete document record from documents table
            $document->delete();

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully',
                'employee_id' => $employee?->id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function downloadDocument($documentId)
    {
        try {
            $document = StaffDocument::findOrFail($documentId);

            // Get file from AWS S3
            if (!Storage::disk('s3')->exists($document->file_path)) {
                return response()->json(['error' => 'File not found'], 404);
            }

            // Generate temporary URL for S3 files
            $temporaryUrl = Storage::disk('s3')->temporaryUrl(
                $document->file_path,
                now()->addMinutes(30)
            );

            return response()->json([
                'success' => true,
                'download_url' => $temporaryUrl,
                'message' => 'Download URL generated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function checkEmployeeCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_code' => 'required|string|max:100',
            'staff_id' => 'nullable|exists:employees,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $employeeCode = $request->input('employee_code');
        $staffId = $request->input('staff_id');

        $exists = StaffEmployee::where('employee_code', $employeeCode)
            ->when($staffId, function ($query) use ($staffId) {
                return $query->where('id', '!=', $staffId);
            })
            ->exists();

        return response()->json([
            'success' => true,
            'unique' => !$exists,
            'message' => $exists ? 'This Employee ID is already taken.' : 'Employee ID is available.',
        ]);
    }

    public function getRolesByDepartment(Request $request, $department)
    {
        $tenantId = $request->tenant_id;
        $department = Department::where('id', $department)->where('tenant_id', $tenantId)->first();
        $roles      = [];

        if(!empty($department)){
            $roles = Role::where('department_id', $department->id)
                ->where('tenant_id', $tenantId)
                ->where('is_active', 1)
                ->orderBy('name', 'asc')
                ->get(['id', 'name']);
        }

        return response()->json($roles);
    }

    // Add Joining Detail
    public function saveEmploymentDetails2(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'        => 'required|exists:employees,id',
            'date_of_joining' => 'required|date',
            'position'        => 'required|string|max:100',
            'emptype'         => 'required|string|max:50',
            'dept'            => 'required|string|max:100',
            'manager'         => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            $departmentId = $request->input('dept');
            $department = Department::where('id', $departmentId)->first();
            $currentStep = $employee->current_step > 2 ? $employee->current_step : 2;
            
            $role = Role::where('name', $request->input('position'))->first();
            $roleId = ($role) ? $role->id : null;
            $doj = Carbon::parse($request->input('date_of_joining'));

            $status = $doj->lessThanOrEqualTo(now())
                ? 'probation'
                : 'upcoming';
            $employee->update([
                'date_of_joining' => $request->input('date_of_joining'),
                'role_id'         => $roleId,
                'position'        => $request->input('position'),
                'employment_type' => $this->normalizeEmploymentType($request->input('emptype')),
                'department_id'   => $departmentId,
                'department'      => $department->name,
                'reporting_manager' => $request->input('manager'),
                'status'          => $status,
                'current_step'    => $currentStep,
            ]);

            return response()->json([
                'success'    => true,
                'message'    => 'Employment details saved successfully',
                'staff_id'   => $employee->id,
                'next_step'  => 'personal',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Add Employee Detail
    public function saveEmploymentDetails3(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'        => 'required|exists:employees,id',
            'dob'             => 'required|date',
            'fullname'        => 'required|string|max:100',
            'gender'          => 'nullable|string|max:50',
            'category'        => 'nullable|string|max:100',
            'bloodgroup'      => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            $currentStep = $employee->current_step > 3 ? $employee->current_step : 3;
            $employee->update([
                'date_of_birth'   => $request->input('dob'),
                'full_name'        => $request->input('fullname'),
                'gender'          => $request->input('gender'),
                'category'        => $request->input('category'),
                'blood_group'      => $request->input('bloodgroup'),
                'current_step'    => $currentStep,
            ]);

            return response()->json([
                'success'    => true,
                'message'    => 'Employment Personal Information saved successfully',
                'staff_id'   => $employee->id,
                'phone'      => $employee->phone,
                'next_step'  => 'address',     
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Add Address Detail
    public function saveEmploymentDetails4(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'          => 'required|exists:employees,id',
            'email'             => 'required|email',
            'curraddr'          => 'required|string',
            'currcity'          => 'required|string',
            'currstate'         => 'nullable|string|max:50',
            'currzip'           => 'nullable|string|max:20',
            'currcountry'       => 'nullable|string',
            'perm-address-grid' => 'nullable|string',
            'permcity'          => 'nullable|string',
            'permstate'         => 'nullable|string|max:50',
            'permzip'           => 'nullable|string|max:20',
            'permcountry'       => 'nullable|string',
            
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            $currentStep = $employee->current_step > 4 ? $employee->current_step : 4;
            $employee->update([
                'email' => $request->input('email'),
                'current_address' => $request->input('curraddr'),
                'current_city' => $request->input('currcity'),
                'current_state' => $request->input('currstate'),
                'current_zip' => $request->input('currzip'),
                'current_country' => $request->input('currcountry'),
                'permanent_address' => $request->input('perm-address-grid'),
                'permanent_city' => $request->input('permcity'),
                'permanent_state' => $request->input('permstate'),
                'permanent_zip' => $request->input('permzip'),
                'permanent_country' => $request->input('permcountry'),
                'current_step'    => $currentStep
            ]);

            return response()->json([
                'success'      => true,
                'message'      => 'Address Information saved successfully',
                'staff_id'     => $employee->id,
                'next_step'    => 'education',   
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Add Education Detail
    public function saveEmploymentDetails5(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'          => 'required|exists:employees,id',
            'education_details' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            
            $educationDetails = $request->input('education_details');
            if (is_string($educationDetails)) {
                $decodedEducationDetails = json_decode($educationDetails, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $educationDetails = $decodedEducationDetails;
                }
            }

            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            $currentStep = $employee->current_step > 5 ? $employee->current_step : 5;
            $employee->update([                
                'education_details' => $educationDetails,
                'current_step'    => $currentStep
            ]);

            return response()->json([
                'success'      => true,
                'message'      => 'Education Information saved successfully',
                'staff_id'     => $employee->id,
                'next_step'    => 'educaion',    
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Add Employeement Detail
    public function saveEmploymentDetails6(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'      => 'required|exists:employees,id',
            'is_fresher'    => 'nullable|boolean',
            'last_employer' => 'nullable|string',
            'last_job_title' => 'nullable|string|max:100',
            'previous_employer_address' => 'nullable|string',
            'previous_employment_start_date' => 'nullable|date',
            'previous_employment_end_date' => 'nullable|date',
            'previous_responsibilities' => 'nullable|string',
            'reason_for_leaving' => 'nullable|string',
        ]);
            

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {

            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            
            $currentStep = $employee->current_step > 6 ? $employee->current_step : 6;
            $employee->update([                
                'is_fresher' => $request->input('is_fresher') ?? 0,
                'last_employer' => $request->input('last_employer') ?? null,
                'last_job_title' => $request->input('last_job_title') ?? null,
                'previous_employer_address' => $request->input('previous_employer_address') ?? null,
                'emp_start_date' => $request->input('previous_employment_start_date') ?? null,
                'emp_end_date' => $request->input('previous_employment_end_date') ?? null,
                'responsibilities' => $request->input('previous_responsibilities') ?? null,
                'reason_for_leaving' => $request->input('reason_for_leaving') ?? null,
                'employment_history_ack' => (bool) $request->boolean('employment_history_ack'),
                'current_step'    => $currentStep
            ]);

            return response()->json([
                'success'      => true,
                'message'      => 'Last Employee Information saved successfully',
                'staff_id'     => $employee->id,
                'next_step'    => 'government_identifiers',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Add Govt id Detail
    public function saveEmploymentDetails7(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'          => 'required|exists:employees,id',
            'government_id_ack' => 'nullable|boolean',
            'aadhaar'           => 'nullable|string|max:20',
            'pan'               => 'nullable|string|max:20',
           
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {

            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            
            $currentStep = $employee->current_step > 7 ? $employee->current_step : 7;
            $employee->update([                
                'aadhaar_number' => $request->input('aadhaar'),
                'pan_number' => $request->input('pan'),
                'government_id_ack' => $request->input('government_id_ack'),
                'current_step'    => $currentStep
            ]);

            return response()->json([
                'success'      => true,
                'message'      => 'Education Information saved successfully',
                'staff_id'     => $employee->id,
                'next_step'    => 'Bank Details',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Add Bank Detail
    public function saveEmploymentDetails8(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'          => 'required|exists:employees,id',
            'account_holder_name' => 'nullable|string|max:100',
            'bank_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:100',
            'ifsc_code' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            
            $currentStep = $employee->current_step > 8 ? $employee->current_step : 8;
            $employee->update([                
                'account_holder' => $request->input('account_holder_name'),
                'bank_name' => $request->input('bank_name'),
                'account_number' => $request->input('account_number'),
                'ifsc_code' => $request->input('ifsc_code'),
                'bank_details_ack' => $request->input('bank_details_ack'),
                'current_step'    => $currentStep
            ]);

            return response()->json([
                'success'      => true,
                'message'      => 'Bank Information saved successfully',
                'staff_id'     => $employee->id,
                'next_step'    => 'nominee',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Add Nominee Detail
    public function saveEmploymentDetails9(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'          => 'required|exists:employees,id',
            'nominee_name' => 'nullable|string|max:100',
            'nominee_relation' => 'nullable|string|max:100',
            'emergency_name' => 'nullable|string|max:100',
            'emergency_phone' => 'nullable|string|max:100',
            'emergency_relation' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            
            $employee = StaffEmployee::findOrFail($request->input('staff_id'));
            
            $currentStep = $employee->current_step > 9 ? $employee->current_step : 9;
            $employee->update([                
                'nominee_name' => $request->input('nominee_name'),
                'nominee_relation' => $request->input('nominee_relation'),
                'emergency_name' => $request->input('emergency_name'),
                'emergency_phone' => $request->input('emergency_phone'),
                'emergency_relation' => $request->input('emergency_relation'),
                'nominee_emergency_ack' => $request->input('nominee_emergency_ack'),
                'joining_form_declared' => $request->input('joining_form_declared'),
                'current_step'    => $currentStep
            ]);

            return response()->json([
                'success'      => true,
                'message'      => 'Bank Information saved successfully',
                'staff_id'     => $employee->id,
                'next_step'    => 'term_condition',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Add Term and Condition Agreement
    public function saveEmploymentDetails10(Request $request)
    {
        return $this->saveCompliance($request, 10);
    }

    public function saveEmploymentDetails11(Request $request)
    {
        return $this->saveCompliance($request, 11);
    }

    public function saveEmploymentDetails12(Request $request)
    {
        return $this->saveCompliance($request, 12);
    }

    public function saveEmploymentDetails13(Request $request)
    {
        return $this->saveCompliance($request, 13);
    }
    

    public function saveCompliance(Request $request, int $step)
    {
        $config = [
            10 => [
                'request_field' => 'tnc_agree',
                'db_field'      => 'tnc_signed',
                'db_date_field' => 'tnc_signed_at',
                'next_step'     => 'nda',
                'message'       => 'Terms & Conditions accepted successfully.',
            ],
            11 => [
                'request_field' => 'nda_agree',
                'db_field'      => 'nda_signed',
                'db_date_field' => 'nda_signed_at',
                'next_step'     => 'rulebook',
                'message'       => 'NDA accepted successfully.',
            ],
            12 => [
                'request_field' => 'rule_book_signed',
                'db_field'      => 'rule_book_signed',
                'db_date_field' => 'rule_book_signed_at',
                'next_step'     => 'travel-policy',
                'message'       => 'Rule Book accepted successfully.',
            ],
            13 => [
                'request_field' => 'travel_policy_signed',
                'db_field'      => 'travel_policy_signed',
                'db_date_field' => 'travel_policy_signed_at',
                'next_step'     => 'document',
                'message'       => 'Travel Policy accepted successfully.',
            ],
        ];

        if (!isset($config[$step])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid step.'
            ], 400);
        }

        $rule = $config[$step];

        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|exists:employees,id',
            $rule['request_field'] => 'required|boolean',            
            'bg_check_status' => 'in_progress',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {

            $employee = StaffEmployee::findOrFail($request->staff_id);
            $currentStep =  $employee->current_step > $step ? $employee->current_step : $step;
            $employee->update(['current_step' => $currentStep]);

            StaffCompliance::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'tenant_id'   => $employee->tenant_id,
                ],
                [
                    $rule['db_field']      => true,
                    $rule['db_date_field'] => now(),
                ]
            );

            return response()->json([
                'success'   => true,
                'message'   => $rule['message'],
                'staff_id'  => $employee->id,
                'next_step' => $rule['next_step'],
            ]);

        } catch (\Exception $e) {

            Log::error('Compliance Save Error', [
                'step' => $step,
                'staff_id' => $request->staff_id,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }
    }


    public function getStaff(Request $request)
    {
        
        $employee = StaffEmployee::findOrFail($request->input('staff_id'));
        return response()->json([
            'success' => true,
            'staff_id'  => $employee->id,
            'staff' => $employee,
        ]);
    }


    public function generatePdf(Request $request)
    {
        $staff = StaffEmployee::with(['compliance'])->find($request->staff_id);

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Staff not found.'
            ]);
        }

        $data = [
            'fullname' => $staff->full_name ,
            'position' =>  $staff->position ,
            'department' =>    $staff->department ,
            'doj' =>   $staff->date_of_joining ,
            'emptype' => $staff->employee_type ,

            'empid' => $staff->employee_code ,
            'manager' =>   $staff->reporting_manager ,
            'dob' =>   $staff->date_of_birth ,
            'gender' =>    $staff->gender ,
            'bloodgroup' =>    $staff->blood_group ,
            'category' =>  $staff->category ,
            
            'curraddr' =>  $staff->current_address ,
            'currcity' =>  $staff->current_city ,
            'currstate' => $staff->current_state ,
            'currzip' =>   $staff->current_zip ,
            
            'phone' => $staff->phone,
            'email' => $staff->email,

            'permaddr' =>  $staff->permanent_address ,
            'permcity' =>  $staff->permanent_city ,
            'permstate' => $staff->permanent_state ,
            'permzip' =>   $staff->permanent_zip ,
            
            'lastemployer' =>  $staff->bank_name ,
            'jobtitle' =>  $staff->bank_name ,
            'empstart' =>  $staff->bank_name ,
            'empend' =>    $staff->bank_name ,
            
            'aadhaar' =>   $staff->aadhaar_number ,
            'pan' =>   $staff->pan_number ,
            
            'bankname' =>  $staff->bank_name ,
            'bankbankname' =>  $staff->account_holder ,                 
            'accountno' => $staff->account_number ,                 
            'ifsc' =>  $staff->ifsc_code ,     

            'nomname' =>   $staff->nominee_name ,                 
            'nomrelation' =>   $staff->nominee_relation ,                 
            'emername' =>  $staff->emergency_name ,                 
            'emerphone' => $staff->emergency_phone ,           
            'emerrelation' =>  $staff->emergency_relation ,
            'sigData' => $staff->signature ?? '',
            'photoSrc' => '',
            'verifiedMob' => $staff->phone,
            'reference_no' => 'EMP-'.$staff->id,
            'submissionTime' => $staff->created_at,

        ];

        ob_start();
        extract($data);
        
        include public_path('htmltemplate/staff-onboarding.php');
        $html = ob_get_clean();
 
        $pdf = Pdf::loadHTML($html)->setPaper('A4', 'landscape');

        return $pdf->download('staff-onboarding.pdf');
    }
    /************************** END CONTROLLER ****************************/ 
}
