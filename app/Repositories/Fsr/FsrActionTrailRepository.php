<?php
namespace App\Repositories\Fsr;

use App\Models\fsr\FsrActionTrail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Repositories\Fsr\FsrActionTrailRepositoryInterface;

class FsrActionTrailRepository implements FsrActionTrailRepositoryInterface
{
    public function storeActionTrail(array $data)
    {
        DB::beginTransaction();
     
        try {
            
            $actionTrail = FsrActionTrail::create([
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