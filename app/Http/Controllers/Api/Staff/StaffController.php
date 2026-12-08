<?php
namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Repositories\Employee\StaffRepositoryInterface;
use App\Repositories\Employee\StaffAuthRepository;
use Illuminate\Http\Request;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Log;

class StaffController extends Controller
{
    protected StaffAuthRepository $authRepo;
    protected StaffRepositoryInterface $staffRepo;

    // 🔹 Error Codes (Centralized for consistency)
    private const ERR = [
        'TOKEN_MISSING' => 'TOKEN_MISSING',
        'TOKEN_INVALID' => 'TOKEN_INVALID',
        'USER_NOT_FOUND' => 'USER_NOT_FOUND',
        'DATA_NOT_FOUND' => 'DATA_NOT_FOUND',
        'VALIDATION_ERROR' => 'VALIDATION_ERROR',
        'SERVER_ERROR' => 'SERVER_ERROR',
    ];

    public function __construct(StaffAuthRepository $authRepo, StaffRepositoryInterface $staffRepo)
    {
        $this->authRepo = $authRepo;
        $this->staffRepo = $staffRepo;
    }

    // ─────────────────────────────────────────
    // 🔹 Token Validation (Using Existing Auth Repo Methods)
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
    // 🔹 Reusable: Get Required Fields by Endpoint
    // ─────────────────────────────────────────
   
    private function getRequiredFields(string $endpoint): array
    {
        $fields = [
            'profile' => [
                'Authorization' => [
                    'type' => 'string',
                    'required' => true,
                    'example' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGc...'
                ]
            ],

            'leave-information' => [
                'Authorization' => ['type' => 'string', 'required' => true, 'example' => 'Bearer ...'],
                'month' => ['type' => 'integer', 'required' => true, 'example' => 4],
                'year'  => ['type' => 'integer', 'required' => true, 'example' => 2026],
            ],

            'salary-information' => [
                'Authorization' => ['type' => 'string', 'required' => true, 'example' => 'Bearer ...'],
                'month' => ['type' => 'integer', 'required' => true, 'example' => 4],
                'year'  => ['type' => 'integer', 'required' => true, 'example' => 2026],
            ],

            'attendance-stats' => [
                'Authorization' => ['type' => 'string', 'required' => true, 'example' => 'Bearer ...'],
                'month' => ['type' => 'integer', 'required' => true, 'example' => 4],
                'year'  => ['type' => 'integer', 'required' => true, 'example' => 2026],
            ],
            'today-attendance' => [
                'Authorization' => [
                    'type' => 'string',
                    'required' => true,
                    'example' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGc...'
                ]
                // No body params needed - uses today's date automatically
            ],
            'my-leaves' => [
                'Authorization' => [
                    'type' => 'string',
                    'required' => true,
                    'example' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGc...'
                ]
                // No body params - returns all leaves for authenticated user
            ],
            // 🔹 Start Break Endpoint
            'start-break' => [
                'Authorization' => [
                    'type' => 'string',
                    'required' => true,
                    'example' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGc...'
                ]
            ],

            // 🔹 End Break Endpoint
            'end-break' => [
                'Authorization' => [
                    'type' => 'string',
                    'required' => true,
                    'example' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGc...'
                ]
            ],
            // 🔹 Monthly Attendance Endpoint
            'monthly-attendance' => [
                'Authorization' => [
                    'type' => 'string',
                    'required' => true,
                    'example' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGc...'
                ],
                'month' => [
                    'type' => 'integer',
                    'required' => true,
                    'example' => 5,
                    'description' => 'Month (1-12)'
                ],
                'year' => [
                    'type' => 'integer',
                    'required' => true,
                    'example' => 2026,
                    'description' => 'Year (4 digits)'
                ]
            ],

        ];

        return $fields[$endpoint] ?? $fields['profile'];
    }

