<?php

namespace App\Repositories\Admin;

use App\Models\Customer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Repositories\Admin\CustomerRepositoryInterface;
use App\Models\fsr\FsrCustomerEmiPending;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
class CustomerRepository implements CustomerRepositoryInterface
{
 
    protected $actionTrailRepository;

    public function __construct( ActionTrailRepositoryInterface $actionTrailRepository)
    {

    $this->actionTrailRepository = $actionTrailRepository;
    }

    // public function all()
    // {
    //     $tenantId = getTenantId();
    //     return FsrCustomerEmiPending::latest()->where('tenant_id', $tenantId)->get();
    // }

    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
             if ($filters['status'] === 'PENDING') {
                $query->where(function($q) {
                    $q->where('emi_status', 'PENDING');
                });
            } elseif ($filters['status'] === 'PAID') {
                $query->where('emi_status', 'PAID');
            }
        }

        if (!empty($filters['from_date'])) {
            $query->whereDate('emi_date', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('emi_date', '<=', $filters['to_date']);
        }

        return $query;
    }

    public function paginate($perPage = 20, array $filters = [], $sortBy = 'created_at', $sortDir = 'desc')
    {
       
        $query = FsrCustomerEmiPending::where('emi_status', 'PENDING');
        $query = $this->applyFilters($query, $filters);
        
        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }

    // public function getFiltered(array $filters = [], $sortBy = 'created_at', $sortDir = 'desc')
    // {
    //     $tenantId = getTenantId();
    //     $query = FsrCustomerEmiPending::where('tenant_id', $tenantId);
    //     $query = $this->applyFilters($query, $filters);
        
    //     return $query->orderBy($sortBy, $sortDir)->get();
    // }

    // /**
    //  * @inheritDoc
    //  */
    // public function find($id)
    // {
    //     $tenantId = getTenantId();
    //     return FsrCustomerEmiPending::where('tenant_id', $tenantId)->findOrFail($id);
    // }

    // /**
    //  * @inheritDoc
    //  */
    // public function create(array $data)
    // {   
    //     $tenantId = getTenantId();
    //     $FsrCustomerEmiPending = FsrCustomerEmiPending::where('tenant_id', $tenantId)->create($data);

    //     $this->actionTrailRepository->storeActionTrail([
    //         'table_name'   => 'fsr_Customers',
    //         'reference_id' => $FsrCustomerEmiPending->id,
    //         'action'       => 'add',
            
    //         'details'      => $FsrCustomerEmiPending->toArray(),
    //     ]);
    //     return $FsrCustomerEmiPending;
    // }

    // /**
    //  * @inheritDoc
    //  */
    // public function update($id, array $data)
    // {
    //     $Customer = $this->find($id);
    //     $oldData = $Customer->toArray();
    //     $Customer->update($data);

    //     $this->actionTrailRepository->storeActionTrail([
    //         'table_name'   => 'fsr_Customers',
    //         'reference_id' => $Customer->id,
    //         'action'       => 'edit',
    //         'old_details'  => $oldData,
    //         'details'      => $Customer->toArray(),
    //     ]);

    //     return $Customer;
    // }

    // /**
    //  * @inheritDoc
    //  */
    // public function delete($id)
    // {
    //     $tenantId = getTenantId();
    //     $Customer = FsrCustomerEmiPending::where('tenant_id', $tenantId)
    //     ->findOrFail($id);

    //     $this->actionTrailRepository->storeActionTrail([
    //         'table_name'   => 'fsr_Customers',
    //         'reference_id' => $id,
    //         'action'       => 'delete',
    //         'old_details'  => $Customer,
        
    //     ]); 

    //   return $Customer->delete();
    // }
}