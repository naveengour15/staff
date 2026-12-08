<?php

namespace App\Repositories\Admin;

use App\Models\Employee;
use App\Models\PjpMonth;
use App\Models\PjpMonthDetail;
use App\Models\PjpMonthDetailTrail;
use App\Repositories\Admin\PjpRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Repositories\Admin\ActionTrailRepositoryInterface;


class PjpRepository implements PjpRepositoryInterface
{
    /**
     * Employee PJP Pagination
     */
    protected $actionTrailRepository;
    public function __construct( ActionTrailRepositoryInterface $actionTrailRepository)
    {

    $this->actionTrailRepository = $actionTrailRepository;
    }

    public function paginateForEmployee($employeeId, $perPage = 20)
    {
        $tenantId = getTenantId();
        return PjpMonth::with('details')
            ->where('tenant_id', $tenantId)
            ->where('employees_id', $employeeId)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Employee Month List
     */
    public function getEmployeeMonths($employeeId)
    {
        $tenantId = getTenantId();
        return PjpMonth::with('details')
            ->where('employees_id', $employeeId)
            ->where('tenant_id', $tenantId)
            ->latest()
            ->get();
    }

    /**
     * Find Single Month
     */
    public function findMonthWithDetails($id)
    {
        return PjpMonth::with('details')
            ->findOrFail($id);
    }

    /**
     * Store PJP
     */
    public function storePjp(
        array $validated,
        Employee $employee,
        $userId
    ) {

        return DB::transaction(function () use (
            $validated,
            $employee,
            $userId
        ) {

            //$tenantId = Auth::user()->tenant_id ?? 1;
            $tenantId = getTenantId();

            $currentMonth = $validated['month'];

            /*
            |--------------------------------------------------------------------------
            | Check Existing
            |--------------------------------------------------------------------------
            */

            $existingPjp = PjpMonth::where(
                    'employees_id',
                    $employee->id
                )
                ->where('tenant_id', $tenantId)
                ->where('month', $currentMonth)
                ->first();

            if ($existingPjp) {

                throw new \Exception(
                    'You have already created a PJP for ' .
                    $currentMonth
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Create Month
            |--------------------------------------------------------------------------
            */

            $month = PjpMonth::create([
                'tenant_id' => $tenantId,
                'employees_id' => $employee->id,
                'month' => $currentMonth,
                // 'status' => $validated['status'] ?? 'pending',
               
                'status' => 'pending',
                'reject_reason' =>
                    $validated['reject_reason'] ?? null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Create Details
            |--------------------------------------------------------------------------
            */

            $details = [];

            $hasAction = \Illuminate\Support\Facades\Schema::hasColumn('pjp_month_details', 'action');
            $hasUpdateBy = \Illuminate\Support\Facades\Schema::hasColumn('pjp_month_details', 'update_by');

            foreach ($validated['details'] as $detail) {
                $detailData = [
                    'tenant_id' => $tenantId,
                    'employees_id' => $employee->id,
                    'date' => $detail['date'],
                    'location' => $detail['location'],
                    'remark' => $detail['remark'] ?? null,
                ];
                
                if ($hasAction) {
                    $detailData['action'] = 'created';
                }
                if ($hasUpdateBy) {
                    $detailData['update_by'] = $userId;
                }
                
                $details[] = new PjpMonthDetail($detailData);
            }

            $month->details()->saveMany($details);

            /*
            |--------------------------------------------------------------------------
            | Create Trails
            |--------------------------------------------------------------------------
            */

            foreach ($details as $detail) {

                PjpMonthDetailTrail::create([
                    'tenant_id' => $detail->tenant_id,
                    'pjp_month_id' => $month->id,
                    'pjp_month_detail_id' => $detail->id,
                    'employees_id' => $detail->employees_id,
                    'date' => $detail->date,
                    'location' => $detail->location,
                    'remark' => $detail->remark,
                    'action' => 'created',
                    'updated_by' => $userId,
                ]);
            }

        

            /*
            |--------------------------------------------------------------------------
            | Audit Log
            |--------------------------------------------------------------------------
            */

            DB::table('audit_logs')->insert([
                'tenant_id' => $tenantId,
                'admin_user_id' => $userId,
                'action' => 'created',
                'model_type' => 'PjpMonth',
                'model_id' => $month->id,
                'changes' => json_encode($month->toArray()),
                'performed_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Success Log
            |--------------------------------------------------------------------------
            */

            Log::info('PJP Created Successfully', [
                'pjp_month_id' => $month->id,
                'employee_id' => $employee->id,
                'month' => $currentMonth,
                'created_by' => $userId,
            ]);

            return $month;
        });
    }

    /**
     * Update PJP
     */
    public function updatePjp(
        $id,
        array $validated,
        $userId
    ) {

        return DB::transaction(function () use (
            $id,
            $validated,
            $userId
        ) {

            $tenantId = getTenantId();
            $month = PjpMonth::findOrFail($id);
            $original = $month->toArray();
         
            /*
            |--------------------------------------------------------------------------
            | Update Month
            |--------------------------------------------------------------------------
            */

            $month->update([
                'status' =>
                    $validated['status'] ?? $month->status,
                'reject_reason' =>
                    $validated['reject_reason']
                    ?? $month->reject_reason,
            ]);

            

            /*
            |--------------------------------------------------------------------------
            | Update Details
            |--------------------------------------------------------------------------
            */

            if (!empty($validated['details'])) {

                foreach ($validated['details'] as $detailData) {

                    $detail = PjpMonthDetail::findOrFail(
                        $detailData['id']
                    );

                    $oldDetail = $detail->toArray();

                    $updateData = [
                        'date' => $detailData['date'],
                        'location' => $detailData['location'],
                        'remark' => $detailData['remark'] ?? null,
                    ];
                    
                    if (\Illuminate\Support\Facades\Schema::hasColumn('pjp_month_details', 'action')) {
                        $updateData['action'] = 'updated';
                    }
                    if (\Illuminate\Support\Facades\Schema::hasColumn('pjp_month_details', 'update_by')) {
                        $updateData['update_by'] = $userId;
                    }

                    $detail->update($updateData);

                    /*
                    |--------------------------------------------------------------------------
                    | Trail Entry
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $oldDetail['location'] !== $detailData['location'] ||
                        ($oldDetail['remark'] ?? null) !==
                            ($detailData['remark'] ?? null)
                    ) {
                        PjpMonthDetailTrail::create([
                            'tenant_id' => $detail->tenant_id,
                            'pjp_month_id' => $detail->pjp_month_id,
                            'pjp_month_detail_id' => $detail->id,
                            'employees_id' => $detail->employees_id,
                            'date' => $detail->date,
                            'location' => $detail->location,
                            'remark' => $detail->remark,
                            'action' => 'updated',
                            'updated_by' => $userId,
                        ]);
                    }

                 

                    /*
                    |--------------------------------------------------------------------------
                    | Detail Update Log
                    |--------------------------------------------------------------------------
                    */

                    Log::info('PJP Detail Updated', [
                        'pjp_month_detail_id' => $detail->id,
                        'updated_by' => $userId,
                        'before' => $oldDetail,
                        'after' => $detail->fresh()->toArray(),
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Audit Log
            |--------------------------------------------------------------------------
            */

            DB::table('audit_logs')->insert([
                'tenant_id'=>$tenantId,
                'admin_user_id' => $userId,
                'action' => 'updated',
                'model_type' => 'PjpMonth',
                'model_id' => $month->id,
                'changes' => json_encode([
                    'before' => $original,
                    'after' => $month->fresh()->toArray(),
                ]),
                'performed_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Success Log
            |--------------------------------------------------------------------------
            */

            Log::info('PJP Month Updated Successfully', [
                'pjp_month_id' => $month->id,
                'updated_by' => $userId,
                'status' => $month->status,
            ]);

            return $month;
        });
    }

    /**
     * Store single PJP row
     */
    public function storeSinglePjp(
        array $validated,
        Employee $employee,
        $userId
    ) {
        return DB::transaction(function () use (
            $validated,
            $employee,
            $userId
        ) {
            $tenantId = Auth::user()->tenant_id ?? 1;
            $dateStr = $validated['date'];
            // Extract month "YYYY-MM" from date
            $monthStr = substr($dateStr, 0, 7);

            // Get or create PjpMonth
            $month = PjpMonth::firstOrCreate(
                [
                    'employees_id' => $employee->id,
                    'month' => $monthStr,
                ],
                [
                    'tenant_id' => $tenantId,
                    'status' => 'pending',
                ]
            );

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'pjp_month',
                'reference_id' => $month->id,
                'action'       => 'add',
              
                'details'      => $month->toArray(),
            ]);


         
                  // 🔥 IMPORTANT FIX:
            // ANY NEW ENTRY => RESET STATUS TO PENDING
           
            $month->status = 'pending';
            $month->save();


            // Get or create PjpMonthDetail
            $detail = PjpMonthDetail::firstOrNew(
                [
                    'pjp_month_id' => $month->id,
                    'date' => $dateStr,
                ],
                [
                    'tenant_id' => $tenantId,
                    'employees_id' => $employee->id,
                ]
            );

           

            $action = $detail->exists ? 'updated' : 'created';
            $oldDetail = $detail->exists ? $detail->toArray() : null;

            $detail->location = $validated['location'];
            $detail->remark = $validated['remark'] ?? null;
            
            if (\Illuminate\Support\Facades\Schema::hasColumn('pjp_month_details', 'action')) {
                $detail->action = $action;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('pjp_month_details', 'update_by')) {
                $detail->update_by = $userId;
            }
            
            $detail->save();

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'pjp_month_details',
                'reference_id' => $detail->id,
                'action'       => 'add',              
                'details'      => $detail->toArray(),
            ]);


            // Create Trail
            if (
                $action === 'created' ||
                $oldDetail['location'] !== $validated['location'] ||
                ($oldDetail['remark'] ?? null) !== ($validated['remark'] ?? null)
            ) {
                $PjpMonthDetailTrail=PjpMonthDetailTrail::create([
                    'tenant_id' => $detail->tenant_id,
                    'pjp_month_id' => $month->id,
                    'pjp_month_detail_id' => $detail->id,
                    'employees_id' => $detail->employees_id,
                    'date' => $detail->date,
                    'location' => $detail->location,
                    'remark' => $detail->remark,
                    'action' => $action,
                    'updated_by' => $userId,
                ]);

                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'pjp_month_detail_trails',
                    'reference_id' => $PjpMonthDetailTrail->id,
                    'action'       => 'add',
                
                    'details'      => $PjpMonthDetailTrail->toArray(),
                ]);
            }

             
            Log::info('PJP Single Detail ' . ucfirst($action), [
                'pjp_month_detail_id' => $detail->id,
                'updated_by' => $userId,
            ]);

            return $detail;
        });
    }
}