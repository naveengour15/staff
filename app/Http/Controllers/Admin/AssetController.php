<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetAssignItem;
use App\Models\AssetItem;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use App\Helpers\PermissionHelper;

class AssetController extends Controller
{
    protected $actionTrailRepository;

    public function __construct( ActionTrailRepositoryInterface $actionTrailRepository)
    {
    
        $this->actionTrailRepository = $actionTrailRepository;
    }
    // **********asset new add*************
    
    // ========================// ADMIN INDEX // =========================
      // AssetItemController.php
    public function storeAssetItem(Request $request)
    {
       
        if (!PermissionHelper::checkPermission('asset-assign', 'add')) {
            abort(403, 'Unauthorized access.');
        }
        $user = auth()->user();
        $tenantId = getTenantId();
        $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

       

        $request->validate([
            'name' => 'required|string|max:255|unique:asset_items,name,NULL,id,tenant_id,' . $tenantId,
           // 'qty'  => 'required|integer|min:1',
        ]);

        $asset = AssetItem::create([
            'tenant_id' => $tenantId,
            'name' => $request->name,
           // 'qty'  => $request->qty,
        ]);

        $this->actionTrailRepository->storeActionTrail([
            'table_name' => 'asset_items',
            'reference_id' => $asset->id,
            'action' => 'add',
            'details' => $asset->toArray(),
        ]);

        return response()->json(['success' => true, 'message' => 'Asset added!']);
    }

    // ✅ UPDATE - Edit Existing Asset
    public function updateAssetItem(Request $request, $id)
    {
        if (!PermissionHelper::checkPermission('asset-assign', 'edit')) {
            abort(403, 'Unauthorized access.');
        }

        $user = auth()->user();
        $tenantId = getTenantId();

        if (
            !$user->isSuperAdmin() &&
            empty(PermissionHelper::getManageableEmployeeIds())
        ) {
            abort(403, 'Only managers or admins can edit assets.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:asset_items,name,' . $id . ',id,tenant_id,' . $tenantId,
           // 'qty'  => 'required|integer|min:1',
        ]);

        $asset = AssetItem::where('tenant_id', $tenantId)->findOrFail($id);
        $oldData = $asset->toArray();
        $asset->update([
            'name' => $request->name,
            //'qty'  => $request->qty,
        ]);

        $this->actionTrailRepository->storeActionTrail([
            'table_name' => 'asset_items',
            'reference_id' => $asset->id,
            'action' => 'edit',
            'old_details' => $oldData,
            'details' => $asset->fresh()->toArray(),
        ]);

        return response()->json(['success' => true, 'message' => 'Asset updated!']);
    }

    // ✅ DELETE - Remove Asset
    public function deleteAssetItem($id)
    {
        if (!PermissionHelper::checkPermission('asset-assign', 'delete')) {
            abort(403, 'Unauthorized access.');
        }

        $user = auth()->user();
        $tenantId = getTenantId();

        if (
            !$user->isSuperAdmin() &&
            empty(PermissionHelper::getManageableEmployeeIds())
        ) {
            abort(403, 'Only managers or admins can delete assets.');
        }


        $asset = AssetItem::findOrFail($id);

        $oldData = $asset->toArray();

        $this->actionTrailRepository->storeActionTrail([
            'table_name' => 'asset_items',
            'reference_id' => $asset->id,
            'action' => 'delete',
            'old_details' => $oldData,
           // 'details' => null,
             'details' => $asset->toArray(),
        ]);


        $asset->delete(); // or $asset->forceDelete() if not using soft deletes

        return response()->json(['success' => true, 'message' => 'Asset deleted!']);
    }


    //*********************** */
   

    // =========================
    // ADMIN INDEX
    // =========================

