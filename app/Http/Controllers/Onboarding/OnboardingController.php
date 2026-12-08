<?php
// ═══════════════════════════════════════════════════════════════
// ONBOARDING CONTROLLER
// File: app/Http/Controllers/Onboarding/OnboardingController.php
// ═══════════════════════════════════════════════════════════════

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use App\Models\{Employee, Document, Compliance};
use Illuminate\Http\Request;
use Carbon\Carbon;

class OnboardingController extends Controller
{
    public function show(string $token)
    {
        $employee = Employee::where('onboarding_token', $token)->firstOrFail();

        if ($employee->onboarding_completed_at) {
            return view('employee.onboarding-complete', compact('employee'));
        }

        $documents    = $employee->documents()->get()->keyBy('type');
        $compliance   = $employee->compliance ?? new Compliance();

        return view('employee.onboarding', compact('employee', 'documents', 'compliance'));
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            // Personal
            'full_name'           => 'required|string|max:200',
            'date_of_birth'       => 'required|date|before:today',
            'gender'              => 'required|string',
            'category'            => 'nullable|string',
            'blood_group'         => 'nullable|string',
            'phone'               => 'required|string|max:20',
            'email'               => 'required|email',
            // Current Address
            'current_address'     => 'required|string',
            'current_city'        => 'required|string|max:100',
            'current_state'       => 'nullable|string|max:100',
            'current_zip'         => 'nullable|string|max:10',
            // Permanent Address
            'permanent_address'   => 'nullable|string',
            'permanent_city'      => 'nullable|string|max:100',
            // Government IDs
            'aadhaar_number'      => 'required|string|max:20',
            'pan_number'          => 'required|string|max:12',
            // Bank
            'bank_name'           => 'required|string|max:100',
            'account_holder'      => 'required|string|max:200',
            'account_number'      => 'required|string|max:25',
            'ifsc_code'           => 'required|string|max:15',
            // Emergency
            'emergency_phone'     => 'required|string|max:20',
            // OTP
            'otp_verified_mobile' => 'required|string|max:15',
            // Signature
            'signature_data'      => 'required|string',
        ]);

        $employee = Employee::where('onboarding_token', $request->token)->firstOrFail();

        // Save form data
        $employee->update(array_merge($data, [
            'onboarding_completed_at' => now(),
        ]));

        // Save signature image
        $this->saveSignature($employee, $request->signature_data);

        // Update compliance — mark all policy agreements
        $compliance = $employee->compliance ?? Compliance::make(['employee_id' => $employee->id]);
        $compliance->fill([
            'nda_signed'             => (bool) $request->nda_agreed,
            'nda_signed_at'          => $request->nda_agreed ? now() : null,
            'tnc_signed'             => (bool) $request->tnc_agreed,
            'tnc_signed_at'          => $request->tnc_agreed ? now() : null,
            'rule_book_signed'       => (bool) $request->rulebook_agreed,
            'rule_book_signed_at'    => $request->rulebook_agreed ? now() : null,
            'travel_policy_signed'   => (bool) $request->travel_agreed,
            'travel_policy_signed_at'=> $request->travel_agreed ? now() : null,
        ])->save();

        // Generate reference
        $ref = 'CO-' . now()->year . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);

        // Notify HR
        \Mail::to(config('chaloonline.hr_email'))
            ->send(new \App\Mail\NewOnboardingSubmission($employee, $ref));

        return redirect()->route('onboarding.success', $ref);
    }

    public function success(string $ref)
    {
        return view('employee.onboarding-success', compact('ref'));
    }

    public function resume(Request $request)
    {
        $request->validate(['mobile' => 'required|string|max:15']);
        $employee = Employee::where('phone', 'like', '%' . $request->mobile)->first();
        if (!$employee) return back()->with('error', 'No record found for this mobile number.');
        return redirect()->route('onboarding.show', $employee->onboarding_token);
    }

    public function uploadDocument(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type'        => 'required|in:' . implode(',', \App\Models\Document::TYPES),
            'file'        => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $path = $request->file('file')->store(
            'documents/' . $request->employee_id, 'private'
        );

        Document::updateOrCreate(
            ['employee_id' => $request->employee_id, 'type' => $request->type],
            [
                'file_path'     => $path,
                'original_name' => $request->file('file')->getClientOriginalName(),
                'mime_type'     => $request->file('file')->getClientMimeType(),
                'file_size'     => $request->file('file')->getSize(),
                'status'        => 'uploaded',
            ]
        );

        return response()->json(['success' => true, 'message' => 'Document uploaded.']);
    }

    private function saveSignature(Employee $employee, string $dataUri): void
    {
        if (!str_starts_with($dataUri, 'data:image')) return;
        $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $dataUri));
        $path  = 'signatures/' . $employee->id . '_signature.png';
        \Storage::disk('private')->put($path, $image);

        Document::updateOrCreate(
            ['employee_id' => $employee->id, 'type' => 'signature'],
            [
                'file_path' => $path,
                'original_name' => 'signature.png',
                'mime_type' => 'image/png',
                'file_size' => strlen($image),
                'status' => 'verified',
            ]
        );
    }


    /************************* END *************************/ 
}
