<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\TicketTrailRepositoryInterface;
use App\Models\Ticket;
use App\Models\TicketTrail;
use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;
use App\Models\CallCategory;
use App\Models\TicketDescription;
use App\Models\MasterTicketCategory;
use App\Models\TicketCategory;
use App\Models\TicketSubcategory;
use App\Models\FsrClients;
use App\Models\Employee;
use App\Repositories\Admin\WhatsAppReporitoryInterface;
use App\Repositories\Admin\ActionTrailRepositoryInterface;


class TicketTrailController extends Controller
{
    protected $repository;
    private $whatsAppRepository;
    protected $actionTrailRepository;

    public function __construct(TicketTrailRepositoryInterface $repository,WhatsAppReporitoryInterface $whatsAppRepository,ActionTrailRepositoryInterface $actionTrailRepository) {
        $this->repository = $repository;
        $this->whatsAppRepository = $whatsAppRepository;
        $this->actionTrailRepository = $actionTrailRepository;
    }
    

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tenantId = getTenantId();

        if ($request->ajax()) {


            $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');
           
            $trails = $this->repository->paginate(20, $filters, $sortBy, $sortDir);

            return response()->json($trails);
        }

        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

        $employeesQuery = Employee::whereIn('status', ['active', 'probation', 'notice_period'])
            ->where('tenant_id', $tenantId)
            ->select('id', 'full_name','phone')->orderBy('full_name');

        // $admin = auth()->user();
        // if ($admin->role_id != 1) {
        //     $departmentId = PermissionHelper::getEmployeeDepartmentId();
        //     $employeesQuery->where('department_id', $departmentId);
        // }


        $data = [
            'call_categories' => CallCategory::where('tenant_id', $tenantId)->pluck('name', 'id'),
            'master_categories' => MasterTicketCategory::where('tenant_id', $tenantId)->pluck('name', 'id'),
            'categories' => [], // Will be loaded dynamically
            'sub_categories' => [], // Will be loaded dynamically
            'descriptions' => [], // Will be loaded dynamically
            'employees' => $employeesQuery->get()
        ];

