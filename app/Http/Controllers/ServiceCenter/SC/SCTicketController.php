<?php

namespace App\Http\Controllers\ServiceCenter\SC;

use App\Http\Controllers\Controller;
use App\Models\servicecenter\ServiceTicket;
use App\Models\servicecenter\ServiceTicketTrails;
use App\Models\servicecenter\ServiceCenter;
use App\Models\servicecenter\ServiceCenterStaff;
use App\Models\servicecenter\ProductSerialNumber;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SCTicketController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            'auth:service-center',
            function ($request, $next) {
                if (!\App\Helpers\PermissionHelper::getServiceCenterStaffPermission('Admin')) {
                    abort(403, 'Unauthorized access.');
                }
                return $next($request);
            },
        ];
    }
    
    public function index(Request $request): View
    {
        // 1. Base Query with Tenant Isolation
        $serviceCenter = auth()->guard('service-center')->user();
        $tenantId = getTenantId();
        $query = ServiceTicket::query()->where('tenant_id', getTenantId())->where('service_center_id', $serviceCenter->service_center_id);

        // 2. Search Filter (Customer, Serial, Ticket, Mobile sab isme search hoga)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                ->orWhere('serial_no', 'like', "%{$search}%")
                ->orWhere('customer_name', 'like', "%{$search}%") // Customer Search Yahan Hai
                ->orWhere('mobile_no', 'like', "%{$search}%");
            });
        }

        // 3. Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('service_center_id')) {
            $query->where('service_center_id', $request->service_center_id);
        }

        // 4. Fetch Data
        $tickets = $query->with(['serviceCenter', 'engineer'])
                        ->latest()
                        ->paginate(15);

        // 5. Dropdown Data (Simple & Direct)
        $serviceCenters = ServiceCenter::where('status', 'active')
                            ->orderBy('service_center_name')
                            ->get(['id', 'service_center_name']);
                            
        $productSerialNumbers = ProductSerialNumber::get();                    

        return view('servicecenter.service-center.tickets', compact('tickets', 'serviceCenters', 'productSerialNumbers'));
    }
    

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'serial_no' => 'required|string|max:100',
                'customer_name' => 'required|string|max:255',
                'mobile_no' => 'required|string|max:15',
                'address' => 'required|string',
                'issue_detail' => 'required|string',
                // 'service_center_id' => 'nullable|exists:service_centers,id',
                // FIX: Validation updated to match DB ENUM
                'priority' => 'required|in:Low,Medium,High,Urgent', 
                'bill_photo' => 'nullable|image|max:2048',
            ]);

            $serviceCenter = auth()->guard('service-center')->user();

            $validated['ticket_number'] = 'TK' . strtoupper(uniqid());
            $validated['status'] = 'open';
            $validated['tenant_id'] = getTenantId();
            $validated['service_center_id'] =  $serviceCenter->service_center_id;

            // Map address to customer_address
            $validated['customer_address'] = $validated['address'];
            unset($validated['address']);

            if (Auth::check()) {
                $validated['created_by'] = $serviceCenter->service_center_id;
            }

            if ($request->hasFile('bill_photo')) {
                $validated['bill_photo'] = $request->file('bill_photo')->store('tickets/bills', 'public');
            }

            // ServiceTicket::create($validated);
            $ticket = ServiceTicket::create($validated);
            $this->logTicketTrail($ticket, 'sc_created');

            return redirect()->route('service-center.sc.tickets')
                ->with('status', 'Ticket created successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Database Error in ServiceTicket Store: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Database error occurred. Please try again later.')->withInput();
        } catch (\Exception $e) {
            Log::error('General Error in ServiceTicket Store: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An unexpected error occurred. Please try again.')->withInput();
        }
    }

    public function show(ServiceTicket $ticket)
    {
        if ($ticket->tenant_id !== getTenantId()) {
            abort(403, 'Unauthorized access.');
        }
        $serviceCenter = auth()->guard('service-center')->user();

        $ticket->load(['serviceCenter', 'engineer']);
        
        $serviceCenters = ServiceCenter::where('status', 'active')->get(['id', 'service_center_name']);
        $engineers = ServiceCenterStaff::where('status', 'active')->where('designation', 'Engineer')->where('service_center_id', $serviceCenter->service_center_id)->get(['id', 'full_name', 'specialization']);

        return view('servicecenter.service-center.ticket-show', compact('ticket', 'serviceCenters', 'engineers'));
    }

    public function update(Request $request, ServiceTicket $ticket)
    {
        if ($ticket->tenant_id !== getTenantId()) {
            abort(403, 'Unauthorized access.');
        }
         $serviceCenter = auth()->guard('service-center')->user();

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'mobile_no' => 'required|string|max:15',
            'customer_address' => 'required|string',
            'issue_detail' => 'required|string',
            'service_center_id' => 'nullable|exists:service_centers,id',
            'engineer_id' => 'nullable|exists:service_center_staff,id',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'status' => 'required|in:open,in_progress,resolved,closed',
            'admin_note' => 'nullable|string',
            'closing_note' => 'nullable|string',
        ]);
       

        $validated['updated_by'] = $serviceCenter->service_center_id;

        // $ticket->update($validated);
        $ticket->update($validated);
        $this->logTicketTrail($ticket, 'sc_updated');

        return redirect()->route('service-center.sc.tickets.show', $ticket->id)
            ->with('status', 'Ticket updated successfully!');
    }

    public function reassignServiceCenter(Request $request, ServiceTicket $ticket)
    {
        $validated = $request->validate([
            'service_center_id' => 'required|exists:service_centers,id',
        ]);

        $ticket->update([
            'service_center_id' => $validated['service_center_id'],
            'service_center_assign_date' => now(),
            'status' => 'in_progress',
        ]);

        $this->logTicketTrail($ticket, 'sc_reassigned_service_center');

        return redirect()->back()->with('status', 'Service Center reassigned successfully!');
    }

    public function reassignEngineer(Request $request, ServiceTicket $ticket)
    {
        $validated = $request->validate([
            'engineer_id' => 'required|exists:service_center_staff,id',
        ]);

        $ticket->update([
            'engineer_id' => $validated['engineer_id'],
            'engineer_assign_date' => now(),
            'status' => 'in_progress',
        ]);

        $this->logTicketTrail($ticket, 'sc_reassigned_engineer');

        return redirect()->back()->with('status', 'Engineer reassigned successfully!');
    }

     
    public function updateSCNote(Request $request, ServiceTicket $ticket)
    {
        // 1. Tenant Isolation Check
        if ($ticket->tenant_id !== getTenantId()) {
            abort(403, 'Unauthorized access.');
        }
         $serviceCenter = auth()->guard('service-center')->user();

        // 2. Sirf admin_note ki validation (bilkul simple)
        $validated = $request->validate([
            'admin_note' => 'nullable|string',
        ]);

        // 3. Sirf admin_note aur updated_by update karein
        $ticket->update([
            'admin_note' => $validated['admin_note'],
            'updated_by' => $serviceCenter->service_center_id,
        ]);

        // 4. Trail log karein
        $this->logTicketTrail($ticket, 'sc_note_updated');

        // 5. Redirect back with success message
        return redirect()->back()->with('status', 'Service Center note updated successfully!');
    }

    public function closeTicket(Request $request, ServiceTicket $ticket)
    {
        $validated = $request->validate([
            'closing_note' => 'nullable|string',
        ]);

        $ticket->update([
            'status' => 'closed',
            'close_note' => $validated['closing_note'] ?? null,
        ]);

        $this->logTicketTrail($ticket, 'sc_closed');

        return redirect()->back()->with('status', 'Ticket closed successfully!');
    }

    // ************************************udpate trails*********
    // ============================================================
    // 👇 YEH HAI WO CENTRAL FUNCTION JO SAB JAGAH CALL HOGA
    // ============================================================
    private function logTicketTrail(ServiceTicket $ticket, string $action): void
    {
        $serviceCenter = auth()->guard('service-center')->user();
        $tenantId = getTenantId();
        try {
            ServiceTicketTrails::create([
                'service_ticket_id'          => $ticket->id,
                'tenant_id'                  => $ticket->tenant_id,
                'serial_no'                  => $ticket->serial_no,
                'ticket_number'              => $ticket->ticket_number,
                'customer_name'              => $ticket->customer_name,
                'mobile_no'                  => $ticket->mobile_no,
                'service_center_id'          => $ticket->service_center_id,
                'service_center_assign_date' => $ticket->service_center_assign_date,
                'engineer_id'                => $ticket->engineer_id,
                'engineer_assign_date'       => $ticket->engineer_assign_date,
                'admin_note'                 => $ticket->admin_note,
                'close_note'                 => $ticket->close_note,
                'priority'                   => $ticket->priority,
                'customer_address'           => $ticket->customer_address,
                'issue_detail'               => $ticket->issue_detail,
                'bill_photo'                 => $ticket->bill_photo,
                'status'                     => $ticket->status,
                'action'                     => $action, // 'created', 'updated', 'closed', etc.
                'created_by'                 => $serviceCenter->service_center_id,
                'updated_by'                 => $serviceCenter->service_center_id,
            ]);
        } catch (\Exception $e) {
            // Agar trail save karne mein error aaye, toh main process fail na ho, bas log kar do
            Log::error('Failed to create ServiceTicketTrail: ' . $e->getMessage());
        }
    }

    // ******************************************************

}