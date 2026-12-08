<?php

namespace App\Http\Controllers\SuperAdmin;


use Illuminate\Http\Request;
use App\Models\electronic\EcomTicket;
use App\Models\electronic\EcomDepartment;
use App\Models\electronic\EcomTicketMessage;
use App\Models\electronic\EcomTenant;
use App\Models\electronic\EmployeeRegistration as EcomEmployee;
use App\Models\StaffTicket;
use App\Models\StaffTicketMessage;
use App\Models\Department;
use App\Models\Tenant;
use App\Models\Employee;
use App\Http\Controllers\Controller;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SATicketsController extends Controller
{
    /**
     * Display the TICKET LISTING page.
     */
    public function index(Request $request)
    {  
        $activeTab = $request->tab ?? 'staff';
        
        $perPage = $request->get('per_page', 10);
        
        $electronicTickets = EcomTicket::with('assignedEmployee')
            // Category / Type filter
            ->when($request->type, function ($q) use ($request) {
                $q->where('type', $request->type);
            })
            // Business Impact / Priority filter
            ->when($request->bussiness_impact, function ($q) use ($request) {
                $q->where('bussiness_impact', $request->bussiness_impact);
            })
            // Status filter
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            // Department filter
            ->when($request->filled('department'), function ($q) use ($request) {
                $q->whereHas('department', function ($dq) use ($request) {
                    $dq->where('id', $request->department);
                });
            })
            // Search filter
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('subject', 'like', '%' . $request->search . '%');
                });
            })
            ->latest()
            ->paginate($perPage, ['*'], 'electronic_page')
            ->withQueryString();

        $staffTickets = StaffTicket::with('assignedEmployee')
            ->when($request->staff_type, function ($q) use ($request) {
                $q->where('type', $request->staff_type);
            })
            ->when($request->staff_bussiness_impact, function ($q) use ($request) {
                $q->where('bussiness_impact', $request->staff_bussiness_impact);
            })
            ->when($request->staff_status, function ($q) use ($request) {
                $q->where('status', $request->staff_status);
            })
            ->when($request->filled('staff_department'), function ($q) use ($request) {
                $q->whereHas('department', function ($dq) use ($request) {
                    $dq->where('id', $request->staff_department);
                });
            })
            ->when($request->staff_search, function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('subject', 'like', '%' . $request->staff_search . '%');
                });
            })
            ->latest()
            ->paginate($perPage, ['*'], 'staff_page')
            ->withQueryString();

        $departments = EcomDepartment::all(); // You might want to pass both or combine
        $counts = [
            'total' => EcomTicket::count() + StaffTicket::count(),
            'open' => EcomTicket::where('status', 'open')->count() + StaffTicket::where('status', 'open')->count(),
            'high' => EcomTicket::where('bussiness_impact', 'high')->count() + StaffTicket::where('bussiness_impact', 'high')->count(),
            'unassigned' => EcomTicket::whereNull('assigned_to')->count() + StaffTicket::whereNull('assigned_to')->count(),
        ];
        
        return view('superadmin.tickets.index',
          compact('staffTickets', 'electronicTickets', 'departments', 'counts', 'activeTab')
        );
    }

    public function create()
    {
        $staffTenants = Tenant::all();
        $ecomTenants = EcomTenant::all();
        $staffDepartments = Department::all();
        $ecomDepartments = EcomDepartment::all();
        $staffEmployees = Employee::all();
        $ecomEmployees = EcomEmployee::all();

        return view('superadmin.tickets.create', compact(
            'staffTenants', 'ecomTenants',
            'staffDepartments', 'ecomDepartments',
            'staffEmployees', 'ecomEmployees'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'platform' => 'required|in:staff,electronic',
            'subject' => 'required|string|max:255',
            'type' => 'required|string',
            'bussiness_impact' => 'nullable|string',
            'expected_resolution_time' => 'nullable|string',
            'status' => 'required|string',
            'request_details' => 'nullable|string',
            'file.*' => 'nullable|file|max:10240',
        ]);

        $filePaths = [];
        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
                $filePaths[] = $file->store('tickets', 's3');
            }
        }

        if ($request->platform === 'staff') {
            $ticket = StaffTicket::create([
                'tenant_id' => $request->staff_tenant_id,
                'employee_id' => $request->staff_employee_id,
                'subject' => $request->subject,
                'type' => $request->type,
                'bussiness_impact' => $request->bussiness_impact,
                'expected_resolution_time' => $request->expected_resolution_time,
                'status' => $request->status,
                'department_id' => $request->staff_department_id,
                'assigned_to' => $request->staff_assigned_to,
                'request_details' => $request->request_details,
                'file' => count($filePaths) > 0 ? $filePaths : null,
            ]);
        } else {
            $ticket = new EcomTicket();
            $ticket->tenant_id = $request->ecom_tenant_id;
            $ticket->subject = $request->subject;
            $ticket->type = $request->type;
            $ticket->bussiness_impact = $request->bussiness_impact;
            $ticket->expected_resolution_time = $request->expected_resolution_time;
            $ticket->status = $request->status;
            $ticket->department_id = $request->ecom_department_id;
            $ticket->assigned_to = $request->ecom_assigned_to;
            $ticket->request_details = $request->request_details;
            $ticket->file = count($filePaths) > 0 ? $filePaths : null;
            $ticket->save();
        }

        return redirect()->route('superadmin.tickets.index', ['tab' => $request->platform])
            ->with('success', 'Ticket created successfully.');
    }

   
    public function show(Request $request, $id)
    {
        $type = $request->query('type', 'electronic'); // default to electronic if not specified

        if ($type === 'staff') {
            $ticket = StaffTicket::with(['department', 'messages', 'assignedEmployee'])->findOrFail($id);
        } else {
            $ticket = EcomTicket::with(['department', 'messages', 'assignedEmployee'])->findOrFail($id);
        }
      
        // Convert JSON file column to array if not already
        $ticket->filesArray = [];
        if ($ticket->file) {
            // JSON decode, fallback empty array
            $ticket->filesArray = is_array($ticket->file) ? $ticket->file : json_decode($ticket->file, true) ?? [];
        }

        // Convert message file paths to S3 URLs
        foreach ($ticket->messages as $msg) {
            if ($msg->file) {
                // Single file or array support
                $msgFiles = is_array($msg->file) ? $msg->file : [$msg->file];
                $msg->fileUrls = array_map(fn($f) => Storage::disk('s3')->url($f), $msgFiles);
            } else {
                $msg->fileUrls = [];
            }
        }

        return view('superadmin.tickets.view', compact('ticket', 'type'));
    }

    public function closeTicket(Request $request, $id)
    {
        $type = $request->query('type', 'electronic');

        if ($type === 'staff') {
            $ticket = StaffTicket::where('id', $id)
                ->where('status', 'open')
                ->first();
        } else {
            $ticket = EcomTicket::where('id', $id)
                ->where('status', 'open')
                ->first();
        }

        if (!$ticket) {
            abort(404);
        }

        $ticket->update([
            'status' => 'closed',
            'closed_at' => now(),
            'closed_by' => auth()->id(), // superadmin ID
        ]);

        return redirect()->route('superadmin.tenant.show', [
            'tenant' => $request->tenant,
            'tab' => 'support',
        ])->with('success', 'Ticket closed successfully!');
    }

    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required_without:file|nullable|string',
            'file'    => 'nullable|file|max:10240',
        ]);

        $type = $request->query('type', 'electronic');

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store(
                'ticket-messages/' . $id,
                's3'
            );
        }

        if ($type === 'staff') {
            $ticket = StaffTicket::findOrFail($id);
            $receiverId = $ticket->tenant_id;
            $receiverType = 'admin';

            if (!$receiverId) {
                // If it's an internal staff ticket, fallback to the employee who raised it
                $receiverId = $ticket->employee_id ?? $ticket->assigned_to ?? 1;
                $receiverType = 'staff';
            }

            StaffTicketMessage::create([
                'ticket_id'     => $ticket->id,
                'sender_id'     => auth()->id(),
                'sender_type'   => 'super_admin',
                'receiver_id'   => $receiverId,
                'receiver_type' => $receiverType,
                'message'       => $request->message,
                'file'          => $filePath,
            ]);
        } else {
            $ticket = EcomTicket::findOrFail($id);
            EcomTicketMessage::create([
                'ticket_id'     => $ticket->id,
                'sender_id'     => auth()->id(),
                'sender_type'   => 'super_admin',
                'receiver_id'   => $ticket->tenant_id,
                'receiver_type' => 'admin',
                'message'       => $request->message,
                'file'          => $filePath,
            ]);
        }

        return redirect()
            ->route('superadmin.tickets.show', ['id' => $id, 'type' => $type])
            ->with('success', 'Message sent successfully!');
    }

    public function getMessages(Request $request, $id)
    {
        $type = $request->query('type', 'electronic');

        if ($type === 'staff') {
            $messages = StaffTicketMessage::where('ticket_id', $id)
                ->orderBy('created_at', 'asc')
                ->get();
        } else {
            $messages = EcomTicketMessage::where('ticket_id', $id)
                ->orderBy('created_at', 'asc')
                ->get();
        }

        $messages = $messages->map(function ($msg) {
            $msg->fileUrls = [];
            if ($msg->file) {
                $files = is_array($msg->file) ? $msg->file : [$msg->file];
                $msg->fileUrls = array_map(
                    fn($f) => Storage::disk('s3')->url($f),
                    $files
                );
            }
            return $msg;
        });

        return response()->json($messages);
    }
 
}
