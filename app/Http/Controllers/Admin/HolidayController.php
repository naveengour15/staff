<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class HolidayController extends Controller
{

    protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(
    ActionTrailRepositoryInterface $actionTrailRepository
    ){
        $this->actionTrailRepository = $actionTrailRepository;
    }
    public function index(Request $request)
    {
        $tenantId = getTenantId();

        $query = Holiday::where('tenant_id', $tenantId);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('start_date')) {
            $query->whereDate('from_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('to_date', '<=', $request->end_date);
        }

        $holidays = $query->orderBy('from_date')
                        ->paginate(10)
                        ->withQueryString();

        $modulePermission = PermissionHelper::getModule('holiday');

        return view('admin.holidays.index', compact('holidays', 'modulePermission'));
    }
   
    public function create()
    {
           if (!PermissionHelper::checkPermission('holiday', 'add')) {
            abort(403, 'Unauthorized access to holiday.');
            }

        return view('admin.holidays.create');
    }

    public function store(Request $request)
    {
        if (!PermissionHelper::checkPermission('holiday', 'add')) {
            abort(403, 'Unauthorized access to holiday.');
            }
        $request->validate([
            'title' => 'required',
            'from_date' => 'required|date',
            'to_date' => 'required|date',
        ]);
        try {
            $data = $request->all();
            $tenantId = getTenantId();
            $data['tenant_id'] = getTenantId();
            $holiday = Holiday::create($data);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'holidays',
                'tenant_id'    => $tenantId,
                'reference_id' => $holiday->id,
                'action'       => 'add',
                'details'      => $holiday->toArray(),
            ]);

            $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
          
            return redirect()->route($routePrefix.'.holidays.index')
                ->with('success', 'Holiday created successfully.');

        } catch (\Exception $e) {

            Log::error('Holiday Create Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request_data' => $request->all(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function edit(Holiday $holiday)
    {
        if (!PermissionHelper::checkPermission('holiday', 'edit')) {
            abort(403, 'Unauthorized access to holiday.');
            }
        return view('admin.holidays.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        if (!PermissionHelper::checkPermission('holiday', 'edit')) {
            abort(403, 'Unauthorized access to holiday.');
            }
        $request->validate([
            'title' => 'required',
            'from_date' => 'required|date',
            'to_date' => 'required|date',
        ]);

        DB::beginTransaction();

        try {
            // Safer than $request->all()
            $data = $request->only(['title', 'from_date', 'to_date', 'description']);
            $oldData = $holiday->toArray();
            $holiday->update($data);
            $tenantId = getTenantId();
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'holidays',
                'reference_id' => $holiday->id,
                'tenant_id'    => $tenantId,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $holiday->fresh()->toArray(),
            ]);

            DB::commit();

            $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';          
            return redirect()->route($routePrefix.'.holidays.index')
                ->with('success', 'Holiday updated successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Holiday Update Error', [
                'holiday_id' => $holiday->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request_data' => $request->all(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function destroy(Holiday $holiday)
    {
        if (!PermissionHelper::checkPermission('holiday', 'delete')) {
            abort(403, 'Unauthorized access to holiday.');
            }
            $oldData = $holiday->toArray();
            $tenantId = getTenantId();
            $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'holidays',
            'tenant_id'    => $tenantId,
            'reference_id' => $holiday->id,
            'action'       => 'delete',
            'old_details'  => $oldData,
            'details'      => $holiday->toArray(),
        ]);
        $holiday->delete();

        
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';          
        return redirect()->route($routePrefix.'.holidays.index')
            ->with('success', 'Holiday deleted successfully.');
    }



    /*************************** END ***************************/ 
}