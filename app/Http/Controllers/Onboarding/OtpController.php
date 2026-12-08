<?php
// ═══════════════════════════════════════════════════════════════
// OTP CONTROLLER
// File: app/Http/Controllers/Onboarding/OtpController.php
// ═══════════════════════════════════════════════════════════════

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function send(Request $request)
    {
        $request->validate(['mobile' => 'required|string|digits:10']);

        $otp = str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP in cache (10 min expiry)
        \Cache::put('otp_' . $request->mobile, $otp, now()->addMinutes(10));

        // In production: send via MSG91 / Twilio / Fast2SMS
        // Example MSG91:
        // Http::post('https://api.msg91.com/api/v5/otp', [
        //     'template_id' => config('services.msg91.template_id'),
        //     'mobile'      => '91' . $request->mobile,
        //     'authkey'     => config('services.msg91.key'),
        //     'otp'         => $otp,
        // ]);

        // For development — log to laravel.log
        \Log::info("OTP for {$request->mobile}: {$otp}");

        return response()->json(['success' => true, 'message' => 'OTP sent.']);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string|digits:10',
            'otp'    => 'required|string|digits:6',
        ]);

        $stored = \Cache::get('otp_' . $request->mobile);

        if (!$stored || $stored !== $request->otp) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP.'], 422);
        }

        \Cache::forget('otp_' . $request->mobile);

        return response()->json(['success' => true, 'message' => 'OTP verified.']);
    }
}
