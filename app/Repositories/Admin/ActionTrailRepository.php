<?php
namespace App\Repositories\Admin;

use App\Models\ActionTrail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class ActionTrailRepository implements ActionTrailRepositoryInterface
{
    public function storeActionTrail(array $data)
    {
        DB::beginTransaction();
        $tenantId = getTenantId();
        //  $tenantId = 1;


        try {

            $actionTrail = ActionTrail::create([
                'tenant_id'         => $tenantId,
                'table_name'         => $data['table_name'] ?? null,
                'reference_id'       => $data['reference_id'] ?? null,
                'action'             => $data['action'] ?? null,
                'updated_by'         => $data['updated_by'] ?? auth()->id(),
                'updated_by_role_id' => $data['updated_by_role_id'] ?? auth()->user()?->role_id,
                'old_details'        => $data['old_details'] ?? null,
                'details'            => $data['details'] ?? [],
                'status'             => $data['status'] ?? 'success',
            ]);

            DB::commit();

            return $actionTrail;

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('Action trail create failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            throw $e;
        }
    }
}