        return view('admin.tickettrail.index', $data);
    }

    public function getCategories($masterId)
    {
        $tenantId = getTenantId();
        $categories = TicketCategory::where('master_category_id', $masterId)
                    ->where('tenant_id', $tenantId)
                    ->pluck('name', 'id');
        return response()->json($categories);
    }

    public function getSubcategories($categoryId)
    {
        $tenantId = getTenantId();
        $subcategories = TicketSubcategory::where('ticket_category_id', $categoryId)
            ->where('tenant_id', $tenantId)
            ->pluck('name', 'id');
        return response()->json($subcategories);
    }

    public function getTicketDescriptions(Request $request)
    {
        $tenantId = getTenantId();
        $descriptions = TicketDescription::where('master_category_id', $request->master_id)
            ->where('ticket_category_id', $request->category_id)
            ->where('ticket_subcategory_id', $request->subcategory_id)
            ->where('tenant_id', $tenantId)
            ->pluck('description', 'id');
        return response()->json($descriptions);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'register_mobile_no' => 'required|string|max:15',
            'calling_mobile_no' => 'nullable|string|max:15',
            'call_category' => 'nullable|integer',
            'call_type' => 'nullable|string|in:Inbound,Outbound',
            'status' => 'required|string|in:open,close',
            'master_category_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',
            'sub_category_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'remark' => 'nullable|string',
            'reassign' => 'nullable|integer',
            'shop_name' => 'nullable|string|max:255',
            'client_name' => 'nullable|string|max:255',
        ]);

        return \DB::transaction(function () use ($validated) {
            // 1. Client Handling remove
           
       $tenantId = getTenantId();
       $client = FsrClients::where('mobile', $validated['register_mobile_no'])->where('tenant_id', $tenantId)->first();

       if (!$client) {
            $client = new FsrClients([
                'mobile'    => $validated['register_mobile_no'],
                'shop_name' => $validated['shop_name'] ?? '',
                'retailer'  => $validated['client_name'] ?? '',
                'client_type' => 'new',
                'updated_by' => auth()->id(),
                'tenant_id'=> $tenantId,
            ]);

            $client->save();
        }

        // if (!$client) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Client not found. Please enter a valid registered mobile number.'
        //     ], 404);
        // }

            // 2. Ticket Handling
            $ticket = Ticket::where('register_mobile_no', $validated['register_mobile_no'])->where('tenant_id', $tenantId)->latest()->first();
            
            $trailData = $validated;
            unset($trailData['shop_name']);
            unset($trailData['client_name']);
            $trailData['updated_by_id'] = auth()->id();
            $trailData['updated_at'] = now();

            if (!$ticket || $ticket->status === 'close') {
                // Scenario: No ticket OR Latest Ticket is Closed -> Create a NEW Ticket and NEW Trail
                $ticket = Ticket::create([
                    'ticket_no'          => $this->generateTicketNo(), // generate unique ticket no
                    'register_mobile_no' => $validated['register_mobile_no'],
                    'reassign' => $validated['reassign'],
                    'status' => $validated['status'],
                    'created_at' => now(),
                    'created_by_id'=> auth()->id(),
                    'tenant_id'=> $tenantId,
                ]);

                $trailData['ticket_id'] = $ticket->id;
                $trailData['create_by'] = auth()->id();
                $trailData['created_at'] = now();
                $trailData['tenant_id'] = $tenantId;
                $trail = $this->repository->create($trailData);
                $message = 'New ticket session created successfully';

                // Send WhatsApp message if ticket is closed immediately
                $mobileNum = !empty($validated['calling_mobile_no'])
                    ? $validated['calling_mobile_no']
                    : (!empty($validated['register_mobile_no'])
                        ? $validated['register_mobile_no']
                        : null);

                if ($mobileNum) {
                    $parameters = [
                        [
                            'name'  => 'app_name',
                            'value' => 'FSRSCORE App',
                        ]
                    ];

                    $this->whatsAppRepository->sendWhatsAppMessage(
                        $mobileNum,
                        'CHALO_FSR_TICKET_FEEDBACK',
                        $parameters,
                        []
                    );
                }
                // Update the ticket's updated_by_id if the ticket was closed immediately
                if ($ticket->status === 'close') {
                    $ticket->update(['updated_by_id' => auth()->id()]);
                }

                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'tickets',
                    'reference_id' => $ticket->id,
                    'action'       => 'add',
                    'details'      => $ticket->toArray(),
                ]);

            } else {
                // Scenario: Open Ticket -> Create a NEW Trail for the existing Ticket and update Ticket
                $oldData = $ticket->toArray();
                $ticket->update([
                    'reassign' => $validated['reassign'],
                    'status' => $validated['status'],
                ]);

                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'tickets',
                    'reference_id' => $ticket->id,
                    'action'       => 'edit',
                    'old_details'  => $oldData,
                    'details'      => $ticket->toArray(),
                ]);

                $trailData['ticket_id'] = $ticket->id;
                $trailData['create_by'] = auth()->id();
                $trailData['created_at'] = now();
                $trailData['tenant_id'] = $tenantId;
                $trail = $this->repository->create($trailData);
                $message = 'New trail entry added to existing open ticket';
            }

            session()->flash('success', $message);
            return response()->json([
                'success' => true,
                'message' => $message,
                'trail' => $trail
            ]);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tenantId = getTenantId();
        $trail = $this->repository->where('tenant_id', $tenantId)->find($id);
        if (request()->ajax()) {
            return response()->json(['success' => true, 'trail' => $trail]);
        }
        return view('admin.tickettrail.show', compact('trail'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tenantId = getTenantId();
        $trail = TicketTrail::with('client')->where('tenant_id', $tenantId)->findOrFail($id);
        if (request()->ajax()) {
            return response()->json(['success' => true, 'trail' => $trail]);
        }
        return view('admin.tickettrail.edit', compact('trail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'register_mobile_no' => 'required|string|max:15',
            'calling_mobile_no' => 'nullable|string|max:15',
            'call_category' => 'nullable|integer',
            'call_type' => 'nullable|string|in:Inbound,Outbound',
            'status' => 'required|string|in:open,close',
            'master_category_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',
            'sub_category_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'remark' => 'nullable|string',
            'reassign' => 'nullable|integer',
            'shop_name' => 'nullable|string|max:255',
        ]);

        return \DB::transaction(function () use ($validated, $id) {
            
            $tenantId = getTenantId();
            $existingTrail = TicketTrail::with('ticket')->where('tenant_id', $tenantId)->findOrFail($id);
            
            $trailData = $validated;
            unset($trailData['shop_name']);
            unset($trailData['client_name']);
            $trailData['updated_by_id'] = auth()->id();

            if ($existingTrail->status === 'open' && $existingTrail->ticket && $existingTrail->ticket->status === 'open') {
                // Scenario: Editing an OPEN trail on an OPEN ticket -> Create a NEW trail entry
                $trailData['ticket_id'] = $existingTrail->ticket_id;
                $trailData['create_by'] = auth()->id();
                $trailData['created_at'] = now();
                $trailData['updated_at'] = now();
                $trailData['tenant_id'] = $tenantId;
                
                
                $trail = $this->repository->create($trailData);
                $message = 'New trail entry created and history updated';
            } else {
                // Scenario: Editing a CLOSED trail or a trail on a CLOSED ticket -> Just update the existing record
                $trail = $this->repository->update($id, $trailData);
                $message = 'Trail and history updated successfully';
            }

            $ticket = $existingTrail->ticket;

            $statusChangedToClose = $ticket && $ticket->status === 'open' && $validated['status'] === 'close';

            if ($statusChangedToClose) 
            {
                $mobileNum = !empty($existingTrail->calling_mobile_no)
                    ? $existingTrail->calling_mobile_no
                    : $existingTrail->register_mobile_no;
                $parameters = [
                   [
                    'name' => 'app_name',
                    'value' => 'FSRSCORE App',
                   ]
                ];
                $this->whatsAppRepository->sendWhatsAppMessage($mobileNum, 'CHALO_FSR_TICKET_FEEDBACK',$parameters,[]);

                if ($existingTrail->ticket) {
                    $existingTrail->ticket->update([
                        'updated_by_id' => auth()->id(),
                    ]);
                }
                
            }

            // Always synchronize with the parent Ticket
            if ($existingTrail->ticket) {
                $existingTrail->ticket->update([
                    'reassign' => $validated['reassign'],
                    'status' => $validated['status'],
                ]);
            }

            session()->flash('success', $message);
            return response()->json([
                'success' => true,
                'message' => $message,
                'trail' => $trail
            ]);
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tenantId = getTenantId();
         $trail = TicketTrail::where('tenant_id', $tenantId)->findOrFail($id);
        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'ticket_trails',
            'reference_id' => $id,
            'action'       => 'delete',
            'old_details'  => $trail->toArray(),
        
        ]);  
        $deleted = TicketTrail::where('tenant_id', $tenantId)->delete($id);
        if (request()->ajax()) {
            return response()->json([
                'success' => $deleted,
                'message' => $deleted ? 'Trail deleted successfully' : 'Failed to delete trail'
            ]);
        }
        return redirect()->route('admin.ticket-trails.index')->with('success', 'Trail deleted successfully.');
    }

    public function getHistory($id)
    {
        $user = auth()->user();
        $tenantId = getTenantId();
        if ($user && $user->role_id != 1) {
            $loginEmployee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();
            $ticket = Ticket::where('tenant_id', $tenantId)->findOrFail($id);
            if (!$loginEmployee || $ticket->reassign != $loginEmployee->id) {
                abort(403, 'Unauthorized action.');
            }
        }
        $history = $this->repository->getHistory($id);
        return response()->json(['success' => true, 'history' => $history]);
    }

  

    public function searchClientByMobile(Request $request)
    {
        $mobile = $request->mobile;
        $tenantId = getTenantId();

        $client = FsrClients::where('mobile', $mobile)->where('tenant_id', $tenantId)->select(
                'shop_name',
                'retailer',
                'mini_retailer',
                'distributor_name',
                'super_distributor_name'
            )->first();

        $fullName = '';

        if ($client) {
            $fullName =
                $client->retailer ??
                $client->mini_retailer ??
                $client->distributor_name ??
                $client->super_distributor_name ??
                '';
        }

        return response()->json([
            'success' => true,
            'exists' => $client ? true : false,
            'shop_name' => $client ? $client->shop_name : '',
            'full_name' => $fullName
        ]);
    }


    public function export(Request $request)
    {
        $tenantId = getTenantId();
        $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        $trails = $this->repository->getFiltered($filters, $sortBy, $sortDir);
        
        $callCategories = CallCategory::where('tenant_id', $tenantId)->pluck('name', 'id');

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="ticket_trails_' . date('Y-m-d_His') . '.csv"',
        ];

        $callback = function() use ($trails, $callCategories) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['ID', 'Shop Name', 'Reg. Mobile', 'Call Mobile', 'Call Category', 'Call Type', 'Status', 'Master Category', 'Category', 'Sub Category', 'Description', 'Remark', 'Reassigned To', 'Date']);

            foreach ($trails as $ticket) {
                $latest = $ticket->latestTrail;
                fputcsv($file, [
                    $ticket->id,
                    $ticket->client ? $ticket->client->shop_name : ($latest ? ($latest->shop_name ?? '') : ''),
                    $ticket->register_mobile_no,
                    $latest ? ($latest->calling_mobile_no ?? '') : '',
                    $latest && $latest->callCategoryRelation ? $latest->callCategoryRelation->name : '',
                    $latest ? ($latest->call_type ?? '') : '',
                    strtoupper($ticket->status),
                    $latest && $latest->masterCategory ? $latest->masterCategory->name : '',
                    $latest && $latest->category ? $latest->category->name : '',
                    $latest && $latest->subCategory ? $latest->subCategory->name : '',
                    $latest && $latest->ticketDescription ? $latest->ticketDescription->description : ($latest ? ($latest->description ?? '') : ''),
                    $latest ? ($latest->remark ?? '') : '',
                    $latest && $latest->assignedEmployee ? $latest->assignedEmployee->full_name : ($latest ? ($latest->reassign ?? '') : ''),
                    $ticket->created_at ? $ticket->created_at->format('d-M-Y H:i') : '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function generateTicketNo(): string
    {
        $tenantId = getTenantId();
        $lastTicket = Ticket::where('tenant_id', $tenantId)->latest('id')->first();
        $nextId = $lastTicket ? ($lastTicket->id + 1) : 1;
        return 'FSR' . str_pad($nextId, 2, '0', STR_PAD_LEFT);
    }

}
