<?php

namespace App\Repositories\Admin;

use App\Models\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Repositories\Admin\ClientRepositoryInterface;
use App\Models\FsrClients;
use App\Models\fsr\FsrNewClient;
use App\Models\fsr\FsrClientRole;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
class ClientRepository implements ClientRepositoryInterface
{
    /**
     * @inheritDoc
     */
    protected $actionTrailRepository;

    public function __construct( ActionTrailRepositoryInterface $actionTrailRepository)
    {

    $this->actionTrailRepository = $actionTrailRepository;
    }

    /*public function all()
    {
        $tenantId = getTenantId();
        return FsrClients::latest()->where('tenant_id', $tenantId)->get();
    }*/

     public function all()
    {
        return FsrNewClient::latest()->get();
    }

  
    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                //   ->orWhere('master_distributor', 'like', "%{$search}%")
                //   ->orWhere('national_distributor', 'like', "%{$search}%")
                //   ->orWhere('zonal_distributor', 'like', "%{$search}%")
                //   ->orWhere('super_distributor', 'like', "%{$search}%")
                //   ->orWhere('super_distributor_name', 'like', "%{$search}%")
                //   ->orWhere('retailer', 'like', "%{$search}%")
                //   ->orWhere('mini_retailer', 'like', "%{$search}%")
                ->orWhere('fullname', 'like', "%{$search}%")
                ->orWhere('mobile', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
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

   /* public function paginate($perPage = 20, array $filters = [], $sortBy = 'created_at', $sortDir = 'desc')
    {
        $tenantId = getTenantId();
       // $query = FsrClients::where('tenant_id', $tenantId);
        $query = FsrNewClient::where('tenant_id', $tenantId);
        $query = $this->applyFilters($query, $filters);
         
        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }*/

    public function paginate($perPage = 20, array $filters = [], $sortBy = 'created_at', $sortDir = 'desc', $roleId = null)
    {
        $tenantId = getTenantId();
        $query = FsrNewClient::with('role')->where('tenant_id', $tenantId);
       
        if (!empty($roleId)) {
            $query->where('role_id', $roleId);
        }
        $query->whereHas('role', function ($q) {
            $q->where('role_status', 'ACTIVE');
        });

        $query = $this->applyFilters($query, $filters);

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }

   

    /*public function getFiltered(array $filters = [], $sortBy = 'created_at', $sortDir = 'desc')
    {
        $tenantId = getTenantId();
        $query = FsrNewClient::where('tenant_id', $tenantId);
        $query = $this->applyFilters($query, $filters);
        
        return $query->orderBy($sortBy, $sortDir)->get();
    }*/

    public function getFiltered(array $filters = [], $sortBy = 'created_at', $sortDir = 'desc',  $roleId = null)
    {
        $query = FsrNewClient::with('role');

        if (!empty($roleId)) {
            $query->where('role_id', $roleId);
        }

        $query->whereHas('role', function ($q) {
            $q->where('role_status', 'ACTIVE');
        });

        $query = $this->applyFilters($query, $filters);

        return $query->orderBy($sortBy, $sortDir)->get();
    }

    /**
     * @inheritDoc
     */
   /* public function find($id)
    {
        $tenantId = getTenantId();
        return FsrNewClient::where('tenant_id', $tenantId)->findOrFail($id);
    } */

    public function find($id)
    {
        return FsrNewClient::with('role')->findOrFail($id);
    }

    /**
     * @inheritDoc
     */
    /*public function create(array $data)
    {   
        $tenantId = getTenantId();
        $FsrNewClients = FsrNewClient::where('tenant_id', $tenantId)->create($data);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'fsr_new_clients',
            'reference_id' => $FsrNewClients->id,
            'action'       => 'add',
            
            'details'      => $FsrNewClients->toArray(),
        ]);
        return $FsrNewClients;
    }*/

    public function create(array $data)
    {
        if (!empty($data['role_id'])) {

            $role = FsrClientRole::find($data['role_id']);

            if ($role) {
                $data['role_name'] = $role->role_name;
            }
        }

        $client = FsrNewClient::create($data);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'fsr_new_clients',
            'reference_id' => $client->id,
            'action'       => 'add',
            'details'      => $client->toArray(),
        ]);

        return $client;
    }

    /**
     * @inheritDoc
     */
    /*public function update($id, array $data)
    {
        $client = $this->find($id);
        $oldData = $client->toArray();
        $client->update($data);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'fsr_new_clients',
            'reference_id' => $client->id,
            'action'       => 'edit',
            'old_details'  => $oldData,
            'details'      => $client->toArray(),
        ]);

        return $client;
    }*/

    public function update($id, array $data)
    {
        $client = $this->find($id);

        $oldData = $client->toArray();

        if (!empty($data['role_id'])) {

            $role = FsrClientRole::find($data['role_id']);

            if ($role) {
                $data['role_name'] = $role->role_name;
            }
        }

        $client->update($data);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'fsr_new_clients',
            'reference_id' => $client->id,
            'action'       => 'edit',
            'old_details'  => $oldData,
            'details'      => $client->toArray(),
        ]);

        return $client;
    }

    /**
     * @inheritDoc
     */
    /*public function delete($id)
    {
        $tenantId = getTenantId();
        $client = FsrNewClient::where('tenant_id', $tenantId)
        ->findOrFail($id);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'fsr_new_clients',
            'reference_id' => $id,
            'action'       => 'delete',
            'old_details'  => $client,
        
        ]); 

      return $client->delete();
    }*/

    public function delete($id)
    {
        $client = FsrNewClient::findOrFail($id);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'fsr_new_clients',
            'reference_id' => $id,
            'action'       => 'delete',
            'old_details'  => $client->toArray(),
        ]);

            $client->deleted_by = auth()->id();
           $client->save();

        return $client->delete();
    }

}