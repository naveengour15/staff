<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionTrail;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;
use App\Models\AdminUser;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Illuminate\Support\Facades\Schema;

class ActionTrailController extends Controller
{

    protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(
    ActionTrailRepositoryInterface $actionTrailRepository
    ){
        $this->actionTrailRepository = $actionTrailRepository;
    }
    

    // public function index(Request $request)
    // {
    //     $tenantId = getTenantId();

    //     $query = ActionTrail::with('user')
    //         ->where('tenant_id', $tenantId);

    //     // Table Name LIKE Search
    //     if ($request->filled('table_name')) {
    //         $query->where('table_name', 'like', '%' . trim($request->table_name) . '%');
    //     }

    //     // Action LIKE Search
    //     if ($request->filled('action')) {
    //         $query->where('action', 'like', '%' . trim($request->action) . '%');
    //     }

    //     // Reference ID Search
    //     if ($request->filled('reference_id')) {
    //         $query->where('reference_id', 'like', '%' . trim($request->reference_id) . '%');
    //     }

    //     // Action By Search
    //     if ($request->filled('updated_by')) {
    //         $query->whereHas('user', function ($q) use ($request) {
    //             $q->where('name', 'like', '%' . trim($request->updated_by) . '%');
    //         });
    //     }

    //     // Action Date
    //     if ($request->filled('action_date')) {
    //         $query->whereDate('created_at', $request->action_date);
    //     }
        
    //     $perPage = $request->get('per_page', 10);
    //     $action_trails = $query
    //         ->latest()
    //         ->paginate($perPage)
    //         ->appends($request->query());

    //     $modulePermission = PermissionHelper::getModule('action_trails');

    //     return view(
    //         'admin.action-trail.index',
    //         compact(
    //             'action_trails',
    //             'modulePermission'
    //         )
    //     );
    // }

    public function index(Request $request)
    {
        $tenantId = getTenantId();

        $query = ActionTrail::with('user')
            ->where('tenant_id', $tenantId);

        if ($request->filled('table_name')) {
            $query->where('table_name', 'like', '%' . trim($request->table_name) . '%');
        }

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . trim($request->action) . '%');
        }

        if ($request->filled('reference_id')) {
            $query->where('reference_id', 'like', '%' . trim($request->reference_id) . '%');
        }

        if ($request->filled('updated_by')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . trim($request->updated_by) . '%');
            });
        }

        // Action Date
        if ($request->filled('action_date')) {
            $query->whereDate('created_at', $request->action_date);
        }
        
        $perPage = $request->get('per_page', 10);
        $action_trails = $query
            ->latest()
            ->paginate($perPage)
            ->appends($request->query());

        foreach ($action_trails as $action) {
            $employeeName = null;
            
            try {
               
                if ($action->table_name === 'employees') {
                    $employee = Employee::find($action->reference_id);
                    $employeeName = $employee->full_name ?? null;
                }else if ($action->table_name === 'admin_users') {
                    $adminUser = AdminUser::find($action->reference_id);
                    $employeeName = $adminUser->name ?? null;
                }
                else {
                    if (Schema::hasTable($action->table_name)) {
                        if (Schema::hasColumn($action->table_name, 'employee_id')) {
                            $record = DB::table($action->table_name)
                                ->where('id', $action->reference_id)
                                ->first();
                            if ($record && isset($record->employee_id)) {
                                $employee = Employee::find($record->employee_id);
                                $employeeName = $employee->full_name ?? null;
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error('Action Trail Employee Fetch Error', [
                    'table' => $action->table_name,
                    'reference_id' => $action->reference_id,
                    'error' => $e->getMessage()
                ]);
            }
            $action->setAttribute('employee_name', $employeeName);
        }

        $modulePermission = PermissionHelper::getModule('action_trails');

        return view(
            'admin.action-trail.index',
            compact(
                'action_trails',
                'modulePermission'
            )
        );
    }


    /*************************** END ***************************/ 
}