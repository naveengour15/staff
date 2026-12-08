<?php

namespace App\Repositories\Admin;

use App\Helpers\PermissionHelper;
use App\Models\Employee;
use App\Models\Ticket;
use App\Models\TicketTrail;
use App\Repositories\Admin\TicketTrailRepositoryInterface;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class TicketTrailRepository implements TicketTrailRepositoryInterface
{
    protected $actionTrailRepository;

    public function __construct( ActionTrailRepositoryInterface $actionTrailRepository)
    {
    $this->actionTrailRepository = $actionTrailRepository;
    }
    
    public function all()
    {
        $tenantId = getTenantId();
        return Ticket::with(['latestTrail.masterCategory', 'latestTrail.category', 'latestTrail.subCategory', 'latestTrail.ticketDescription', 'latestTrail.assignedEmployee', 'latestTrail.callCategoryRelation', 'client', 'createdBy', 'updatedBy'])->where('tenant_id', $tenantId)->latest()->get();
    }

    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                ->orWhere('register_mobile_no', 'like', "%{$search}%")
                ->orWhere('ticket_no', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%")
                ->orWhereRaw("DATE_FORMAT(created_at, '%d %b %Y') LIKE ?",
                    ["%{$search}%"])
                ->orWhereHas('client', function($q2) use ($search) {
                    $q2->where('shop_name', 'like', "%{$search}%")
                        ->orWhere('retailer', 'like', "%{$search}%")
                        ->orWhere('master_distributor', 'like', "%{$search}%")
                        ->orWhere('national_distributor', 'like', "%{$search}%")
                        ->orWhere('zonal_distributor', 'like', "%{$search}%")
                        ->orWhere('super_distributor', 'like', "%{$search}%")
                        ->orWhere('super_distributor_name', 'like', "%{$search}%")
                        ->orWhere('mini_retailer', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('latestTrail', function($q3) use ($search) {
                    $q3->where('calling_mobile_no', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('call_type', 'like', "%{$search}%")
                        ->orWhere('remark', 'like', "%{$search}%");
                })
                ->orWhereHas('latestTrail.masterCategory', function($q4) use ($search) {
                    $q4->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('latestTrail.category', function($q5) use ($search) {
                    $q5->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('latestTrail.subCategory', function($q6) use ($search) {
                    $q6->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('latestTrail.assignedEmployee', function($q8) use ($search) {
                    $q8->where('full_name', 'like', "%{$search}%");
                })
                ->orWhereHas('latestTrail.callCategoryRelation', function($q9) use ($search) {
                    $q9->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('createdBy', function($q10) use ($search) {
                    $q10->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('updatedBy', function($q11) use ($search) {
                    $q11->where('name', 'like', "%{$search}%");
                })
                    ->orWhereHas('latestTrail.ticketDescription', function($q12) use ($search) {
                    $q12->where('description', 'like', "%{$search}%");
                });

                

            });
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }
        return $query;
    }

    public function paginate($perPage = 20, array $filters = [], $sortBy = 'created_at', $sortDir = 'desc')
    {
        $tenantId = getTenantId();
        $query = Ticket::with(['latestTrail.masterCategory', 'latestTrail.category', 'latestTrail.subCategory', 'latestTrail.ticketDescription', 'latestTrail.assignedEmployee', 'latestTrail.callCategoryRelation', 'client', 'createdBy', 'updatedBy'])->where('tenant_id', $tenantId);
       
        $loginEmployee = Employee::where('phone', auth()->user()?->mobile)->where('tenant_id', $tenantId)->first();

           
        $user = auth()->user();
        if ($user && $user->role_id != 1) {
            if ($loginEmployee) {
                $query->where('reassign', $loginEmployee->id);
            } else {
               // $query->whereRaw('1 = 0');
            }
        }
        $query = $this->applyFilters($query, $filters);
           
      
        //$paginator = $query->orderByRaw("FIELD(status, 'open', 'close')")->orderBy($sortBy, $sortDir)->paginate($perPage);
        $paginator = $query->orderByRaw("CASE
            WHEN status = 'open' AND DATE(created_at) = CURDATE() THEN 1
            WHEN status = 'open' THEN 2
            WHEN status = 'close' AND DATE(created_at) = CURDATE() THEN 3
            WHEN status = 'close' THEN 4
            ELSE 5
        END")
    ->orderBy($sortBy, $sortDir)
    ->paginate($perPage);

        $mobileNumbers = $paginator->getCollection()->pluck('register_mobile_no')->unique();
        $openMobiles = Ticket::whereIn('register_mobile_no', $mobileNumbers)
            ->where('status', 'open')
            ->where('tenant_id', $tenantId)
            ->pluck('register_mobile_no')
            ->toArray();

         if ($user->role_id != 1 && $loginEmployee) {

             $openMobiles = Ticket::whereIn('reassign', [$loginEmployee->id])
            ->where('tenant_id', $tenantId)
            ->where('status', 'open')
            ->pluck('reassign')
            ->toArray();

                $paginator->getCollection()->transform(function ($ticket) use ($openMobiles) {
                    $ticket->has_open_ticket = in_array($ticket->reassign, $openMobiles);
                    return $ticket;
                });
            return $paginator;
        }

        $paginator->getCollection()->transform(function ($ticket) use ($openMobiles) {
            $ticket->has_open_ticket = in_array($ticket->register_mobile_no, $openMobiles);
            return $ticket;
        });

        return $paginator;
    }

    public function getFiltered(array $filters = [], $sortBy = 'created_at', $sortDir = 'desc')
    {
        $tenantId = getTenantId();
        $query = Ticket::with(['latestTrail.masterCategory', 'latestTrail.category', 'latestTrail.subCategory', 'latestTrail.ticketDescription', 'latestTrail.assignedEmployee', 'latestTrail.callCategoryRelation', 'client', 'createdBy', 'updatedBy'])->where('tenant_id', $tenantId);

        $loginEmployee = Employee::where('phone', auth()->user()?->mobile)->where('tenant_id', $tenantId)->first();
        $user = auth()->user();
        if ($user && $user->role_id != 1) {
            if ($loginEmployee) {
                $query->where('reassign', $loginEmployee->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        } else {
            if ($loginEmployee) {
                $allowedEmployeeIds = PermissionHelper::getDepartmentEmployee();
                if (!empty($allowedEmployeeIds)) {
                    $query->whereIn('reassign', $allowedEmployeeIds);
                }
            }
        }

        $query = $this->applyFilters($query, $filters);
        
        return $query->orderBy($sortBy, $sortDir)->get();
    }

    public function getHistory($ticketId)
    {
        $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        $user = auth()->user();
        if ($user && $user->role_id != 1) {
            return TicketTrail::with(['masterCategory', 'category', 'subCategory', 'ticketDescription', 'assignedEmployee', 'callCategoryRelation', 'user'])
                ->where('ticket_id', $ticketId)
                ->whereIn('reassign',$allowedEmployeeIds)
                ->where('tenant_id', $tenantId)
                ->latest()
                ->get();
        }

        return TicketTrail::with(['masterCategory', 'category', 'subCategory', 'ticketDescription', 'assignedEmployee', 'callCategoryRelation', 'user'])
        ->where('ticket_id', $ticketId)
        ->where('tenant_id', $tenantId)
        ->latest()
        ->get();

    }

    public function find($id)
    {
        $tenantId = getTenantId();
        return TicketTrail::where('tenant_id', $tenantId)->findOrFail($id);
    }

    public function create(array $data)
    {
        $data['tenant_id'] = getTenantId();
        $trail = TicketTrail::create($data);
        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'ticket_trails',
            'reference_id' => $trail->id,
            'action'       => 'add',
            'details'      => $trail->toArray(),
        ]);
        return $trail;
    }

    public function update($id, array $data)
    {
        $tenantId = getTenantId();
        $trail = TicketTrail::where('tenant_id', $tenantId)->find($id);
        $oldData = $trail->toArray();
        $trail->update($data);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'ticket_trails',
            'reference_id' => $trail->id,
            'action'       => 'edit',
            'old_details'  => $oldData,
            'details'      => $trail->toArray(),
        ]);
        return $trail;
    }

    public function delete($id)
    {
        $tenantId = getTenantId();
        $ticket = Ticket::where('tenant_id', $tenantId)->findOrFail($id);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'tickets',
            'reference_id' => $id,
            'action'       => 'delete',
            'old_details'  => $ticket->toArray(),
        
        ]);   

        return $ticket->delete();
    }
}
