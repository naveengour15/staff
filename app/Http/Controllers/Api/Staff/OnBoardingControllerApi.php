<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Repositories\Employee\OnboardingRepositoryInterface;
use App\Repositories\Employee\StaffAuthRepository;
use Illuminate\Http\Request;
use App\Models\AdminUser;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Role;
use Illuminate\Support\Facades\Log;

class OnBoardingControllerApi extends Controller
{
    protected StaffAuthRepository $authRepo;
    protected OnboardingRepositoryInterface $onboardingRepo;

    private const ERR = [
        'TOKEN_MISSING' => 'TOKEN_MISSING',
        'TOKEN_INVALID' => 'TOKEN_INVALID',
        'USER_NOT_FOUND' => 'USER_NOT_FOUND',
        'EMPLOYEE_NOT_FOUND' => 'EMPLOYEE_NOT_FOUND',
        'VALIDATION_ERROR' => 'VALIDATION_ERROR',
        'SERVER_ERROR' => 'SERVER_ERROR',
    ];

    public function __construct(StaffAuthRepository $authRepo, OnboardingRepositoryInterface $onboardingRepo)
    {
        $this->authRepo = $authRepo;
        $this->onboardingRepo = $onboardingRepo;
    }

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
            return ['valid' => false, 'code' => self::ERR['TOKEN_INVALID'], 'msg' => 'Token mismatch.'];
        }

        return ['valid' => true, 'user_id' => $decoded->data->user_id];
    }

    
    private function findEmployeeByUser(AdminUser $user): ?Employee
    {
        return Employee::where('tenant_id', $user->tenant_id)
            ->where(function ($query) use ($user) {
                $query->where('phone', $user->mobile)
                    ->orWhere('email', $user->email);
            })
            ->first();
    }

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

    private function getClockInFields(): array
    {
        return [
            'headers' => ['Authorization' => ['type' => 'string', 'required' => true, 'description' => 'JWT Bearer Token']],
            'body' => [
                'selfie_data' => ['type' => 'file', 'required' => true, 'description' => 'Selfie Image (jpg/png/jpeg, max 10MB)'],
                'location'    => ['type' => 'string', 'required' => true, 'description' => 'GPS: 28.7041,77.1025']
            ],
            'content_type' => 'multipart/form-data'
        ];
    }

    private function getClockOutFields(): array
    {
        return [
            'headers' => ['Authorization' => ['type' => 'string', 'required' => true, 'description' => 'JWT Bearer Token']],
            'body' => ['location' => ['type' => 'string', 'required' => true, 'description' => 'GPS: 28.7041,77.1025']],
            'content_type' => 'multipart/form-data'
        ];
    }

    // 🔹 CLOCK IN
    public function clockIn(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);

           
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg']);
            }

            if (!$auth['valid']) {
               return  $this->err(401, $auth['code'], $auth['msg'],['fields' => $this->getClockInFields()]);
            }

            $user = AdminUser::find($auth['user_id']);
            if (!$user) return $this->err(404, self::ERR['USER_NOT_FOUND'], 'User not found.', ['fields' => $this->getClockInFields()]);

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return $this->err(404, self::ERR['EMPLOYEE_NOT_FOUND'], 'Employee record not found.', ['fields' => $this->getClockInFields()]);

            $validated = $request->validate([
                'selfie_data' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
                'location'    => ['required', 'string', 'min:5'],
            ]);

            $result = $this->onboardingRepo->clockIn($employee->id, [
                'selfie_data'    => $request->file('selfie_data'),
                'location'       => $validated['location'],
                'require_selfie' => true,
                'marked_by'      => $user->id,
            ]);

            if (!$result['success']) {
                $map = [
                    'ALREADY_CLOCKED_IN'   => [409, 'ALREADY_CLOCKED_IN'], // 🔥 1x/Day Check
                    'SELFIE_UPLOAD_FAILED' => [422, self::ERR['VALIDATION_ERROR']],
                    'EMPLOYEE_NOT_FOUND'   => [404, self::ERR['USER_NOT_FOUND']],
                    'DB_ERROR'             => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $map[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getClockInFields()]);
            }

            Log::info('Clock-In Success', ['user_id' => $auth['user_id'], 'emp_id' => $employee->id]);
            return $this->ok($result['message'], $result['attendance']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Validation failed.', [
                'errors' => $e->errors(), 'fields' => $this->getClockInFields()
            ]);
        } catch (\Exception $e) {
            Log::error('ClockIn Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to clock in.', ['fields' => $this->getClockInFields()]);
        }
    }

    // 🔹 CLOCK OUT
    public function clockOut(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getClockOutFields()]);

            $user = AdminUser::find($auth['user_id']);
            if (!$user) return $this->err(404, self::ERR['USER_NOT_FOUND'], 'User not found.', ['fields' => $this->getClockOutFields()]);

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return $this->err(404, self::ERR['EMPLOYEE_NOT_FOUND'], 'Employee record not found.', ['fields' => $this->getClockOutFields()]);

            $validated = $request->validate([
                'location' => ['required', 'string', 'min:5'],
            ]);

            $result = $this->onboardingRepo->clockOut($employee->id, ['location' => $validated['location']]);

            if (!$result['success']) {
                $map = [
                    'CLOCK_IN_REQUIRED'    => [403, 'CLOCK_IN_REQUIRED'],     // 🔥 Bina ClockIn ke nahi hoga
                    'ALREADY_CLOCKED_OUT'  => [409, 'ALREADY_CLOCKED_OUT'],   // 🔥 1x/Day Check
                    'EMPLOYEE_NOT_FOUND'   => [404, self::ERR['USER_NOT_FOUND']],
                    'DB_ERROR'             => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $map[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getClockOutFields()]);
            }

            Log::info('Clock-Out Success', ['user_id' => $auth['user_id'], 'emp_id' => $employee->id]);
            return $this->ok($result['message'], $result['attendance']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Validation failed.', [
                'errors' => $e->errors(), 'fields' => $this->getClockOutFields()
            ]);
        } catch (\Exception $e) {
            Log::error('ClockOut Error', ['error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to clock out.', ['fields' => $this->getClockOutFields()]);
        }
    }

     // ─────────────────────────────────────────
    // 🔹 Required Fields: Get Roles
    // ─────────────────────────────────────────
    private function getDepartmentsFields(): array
    {
        return [
            'headers' => [
                'Authorization' => ['type' => 'string', 'required' => false, 'description' => 'Bearer Token (Optional)']
            ]
        ];
    }

   
    private function getRolesFields(): array
    {
        return [
            'headers' => [
                'Authorization' => ['type' => 'string', 'required' => false, 'description' => 'Bearer Token (Optional)']
            ],
            'query_params' => [
                'department_id' => [
                    'type' => 'integer',
                    'required' => true,
                    'description' => 'Department ID to fetch roles',
                    'example' => '5'
                ]
            ]
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 API 1: Get Active Departments (Direct GET) - JSON Forced
    // ─────────────────────────────────────────
    public function getDepartments(Request $request)
    {
        try {
            // 🔹 Exact Query as requested
            $departments = Department::where('is_active', 1)
                ->orderBy('name', 'asc')
                ->get(['id', 'name', 'head_name']);

            // ✅ Force JSON response with proper headers
            return response()->json([
                'success' => true,
                'message' => 'Departments fetched successfully.',
                'data' => $departments
            ], 200, [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ]);

        } catch (\Exception $e) {
            Log::error('OnboardingController::getDepartments Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // ✅ Return JSON error even on exception
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch departments.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getDepartmentsFields()
            ], 500, [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 2: Get Roles by Department ID (Direct GET) - JSON Forced
    // ─────────────────────────────────────────
    public function getRoles(Request $request)
    {
        try {
            $validated = $request->validate([
                'department_id' => ['required', 'integer', 'exists:departments,id'],
            ]);

            // 🔹 Filtered by department_id + Active + Exclude Super Admin
            $roles = Role::where('department_id', $validated['department_id'])
                ->where('is_active', 1)
                ->where('name', '!=', 'Super Admin')
                ->orderBy('name', 'asc')
                ->get(['id', 'name', 'slug', 'description']);

            // ✅ Force JSON response
            return response()->json([
                'success' => true,
                'message' => 'Roles fetched successfully.',
                'data' => $roles
            ], 200, [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // ✅ Validation error in JSON format
            return response()->json([
                'success' => false,
                'message' => 'Invalid department ID.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'required_fields' => $this->getRolesFields()
            ], 422, [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ]);
        } catch (\Exception $e) {
            Log::error('OnboardingController::getRoles Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // ✅ Server error in JSON format
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch roles.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getRolesFields()
            ], 500, [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ]);
        }
    }

    // **********register onboarding api start here******

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Register Employee (Updated with Auto-Mapping)
    // ─────────────────────────────────────────
    private function getRegisterFields(): array
    {
        return [
            'body' => [
                // ✅ Required Core Fields (5)
                'full_name' => [
                    'type' => 'string', 'required' => true,
                    'description' => 'Employee full name',
                    'example' => 'Rahul Kumar', 'hint' => 'Min 3 characters'
                ],
                'date_of_birth' => [
                    'type' => 'string', 'required' => true,
                    'description' => 'Date of birth',
                    'example' => '1995-08-15', 'format' => 'YYYY-MM-DD',
                    'hint' => 'Must be valid date, employee should be 18+ years'
                ],
                'gender' => [
                    'type' => 'string', 'required' => true,
                    'description' => 'Gender',
                    'example' => 'Male',
                    'allowed_values' => ['Male', 'Female', 'Non-Binary', 'Prefer not to say'],
                    'hint' => 'Only these 4 values allowed'
                ],
                'phone' => [
                    'type' => 'string', 'required' => true,
                    'description' => 'Phone number (Unique Identifier)',
                    'example' => '9876543210', 'format' => '10 digits numeric',
                    'hint' => 'Same phone will UPDATE existing record, not create duplicate'
                ],
                'email' => [
                    'type' => 'string', 'required' => true,
                    'description' => 'Email address',
                    'example' => 'rahul@example.com', 'format' => 'valid email format',
                    'hint' => 'Must be unique if provided'
                ],
                
                // 🔹 Optional Fields (With Auto-Mapping Hints)
                'category' => [
                    'type' => 'string', 'required' => false,
                    'description' => 'Employee category',
                    'example' => 'General',
                    'allowed_values' => ['General', 'OBC', 'SC', 'ST', 'EWS'],
                    'hint' => 'Select from allowed values or leave empty'
                ],
                'blood_group' => [
                    'type' => 'string', 'required' => false,
                    'description' => 'Blood group',
                    'example' => 'O+',
                    'allowed_values' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
                    'hint' => 'Select from standard blood groups or leave empty'
                ],
                'department_id' => [
                    'type' => 'integer', 'required' => false,
                    'description' => 'Department ID (auto-fetches department name)',
                    'example' => 2,
                    'hint' => 'Fetch from GET /api/staff/departments. System auto-fills "department" field'
                ],
                'position_id' => [
                    'type' => 'integer', 'required' => false,
                    'description' => 'Role/Position ID (auto-fetches position name)',
                    'example' => 5,
                    'hint' => 'Fetch from GET /api/staff/roles?department_id=X. System auto-fills "position" field'
                ],
                'date_of_joining' => [
                    'type' => 'string', 'required' => true,
                    'description' => 'Joining date',
                    'example' => '2026-05-19', 'format' => 'YYYY-MM-DD',
                    'default' => 'Today\'s date if not provided'
                ],
                'employment_type' => [
                    'type' => 'string', 'required' => false,
                    'description' => 'Employment type',
                    'example' => 'Full-Time',
                    'allowed_values' => ['Full-Time', 'Part-Time', 'Contractual', 'Intern', 'Probation'],
                    'default' => 'Full-Time'
                ],
                'reporting_manager_id' => [
                    'type' => 'integer',
                    'required' => false,
                    'description' => 'Employee ID of the reporting manager',
                    'example' => 12,
                    'hint' => 'Required: Valid employee ID. Manager name will be auto-fetched from the system.'
                ],
                'reporting_manager' => [
                    'type' => 'string', 'required' => false,
                    'description' => 'Reporting manager name',
                    'example' => 'Amit Sharma',
                    'hint' => 'Optional: Name of manager (not ID)'
                ],
            ],
            'content_type' => 'application/json',
            'note' => 'department_id and position_id are optional. If supplied, their names will be auto-fetched. Existing records with the same phone number will be updated, not duplicated.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Step 1: Register Employee (POST - With Auto-Mapping)
    // ─────────────────────────────────────────
    public function register(Request $request)
    {
        try {
            // 🔹 Validation (Core + Optional Fields)
            $validated = $request->validate([
                // ✅ Required
                'full_name'     => ['required', 'string', 'min:3', 'max:255'],
                'date_of_birth' => ['required', 'date', 'before:-18 years'],
                'gender'        => ['required', 'string', 'in:Male,Female,Non-Binary,Prefer not to say'],
                'phone'         => ['required', 'string', 'regex:/^[0-9]{10}$/'],
                'email'         => ['required', 'email', 'max:255'],
                // 🔹 Optional
                'category'         => ['nullable', 'string', 'in:General,OBC,SC,ST,EWS'],
                'blood_group'      => ['nullable', 'string', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
                'department_id'    => ['nullable', 'integer', 'exists:departments,id'],
                'position_id'      => ['nullable', 'integer', 'exists:roles,id'],
                'date_of_joining'  => ['required', 'date', 'after_or_equal:2000-01-01'],
                'employment_type'  => ['nullable', 'string', 'in:Full-Time,Part-Time,Contractual,Intern,Probation'],
                'reporting_manager_id' => ['nullable', 'integer', 'exists:employees,id'],
                'reporting_manager'=> ['nullable', 'string', 'max:255'],
            ], [
                'gender.in' => 'Gender must be: Male, Female, Non-Binary, or Prefer not to say',
                'phone.regex' => 'Phone must be 10 digits numeric (e.g., 9876543210)',
                'category.in' => 'Category must be: General, OBC, SC, ST, or EWS',
                'blood_group.in' => 'Blood group must be: A+, A-, B+, B-, AB+, AB-, O+, or O-',
                'employment_type.in' => 'Employment type must be: Full-Time, Part-Time, Contractual, Intern, or Probation',
                'date_of_birth.before' => 'Employee must be at least 18 years old',
            ]);

            // 🔹 Prepare Data for Repository (No duplicates, clean mapping)
            $registerData = [
                'tenant_id'            => $request->input('tenant_id'),
                'full_name'            => $validated['full_name'],
                'date_of_birth'        => $validated['date_of_birth'],
                'gender'               => $validated['gender'],
                'category'             => $validated['category'] ?? null,
                'blood_group'          => $validated['blood_group'] ?? null,
                'phone'                => $validated['phone'],
                'email'                => $validated['email'],
                'department_id'        => $validated['department_id'] ?? null,
                'role_id'          => $validated['position_id'] ?? null,
                'date_of_joining'      => $validated['date_of_joining'] ?? null,
                'employment_type'      => $validated['employment_type'] ?? null,
                'reporting_manager'    => $validated['reporting_manager'] ?? null,
                'reporting_manager_id'    => $validated['reporting_manager_id'] ?? null,
            ];

            // 🔹 Call Repository
            $result = $this->onboardingRepo->registerEmployee($registerData);

            if (!$result['success']) {
                $errorMap = [
                    'DUPLICATE_ENTRY' => [409, 'DUPLICATE_ENTRY'],
                    'DB_ERROR'        => [500, self::ERR['SERVER_ERROR']],
                    'SERVER_ERROR'    => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getRegisterFields()]);
            }

            $statusCode = $result['is_new'] ? 201 : 200;
            $message = $result['is_new'] 
                ? 'Employee registered successfully.' 
                : 'Employee updated successfully (phone already exists).';

            Log::info('Employee Register/Update', [
                'phone' => $validated['phone'],
                'employee_id' => $result['employee']['id'],
                'is_new' => $result['is_new']
            ]);

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $result['employee']
            ], $statusCode, ['Content-Type' => 'application/json']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please check input fields.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'required_fields' => $this->getRegisterFields()
            ], 422, ['Content-Type' => 'application/json']);
        } catch (\Exception $e) {
            Log::error('OnboardingController::register Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to register employee.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getRegisterFields()
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Employee Department accroding
    // ─────────────────────────────────────────
    private function getEmployeesFields()
    {
        return [
            'department_id' => [
                'type' => 'integer',
                'required' => true,
                'description' => 'Department ID',
                'example' => 1,
                'hint' => 'Provide a valid department ID to get employees.'
            ]
        ];
    }
    public function getEmployeesByDepartment(Request $request)
    {
        $tenantId = getTenantIdApi(); 
        try {
            $validated = $request->validate([
                'department_id' => ['required', 'integer', 'exists:departments,id'],
            ]);

            $employees = Employee::where('tenant_id', $tenantId)->where('department_id', $validated['department_id'])
                ->whereNull('deleted_at')
                ->orderBy('full_name', 'asc')
                ->get([
                    'id',
                    'employee_code',
                    'full_name',
                    'email',
                    'phone'
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Employees fetched successfully.',
                'data' => $employees
            ], 200, [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid department ID.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'required_fields' => $this->getEmployeesFields()
            ], 422, [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ]);

        } catch (\Exception $e) {

            Log::error('OnBoardingControllerApi::getEmployeesByDepartment Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch employees.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getEmployeesFields()
            ], 500, [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Update Address (With Hints)
    // ─────────────────────────────────────────
    private function getUpdateAddressFields(): array
    {
        return [
            'body' => [
                // 🔹 Identifier (Required)
                'phone' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Mobile number to identify employee',
                    'example' => '9876543210',
                    'format' => '10 digits numeric',
                    'hint' => 'Employee must be registered first with this phone'
                ],
                
                // 🔹 Current Address (Required)
                'current_address' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Current address line',
                    'example' => 'House No. 123, MG Road, Sector 5',
                    'hint' => 'Full address with street/locality'
                ],
                'current_city' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Current city',
                    'example' => 'Indore'
                ],
                'current_state' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Current state',
                    'example' => 'Madhya Pradesh'
                ],
                'current_zip' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Postal/ZIP code',
                    'example' => '452001',
                    'format' => '6 digits numeric'
                ],
                'current_country' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Current country',
                    'example' => 'India',
                    'default' => 'India'
                ],
                
                // 🔹 Permanent Address (Optional - or use same_as_current)
                'same_as_current' => [
                    'type' => 'boolean',
                    'required' => false,
                    'description' => 'Check if permanent address is same as current',
                    'example' => true,
                    'hint' => 'If true, permanent address fields will be auto-filled from current address'
                ],
                'permanent_address' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Permanent address line',
                    'example' => 'Village XYZ, Tehsil ABC',
                    'hint' => 'Required only if same_as_current is false'
                ],
                'permanent_city' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Permanent city',
                    'example' => 'Bhopal'
                ],
                'permanent_state' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Permanent state',
                    'example' => 'Madhya Pradesh'
                ],
                'permanent_zip' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Permanent postal code',
                    'example' => '462001'
                ],
                'permanent_country' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Permanent country',
                    'example' => 'India',
                    'default' => 'India'
                ],
            ],
            'content_type' => 'application/json',
            'note' => 'Employee must be registered first (via POST /register). Phone is used to identify the employee.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Step 2: Update Address by Phone (POST)
    // ─────────────────────────────────────────
    public function updateAddress(Request $request)
    {  
        $tenantId = getTenantIdApi(); 
        try {
            // 🔹 Validation
            $validated = $request->validate([
                // Identifier
                'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
                
                // Current Address (Required)
                'current_address' => ['required', 'string', 'max:500'],
                'current_city'    => ['required', 'string', 'max:100'],
                'current_state'   => ['nullable', 'string', 'max:100'],
                'current_zip'     => ['nullable', 'string', 'regex:/^[0-9]{6}$/'],
                'current_country' => ['nullable', 'string', 'max:100'],
                
                // Permanent Address (Optional)
                'same_as_current'     => ['nullable', 'boolean'],
                'permanent_address'   => ['nullable', 'string', 'max:500'],
                'permanent_city'      => ['nullable', 'string', 'max:100'],
                'permanent_state'     => ['nullable', 'string', 'max:100'],
                'permanent_zip'       => ['nullable', 'string', 'regex:/^[0-9]{6}$/'],
                'permanent_country'   => ['nullable', 'string', 'max:100'],
            ], [
                'phone.regex' => 'Phone must be 10 digits numeric (e.g., 9876543210)',
                'current_zip.regex' => 'ZIP code must be 6 digits numeric',
                'permanent_zip.regex' => 'ZIP code must be 6 digits numeric',
            ]);

            // 🔹 Prepare Data for Repository
            $addressData = [
                'current_address'     => $validated['current_address'],
                'current_city'        => $validated['current_city'],
                'current_state'       => $validated['current_state'] ?? null,
                'current_zip'         => $validated['current_zip'] ?? null,
                'current_country'     => $validated['current_country'] ?? 'India',
                
                'same_as_current'     => $request->input('same_as_current', false),
                'permanent_address'   => $validated['permanent_address'] ?? null,
                'permanent_city'      => $validated['permanent_city'] ?? null,
                'permanent_state'     => $validated['permanent_state'] ?? null,
                'permanent_zip'       => $validated['permanent_zip'] ?? null,
                'permanent_country'   => $validated['permanent_country'] ?? 'India',
            ];

            // 🔹 Call Repository
            $result = $this->onboardingRepo->updateAddressByPhone($validated['phone'], $addressData);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, 'EMPLOYEE_NOT_FOUND'],
                    'DB_ERROR'           => [500, self::ERR['SERVER_ERROR']],
                    'SERVER_ERROR'       => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getUpdateAddressFields()]);
            }

            Log::info('Address Updated', [
                'phone' => $validated['phone'],
                'employee_id' => $result['employee']['id']
            ]);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['employee']
            ], 200, ['Content-Type' => 'application/json']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please check input fields.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'required_fields' => $this->getUpdateAddressFields()
            ], 422, ['Content-Type' => 'application/json']);
        } catch (\Exception $e) {
            Log::error('OnboardingController::updateAddress Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update address.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getUpdateAddressFields()
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Update Education (With Hints)
    // ─────────────────────────────────────────
    private function getUpdateEducationFields(): array
    {
        return [
            'body' => [
                // 🔹 Identifier (Required)
                'phone' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Mobile number to identify employee',
                    'example' => '9876543210',
                    'format' => '10 digits numeric',
                    'hint' => 'Employee must be registered first with this phone'
                ],
                
                // 🔹 Education Entries Array (At least 1 with degree required)
                'entries' => [
                    'type' => 'array',
                    'required' => true,
                    'description' => 'Array of education entries',
                    'hint' => 'At least one entry must have "degree" field filled',
                    'item_structure' => [
                        'degree' => [
                            'type' => 'string',
                            'required' => true,
                            'description' => 'Degree / Course name',
                            'example' => 'B.Tech in Computer Science',
                            'hint' => 'Required for each entry you want to save'
                        ],
                        'institute' => [
                            'type' => 'string',
                            'required' => false,
                            'description' => 'University / Institute name',
                            'example' => 'RGPV Bhopal'
                        ],
                        'year' => [
                            'type' => 'string',
                            'required' => false,
                            'description' => 'Year of completion',
                            'example' => '2022',
                            'format' => 'YYYY'
                        ],
                        'grade' => [
                            'type' => 'string',
                            'required' => false,
                            'description' => 'Grade / Percentage / CGPA',
                            'example' => '8.55 CGPA or 85%'
                        ],
                        'city' => [
                            'type' => 'string',
                            'required' => false,
                            'description' => 'City of institute',
                            'example' => 'Indore'
                        ],
                    ]
                ],
            ],
            'content_type' => 'application/json',
            'note' => 'Send education entries as array. Entries without "degree" will be ignored. Empty strings are allowed for optional fields.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Step 3: Update Education Details by Phone (POST)
    // ─────────────────────────────────────────
    public function updateEducation(Request $request)
    {
        try {
            // 🔹 Validation
            $validated = $request->validate([
                'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
                'entries' => ['required', 'array', 'min:1'],
                'entries.*.degree' => ['nullable', 'string', 'max:255'], // At least one must be present (checked in repo)
                'entries.*.institute' => ['nullable', 'string', 'max:255'],
                'entries.*.year' => ['nullable', 'string', 'max:10'],
                'entries.*.grade' => ['nullable', 'string', 'max:50'],
                'entries.*.city' => ['nullable', 'string', 'max:100'],
            ], [
                'phone.regex' => 'Phone must be 10 digits numeric (e.g., 9876543210)',
                'entries.min' => 'At least one education entry is required',
                'entries.array' => 'Entries must be an array of education objects',
            ]);

            // 🔹 Check: At least one entry must have degree filled
            $hasValidEntry = false;
            if (!empty($validated['entries'])) {
                foreach ($validated['entries'] as $entry) {
                    if (!empty($entry['degree'])) {
                        $hasValidEntry = true;
                        break;
                    }
                }
            }
            if (!$hasValidEntry) {
                return response()->json([
                    'success' => false,
                    'message' => 'At least one education entry must have "degree" field filled.',
                    'error_code' => 'VALIDATION_ERROR',
                    'errors' => ['entries' => ['At least one entry must have "degree" field filled.']],
                    'required_fields' => $this->getUpdateEducationFields()
                ], 422, ['Content-Type' => 'application/json']);
            }

            // 🔹 Prepare Data for Repository
            $educationData = [
                'entries' => $validated['entries'],
            ];

            // 🔹 Call Repository
            $result = $this->onboardingRepo->updateEducationByPhone($validated['phone'], $educationData);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, 'EMPLOYEE_NOT_FOUND'],
                    'DB_ERROR'           => [500, self::ERR['SERVER_ERROR']],
                    'SERVER_ERROR'       => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getUpdateEducationFields()]);
            }

            Log::info('Education Updated', [
                'phone' => $validated['phone'],
                'employee_id' => $result['employee']['id'],
                'entries_count' => $result['entries_count']
            ]);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['employee']
            ], 200, ['Content-Type' => 'application/json']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please check input fields.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'required_fields' => $this->getUpdateEducationFields()
            ], 422, ['Content-Type' => 'application/json']);
        } catch (\Exception $e) {
            Log::error('OnboardingController::updateEducation Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update education details.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getUpdateEducationFields()
            ], 500, ['Content-Type' => 'application/json']);
        }
    }


    // ─────────────────────────────────────────
    // 🔹 Required Fields: Update Bank Details (All Required, No Format Validation)
    // ─────────────────────────────────────────
    private function getUpdateBankFields(): array
    {
        return [
            'body' => [
                // 🔹 Identifier (Required)
                'phone' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Mobile number to identify employee',
                    'example' => '9876543210',
                    'hint' => 'Employee must be registered first with this phone'
                ],
                
                // 🔹 ID Documents (Required - Any String Accepted)
                'aadhar_number' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Aadhar card number',
                    'example' => '123456789012 or any format',
                    'hint' => 'Any string accepted - no format validation'
                ],
                'pan_number' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'PAN card number',
                    'example' => 'ABCDE1234F or any format',
                    'hint' => 'Any string accepted - no format validation'
                ],
                
                // 🔹 Bank Details (All Required - Simple String)
                'account_holder' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Bank account holder name',
                    'example' => 'Rahul Kumar Sharma'
                ],
                'bank_name' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Bank name',
                    'example' => 'State Bank of India'
                ],
                'account_number' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Bank account number',
                    'example' => '123456789012'
                ],
                'ifsc_code' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Bank IFSC code',
                    'example' => 'SBIN0001234'
                ],
            ],
            'content_type' => 'application/json',
            'note' => 'All fields are required. No format validation - any string value will be accepted and stored as-is.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Step 4: Update Bank Details & ID Documents by Phone (POST)
    // ─────────────────────────────────────────
    public function updateBankDetails(Request $request)
    {
        try {
            // 🔹 Validation - ALL Required, No Format Checks
            $validated = $request->validate([
                'phone' => ['required', 'string'],
                
                // ID Documents - Required, No Format Validation
                'aadhaar_number' => ['required', 'string', 'max:100'],
                'pan_number'    => ['required', 'string', 'max:50'],
                
                // Bank Details - All Required, Simple String Validation
                'account_holder' => ['required', 'string', 'max:255'],
                'bank_name'      => ['required', 'string', 'max:255'],
                'account_number' => ['required', 'string', 'max:100'],
                'ifsc_code'      => ['required', 'string', 'max:50'],
            ], [
                'phone.required' => 'Phone number is required',
                'aadhaar_number.required' => 'Aadhaar number is required',
                'pan_number.required' => 'PAN number is required',
                'account_holder.required' => 'Account holder name is required',
                'bank_name.required' => 'Bank name is required',
                'account_number.required' => 'Account number is required',
                'ifsc_code.required' => 'IFSC code is required',
            ]);

            // 🔹 Prepare Data for Repository
            $bankData = [
                'aadhaar_number'   => $validated['aadhaar_number'],
                'pan_number'      => $validated['pan_number'],
                'account_holder'  => $validated['account_holder'],
                'bank_name'       => $validated['bank_name'],
                'account_number'  => $validated['account_number'],
                'ifsc_code'       => $validated['ifsc_code'],
            ];

            // 🔹 Call Repository
            $result = $this->onboardingRepo->updateBankDetailsByPhone($validated['phone'], $bankData);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, 'EMPLOYEE_NOT_FOUND'],
                    'DB_ERROR'           => [500, self::ERR['SERVER_ERROR']],
                    'SERVER_ERROR'       => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getUpdateBankFields()]);
            }

            Log::info('Bank Details Updated', [
                'phone' => $validated['phone'],
                'employee_id' => $result['employee']['id']
            ]);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['employee']
            ], 200, ['Content-Type' => 'application/json']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please check input fields.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'required_fields' => $this->getUpdateBankFields()
            ], 422, ['Content-Type' => 'application/json']);
        } catch (\Exception $e) {
            Log::error('OnboardingController::updateBankDetails Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update bank details.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getUpdateBankFields()
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Update Employment History (With Hints)
    // ─────────────────────────────────────────
    private function getUpdateEmploymentFields(): array
    {
        return [
            'body' => [
                // 🔹 Identifier (Required)
                'phone' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Mobile number to identify employee',
                    'example' => '9876543210',
                    'hint' => 'Employee must be registered first with this phone'
                ],
                
                // 🔹 Fresher Flag (Required)
                'is_fresher' => [
                    'type' => 'boolean',
                    'required' => true,
                    'description' => 'Whether employee is a fresher (no prior experience)',
                    'example' => false,
                    'allowed_values' => [0, 1, true, false],
                    'alternative_key' => 'is-fresher',
                    'hint' => '1 or true = Fresher (other fields optional). 0 or false = Has experience'
                ],
                
                // 🔹 Employment History Fields (All Optional)
                'last_employer' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Last employer company name',
                    'example' => 'TCS, Infosys, Wipro',
                    'alternative_key' => 'lastemployer',
                    'hint' => 'Required only if is_fresher = 0 (but still optional as per your requirement)'
                ],
                'last_job_title' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Job title / designation',
                    'example' => 'Software Engineer, Senior Developer',
                    'alternative_key' => 'jobtitle',
                    'hint' => 'Required only if is_fresher = 0 (but still optional)'
                ],
                'previous_employer_address' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Employer office address',
                    'example' => 'MG Road, Bangalore, Karnataka',
                    'alternative_key' => 'empaddr',
                    'hint' => 'Full address of previous employer'
                ],
                'emp_start_date' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Employment start date',
                    'example' => '2020-01-15',
                    'alternative_key' => 'empstart',
                    'format' => 'YYYY-MM-DD'
                ],
                'emp_end_date' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Employment end date',
                    'example' => '2024-05-10',
                    'alternative_key' => 'empend',
                    'format' => 'YYYY-MM-DD'
                ],
                'responsibilities' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Key responsibilities in last role',
                    'example' => 'Developed web applications using Laravel and Vue.js',
                    'alternative_key' => 'responsibilities',
                    'hint' => 'Brief description of your role'
                ],
                'reason_for_leaving' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Reason for leaving last job',
                    'example' => 'Better career opportunities, Personal reasons',
                    'alternative_key' => 'reasonleaving',
                    'hint' => 'Why did you leave your last job?'
                ],
            ],
            'content_type' => 'application/json',
            'note' => 'is_fresher is required. If is_fresher=1, other fields are ignored. If is_fresher=0, other fields are optional (not required).'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Step 5: Update Employment History by Phone (POST)
    // ─────────────────────────────────────────
    public function updateEmploymentHistory(Request $request)
    {
        try {
            // 🔹 Validation
            $validated = $request->validate([
                'phone' => ['required', 'string'],
                
                // Fresher Flag (Required)
                'is_fresher' => ['required', 'boolean'],
                'is-fresher' => ['nullable', 'boolean'], // Alternative key
                
                // Employment History Fields (All Optional)
                'last_employer' => ['nullable', 'string', 'max:255'],
                'lastemployer' => ['nullable', 'string', 'max:255'],
                'last_job_title' => ['nullable', 'string', 'max:255'],
                'jobtitle' => ['nullable', 'string', 'max:255'],
                'previous_employer_address' => ['nullable', 'string'],
                'empaddr' => ['nullable', 'string'],
                'emp_start_date' => ['nullable', 'date'],
                'empstart' => ['nullable', 'date'],
                'emp_end_date' => ['nullable', 'date', 'after_or_equal:emp_start_date'],
                'empend' => ['nullable', 'date'],
                'responsibilities' => ['nullable', 'string'],
                'reason_for_leaving' => ['nullable', 'string'],
                'reasonleaving' => ['nullable', 'string'],
            ], [
                'phone.required' => 'Phone number is required',
                'is_fresher.required' => 'Fresher status is required (1 = Yes, 0 = No)',
                'is_fresher.boolean' => 'Fresher status must be true/false or 1/0',
                'emp_end_date.after_or_equal' => 'End date must be equal to or after start date',
            ]);

            // 🔹 Handle Input Variations (is_fresher / is-fresher)
            $isFresher = $validated['is_fresher'] ?? $validated['is-fresher'] ?? false;

            // 🔹 Prepare Data for Repository
            $employmentData = [
                'is_fresher' => $isFresher,
            ];

            // 🔹 If NOT fresher, include employment fields (but still optional)
            if (!$isFresher) {
                $employmentData = array_merge($employmentData, [
                    'last_employer' => $validated['last_employer'] ?? $validated['lastemployer'] ?? null,
                    'last_job_title' => $validated['last_job_title'] ?? $validated['jobtitle'] ?? null,
                    'previous_employer_address' => $validated['previous_employer_address'] ?? $validated['empaddr'] ?? null,
                    'emp_start_date' => $validated['emp_start_date'] ?? $validated['empstart'] ?? null,
                    'emp_end_date' => $validated['emp_end_date'] ?? $validated['empend'] ?? null,
                    'responsibilities' => $validated['responsibilities'] ?? null,
                    'reason_for_leaving' => $validated['reason_for_leaving'] ?? $validated['reasonleaving'] ?? null,
                ]);
            }

            // 🔹 Call Repository
            $result = $this->onboardingRepo->updateEmploymentHistoryByPhone($validated['phone'], $employmentData);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, 'EMPLOYEE_NOT_FOUND'],
                    'DB_ERROR'           => [500, self::ERR['SERVER_ERROR']],
                    'SERVER_ERROR'       => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getUpdateEmploymentFields()]);
            }

            Log::info('Employment History Updated', [
                'phone' => $validated['phone'],
                'employee_id' => $result['employee']['id'],
                'is_fresher' => $isFresher
            ]);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['employee']
            ], 200, ['Content-Type' => 'application/json']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please check input fields.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'required_fields' => $this->getUpdateEmploymentFields()
            ], 422, ['Content-Type' => 'application/json']);
        } catch (\Exception $e) {
            Log::error('OnboardingController::updateEmploymentHistory Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update employment history.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getUpdateEmploymentFields()
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Update Nominee & Emergency Contact (With Hints)
    // ─────────────────────────────────────────
    private function getUpdateNomineeEmergencyFields(): array
    {
        return [
            'body' => [
                // 🔹 Identifier (Required)
                'phone' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Mobile number to identify employee',
                    'example' => '9876543210',
                    'hint' => 'Employee must be registered first with this phone'
                ],
                
                // 🔹 Nominee Details (All Optional)
                'nominee_name' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Nominee full name',
                    'example' => 'Sunita Sharma',
                    'alternative_key' => 'nomname',
                    'hint' => 'Full name of nominee'
                ],
                'nominee_relationship' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Relationship with nominee',
                    'example' => 'Spouse, Father, Mother, Sibling',
                    'alternative_key' => 'nomrelation',
                    'hint' => 'e.g., Father, Spouse, Sibling'
                ],
                
                // 🔹 Emergency Contact (Phone Required, Others Optional)
                'emergency_contact_name' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Emergency contact person name',
                    'example' => 'Rajesh Kumar',
                    'alternative_key' => 'emername',
                    'hint' => 'Full name of emergency contact'
                ],
                'emergency_contact_phone' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Emergency contact phone number',
                    'example' => '+91 9876543210 or 9876543210',
                    'alternative_key' => 'emerphone',
                    'hint' => 'REQUIRED - 10 digit mobile number'
                ],
                'emergency_contact_relationship' => [
                    'type' => 'string',
                    'required' => false,
                    'description' => 'Relationship with emergency contact',
                    'example' => 'Father, Mother, Spouse, Friend',
                    'alternative_key' => 'emerrelation',
                    'hint' => 'e.g., Mother, Father, Friend'
                ],
            ],
            'content_type' => 'application/json',
            'note' => 'Only emergency_contact_phone is required. All other fields are optional.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 API 8: Update Nominee & Emergency Contact by Phone (POST)
    // ─────────────────────────────────────────
    public function updateNomineeEmergency(Request $request)
    {
        try {
            // 🔹 Validation
            $validated = $request->validate([
                'phone' => ['required', 'string'],
                
                // Nominee Details (All Optional)
                'nominee_name' => ['nullable', 'string', 'max:255'],
                'nomname' => ['nullable', 'string', 'max:255'],
                'nominee_relation' => ['nullable', 'string', 'max:100'],
                'nomrelation' => ['nullable', 'string', 'max:100'],
                
                // Emergency Contact (Phone Required, Others Optional)
                'emergency_name' => ['nullable', 'string', 'max:255'],
                'emername' => ['nullable', 'string', 'max:255'],
                'emergency_phone' => ['required', 'string', 'max:20'],
                'emerphone' => ['nullable', 'string', 'max:20'],
                'emergency_relation' => ['nullable', 'string', 'max:100'],
                'emerrelation' => ['nullable', 'string', 'max:100'],
            ], [
                'phone.required' => 'Phone number is required',
                'emergency_phone.required' => 'Emergency contact phone number is required',
            ]);

            // 🔹 Prepare Data for Repository (Handle Input Variations)
            $nomineeData = [
                'nominee_name' => $validated['nominee_name'] ?? $validated['nomname'] ?? null,
                'nominee_relation' => $validated['nominee_relation'] ?? $validated['nomrelation'] ?? null,
                'emergency_name' => $validated['emergency_name'] ?? $validated['emername'] ?? null,
                'emergency_phone' => $validated['emergency_phone'] ?? $validated['emerphone'] ?? null,
                'emergency_relation' => $validated['emergency_relation'] ?? $validated['emerrelation'] ?? null,
            ];

            // 🔹 Call Repository
            $result = $this->onboardingRepo->updateNomineeEmergencyByPhone($validated['phone'], $nomineeData);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, 'EMPLOYEE_NOT_FOUND'],
                    'DB_ERROR'           => [500, self::ERR['SERVER_ERROR']],
                    'SERVER_ERROR'       => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getUpdateNomineeEmergencyFields()]);
            }

            Log::info('Nominee & Emergency Contact Updated', [
                'phone' => $validated['phone'],
                'employee_id' => $result['employee']['id']
            ]);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['employee']
            ], 200, ['Content-Type' => 'application/json']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please check input fields.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'required_fields' => $this->getUpdateNomineeEmergencyFields()
            ], 422, ['Content-Type' => 'application/json']);
        } catch (\Exception $e) {
            Log::error('OnboardingController::updateNomineeEmergency Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update nominee and emergency contact.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getUpdateNomineeEmergencyFields()
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Update Compliance (With Hints)
    // ─────────────────────────────────────────
    private function getUpdateComplianceFields(): array
    {
        return [
            'body' => [
                // 🔹 Identifier (Required)
                'phone' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Mobile number to identify employee',
                    'example' => '9876543210',
                    'hint' => 'Employee must be registered first with this phone'
                ],
                
                // 🔹 Compliance Fields (All Optional - Boolean)
                'tnc_signed' => [
                    'type' => 'boolean',
                    'required' => false,
                    'description' => 'Terms & Conditions accepted',
                    'example' => true,
                    'allowed_values' => [0, 1, true, false],
                    'hint' => 'Send 1/true to mark as accepted. Timestamp auto-saved.'
                ],
                'nda_signed' => [
                    'type' => 'boolean',
                    'required' => false,
                    'description' => 'NDA (Non-Disclosure Agreement) accepted',
                    'example' => true,
                    'allowed_values' => [0, 1, true, false],
                    'hint' => 'Send 1/true to mark as accepted. Timestamp auto-saved.'
                ],
                'rule_book_signed' => [
                    'type' => 'boolean',
                    'required' => false,
                    'description' => 'Company Rule Book accepted',
                    'example' => true,
                    'allowed_values' => [0, 1, true, false],
                    'hint' => 'Send 1/true to mark as accepted. Timestamp auto-saved.'
                ],
                'travel_policy_signed' => [
                    'type' => 'boolean',
                    'required' => false,
                    'description' => 'Travel Policy accepted',
                    'example' => true,
                    'allowed_values' => [0, 1, true, false],
                    'hint' => 'Send 1/true to mark as accepted. Timestamp auto-saved.'
                ],
            ],
            'content_type' => 'application/json',
            'note' => 'All compliance fields are optional. Send 1/true to accept a document. Timestamp is auto-saved on acceptance.'
        ];
    }


    // ─────────────────────────────────────────
    // 🔹 API 9: Update Compliance Acceptance by Phone (FIXED - Only Update Sent Fields)
    // ─────────────────────────────────────────
    public function updateCompliance(Request $request)
    {
        try {
            // 🔹 Validation
            $validated = $request->validate([
                'phone' => ['required', 'string'],
                
                // Compliance Fields (All Optional - Boolean)
                'tnc_signed' => ['nullable', 'boolean'],
                'nda_signed' => ['nullable', 'boolean'],
                'rule_book_signed' => ['nullable', 'boolean'],
                'travel_policy_signed' => ['nullable', 'boolean'],
            ], [
                'phone.required' => 'Phone number is required',
            ]);

            // 🔹 Prepare Data for Repository (ONLY include fields that were sent)
            $complianceData = [];
            
            // Only add to array if the key exists in the request
            if ($request->has('tnc_signed')) {
                $complianceData['tnc_signed'] = $validated['tnc_signed'];
            }
            if ($request->has('nda_signed')) {
                $complianceData['nda_signed'] = $validated['nda_signed'];
            }
            if ($request->has('rule_book_signed')) {
                $complianceData['rule_book_signed'] = $validated['rule_book_signed'];
            }
            if ($request->has('travel_policy_signed')) {
                $complianceData['travel_policy_signed'] = $validated['travel_policy_signed'];
            }

            // 🔹 Call Repository
            $result = $this->onboardingRepo->updateComplianceByPhone($validated['phone'], $complianceData);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, 'EMPLOYEE_NOT_FOUND'],
                    'DB_ERROR'           => [500, self::ERR['SERVER_ERROR']],
                    'SERVER_ERROR'       => [500, self::ERR['SERVER_ERROR']],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, self::ERR['VALIDATION_ERROR']];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getUpdateComplianceFields()]);
            }

            Log::info('Compliance Updated', [
                'phone' => $validated['phone'],
                'employee_id' => $result['compliance']['employee_id'],
                'updated_fields' => array_keys($complianceData)
            ]);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['compliance']
            ], 200, ['Content-Type' => 'application/json']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please check input fields.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'required_fields' => $this->getUpdateComplianceFields()
            ], 422, ['Content-Type' => 'application/json']);
        } catch (\Exception $e) {
            Log::error('OnboardingController::updateCompliance Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to update compliance documents.',
                'error_code' => 'SERVER_ERROR',
                'required_fields' => $this->getUpdateComplianceFields()
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    // **********update documents*************
    // ─────────────────────────────────────────
    // 🔹 Required Fields: Upload Required Documents (UPDATED)
    // ─────────────────────────────────────────
    private function getUploadRequiredDocsFields(): array
    {
        return [
            'body' => [
                'phone' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Employee mobile number',
                    'example' => '9876543210',
                    'hint' => '10 digits numeric'
                ],
                // All files are OPTIONAL
                'aadhaar_document' => [
                    'type' => 'file/files',
                    'required' => false,
                    'multiple' => true,
                    'hint' => 'Aadhaar Card - Multiple files allowed (PDF/JPG/PNG, max 5MB each)'
                ],
                'pan_document' => [
                    'type' => 'file',
                    'required' => false,
                    'multiple' => false,
                    'hint' => 'PAN Card - Single file only (PDF/JPG/PNG, max 5MB)'
                ],
                'passport_photo' => [
                    'type' => 'file',
                    'required' => false,
                    'multiple' => false,
                    'hint' => 'Passport Photo - Single file only (JPG/PNG, max 5MB)'
                ],
                'bank_passbook_document' => [
                    'type' => 'file',
                    'required' => false,
                    'multiple' => false,
                    'hint' => 'Bank Passbook/Cancelled Cheque - Single file (PDF/JPG/PNG, max 5MB)'
                ],
                'address_proof_document' => [
                    'type' => 'file',
                    'required' => false,
                    'multiple' => false,
                    'hint' => 'Address Proof - Single file (PDF/JPG/PNG, max 5MB)'
                ],
                'academic_certificates' => [
                    'type' => 'file/files',
                    'required' => false,
                    'multiple' => true,
                    'hint' => 'Academic Certificates - Multiple files allowed (PDF/JPG/PNG/DOC, max 5MB each)'
                ],
            ],
            'content_type' => 'multipart/form-data',
            'note' => 'All files are OPTIONAL. Send direct field names (e.g., pan_card=file). For multiple files, send same field multiple times.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Required Fields: Upload Additional Documents (UPDATED)
    // ─────────────────────────────────────────
    private function getUploadAdditionalDocsFields(): array
    {
        return [
            'body' => [
                'phone' => [
                    'type' => 'string',
                    'required' => true,
                    'description' => 'Employee mobile number',
                    'example' => '9876543210',
                    'hint' => '10 digits numeric'
                ],
                // All files are OPTIONAL
                'offer_letter' => [
                    'type' => 'file/files',
                    'required' => false,
                    'multiple' => true,
                    'hint' => 'Offer Letter - Multiple files allowed (PDF, max 5MB each)'
                ],
                'last_company_proof' => [
                    'type' => 'file/files',
                    'required' => false,
                    'multiple' => true,
                    'hint' => 'Experience/Relieving Letters - Multiple files (PDF/JPG/PNG, max 5MB each)'
                ],
                'police_verification' => [
                    'type' => 'file',
                    'required' => false,
                    'multiple' => false,
                    'hint' => 'Police Verification - Single file only (PDF/JPG/PNG, max 5MB)'
                ],
            ],
            'content_type' => 'multipart/form-data',
            'note' => 'All files are OPTIONAL. Send direct field names (e.g., offer_letter=file). For multiple files, send same field multiple times.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 API 10: Upload Required Documents (UPDATED - Direct Field Names)
    // ─────────────────────────────────────────
    public function uploadRequiredDocuments(Request $request)
    {
        try {
            $validated = $request->validate([
                'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
                // All files optional
                'aadhaar_document' => ['nullable'],
                'pan_document' => ['nullable'],
                'passport_document' => ['nullable'],
                'bank_passbook_document' => ['nullable'],
                'address_proof_document' => ['nullable'],
                'academic_certificates' => ['nullable'],
            ], [
                'phone.regex' => 'Phone must be 10 digits numeric',
            ]);

            // 🔹 Collect all document files (direct field names)
            $docFiles = [
                'aadhaar_document' => $request->file('aadhaar_document'),
                'pan_document' => $request->file('pan_document'),
                'passport_document' => $request->file('passport_document'),
                'bank_passbook_document' => $request->file('bank_passbook_document'),
                'address_proof_document' => $request->file('address_proof_document'),
                'academic_certificates' => $request->file('academic_certificates'),
            ];

            // Convert to array format (handle both single and multiple)
            foreach ($docFiles as $key => $file) {
                if ($file === null) {
                    $docFiles[$key] = [];
                } elseif (is_array($file)) {
                    // Already array (multiple files)
                    $docFiles[$key] = $file;
                } else {
                    // Single file
                    $docFiles[$key] = [$file];
                }
            }

            // 🔹 Validate files
            $allowedTypes = ['aadhaar_document', 'pan_document', 'passport_document', 'bank_passbook_document', 'address_proof_document', 'academic_certificates'];
            $allowedExt = ['jpg','jpeg','png','gif','bmp','webp','pdf','doc','docx'];
            
            foreach ($docFiles as $docType => $files) {
                if (empty($files)) continue; // Skip if no file
                
                if (!in_array($docType, $allowedTypes)) {
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid document type: {$docType}",
                        'error_code' => 'INVALID_DOCUMENT_TYPE',
                        'allowed_types' => $allowedTypes,
                    ], 422);
                }
                
                foreach ($files as $index => $file) {
                    if (!$file instanceof \Illuminate\Http\UploadedFile) {
                        continue;
                    }
                    
                    $ext = strtolower($file->getClientOriginalExtension());
                    if (!in_array($ext, $allowedExt)) {
                        return response()->json([
                            'success' => false,
                            'message' => "Invalid file extension for {$docType}: {$ext}",
                            'error_code' => 'INVALID_FILE_EXTENSION',
                            'allowed_extensions' => $allowedExt,
                        ], 422);
                    }
                    
                    if ($file->getSize() > 5 * 1024 * 1024) {
                        return response()->json([
                            'success' => false,
                            'message' => "File size exceeds 5MB limit for {$docType}",
                            'error_code' => 'FILE_TOO_LARGE',
                        ], 422);
                    }
                }
            }

            $result = $this->onboardingRepo->uploadRequiredDocuments($validated['phone'], $docFiles);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, 'EMPLOYEE_NOT_FOUND'],
                    'SERVER_ERROR' => [500, 'SERVER_ERROR'],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, 'UPLOAD_ERROR'];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getUploadRequiredDocsFields()]);
            }

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => [
                    'uploaded' => $result['uploaded'],
                    'errors' => $result['errors'],
                    'employee_id' => $result['employee_id']
                ]
            ], 200, ['Content-Type' => 'application/json']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, 'VALIDATION_ERROR', 'Please check input fields.', [
                'errors' => $e->errors(),
                'fields' => $this->getUploadRequiredDocsFields()
            ]);
        } catch (\Exception $e) {
            Log::error('OnboardingController::uploadRequiredDocuments Error', ['error' => $e->getMessage()]);
            return $this->err(500, 'SERVER_ERROR', 'Failed to upload documents.', [
                'fields' => $this->getUploadRequiredDocsFields()
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 11: Upload Additional Documents (UPDATED - Direct Field Names)
    // ─────────────────────────────────────────
    public function uploadAdditionalDocuments(Request $request)
    {  
        try {
            $validated = $request->validate([
                'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
                // All files optional
                'offer_letter' => ['nullable'],
                'last_company_proof' => ['nullable'],
                'police_verification' => ['nullable'],
            ], [
                'phone.regex' => 'Phone must be 10 digits numeric',
            ]);

            // 🔹 Collect all document files (direct field names)
            $docFiles = [
                'offer_letter' => $request->file('offer_letter'),
                'last_company_proof' => $request->file('last_company_proof'),
                'police_verification' => $request->file('police_verification'),
            ];

            // Convert to array format
            foreach ($docFiles as $key => $file) {
                if ($file === null) {
                    $docFiles[$key] = [];
                } elseif (is_array($file)) {
                    $docFiles[$key] = $file;
                } else {
                    $docFiles[$key] = [$file];
                }
            }

            // 🔹 Validate
            $allowedTypes = ['offer_letter', 'last_company_proof', 'police_verification'];
            $allowedExt = ['jpg','jpeg','png','gif','bmp','webp','pdf','doc','docx'];
            
            foreach ($docFiles as $docType => $files) {
                if (empty($files)) continue;
                
                if (!in_array($docType, $allowedTypes)) {
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid document type: {$docType}",
                        'error_code' => 'INVALID_DOCUMENT_TYPE',
                        'allowed_types' => $allowedTypes,
                    ], 422);
                }
                
                foreach ($files as $file) {
                    if (!$file instanceof \Illuminate\Http\UploadedFile) continue;
                    
                    $ext = strtolower($file->getClientOriginalExtension());
                    if (!in_array($ext, $allowedExt)) {
                        return response()->json([
                            'success' => false,
                            'message' => "Invalid file extension for {$docType}: {$ext}",
                            'error_code' => 'INVALID_FILE_EXTENSION',
                        ], 422);
                    }
                    
                    if ($file->getSize() > 5 * 1024 * 1024) {
                        return response()->json([
                            'success' => false,
                            'message' => "File size exceeds 5MB for {$docType}",
                            'error_code' => 'FILE_TOO_LARGE',
                        ], 422);
                    }
                }
            }

            $result = $this->onboardingRepo->uploadAdditionalDocuments($validated['phone'], $docFiles);

            if (!$result['success']) {
                $errorMap = [
                    'EMPLOYEE_NOT_FOUND' => [404, 'EMPLOYEE_NOT_FOUND'],
                    'SERVER_ERROR' => [500, 'SERVER_ERROR'],
                ];
                [$status, $code] = $errorMap[$result['code']] ?? [400, 'UPLOAD_ERROR'];
                return $this->err($status, $code, $result['error'], ['fields' => $this->getUploadAdditionalDocsFields()]);
            }

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => [
                    'uploaded' => $result['uploaded'],
                    'errors' => $result['errors'],
                    'employee_id' => $result['employee_id']
                ]
            ], 200, ['Content-Type' => 'application/json']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, 'VALIDATION_ERROR', 'Please check input fields.', [
                'errors' => $e->errors(),
                'fields' => $this->getUploadAdditionalDocsFields()
            ]);
        } catch (\Exception $e) {
            Log::error('OnboardingController::uploadAdditionalDocuments Error', ['error' => $e->getMessage()]);
            return $this->err(500, 'SERVER_ERROR', 'Failed to upload documents.', [
                'fields' => $this->getUploadAdditionalDocsFields()
            ]);
        }
    }

    // **********************git update profile status********************
        // ─────────────────────────────────────────
    // 🔹 Required Fields: Profile Status Check
    // ─────────────────────────────────────────
    private function getProfileStatusFields(): array
    {
        return [
            'path' => [
                'mobile' => ['type' => 'string', 'required' => true, 'description' => 'Employee mobile number', 'example' => '9876543210']
            ],
            'response' => [
                'success' => 'boolean',
                'message' => 'string',
                'data' => [
                    'mobile' => 'string',
                    'employee_name' => 'string',
                    'overall_progress' => 'integer (0-100)',
                    'completed_sections' => 'array of section keys',
                    'pending_sections' => 'array of section keys with missing fields',
                    'next_action' => 'string - suggested next step'
                ]
            ]
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 API: Get Profile Status by Mobile (Simple & Clean)
    // ─────────────────────────────────────────
    public function getProfileStatusByMobile(string $mobile)
    {
        $tenantId = getTenantIdApi();
        try {
            // ✅ Clean & validate mobile
            $mobile = preg_replace('/[^0-9]/', '', $mobile);
            
            if (!preg_match('/^[0-9]{10}$/', $mobile)) {
                return $this->err(400, 'INVALID_MOBILE', 'Please provide a valid 10-digit mobile number.', [
                    'fields' => $this->getProfileStatusFields()
                ]);
            }

            // ✅ Find employee by phone
            $employee = \App\Models\Employee::where('tenant_id', $tenantId)->where('phone', $mobile)->first();
            
            if (!$employee) {
                return $this->err(404, 'EMPLOYEE_NOT_FOUND', 'No employee found with this mobile number.', [
                    'fields' => $this->getProfileStatusFields()
                ]);
            }

            // ✅ Check each section status (Simple Logic)
            $sections = $this->checkSectionStatus($employee);

            // ✅ Calculate progress
            $total = count($sections);
            $completed = collect($sections)->filter(fn($s) => $s['is_complete'])->count();
            $progress = $total > 0 ? round(($completed / $total) * 100) : 0;

            // ✅ Prepare simple response
            $completedList = collect($sections)->filter(fn($s) => $s['is_complete'])->keys()->toArray();
            $pendingList = collect($sections)->filter(fn($s) => !$s['is_complete'])->mapWithKeys(function($s, $key) {
                return [$key => $s['missing'] ?? []];
            })->toArray();

            // ✅ Suggest next action
            $nextAction = collect($sections)->first(fn($s) => !$s['is_complete']);
            $nextStep = $nextAction ? "Complete: {$nextAction['label']}" : "🎉 Profile Complete!";

            return $this->ok('Profile status fetched successfully', [
                'mobile' => $employee->phone,
                'employee_name' => $employee->full_name,
                'overall_progress' => $progress,
                'completed_count' => count($completedList),
                'pending_count' => count($pendingList),
                'total_sections' => $total,
                'completed_sections' => $completedList,
                'pending_sections' => $pendingList,
                'next_action' => $nextStep,
                'last_updated' => $employee->updated_at?->toISOString()
            ]);

        } catch (\Exception $e) {
            Log::error('ProfileStatus Error', ['mobile' => $mobile, 'error' => $e->getMessage()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch profile status.', [
                'fields' => $this->getProfileStatusFields()
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Helper: Check Status of Each Section (Simple & Maintainable)
    // ─────────────────────────────────────────
    private function checkSectionStatus($employee): array
    {
        return [
            // ✅ 1. Registration (Basic Info)
            'registration' => [
                'label' => 'Basic Registration',
                'is_complete' => !empty($employee->full_name) && !empty($employee->date_of_birth) && 
                               !empty($employee->gender) && !empty($employee->phone) && !empty($employee->email),
                'missing' => collect(['full_name', 'date_of_birth', 'gender', 'phone', 'email'])
                    ->filter(fn($f) => empty($employee->{$f}))
                    ->values()
                    ->toArray()
            ],

            // ✅ 2. Address
            'address' => [
                'label' => 'Address Details',
                'is_complete' => !empty($employee->current_address) && !empty($employee->current_city),
                'missing' => collect(['current_address', 'current_city', 'current_state', 'current_zip'])
                    ->filter(fn($f) => empty($employee->{$f}))
                    ->values()
                    ->toArray()
            ],

            // ✅ 3. Education
            'education' => [
                'label' => 'Education',
                'is_complete' => $employee->educations && $employee->educations->count() > 0 && 
                               $employee->educations->contains(fn($e) => !empty($e->degree)),
                'missing' => (!$employee->educations || $employee->educations->count() === 0) ? ['Add at least one education entry'] : []
            ],

            // ✅ 4. Bank Details + ID Docs
            'bank_details' => [
                'label' => 'Bank & ID Documents',
                'is_complete' => !empty($employee->account_number) && !empty($employee->ifsc_code) && 
                               !empty($employee->aadhaar_number) && !empty($employee->pan_number),
                'missing' => collect(['account_number', 'ifsc_code', 'aadhaar_number', 'pan_number'])
                    ->filter(fn($f) => empty($employee->{$f}))
                    ->values()
                    ->toArray()
            ],

            // ✅ 5. Employment History
            'employment_history' => [
                'label' => 'Employment History',
                'is_complete' => !is_null($employee->is_fresher), // Fresher flag is mandatory
                'missing' => is_null($employee->is_fresher) ? ['Mark as Fresher or add employment details'] : []
            ],

            // ✅ 6. Nominee & Emergency
            'nominee_emergency' => [
                'label' => 'Nominee & Emergency Contact',
                'is_complete' => !empty($employee->emergency_phone), // Only phone is required
                'missing' => empty($employee->emergency_phone) ? ['emergency_contact_phone'] : []
            ],

            // ✅ 7. Required Documents
            'required_documents' => [
                'label' => 'Required Documents',
                'is_complete' => $employee->documents && 
                               $employee->documents()->where('type', 'required')->where('status', 'uploaded')->count() >= 3,
                'missing' => ['Upload at least 3 required documents (Aadhaar, PAN, Photo, etc.)']
            ],

            // ✅ 8. Compliance
            'compliance' => [
                'label' => 'Compliance & Agreements',
                'is_complete' => !empty($employee->tnc_signed_at), // At least T&C accepted
                'missing' => empty($employee->tnc_signed_at) ? ['Accept Terms & Conditions'] : []
            ],
        ];
    }


    
}