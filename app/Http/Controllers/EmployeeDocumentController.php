<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Employee;
use App\Models\Compliance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\Visibility;


use App\Repositories\Employee\EmpDocumentRepositoryInterface;
class EmployeeDocumentController extends Controller
{

  
    public function __construct(
        protected EmpDocumentRepositoryInterface $disputeRepo
    ) {
    }

    /**
     * Save a single agreement acceptance for the logged-in staff employee.
     */
    public function saveAgreement(Request $request)
    {
        $request->validate([
            'agreement' => 'required|string|in:tnc,nda,rulebook,travel,posh',
            'accepted' => 'required|boolean',
        ]);

        $employeeId = session('employee_id');
        if (!$employeeId) {
            return response()->json([
                'success' => false,
                'message' => 'Employee session not found.',
            ], 422);
        }

        $fieldMap = [
            'tnc' => ['tnc_signed', 'tnc_signed_at'],
            'nda' => ['nda_signed', 'nda_signed_at'],
            'rulebook' => ['rule_book_signed', 'rule_book_signed_at'],
            'travel' => ['travel_policy_signed', 'travel_policy_signed_at'],
            'posh' => ['posh_completed', 'posh_completed_at'],
        ];

        [$statusField, $timeField] = $fieldMap[$request->agreement];
        $accepted = (bool) $request->boolean('accepted');

        $compliance = Compliance::firstOrCreate(['employee_id' => $employeeId]);
        $compliance->{$statusField} = $accepted;
        $compliance->{$timeField} = $accepted ? now() : null;
        $compliance->save();

        return response()->json([
            'success' => true,
            'message' => 'Agreement saved successfully.',
        ]);
    }

    /**
     * Get AWS S3 disk instance
     */
    private function getS3Disk()
    {
        return Storage::disk('s3');
    }
    /**
     * Show employee's own profile with rejected documents
     */
    public function index()
    {
        $user = auth()->user();
        $tenantId = getTenantId();
        
        
        $employeeId = session('employee_id');

        $employee = Employee::where('tenant_id', $tenantId)->with('documents')->find($employeeId);

        if (!$employee) {
            return redirect()->route('staff.dashboard')
                ->with('error', 'Employee record not found.');
        }

        $compliances = Compliance::where('tenant_id', $tenantId)->where('employee_id', $employeeId)->first();
        
        // Get all documents grouped by type
        $allDocs = $employee->documents->keyBy('type');

        $documentLabels = [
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

        return view('employee.profile', compact(
            'employee', 'allDocs', 'documentLabels' , 'compliances'
        ));
    }

    /**
     * Resubmit a rejected document
     */
    public function resubmit(Request $request)
    {
        $tenantId = getTenantId(); 
        $request->validate([
            'document_id' => 'required|exists:documents,id',
            'files' => 'required|array|min:1',
            'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $document = Document::where('tenant_id', $tenantId)->find($request->document_id);
        $employeeId = session('employee_id');

        // Verify ownership
        if ($document->employee_id != $employeeId) {
            return back()->with('error', 'Unauthorized access.');
        }

        // Must be rejected
        if ( $document->tenant_id != $tenantId || $document->status !== Document::STATUS_REJECTED) {
            return back()->with('error', 'Document is not rejected.');
        }

        // Must not be already resubmitted
        if ($document->resubmitted_at) {
            return back()->with('error', 'Document already resubmitted.');
        }

        $s3 = $this->getS3Disk();
        $documentType = $document->type;
        $allowsMultiple = Document::allowsMultipleFiles($documentType);

        // Delete old file from AWS S3
        if ($document->file_path) {
            try {
                $s3->delete($document->file_path);
            } catch (\Exception $e) {
                \Log::error('S3 Delete Error: ' . $e->getMessage());
            }
        }

        // For single file types, update the existing document
        // For multiple file types, keep the record and add new ones
        $files = $request->file('files');
        $uploadedCount = 0;

        foreach ($files as $file) {
            // Upload new file to AWS S3
            $path = 'staff-onboarding/documents/' . uniqid('', true) . '_' . $file->getClientOriginalName();
            $s3->put($path, file_get_contents($file->getRealPath()), [
                'visibility' => Visibility::PUBLIC,
            ]);

            if (!$allowsMultiple && $uploadedCount === 0) {
                // Update existing document for single file types
                $document->update([
                    'tenant_id' => $tenantId,
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'status' => Document::STATUS_UPLOADED,
                    'resubmitted_at' => now(),
                    'submission_count' => ($document->submission_count ?? 0) + 1,
                    'rejection_reason' => null,
                    'rejected_at' => null,
                    'rejected_by' => null,
                ]);
            } else {
                // Create new document record for multiple file types
                Document::create([
                    'employee_id' => $employeeId,
                    'tenant_id' => $tenantId,
                    'type' => $documentType,
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'status' => Document::STATUS_UPLOADED,
                    'resubmitted_at' => now(),
                    'submission_count' => 1,
                ]);
            }

            $uploadedCount++;
        }

        // Mark the original rejected document as resubmitted (for multiple file types)
        if ($allowsMultiple) {
            $document->update([
                'resubmitted_at' => now(),
            ]);
        }

        return back()->with('success', "{$uploadedCount} document(s) resubmitted successfully. Waiting for admin review.");
    }

    public function submit(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string|in:' . implode(',', Document::TYPES),
            'files' => 'required|array|min:1',
            'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $tenantId = getTenantId(); 

        $employeeId = session('employee_id');
        $documentType = $request->document_type;
        $allowsMultiple = Document::allowsMultipleFiles($documentType);
        $s3 = $this->getS3Disk();

        // For single file types, delete existing file if exists
        if (!$allowsMultiple) {
            $existingDoc = Document::where('employee_id', $employeeId)
                ->where('tenant_id', $tenantId)
                ->where('type', $documentType)
                ->first();
            
            if ($existingDoc && $existingDoc->file_path) {
                try {
                    $s3->delete($existingDoc->file_path);
                    $existingDoc->delete();
                } catch (\Exception $e) {
                    \Log::error('S3 Delete Error: ' . $e->getMessage());
                }
            }
        }

        $files = $request->file('files');
        $uploadedCount = 0;

        foreach ($files as $file) {
            // Upload file to S3
            $path = 'staff-onboarding/documents/' . uniqid('', true) . '_' . $file->getClientOriginalName();
            
            $s3->put($path, file_get_contents($file->getRealPath()), [
                'visibility' => Visibility::PUBLIC,
            ]);

            // Create new document record
            Document::create([
                'employee_id' => $employeeId,
                'tenant_id' => $tenantId,                
                'type' => $documentType,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'status' => Document::STATUS_UPLOADED,
                'submission_count' => 1,
            ]);

            $uploadedCount++;
        }

        return back()->with('success', "{$uploadedCount} document(s) submitted successfully. Waiting for admin review.");
    }
}
