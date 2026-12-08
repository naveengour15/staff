<?php

namespace App\Repositories\Employee;

use App\Models\Dispute;
use App\Models\Employee;

use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

use App\Repositories\Admin\ActionTrailRepositoryInterface;

class EmpDisputesRepository implements EmpDisputesRepositoryInterface
{
    public function __construct(protected  ActionTrailRepositoryInterface $actionTrailRepository){
    }

    public function myDisputes()
    {
        try {

            $tenantId = getTenantId();
            $user = Auth::user();

            $employee = Employee::where('email', $user->email)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$employee) {

                if ($user->email) {
                    $employee = Employee::where('email', $user->email)
                        ->where('tenant_id', $tenantId)
                        ->first();
                }

                if (!$employee) {
                    return [
                        'status' => 'error',
                        'message' => 'Employee record not found.'
                    ];
                }

                session(['employee_id' => $employee->id]);
            }

            $disputes = Dispute::where('employee_id', $employee->id)
                ->where('tenant_id', $tenantId)
                ->with('assignee')
                ->latest('raised_at')
                ->paginate(20);

            $modulePermission = PermissionHelper::getModule('disputes');

            return [
                'status' => 'success',
                'disputes' => $disputes,
                'modulePermission' => $modulePermission,
            ];

        } catch (\Throwable $e) {

            Log::error('Failed to fetch employee disputes.', [
                'tenant_id' => getTenantId(),
                'user_id'   => Auth::id(),
                'email'     => Auth::user()?->email,
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
                'trace'     => $e->getTraceAsString(),
            ]);

            return [
                'status' => 'error',
                'message' => 'Unable to load disputes. Please try again later.'
            ];
        }
    }


    public function submitDispute(Request $request)
    {
        try {
            $validated = $request->validate([
                'subject' => 'required|string|max:200',
                'type' => 'required|in:salary,conduct,posh,fnf,general',
                'description' => 'required|string|max:2000',
            ]);

            $user = Auth::user();
            $tenantId = getTenantId();

            $employee = Employee::where('email', $user->email)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$employee) {
                return [
                    'status' => 'error',
                    'message' => 'Employee record not found.',
                ];
            }

            $dispute = Dispute::create([
                'tenant_id'   => $tenantId,
                'employee_id' => $employee->id,
                'subject'     => $validated['subject'],
                'type'        => $validated['type'],
                'description' => $validated['description'],
                'status'      => 'open',
                'raised_at'   => now(),
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'disputes',
                'tenant_id'    => $tenantId,
                'reference_id' => $dispute->id,
                'action'       => 'add',
                'details'      => $dispute->toArray(),
            ]);

            return [
                'status' => 'success',
                'message' => 'Dispute registered successfully. HR will review your case.',
                'dispute' => $dispute,
            ];

        } catch (\Throwable $e) {

            Log::error('Failed to submit dispute.', [
                'tenant_id' => getTenantId(),
                'user_id'   => Auth::id(),
                'email'     => Auth::user()?->email,
                'request'   => $request->except(['_token']),
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
                'trace'     => $e->getTraceAsString(),
            ]);

            return [
                'status' => 'error',
                'message' => 'Something went wrong while submitting your dispute. Please try again.',
            ];
        }
    }
    /************************* END *************************/ 
}