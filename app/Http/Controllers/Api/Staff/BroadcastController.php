<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Repositories\Employee\BroadcastRepositoryInterface;
use App\Repositories\Employee\StaffAuthRepository;
use Illuminate\Http\Request;
use App\Models\AdminUser;
use App\Models\Employee;
use Illuminate\Support\Facades\Log;

class BroadcastController extends Controller
{
    protected StaffAuthRepository $authRepo;
    protected BroadcastRepositoryInterface $broadcastRepo;

    private const ERR = [
        'TOKEN_MISSING' => 'TOKEN_MISSING',
        'TOKEN_INVALID' => 'TOKEN_INVALID',
        'USER_NOT_FOUND' => 'USER_NOT_FOUND',
        'EMPLOYEE_NOT_FOUND' => 'EMPLOYEE_NOT_FOUND',
        'VALIDATION_ERROR' => 'VALIDATION_ERROR',
        'SERVER_ERROR' => 'SERVER_ERROR',
    ];

    public function __construct(StaffAuthRepository $authRepo, BroadcastRepositoryInterface $broadcastRepo)
    {
        $this->authRepo = $authRepo;
        $this->broadcastRepo = $broadcastRepo;
    }

    // ─────────────────────────────────────────
    // 🔹 Token Validation (Reused pattern)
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
    // 🔹 Find Employee by AdminUser (Phone/Email)
    // ─────────────────────────────────────────
   
    private function findEmployeeByUser(AdminUser $user): ?Employee
    {
        return Employee::where('tenant_id', $user->tenant_id)
            ->where(function ($query) use ($user) {
                $query->where('phone', $user->mobile)
                    ->orWhere('email', $user->email);
            })
            ->first();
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
        if (!empty($extra['errors'])) $r['errors'] = $extra['errors'];
        if (app()->environment('local') && !empty($extra['debug'])) $r['debug'] = $extra['debug'];
        return response()->json($r, $status);
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Get Broadcasts
    // ─────────────────────────────────────────
    private function getRequiredFields(): array
    {
        return [
            'Authorization' => ['type' => 'string', 'required' => true, 'example' => 'Bearer ...', 'in' => 'header'],
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Mark Read
    // ─────────────────────────────────────────
    private function getRequiredFieldsForMarkRead(): array
    {
        return [
            'Authorization' => ['type' => 'string', 'required' => true, 'in' => 'header'],
            'status' => ['type' => 'string', 'required' => true, 'example' => 'accept|reject', 'in' => 'body'],
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 API 1: Get Unread Broadcasts (GET)
    // ─────────────────────────────────────────
    public function getUnreadBroadcasts(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getRequiredFields()]);
            }

            $user = AdminUser::find($auth['user_id']);
            if (!$user) {
                return $this->err(404, self::ERR['USER_NOT_FOUND'], 'User not found.', ['fields' => $this->getRequiredFields()]);
            }

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) {
                return $this->err(404, self::ERR['EMPLOYEE_NOT_FOUND'], 'Employee record not found.', ['fields' => $this->getRequiredFields()]);
            }

            // 🔹 Get department ID (if employee has department)
            $departmentId = null;
            if (!empty($employee->department)) {
                $departmentId = \App\Models\Department::where('name', $employee->department)->where('tenant_id', $employee->tenant_id)->value('id');
            }

            $result = $this->broadcastRepo->getUnreadBroadcasts($employee->id, $departmentId);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, self::ERR['USER_NOT_FOUND']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [500, self::ERR['SERVER_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getRequiredFields()]);
            }

            return $this->ok('Unread broadcasts fetched successfully.', [
                'broadcasts' => $result['broadcasts'],
                'total_count' => $result['total_count'],
                'employee_id' => $result['employee_id'],
                'department_id' => $result['department_id'],
            ]);

        } catch (\Exception $e) {
            Log::error('BroadcastController::getUnreadBroadcasts Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch broadcasts.', [
                'fields' => $this->getRequiredFields(),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 2: Mark Broadcast as Read/Accept/Reject (POST)
    // ─────────────────────────────────────────
    public function markBroadcastRead(Request $request, int $broadcastId)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getRequiredFieldsForMarkRead()]);
            }

            $user = AdminUser::find($auth['user_id']);
            if (!$user) {
                return $this->err(404, self::ERR['USER_NOT_FOUND'], 'User not found.', ['fields' => $this->getRequiredFieldsForMarkRead()]);
            }

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) {
                return $this->err(404, self::ERR['EMPLOYEE_NOT_FOUND'], 'Employee record not found.', ['fields' => $this->getRequiredFieldsForMarkRead()]);
            }

            $validated = $request->validate([
                'status' => ['required', 'string', 'in:accept,reject'],
            ], [
                'status.in' => 'Status must be either "accept" or "reject".',
            ]);

            $result = $this->broadcastRepo->markBroadcastRead(
                $employee->id,
                $broadcastId,
                $validated['status']
            );

            if (!$result['success']) {
                $errorMap = [
                    'BROADCAST_NOT_FOUND' => [404, self::ERR['DATA_NOT_FOUND']],
                    'UNAUTHORIZED' => [403, 'FORBIDDEN'],
                    'INVALID_STATUS' => [422, self::ERR['VALIDATION_ERROR']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [500, self::ERR['SERVER_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getRequiredFieldsForMarkRead()]);
            }

            return $this->ok($result['message'], [
                'broadcast_id' => $result['broadcast_id'],
                'status' => $result['status'],
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
                'errors' => $e->errors(),
                'fields' => $this->getRequiredFieldsForMarkRead()
            ]);
        } catch (\Exception $e) {
            Log::error('BroadcastController::markBroadcastRead Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to update broadcast.', [
                'fields' => $this->getRequiredFieldsForMarkRead(),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }
}