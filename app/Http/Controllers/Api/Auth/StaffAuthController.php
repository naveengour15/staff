<?php
namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Repositories\Employee\StaffAuthRepository;
use App\Models\AdminUser;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StaffAuthController extends Controller
{
    protected StaffAuthRepository $repo;

    // 🔹 Error Codes (Simple constants)
    private const ERR = [
        'VAL'=>'VALIDATION_ERROR',
        'NOT_FOUND'=>'USER_NOT_FOUND',
        'INACTIVE'=>'ACCOUNT_INACTIVE',
        'INVALID'=>'ACCOUNT_INVALID',
        'OTP'=>'OTP_INVALID',
        'BLOCKED'=>'OTP_BLOCKED',
        'LIMITED'=>'RATE_LIMITED',
        'SEND_FAIL'=>'OTP_SEND_FAILED',
        'LOGIN_FAIL'=>'LOGIN_FAILED',
        'TOKEN'=>'TOKEN_INVALID',
        'TOKEN_MISS'=>'TOKEN_MISSING',
        'LOGOUT_FAIL'=>'LOGOUT_FAILED'
    ];
    
    private const OK = [
        'OTP_SENT'=>'OTP_SENT',
        'LOGIN'=>'LOGIN_SUCCESS',
        'LOGOUT'=>'LOGOUT_SUCCESS'
    ];

    public function __construct(StaffAuthRepository $repo) 
    { 
        $this->repo = $repo; 
    }

    // ─────────────────────────────────────────
    // 🔹 RESPONSE HELPERS (Clean & Reusable)
    // ─────────────────────────────────────────

    private function ok(string $msg, array $data=[], string $code='', int $status=200)
    {
        $r = ['success'=>true, 'message'=>$msg];
        if($data) $r['data'] = $data;
        if($code) $r['code'] = $code;
        return response()->json($r, $status);
    }

    private function err(int $status, string $code, string $msg, array $extra=[])
    {
        $r = ['success'=>false, 'message'=>$msg, 'error_code'=>$code];
        if(!empty($extra['fields'])) $r['required_fields'] = $extra['fields'];
        if(!empty($extra['errors'])) $r['errors'] = $extra['errors'];
        if(isset($extra['remaining'])) $r['attempts_remaining'] = $extra['remaining'];
        if(isset($extra['wait'])) $r['wait_seconds'] = $extra['wait'];
        if(app()->environment('local') && !empty($extra['debug'])) $r['debug'] = $extra['debug'];
        return response()->json($r, $status);
    }

    // ─────────────────────────────────────────
    // 🔹 API: Send OTP
    // ─────────────────────────────────────────
    
    public function sendOtp(Request $req)
    {
        try {
            $v = $req->validate(
                ['mobile'=>['required','string','regex:/^[0-9]{10,15}$/']], 
                ['mobile.required'=>'Mobile number is required.', 'mobile.regex'=>'Enter valid 10-15 digit mobile.']
            );
            
            $user = $this->repo->findUserByMobile($v['mobile']);
            if(!$user) return $this->err(404, self::ERR['NOT_FOUND'], 'Mobile not registered. Contact admin.', ['fields'=>$this->repo->getRequiredFields('send-otp')]);
            if(!$user->isAllowedToLogin()) return $this->err(403, self::ERR['INACTIVE'], 'Account not activated.', ['fields'=>$this->repo->getRequiredFields('send-otp')]);

            $otp = $this->repo->generateAndStoreOtp($user, $req);
            $this->repo->sendOtpNotification($user->mobile, $otp, config('app.name','ChaloOnline'));
            
            Log::info('OTP Sent', ['mobile'=>$this->mask($user->mobile),'otp'=>$otp, 'ip'=>$req->ip()]);
            return $this->ok('OTP sent successfully.', ['mobile_masked'=>$this->mask($user->mobile),'otp'=>$otp, 'otp_expires_in'=>300], self::OK['OTP_SENT']);

        } catch(\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VAL'], 'Please check input fields.', ['errors'=>$e->errors(), 'fields'=>$this->repo->getRequiredFields('send-otp')]);
        } catch(\Exception $e) {
            Log::error('Send OTP Error', ['error'=>$e->getMessage()]);
            return $this->err(500, self::ERR['SEND_FAIL'], 'Failed to send OTP. Try again.', ['fields'=>$this->repo->getRequiredFields('send-otp'), 'debug'=>app()->environment('local')?['msg'=>$e->getMessage()]:null]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API: Verify OTP & Login (Returns JWT)
    // ─────────────────────────────────────────
    
    public function verifyOtp(Request $req)
    {
        try {
            $v = $req->validate([
                'mobile'=>['required','string','regex:/^[0-9]{10,15}$/'],
                'otp'=>['required','string','digits:6']
            ], ['mobile.required'=>'Mobile required.','otp.required'=>'OTP required.','otp.digits'=>'OTP must be 6 digits.']);

            // ✅ Verify OTP
            if(!$this->repo->verifyOtp($v['mobile'], $v['otp'])) {
                $attempts = $this->repo->trackFailedAttempt($v['mobile']);
                if($attempts >= 5) { 
                    $this->repo->clearOtp($v['mobile']); 
                    return $this->err(429, self::ERR['BLOCKED'], 'Too many attempts. Request new OTP.', ['fields'=>$this->repo->getRequiredFields('verify-otp'), 'wait'=>900]); 
                }
                return $this->err(422, self::ERR['OTP'], 'Invalid OTP. Try again.', ['fields'=>$this->repo->getRequiredFields('verify-otp'), 'remaining'=>5-$attempts]);
            }

            // ✅ Find & Validate User
            $user = $this->repo->findUserByMobile($v['mobile']);
            if(!$user || !$user->isAllowedToLogin()) { 
                $this->repo->clearOtp($v['mobile']); 
                return $this->err(403, self::ERR['INVALID'], 'Account not found or inactive.', ['fields'=>$this->repo->getRequiredFields('verify-otp')]); 
            }

            // ✅ Generate JWT Token using APP_KEY & Save to DB
            $jwt = $this->repo->generateJwtToken($user);
            if(!$this->repo->saveTokenToDb($user, $jwt)) {
                return $this->err(500, self::ERR['LOGIN_FAIL'], 'Login failed. Try again.', ['fields'=>$this->repo->getRequiredFields('verify-otp')]);
            }

            // ✅ Cleanup & Prepare Response
            $this->repo->clearOtp($v['mobile']);
            $emp = $this->findEmp($user);
            $user->update(['last_login_at'=>now()]);

            Log::info('Login Success', ['user_id'=>$user->id, 'mobile'=>$this->mask($v['mobile'])]);

            return $this->ok('Login successful.', [
                'access_token' => $jwt,                    // 🔹 JWT Token (signed with APP_KEY)
                'token_type' => 'Bearer',
                'expires_in' => $this->repo->getJwtTtl() * 60,  // 24 hours in seconds
                'user' => ['id'=>$user->id, 'name'=>$user->name, 'mobile'=>$this->mask($user->mobile)],
                'employee' => $emp ? ['id'=>$emp->id, 'name'=>$emp->full_name, 'dept'=>$emp->department] : null,
                'redirect_to' => $emp ? 'staff.dashboard' : 'admin.dashboard'
            ], self::OK['LOGIN']);

        } catch(\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VAL'], 'Please check input fields.', ['errors'=>$e->errors(), 'fields'=>$this->repo->getRequiredFields('verify-otp')]);
        } catch(\Exception $e) {
            Log::error('Verify OTP Error', ['error'=>$e->getMessage()]);
            return $this->err(500, self::ERR['LOGIN_FAIL'], 'Login failed. Try again.', ['fields'=>$this->repo->getRequiredFields('verify-otp'), 'debug'=>app()->environment('local')?['msg'=>$e->getMessage()]:null]);
        }
    }

    
    public function logout(Request $req)
    {
        try {
            // ✅ Step 1: Get token from Authorization header
            $token = $this->repo->extractBearerToken($req);
            if(!$token) {
                return $this->err(401, self::ERR['TOKEN_MISS'], 'Authorization token required.', [
                    'fields'=>['Authorization'=>['type'=>'string','required'=>true,'description'=>'Bearer token from login']]
                ]);
            }

            // ✅ Step 2: Validate JWT (using APP_KEY)
            $decoded = $this->repo->validateJwtToken($token);
            if(!$decoded || !isset($decoded->data->user_id)) {
                return $this->err(401, self::ERR['TOKEN'], 'Invalid or expired token.');
            }

            // ✅ Step 3: Find user & verify token in DB
            $user = AdminUser::find($decoded->data->user_id);
            if(!$user || !$this->repo->verifyTokenInDb($user, $token)) {
                return $this->err(401, self::ERR['TOKEN'], 'Token mismatch. Please login again.');
            }

            // ✅ Step 4: Revoke token (delete from DB)
            if(!$this->repo->revokeToken($user)) {
                return $this->err(500, self::ERR['LOGOUT_FAIL'], 'Logout failed. Try again.');
            }

            Log::info('Logout Success', ['user_id'=>$user->id, 'ip'=>$req->ip()]);
            return $this->ok('Logged out successfully.', [], self::OK['LOGOUT']);

        } catch(\Exception $e) {
            Log::error('Logout Error', ['error'=>$e->getMessage()]);
            return $this->err(500, self::ERR['LOGOUT_FAIL'], 'Logout failed. Try again.', ['debug'=>app()->environment('local')?['msg'=>$e->getMessage()]:null]);
        }
    }

   
    // ─────────────────────────────────────────
    // 🔹 HELPERS
    // ─────────────────────────────────────────

    private function findEmp(AdminUser $u): ?Employee
    {
        if($u->email && $e=Employee::where('email',$u->email)->first()) return $e;
        if($u->employee_code && $e=Employee::where('employee_code',$u->employee_code)->first()) return $e;
        if($u->mobile) {
            $clean = preg_replace('/[^0-9]/','',$u->mobile);
            if($clean && $e=Employee::whereRaw("REPLACE(REPLACE(phone,'-',''),' ','') LIKE ?",["%{$clean}%"])->first()) return $e;
        }
        return null;
    }

    private function mask(string $m): string {
        $c = preg_replace('/[^0-9]/','',$m);
        return strlen($c)>=10 ? substr($c,0,2).'*****'.substr($c,-2) : $m;
    }
     
    

    
}