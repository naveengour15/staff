<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Repositories\Policy\PolicyRepositoryInterface;
use App\Repositories\Employee\StaffAuthRepository;
use Illuminate\Http\Request;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Log;

class PolicyController extends Controller
{
    protected StaffAuthRepository $authRepo;
    protected PolicyRepositoryInterface $policyRepo;

    // 🔹 Error Codes
    private const ERR = [
        'TOKEN_MISSING' => 'TOKEN_MISSING',
        'TOKEN_INVALID' => 'TOKEN_INVALID',
        'DATA_NOT_FOUND' => 'DATA_NOT_FOUND',
        'SERVER_ERROR' => 'SERVER_ERROR',
    ];

    public function __construct(StaffAuthRepository $authRepo, PolicyRepositoryInterface $policyRepo)
    {
        $this->authRepo = $authRepo;
        $this->policyRepo = $policyRepo;
    }

    // ─────────────────────────────────────────
    // 🔹 Token Validation (Same as StaffController)
    // ─────────────────────────────────────────
    private function verifyToken(Request $req): array
    {
        $token = $this->authRepo->extractBearerToken($req);
        if (!$token) return ['valid' => false, 'code' => self::ERR['TOKEN_MISSING'], 'msg' => 'Authorization token required.'];

        $decoded = $this->authRepo->validateJwtToken($token);
        if (!$decoded || !isset($decoded->data->user_id)) {
            return ['valid' => false, 'code' => self::ERR['TOKEN_INVALID'], 'msg' => 'Invalid or expired token.'];
        }

        $user = AdminUser::find($decoded->data->user_id);
        if (!$user || !$this->authRepo->verifyTokenInDb($user, $token)) {
            return ['valid' => false, 'code' => self::ERR['TOKEN_INVALID'], 'msg' => 'Token mismatch. Please login again.'];
        }

        return ['valid' => true, 'user_id' => $decoded->data->user_id,'tenant_id' => $user->tenant_id];
    }

    // ─────────────────────────────────────────
    // 🔹 Response Helpers
    // ─────────────────────────────────────────
    private function ok(string $msg, array $data = [], int $status = 200)
    {
        return response()->json(['success' => true, 'message' => $msg, 'data' => $data], $status);
    }

    private function err(int $status, string $code, string $msg, array $extra = [])
    {
        $r = ['success' => false, 'message' => $msg, 'error_code' => $code];
        if (!empty($extra['fields'])) $r['required_fields'] = $extra['fields'];
        if (app()->environment('local') && !empty($extra['debug'])) $r['debug'] = $extra['debug'];
        return response()->json($r, $status);
    }

    // ─────────────────────────────────────────
    // 🔹 Get Required Fields (For Error Response)
    // ─────────────────────────────────────────
    private function getRequiredFields(): array
    {
        return [
            'Authorization' => [
                'type' => 'string',
                'required' => true,
                'example' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGc...'
            ]
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 API 1: Get Terms & Conditions
    // ─────────────────────────────────────────
    public function getTermsConditions(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getRequiredFields()]);
            }

            $data = $this->policyRepo->getTermsConditions($auth);
            
            if (!$data) {
                return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'Terms & Conditions not found or inactive.', ['fields' => $this->getRequiredFields()]);
            }
           

            return $this->ok('Terms & Conditions fetched successfully.', $data);

        } catch (\Exception $e) {
            Log::error('Get Terms Conditions Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch Terms & Conditions.', [
                'fields' => $this->getRequiredFields(),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 2: Get Official Rule Book
    // ─────────────────────────────────────────
    public function getOfficialRuleBook(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getRequiredFields()]);
            }

            $data = $this->policyRepo->getOfficialRuleBook($auth);
            
            if (!$data) {
                return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'Official Rule Book not found or inactive.', ['fields' => $this->getRequiredFields()]);
            }

            return $this->ok('Official Rule Book fetched successfully.', $data);

        } catch (\Exception $e) {
            Log::error('Get Official Rule Book Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch Official Rule Book.', [
                'fields' => $this->getRequiredFields(),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 3: Get POSH Policy
    // ─────────────────────────────────────────
    public function getPoshPolicy(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getRequiredFields()]);
            }

            $data = $this->policyRepo->getPoshPolicy($auth);
            
            if (!$data) {
                return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'POSH Policy not found or inactive.', ['fields' => $this->getRequiredFields()]);
            }

            return $this->ok('POSH Policy fetched successfully.', $data);

        } catch (\Exception $e) {
            Log::error('Get POSH Policy Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch POSH Policy.', [
                'fields' => $this->getRequiredFields(),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 4: Get Travel Allowance Policy
    // ─────────────────────────────────────────
    public function getTravelAllowancePolicy(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getRequiredFields()]);
            }

            $data = $this->policyRepo->getTravelAllowancePolicy($auth);
            
            if (!$data) {
                return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'Travel Allowance Policy not found or inactive.', ['fields' => $this->getRequiredFields()]);
            }

            return $this->ok('Travel Allowance Policy fetched successfully.', $data);

        } catch (\Exception $e) {
            Log::error('Get Travel Policy Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch Travel Allowance Policy.', [
                'fields' => $this->getRequiredFields(),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }
}