    public function index(Request $request)
    {
        if (!PermissionHelper::checkPermission('asset-assign', 'view')) {
            abort(403, 'Unauthorized access to assets.');
        }
        try {
            $user = auth()->user();
            $tenantId = getTenantId();

            // Base query for filtering
            $query = AssetAssignItem::where('tenant_id', $tenantId)->with(['asset', 'employee']);

            // ─── ROLE RESTRICTIONS ─────────────────────────────
            // if (!$user->isSuperAdmin()) {
            //     $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();
            //     if (!$employee) abort(403, 'Employee not found.');

            //     $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

            //     if (!empty($manageableEmployeeIds)) {
            //         $allowedIds = array_unique(array_merge($manageableEmployeeIds, [$employee->id]));
            //         $query->whereIn('employee_id', $allowedIds);
            //     } else {
            //         $query->where('employee_id', $employee->id);
            //     }
            // }

            // ─── SEARCH ────────────────────────────────────────
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->whereHas('employee', fn($e) => $e->where('full_name', 'like', '%'.$search.'%'))
                      ->orWhereHas('asset',    fn($a) => $a->where('name',      'like', '%'.$search.'%'));
                });
            }

            // ─── STATUS FILTER ─────────────────────────────────
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // ─── DATE FILTER ───────────────────────────────────
            if ($request->filled('date')) {
                $query->whereDate('assign_date', $request->date);
            }

            // ─── DEPARTMENT FILTER ─────────────────────────────
            if ($request->filled('department_id')) {
                $deptIds = (array) $request->input('department_id');
                $query->whereHas('employee', fn($e) => $e->whereIn('department_id', $deptIds));
            }

            // ─── PAGINATE DISTINCT EMPLOYEE IDs ────────────────
            // Clone query to get distinct employee_ids → paginate those
            $empIdsQuery = (clone $query)
                ->select('employee_id')
                ->groupBy('employee_id');

            $paginatedEmpIds = $empIdsQuery->paginate(15)->withQueryString();

            $employeeIds = $paginatedEmpIds->pluck('employee_id')->toArray();

            // Load all assets for the paginated employee set
            $rawAssets = AssetAssignItem::where('tenant_id', $tenantId)
                ->with(['asset', 'employee'])
                ->whereIn('employee_id', $employeeIds)
                ->latest()
                ->get()
                ->groupBy('employee_id');


                   //particular asset value extraction for sim number and mobile
                /*foreach ($rawAssets as $employeeAssets) {

                        foreach ($employeeAssets as $item) {

                            $assetName = strtolower(trim($item->asset->name ?? ''));

                            $item->display_value = '';

                            // Sim Number
                            if ($assetName === 'sim number') {

                                 preg_match_all('/\b\d{10}\b/', $item->description ?? '', $matches);
                          

                                $item->display_value = implode(', ', array_unique($matches[0]));
                            }

                            // Mobile
                            elseif ($assetName === 'mobile') {

                                $lines = preg_split('/\r\n|\r|\n/', $item->description ?? '');

                                foreach ($lines as $line) {

                                    $line = trim($line);

                                    if (
                                        !empty($line) &&
                                        !preg_match('/^\d+$/', $line)
                                    ) {
                                        $item->display_value = $line;
                                        break;
                                    }
                                }
                            }

                            // elseif ($assetName === 'mobile') {

                            //     $lines = preg_split('/\r\n|\r|\n/', $item->description ?? '');

                            //     foreach ($lines as $line) {

                            //         $line = trim($line);

                            //         if (
                            //             !empty($line) &&
                            //             preg_match('/^[A-Za-z\s]+$/', $line)
                            //         ) {
                            //             $item->display_value = $line;
                            //             break;
                            //         }
                            //     }
                            // }
                        }
                }*/

                foreach ($rawAssets as $employeeAssets) {

                    foreach ($employeeAssets as $item) {

                        $assetName = strtolower(trim($item->asset->name ?? ''));

                        $item->display_value = '';

                        if (
                            $assetName === 'sim number' ||
                            $assetName === 'mobile'
                        ) {
                            $item->display_value = trim($item->description ?? '');
                        }
                    }
                }

            // ─── DROPDOWNS ─────────────────────────────────────
            $assetItems = AssetItem::where('tenant_id', $tenantId)->where('qty', '>', 0)->orderBy('name')->get();

            $employees = Employee::where('tenant_id', $tenantId)
                ->where('status', '!=', 'exited')
                ->whereNull('deleted_at')
                ->orderBy('full_name')
                ->get();

            $departments = \App\Models\Department::where('tenant_id', $tenantId)->orderBy('name')->get();

            $modulePermission = PermissionHelper::getModule('asset-assign');

            return view('admin.asset.index', compact(
                'rawAssets',
                'paginatedEmpIds',
                'employees',
                'assetItems',
                'departments',
                'modulePermission'
            ));

        } catch (\Exception $e) {
            Log::error('Asset Index Error', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);
            return back()->with('error', 'Something went wrong while loading assets.');
        }
    }

    // ========================STORE=========================

    // new functionality

    public function store(Request $request)
    {
         if (!PermissionHelper::checkPermission('asset-assign', 'add')) {
        abort(403, 'Unauthorized access to assets.');
      }
        try {
            $tenantId = getTenantId();

            $request->validate([

                'employee_id' => 'required|exists:employees,id,tenant_id,' . $tenantId,

                'assets' => 'required|array|min:1',

                'assets.*.asset_item_id' => 'required|exists:asset_items,id,tenant_id,' . $tenantId,

                'assets.*.qty' => 'required|integer|min:1',

                'assets.*.detail' => 'nullable|string',

            ]);

    
            if (!auth()->user()->isSuperAdmin()) {

                $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

                // EMPLOYEE CAN ONLY MANAGE OWN
                // MANAGER CAN MANAGE TEAM
                if (!in_array($request->employee_id, $manageableEmployeeIds)) {
                    abort(403, 'You can only manage your own/team assets.');
                }
            }
            foreach ($request->assets as $item) {

                // asset find
                $asset = AssetItem::where('tenant_id', $tenantId)->findOrFail($item['asset_item_id']);

                // qty check
                // if ($item['qty'] > $asset->qty) {

                //     return back()->with(
                //         'error',
                //         'Assigned qty greater than available qty.'
                //     );
                // }

                // save assignment
                $assign = AssetAssignItem::create([

                    'tenant_id' => $tenantId,

                    'employee_id' => $request->employee_id,

                    'asset_item_id' => $item['asset_item_id'],

                    'description' => $item['detail'] ?? null,

                    'qty' => $item['qty'],

                    'status' => 'assigned',

                    'assign_date' => now(),

                ]);

                // reduce qty
               // $asset->qty = $asset->qty - $item['qty'];
               $this->actionTrailRepository->storeActionTrail([
                    'table_name' => 'asset_assign_items',
                    'reference_id' => $assign->id,
                    'action' => 'add',
                    'old_details' => null,
                    'details' => $assign->toArray(),
                ]);

                $asset->save();
            }

            return back()->with(
                'success',
                'Assets Assigned Successfully'
            );

        } catch (\Exception $e) {

            Log::error('Asset Assign Store Error', [

                'message' => $e->getMessage(),

                'line' => $e->getLine(),

                'file' => $e->getFile(),

            ]);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    // =========================UPDATE=========================

    public function update(Request $request, $employeeId)
    {
         if (!PermissionHelper::checkPermission('asset-assign', 'edit')) {
        abort(403, 'Unauthorized access to assets.');
     }
        try {
            $tenantId = getTenantId();

           // SUPER ADMIN = ALL ACCESS
            if (!auth()->user()->isSuperAdmin()) {

                $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

                // EMPLOYEE = OWN
                // MANAGER = TEAM
                if (!in_array($employeeId, $manageableEmployeeIds)) {
                    abort(403, 'You can only manage your own/team assets.');
                }
            }

            foreach ($request->assets as $asset) {

                // DELETE ROW
                if (isset($asset['delete']) && $asset['delete'] == 1) {

                    AssetAssignItem::where('tenant_id', $tenantId)
                        ->where('id', $asset['assign_id'])
                        ->delete();

                    continue;
                }

                // UPDATE EXISTING
                if (isset($asset['assign_id'])) {

                    $assign = AssetAssignItem::where('tenant_id', $tenantId)->find($asset['assign_id']);

                    if ($assign) {

                        $oldData = $assign->toArray();

                        $assign->update([
                            'employee_id' => $request->employee_id,
                            'asset_item_id' => $asset['asset_item_id'],
                            'qty' => $asset['qty'],
                            'description' => $asset['detail'] ?? null,
                        ]);

                        $this->actionTrailRepository->storeActionTrail([
                            'table_name'  => 'asset_assign_items',
                            'reference_id'=> $assign->id,
                            'action'      => 'edit',
                            'old_details' => $oldData,
                            'details'     => $assign->fresh()->toArray(),
                        ]);
                    }

                } else {

                    // NEW ROW
                    $assign = AssetAssignItem::create([
                        'tenant_id' => $tenantId,
                        'employee_id' => $request->employee_id,
                        'asset_item_id' => $asset['asset_item_id'],
                        'qty' => $asset['qty'],
                        'description' => $asset['detail'] ?? null,
                        'status' => 'assigned',
                        'assign_date' => now(),
                    ]);

                    $this->actionTrailRepository->storeActionTrail([
                        'table_name'   => 'asset_assign_items',
                        'reference_id' => $assign->id,
                        'action'       => 'add',
                        'old_details'  => null,
                        'details'      => $assign->toArray(),
                    ]);
                }
            }

            return back()->with(
                'success',
                'Assets updated successfully'
            );

        } catch (\Exception $e) {

            Log::error('Asset Update Error', [
                //'asset_id' => $asset->id,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'request' => $request->all(),
            ]);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    // ========================= DELETE =========================
    public function destroy($employeeId)
    {
        if (!PermissionHelper::checkPermission('asset-assign', 'delete')) {
            abort(403, 'Unauthorized access to assets.');
        }

        try {
            $tenantId = getTenantId();

            // SUPER ADMIN = ALL ACCESS
            if (!auth()->user()->isSuperAdmin()) {

                $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

                // MANAGER = TEAM ONLY
                // OWN DELETE NOT ALLOWED
                if (!in_array($employeeId, $manageableEmployeeIds)) {

                    return back()->with(
                        'error',
                        'You can only manage your own/team assets.'
                    );
                }
            }

            // Check pending / active assets
            $activeAssets = AssetAssignItem::where('tenant_id', $tenantId)
                ->where('employee_id', $employeeId)
                ->whereIn('status', [
                    'pending',
                    'assigned',
                    'accepted'
                ])
                ->exists();

            // Agar koi asset abhi pending/assigned/accepted hai
            if ($activeAssets) {

                return back()->with(
                    'error',
                    'Data cannot be deleted without collecting the asset first . Please collect the asset before performing the delete action.'

                );
            }

            // Sirf submitted assets delete honge
            // AssetAssignItem::where('employee_id', $employeeId)
            //     ->where('status', 'submitted')
            //     ->delete();

            // Get submitted assets before delete
            $submittedAssets = AssetAssignItem::where('tenant_id', $tenantId)
                ->where('employee_id', $employeeId)
                ->where('status', 'submitted')
                ->get();

            foreach ($submittedAssets as $asset) {

                $oldData = $asset->toArray();

                $asset->delete();

                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'asset_assign_items',
                    'reference_id' => $asset->id,
                    'action'       => 'submitted',
                    'old_details'  => $oldData,
                    'details' => $asset->toArray(),
                ]);
            }

            return back()->with(
                'success',
                'Submitted assets deleted successfully.'
            );

        } catch (\Exception $e) {

            Log::error('Asset Delete Error', [

                'employee_id' => $employeeId,

                'message' => $e->getMessage(),

                'line' => $e->getLine(),

                'file' => $e->getFile(),

            ]);

            return back()->with(
                'error',
                'Something went wrong while deleting assets.'
            );
        }
    }

    // ========================= ASSIGN ASSET =========================
    public function assign(Request $request, $id)
    {
     
        try {
            $tenantId = getTenantId();

            $request->validate([
                'employee_id' => 'required|exists:employees,id,tenant_id,' . $tenantId,
            ]);

            $asset = AssetItem::where('tenant_id', $tenantId)->findOrFail($id);

            $assign = AssetAssignItem::create([
                'tenant_id' => $tenantId,
                'employee_id' => $request->employee_id,
                'asset_item_id' => $asset->id,
                // 'description' => $request->description,
                'description' => $asset->description,
                'assign_date' => now(),
                'status' => 'assigned',
            ]);

            $asset->update([
                'status' => 'assign',
            ]);

              $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'asset_assign_items',
                    'reference_id' => $assign->id,
                    'action'       => 'assign',
                    'details' => $assign->toArray(),
                ]);

            return back()->with('success', 'Asset Assigned Successfully');

        } catch (\Exception $e) {

            Log::error('Asset Assign Error', [
                'asset_id' => $id,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'request' => $request->all(),
            ]);

            return back()->with('error', 'Something went wrong while assigning asset.');

        }
    }

    public function resubmitUpdate(Request $request, $employeeId)
    {
        if (!PermissionHelper::checkPermission('asset-assign', 'edit')) {
        abort(403, 'Unauthorized access to assets.');
     }
        try {
            $user = auth()->user();
            $tenantId = getTenantId();

            // ==============================
            // SUPER ADMIN = ALL ACCESS
            // ==============================
            if ($user->role_id != 1){

                $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

                if (!$employee) {
                    abort(403, 'Employee not found.');
                }

                $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

                /*
                |--------------------------------------------------------------------------
                | ACCESS RULES
                |--------------------------------------------------------------------------
                |
                | Manager
                | => Can manage TEAM only
                | => Cannot manage own
                |
                | Employee
                | => Can manage own only
                |
                */

                // MANAGER
                if (!empty($manageableEmployeeIds)) {

                    if (!in_array($employeeId, $manageableEmployeeIds)) {

                        return back()->with(
                            'error',
                            'You can only manage your team assets.'
                        );
                    }

                } else {

                    // EMPLOYEE OWN ACCESS
                    if ($employee->id != $employeeId) {

                        return back()->with(
                            'error',
                            'You can only manage your own assets.'
                        );
                    }
                }
            }

            

            $checkedIds = $request->asset_ids ?? [];

            $employeeAssets = AssetAssignItem::where('tenant_id', $tenantId)
                ->where('employee_id', $employeeId)
                ->get();

            foreach ($employeeAssets as $asset) {

                // CHECKED
                if (in_array($asset->id, $checkedIds)) {

                    // only first time submit
                    if ($asset->status != 'submitted') {

                       $oldData = $asset->toArray();

                        $asset->update([

                            'previous_status' => $asset->status,

                            'status' => 'submitted',

                            'submit_date' => now(),

                        ]);

                         $this->actionTrailRepository->storeActionTrail([
                            'table_name'   => 'asset_assign_items',
                            'reference_id' => $asset->id,
                            'action'       => 'submitted',
                            'old_details'  => $oldData,
                            'details'      => $asset->fresh()->toArray(),
                        ]);

                    }

                } else {

                    // UNCHECK
                    if ($asset->status == 'submitted') {

                       $oldData = $asset->toArray();
                        $asset->update([

                            'status' => $asset->previous_status ?? 'assigned',

                            'submit_date' => null,

                        ]);

                            $this->actionTrailRepository->storeActionTrail([
                            'table_name'   => 'asset_assign_items',
                            'reference_id' => $asset->id,
                            'action'       => 'edit',
                            'old_details'  => $oldData,
                            'details'      => $asset->fresh()->toArray(),
                            ]);

                    }

                }
            }

            return back()->with(
                'success',
                'Assets updated successfully'
            );

        } catch (\Exception $e) {

            Log::error('Asset Submit Error', [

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

    public function history($employeeId)
    {
        try {
            $tenantId = getTenantId();

            $history = AssetAssignItem::where('tenant_id', $tenantId)
                ->with(['employee','asset'])
                ->where('employee_id', $employeeId)
                ->orderBy('assign_date')
                ->get();

            return response()->json($history);

        } catch (\Exception $e) {

            \Log::error('Asset History Error', [
                'employee_id' => $employeeId,
                'message'     => $e->getMessage(),
                'line'        => $e->getLine(),
                'file'        => $e->getFile(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to load history'
            ], 500);
        }
    }

    // ========================= STAFF MY ASSET =========================
    public function Myindex(Request $request)
    {
        try {

            $user = auth()->user();
            $tenantId = getTenantId();
            
            $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

            if (!$employee) {

                return back()->with(
                    'error',
                    'Employee record not found.'
                );
            }

            $assets = AssetAssignItem::where('tenant_id', $tenantId)
                ->with([
                    'asset',
                    'employee',
                ])
                ->where('employee_id', $employee->id)
                ->latest()
                ->get()
                ->groupBy('employee_id');
                
               foreach ($assets as $employeeAssets) {

                    foreach ($employeeAssets as $item) {

                        $assetName = strtolower(trim($item->asset->name ?? ''));

                        $item->display_value = '';

                        if (
                            $assetName === 'sim number' ||
                            $assetName === 'mobile'
                        ) {
                            $item->display_value = trim($item->description ?? '');
                        }
                    }
                }


            return view(
                'staff.asset.myindex',
                compact('assets')
            );

        } catch (\Exception $e) {

            Log::error('Staff Asset Index Error', [

                'message' => $e->getMessage(),

                'line' => $e->getLine(),

                'file' => $e->getFile(),

            ]);

            return back()->with(
                'error',
                'Something went wrong while loading assets.'
            );
        }
    }

    public function acceptAsset($employeeId)
    {
        try {
            $tenantId = getTenantId();
            
            AssetAssignItem::where('tenant_id', $tenantId)
                ->where('employee_id', $employeeId)
                ->where('status', 'assigned')
                ->update([
                    'status' => 'accepted',
                    'accept_date' => now(),
                ]);

            return back()->with(
                'success',
                'All Assets Accepted Successfully'
            );

        } catch (\Exception $e) {

            Log::error('Asset Accept Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
    /*********************** END ***********************/ 
}
