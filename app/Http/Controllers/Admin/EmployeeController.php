<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OnboardingInvite;
use App\Models\AdminUser;
use App\Models\Compliance;
use App\Models\Department;
use App\Models\Document;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Role;
use App\Models\Appraisal;
use App\Models\Tenant;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\EmployeeLog;
use App\Models\ShiftTime;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Helpers\PermissionHelper;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use Illuminate\Support\Facades\DB; 
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Carbon\Carbon;
use App\Models\TenantSetting;
use App\Mail\OfferLetterMail;
use App\Models\EmployeeSaleDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Helpers\MailConfigHelper;

class EmployeeController extends Controller
{

    protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(
    ActionTrailRepositoryInterface $actionTrailRepository
    ){
        $this->actionTrailRepository = $actionTrailRepository;
    }
    public function index()
    {

       if (!PermissionHelper::checkPermission('employees', 'view')) {
        abort(403, 'Unauthorized access to employees.');
       }
        
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        
        $query = Employee::query()
            ->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds) {
                    $q->whereIn('id', $allowedEmployeeIds);
                });

         $tenantId = getTenantId();
        // $tenantId = 1;
        

        $query->where('tenant_id', $tenantId);          
             
        // Apply filters
        if (request('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (request('department')) {
           
            $depts = array_filter((array) request('department'));
           
            if (!empty($depts)) {
                $query->whereIn('department', $depts);
            }
        }

        if (request()->has('status')) {
            $statuses = array_filter((array) request('status'));
            if (!empty($statuses)) {
                $query->whereIn('status', $statuses);
            }
        } else {
            $query->whereIn('status', ['upcoming', 'active', 'probation', 'notice_period']);
        }

        $dpQry = Department::where('is_active', 1)->where('tenant_id', $tenantId);          
        $admin = auth()->user();
        $departmentId = '';

        if ($admin->role_id != 1) {
            $employee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();
         
            $dpQry->where('id', $employee->department_id);
            $departmentId = $employee->department_id;
            $query->where('department_id', $departmentId);
            $department[] = $departmentId;
            request()->merge([
                'department' => $department
            ]);

        }

        $departments = $dpQry->orderBy('name')->pluck('name');
        //  YEH ADD KARO
        $query->with(['adminUser']);

        $employees = $query->latest()->paginate(20); 

        if($employees->count() > 0){
           $total_employee_salary = $employees->getCollection()
            ->whereNotIn('status', ['upcoming', 'exited'])
            ->sum('gross_salary');
        } else {
            $total_employee_salary = 0;
        } 

       

        //$departments = Department::active()->ordered()->pluck('name');
      
        $shiftTimes = ShiftTime::where('status', 1)->where('tenant_id', $tenantId)->orderBy('name', 'asc')->get();

       
    //  ********* PAYROLL SUMMARY - FILTERS KE SAATH *******************
        // ✅ Top par ya function ke andar use karein

        $previousMonthDate = Carbon::now()->subMonth();
        $previousMonth = $previousMonthDate->month;
        $previousYear  = $previousMonthDate->year;

        // ✅ Filters ko pehle hi define karein
        $search     = request('search');
        $department = request('department', $departmentId ?? '');
        $status     = request()->has('status') ? request('status') : ['upcoming', 'active', 'probation', 'notice_period'];

        // ✅ DB::table se aggregate query - Most Reliable Method
        $aggregates = DB::table('payrolls')
            ->join('employees', 'payrolls.employee_id', '=', 'employees.id')
            ->where('payrolls.tenant_id', $tenantId)
            ->where('payrolls.month', $previousMonth)
            ->where('payrolls.year', $previousYear)
            
            // 🔹 Search Filter
            ->when($search, function($q) use ($search) {
                $q->where(function($sub) use ($search) {
                    $sub->where('employees.full_name', 'like', "%{$search}%")
                        ->orWhere('employees.employee_code', 'like', "%{$search}%");
                });
            })
            
            // 🔹 Department Filter
            ->when($department, function($q) use ($department) {
                $depts = array_filter((array) $department);
                if (!empty($depts)) {
                    $q->whereIn('employees.department', $depts);
                }
            })
            
            // 🔹 Status Filter (employees table ka status)
            ->when($status, function($q) use ($status) {
                $statuses = array_filter((array) $status);
                if (!empty($statuses)) {
                    $q->whereIn('employees.status', $statuses);
                }
            })
            
            // ✅ Aggregate Select
            ->selectRaw('
                COUNT(DISTINCT payrolls.id) as employee_count,
                COALESCE(SUM(payrolls.gross_salary), 0) as total_gross,
                COALESCE(SUM(payrolls.net_salary), 0) as total_net
            ')
            ->first(); // ✅ DB::table ke saath first() properly kaam karta hai

        // ✅ Summary Array
        $lastMonthPayrollSummary = [
            'month_name' => $previousMonthDate->format('F Y'),
            'employee_count' => (int)($aggregates->employee_count ?? 0), // ✅ Explicit type cast
            'total_gross_salary' => (float)($aggregates->total_gross ?? 0),
            'total_net_salary' => (float)($aggregates->total_net ?? 0),
        ];
        $modulePermission = PermissionHelper::getModule('employees');
        $tenantSlug = getTenantSlug();
        
        // *********************paryroll data end***********************
        return view('admin.employees.index', compact('employees', 'departments', 'shiftTimes', 'lastMonthPayrollSummary','modulePermission','total_employee_salary', 'tenantSlug'));
    }
    

    public function saveAppraisal(Request $request)
    {
        if (!PermissionHelper::checkPermission('employees', 'add')) {
        abort(403, 'Unauthorized access to employees.');
       }
        $tenantId = getTenantId();
        // $tenantId = 1;
        try {

            $validated = $request->validate([

                'employee_id'       => 'required|exists:employees,id',
                'employee_code'     => 'nullable',
                'updated_by_id'     => 'nullable',
                'updated_by_name'   => 'nullable',
                'updated_date'      => 'nullable',

                'current_salary'    => 'required|numeric',
                'new_salary'        => 'required|numeric',

                'effective_month'   => 'required',
                'status'            => 'required|in:Pending,Approved,Rejected'

            ]);

          

            $validated['effective_date'] =
                $validated['effective_month'] . '-01';

             $validated['tenant_id'] =$tenantId;    

            unset($validated['effective_month']);

            $appraisal = Appraisal::create($validated);

           // *************update gross salary start*********
            $empId = $validated['employee_id'];
            $effectiveMonth = $request->input('effective_month'); // Ya $appraisal->effective_month
            $newSalary = $validated['new_salary'];

            // ✅ Direct Employee model se fetch karo
            $employee = Employee::find($empId);

            if ($employee) {
                // Effective date parse karo
                $effectiveDate = \Carbon\Carbon::parse($effectiveMonth . '-01')->startOfMonth();
                $currentMonthStart = now()->startOfMonth();
                
                // Sirf current ya future month ke liye gross salary update karo
                if ($effectiveDate <= $currentMonthStart) {
                    $oldSalary = $employee->gross_salary;
                    $employee->gross_salary = $newSalary;
                    $employee->save();
                    
                    Log::info('Employee Gross Salary Updated via Appraisal', [
                        'employee_id'    => $empId,
                        'old_salary'     => $oldSalary,
                        'new_salary'     => $newSalary,
                        'effective_month'=> $effectiveMonth,
                    ]);
                }
            }
            // *************update gross salary end**********

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'appraisals',
                'reference_id' => $appraisal->id,
                'action'       => 'add',
               
                'details'      => $appraisal->toArray(),
            ]);
            Log::info('Appraisal Saved Successfully', [
                'appraisal_id'   => $appraisal->id,
                'employee_id'    => $validated['employee_id'],
                'employee_code'  => $validated['employee_code'] ?? null,
                'current_salary' => $validated['current_salary'],
                'new_salary'     => $validated['new_salary'],
                'status'         => $validated['status'],
                'created_by'     => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Appraisal saved successfully!'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {

            Log::warning('Appraisal Validation Failed', [
                'errors'     => $e->errors(),
                'request'    => $request->all(),
                'created_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);

        } catch (\Throwable $e) {

            Log::error('Appraisal Save Failed', [
                'message'    => $e->getMessage(),
                'line'       => $e->getLine(),
                'file'       => $e->getFile(),
                'request'    => $request->all(),
                'created_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to save appraisal',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function destroyAppraisal($id)
    {
        if (!PermissionHelper::checkPermission('employees', 'delete')) {
        abort(403, 'Unauthorized access to employees.');
       }
        try {

            $appraisal = Appraisal::findOrFail($id);

          $oldData = $appraisal->toArray();
            Log::info('Appraisal delete started', [
                'appraisal_id' => $id,
                'employee_id'  => $appraisal->employee_id ?? null,
                'deleted_by'   => auth()->id(),
            ]);

            $appraisal->delete();

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'appraisals',
                'reference_id' => $id,
                'action'       => 'delete',
                'old_details'  => $oldData,
            
            ]);

            Log::info('Appraisal deleted successfully', [
                'appraisal_id' => $id,
                'deleted_by'   => auth()->id(),
            ]);

            return redirect()->back()->with(
                'success',
                'Appraisal deleted successfully!'
            );

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            Log::warning('Appraisal not found for delete', [
                'appraisal_id' => $id,
                'deleted_by'   => auth()->id(),
                'error'        => $e->getMessage(),
            ]);

            return redirect()->back()->with(
                'error',
                'Appraisal not found.'
            );

        } catch (\Throwable $th) {

            Log::error('Failed to delete appraisal', [
                'appraisal_id' => $id,
                'deleted_by'   => auth()->id(),
                'error'        => $th->getMessage(),
                'line'         => $th->getLine(),
                'file'         => $th->getFile(),
            ]);

            return redirect()->back()->with(
                'error',
                'Something went wrong while deleting appraisal.'
            );
        }
    } 

    public function create()
    {
        if (!PermissionHelper::checkPermission('employees', 'add')) {
        abort(403, 'Unauthorized access to employees.');
       }
        $tenantId = getTenantId();
        // $tenantId = 1;
        // $departments = Department::active()->ordered()->pluck('name');
        $departments = Department::active()->ordered()->where('tenant_id', $tenantId)->get(); 
        $roles = Role::orderBy('name')->where('tenant_id', $tenantId)->get(); // add
        $shiftTimes = ShiftTime::where('status', 1)->where('tenant_id', $tenantId)->orderBy('name', 'asc')->get();
        $employees = Employee::whereNull('deleted_at')
            ->select('id', 'full_name', 'department_id')
             ->where('status', '!=', 'exited')
            ->where('tenant_id', $tenantId)
            ->get();

        $tenant= Tenant::where('id',$tenantId)->first();    
        $employeeCode = $this->generateEmployeeCode($tenant);    

        return view('admin.employees.create', compact('departments', 'roles', 'shiftTimes', 'employees','employeeCode'));
    }

    public function generateEmployeeCode($tenant='')
    {
        $prefix = 'CHALO';
        $last = Employee::latest('employee_code')->first();

        if($tenant){
            $tenant= $tenant;
            // $prefix = $tenant->prefix ?? 'CHALO';
            $last = Employee::latest('employee_code')->where('tenant_id',$tenant->id)->first();
        }
        
        if ($tenant) {
            if (!empty($tenant->prefix)) {
                $prefix = strtoupper($tenant->prefix);
            } 
            else {
                $prefix = strtoupper(substr($tenant->name, 0, 4));
            }
        } else {
            $prefix = 'CHALO';
        }
       
        if (!$last || !$last->employee_code) {
            return $prefix . '0001';
        }

        // Extract number
        $number = (int) substr($last->employee_code, -4);
        

        do {
            $number++;
            $newCode = $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);

            // Check if exists
            $exists = Employee::where('employee_code', $newCode)->exists();
            if($tenant){
                $exists = Employee::where('employee_code', $newCode)->where('tenant_id',$tenant->id)->exists();
            }

        } while ($exists); // loop until unique
        return $newCode;
    }


    public function store(Request $request)
    {
        if (!PermissionHelper::checkPermission('employees', 'add')) {
        abort(403, 'Unauthorized access to employees.');
       }
        try {
             $tenantId = getTenantId();
                // $tenantId = 1;

            $validated = $request->validate($this->rules());

            $employeeData = $this->prepareEmployeeData($request, $validated);
            $employeeData['onboarding_token'] = Str::random(32);

            $employeeData['tenant_id'] =$tenantId;   

            $employee = Employee::create($employeeData);


            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'employees',
                'reference_id' => $employee->id,
                'action'       => 'add',
              
                'details'      => $employee->toArray(),
            ]);

            $this->syncCompliance($request, $employee);
            $this->syncDocuments($request, $employee);

            // Send onboarding mail
            if ($request->boolean('send_onboarding_link')) {

                $url = route('onboarding.show', $employee->onboarding_token);

                Mail::to($employee->email)
                    ->send(new OnboardingInvite($employee, $url));

                Log::info('Onboarding email sent successfully', [
                    'employee_id' => $employee->id,
                    'employee_email' => $employee->email,
                ]);
            }

            Log::info('Employee created successfully', [
                'employee_id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'created_by' => auth()->id(),
            ]);

            $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
            return redirect()
                ->route($routePrefix.'.employees.index')
                ->with('success', 'Employee created successfully with ID: ' . $employee->employee_code);

        } catch (\Illuminate\Validation\ValidationException $e) {

            Log::warning('Employee validation failed', [
                'errors' => $e->errors(),
                'request' => $request->all(),
                'created_by' => auth()->id(),
            ]);

            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Throwable $th) {

            Log::error('Employee creation failed', [
                'message' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile(),
                'request' => $request->all(),
                'created_by' => auth()->id(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create employee. ' . $th->getMessage());
        }
    }

    public function show(Employee $employee)
    {
        if (!PermissionHelper::checkPermission('employees', 'view')) {
        abort(403, 'Unauthorized access to employees.');
       }
       
        $tenantId = getTenantId();
        $employee->loadMissing(['compliance', 'documents','appraisals' ,  'shiftTime', 'saleDetails',]);        
        $documents = $employee->documents()->latest()->get();
        $departments = Department::active()->where('tenant_id', $tenantId)->ordered()->pluck('name');
        return view('admin.employees.show', compact('employee', 'documents','departments'));
    }

    public function edit(Employee $employee)
    {
        if (!PermissionHelper::checkPermission('employees', 'edit')) {
        abort(403, 'Unauthorized access to employees.');
       }
        $tenantId = getTenantId();
        // $tenantId = 1;

        $employee->loadMissing(['compliance', 'documents']);
        $departments = Department::active()->ordered()->where('tenant_id', $tenantId)->get();
        $roles = Role::orderBy('name')->where('tenant_id', $tenantId)->get();
        $documents = $employee->documents()->latest()->get();
        $shiftTimes = ShiftTime::where('status', 1)->where('tenant_id', $tenantId)->orderBy('name', 'asc')->get();
        $employees = Employee::whereNull('deleted_at')
           ->where('status', '!=', 'exited')
           ->where('tenant_id', $tenantId)
            ->select('id', 'full_name', 'department_id','status','role_id')
            ->get();
        $saleDetail = EmployeeSaleDetail::where('employees_id', $employee->id) ->where('tenant_id', $tenantId)->first();
        return view('admin.employees.edit', compact('employee', 'roles','departments', 'documents', 'shiftTimes','employees', 'saleDetail'));
    }

    public function update(Request $request, Employee $employee)
    {
     
        if (!PermissionHelper::checkPermission('employees', 'edit')) {
        abort(403, 'Unauthorized access to employees.');
       }
       $tenantId = getTenantId();
        try {
                  $oldData = $employee->toArray();
            $validated = $request->validate($this->rules($employee));
            $employee->update(
                $this->prepareEmployeeData($request, $validated)
            );
              // ================= Sales Target Update =================
        
                if (
                        $request->filled('target') ||
                        $request->filled('sale_for') ||
                        $request->filled('value_amount') ||
                        $request->filled('area_location')
                    ) {

                        EmployeeSaleDetail::updateOrCreate(
                            [
                                'employees_id' => $employee->id,
                                'tenant_id' => $tenantId,
                            ],
                            [
                                'target' => $request->target,
                                'sale_for' => $request->sale_for,
                                'value_amount' => $request->value_amount,
                                'area_location' => $request->area_location,
                            ]
                        );
                    }

        // =======================================================
            $this->syncCompliance($request, $employee);
            $this->syncDocuments($request, $employee);

             $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'employees',
                'reference_id' => $employee->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $employee->toArray() ,
            ]);

            Log::info('Employee Updated Successfully', [
                'employee_id'   => $employee->id,
                'employee_name' => $employee->full_name,
                'updated_by'    => auth()->id(),
                'request_data'  => $request->except([
                    'password',
                    'documents'
                ]),
            ]);

            $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
            // return redirect()
            //     ->route($routePrefix.'.employees.index')
            //     ->with('success', 'Employee updated successfully.');

               if($request->expectsJson()){

                    return response()->json([
                        'success'=>true,
                        'message'=>'Employee updated successfully'
                    ]);

                }

                return redirect()
                ->route($routePrefix.'.employees.index')
                ->with('success','Employee updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {

            Log::warning('Employee Validation Failed', [
                'employee_id' => $employee->id,
                'errors'      => $e->errors(),
                'updated_by'  => auth()->id(),
            ]);

            throw $e;

        } catch (\Throwable $e) {

            Log::error('Employee Update Failed', [
                'employee_id' => $employee->id,
                'message'     => $e->getMessage(),
                'line'        => $e->getLine(),
                'file'        => $e->getFile(),
                'updated_by'  => auth()->id(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update employee. ' . $e->getMessage());
        }
    }

    public function setProbation(Request $request, Employee $employee)
    {
        if (!PermissionHelper::checkPermission('employees', 'edit')) {
            abort(403, 'Unauthorized access to employees.');
        }

        if ($employee->status !== 'upcoming') {
            return response()->json([
                'success' => false,
                'message' => 'Only upcoming employees can be moved to probation.',
            ], 400);
        }

        $validated = $request->validate([
            'join_date' => ['nullable', 'date'],
        ]);

        try {
              $oldData = $employee->toArray();
            $updateData = ['status' => 'probation'];

            if (!empty($validated['join_date'])) {
                $updateData['date_of_joining'] = $validated['join_date'];
            }

            $employee->update($updateData);

                $updatedEmployee = Employee::find($employee->id);

                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'employees',
                    'reference_id' => $employee->id,
                    'action'       => 'set_probation',
                    'old_details'  => $oldData,
                    'details'      => $updatedEmployee ? $updatedEmployee->toArray() : [],
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Employee status changed to probation successfully.',
                'data' => [
                    'id' => $employee->id,
                    'status' => $employee->status,
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('Employee probation update failed', [
                'employee_id' => $employee->id,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'updated_by' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update employee status: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Employee $employee)
    {
        if (!PermissionHelper::checkPermission('employees', 'delete')) {
        abort(403, 'Unauthorized access to employees.');
       }
        $oldData = $employee->toArray();
        $employee->delete();
        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'employees',
            'reference_id' => $employee->id,
            'action'       => 'delete',
            'old_details'  => $oldData,
           
        ]);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    public function sendOnboardingLink(Request $request, Employee $employee)
    {
          if (!PermissionHelper::checkPermission('employees', 'edit')) {
        abort(403, 'Unauthorized access to send onboarding link.');
     }
        if (!$employee->onboarding_token) {
            $employee->update(['onboarding_token' => Str::random(32)]);
        }

        $url = route('onboarding.show', $employee->onboarding_token);

        Mail::to($employee->email)->send(new OnboardingInvite($employee, $url));

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'employees',
            'reference_id' => $employee->id,
            'action'       => 'send_onboarding_link',
            'old_details'  => [],
            'details'      => [
                'employee_name' => $employee->full_name,
                'email'         => $employee->email,
            ],
        ]);

        return back()->with('success', 'Onboarding link sent successfully.');
    }

    public function documents(Employee $employee)
    {
        if (!PermissionHelper::checkPermission('employees', 'view')) {
        abort(403, 'Unauthorized access to employees.');
       }
        $documents = $employee->documents()->latest()->get();
        return view('admin.employees.documents', compact('employee', 'documents'));
    }

    /**
     * AJAX: Upload a single document for an employee
     */
    public function uploadDocument(Request $request, Employee $employee)
    {

        if (!PermissionHelper::checkPermission('employees', 'edit')) {
        abort(403, 'Unauthorized access to upload document.');
        }
        
        $request->validate([
            'document_type' => ['required', 'string', Rule::in(Document::TYPES)],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,gif,webp,bmp,tif,tiff,svg', 'max:10240'],
        ]);

        $uploadedFile = $request->file('file');
        $documentType = $request->input('document_type');

        if (!$uploadedFile->isValid()) {
            return response()->json(['error' => 'Invalid file upload'], 400);
        }
        $tenantId = getTenantId();
        // Get existing document of this type
        // $existingDocument = $employee->documents()->where('type', $documentType)->first();
        $existingDocument = $employee->documents()
            ->where('tenant_id',$tenantId)
            ->where('type',$documentType)
            ->first();

        // Delete old file from S3 if exists
        if ($existingDocument?->file_path) {
            Storage::disk('s3')->delete($existingDocument->file_path);
        }

        // Generate storage path
        $extension = strtolower((string) $uploadedFile->getClientOriginalExtension());
        $baseName = Str::slug(pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME));
        $safeBaseName = $baseName !== '' ? $baseName : 'document';
        $storedPath = "documents/{$employee->id}/" . uniqid('', true) . "_{$safeBaseName}.{$extension}";

        // Upload to S3
        Storage::disk('s3')->put(
            $storedPath,
            file_get_contents($uploadedFile->getRealPath()),
            [
                'visibility' => 'public',
                'ContentType' => $uploadedFile->getClientMimeType() ?: 'application/octet-stream',
            ]
        );
        $tenantId = getTenantId();

        $oldData = $existingDocument ? $existingDocument->toArray() : [];
        // Create or update document record
        $document = Document::updateOrCreate(
            ['employee_id' => $employee->id, 'type' => $documentType,'tenant_id' => $tenantId],
            [
                'file_path' => $storedPath,
                'original_name' => $uploadedFile->getClientOriginalName(),
                'mime_type' => $uploadedFile->getClientMimeType(),
                'file_size' => $uploadedFile->getSize(),
                'status' => Document::STATUS_UPLOADED,
                'verified_at' => null,
                'verified_by' => null,
                'notes' => $existingDocument?->notes,
            ]
        );

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'employees',
            'reference_id' => $employee->id,
            'action'       => 'upload_document',
            'old_details'  => $oldData,
            'details'      => $document->toArray(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Document uploaded successfully',
            'document' => [
                'id' => $document->id,
                'type' => $document->type,
                'original_name' => $document->original_name,
                'file_size' => $document->file_size,
                'status' => $document->status,
                'created_at' => $document->created_at?->format('d M Y, h:i A'),
            ],
        ]);
    }

    /**
     * AJAX: Delete a single document for an employee
     */
    public function deleteDocument(Request $request, Employee $employee, $documentId)
    {
         if (!PermissionHelper::checkPermission('employees', 'delete')) {
            abort(403, 'Unauthorized access to employees.');
        }

        $document = Document::where('employee_id', $employee->id)->findOrFail($documentId);

        // Delete file from S3
        if ($document->file_path) {
            Storage::disk('s3')->delete($document->file_path);
        }

        $oldData = $document->toArray();

        $document->delete();


        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'employees',
            'reference_id' => $employee->id,
            'action'       => 'delete_document',
            'old_details'  => $oldData,
        
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Document deleted successfully',
        ]);
    }

    /**
     * Download/View document file from AWS S3
     */
    public function downloadDocument($documentId)
    {
           if (!PermissionHelper::checkPermission('employees', 'view')) {
        abort(403, 'Unauthorized access to download document.');}
        $document = Document::findOrFail($documentId);

        // Get S3 disk
        $s3 = Storage::disk('s3');
         try {
            $temporaryUrl = $s3->temporaryUrl(
                $document->file_path,
                now()->addMinutes(30)
            );

            return redirect()->away($temporaryUrl);

        } catch (\Exception $e) {
            return back()->with('error', 'Unable to access file.');
        }
    }

    /**
     * Update document verification status
     */
    public function updateDocumentStatus(Request $request, $documentId)
    {
         if (!PermissionHelper::checkPermission('employees', 'edit')) {
        abort(403, 'Unauthorized access to employees.');
       }
        try {

            $validated = $request->validate([
                'status' => 'required|in:uploaded,verified,rejected',
                'rejection_reason' => 'required_if:status,rejected|nullable|string|max:500',
            ]);

            $document = Document::findOrFail($documentId);

            $updateData = [
                'status' => $validated['status'],
            ];

            if ($validated['status'] === 'verified') {

                $updateData['verified_at'] = now();
                $updateData['verified_by'] = auth()->id();
                $updateData['rejection_reason'] = null;
                $updateData['rejected_at'] = null;
                $updateData['rejected_by'] = null;

            } elseif ($validated['status'] === 'rejected') {

                $updateData['rejection_reason'] = $validated['rejection_reason'];
                $updateData['rejected_at'] = now();
                $updateData['rejected_by'] = auth()->id();
                $updateData['verified_at'] = null;
                $updateData['verified_by'] = null;
                $updateData['resubmitted_at'] = null;

            } else {

                // Reset to uploaded status
                $updateData['verified_at'] = null;
                $updateData['verified_by'] = null;
                $updateData['rejection_reason'] = null;
                $updateData['rejected_at'] = null;
                $updateData['rejected_by'] = null;
            }

            $oldData = $document->toArray();
            Document::where('employee_id', $document->employee_id)
                ->where('type', $document->type)
                ->update($updateData);


            $updatedDocument = Document::find($document->id);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'employees',
                'reference_id' => $document->employee_id,
                'action'       => 'update_document_status',
                'old_details'  => $oldData,
                'details'      => $updatedDocument ? $updatedDocument->toArray() : [],
            ]);

            $statusMessages = [
                'verified' => 'Document verified successfully',
                'rejected' => 'Document marked as rejected',
                'uploaded' => 'Document status reset to pending review',
            ];

            Log::info('Document status updated successfully', [
                'document_id' => $document->id,
                'employee_id' => $document->employee_id,
                'status' => $validated['status'],
                'updated_by' => auth()->id(),
            ]);

            return back()->with(
                'success',
                $statusMessages[$validated['status']] ?? 'Status updated successfully'
            );

        } catch (\Illuminate\Validation\ValidationException $e) {

            Log::warning('Document status validation failed', [
                'errors' => $e->errors(),
                'request' => $request->all(),
                'document_id' => $documentId,
                'user_id' => auth()->id(),
            ]);

            return back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Throwable $th) {

            Log::error('Failed to update document status', [
                'message' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile(),
                'document_id' => $documentId,
                'request' => $request->all(),
                'user_id' => auth()->id(),
            ]);

            return back()->with(
                'error',
                'Something went wrong while updating document status.'
            );
        }
    }

    private function rules(?Employee $employee = null): array
    {
        $emailRule = Rule::unique('employees', 'email');
        $codeRule = Rule::unique('employees', 'employee_code');

        if ($employee) {
            $emailRule->ignore($employee->id);
            $codeRule->ignore($employee->id);
        }

        return [
            'employee_code' => ['nullable', 'string', 'max:255', $codeRule],
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::in(['Male', 'Female', 'Non-Binary', 'Prefer not to say'])],
            'category' => ['nullable', 'string', 'max:255'],
            'blood_group' => ['nullable', 'string', 'max:50'],
            // 'phone' => ['required', 'string', 'max:20'],
            'phone' => ['required', 'digits:10'],
            'email' => ['required', 'email', 'max:255', $emailRule],
            'ip_address' => ['nullable', 'string', 'max:45'],
            'device' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'current_address' => ['nullable', 'string'],
            'current_city' => ['nullable', 'string', 'max:255'],
            'current_state' => ['nullable', 'string', 'max:255'],
            'current_zip' => ['nullable', 'string', 'max:10'],
            'current_country' => ['nullable', 'string', 'max:60'],
            'permanent_address' => ['nullable', 'string'],
            'permanent_city' => ['nullable', 'string', 'max:255'],
            'permanent_state' => ['nullable', 'string', 'max:255'],
            'permanent_zip' => ['nullable', 'string', 'max:10'],
            'permanent_country' => ['nullable', 'string', 'max:60'],
            'aadhaar_number' => ['nullable', 'string', 'max:20'],
            'pan_number' => ['nullable', 'string', 'max:12'],
            'passport_number' => ['nullable', 'string', 'max:255'],
            'driving_license_number' => ['nullable', 'string', 'max:255'],
            'aadhar_document' => ['nullable', 'string'],
            'pan_document' => ['nullable', 'string'],
            'passport_document' => ['nullable', 'string'],
            'driving_license_document' => ['nullable', 'string'],
            'degree_certificate' => ['nullable', 'string'],
            'work_permit' => ['nullable', 'string'],
            'profile_image' => ['nullable', 'string'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'account_holder' => ['nullable', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:25'],
            'ifsc_code' => ['nullable', 'string', 'max:15'],
            'nominee_name' => ['nullable', 'string', 'max:255'],
            'nominee_relation' => ['nullable', 'string', 'max:255'],
            'emergency_name' => ['nullable', 'string', 'max:255'],
            'emergency_phone' => ['nullable', 'string', 'max:20'],
            'shift_time_id' => ['nullable'],
            'emergency_relation' => ['nullable', 'string', 'max:255'],
            //  'position' => ['required', 'string', 'max:255'],
            //  'department' => ['required', 'string', 'max:255'],
            'role_id' => ['required', 'exists:roles,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'employment_type' => ['required', Rule::in(['Full-Time', 'Part-Time', 'Contractual', 'Intern', 'Probation'])],
            'date_of_joining' => ['required', 'date'],
            'reporting_manager_id' => ['nullable', 'exists:employees,id'],
            'reporting_manager' => ['nullable', 'string', 'max:255'],
            'gross_salary' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['active', 'probation', 'notice_period', 'exited','upcoming'])],
            'is_fresher' => ['nullable', 'boolean'],
            'last_employer' => ['nullable', 'string', 'max:255'],
            'last_job_title' => ['nullable', 'string', 'max:255'],
            'previous_employer_address' => ['nullable', 'string'],
            'emp_start_date' => ['nullable', 'date'],
            'emp_end_date' => ['nullable', 'date', 'after_or_equal:emp_start_date'],
            'responsibilities' => ['nullable', 'string'],
            'reason_for_leaving' => ['nullable', 'string'],
            'education_details' => ['nullable', 'string'],
            'joining_form_declared' => ['nullable', 'boolean'],
            'employment_history_ack' => ['nullable', 'boolean'],
            'government_id_ack' => ['nullable', 'boolean'],
            'bank_details_ack' => ['nullable', 'boolean'],
            'nominee_emergency_ack' => ['nullable', 'boolean'],
            'current_step' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
            'onboarding_completed_at' => ['nullable', 'date'],
            'probation_end_date' => ['nullable', 'date'],
            'confirmed_at' => ['nullable', 'date'],
            'send_onboarding_link' => ['nullable', 'boolean'],
            'compliance' => ['nullable', 'array'],
            'compliance.nda_signed' => ['nullable', 'boolean'],
            'compliance.tnc_signed' => ['nullable', 'boolean'],
            'compliance.rule_book_signed' => ['nullable', 'boolean'],
            'compliance.travel_policy_signed' => ['nullable', 'boolean'],
            'compliance.posh_completed' => ['nullable', 'boolean'],
            'compliance.police_verification' => ['nullable', 'boolean'],
            'compliance.bg_check_status' => ['nullable', Rule::in(['pending', 'in_progress', 'clear', 'adverse'])],
            'compliance.bg_check_notes' => ['nullable', 'string'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,gif,webp,bmp,tif,tiff,svg', 'max:10240'],
        
            'pf_number'   => ['nullable', 'string', 'max:50'],
            'uan_number'  => ['nullable', 'string', 'max:50'],
            'esic_number' => ['nullable', 'string', 'max:50'],
        
        ];
    }

    private function prepareEmployeeData(Request $request, array $validated): array
    {
        // ✅ NEW: Role mapping
        if ($request->role_id) {
            $role = Role::find($request->role_id);
            if ($role) {
                $validated['role_id'] = $role->id;
                $validated['position'] = $role->name;
            }
        }

        if ($request->reporting_manager_id) {
            $manager = Employee::find($request->reporting_manager_id);
            if ($manager) {
                $validated['reporting_manager_id'] = $manager->id;
                $validated['reporting_manager'] = $manager->full_name;
            }
        }
        // ✅ NEW: Department mapping
        if ($request->department_id) {
            $department = Department::find($request->department_id);
            if ($department) {
                $validated['department_id'] = $department->id;
                $validated['department'] = $department->name;
            }
        }
        $booleanFields = [
            'is_fresher',
            'joining_form_declared',
            'employment_history_ack',
            'government_id_ack',
            'bank_details_ack',
            'nominee_emergency_ack',
        ];

        foreach ($booleanFields as $field) {
            $validated[$field] = $request->boolean($field);
        }

        unset($validated['send_onboarding_link'], $validated['compliance'], $validated['documents']);

        foreach ($validated as $key => $value) {
            if ($value === '') {
                $validated[$key] = null;
            }
        }

        if (!$validated['current_country']) {
            $validated['current_country'] = 'India';
        }

        if (!$validated['permanent_country']) {
            $validated['permanent_country'] = 'India';
        }

        return $validated;
    }

    private function syncCompliance(Request $request, Employee $employee): void
    {
        try {
            $employee->loadMissing('compliance');
            $tenantId = getTenantId();
                // $tenantId = 1;

            $compliance = $employee->compliance ?? new Compliance([
                'employee_id' => $employee->id,
                 'tenant_id'   => $tenantId
            ]);
            

            $input = $request->input('compliance', []);

            $timestampMap = [
                'nda_signed' => 'nda_signed_at',
                'tnc_signed' => 'tnc_signed_at',
                'rule_book_signed' => 'rule_book_signed_at',
                'travel_policy_signed' => 'travel_policy_signed_at',
                'posh_completed' => 'posh_completed_at',
                'police_verification' => 'police_verification_at',
            ];

            foreach ($timestampMap as $field => $timestampField) {

                $checked = (bool) data_get($input, $field, false);

                $compliance->{$field} = $checked;

                $compliance->{$timestampField} = $checked
                    ? ($compliance->{$timestampField} ?? now())
                    : null;
            }

            $currentStatus = $compliance->getAttributes()['bg_check_status'] ?? 'pending';

            $compliance->bg_check_status = data_get(
                $input,
                'bg_check_status',
                $currentStatus
            ) ?: 'pending';

            $compliance->bg_check_notes = data_get(
                $input,
                'bg_check_notes'
            ) ?: null;

            $compliance->save();

            \Log::info('Employee compliance synced successfully', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->full_name,
            ]);

        } catch (\Throwable $th) {

            \Log::error('Failed to sync employee compliance', [
                'employee_id' => $employee->id ?? null,
                'employee_name' => $employee->full_name ?? null,
                'error' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile(),
            ]);

            throw $th;
        }
    }

    private function syncDocuments(Request $request, Employee $employee): void
    {
        $tenantId = getTenantId();

        // $existingDocuments = $employee->documents()->get()->keyBy('type');

        $existingDocuments = $employee->documents()
        ->where('tenant_id', $tenantId)
        ->get()
        ->keyBy('type');

        foreach (Document::TYPES as $type) {
            $existing = $existingDocuments->get($type);

            if (!$request->hasFile("documents.$type")) {
                continue;
            }

            $uploadedFile = $request->file("documents.$type");

            if (!$uploadedFile->isValid()) {
                continue;
            }

            if ($existing?->file_path) {
                Storage::disk('s3')->delete($existing->file_path);
            }

            $extension = strtolower((string) $uploadedFile->getClientOriginalExtension());
            $baseName = Str::slug(pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME));
            $safeBaseName = $baseName !== '' ? $baseName : 'document';
            $storedPath = "documents/{$employee->id}/" . uniqid('', true) . "_{$safeBaseName}.{$extension}";

            Storage::disk('s3')->put(
                $storedPath,
                file_get_contents($uploadedFile->getRealPath()),
                [
                    'visibility' => 'public',
                    'ContentType' => $uploadedFile->getClientMimeType() ?: 'application/octet-stream',
                ]
            );
             $tenantId = getTenantId();
            //  $tenantId = 1;


            Document::updateOrCreate(
                ['employee_id' => $employee->id, 'tenant_id' => $tenantId, 'type' => $type],
                [
                    'file_path' => $storedPath,
                   
                    'original_name' => $uploadedFile->getClientOriginalName(),
                    'mime_type' => $uploadedFile->getClientMimeType(),
                    'file_size' => $uploadedFile->getSize(),
                    'status' => Document::STATUS_UPLOADED,
                    'verified_at' => null,
                    'verified_by' => null,
                    'notes' => $existing?->notes,
                ]
            );
        }
    }

    private function setDropdown($sheet, $cell, $options)
    {
        $validation = $sheet->getCell($cell)->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowDropDown(true);
        $validation->setFormula1($options);
    }

    private function formatDate($value)
    {
        if (empty($value)) {
            return null;
        }

        try {
            //  Excel numeric date (VERY IMPORTANT)
            if (is_numeric($value)) {
                return Date::excelToDateTimeObject($value)->format('Y-m-d');
            }

            //  Normal date string
            return \Carbon\Carbon::parse($value)->format('Y-m-d');

        } catch (\Exception $e) {
            return null;
        }
    }

    public function downloadEmployeeSample()
    {
       if (!PermissionHelper::checkPermission('employees', 'export')) {
        abort(403, 'Unauthorized access to export employees.');
     }
        try {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            //GET DATA FROM DB
            $tenantId = getTenantId();
            $roles = Role::where('tenant_id', $tenantId)->pluck('name')->toArray();
            $departments = Department::where('tenant_id', $tenantId)->pluck('name')->toArray();
            $employees = Employee::where('tenant_id', $tenantId)->get();
            //  Dropdown strings
            $roleDropdown = '"' . implode(',', $roles) . '"';
            $departmentDropdown = '"' . implode(',', $departments) . '"';

            $employmentDropdown = '"Full-Time,Part-Time,Contractual,Intern,Probation"';
            $statusDropdown = '"active,probation,notice_period,exited"';
            $genderDropdown = '"Male,Female,Non-Binary,Prefer not to say"';
            $bloodDropdown = '"A+,A-,B+,B-,O+,O-,AB+,AB-"' ;
            //  HEADER
            $headers = [
                'ID', 'Employee Code','Full Name','Personal Email','Mobile Number',
                'Date of Joining','Date of Birth','Designation','Department',
                'Employment Type','Gross Salary','Status','Reporting Manager',
                'Probation End Date','Confirmed At','Gender','Category',
                'Blood Group','Current Address','Current City','Current State',
                'Current ZIP','Current Country','Permanent Address','Permanent City',
                'Permanent State','Permanent ZIP','Permanent Country',
                'Aadhaar Number','PAN Number','Passport Number','Driving License Number',
                'Bank Name','Account Holder','Account Number','IFSC Code',
                'Nominee Name','Nominee Relation','Emergency Contact Name',
                'Emergency Contact Phone','Emergency Contact Relation'
            ];

            $sheet->fromArray($headers, null, 'A1');
            //  FILL EMPLOYEE DATA
            $row = 2;
            foreach ($employees as $emp) {

                $role = Role::where('id', $emp->role_id)->first();
             
                $sheet->setCellValue("A$row", $emp->id);             //  ID (hidden)
                $sheet->setCellValue("B$row", $emp->employee_code);
                $sheet->setCellValue("C$row", $emp->full_name);
                $sheet->setCellValue("D$row", $emp->email);
                $sheet->setCellValue("E$row", $emp->phone);

                $sheet->setCellValue("F$row", $emp->date_of_joining);
                $sheet->setCellValue("G$row", $emp->date_of_birth);
                $sheet->setCellValue("H$row", $role->name ?? '');
                $sheet->setCellValue("I$row", $emp->department);
                $sheet->setCellValue("J$row", $emp->employment_type);
                $sheet->setCellValue("K$row", $emp->gross_salary);
                $sheet->setCellValue("L$row", $emp->status);

                $sheet->setCellValue("M$row", $emp->reporting_manager);
                $sheet->setCellValue("N$row", $emp->probation_end_date);
                $sheet->setCellValue("O$row", $emp->confirmed_at);
                $sheet->setCellValue("P$row", $emp->gender);
                $sheet->setCellValue("Q$row", $emp->category);
                $sheet->setCellValue("R$row", $emp->blood_group);

                $sheet->setCellValue("S$row", $emp->current_address);
                $sheet->setCellValue("T$row", $emp->current_city);
                $sheet->setCellValue("U$row", $emp->current_state);
                $sheet->setCellValue("V$row", $emp->current_zip);
                $sheet->setCellValue("W$row", $emp->current_country);

                $sheet->setCellValue("X$row", $emp->permanent_address);
                $sheet->setCellValue("Y$row", $emp->permanent_city);
                $sheet->setCellValue("Z$row", $emp->permanent_state);
                $sheet->setCellValue("AA$row", $emp->permanent_zip);
                $sheet->setCellValue("AB$row", $emp->permanent_country);

                $sheet->setCellValue("AC$row", $emp->aadhaar_number);
                $sheet->setCellValue("AD$row", $emp->pan_number);
                $sheet->setCellValue("AE$row", $emp->passport_number);
                $sheet->setCellValue("AF$row", $emp->driving_license_number);

                $sheet->setCellValue("AG$row", $emp->bank_name);
                $sheet->setCellValue("AH$row", $emp->account_holder);
                $sheet->setCellValue("AI$row", $emp->account_number);
                $sheet->setCellValue("AJ$row", $emp->ifsc_code);

                $sheet->setCellValue("AK$row", $emp->nominee_name);
                $sheet->setCellValue("AL$row", $emp->nominee_relation);

                $sheet->setCellValue("AM$row", $emp->emergency_name);
                $sheet->setCellValue("AN$row", $emp->emergency_phone);
                $sheet->setCellValue("AO$row", $emp->emergency_relation);
                $row++;
            }
            //  APPLY DROPDOWN (2–500 rows)
            for ($i = 2; $i <= 500; $i++) {
                    $this->setDropdown($sheet, "H$i", $roleDropdown);
                    $this->setDropdown($sheet, "I$i", $departmentDropdown);
                    $this->setDropdown($sheet, "J$i", $employmentDropdown);
                    $this->setDropdown($sheet, "L$i", $statusDropdown);
                    $this->setDropdown($sheet, "P$i", $genderDropdown);
                    $this->setDropdown($sheet, "R$i", $bloodDropdown);
            }
            //  HIDE ID COLUMN (A)
            $sheet->getColumnDimension('A')->setVisible(false);

            return response()->streamDownload(function () use ($spreadsheet) {
                (new Xlsx($spreadsheet))->save('php://output');
            }, "employee_sample.xlsx");

        } catch (\Exception $e) {
            return back()->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }


    public function importEmployeeExcel(Request $request)
    {
         if (!PermissionHelper::checkPermission('employees', 'import')) {
        abort(403, 'Unauthorized access to employees.');
       }
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);
        try {
            $rows = Excel::toCollection(null, $request->file('file'))[0];
            $errors = [];
            $logs = [];
            foreach ($rows as $key => $row) {
                $row = array_values($row->toArray());
                if ($key === 0) continue; // skip header
                if (empty($row[0])) continue; // ID required
                try {


                    $tenantId = getTenantId();
                    //  FIND EMPLOYEE BY ID (hidden column)
                    $employee = Employee::find($row[0]);
                    if (!$employee) {
                        throw new \Exception("Employee not found with ID: " . $row[0]);
                    }
                    //  ROLE & DEPARTMENT
                    $role = Role::where('name', trim($row[7]))->where('tenant_id', $tenantId)->first();
                    $department = Department::where('name', trim($row[8]))->where('tenant_id', $tenantId)->first();

                    if (!$role) throw new \Exception("Invalid Role: " . $row[7]);
                    if (!$department) throw new \Exception("Invalid Department: " . $row[8]);
                    
                    $joiningDate  = $this->formatDate($row[5]);
                    $dob          = $this->formatDate($row[6]);
                    $probationEnd = $this->formatDate($row[13]);
                    //$confirmedAt  = $this->formatDate($row[14]);
                    $confirmedAt = null;
                    if (!empty($row[14])) {
                        if (is_numeric($row[14])) {
                            // Excel serial date-time handle
                            $confirmedAt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row[14])
                                ->format('Y-m-d H:i:s');
                        } else {
                            // Normal string datetime
                            $confirmedAt = \Carbon\Carbon::parse($row[14])->format('Y-m-d H:i:s');
                        }
                    }
                    $oldData = $employee->toArray();
                    // UPDATE ALL FIELDS
                    $employee->update([

                        'employee_code' => $row[1],
                        'full_name' => $row[2],
                        'email' => $row[3],
                        'phone' => $row[4],

                        'date_of_joining' => $joiningDate,
                        'date_of_birth' => $dob,

                        'role_id' => $role->id,
                        'position' => $role->name,

                        'department_id' => $department->id,
                        'department' => $department->name,

                        'employment_type' => $row[9],
                        'gross_salary' => $row[10],
                        'status' => strtolower($row[11]),

                        'reporting_manager' => $row[12],
                        'probation_end_date' => $probationEnd,
                        'confirmed_at' => $confirmedAt,

                        'gender' => $row[15],
                        'category' => $row[16],
                        'blood_group' => $row[17],

                        'current_address' => $row[18],
                        'current_city' => $row[19],
                        'current_state' => $row[20],
                        'current_zip' => $row[21],
                        'current_country' => $row[22],

                        'permanent_address' => $row[23],
                        'permanent_city' => $row[24],
                        'permanent_state' => $row[25],
                        'permanent_zip' => $row[26],
                        'permanent_country' => $row[27],

                        'aadhaar_number' => (string)$row[28],
                        'pan_number' => (string)$row[29],
                        'passport_number' => $row[30],
                        'driving_license_number' => $row[31],

                        'bank_name' => $row[32],
                        'account_holder' => $row[33],
                        'account_number' => (string)$row[34],
                        'ifsc_code' => $row[35],

                        'nominee_name' => $row[36],
                        'nominee_relation' => $row[37],

                        'emergency_name' => $row[38],
                        'emergency_phone' => (string)$row[39],
                        'emergency_relation' => $row[40],
                    ]);

                      $newData = $employee->fresh()->toArray();

                            // ✅ ONLY CHANGED DATA
                    $changes = array_diff_assoc($newData, $oldData);

                    if (!empty($changes)) {

                        $oldChanges = array_intersect_key($oldData, $changes);

                        EmployeeLog::create([
                            'tenant_id' => $tenantId,
                            'employee_id' => $employee->id,
                            'updated_by' => Auth::id(),
                            'updated_by_type' => 'Admin', // change if needed
                            'old_data' => json_encode($oldChanges),
                            'new_data' => json_encode($changes),
                        ]);
                    }


                    $this->actionTrailRepository->storeActionTrail([
                        'table_name'   => 'employees',
                        'reference_id' => $employee->id,
                        'action'       => 'import_employee',
                        'old_details'  => $oldData,
                        'details'      => $newData,
                    ]);

                    //  LOG SUCCESS
                    $logs[] = "Row " . ($key + 1) . ": Updated Employee ID " . $row[0];

                } catch (\Exception $e) {

                    $errors[] = "Row " . ($key + 1) . ": " . $e->getMessage();
                    $logs[] = "Row " . ($key + 1) . ": FAILED - " . $e->getMessage();
                }
            }

            //  STORE LOG FILE
            Log::channel('daily')->info("EMPLOYEE IMPORT LOG", $logs);

            if (!empty($errors)) {
                return back()->with('error', implode('<br>', $errors));
            }

            return back()->with('success', 'Employee Excel Updated Successfully ');

        } catch (\Exception $e) {
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

 

   
     private function getOfferLetterData(Employee $employee, $isPdf = false)
    {
            $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();

            $setting = TenantSetting::where('tenant_id', getTenantId())->first();

            $template = $setting->offer_letter ?? null;
          

            $ownerName = '';

            if ($tenant && $tenant->user_id) {
                $owner = \App\Models\AdminUser::find($tenant->user_id);
                $ownerName = $owner->name ?? '';
            }
            $hrDepartment = Department::whereRaw('LOWER(code) = ?', ['hr'])->first();

            $hrManagerName = '';

            if ($hrDepartment) {
                $hrEmployee = Employee::where('department_id', $hrDepartment->id)->first();
                $hrManagerName = $hrEmployee->full_name ?? '';
            }
 
            $companyLogo = '';

            if ($tenant && $tenant->dark_logo) {
                try {
                    $image = file_get_contents(Storage::disk('s3')->url($tenant->dark_logo));

                    $companyLogo = 'data:image/webp;base64,' . base64_encode($image);
                } catch (\Exception $e) {
                    $companyLogo = '';
                }
            }

            $saleDetail = EmployeeSaleDetail::where('employees_id', $employee->id)
            ->where('tenant_id', getTenantId())
            ->first();

            /* $saleDetails = EmployeeSaleDetail::where('employee_id', $employee->id)
            ->where('tenant_id', getTenantId())
            ->get();

            $targetRows = '';

            foreach ($saleDetails as $detail) {
                $targetRows .= '
                <tr>
                    <td>'.e($detail->target).'</td>
                    <td>'.e($detail->sale_for).'</td>
                    <td>'.e($detail->value_amount).'</td>
                </tr>';
            }*/

            $variables = [

                '<<TENANT_NAME>>' => getTenantName(),

                '<<EMPLOYEE_NAME>>' => $employee->full_name ?? '',
                '<<DESIGNATION>>' => $employee->position ?? '',
                '<<DEPARTMENT>>' => $employee->department ?? '',

                '<<JOINING_DATE>>' => $employee->date_of_joining
                    ? \Carbon\Carbon::parse($employee->date_of_joining)->format('d F Y')
                    : '',

                '<<GROSS_SALARY>>' => $employee->gross_salary ?? '',

                '<<CURRENT_ADDRESS>>' => $employee->current_address ?? '',
                '<<CURRENT_CITY>>' => $employee->current_city ?? '',
                '<<PINCODE>>' => $employee->current_zip ?? '',
                '<<PHONE>>' => $employee->phone ?? '',

                '<<REPORTING_MANAGER>>' => $employee->reporting_manager ?? '',

                '<<OFFER_DEADLINE>>' => $employee->offer_deadline
                    ? \Carbon\Carbon::parse($employee->offer_deadline)->format('d F Y')
                    : '',

                '<<ANNUAL_GROSS_SALARY>>' => number_format(($employee->gross_salary ?? 0) * 12),

                '<<COMPANY_ADDRESS>>' => $tenant->address ?? '',
                '<<COMPANY_EMAIL>>' => $tenant->email ?? '',
                '<<COMPANY_PHONE>>' => $tenant->phone ?? '',

                '<<COMPANY_LOGO>>' => $companyLogo
                    ? '<img src="' . $companyLogo . '" style="max-height:42px;">'
                    : '',

                '<<COMPANY_PINCODE>>' => $tenant->pincode ?? '',
                '<<GST>>' => $tenant->gstin ?? '',
                '<<COMPANY_STATE>>' => $tenant->state ?? '',
                '<<COMPANY_CITY>>' => $tenant->city ?? '',

                '<<HR_NAME>>' => $hrManagerName,
                '<<OWNER_NAME>>' => $ownerName,

                
              '<<TARGET>>' => $saleDetail->target ?? '',
            '<<TARGET_FOR>>' => $saleDetail->sale_for ?? '',
            '<<TARGET_VALUE>>' => $saleDetail->value_amount ?? '',
            '<<SALE_LOCATION>>' => $saleDetail->area_location ?? '',

            // '<<TARGET_ROWS>>' => $targetRows,


                '<<SAVE_DEADLINE_URL>>' => route('admin.employees.saveDeadline', $employee->id),

                '<<CSRF_TOKEN>>' => csrf_token(),

                '<<PRINT_BUTTON>>' => $isPdf
                    ? ''
                    : (
                        \App\Helpers\PermissionHelper::checkPermission('employees', 'export')
                            ? '<button class="btn-print" onclick="window.print()">🖨 Print / Save PDF</button>'
                            : ''
                    ),
            ];

            $offerLetter = null;

            if (!empty($template)) {

                $offerLetter = str_replace(
                    array_keys($variables),
                    array_values($variables),
                    $template
                );

                $colourTheme = view('layouts.colour_theme')->render();

                $offerLetter = str_replace(
                    '</head>',
                    $colourTheme . '</head>',
                    $offerLetter
                );

                if (!$isPdf) {

                    $toolbar = view('admin.components.offer-letter-toolbar', [
                        'employee' => $employee,
                    ])->render();

                    $offerLetter = str_replace(
                        '<body>',
                        '<body>' . $toolbar,
                        $offerLetter
                    );

       
                }
            }

            return compact(
                'employee',
                'tenant',
                'companyLogo',
                'hrManagerName',
                'offerLetter',
                 'ownerName'
            );
    }

     public function offerLetter($id)
    {
        if (!PermissionHelper::checkPermission('employees', 'view')) {
            abort(403, 'Unauthorized access to employees.');
        }

        $employee = Employee::findOrFail($id);

        $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();

        $setting = TenantSetting::where('tenant_id', getTenantId())->first();



        // $template = $setting->offer_letter;
        $template = $setting->offer_letter ?? null;

   

       $hrDepartment = Department::whereRaw('LOWER(code) = ?', ['hr'])->where('tenant_id', getTenantId())->first();

        $hrManagerName = '';

        if ($hrDepartment) {
            $hrEmployee = Employee::where('department_id', $hrDepartment->id)->where('tenant_id', getTenantId())->where('status', '!=', 'exited')->first();
            $hrManagerName = $hrEmployee->full_name ?? '';
        }


        $ownerName = '';

        if ($tenant && $tenant->user_id) {
            $owner = \App\Models\AdminUser::find($tenant->user_id);
            $ownerName = $owner->name ?? '';
        }

        $companyLogo = '';

        if ($tenant && $tenant->dark_logo) {
            try {
                $image = file_get_contents(Storage::disk('s3')->url($tenant->dark_logo));

                $companyLogo = 'data:image/webp;base64,' . base64_encode($image);
            } catch (\Exception $e) {
                $companyLogo = '';
            }
        }

        $saleDetail = EmployeeSaleDetail::where('employees_id', $employee->id)
            ->where('tenant_id', getTenantId())
            ->first();

         

        /*    $saleDetails = EmployeeSaleDetail::where('employee_id', $employee->id)
            ->where('tenant_id', getTenantId())
            ->get();

        $targetRows = '';

        foreach ($saleDetails as $detail) {
            $targetRows .= '
            <tr>
                <td>'.e($detail->sale_for).'</td>
                <td>'.e($detail->area_location).'</td>
                <td>'.e($detail->value_amount).'</td>
            </tr>';
        }*/
        
        $variables = [
            '<<TENANT_NAME>>'           => getTenantName(),
        
            '<<EMPLOYEE_NAME>>'         => $employee->full_name ?? '',
            '<<DESIGNATION>>'           => $employee->position ?? '',
            '<<DEPARTMENT>>'            => $employee->department ?? '',

            '<<JOINING_DATE>>'          => $employee->date_of_joining
                                            ? \Carbon\Carbon::parse($employee->date_of_joining)->format('d F Y')
                                            : '',

            '<<GROSS_SALARY>>'          => $employee->gross_salary ?? '',

            '<<CURRENT_ADDRESS>>'       => $employee->current_address ?? '',
            '<<CURRENT_CITY>>'          => $employee->current_city ?? '',
        
             '<<PINCODE>>'              =>  $employee->current_zip ?? '',
             '<<PHONE>>'                => $employee->phone ?? '',

            '<<REPORTING_MANAGER>>'     => $employee->reporting_manager ?? '',

            '<<OFFER_DEADLINE>>'        => $employee->offer_deadline
                                            ? \Carbon\Carbon::parse($employee->offer_deadline)->format('d F Y')
                                            : '',

            '<<ANNUAL_GROSS_SALARY>>' => number_format($employee->gross_salary * 12),
                                            

            '<<COMPANY_ADDRESS>>'       => $tenant->address ?? '',
            '<<COMPANY_EMAIL>>'         => $tenant->email ?? '',
            '<<COMPANY_PHONE>>'         => $tenant->phone ?? '',

          
            // '<<COMPANY_LOGO>>' =>      ($tenant && $tenant->dark_logo)
            //                             ? '<img src="'.Storage::disk('s3')->url($tenant->dark_logo).'" style="height:30px;width:auto;" alt="Logo">'
            //                             : '',

            '<<COMPANY_LOGO>>' => $companyLogo
                                    ? '<img src="'.$companyLogo.'" style="max-height:42px;">'
                                    : '',    
            
             
            // '<<OFFER_DEADLINE_VALUE>>' => $employee->offer_deadline ?? '',
           
            '<<COMPANY_PINCODE>>'          =>  $tenant->pincode ?? '',
             '<<GST>>'          =>  $tenant->gstin ?? '',
            '<<COMPANY_STATE>>'              => $tenant->state ?? '',
            '<<COMPANY_CITY>>'              => $tenant->city ?? '',

            '<<HR_NAME>>' => $hrManagerName,
            '<<OWNER_NAME>>' => $ownerName,

              '<<TARGET>>' => $saleDetail->target ?? '',
            '<<TARGET_FOR>>' => $saleDetail->sale_for ?? '',
            '<<TARGET_VALUE>>' => $saleDetail->value_amount ?? '',
            '<<SALE_LOCATION>>' => $saleDetail->area_location ?? '',

            // '<<TARGET_ROWS>>' => $targetRows,

            '<<SAVE_DEADLINE_URL>>' => route('admin.employees.saveDeadline', $employee->id),

            '<<CSRF_TOKEN>>' => csrf_token(),                                                             
            '<<PRINT_BUTTON>>' =>\App\Helpers\PermissionHelper::checkPermission('employees', 'export')
                                        ? '<button class="btn-print" onclick="window.print()">🖨 Print / Save PDF</button>'
                                        : '',       
            
        ];

    

        if (!empty($template)) {

       // Template wala flow
        $offerLetter = str_replace(
            array_keys($variables),
            array_values($variables),
            $template
        );


        // CSS/theme sabse pehle inject karo
        $colourTheme = view('layouts.colour_theme')->render();

        $offerLetter = str_replace(
            '</head>',
            $colourTheme . '</head>',
            $offerLetter
        );


        // Toolbar body ke andar start me add karo
        $toolbar = view('admin.components.offer-letter-toolbar', [
            'employee' => $employee,
        ])->render();


        // body ke baad toolbar inject karo
        /*$offerLetter = str_replace(
            '<body>',
            '<body>'.$toolbar,
            $offerLetter
        );*/

        $offerLetter = preg_replace(
            '/<body\b([^>]*)>/i',
            '<body$1>'.$toolbar,
            $offerLetter,
            1
        );


        return view('admin.employees.offer-latter', compact(
            'employee',
            'offerLetter',  'companyLogo', 'hrManagerName', 'ownerName'
        ));
        } else {

            // Old offer letter blade show hoga
            return view('admin.employees.offer-latter', compact(
                'employee' , 'companyLogo', 'hrManagerName', 'ownerName'
            ));
        }
    }

    

     /*working code
     public function sendOfferLetterEmail($id)
    {
        $employee = Employee::findOrFail($id);

        $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();


        if(!MailConfigHelper::setMailConfig())
        {
            return back()->with('error','SMTP config missing');
        }


        // PDF Generate
        // $pdf = Pdf::loadView(
        //     'admin.employees.offer-latter',
        //     compact('employee','tenant')
        // );

        $pdf = Pdf::loadView(
            'admin.employees.offer-latter',
            [
                'employee' => $employee,
                'tenant' => $tenant,
                'isPdf' => true
            ]
        );
           
        $path = storage_path(
            'app/public/offer-letter-'.$employee->id.'.pdf'
        );

        $pdf->save($path);

        Mail::to($employee->email)
            ->send(
                new OfferLetterMail(
                    $employee,
                    $path,
                    $tenant
                )
            );


        Log::info('Offer Letter email sent successfully',[
            'employee_id'=>$employee->id,
            'employee_email'=>$employee->email
        ]);

        return back()->with(
            'success',
            'Offer letter sent successfully to '.$employee->email
        );
    }*/
       
    public function sendOfferLetterEmail($id)
    {
        $employee = Employee::findOrFail($id);

        if (!MailConfigHelper::setMailConfig()) {
            return back()->with('error', 'SMTP config missing');
        }

        //  Offer letter ki sari data (logo + custom template + variables)
        $data = $this->getOfferLetterData($employee, true);

        //  PDF Generate
        $pdf = Pdf::loadView(
            'admin.employees.offer-latter',
            array_merge($data, [
                'isPdf' => true,
            ])
        );

        $path = storage_path(
            'app/public/offer-letter-' . $employee->id . '.pdf'
        );

        $pdf->save($path);

        Mail::to($employee->email)->send(
            new OfferLetterMail(
                $employee,
                $path,
                $data['tenant']
            )
        );

        Log::info('Offer Letter email sent successfully', [
            'employee_id' => $employee->id,
            'employee_email' => $employee->email,
        ]);

        return back()->with(
            'success',
            'Offer letter sent successfully to ' . $employee->email
        );
    }    
  
    public function updateOfferDeadline(Request $request, $id)
    {
         if (!PermissionHelper::checkPermission('employees', 'edit')) {
        abort(403, 'Unauthorized access to employees.');
       }
        try {

            $employee = Employee::findOrFail($id);

            $validated = $request->validate([
                'offer_deadline' => 'required|date'
            ]);

            $employee->offer_deadline = $validated['offer_deadline'];
            $oldData = $employee->toArray();
            $employee->save();
            $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'employees',
            'reference_id' => $employee->id,
            'action'       => 'update_offer_deadline',
            'old_details'  => $oldData,
            'details'      => $employee->fresh()->toArray(),
        ]);

            Log::info('Offer deadline updated successfully', [
                'employee_id'    => $employee->id,
                'employee_name'  => $employee->full_name ?? null,
                'offer_deadline' => $employee->offer_deadline,
                'updated_by'     => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Offer deadline updated successfully.',
                'date'    => $employee->offer_deadline
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {

            Log::warning('Offer deadline validation failed', [
                'employee_id' => $id,
                'errors'      => $e->errors(),
                'request'     => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors()
            ], 422);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            Log::error('Employee not found while updating offer deadline', [
                'employee_id' => $id,
                'error'       => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Employee not found.'
            ], 404);

        } catch (\Throwable $th) {

            Log::error('Failed to update offer deadline', [
                'employee_id' => $id,
                'error'       => $th->getMessage(),
                'line'        => $th->getLine(),
                'file'        => $th->getFile(),
                'request'     => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating offer deadline.'
            ], 500);
        }
    }
    // *************udpate status*****************************

    public function updateShiftTime(Request $request)
    {
        // Request ko validate karein
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'shift_time_id' => 'nullable|exists:shift_times,id', 
        ]);

        $employee = Employee::find($request->employee_id);
        
        if ($employee) {
            $employee->shift_time_id = $request->shift_time_id ?: null; 
            $employee->save();

            return response()->json([
                'success' => true,
                'message' => 'Shift time updated successfully!'
            ]);
        }
        

        return response()->json([
            'success' => false,
            'message' => 'Employee not found.'
        ], 404);
    }
    // *********bank detail employee***************
    public function bankDetails(Request $request)
    {
        if (!PermissionHelper::checkPermission('employees', 'view')) {
            abort(403, 'Unauthorized access to employee bank details.');
        }

        $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

        // Base query
        $query = Employee::query()
            ->where('tenant_id', $tenantId);
            

        // Permission based filtering
        if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
            $query->whereIn('id', $allowedEmployeeIds);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                ->orWhere('employee_code', 'like', "%{$search}%")
                ->orWhere('bank_name', 'like', "%{$search}%")
                ->orWhere('account_number', 'like', "%{$search}%");
            });
        }

        // Department filter (department_id ke basis par)
        if ($request->filled('department')) {
            $depts = array_filter((array) $request->department);
            if (!empty($depts)) {
                $query->whereIn('department', $depts);
            }
        }

        // Status filter
         if (request()->has('status')) {
            $statuses = array_filter((array) request('status'));
            if (!empty($statuses)) {
                $query->whereIn('status', $statuses);
            }
        } else {
            $query->whereIn('status', ['upcoming', 'active', 'probation', 'notice_period']);
        }
        

        // Bank verification status filter
        if ($request->filled('bank_verified')) {
            if ($request->bank_verified === 'verified') {
                $query->whereNotNull('bank_document');
            } elseif ($request->bank_verified === 'pending') {
                $query->whereNull('bank_document');
            }
        }

        // Department dropdown ke liye data
        $dpQry = Department::where('is_active', 1)->where('tenant_id', $tenantId);          
        $admin = auth()->user();
        $departmentId = '';

        if ($admin->role_id != 1) {
            $employee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();
        
            if ($employee) {
                $dpQry->where('id', $employee->department_id);
                $departmentId = $employee->department_id;
                $query->where('department_id', $departmentId);
                $department[] = $departmentId;
                request()->merge([
                    'department' => $department
                ]);
            }
        }

        $departments = $dpQry->orderBy('name')->pluck('name');

        $employees = $query->latest()->paginate(20);

        // Stats calculate karein
        $totalEmployees = (clone $query)->count();
        $verifiedCount = (clone $query)->whereNotNull('bank_document')->count();
        $pendingCount = (clone $query)->whereNull('bank_document')->count();

        // ✅ FIXED: $departments ko compact me add kiya
        return view('admin.employees.bank_details', compact(
            'employees',
            'totalEmployees',
            'verifiedCount',
            'pendingCount',
            'departments'
        ));
    }

    // ********* Export Employee Bank Details **************
    public function exportBankDetails(Request $request)
    {
        if (!PermissionHelper::checkPermission('employees', 'view')) {
            abort(403, 'Unauthorized access to employee bank details.');
        }

        try {

            $tenantId = getTenantId();
            $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

            $query = Employee::query()
                ->where('tenant_id', $tenantId)
                ->where('status', '!=', 'exited');


            // Permission based employee filter
            if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                $query->whereIn('id', $allowedEmployeeIds);
            }


            // Search filter
            if ($request->filled('search')) {

                $search = trim($request->search);

                $query->where(function($q) use ($search){

                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('employee_code', 'like', "%{$search}%")
                        ->orWhere('bank_name', 'like', "%{$search}%")
                        ->orWhere('account_number', 'like', "%{$search}%");

                });
            }


            // Department filter
            if ($request->filled('department')) {

                $depts = array_filter((array)$request->department);

                if(!empty($depts)) {

                    $query->whereIn('department', $depts);

                }
            }


            // Status filter
            if ($request->has('status')) {
                $statuses = array_filter((array)$request->status);
                if(!empty($statuses)) {
                    $query->whereIn('status', $statuses);
                }

            } else {

                // Default same as bankDetails()
                $query->whereIn('status', [
                    'upcoming',
                    'active',
                    'probation',
                    'notice_period'
                ]);

            }

            // Bank Verification Filter
            if ($request->filled('bank_verified')) {

                if($request->bank_verified == 'verified') {
                    $query->whereNotNull('bank_document');
                }
                elseif($request->bank_verified == 'pending') {
                    $query->whereNull('bank_document');
                }
            }

            $employees = $query->latest()->get();

            $filename = "employee_bank_details_"
                .now()->format('Y-m-d_H-i-s')
                .".csv";

            $headers = [

                "Content-Type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Cache-Control" => "no-cache"

            ];

            $columns = [
                'Employee',
                'Bank Name',
                'Account Number',
                'IFSC Code',
                'Account Holder',
            
            ];


            $callback = function() use($employees,$columns){

                $file = fopen('php://output','w');

                // Excel UTF-8 support
                fputs($file, "\xEF\xBB\xBF");


                fputcsv($file,$columns);

                foreach($employees as $emp){

                    fputcsv($file,[

                        // Employee
                        ($emp->full_name ?? '-')
                        .' |Phone: '
                        .( $emp->phone ?? '-'),

                       

                        // Bank Name
                        $emp->bank_name ?? '-',
                       // Account Number (Excel text format)
                       '="' . ($emp->account_number ?? '-') . '"',
                        // IFSC
                        $emp->ifsc_code ?? '-',
                        // Account Holder
                        $emp->account_holder ?? '-',
                     
                    ]);

                }

                fclose($file);

            };
            return response()->stream($callback,200,$headers);

        } catch(\Exception $e) {

            Log::error(
                'Employee Bank Export Error : '.$e->getMessage()
            );

            return back()->with(
                'error',
                'Unable to export bank details.'
            );
        }
    }


   /* public function salaryHistory(Employee $employee)
    {
        $tenantId = getTenantId();

        $payrolls = Payroll::with(['payments', 'arrearPayment'])
                ->where('tenant_id', $tenantId)
                ->where('employee_id', $employee->id)
                ->orderByDesc('year')
                ->orderByDesc('month')
                ->get();

            $salaryHistory = [];
            $totalPaidAmount = 0;
            $totalPendingAmount = 0;

        

        foreach ($payrolls as $payroll) {

            $paidAmount = $payroll->payments->sum('amount');

            $arrear = $payroll->arrearPayment;
            $arrearAmount = $arrear ? $arrear->amount : 0;

            // Table me Total Amount = Gross Salary
            $grossSalary = $payroll->gross_salary;

            // Net Salary + Arrear
            $netSalary = $payroll->net_salary + $arrearAmount;

            // Pending = Net Salary(with arrear) - Paid
            $pendingAmount = $netSalary - $paidAmount;

            $salaryHistory[] = [
                  'payroll_id'      => $payroll->id,
                'month' => \Carbon\Carbon::create($payroll->year, $payroll->month, 1)->format('F Y'),

                'total_amount'   => $grossSalary,
                'arrear_amount'  => $arrearAmount,
                'net_salary'     => $netSalary,
                'paid_amount'    => $paidAmount,
                'pending_amount' => $pendingAmount,
            ];

            $totalPaidAmount += $paidAmount;
            $totalPendingAmount += $pendingAmount;
        }

        return view('admin.employees.salary_history', compact(
            'employee',
            'salaryHistory',
            'totalPaidAmount',
            'totalPendingAmount'
        ));
    }*/

        public function salaryHistory(Request $request, Employee $employee)
    {
        $tenantId = getTenantId();

        $query = Payroll::with(['payments', 'arrearPayment'])
            ->where('tenant_id', $tenantId)
            ->where('employee_id', $employee->id);

        // Year Filter
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        // Month Filter
        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }

        $payrolls = $query
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate(10)
            ->withQueryString();

        $salaryHistory = [];
        $totalPaidAmount = 0;
        $totalPendingAmount = 0;

        foreach ($payrolls as $payroll) {

            $paidAmount = $payroll->payments->sum('amount');

            $arrear = $payroll->arrearPayment;
            $arrearAmount = $arrear ? $arrear->amount : 0;

            // Gross Salary
            $grossSalary = $payroll->gross_salary;

            // Net Salary + Arrear
            $netSalary = $payroll->net_salary + $arrearAmount;

            // Pending Amount
            $pendingAmount = $netSalary - $paidAmount;

            $salaryHistory[] = [
                'payroll_id'      => $payroll->id,
                'month'           => \Carbon\Carbon::create($payroll->year, $payroll->month, 1)->format('F Y'),
                'total_amount'    => $grossSalary,
                'arrear_amount'   => $arrearAmount,
                'net_salary'      => $netSalary,
                'paid_amount'     => $paidAmount,
                'pending_amount'  => $pendingAmount,
            ];

            $totalPaidAmount += $paidAmount;
            $totalPendingAmount += $pendingAmount;
        }

        // Year Dropdown
        $years = Payroll::where('tenant_id', $tenantId)
            ->where('employee_id', $employee->id)
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('admin.employees.salary_history', compact(
            'employee',
            'salaryHistory',
            'payrolls',
            'years',
            'totalPaidAmount',
            'totalPendingAmount'
        ));
    }

    public function paymentHistory(Request $request)
    {
        try {

            $payments = PayrollPayment::where('tenant_id', getTenantId())
                ->where('payroll_id', $request->payroll_id)
                ->latest()
                ->get();

            return response()->json([
                'total' => $payments->count(),
                'payments' => $payments->map(function ($payment) {

                    return [
                        'datetime' => $payment->created_at->format('d M Y h:i A'),
                        'amount'   => number_format($payment->amount, 2),
                        'method'   => ucfirst($payment->payment_method),
                        'notes'    => $payment->notes ?: '-',
                    ];
                })
            ]);

        } catch (\Exception $e) {

            dd($e->getMessage(), $e->getFile(), $e->getLine());

        }
    }
    /************************** END **************************/ 

    public function generateExperienceCertificate($id)
    {
        // Employee ka data fetch karein
        $employee = Employee::findOrFail($id);

        // Blade file ko load karke PDF banayein
        $pdf = PDF::loadView('admin.employees.experience-certificate', compact('employee'));
        
        // Paper size aur orientation set karein (A4, Portrait)
        $pdf->setPaper('A4', 'portrait');

        // PDF ko download karwayein
        $fileName = 'Experience_Certificate_' . $employee->employee_id . '.pdf';
        
        return $pdf->download($fileName);
        
        // Note: Agar aapko PDF download nahi karni, bas browser mein dekhni hai, 
        // toh upar ki 2 lines hata kar yeh likh dein:
        // return $pdf->stream($fileName);
    }


}
