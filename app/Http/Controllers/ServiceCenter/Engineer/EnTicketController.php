<?php

namespace App\Http\Controllers\ServiceCenter\Engineer;

use App\Http\Controllers\Controller;
use App\Models\servicecenter\ServiceTicket;
use App\Models\servicecenter\ServiceTicketTrails;
use App\Models\servicecenter\ServiceCenter;
use App\Models\servicecenter\ServiceCenterStaff;
use App\Models\servicecenter\ProductSerialNumber;
use App\Models\servicecenter\ServiceTicketsEngFeedbackLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class EnTicketController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth:service-center',
            function ($request, $next) {
                if (!\App\Helpers\PermissionHelper::getServiceCenterStaffPermission('Engineer')) {
                    abort(403, 'Unauthorized access.');
                }
                return $next($request);
            },
        ];
    }
    public function index(Request $request): View
    {
        $profile = auth()->guard('service-center')->user();
        // 1. Base Query with Tenant Isolation
        $query = ServiceTicket::query()->where('service_center_id', $profile->service_center_id) // Change if required
                ->where('engineer_id', $profile->id)->where('tenant_id', getTenantId());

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

        return view('servicecenter.engineer.tickets', compact('tickets', 'serviceCenters', 'productSerialNumbers'));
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
                'service_center_id' => 'nullable|exists:service_centers,id',
                // FIX: Validation updated to match DB ENUM
                'priority' => 'required|in:Low,Medium,High,Urgent', 
                'bill_photo' => 'nullable|image|max:2048',
            ]);

            $validated['ticket_number'] = 'TK' . strtoupper(uniqid());
            $validated['status'] = 'open';
            $validated['tenant_id'] = getTenantId();

            // Map address to customer_address
            $validated['customer_address'] = $validated['address'];
            unset($validated['address']);

            if (Auth::check()) {
                $validated['created_by'] = Auth::id();
            }

            if ($request->hasFile('bill_photo')) {
                $validated['bill_photo'] = $request->file('bill_photo')->store('tickets/bills', 'public');
            }

            // ServiceTicket::create($validated);
            $ticket = ServiceTicket::create($validated);
            $this->logTicketTrail($ticket, 'created');

            return redirect()->route('service-center.engineer.tickets')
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

        $ticket->load(['serviceCenter', 'engineer','feedbackLogs']);
        
        $serviceCenters = ServiceCenter::where('status', 'active')->get(['id', 'service_center_name']);
        $engineers = ServiceCenterStaff::where('status', 'active')->get(['id', 'full_name', 'specialization']);

        return view('servicecenter.engineer.ticket-show', compact('ticket', 'serviceCenters', 'engineers'));
    }

    public function update(Request $request, ServiceTicket $ticket)
    {
        if ($ticket->tenant_id !== getTenantId()) {
            abort(403, 'Unauthorized access.');
        }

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
       

        $validated['updated_by'] = auth()->id();

        // $ticket->update($validated);
        $ticket->update($validated);
        $this->logTicketTrail($ticket, 'updated');

        return redirect()->route('service-center.engineer.tickets.show', $ticket->id)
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

        $this->logTicketTrail($ticket, 'reassigned_service_center');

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

        $this->logTicketTrail($ticket, 'reassigned_engineer');

        return redirect()->back()->with('status', 'Engineer reassigned successfully!');
    }

     
    public function updateSCNote(Request $request, ServiceTicket $ticket)
    {
        DB::beginTransaction();

        try {
            $profile = auth()->guard('service-center')->user();

            // Tenant Isolation Check
            if ($ticket->tenant_id !== getTenantId()) {
                abort(403, 'Unauthorized access.');
            }

            // Validation
            $validated = $request->validate([
                'admin_note' => 'nullable|string',
            ]);

            // Update Ticket
            // $ticket->update([
            //     'admin_note' => $validated['admin_note'],
            //     'updated_by' => $profile->id,
            // ]);

            // Feedback Log Entry
            if (!empty($validated['admin_note'])) {
                ServiceTicketsEngFeedbackLog::create([
                    'tenant_id'         => getTenantId(),
                    'service_ticket_id' => $ticket->id,
                    'by'                => 'eng',
                    'name'              => $profile->full_name,
                    'by_id'             => $profile->id,
                    'date'              => now()->toDateString(),
                    'feedback'          => $validated['admin_note'],
                ]);
            }

            // Trail Log
            $this->logTicketTrail($ticket, 'admin_note_updated');

            DB::commit();

            return redirect()->back()->with('status', 'Admin note updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Update SC Note Error', [
                'ticket_id' => $ticket->id,
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
            ]);

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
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

        $this->logTicketTrail($ticket, 'closed');

        return redirect()->back()->with('status', 'Ticket closed successfully!');
    }

    // ************************************udpate trails*********
    // ============================================================
    // 👇 YEH HAI WO CENTRAL FUNCTION JO SAB JAGAH CALL HOGA
    // ============================================================
    private function logTicketTrail(ServiceTicket $ticket, string $action): void
    {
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
                'created_by'                 => auth()->id(),
                'updated_by'                 => auth()->id(),
            ]);
        } catch (\Exception $e) {
            // Agar trail save karne mein error aaye, toh main process fail na ho, bas log kar do
            Log::error('Failed to create ServiceTicketTrail: ' . $e->getMessage());
        }
    }

    // ******************************************************

}