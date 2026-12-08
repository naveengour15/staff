<?php

namespace App\Http\Controllers\StaffAdmin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Repositories\Admin\PjpRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PjpController extends Controller
{
    protected PjpRepositoryInterface $pjpRepository;

    public function __construct(
        PjpRepositoryInterface $pjpRepository
    ) {
        $this->pjpRepository = $pjpRepository;
    }

    /**
     * Display listing
     */
    public function index()
    {
        try {

            $user = auth()->user();
            $tenantId = getTenantId();

            $employee = Employee::where( 'phone', $user->mobile )->where('tenant_id', $tenantId)->first();

            if (!$employee) {
                return redirect() ->back() ->with('error', 'Employee not found');
            }

            $months = $this->pjpRepository->paginateForEmployee($employee->id, 20);

            return view(
                'staff.pjp.index',
                compact(['months', 'employee'])
            );

        } catch (\Exception $e) {

            Log::error('PJP Index Failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return back()->with(
                'error',
                'Something went wrong'
            );
        }
    }

    /**
     * Create page
     */
    public function create()
    {
        try {

            $user = auth()->user();

            $employee = Employee::where(
                'phone',
                $user->mobile
            )->first();

            if (!$employee) {

                return redirect()
                    ->back()
                    ->with('error', 'Employee not found');
            }

            $months = $this->pjpRepository
                ->getEmployeeMonths($employee->id);
            
            $backUrl = url()->previous();

            return view(
                'staff.pjp.create',
                compact(['months', 'backUrl'])
            );

        } catch (\Exception $e) {

            Log::error('PJP Create Page Failed', [

                'message' => $e->getMessage(),

                'line' => $e->getLine(),

                'file' => $e->getFile(),
            ]);

            return back()->with(
                'error',
                'Something went wrong'
            );
        }
    }

    /**
     * Store PJP
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'target_month' => 'required|date_format:Y-m',
                'status' => 'nullable|in:approve,reject,pending',
                'reject_reason' => 'nullable|string',
                'details.*.date' => 'required|date',
                'details.*.location' => 'required|string',
                'details.*.remark' => 'nullable|string',
            ]);

            $user = auth()->user();

            $employee = Employee::where(
                'phone',
                $user->mobile
            )->first();
            if (!$employee) {

                return redirect()
                    ->route('staff.pjp.index')
                    ->with('error', 'Staff not found');
            }

            $payload = [
                'tenant_id' => $user->tenant_id ?? 1,
                'employees_id' => $employee->id,
                'month' => $validated['target_month'],
                //  'status' => $validated['status'] ?? 'pending',
                  'status' => 'pending', // ✅ FIXED
                'reject_reason' =>
                    $validated['reject_reason'] ?? null,
                'details' => $validated['details'],
            ];

            $this->pjpRepository->storePjp(
                $payload,
                $employee,
                Auth::id()
            );

            return redirect()
                ->route('staff.pjp.index')
                ->with(
                    'success',
                    'PJP month created successfully'
                );

        } catch (\Exception $e) {

            Log::error('PJP Store Failed', [

                'message' => $e->getMessage(),

                'line' => $e->getLine(),

                'file' => $e->getFile(),

                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Something went wrong while creating PJP.'
                );
        }
    }

    /**
     * Edit page
     */
    public function edit($id)
    {
        try {

            $month = $this->pjpRepository
                ->findMonthWithDetails($id);

            $backUrl = url()->previous();

            return view(
                'staff.pjp.edit',
                   compact(['months', 'backUrl'])
            );

        } catch (\Exception $e) {

            Log::error('PJP Edit Failed', [

                'pjp_month_id' => $id,

                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Something went wrong'
            );
        }
    }

    /**
     * Update PJP
     */
    public function update(Request $request, $id)
    {
        try {

            $validated = $request->validate([

                'status' => 'in:approve,reject,pending',

                'reject_reason' => 'nullable|string',

                'details.*.id' =>
                    'sometimes|integer|exists:pjp_month_details,id',

                'details.*.date' => 'required|date',

                'details.*.location' =>
                    'required|string',

                'details.*.remark' =>
                    'nullable|string',
            ]);

            $this->pjpRepository->updatePjp(
                $id,
                $validated,
                Auth::id()
            );

            return redirect()
                ->route('staff.pjp.index')
                ->with(
                    'success',
                    'PJP month updated successfully'
                );

        } catch (\Exception $e) {

            Log::error('PJP Update Failed', [

                'pjp_month_id' => $id,

                'message' => $e->getMessage(),

                'line' => $e->getLine(),

                'file' => $e->getFile(),

                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Something went wrong while updating PJP.'
                );
        }
    }

    /**
     * Store Single PJP Row via AJAX
     */
    public function storeSingle(Request $request)
    {
        try {
            $validated = $request->validate([
                'date' => 'required|date',
                'location' => 'required|string',
                'remark' => 'nullable|string',
            ]);

            $user = auth()->user();
            $tenantId = getTenantId();

            $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

            if (!$employee) {
                return response()->json(['error' => 'Employee not found'], 404);
            }

            $detail = $this->pjpRepository->storeSinglePjp(
                $validated,
                $employee,
                Auth::id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Saved successfully',
                'data' => $detail
            ]);
        } catch (\Exception $e) {
            Log::error('PJP Store Single Failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Something went wrong'
            ], 500);
        }
    }

    /**
     * Get details for a given month via AJAX
     */
    public function getDetailsByMonth(Request $request)
    {
        try {
            $monthStr = $request->query('month');
            if (!$monthStr) {
                return response()->json(['success' => false, 'error' => 'Month is required']);
            }

            $user = auth()->user();
            $tenantId = getTenantId();
            $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

            if (!$employee) {
                return response()->json(['success' => false, 'error' => 'Employee not found']);
            }

            $month = \App\Models\PjpMonth::with('details')
                ->where('employees_id', $employee->id)
                ->where('tenant_id', $tenantId)
                ->where('month', $monthStr)
                ->first();

            $details = [];
            if ($month && $month->details) {
                foreach ($month->details as $d) {
                    $dateStr = \Carbon\Carbon::parse($d->date)->format('Y-m-d');
                    $details[$dateStr] = $d;
                }
            }

            return response()->json([
                'success' => true,
                'data' => $details,
                'month' => $month ? [
                    'status' => $month->status,
                    'reject_reason' => $month->reject_reason,
                ] : null
            ]);

        } catch (\Exception $e) {
            Log::error('PJP Get Details Failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Something went wrong'
            ], 500);
        }
    }
}