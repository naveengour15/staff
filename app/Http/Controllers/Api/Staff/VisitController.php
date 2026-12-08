<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Repositories\Employee\VisitRepositoryInterface;
use App\Repositories\Employee\StaffAuthRepository;
use Illuminate\Http\Request;
use App\Models\AdminUser;
use App\Models\Employee;
use Illuminate\Support\Facades\Log;

class VisitController extends Controller
{
    protected StaffAuthRepository $authRepo;
    protected VisitRepositoryInterface $visitRepo;

    private const ERR = [
        'TOKEN_MISSING' => 'TOKEN_MISSING',
        'TOKEN_INVALID' => 'TOKEN_INVALID',
        'USER_NOT_FOUND' => 'USER_NOT_FOUND',
        'EMPLOYEE_NOT_FOUND' => 'EMPLOYEE_NOT_FOUND',
        'VALIDATION_ERROR' => 'VALIDATION_ERROR',
        'SERVER_ERROR' => 'SERVER_ERROR',
    ];

    public function __construct(StaffAuthRepository $authRepo, VisitRepositoryInterface $visitRepo)
    {
        $this->authRepo = $authRepo;
        $this->visitRepo = $visitRepo;
    }

    // ─────────────────────────────────────────
    // 🔹 Token Validation (Reused from StaffController pattern)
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
    // 🔹 Find Employee by AdminUser (Phone/Email Lookup)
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
    // 🔹 Required Fields: Get My Visits
    // ─────────────────────────────────────────
    private function getRequiredFields(): array
    {
        return [
            'Authorization' => ['type' => 'string', 'required' => true, 'example' => 'Bearer ...', 'in' => 'header'],
            'from_date' => ['type' => 'string', 'required' => false, 'example' => '2026-05-01', 'in' => 'body'],
            'to_date' => ['type' => 'string', 'required' => false, 'example' => '2026-05-31', 'in' => 'body'],
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Submit Visit
    // ─────────────────────────────────────────
    private function getRequiredFieldsForSubmit(): array
    {
        return [
            'Authorization' => ['type' => 'string', 'required' => true, 'in' => 'header'],
            'shopname' => ['type' => 'string', 'required' => true, 'in' => 'form-data'],
            'mobile_number' => ['type' => 'string', 'required' => true, 'in' => 'form-data'],
            'short_note' => ['type' => 'string', 'required' => false, 'in' => 'form-data'],
            'photo' => ['type' => 'file', 'required' => true, 'example' => 'jpg/png/webp, max 10MB', 'in' => 'form-data'],
            'address' => ['type' => 'string', 'required' => true, 'in' => 'form-data'],
            'latitude' => ['type' => 'number', 'required' => false, 'in' => 'form-data'],
            'longitude' => ['type' => 'number', 'required' => false, 'in' => 'form-data'],
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 API 1: Get My Visits (POST - Optional Date Filter)
    // ─────────────────────────────────────────
    public function getMyVisits(Request $request)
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

            $validated = $request->validate([
                'from_date' => ['nullable', 'date', 'date_format:Y-m-d'],
                'to_date' => ['nullable', 'date', 'date_format:Y-m-d', 'after_or_equal:from_date'],
            ]);

            $data = $this->visitRepo->getVisitsByEmployee(
                $employee->id,
                $validated['from_date'] ?? null,
                $validated['to_date'] ?? null
            ); 

            if (!empty($data['error'])) {
                return $this->err(500, self::ERR['SERVER_ERROR'], $data['error'], ['fields' => $this->getRequiredFields()]);
            }

            $message = ($validated['from_date'] && $validated['to_date'])
                ? "Visits fetched ({$validated['from_date']} to {$validated['to_date']})."
                : "All visits fetched successfully.";

            return $this->ok($message, $data);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
                'errors' => $e->errors(),
                'fields' => $this->getRequiredFields()
            ]);
        } catch (\Exception $e) {
            Log::error('VisitController::getMyVisits Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch visits.', [
                'fields' => $this->getRequiredFields(),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 2: Add Today Visit (POST - Multipart/Form-Data)
    // ─────────────────────────────────────────
    public function addTodayVisit(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getRequiredFieldsForSubmit()]);
            }

            $user = AdminUser::find($auth['user_id']);
            if (!$user) {
                return $this->err(404, self::ERR['USER_NOT_FOUND'], 'User not found.', ['fields' => $this->getRequiredFieldsForSubmit()]);
            }

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) {
                return $this->err(404, self::ERR['EMPLOYEE_NOT_FOUND'], 'Employee record not found.', ['fields' => $this->getRequiredFieldsForSubmit()]);
            }

            $validated = $request->validate([
                'shopname' => ['required', 'string', 'max:255'],
                'mobile_number' => ['required', 'string', 'max:20'],
                'short_note' => ['nullable', 'string', 'max:500'],
                'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
                'address' => ['required', 'string', 'max:500'],
                'latitude' => ['nullable', 'numeric', 'between:-90,90'],
                'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            ]);

            $visitData = [
                'shopname' => $validated['shopname'],
                'mobile_number' => $validated['mobile_number'],
                'short_note' => $validated['short_note'] ?? null,
                'photo' => $request->file('photo'),
                'address' => $validated['address'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'require_photo' => true,
            ];

            $result = $this->visitRepo->addTodayVisit($employee->id, $visitData);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, self::ERR['USER_NOT_FOUND']],
                    'PHOTO_UPLOAD_FAILED' => [422, self::ERR['VALIDATION_ERROR']],
                    'DB_ERROR' => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getRequiredFieldsForSubmit()]);
            }

            Log::info('Visit Added', [
                'user_id' => $auth['user_id'],
                'employee_id' => $employee->id,
                'visit_id' => $result['visit']['id']
            ]);

            return $this->ok('Visit added successfully.', $result['visit']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
                'errors' => $e->errors(),
                'fields' => $this->getRequiredFieldsForSubmit()
            ]);
        } catch (\Exception $e) {
            Log::error('VisitController::addTodayVisit Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to add visit.', [
                'fields' => $this->getRequiredFieldsForSubmit(),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }
}