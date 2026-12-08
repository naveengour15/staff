<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Repositories\Employee\LeaveRepositoryInterfaceApi;
use App\Repositories\Employee\StaffAuthRepository;
use Illuminate\Http\Request;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Log;

class LeaveControllerApi extends Controller
{
    protected StaffAuthRepository $authRepo;
    protected LeaveRepositoryInterfaceApi $leaveRepo;

    private const ERR = [
        'TOKEN_MISSING' => 'TOKEN_MISSING',
        'TOKEN_INVALID' => 'TOKEN_INVALID',
        'USER_NOT_FOUND' => 'USER_NOT_FOUND',
        'EMPLOYEE_NOT_FOUND' => 'EMPLOYEE_NOT_FOUND',
        'VALIDATION_ERROR' => 'VALIDATION_ERROR',
        'SERVER_ERROR' => 'SERVER_ERROR',
        'FORBIDDEN' => 'FORBIDDEN',
    ];

    public function __construct(StaffAuthRepository $authRepo, LeaveRepositoryInterfaceApi $leaveRepo)
    {
        $this->authRepo = $authRepo;
        $this->leaveRepo = $leaveRepo;
    }

    // ─────────────────────────────────────────
    // 🔹 Token Verify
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

        return ['valid' => true, 'user_id' => $decoded->data->user_id];
    }

    // ─────────────────────────────────────────
    // 🔹 Response Helpers
    // ─────────────────────────────────────────
    private function ok(string $msg, $data = null, int $status = 200)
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
    // 🔹 Required Fields: Apply Leave
    // ─────────────────────────────────────────
    private function getApplyLeaveFields(): array
    {
        return [
            'body' => [
                'leave_type' => [
                    'type' => 'string', 'required' => true, 'description' => 'Type of leave', 'example' => 'casual',
                    'allowed_values' => ['casual','sick','privilege','medical','unpaid','compensate','paid','halfday_paid','halfday_unpaid']
                ],
                'from_date' => ['type' => 'string', 'required' => true, 'description' => 'Leave start date', 'example' => '2026-05-25', 'format' => 'YYYY-MM-DD'],
                'to_date' => ['type' => 'string', 'required' => true, 'description' => 'Leave end date', 'example' => '2026-05-27', 'format' => 'YYYY-MM-DD', 'hint' => 'Must be >= from_date'],
                'reason' => ['type' => 'string', 'required' => false, 'description' => 'Reason for leave', 'example' => 'Family function', 'hint' => 'Max 500 characters'],
            ],
            'content_type' => 'application/json',
            'note' => 'Days will be auto-calculated. Status will be "pending" until approved.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Get My Leaves / Employee Leaves
    // ─────────────────────────────────────────
    private function getLeavesFields(): array
    {
        return [
            'headers' => ['Authorization' => ['type' => 'string', 'required' => true, 'example' => 'Bearer ...', 'description' => 'JWT Bearer Token']],
            'response' => ['leaves' => 'array of leave objects', 'total_count' => 'integer']
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Cancel Leave
    // ─────────────────────────────────────────
    private function getCancelLeaveFields(): array
    {
        return [
            'path_params' => ['id' => ['type' => 'integer', 'required' => true, 'description' => 'Leave ID to cancel']],
            'note' => 'Only pending leaves can be cancelled. Approved/rejected leaves cannot be cancelled via API.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 API 1: APPLY LEAVE (POST /apply-leave-api)
    // ─────────────────────────────────────────
    public function applyLeave(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getApplyLeaveFields()]);

            $validated = $request->validate([
                'leave_type' => ['required', 'string', 'in:casual,sick,privilege,medical,unpaid,compensate,paid,halfday_paid,halfday_unpaid'],
                'from_date' => ['required', 'date', 'date_format:Y-m-d'],
                'to_date' => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:from_date'],
                'reason' => ['nullable', 'string', 'max:500'],
            ], [
                'leave_type.required' => 'Leave type is required.',
                'leave_type.in' => 'Leave type must be one of: casual, sick, privilege, medical, unpaid, compensate, paid, halfday_paid, halfday_unpaid.',
                'from_date.required' => 'Start date is required.',
                'from_date.date_format' => 'Start date must be in YYYY-MM-DD format.',
                'to_date.required' => 'End date is required.',
                'to_date.date_format' => 'End date must be in YYYY-MM-DD format.',
                'to_date.after_or_equal' => 'End date must be after or equal to start date.',
                'reason.max' => 'Reason cannot exceed 500 characters.',
            ]);

            $result = $this->leaveRepo->applyLeave($auth['user_id'], [
                'leave_type' => $validated['leave_type'],
                'from_date' => $validated['from_date'],
                'to_date' => $validated['to_date'],
                'reason' => $validated['reason'] ?? null,
            ]);

            if (!$result['success']) {
                return $this->err(500, self::ERR['SERVER_ERROR'], $result['message'], ['fields' => $this->getApplyLeaveFields()]);
            }

            Log::info('Leave Applied', ['user_id' => $auth['user_id'], 'leave_id' => $result['leave']['id'], 'type' => $validated['leave_type']]);

            return $this->ok('Leave applied successfully.', $result['leave'], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
                'errors' => $e->errors(), 'fields' => $this->getApplyLeaveFields()
            ]);
        } catch (\Exception $e) {
            Log::error('ApplyLeave Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to apply leave.', [
                'fields' => $this->getApplyLeaveFields(), 'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 2: GET MY LEAVES (GET /get-my-leaves-api)
    // ─────────────────────────────────────────
    public function getMyLeaves(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getLeavesFields()]);

            $result = $this->leaveRepo->getMyLeaves($auth['user_id']);

            if (!$result['success']) {
                return $this->err(500, self::ERR['SERVER_ERROR'], $result['message'], ['fields' => $this->getLeavesFields()]);
            }

            Log::info('My Leaves Fetched', ['user_id' => $auth['user_id'], 'total_leaves' => $result['total_count']]);

            return $this->ok('My leaves fetched successfully.', [
                'leaves' => $result['leaves'],
                'total_count' => $result['total_count'],
                'employee' => $result['employee'] ?? null
            ]);

        } catch (\Exception $e) {
            Log::error('GetMyLeaves Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch leaves.', [
                'fields' => $this->getLeavesFields(), 'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 3: GET EMPLOYEE LEAVES (Manager sees subordinates) (GET /get-employee-leaves-api)
    // ─────────────────────────────────────────
    public function getEmployeeLeaves(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getLeavesFields()]);

            $result = $this->leaveRepo->getEmployeeLeaves($auth['user_id']);

            if (!$result['success']) {
                return $this->err(500, self::ERR['SERVER_ERROR'], $result['message'], ['fields' => $this->getLeavesFields()]);
            }

            Log::info('Employee Leaves Fetched', [
                'manager_user_id' => $auth['user_id'],
                'total_subordinate_leaves' => $result['total_count']
            ]);

            return $this->ok('Employee leaves fetched successfully.', [
                'manager' => $result['manager'] ?? null,
                'employee_leaves' => $result['employee_leaves'],
                'total_count' => $result['total_count'],
                'note' => $result['note'] ?? null
            ]);

        } catch (\Exception $e) {
            Log::error('GetEmployeeLeaves Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch employee leaves.', [
                'fields' => $this->getLeavesFields(), 'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 4: CANCEL LEAVE (PATCH /cancel-leave-api/{id})
    // ─────────────────────────────────────────
    public function cancelLeave(Request $request, int $id)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getCancelLeaveFields()]);

            $result = $this->leaveRepo->cancelLeave($auth['user_id'], $id);

            if (!$result['success']) {
                $statusCode = str_contains($result['message'], 'not found') ? 404 : 
                             (str_contains($result['message'], 'pending') ? 400 : 500);
                return $this->err($statusCode, self::ERR['SERVER_ERROR'], $result['message'], [
                    'fields' => $this->getCancelLeaveFields(),
                    'current_status' => $result['current_status'] ?? null,
                    'allowed_action' => $result['allowed_action'] ?? null
                ]);
            }

            Log::info('Leave Cancelled', [
                'user_id' => $auth['user_id'],
                'leave_id' => $id,
                'cancelled_at' => $result['leave']['cancelled_at']
            ]);

            return $this->ok('Leave cancelled successfully.', $result['leave']);

        } catch (\Exception $e) {
            Log::error('CancelLeave Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to cancel leave.', [
                'fields' => $this->getCancelLeaveFields(), 'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }
}