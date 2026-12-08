<?php

namespace App\Repositories\Admin;

use App\Models\Employee;
use App\Models\Offboarding;
use Illuminate\Support\Facades\Log;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class OffboardingRepository implements OffboardingRepositoryInterface
{
    protected $actionTrailRepository;

    public function __construct(ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function autoUpdateEmployeeExited()
    {
        try {
            $tenantId = getTenantId();
            $employees = Employee::where('tenant_id', $tenantId)
                 ->where('status', 'notice_period')
                 ->whereIn('id', function ($query) use ($tenantId) {
                    $query->select('employee_id')
                        ->from('offboardings')
                        ->where('tenant_id', $tenantId)
                        ->whereDate('last_working_day', '<', now()->toDateString());
                })
                ->get();

            $updated = 0;

            foreach ($employees as $employee) {

                $oldData = $employee->toArray();

                $employee->update([
                    'status' => 'exited'
                ]);

                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'employees',
                    'reference_id' => $employee->id,
                    'action'       => 'edit',
                    'old_details'  => $oldData,
                    'details'      => $employee->fresh()->toArray(),
                    'status'       => 'success',
                ]);

                Offboarding::where('tenant_id', $tenantId)
                    ->where('employee_id', $employee->id)
                    ->where('status', '!=', 'settled')
                    ->update([
                        'status' => 'complete'
                    ]);

                $updated++;
            }

            return [
                'status'        => 'success',
                'message'       => "{$updated} employees updated successfully",
                'updated_count' => $updated
            ];

        } catch (\Exception $e) {

            Log::error('Employee auto-exit update failed', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
                'time'  => now(),
            ]);

            return [
                'status'  => 'error',
                'message' => 'Something went wrong while updating employees',
                'error'   => $e->getMessage(),
            ];
        }
    }
}