    // ─────────────────────────────────────────
    // 🔹 API: Get Profile (UNCHANGED - Works as before)
    // ─────────────────────────────────────────
    public function getProfile(Request $req)
    {
        try {
            $auth = $this->verifyToken($req);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getRequiredFields('profile')
                ]);
            }

            $data = $this->staffRepo->getProfile($auth['user_id']);
            if (!$data) {
                return $this->err(404, self::ERR['USER_NOT_FOUND'], 'Employee profile not found.', [
                    'fields' => $this->getRequiredFields('profile')
                ]);
            }

            Log::info('Profile Fetched', ['user_id' => $auth['user_id']]);
            return $this->ok('Profile fetched successfully.', $data);

        } catch (\Exception $e) {
            Log::error('Get Profile Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch profile.', [
                'fields' => $this->getRequiredFields('profile'),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 1: Get Leave Information
    // ─────────────────────────────────────────
    public function getLeaveInformation(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getRequiredFields('leave-information')
                ]);
            }

            $validated = $request->validate([
                'month' => ['required', 'integer', 'between:1,12'],
                'year'  => ['required', 'integer', 'digits:4', 'min:2020', 'max:' . date('Y')]
            ], [
                'month.required' => 'Month is required.',
                'month.between'  => 'Month must be between 1 and 12.',
                'year.required'  => 'Year is required.',
                'year.integer'   => 'Year must be a number.',
            ]);

            $month = (int) $validated['month'];
            $year  = (int) $validated['year'];

            $data = $this->staffRepo->getLeaveInformationOnly($auth['user_id'], $month, $year);
            
            if (!$data) {
                return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'Leave information not found.', [
                    'fields' => $this->getRequiredFields('leave-information')
                ]);
            }

            Log::info('Leave Information Fetched', ['user_id' => $auth['user_id'], 'month' => $month, 'year' => $year]);

            return $this->ok('Leave information fetched successfully.', $data);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
                'errors' => $e->errors(),
                'fields' => $this->getRequiredFields('leave-information')
            ]);
        } catch (\Exception $e) {
            Log::error('Get Leave Information Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch leave information.', [
                'fields' => $this->getRequiredFields('leave-information'),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 2: Get Salary Information (NEW)
    // ─────────────────────────────────────────
    public function getSalaryInformation(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getRequiredFields('salary-information')
                ]);
            }

            $validated = $request->validate([
                'month' => ['required', 'integer', 'between:1,12'],
                'year'  => ['required', 'integer', 'digits:4', 'min:2020', 'max:' . date('Y')]
            ], [
                'month.required' => 'Month is required.',
                'month.between'  => 'Month must be between 1 and 12.',
                'year.required'  => 'Year is required.',
                'year.integer'   => 'Year must be a number.',
            ]);

            $month = (int) $validated['month'];
            $year  = (int) $validated['year'];

            $data = $this->staffRepo->getSalaryInformationOnly($auth['user_id'], $month, $year);
            
            if (!$data) {
                return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'Salary information not found.', [
                    'fields' => $this->getRequiredFields('salary-information')
                ]);
            }

            Log::info('Salary Information Fetched', ['user_id' => $auth['user_id'], 'month' => $month, 'year' => $year]);

            return $this->ok('Salary information fetched successfully.', $data);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
                'errors' => $e->errors(),
                'fields' => $this->getRequiredFields('salary-information')
            ]);
        } catch (\Exception $e) {
            Log::error('Get Salary Information Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch salary information.', [
                'fields' => $this->getRequiredFields('salary-information'),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 3: Get Attendance Stats (NEW)
    // ─────────────────────────────────────────
    public function getAttendanceStatus(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getRequiredFields('attendance-stats')
                ]);
            }

            $validated = $request->validate([
                'month' => ['required', 'integer', 'between:1,12'],
                'year'  => ['required', 'integer', 'digits:4', 'min:2020', 'max:' . date('Y')]
            ], [
                'month.required' => 'Month is required.',
                'month.between'  => 'Month must be between 1 and 12.',
                'year.required'  => 'Year is required.',
                'year.integer'   => 'Year must be a number.',
            ]);

            $month = (int) $validated['month'];
            $year  = (int) $validated['year'];

            $data = $this->staffRepo->getAttendanceStatsOnly($auth['user_id'], $month, $year);
            
            if (!$data) {
                return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'Attendance stats not found.', [
                    'fields' => $this->getRequiredFields('attendance-stats')
                ]);
            }

            Log::info('Attendance Stats Fetched', ['user_id' => $auth['user_id'], 'month' => $month, 'year' => $year]);

            return $this->ok('Attendance stats fetched successfully.', $data);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
                'errors' => $e->errors(),
                'fields' => $this->getRequiredFields('attendance-stats')
            ]);
        } catch (\Exception $e) {
            Log::error('Get Attendance Stats Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch attendance stats.', [
                'fields' => $this->getRequiredFields('attendance-stats'),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API: Get Today's Attendance with Breaks
    // ─────────────────────────────────────────
    public function getTodayAttendanceWithBreaks(Request $request)
    {
        try {
            // 🔹 Step 1: Verify Token
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getRequiredFields('today-attendance')
                ]);
            }

            // 🔹 Step 2: Fetch Data from Repository
            $data = $this->staffRepo->getTodayAttendanceWithBreaks($auth['user_id']);
            
            if (!$data) {
                return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'Attendance record not found for today.', [
                    'fields' => $this->getRequiredFields('today-attendance')
                ]);
            }

            Log::info('Today Attendance Fetched', ['user_id' => $auth['user_id']]);

            return $this->ok('Today\'s attendance fetched successfully.', $data);

        } catch (\Exception $e) {
            Log::error('Get Today Attendance Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch today\'s attendance.', [
                'fields' => $this->getRequiredFields('today-attendance'),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    
    // ─────────────────────────────────────────
        // 🔹 API: Get My Leaves (Full Data, Latest First)
    // ─────────────────────────────────────────
    public function getMyLeaves(Request $request)
    {
        try {
            // 🔹 Step 1: Verify Token
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getRequiredFields('my-leaves')
                ]);
            }

            // 🔹 Step 2: Fetch Data from Repository
            $data = $this->staffRepo->getMyLeaves($auth['user_id']);
            
            // Return empty array if no leaves found (not an error)
            $leaves = $data['leaves'] ?? [];

            Log::info('My Leaves Fetched', [
                'user_id' => $auth['user_id'], 
                'total_leaves' => count($leaves)
            ]);

            return $this->ok('My leaves fetched successfully.', [
                'leaves' => $leaves,
                'total_count' => count($leaves)
            ]);

        } catch (\Exception $e) {
            Log::error('Get My Leaves Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch leaves.', [
                'fields' => $this->getRequiredFields('my-leaves'),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API: Start Break (FIXED - Handles null response)
    // ─────────────────────────────────────────
    public function startBreak(Request $request)
    {
        try {
            // 🔹 Step 1: Verify Token
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getRequiredFields('start-break')
                ]);
            }

            // 🔹 Step 2: Start Break via Repository
            $result = $this->staffRepo->startBreak($auth['user_id']);
            
            // 🔹 FIXED: Check if result is null (not $result['success'])
            if (!$result) {
                return $this->err(400, self::ERR['VALIDATION_ERROR'], 'Unable to start break. Please check if you are clocked in and not already on break.', [
                    'fields' => $this->getRequiredFields('start-break')
                ]);
            }

            Log::info('Break Started', [
                'user_id' => $auth['user_id'],
                'break_id' => $result['break']['break_id'] ?? null,
                'break_start' => $result['break']['break_start'] ?? null
            ]);

            return $this->ok('Break started successfully.', $result);

        } catch (\Exception $e) {
            Log::error('Start Break Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to start break.', [
                'fields' => $this->getRequiredFields('start-break'),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API: End Break (FIXED - Handles null response)
    // ─────────────────────────────────────────
    public function endBreak(Request $request)
    {
        try {
            // 🔹 Step 1: Verify Token
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getRequiredFields('end-break')
                ]);
            }

            // 🔹 Step 2: End Break via Repository
            $result = $this->staffRepo->endBreak($auth['user_id']);
            
            // 🔹 FIXED: Check if result is null (not $result['success'])
            if (!$result) {
                return $this->err(400, self::ERR['VALIDATION_ERROR'], 'Unable to end break. Please check if you have an active break session.', [
                    'fields' => $this->getRequiredFields('end-break')
                ]);
            }

            Log::info('Break Ended', [
                'user_id' => $auth['user_id'],
                'break_id' => $result['break']['break_id'] ?? null,
                'duration' => $result['break']['formatted_duration'] ?? null
            ]);

            return $this->ok('Break ended successfully.', $result);

        } catch (\Exception $e) {
            Log::error('End Break Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to end break.', [
                'fields' => $this->getRequiredFields('end-break'),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API: Get Monthly Attendance (Full Month Data)
    // ─────────────────────────────────────────
    public function getMonthlyAttendance(Request $request)
    {
        try {
            // 🔹 Step 1: Verify Token
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getRequiredFields('monthly-attendance')
                ]);
            }

            // 🔹 Step 2: Validate Input
            $validated = $request->validate([
                'month' => ['required', 'integer', 'between:1,12'],
                'year'  => ['required', 'integer', 'digits:4', 'min:2020', 'max:' . date('Y')]
            ], [
                'month.required' => 'Month is required.',
                'month.between'  => 'Month must be between 1 and 12.',
                'year.required'  => 'Year is required.',
                'year.integer'   => 'Year must be a number.',
            ]);

            $month = (int) $validated['month'];
            $year  = (int) $validated['year'];

            // 🔹 Step 3: Fetch Data from Repository
            $data = $this->staffRepo->getMonthlyAttendance($auth['user_id'], $month, $year);
            
            if (!$data) {
                return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'Attendance data not found for this period.', [
                    'fields' => $this->getRequiredFields('monthly-attendance')
                ]);
            }

            Log::info('Monthly Attendance Fetched', [
                'user_id' => $auth['user_id'], 
                'month' => $month, 
                'year' => $year
            ]);

            return $this->ok('Monthly attendance fetched successfully.', $data);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
                'errors' => $e->errors(),
                'fields' => $this->getRequiredFields('monthly-attendance')
            ]);
        } catch (\Exception $e) {
            Log::error('Get Monthly Attendance Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch monthly attendance.', [
                'fields' => $this->getRequiredFields('monthly-attendance'),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

}