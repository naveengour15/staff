<?php

namespace App\Repositories\Employee;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Document;
use App\Models\Compliance as StaffCompliance;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class OnboardingRepository implements OnboardingRepositoryInterface
{
    // ─────────────────────────────────────────
    // 🔹 API 1: Clock In (Strict 1x/Day)
    // ─────────────────────────────────────────
    public function clockIn(int $employeeId, array $data): array
    {
        try {
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }
            $tenantId = $employee->tenant_id;

            $now = Carbon::now('Asia/Kolkata');
            $today = $now->toDateString();

            // 🔹 Handle File Upload
            $selfiePath = null;
            if (isset($data['selfie_data']) && $data['selfie_data'] instanceof \Illuminate\Http\UploadedFile) {
                $selfiePath = $this->uploadSelfieImage($data['selfie_data'], $employee->id);
                if (!$selfiePath && !empty($data['require_selfie'])) {
                    return ['success' => false, 'error' => 'Failed to upload selfie', 'code' => 'SELFIE_UPLOAD_FAILED'];
                }
            }

            // 🔹 Get or Create Today's Record
            $attendance = Attendance::firstOrCreate(
                ['employee_id' => $employee->id, 'date' => $today,'tenant_id' => $employee->tenant_id,],
                [
                    'status'        => 'present',
                    'marked_by'     => $data['marked_by'] ?? null,
                    'shift_time_id' => $employee->shift_time_id,
                ]
            );

            // 🛑 STRICT CONDITION: Agar already clock-in ho chuka hai toh rok do
            if ($attendance->day_in) {
                return [
                    'success' => false,
                    'error'   => 'Already clocked in today',
                    'code'    => 'ALREADY_CLOCKED_IN'
                ];
            }

            // ✅ Update Clock-In Details
            $attendance->update([
                'day_in'            => $now,
                'clock_in_location' => $data['location'] ?? null,
                'login_selfie'      => $selfiePath,
            ]);

            return [
                'success' => true,
                'attendance' => [
                    'id'                => (int) $attendance->id,
                    'employee_id'       => (int) $attendance->employee_id,
                    'date' => $attendance->date ? Carbon::parse($attendance->date)->format('Y-m-d') : null,
                    'day_in'            => $attendance->day_in?->format('Y-m-d H:i:s'),
                    'day_in_formatted'  => $attendance->day_in?->format('d M Y, h:i A'),
                    'clock_in_location' => $attendance->clock_in_location,
                    'login_selfie_url'  => $this->getPhotoUrl($attendance->login_selfie),
                    'status'            => $attendance->status,
                ],
                'message' => 'Clocked in successfully at ' . $now->format('h:i A')
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('OnboardingRepository::clockIn DB Error', ['error' => $e->getMessage()]);
            return ['success' => false, 'error' => 'Database error', 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('OnboardingRepository::clockIn Error', ['employee_id' => $employeeId, 'error' => $e->getMessage()]);
            return ['success' => false, 'error' => 'Failed to clock in', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 2: Clock Out (Strict: Must ClockIn First & 1x/Day)
    // ─────────────────────────────────────────
    public function clockOut(int $employeeId, array $data): array
    {
        try {
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }
            $tenantId = $employee->tenant_id;

            $now = Carbon::now('Asia/Kolkata');
            $today = $now->toDateString();

            // 🔹 Find Today's Record
            $attendance = Attendance::where('employee_id', $employee->id)
               ->where('tenant_id', $tenantId)
                ->whereDate('date', $today)
                ->first();

            // 🛑 CONDITION 1: Bina Clock-In ke Clock-Out nahi hoga
            if (!$attendance || !$attendance->day_in) {
                return [
                    'success' => false,
                    'error'   => 'Please clock in first',
                    'code'    => 'CLOCK_IN_REQUIRED'
                ];
            }

            // 🛑 CONDITION 2: Ek baar Clock-Out ho gaya toh dubara nahi hoga
            if ($attendance->day_out) {
                return [
                    'success' => false,
                    'error'   => 'Already clocked out today',
                    'code'    => 'ALREADY_CLOCKED_OUT'
                ];
            }

            // ✅ Update Clock-Out & Calculate
            $attendance->update([
                'day_out'             => $now,
                'clock_out_location'  => $data['location'] ?? null,
            ]);

            $this->closeBreakTimeWithCheckOut($attendance, $now);
            $attendance->calculateBreakTime();
            $attendance->calculateTotalHours();

            // 🔹 Auto Update Status based on Total Hours
            $totalMinutes = 0;
            if ($attendance->total_hours) {
                $timeParts = explode(':', $attendance->total_hours);
                $totalMinutes = ((int)($timeParts[0] ?? 0) * 60) + (int)($timeParts[1] ?? 0);
            }

            // $attendance->status = match(true) {
            //     $totalMinutes >= 450 => 'present',
            //     $totalMinutes >= 270 => 'half_day',
            //     default               => 'absent',
            // };

            $working_hours = get_working_hours();
            $attendance->status = match(true) {
                $totalMinutes >= $working_hours['full_day_minutes'] => 'present',
                $totalMinutes >= $working_hours['half_day_minutes'] => 'half_day',
                default                                            => 'absent',
            };

            $attendance->save();

            return [
                'success' => true,
                'attendance' => [
                    'id'                => (int) $attendance->id,
                    'date' => $attendance->date ? Carbon::parse($attendance->date)->format('Y-m-d') : null,
                    'day_in'            => $attendance->day_in?->format('Y-m-d H:i:s'),
                    'day_out'           => $attendance->day_out?->format('Y-m-d H:i:s'),
                    'day_out_formatted' => $attendance->day_out?->format('d M Y, h:i A'),
                    'clock_in_location' => $attendance->clock_in_location,
                    'clock_out_location'=> $attendance->clock_out_location,
                    'total_hours'       => $attendance->total_hours,
                    'break_time'        => $attendance->break_time,
                    'status'            => $attendance->status,
                ],
                'message' => 'Clocked out successfully at ' . $now->format('h:i A')
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('OnboardingRepository::clockOut DB Error', ['error' => $e->getMessage()]);
            return ['success' => false, 'error' => 'Database error', 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('OnboardingRepository::clockOut Error', ['employee_id' => $employeeId, 'error' => $e->getMessage()]);
            return ['success' => false, 'error' => 'Failed to clock out', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Common Helper: Upload Selfie
    // ─────────────────────────────────────────
    private function uploadSelfieImage(\Illuminate\Http\UploadedFile $file, int $employeeId): ?string
    {
        try {
            $ext = strtolower($file->getClientOriginalExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png'])) return null;
            if ($file->getSize() > 10 * 1024 * 1024) return null; // 10MB limit

            $filename = 'attendance-selfies/' . uniqid() . '_emp_' . $employeeId . '.' . $ext;

            if (config('filesystems.disks.s3.bucket')) {
                Storage::disk('s3')->put($filename, file_get_contents($file->getRealPath()), ['visibility' => 'public']);
            } else {
                Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
            }
            return $filename;
        } catch (\Exception $e) {
            Log::error('Selfie Upload Failed', ['employee_id' => $employeeId, 'error' => $e->getMessage()]);
            return null;
        }
    }

    private function getPhotoUrl(?string $photoPath): ?string
    {
        if (!$photoPath) return null;
        try {
            return config('filesystems.disks.s3.bucket')
                ? Storage::disk('s3')->url($photoPath)
                : Storage::url($photoPath);
        } catch (\Exception $e) {
            Log::error('Photo URL Error', ['path' => $photoPath, 'error' => $e->getMessage()]);
            return null;
        }
    }

    private function closeBreakTimeWithCheckOut($attendance, $now): void
    {
        // Yahan aapki existing break time logic paste karein
        // Example placeholder:
        if (method_exists($attendance, 'calculateBreakTime')) {
            $attendance->calculateBreakTime();
        }
    }
    
    // *********onboarding api start here register process**********
    // ─────────────────────────────────────────
    // 🔹 Step 1: Register Employee (7 Fields Only - Upsert by Phone)
    // ─────────────────────────────────────────
    
    public function registerEmployee(array $data): array
    {
        try {
            $tenantId = getTenantIdApi();

            // 🔹 Check if employee already exists with same phone
            $employee = Employee::where('phone', $data['phone'])->where('tenant_id', $tenantId)->first();
            $isNew = !$employee;

            // 🔹 Auto-Fetch Department Name from ID (Optional)
            $deptName = null;
            if (!empty($data['department_id'])) {
                $dept = \App\Models\Department::where('tenant_id', $tenantId)->find($data['department_id']);
                $deptName = $dept?->name;
            }

            // 🔹 Auto-Fetch Position Name from Role ID (Optional)
            $posName = null;
            if (!empty($data['role_id'])) {
                $role = \App\Models\Role::where('tenant_id', $tenantId)->find($data['role_id']);
                $posName = $role?->name;
            }

            // 🔹 Prepare Data (Auto-Mapping + Defaults)
            $employeeData = [
                'tenant_id'            => $tenantId ?? 1,
                'full_name'            => $data['full_name'],
                'date_of_birth'        => $data['date_of_birth'],
                'gender'               => $data['gender'],
                'category'             => $data['category'] ?? null,
                'blood_group'          => $data['blood_group'] ?? null,
                'phone'                => $data['phone'],
                'email'                => $data['email'] ?? null,
                
                // 🔹 Auto-Mapped Fields (Optional)
                'department_id'        => $data['department_id'] ?? null,
                'department'           => $deptName,              // ✅ ID → Name
                'role_id'              => $data['role_id'] ?? null,
                'position'                 => $posName,               // ✅ Role ID → Name
                'date_of_joining'      => $data['date_of_joining'] ?? now()->toDateString(), // ✅ Default: Today
                'employment_type'      => $data['employment_type'] ?? 'Full-Time',
                'reporting_manager'    => $data['reporting_manager'] ?? null,
                'reporting_manager_id'  =>  $data['reporting_manager_id'] ?? null,
                'status'               => $data['status'] ?? 'active',
            ];

            // 🔹 Upsert: Create or Update
            if ($isNew) {
                $employee = Employee::create($employeeData);
                $message = 'Employee registered successfully.';
            } else {
                $employee->update($employeeData);
                $message = 'Employee updated successfully.';
            }

            return [
                'success' => true,
                'is_new' => $isNew,
                'employee' => [
                    'id'                 => (int) $employee->id,
                    'employee_code'      => $employee->employee_code,
                    'tenant_id'      => $employee->tenant_id,
                    'full_name'          => $employee->full_name,
                    'phone'              => $employee->phone,
                    'email'              => $employee->email,
                    'department_id'      => $employee->department_id,
                    'department_name'    => $employee->department,
                    'role_id'            => $employee->role_id,
                    'position'          => $employee->position,
                    'date_of_joining'    => $employee->date_of_joining?->format('Y-m-d'),
                    'employment_type'    => $employee->employment_type,
                    'reporting_manager'  => $employee->reporting_manager,
                    'reporting_manager_id'  => $employee->reporting_manager_id,
                    'status'             => $employee->status,
                    'created_at'         => $employee->created_at?->format('Y-m-d H:i:s'),
                    'updated_at'         => $employee->updated_at?->format('Y-m-d H:i:s'),
                ],
                'message' => $message
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('OnboardingRepository::registerEmployee DB Error', [
                'error' => $e->getMessage(),
                'sql' => $e->getSql() ?? null
            ]);
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage(), 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('OnboardingRepository::registerEmployee Error', ['error' => $e->getMessage()]);
            return ['success' => false, 'error' => 'Failed to register employee', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Step 2: Update Address by Phone (Current + Permanent)
    // ─────────────────────────────────────────
    public function updateAddressByPhone(string $phone, array $addressData): array
    {   
        $tenantId = getTenantIdApi(); 
        try {
            // 🔹 Find Employee by Phone
            $employee = Employee::where('tenant_id', $tenantId)->where('phone', $phone)->first();
            
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found with this phone number', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }

            // 🔹 Handle "Same as Current" Logic
            $isSameAsCurrent = !empty($addressData['same_as_current']);
            
            // 🔹 Prepare Address Data
            $updateData = [
                // Current Address
                'current_address' => $addressData['current_address'] ?? null,
                'current_city'    => $addressData['current_city'] ?? null,
                'current_state'   => $addressData['current_state'] ?? null,
                'current_zip'     => $addressData['current_zip'] ?? null,
                'current_country' => $addressData['current_country'] ?? 'India',
                
                // Permanent Address (if same as current, copy values)
                'permanent_address'     => $isSameAsCurrent ? ($addressData['current_address'] ?? null) : ($addressData['permanent_address'] ?? null),
                'permanent_city'        => $isSameAsCurrent ? ($addressData['current_city'] ?? null) : ($addressData['permanent_city'] ?? null),
                'permanent_state'       => $isSameAsCurrent ? ($addressData['current_state'] ?? null) : ($addressData['permanent_state'] ?? null),
                'permanent_zip'         => $isSameAsCurrent ? ($addressData['current_zip'] ?? null) : ($addressData['permanent_zip'] ?? null),
                'permanent_country'     => $isSameAsCurrent ? ($addressData['current_country'] ?? 'India') : ($addressData['permanent_country'] ?? 'India'),
            ];

            // 🔹 Update Employee
            $employee->update($updateData);

            return [
                'success' => true,
                'employee' => [
                    'id' => (int) $employee->id,
                    'full_name' => $employee->full_name,
                    'phone' => $employee->phone,
                    'email' => $employee->email,
                    'current_address' => [
                        'address' => $employee->current_address,
                        'city' => $employee->current_city,
                        'state' => $employee->current_state,
                        'zip' => $employee->current_zip,
                        'country' => $employee->current_country,
                    ],
                    'permanent_address' => [
                        'address' => $employee->permanent_address,
                        'city' => $employee->permanent_city,
                        'state' => $employee->permanent_state,
                        'zip' => $employee->permanent_zip,
                        'country' => $employee->permanent_country,
                        'same_as_current' => $isSameAsCurrent,
                    ],
                    'updated_at' => $employee->updated_at?->format('Y-m-d H:i:s'),
                ],
                'message' => 'Address updated successfully.'
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('OnboardingRepository::updateAddressByPhone DB Error', [
                'error' => $e->getMessage(),
                'sql' => $e->getSql() ?? null
            ]);
            return ['success' => false, 'error' => 'Database error', 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('OnboardingRepository::updateAddressByPhone Error', [
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'error' => 'Failed to update address', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Step 3: Update Education Details by Phone (JSON Array)
    // ─────────────────────────────────────────
    public function updateEducationByPhone(string $phone, array $educationData): array
    {
        $tenantId = getTenantIdApi(); 
        try {
            // 🔹 Find Employee by Phone
            $employee = Employee::where('tenant_id', $tenantId)->where('phone', $phone)->first();
            
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found with this phone number', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }

            // 🔹 Validate & Structure Education Array
            $educationEntries = [];
            if (!empty($educationData['entries']) && is_array($educationData['entries'])) {
                foreach ($educationData['entries'] as $index => $entry) {
                    // 🔹 Skip if degree is empty (optional entries allowed)
                    if (empty($entry['degree'])) {
                        continue;
                    }
                    
                    $educationEntries[] = [
                        'degree'    => trim($entry['degree']),
                        'institute' => trim($entry['institute'] ?? ''),
                        'year'      => trim($entry['year'] ?? ''),
                        'grade'     => trim($entry['grade'] ?? ''),
                        'city'      => trim($entry['city'] ?? ''),
                    ];
                }
            }

            // 🔹 Update education_details column (JSON)
            $employee->update([
                'education_details' => $educationEntries, // Laravel auto-casts to JSON
            ]);

            return [
                'success' => true,
                'employee' => [
                    'id' => (int) $employee->id,
                    'full_name' => $employee->full_name,
                    'phone' => $employee->phone,
                    'email' => $employee->email,
                    'education_details' => $employee->education_details, // Already JSON array
                    'updated_at' => $employee->updated_at?->format('Y-m-d H:i:s'),
                ],
                'message' => 'Education details updated successfully.',
                'entries_count' => count($educationEntries)
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('OnboardingRepository::updateEducationByPhone DB Error', [
                'error' => $e->getMessage(),
                'sql' => $e->getSql() ?? null
            ]);
            return ['success' => false, 'error' => 'Database error', 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('OnboardingRepository::updateEducationByPhone Error', [
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'error' => 'Failed to update education details', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Step 4: Update Bank Details & ID Documents by Phone
    // ─────────────────────────────────────────
  
    public function updateBankDetailsByPhone(string $phone, array $bankData): array
    {   
        $tenantId = getTenantIdApi();
        try {
            // 🔹 Find Employee by Phone
            $employee = Employee::where('tenant_id', $tenantId)->where('phone', $phone)->first();
            
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found with this phone number', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }

            // 🔹 Update Employee
            $employee->update([
                'aadhaar_number'   => $bankData['aadhaar_number'] ?? null,
                'pan_number'      => $bankData['pan_number'] ?? null,
                'account_holder'  => $bankData['account_holder'] ?? null,
                'bank_name'       => $bankData['bank_name'] ?? null,
                'account_number'  => $bankData['account_number'] ?? null,
                'ifsc_code'       => $bankData['ifsc_code'] ?? null,
            ]);

            // 🔹 Prepare Response
            return [
                'success' => true,
                'employee' => [
                    'id' => (int) $employee->id,
                    'full_name' => $employee->full_name,
                    'phone' => $employee->phone,
                    'email' => $employee->email,
                    'aadhaar_number' => $employee->aadhaar_number,
                    'pan_number' => $employee->pan_number,
                    'bank_details' => [
                        'account_holder' => $employee->account_holder,
                        'bank_name' => $employee->bank_name,
                        'account_number' => $employee->account_number,
                        'ifsc_code' => $employee->ifsc_code,
                    ],
                    'updated_at' => $employee->updated_at?->format('Y-m-d H:i:s'),
                ],
                'message' => 'Bank details updated successfully.'
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('OnboardingRepository::updateBankDetailsByPhone DB Error', [
                'error' => $e->getMessage(),
                'sql' => $e->getSql() ?? null
            ]);
            return ['success' => false, 'error' => 'Database error', 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('OnboardingRepository::updateBankDetailsByPhone Error', [
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'error' => 'Failed to update bank details', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Step 5: Update Employment History by Phone
    // ─────────────────────────────────────────
    public function updateEmploymentHistoryByPhone(string $phone, array $employmentData): array
    {   
        $tenantId = getTenantIdApi();
        try {
            // 🔹 Find Employee by Phone
            $employee = Employee::where('tenant_id', $tenantId)->where('phone', $phone)->first();
            
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found with this phone number', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }

            // 🔹 Prepare Update Data (Handle Input Variations)
            $updateData = [
                'is_fresher' => $employmentData['is_fresher'] ?? 0,
            ];

            // 🔹 If NOT fresher (is_fresher = 0), then update employment fields
            if (empty($employmentData['is_fresher'])) {
                $updateData = array_merge($updateData, [
                    'last_employer' => $employmentData['last_employer'] ?? null,
                    'last_job_title' => $employmentData['last_job_title'] ?? null,
                    'previous_employer_address' => $employmentData['previous_employer_address'] ?? null,
                    'emp_start_date' => $employmentData['emp_start_date'] ?? null,
                    'emp_end_date' => $employmentData['emp_end_date'] ?? null,
                    'responsibilities' => $employmentData['responsibilities'] ?? null,
                    'reason_for_leaving' => $employmentData['reason_for_leaving'] ?? null,
                ]);
            }

            // 🔹 Update Employee
            $employee->update($updateData);

            // 🔹 Prepare Response
            return [
                'success' => true,
                'employee' => [
                    'id' => (int) $employee->id,
                    'full_name' => $employee->full_name,
                    'phone' => $employee->phone,
                    'email' => $employee->email,
                    'is_fresher' => (bool) $employee->is_fresher,
                    'employment_history' => $employee->is_fresher ? null : [
                        'last_employer' => $employee->last_employer,
                        'last_job_title' => $employee->last_job_title,
                        'previous_employer_address' => $employee->previous_employer_address,
                        'emp_start_date' => $employee->emp_start_date?->format('Y-m-d'),
                        'emp_end_date' => $employee->emp_end_date?->format('Y-m-d'),
                        'responsibilities' => $employee->responsibilities,
                        'reason_for_leaving' => $employee->reason_for_leaving,
                    ],
                    'updated_at' => $employee->updated_at?->format('Y-m-d H:i:s'),
                ],
                'message' => $employee->is_fresher 
                    ? 'Marked as fresher successfully.' 
                    : 'Employment history updated successfully.'
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('OnboardingRepository::updateEmploymentHistoryByPhone DB Error', [
                'error' => $e->getMessage(),
                'sql' => $e->getSql() ?? null
            ]);
            return ['success' => false, 'error' => 'Database error', 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('OnboardingRepository::updateEmploymentHistoryByPhone Error', [
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'error' => 'Failed to update employment history', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Step 6: Update Nominee & Emergency Contact by Phone
    // ─────────────────────────────────────────
    public function updateNomineeEmergencyByPhone(string $phone, array $nomineeData): array
    {   
        $tenantId = getTenantIdApi();
        try {
            // 🔹 Find Employee by Phone
            $employee = Employee::where('tenant_id', $tenantId)->where('phone', $phone)->first();
            
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found with this phone number', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }

            // 🔹 Prepare Update Data (Handle Input Variations)
            $updateData = [
                'nominee_name'              => $nomineeData['nominee_name'] ?? null,
                'nominee_relation'      => $nomineeData['nominee_relation'] ?? null,
                'emergency_name'    => $nomineeData['emergency_name'] ?? null,
                'emergency_phone'   => $nomineeData['emergency_phone'] ?? null,
                'emergency_relation' => $nomineeData['emergency_relation'] ?? null,
            ];

           
            // 🔹 Update Employee
            $employee->update($updateData);

            // 🔹 Prepare Response
            return [
                'success' => true,
                'employee' => [
                    'id' => (int) $employee->id,
                    'full_name' => $employee->full_name,
                    'phone' => $employee->phone,
                    'email' => $employee->email,
                    'nominee_details' => [
                        'name' => $employee->nominee_name,
                        'relationship' => $employee->nominee_relation,
                    ],
                    'emergency_contact' => [
                        'name' => $employee->emergency_name,
                        'phone' => $employee->emergency_phone,
                        'relationship' => $employee->emergency_relation,
                    ],
                    'updated_at' => $employee->updated_at?->format('Y-m-d H:i:s'),
                ],
                'message' => 'Nominee and emergency contact updated successfully.'
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('OnboardingRepository::updateNomineeEmergencyByPhone DB Error', [
                'error' => $e->getMessage(),
                'sql' => $e->getSql() ?? null
            ]);
            return ['success' => false, 'error' => 'Database error', 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('OnboardingRepository::updateNomineeEmergencyByPhone Error', [
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'error' => 'Failed to update nominee and emergency contact', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 9: Update Compliance Acceptance by Phone (Only Update Sent Fields)
    // ─────────────────────────────────────────
    public function updateComplianceByPhone(string $phone, array $complianceData): array
    {
        $tenantId = getTenantIdApi();
        try {
            // 🔹 Find Employee by Phone
            $employee = Employee::where('tenant_id', $tenantId)->where('phone', $phone)->first();
            
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found with this phone number', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }

            $now = now();
            $payload = ['employee_id' => $employee->id];

            // 🔹 Terms & Conditions (Only if sent in request)
            if (array_key_exists('tnc_signed', $complianceData)) {
                $payload['tnc_signed'] = (bool) $complianceData['tnc_signed'];
                $payload['tnc_signed_at'] = $complianceData['tnc_signed'] ? $now : null;
            }

            // 🔹 NDA (Only if sent in request)
            if (array_key_exists('nda_signed', $complianceData)) {
                $payload['nda_signed'] = (bool) $complianceData['nda_signed'];
                $payload['nda_signed_at'] = $complianceData['nda_signed'] ? $now : null;
            }

            // 🔹 Rule Book (Only if sent in request)
            if (array_key_exists('rule_book_signed', $complianceData)) {
                $payload['rule_book_signed'] = (bool) $complianceData['rule_book_signed'];
                $payload['rule_book_signed_at'] = $complianceData['rule_book_signed'] ? $now : null;
            }

            // 🔹 Travel Policy (Only if sent in request)
            if (array_key_exists('travel_policy_signed', $complianceData)) {
                $payload['travel_policy_signed'] = (bool) $complianceData['travel_policy_signed'];
                $payload['travel_policy_signed_at'] = $complianceData['travel_policy_signed'] ? $now : null;
            }

            // 🔹 Update or Create Compliance Record
            $compliance = StaffCompliance::updateOrCreate(
                ['employee_id' => $employee->id],
                $payload
            );

            // 🔹 Prepare Response
            return [
                'success' => true,
                'compliance' => [
                    'id' => (int) $compliance->id,
                    'employee_id' => (int) $compliance->employee_id,
                    'tnc_signed' => (bool) $compliance->tnc_signed,
                    'tnc_signed_at' => $compliance->tnc_signed_at?->format('Y-m-d H:i:s'),
                    'nda_signed' => (bool) $compliance->nda_signed,
                    'nda_signed_at' => $compliance->nda_signed_at?->format('Y-m-d H:i:s'),
                    'rule_book_signed' => (bool) $compliance->rule_book_signed,
                    'rule_book_signed_at' => $compliance->rule_book_signed_at?->format('Y-m-d H:i:s'),
                    'travel_policy_signed' => (bool) $compliance->travel_policy_signed,
                    'travel_policy_signed_at' => $compliance->travel_policy_signed_at?->format('Y-m-d H:i:s'),
                    'updated_at' => $compliance->updated_at?->format('Y-m-d H:i:s'),
                ],
                'message' => 'Compliance documents updated successfully.'
            ];

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('OnboardingRepository::updateComplianceByPhone DB Error', [
                'error' => $e->getMessage(),
                'sql' => $e->getSql() ?? null
            ]);
            return ['success' => false, 'error' => 'Database error', 'code' => 'DB_ERROR'];
        } catch (\Exception $e) {
            Log::error('OnboardingRepository::updateComplianceByPhone Error', [
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);
            return ['success' => false, 'error' => 'Failed to update compliance', 'code' => 'SERVER_ERROR'];
        }
    }

    // ***************document upload api start here****************
    // ─────────────────────────────────────────
    // 🔹 API 10: Upload Required Documents by Phone (FIXED - S3/Local Pattern)
    // ─────────────────────────────────────────
    public function uploadRequiredDocuments(string $phone, array $documents): array
    { 
        $tenantId = getTenantIdApi();
        try {
            $employee = Employee::where('tenant_id', $tenantId)->where('phone', $phone)->first();
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }

            $allowedTypes = [
                'aadhaar_document' => 'aadhaar_document',
                'pan_document' => 'pan_document',
                'passport_document' => 'passport_document',
                'bank_passbook_document' => 'bank_passbook_document',
                'address_proof_document' => 'address_proof_document',
                'academic_certificates' => 'academic_certificates',
            ];

            $singleFileTypes = ['pan_document', 'passport_document',  'address_proof_document'];
            $multipleFileTypes = ['aadhaar_document', 'academic_certificates','bank_passbook_document'];

            $uploaded = [];
            $errors = [];

            foreach ($documents as $frontendType => $files) {
                if (!isset($allowedTypes[$frontendType]) || empty($files)) continue;

                $backendType = $allowedTypes[$frontendType];
                $isMultiple = in_array($backendType, $multipleFileTypes);
                $isSingle = in_array($backendType, $singleFileTypes);

                if (!is_array($files)) $files = [$files];
                $uploadedFiles = [];

                foreach ($files as $index => $file) {
                    if (!$file instanceof \Illuminate\Http\UploadedFile) continue;

                    try {
                        $ext = strtolower($file->getClientOriginalExtension());
                        $allowedExt = ['jpg','jpeg','png','gif','bmp','webp','pdf','doc','docx'];
                        if (!in_array($ext, $allowedExt)) {
                            $errors[$frontendType] = 'Invalid file extension';
                            continue;
                        }
                        if ($file->getSize() > 5 * 1024 * 1024) {
                            $errors[$frontendType] = 'File size exceeds 5MB';
                            continue;
                        }

                        // 🔹 UPLOAD: Same pattern as VisitRepository
                        $filename = 'staff-onboarding/documents/' . uniqid('', true) . '_' . $file->getClientOriginalName();
                        
                        if (config('filesystems.disks.s3.bucket')) {
                            // ✅ S3 Upload
                            Storage::disk('s3')->put($filename, file_get_contents($file->getRealPath()), ['visibility' => 'public']);
                        } else {
                            // ✅ Local Upload (Fallback)
                            Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
                        }

                        if ($isSingle) {
                            $employee->{$backendType} = $filename;
                        }

                        $this->upsertStaffDocument($employee, $backendType, $filename, $file);

                        $uploadedFiles[] = [
                            'file_path' => $filename,
                            'url' => $this->getDocumentUrl($filename), // 🔹 URL: Same pattern as VisitRepository
                            'original_name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                        ];

                    } catch (\Exception $e) {
                        $errors[$frontendType . '_' . $index] = 'Upload failed: ' . $e->getMessage();
                    }
                }

                if (!empty($uploadedFiles)) {
                    $uploaded[$frontendType] = [
                        'backend_type' => $backendType,
                        'is_multiple' => $isMultiple,
                        'files' => $uploadedFiles,
                    ];
                }
            }

            if (!empty($uploaded)) $employee->save();

            return [
                'success' => true,
                'uploaded' => $uploaded,
                'errors' => $errors,
                'message' => empty($errors) ? 'All required documents uploaded successfully.' : 'Some documents uploaded with errors.',
                'employee_id' => $employee->id
            ];

        } catch (\Exception $e) {
            Log::error('OnboardingRepository::uploadRequiredDocuments Error', ['phone' => $phone, 'error' => $e->getMessage()]);
            return ['success' => false, 'error' => 'Failed to upload documents', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 API 11: Upload Additional Documents by Phone (FIXED - S3/Local Pattern)
    // ─────────────────────────────────────────
    public function uploadAdditionalDocuments(string $phone, array $documents): array
    {   
        $tenantId = getTenantIdApi();
        try {
            $employee = Employee::where('tenant_id', $tenantId)->where('phone', $phone)->first();
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }

            $allowedTypes = [
                'offer_letter' => 'offer_letter',
                'last_company_proof' => 'last_company_proof',
                'police_verification' => 'police_verification',
            ];

            // $singleFileTypes = ['police_verification'];
            $singleFileTypes = [];
            $multipleFileTypes = ['offer_letter', 'last_company_proof','police_verification'];

            $uploaded = [];
            $errors = [];

            foreach ($documents as $frontendType => $files) {
                if (!isset($allowedTypes[$frontendType]) || empty($files)) continue;

                $backendType = $allowedTypes[$frontendType];
                $isMultiple = in_array($backendType, $multipleFileTypes);
                $isSingle = in_array($backendType, $singleFileTypes);

                if (!is_array($files)) $files = [$files];
                $uploadedFiles = [];

                foreach ($files as $index => $file) {
                    if (!$file instanceof \Illuminate\Http\UploadedFile) continue;

                    try {
                        $ext = strtolower($file->getClientOriginalExtension());
                        $allowedExt = ['jpg','jpeg','png','gif','bmp','webp','pdf','doc','docx'];
                        if (!in_array($ext, $allowedExt)) {
                            $errors[$frontendType] = 'Invalid file extension';
                            continue;
                        }
                        if ($file->getSize() > 5 * 1024 * 1024) {
                            $errors[$frontendType] = 'File size exceeds 5MB';
                            continue;
                        }

                        // 🔹 UPLOAD: Same pattern as VisitRepository
                        $filename = 'staff-onboarding/documents/' . uniqid('', true) . '_' . $file->getClientOriginalName();
                        
                        if (config('filesystems.disks.s3.bucket')) {
                            Storage::disk('s3')->put($filename, file_get_contents($file->getRealPath()), ['visibility' => 'public']);
                        } else {
                            Storage::disk('public')->put($filename, file_get_contents($file->getRealPath()));
                        }

                        if ($isSingle) {
                            $employee->{$backendType} = $filename;
                        }

                        $this->upsertStaffDocument($employee, $backendType, $filename, $file);

                        $uploadedFiles[] = [
                            'file_path' => $filename,
                            'url' => $this->getDocumentUrl($filename),
                            'original_name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                        ];

                    } catch (\Exception $e) {
                        $errors[$frontendType . '_' . $index] = 'Upload failed: ' . $e->getMessage();
                    }
                }

                if (!empty($uploadedFiles)) {
                    $uploaded[$frontendType] = [
                        'backend_type' => $backendType,
                        'is_multiple' => $isMultiple,
                        'files' => $uploadedFiles,
                    ];
                }
            }

            if (!empty($uploaded)) $employee->save();

            return [
                'success' => true,
                'uploaded' => $uploaded,
                'errors' => $errors,
                'message' => empty($errors) ? 'All additional documents uploaded successfully.' : 'Some documents uploaded with errors.',
                'employee_id' => $employee->id
            ];

        } catch (\Exception $e) {
            Log::error('OnboardingRepository::uploadAdditionalDocuments Error', ['phone' => $phone, 'error' => $e->getMessage()]);
            return ['success' => false, 'error' => 'Failed to upload documents', 'code' => 'SERVER_ERROR'];
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Helper: Upsert Staff Document (Same as VisitRepository pattern)
    // ─────────────────────────────────────────
    private function upsertStaffDocument($employee, string $documentType, string $filename, $file)
    {
        $staffDocumentType = $this->getStaffDocumentType($documentType);
        $isMultipleType = in_array($documentType, ['aadhaar_document', 'academic_certificates', 'offer_letter', 'last_company_proof']);

        return Document::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'tenant_id' => $employee->tenant_id,
                'type' => $staffDocumentType,
                'original_name' => $isMultipleType ? $file->getClientOriginalName() : null,
            ],
            [
                'file_path' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'status' => 'uploaded',
            ]
        );
    }

    // ─────────────────────────────────────────
    // 🔹 Helper: Get Staff Document Type Mapping
    // ─────────────────────────────────────────
    private function getStaffDocumentType(string $documentType): string
    {
        $mapping = [
            'aadhaar_document' => 'aadhaar_document',
            'pan_document' => 'pan_document',
            'passport_document' => 'passport_document',
            'bank_passbook_document' => 'bank_passbook_document',
            'address_proof_document' => 'address_proof',
            'academic_certificates' => 'academic_certificates',
            'offer_letter' => 'offer_letter',
            'last_company_proof' => 'last_company_proof',
            'police_verification' => 'police_verification',
        ];
        return $mapping[$documentType] ?? $documentType;
    }

    // ─────────────────────────────────────────
    // 🔹 Helper: Get Document URL (S3 or Local) - EXACTLY LIKE VisitRepository
    // ─────────────────────────────────────────
    private function getDocumentUrl(?string $filePath): ?string
    {
        if (!$filePath) return null;
        
        try {
            // ✅ Same pattern as VisitRepository::getPhotoUrl()
            return config('filesystems.disks.s3.bucket')
                ? Storage::disk('s3')->url($filePath)
                : Storage::url($filePath);
        } catch (\Exception $e) {
            Log::error('Document URL Generation Error', ['path' => $filePath, 'error' => $e->getMessage()]);
            return null;
        }
    }
     // ─────────────────────────────────────────
   
  
}
   
   