<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use App\Models\LeaveTracker;
use App\Models\Employee;
use App\Models\Dispute;
use App\Models\TodayVisit;
use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Models\Department;
use App\Models\HrBroadcast;
use App\Models\HrBroadcastRead;
use App\Models\AdminUser;
use App\Models\ModuleRolePermission;
use App\Models\Tenant;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Helpers\PermissionHelper;
use App\Repositories\Employee\EmployeeDashboardRepositoryInterface;

use App\Repositories\Employee\EmpAttendanceRepositoryInterface;

use App\Repositories\Admin\WhatsAppReporitoryInterface;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use App\Repositories\Employee\EmpDisputesRepositoryInterface;

class EmployeeDashboardController extends Controller
{
    /**
     * Check module permission
     */
    private function checkPermission($permission)
    {
        $user = auth()->user();

        // Super admin bypass
        if ($user->role_id == 1) {
            return true;
        }

        $modulePermission = ModuleRolePermission::where('employee_id', $user->id)
            ->where('module_name', 'disputes')
            ->first();

        if (!$modulePermission) {
            return false;
        }

        return $modulePermission->$permission == 1;
    } 
    /**
     * Display employee personalized dashboard
     */

    
    public function __construct(
        private WhatsAppReporitoryInterface $whatsAppReporitory,
        private EmployeeDashboardRepositoryInterface $dashboardRepo,
        protected  ActionTrailRepositoryInterface $actionTrailRepository,
        protected EmpAttendanceRepositoryInterface $attendance,
        protected EmpDisputesRepositoryInterface $disputeRepo
    ) {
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
    
    public function index(Request $request)
    {
        $data = $this->dashboardRepo->getDashboardData($request);
        return view('admin.employee-dashboard', $data);
    }

    public function clockIn(Request $request)
    {
        try {
            $tenantId = getTenantId();


            $request->validate([
                'selfie_data' => 'required|string|min:1000',
                'location' => 'required|string|min:5',
            ]);
            Log::info('ClockIn started', [
                'employee_id' => session('employee_id'),
                'has_selfie' => $request->has('selfie_data'),
            ]);

            $employeeId = session('employee_id');
            $employee = Employee::where('tenant_id', $tenantId)->find($employeeId);
            
            if (!$employee) {
                $user = Auth::user();
                $employee = $this->findEmployeeByUser($user);
            }

            if (!$employee) {
                Log::warning('Employee not found in clockIn', [
                    'employee_id' => $employeeId
                ]);
                return back()->with('error', 'Employee record not found.');
            }

            $now = Carbon::now('Asia/Kolkata');

            // ── SELFIE UPLOAD (AWS STYLE) ─────────────────────────
            $selfiePath = null;
            $selfieData = $request->input('selfie_data');

            if ($selfieData && str_starts_with($selfieData, 'data:image')) {

                try {

                    Log::info('Processing selfie upload', [
                        'employee_id' => $employee->id
                    ]);

                    $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $selfieData);
                    $decoded = base64_decode($base64);

                    $filename = 'attendance-selfies/' . uniqid() . '_emp_' . $employee->id . '.jpg';

                    Log::info('Uploading selfie to S3', [
                        'path' => $filename
                    ]);

                    Storage::disk('s3')->put(
                        $filename,
                        $decoded,
                        ['visibility' => 'public']
                    );

                    $selfiePath = $filename;

                    Log::info('Selfie uploaded successfully', [
                        'path' => $filename
                    ]);

                } catch (\Exception $e) {

                    Log::error('Selfie upload failed during clock-in', [
                        'employee_id' => $employee->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            } else {
                Log::warning('No selfie data received in clock-in');
            }

            
            // ─────────────────────────────────────────────────────
            $this->attendance->clockIn($request, $employee->id, $employee->shift_time_id, $selfiePath);

            return back()->with('success', 'Clocked in at ' . $now->format('h:i A'));

        } catch (\Exception $e) {

            Log::error('Error in clockIn()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong during clock-in.');
        }
    }
    /**
     * Attendance clock-out (logout)
     */
    public function clockOut(Request $request)
    {
         try {
            $data = $this->attendance->clockOut($request);
            return back()->with('success', $data['success']);
        } catch (\Exception $e) {

            Log::error('Error in clockIn()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong during clock-in.');
        }
    }

    /**
     * Start break (supports multiple breaks per day)
     */
    public function startBreak(Request $request)
    {
        try {
            $data = $this->attendance->startBreak($request);
            return back()->with('success', $data['success']);
        } catch (\Exception $e) {

            Log::error('Error in clockIn()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong during Break started.');
        }
    }

    /**
     * End break (ends the latest open break)
     */
    public function endBreak(Request $request)
    {
         try {
            $msg = $this->attendance->endBreak($request);
                        
            return back()->with('success', $msg );
        } catch (\Exception $e) {

            Log::error('Error in clockIn()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong during Break ended.');
        }
    }

    /**
     * View attendance history for all months
     */
    public function attendanceHistory(Request $request)
    {
         try {
            $data = $this->attendance->attendanceHistory($request);
            return view('admin.employee-attendance-history', $data);
        } catch (\Exception $e) {

            Log::error('Error in clockIn()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong during attendance history.');
        }
    }

    /**
     * Display employee leave applications
     */
    public function myLeaves()
    {
        try {
            $data = $this->attendance->myLeaves();
            return view('staff.leaves.index', $data);
        } catch (\Exception $e) {

            Log::error('Error in clockIn()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong during attendance history.');
        }

    }

    /**
     * Submit a new leave application
     */
    public function applyLeave(Request $request)
    {
        try {

            $this->attendance->applyLeave($request);

            return redirect()
                ->route('staff.leaves.index')
                ->with('success', 'Leave application submitted successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {

            throw $e;

        } catch (\Exception $e) {

            Log::error('Error in applyLeave()', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while applying leave.');
        }
    }

    public function cancelLeave(Leave $leave)
    {
         try {

            $this->attendance->cancelLeave($leave);

            return redirect()
                ->route('staff.leaves.index')
                ->with('success', 'Leave application cancelled successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {

            throw $e;

        } catch (\Exception $e) {

            Log::error('Error in applyLeave()', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Something went wrong while applying leave.');
        }
    }

    /**
     * Display employee's dispute register
     */
    public function myDisputes()
    {
        $data = $this->disputeRepo->myDisputes();

        return view('staff.disputes.index', [
            'disputes' => $data['disputes'],
            'modulePermission' => $data['modulePermission'],
        ]);       
    }

    /**
     * Submit a new dispute
     */
    public function submitDispute(Request $request)
    {    
        $data = $this->disputeRepo->submitDispute($request);

        if ($data['status'] === 'error') {
            return back()->withErrors(['error' => $data['message']])->withInput();
        }

        return redirect()
            ->route('staff.my_disputes.index')
            ->with('success', $data['message']);
    }

    /**
     * View a   dispute
     */
    public function viewDispute(Dispute $dispute)
    {
        $tenantId = getTenantId();    
        $user = Auth::user();  
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
        
        if (!$employee || $dispute->employee_id !== $employee->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('staff.disputes.show', compact('dispute'));
    }



    
    public function broadcasts(Request $request): JsonResponse
    {
        $tenantId = getTenantId();  
        $user = Auth::user();  
        
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();

        if (! $employee) {
            return response()->json([
                'status' => false,
                'message' => 'No employee record found for your account.',
                'data' => [],
            ], 404);
        }

        $departmentId = Department::where('name', $employee->department)->where('tenant_id', $tenantId)->value('id');

        $query = HrBroadcast::query()
            ->where('tenant_id', $tenantId)
            ->where(function ($q) use ($employee, $departmentId) {
                $q->where('recipient_type', 'all')
                    ->orWhere(function ($sub) use ($employee) {
                        $sub->where('recipient_type', 'individual')
                            ->where('employee_id', $employee->id);
                    });

                if ($departmentId) {
                    $q->orWhere(function ($sub) use ($departmentId) {
                        $sub->where('recipient_type', 'department')
                            ->where('department_id', $departmentId);
                    });
                }
            })
            ->whereDoesntHave('reads', function ($q) use ($employee) {
                $q->where('employee_id', $employee->id);
            });

        // Optional strict filters if passed through query params.
        if ($request->filled('employee_id') && (int) $request->employee_id === (int) $employee->id) {
            $query->where('employee_id', $employee->id);
        }

        if ($request->filled('department_id') && $departmentId && (int) $request->department_id === (int) $departmentId) {
            $query->where('department_id', $departmentId);
        }

        $broadcasts = $query->latest()->limit(20)->get([
            'id',
            'tenant_id',
            'subject',
            'message',
            'recipient_type',
            'department_id',
            'employee_id',
            'sender_name',
            'status',
            'created_at',
        ])->map(function ($item) {
            return [
                'id' => $item->id,
                'tenant_id' => $item->tenant_id,
                'subject' => $item->subject,
                'message' => $item->message,
                'recipient_type' => $item->recipient_type,
                'department_id' => $item->department_id,
                'employee_id' => $item->employee_id,
                'sender_name' => $item->sender_name,
                'status' => $item->status,
                'created_at' => optional($item->created_at)->format('d M Y h:i A'),
            ];
        });

        return response()->json([
            'status' => true,
            'employee_id' => $employee->id,
            'department_id' => $departmentId,
            'data' => $broadcasts,
        ]);
    }
    

    public function markBroadcastRead(Request $request, HrBroadcast $broadcast): JsonResponse
    {
        // 1. Validate status
        $validated = $request->validate([
            'status' => 'required|in:accept,reject',
        ]);
        $user = Auth::user();  
        
        $tenantId = getTenantId();    
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();

        if (! $employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee record not found.',
            ], 404);
        }

        if (! $this->isVisibleToEmployee($broadcast, $employee)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized broadcast access.',
            ], 403);
        }

        // 2. Create or Update status in hr_broadcast_reads
        HrBroadcastRead::updateOrCreate(
            [
                'hr_broadcast_id' => $broadcast->id,
                'employee_id'     => $employee->id,
                'tenant_id'     => $tenantId,
            ],
            [
                'read_at' => now(),
                'status'  => $validated['status'], // 👈 New column update
            ]
        );

        // 3. Response
        return response()->json([
            'success' => true,
            'message' => "Broadcast {$validated['status']}ed successfully.",
            'status'  => $validated['status'],
        ]);
    }

    private function isVisibleToEmployee(HrBroadcast $broadcast, Employee $employee): bool
    {
        if ($broadcast->recipient_type === 'all') {
            return true;
        }

        if ($broadcast->recipient_type === 'individual') {
            return (int) $broadcast->employee_id === (int) $employee->id;
        }

        if ($broadcast->recipient_type === 'department') {
            $tenantId = getTenantId();    
            $departmentId = Department::where('name', $employee->department)->where('tenant_id', $tenantId)->value('id');
            return $departmentId && (int) $broadcast->department_id === (int) $departmentId;
        }

        return false;
    }

    /**
     * Resolve logged-in employee from session/email/employee code/mobile.
     */
    private function resolveEmployee(): ?Employee
    {
        $user = Auth::user();
        $tenantId = getTenantId();    
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();

        if (! $employee && empty($user?->employee_code)) {
            $employee = Employee::where('employee_code', $user->employee_code)->where('tenant_id', $tenantId)->first();
        }

        if (! $employee && empty($user?->mobile)) {
            $cleanMobile = preg_replace('/[^0-9]/', '', $user->mobile);

            if ($cleanMobile) {
                $employee = Employee::whereRaw("REPLACE(REPLACE(phone, '-', ''), ' ', '') LIKE ?", ["%{$cleanMobile}%"])->first();
            }
        }

        if ($employee) {
            session(['employee_id' => $employee->id]);
        }

        return $employee;
    }

    public function submitTodayVisit(Request $request)
    {
        try {
            $request->validate([
                'shopname' => 'required|string|max:255',
                'mobile_number' => 'required|string|max:20',
                'short_note' => 'nullable|string',
                'selfie_data' => 'required|string|min:1000',
                'location' => 'required|string',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
            ]);

            // Robust employee lookup (same as index method)
            $user = Auth::user();
            $tenantId = getTenantId();    
            $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();

            if (!$employee && $user->email) {
                $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
            }

            if (!$employee && $user->name) {
                $employee = Employee::where('full_name', $user->name)->where('tenant_id', $tenantId)->first();
            }

            if ($employee) {
                session(['employee_id' => $employee->id]);
            }

            if (!$employee) {
                return back()->with('error', 'Employee record not found. Please contact admin.');
            }

            // Upload photo — same as clock-in selfie logic
            $photoPath = null;
            $selfieData = $request->input('selfie_data');

            if ($selfieData && str_starts_with($selfieData, 'data:image')) {
                try {
                    $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $selfieData);
                    $decoded = base64_decode($base64);

                    $filename = 'visit-photos/' . uniqid() . '_emp_' . $employee->id . '.jpg';

                    Storage::disk('s3')->put($filename, $decoded, ['visibility' => 'public']);

                    $photoPath = $filename;
                } catch (\Exception $e) {
                    Log::error('Photo upload failed for today visit', [
                        'employee_id' => $employee->id,
                        'error'       => $e->getMessage(),
                    ]);
                }
            }

            $TodayVisit=TodayVisit::create([
                'tenant_id' => $employee->tenant_id ?? null,
                'staff_id' => $employee->id,
                'shopname' => $request->shopname,
                'mobile_number' => $request->mobile_number,
                'short_note' => $request->short_note,
                'photo_path' => $photoPath,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'address' => $request->location,
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'today_visits',
                'tenant_id'    => $tenantId,
                'reference_id' => $TodayVisit->id,
                'action'       => 'add',
                'details'      => $TodayVisit->toArray(),
            ]);

            // If mobile number is new, automatically add to clients table
            $cleanMobile = preg_replace('/[^0-9]/', '', $request->mobile_number);
            if ($cleanMobile) {
                $existingClient = Client::where('tenant_id', $tenantId)
                    ->where(function ($q) use ($cleanMobile, $request) {
                        $q->where('mobile', $request->mobile_number)
                          ->orWhere('mobile', $cleanMobile)
                          ->orWhereRaw("REPLACE(REPLACE(mobile, '-', ''), ' ', '') = ?", [$cleanMobile]);
                    })
                    ->first();

                if (!$existingClient) {
                    $newClient = Client::create([
                        'tenant_id'       => $tenantId,
                        'shop_name'       => $request->shopname,
                        'full_name'       => $request->shopname,
                        'username'        => $cleanMobile,
                        'password'        => bcrypt('123456'),
                        'mobile'          => $cleanMobile,
                        'address'         => $request->location,
                        'status'          => 'active',
                        'updated_by_id'   => $user?->id ?? null,
                        'updated_by_role' => $user?->role_id ?? null,
                    ]);

                    $this->actionTrailRepository->storeActionTrail([
                        'table_name'   => 'clients',
                        'tenant_id'    => $tenantId,
                        'reference_id' => $newClient->id,
                        'action'       => 'add',
                        'details'      => $newClient->toArray(),
                    ]);
                }
            }


            $parameters = [
                [
                    'name' => 'retailer_name',
                    'value' => $request->shopname
                ],
            ];
               
            $this->whatsAppReporitory->sendWhatsAppMessage($request->mobile_number, 'CHALO_VISITED_OUTLET', $parameters, []);
            return back()->with('success', 'Visit data submitted successfully.');
        } catch (\Exception $e) {
            Log::error('Error in submitTodayVisit()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong during visit submission.');
        }
    }


    public function attUpdateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:employees,id',
            'status' => 'required|boolean',
        ]);

        $employee = Employee::findOrFail($request->id);

        $employee->sp = $request->status;
        $employee->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
        ]);
    }
}
