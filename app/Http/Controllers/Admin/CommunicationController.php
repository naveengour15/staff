<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\HrBroadcast as HrBroadcastModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Illuminate\Validation\ValidationException;

use App\Repositories\Admin\WhatsAppReporitoryInterface;

class CommunicationController extends Controller
{
    protected WhatsAppReporitoryInterface $whatsAppReporitory;
    protected ActionTrailRepositoryInterface $actionTrailRepository;

    public function __construct(WhatsAppReporitoryInterface $whatsAppReporitory,ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->whatsAppReporitory = $whatsAppReporitory;
        $this->actionTrailRepository = $actionTrailRepository;
    }

    /*public function index(Request $request)
    {
           if (!PermissionHelper::checkPermission('communication', 'view')) {
            abort(403, 'Unauthorized access to communication.');
            }

           // $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
          $departments = Employee::distinct()->pluck('department')->filter();

        //   $departments = Employee::whereIn('id', $allowedEmployeeIds)
        //     ->distinct()
        //     ->pluck('department')
        //     ->filter();

        
        $query = HrBroadcastModel::with(['employee', 'department', 'reads.employee']);

         /*SUPER ADMIN => all, OTHERS => own + broadcasts sent to all where they have read
         if (auth()->user()->role_id != 1) {

            $query->where(function ($q) use ($allowedEmployeeIds) {

                $q->whereIn('employee_id', $allowedEmployeeIds)

                    ->orWhere(function ($qq) use ($allowedEmployeeIds) {

                        $qq->where('recipient_type', 'all')

                            ->whereHas('reads', function ($r) use ($allowedEmployeeIds) {
                                $r->whereIn('employee_id', $allowedEmployeeIds);
                            });
                    });
            });
        }*
        
        if ($request->filled('search')) {
            $query->where('subject', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('recipient_type')) {
            $query->where('recipient_type', $request->recipient_type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        //$broadcasts = $query->latest()->get();
           $broadcasts = $query->latest()->paginate(10)->withQueryString();
             $modulePermission = PermissionHelper::getModule('communication');

        
        return view('admin.communication.index', compact('departments', 'broadcasts','modulePermission')); 
    }*/


