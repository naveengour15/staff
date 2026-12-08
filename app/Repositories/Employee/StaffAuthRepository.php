<?php
namespace App\Repositories\Employee;

use App\Models\AdminUser;
use App\Models\MobileVerification;
use App\Services\SmsService;
use App\Helpers\BuildSmsHelper;
use App\Repositories\Admin\WhatsAppReporitoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class StaffAuthRepository
{
    protected WhatsAppReporitoryInterface $whatsAppReporitory;
    protected SmsService $smsService;
    protected string $jwtSecret;
    protected int $jwtTtl; // Token validity in minutes

    public function __construct(WhatsAppReporitoryInterface $whatsAppReporitory, SmsService $smsService)
    {
        $this->whatsAppReporitory = $whatsAppReporitory;
        $this->smsService = $smsService;
        
        // ✅ Use Laravel's APP_KEY directly (already exists in .env)
        // No need to add JWT_SECRET in .env
        $this->jwtSecret = config('app.key');
        
        // ✅ Hardcoded default: 24 hours (1440 minutes)
        // No need to add JWT_TTL in .env
        $this->jwtTtl = 1440;
    }

    // ─────────────────────────────────────────
    // 🔹 USER & OTP METHODS
    // ─────────────────────────────────────────

    public function findUserByMobile(string $mobile): ?AdminUser
    {
        return AdminUser::where('mobile', $mobile)->first();
    }

    public function generateAndStoreOtp(AdminUser $user, Request $request): string
    {
        $otp = (string) random_int(100000, 999999);
        Cache::put("staff_otp_{$user->mobile}", $otp, now()->addMinutes(5));
        
        MobileVerification::create([
            'mobile_number' => $user->mobile,
            'otp' => $otp,
            'token' => Str::uuid(),
            'purpose' => 'staff_login',
            'ip_address' => $request->ip(),
        ]);
        return $otp;
    }

    public function sendOtpNotification(string $mobile, string $otp, string $tenantName): bool
    {
        try {
            $smsResponse = BuildSmsHelper::sendOtp('staff login otp', null, $mobile, $otp, $tenantName);
            
            if (!$smsResponse || (is_array($smsResponse) && empty($smsResponse['status']))) {
                $formattedMobile = (strlen($mobile) == 10 || !str_starts_with($mobile, '91')) 
                    ? '91' . preg_replace('/[^0-9]/', '', $mobile) 
                    : $mobile;
                
                $this->whatsAppReporitory->sendWhatsAppMessage(
                    $formattedMobile, 'CHALO_OTP',
                    [['name'=>'otp','value'=>$otp], ['name'=>'company_name','value'=>$tenantName]],
                    [['index'=>0,'value'=>'verify']]);
            }
            return true;
        } catch (\Exception $e) {
            Log::error('OTP Send Failed', ['mobile'=>$mobile, 'error'=>$e->getMessage()]);
            return false;
        }
    }

    public function verifyOtp(string $mobile, string $otp): bool
    {
        $stored = Cache::get("staff_otp_{$mobile}");
        return $stored && hash_equals($stored, $otp);
    }

    public function clearOtp(string $mobile): void
    {
        Cache::forget("staff_otp_{$mobile}");
        Cache::forget("staff_otp_attempts_{$mobile}");
    }

    public function trackFailedAttempt(string $mobile): int
    {
        $key = "staff_otp_attempts_{$mobile}";
        $attempts = Cache::get($key, 0) + 1;
        Cache::put($key, $attempts, now()->addMinutes(15));
        return $attempts;
    }

    // ─────────────────────────────────────────
    // 🔹 JWT TOKEN METHODS (Using APP_KEY - No .env changes)
    // ─────────────────────────────────────────

    /** ✅ Generate JWT Token for user */
    public function generateJwtToken(AdminUser $user): string
    {
        $payload = [
            'iss' => url('/'),
            'iat' => time(),
            'exp' => time() + ($this->jwtTtl * 60), // Convert minutes to seconds
            'sub' => (string) $user->id,
            'data' => [
                'user_id' => $user->id, 
                'mobile' => $user->mobile, 
                'name' => $user->name
            ]
        ];
        
        // ✅ Uses Laravel's APP_KEY (already secure & configured)
        return JWT::encode($payload, $this->jwtSecret, 'HS256');
    }

    /** ✅ Validate & decode JWT token */
    public function validateJwtToken(string $token): ?object
    {
        try {
            return JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
        } catch (\Exception $e) {
            return null;
        }
    }

    /** ✅ Save hashed token to database (remember_token field) */
    public function saveTokenToDb(AdminUser $user, string $token): bool
    {
        return $user->update(['remember_token' => hash('sha256', $token)]);
    }

    /** ✅ Verify if token matches stored hash */
    public function verifyTokenInDb(AdminUser $user, string $token): bool
    {
        return $user->remember_token && hash_equals($user->remember_token, hash('sha256', $token));
    }

    /** ✅ Revoke token (logout) - clear from database */
    public function revokeToken(AdminUser $user): bool
    {
        return $user->update(['remember_token' => null]);
    }

    /** ✅ Extract Bearer token from Authorization header */
    public function extractBearerToken(Request $request): ?string
    {
        $header = $request->header('Authorization', '');
        return preg_match('/Bearer\s(\S+)/', $header, $m) ? $m[1] : null;
    }

    // ─────────────────────────────────────────
    // 🔹 API DOCUMENTATION HELPERS
    // ─────────────────────────────────────────

    public function getRequiredFields(string $endpoint): array
    {
        return [
            'send-otp' => [
                'mobile'=>['type'=>'string','required'=>true,'pattern'=>'^[0-9]{10,15}$','example'=>'9876543210','description'=>'Registered mobile number']
            ],
            'verify-otp' => [
                'mobile'=>['type'=>'string','required'=>true,'pattern'=>'^[0-9]{10,15}$','example'=>'9876543210','description'=>'Same mobile used for OTP'],
                'otp'=>['type'=>'string','required'=>true,'pattern'=>'^[0-9]{6}$','example'=>'123456','description'=>'6-digit OTP']
            ],
            'logout' => [
                'Authorization'=>['type'=>'string','required'=>true,'description'=>'Bearer token from login response']
            ]
        ][$endpoint] ?? [];
    }

    /** ✅ Helper: Get JWT TTL in minutes */
    public function getJwtTtl(): int
    {
        return $this->jwtTtl;
    }
}