    public function index(Request $request)
    {
        if (!PermissionHelper::checkPermission('communication', 'view')) {
            abort(403, 'Unauthorized access to communication.');
        }

        $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

        // Departments (FIXED - attendance style)
        // $departments = Department::whereIn(
        //     'id',
        //     Employee::whereIn('id', $allowedEmployeeIds)
        //         ->pluck('department_id')
        // )->get();

     
          $departments = Employee::whereIn('id', $allowedEmployeeIds)
            ->where('tenant_id', $tenantId)
            ->distinct()
            ->pluck('department')
            ->filter();


        $query = HrBroadcastModel::with(['employee', 'department', 'reads.employee'])->where('tenant_id', $tenantId);

        // =========================
        // ROLE BASED DATA FILTER
        // =========================
        if (auth()->user()->role_id != 1) {

            $query->where(function ($q) use ($allowedEmployeeIds) {

                $q->whereIn('employee_id', $allowedEmployeeIds)
                  ->orWhere(function ($qq) use ($allowedEmployeeIds) {

                      $qq->where('recipient_type', 'all')
                         ->whereHas('reads', function ($r) use ($allowedEmployeeIds) {
                             $r->whereIn('employee_id', $allowedEmployeeIds);
                         });
                  });
            });
        }

        // Filters
        if ($request->filled('search')) {
            $query->where('subject', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('recipient_type')) {
            $query->where('recipient_type', $request->recipient_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $broadcasts = $query->latest()->paginate(10)->withQueryString();

        $modulePermission = PermissionHelper::getModule('communication');

        return view('admin.communication.index', compact(
            'departments',
            'broadcasts',
            'modulePermission'
        ));
    }


    /*public function send(Request $request)
    {
         if (!PermissionHelper::checkPermission('communication', 'add')) {
        abort(403, 'Unauthorized action.');
       }

        try {
            $validated = $request->validate([
                'subject' => 'required|string|max:200',
                'message' => 'required|string',
                'recipient_type' => 'required|in:all,department,individual',
                'department' => 'nullable|required_if:recipient_type,department|string',
                'employee_id' => 'nullable|required_if:recipient_type,individual|exists:employees,id',
            ]);

            $manageableIds = PermissionHelper::getManageableEmployeeIds();

            if (!in_array($validated['employee_id'], $manageableIds)) {
                abort(403, 'Unauthorized action.');
            }

            $query = Employee::query()->whereNotNull('email')->whereIn('id', $manageableIds);
           //  $query = Employee::query()->whereNotNull('email');
            $departmentId = null;
            if ($validated['recipient_type'] === 'department') {
                $query->where('department', $validated['department']);
                $departmentId = Department::where('name', $validated['department'])->value('id');

            }

            if ($validated['recipient_type'] === 'individual') {

                // // extra protection
                if (!in_array($validated['employee_id'], $manageableIds)) {
                    abort(403, 'Unauthorized action.');
                }

                $query->where('id', $validated['employee_id']);
            }

            $recipients = $query->get();

            if ($recipients->isEmpty()) {
                return back()->with('error', 'No recipients found with a valid email address.');
            }

            $sender = Auth::user();

            DB::beginTransaction();

            $broadcast = HrBroadcastModel::create([
                'tenant_id' => session('tenant_id'),
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'recipient_type' => $validated['recipient_type'],
                'department_id' => $departmentId,
                'employee_id' => $validated['recipient_type'] === 'individual' ? $validated['employee_id'] : null,
                'sender_id' => $sender?->id,
                'sender_name' => $sender?->name,
                'status' => 'processing',
            ]);

            // (Optional) Future: dispatch job for email/notification here

            $broadcast->update(['status' => 'sent']);

            DB::commit();

            Log::info('HR Broadcast Sent', [
                'broadcast_id' => $broadcast->id,
                'recipient_count' => $recipients->count(),
                'sender_id' => $sender?->id,
            ]);

            return back()->with('success', "Communication stored for {$recipients->count()} recipient(s).");

        } catch (\Throwable $e) {
            if ($e instanceof ValidationException) {
                throw $e;
            }

            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::error('HR Broadcast Failed', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }*/

    public function send(Request $request)
    {

        if (!PermissionHelper::checkPermission('communication', 'add')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $validated = $request->validate([
                'subject' => 'required|string|max:200',
                'message' => 'required|string',
                'recipient_type' => 'required|in:all,department,individual',
                'department' => 'nullable|required_if:recipient_type,department|string',
                'employee_id' => 'nullable|required_if:recipient_type,individual|exists:employees,id',
            ]);

            $allowedEmployeeIds = PermissionHelper::getManageableEmployeeIds();

            $tenantId = getTenantId();
            $query = Employee::where('tenant_id', $tenantId)->whereNotNull('email');

            $departmentId = null;

            // =========================
            // ALL EMPLOYEES
            // =========================
            if ($validated['recipient_type'] === 'all') {

                if (auth()->user()->role_id == 1) {
                    $query->whereNotNull('id'); // all employees
                } else {
                    $query->whereIn('id', $allowedEmployeeIds);
                }
            }

            // =========================
            // DEPARTMENT
            // =========================
            if ($validated['recipient_type'] === 'department') {

                $departmentId = Department::where('tenant_id', $tenantId)->where('name', $validated['department'])->value('id');

                $query->where('department_id', $departmentId);
            }

            // =========================
            // INDIVIDUAL
            // =========================
            if ($validated['recipient_type'] === 'individual') {

                if (!in_array($validated['employee_id'], $allowedEmployeeIds)) {
                    abort(403, 'Unauthorized action.');
                }

                $query->where('id', $validated['employee_id']);
            }

            $recipients = $query->get();

            if ($recipients->isEmpty()) {
                return back()->with('error', 'No recipients found with a valid email address.');
            }

            $sender = Auth::user();
            DB::beginTransaction();

            $broadcast = HrBroadcastModel::create([
                'tenant_id' => $tenantId,
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'recipient_type' => $validated['recipient_type'],
                'department_id' => $departmentId,
                'employee_id' => $validated['recipient_type'] === 'individual' ? $validated['employee_id'] : null,
                'sender_id' => $sender?->id,
                'sender_name' => $sender?->name,
                'status' => 'processing',
            ]);
              // (Optional) Future: dispatch job for email/notification here

            $broadcast->update(['status' => 'sent']);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'hr_broadcasts',
                'reference_id' => $broadcast->id,
                'action'       => 'add',
                'old_details'  => null,
                'details'      => $broadcast->fresh()->toArray(),
            ]);

            DB::commit();

            Log::info('HR Broadcast Sent', [
                'tenant_id' => $tenantId,
                'broadcast_id' => $broadcast->id,
                'recipient_count' => $recipients->count(),
                'sender_id' => $sender?->id,
            ]);

            return back()->with('success', 'Message sent successfully.');

        } catch (\Throwable $e) {
             if ($e instanceof ValidationException) {
                throw $e;
            }


            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::error('Communication Failed', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                  'file' => $e->getFile(),
            
            ]);

            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function sendWhatsApp(Request $request)
    {
        if (!PermissionHelper::checkPermission('communication', 'add')) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $validated = $request->validate([
                'mobile_number' => 'required|string|max:15',
                //'message' => 'required|string',
            ]);
 
            $mobileNumber = preg_replace('/[^0-9]/', '', $validated['mobile_number']);
            $otp = rand(100000, 999999);
            $tenantId = getTenantId();
            //$message = $validated['message'];
            $employee = Employee::where('phone', $mobileNumber)->where('tenant_id', $tenantId)->first();

            //$templateCode = 'CHALO_OTP';
           

            $templateCode = 'CHALO_PAYROLL_SALARY';
            $parameters =  [
                [
                    "name" => "customer_name",
                    "value" => $employee->full_name ?? 'Employee'
                ],
                [
                    "name" => "salary",
                    "value" => "10000",
                ]
            ];    
            $response = json_decode(
            $this->whatsAppReporitory->sendWhatsAppMessage(
                $mobileNumber,
                $templateCode,
                $parameters, []
            ) );

            if (isset($response->error)) {
                Log::error('WhatsApp Message Failed', [
                    'mobile_number' => $mobileNumber,
                    'response'      => $response,
                ]);
                return back()->with(
                    'error',
                    $response->error->message ?? 'WhatsApp message failed.'
                );
            } else {
                Log::info('WhatsApp Message Sent', [
                    'mobile_number' => $mobileNumber,
                    'response'      => $response,
                ]);
                return back()->with(
                    'success',
                    'Message sent successfully to ' . $mobileNumber
                );
            }
        } catch (\Throwable $e) {
            if ($e instanceof ValidationException) {
                throw $e;
            }

            Log::error('WhatsApp Send Failed', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return back()->with('error', 'Failed to send message. Please try again.');
        }
    }

    private function sendWhatsAppHelloWorld(string $mobileNumber='918889710101', string $message="Hello Testing")
    { 
        try {   
            $data = [
                "messaging_product" => "whatsapp",
                "to" => $mobileNumber,
                "type" => "template",
                "template" => [
                    "name" => "hello_world",
                    "language" => [
                        "code" => "en_US"
                    ]
                ]
            ];
            
            $ch = curl_init();
    
            curl_setopt($ch, CURLOPT_URL, "https://graph.facebook.com/v25.0/1046324525236350/messages");
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
            $token = "EAARx8ZAMuZCj4BRQkKTgMgfLa4WnpUxR5cDdpvTJNWHPDhhIiRSxDTG0kERAeAK8ewUmuHzVZAPV0CNMyc57elCAxSv45xNUTMs59xWnwnhfCM1LfpByCEPBur36l68CBCDKB6UC2GKXc6ZCpH9QvL23PzZC3WQaEM4WHqbKf7i10j76FMMCKpZCbDHJ9GZA8ZCJScSgc2SVchY9yrFpGTEV8eLMZBMwOPN6OCbPjS18yMJ6870FekFpiOjuNZAa76Mk79cs0qcMjl6fqKNzZCDto1apGfYD9J6sD8KOFiEQAZDZD";

            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer " . $token,
                "Content-Type: application/json"
            ]);
    
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                $error_msg = curl_error($ch);
            }
    
            return $response;       

        } catch (\Throwable $th) {
            Log::error('WhatsApp Send Failed', [
                'error' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile(),
            ]);
        }   
    }

    /********************************* END OF CLASS *********************************/
}   
