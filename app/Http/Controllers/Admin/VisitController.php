<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TodayVisit;
use App\Models\Employee;
use App\Models\Client;
use Carbon\Carbon;
use App\Helpers\PermissionHelper;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VisitsExport;
 
class VisitController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    //  INDEX  –  one row per employee for the selected period
    // ─────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        if (!PermissionHelper::checkPermission('visits', 'view')) {
            abort(403, 'Unauthorized access.');
        }

        $search     = $request->input('search');
        $fromDate   = $request->input('from_date');
        $toDate     = $request->input('to_date');
        $dateFilter = $request->input('date_filter');
        $tenantId = getTenantId();

        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        
        // Default → today
        if (!$request->has('date_filter') && !$fromDate && !$toDate) {
            $dateFilter = 'today';
        }

        // One row per employee – group by staff_id only
        $query = TodayVisit::with('staff')
            ->selectRaw('staff_id, COUNT(*) as visit_count, MAX(created_at) as last_visit_time, MIN(created_at) as first_visit_time')
            ->whereIn('staff_id', $allowedEmployeeIds)
            ->where('tenant_id', $tenantId)
            ->groupBy('staff_id')
            ->orderByRaw('MAX(created_at) DESC');

        $this->applyDateFilter($query, $dateFilter, $fromDate, $toDate);

        if ($search) {
            $query->whereHas('staff', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%");
            });
        }

        $groupedVisits = $query->paginate(15);

        // Attach last visit preview for each row
        foreach ($groupedVisits as $row) {
            $lastQ = TodayVisit::where('staff_id', $row->staff_id)->where('tenant_id', $tenantId);
            $this->applyDateFilter($lastQ, $dateFilter, $fromDate, $toDate);
            $row->last_visit = $lastQ->orderBy('created_at', 'desc')->first();
        }

        $clients = Client::with('city')->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->orderBy('shop_name', 'asc')
            ->get(['id', 'city_id', 'shop_name', 'full_name', 'mobile']);

        $modulePermission = PermissionHelper::getModule('visits');

        return view('admin.visits.index', compact(
            'groupedVisits', 'search', 'fromDate', 'toDate', 'dateFilter', 'modulePermission', 'clients'
        ));
    }

    // ─────────────────────────────────────────────────────────────
    //  VISIT HISTORY  –  AJAX full details for expandable panel
    // ─────────────────────────────────────────────────────────────
    public function monthVisits(Request $request)
    {
        if (!PermissionHelper::checkPermission('visits', 'view')) {
            abort(403, 'Unauthorized access.');
        }

        $staffId    = $request->input('staff_id');
        $dateFilter = $request->input('date_filter', 'today');
        $fromDate   = $request->input('from_date');
        $toDate     = $request->input('to_date');
        $tenantId = getTenantId();

        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        if (!in_array($staffId, $allowedEmployeeIds)) {
            abort(403, 'Unauthorized access.');
        }

        $query = TodayVisit::where('staff_id', $staffId)->where('tenant_id', $tenantId)->orderBy('created_at', 'desc');

        $this->applyDateFilter($query, $dateFilter, $fromDate, $toDate);

        $visits = $query->get(['id', 'created_at', 'shopname', 'mobile_number', 'short_note', 'photo_path', 'address', 'latitude', 'longitude']);

        $mobileNumbers = $visits->pluck('mobile_number')->filter()->unique();
        $mobileCounts = TodayVisit::whereIn('mobile_number', $mobileNumbers)
            ->where('staff_id', $staffId)
            ->where('tenant_id', $tenantId)
            ->select('mobile_number', \DB::raw('count(*) as count'))
            ->groupBy('mobile_number')
            ->pluck('count', 'mobile_number');

        $result = $visits->map(function ($v) use ($mobileCounts) {
            $photoUrl = null;
            if ($v->photo_path) {
                try {
                    $photoUrl = config('filesystems.disks.s3.bucket')
                        ? \Storage::disk('s3')->url($v->photo_path)
                        : \Storage::url($v->photo_path);
                } catch (\Exception $e) {
                    $photoUrl = null;
                }
            }
            return [
                'date'         => $v->created_at->format('d M Y'),
                'time'         => $v->created_at->format('h:i A'),
                'shop'         => $v->shopname    ?? '—',
                'mobile'       => $v->mobile_number ?? '—',
                'mobile_count' => $v->mobile_number ? $mobileCounts->get($v->mobile_number, 0) : 0,
                'note'         => $v->short_note  ?? '—',
                'address'      => $v->address     ?? 'Location not available',
                'photo'        => $photoUrl,
                'map_url'      => ($v->latitude && $v->longitude)
                    ? "https://www.google.com/maps?q={$v->latitude},{$v->longitude}"
                    : null,
            ];
        });

        return response()->json([
            'total'  => $visits->count(),
            'visits' => $result,
        ]);
    }

    public function mobileHistory(Request $request)
    {
        if (!PermissionHelper::checkPermission('visits', 'view')) {
            abort(403, 'Unauthorized access.');
        }

        $mobile = $request->input('mobile_number');
        $staffId = $request->input('staff_id');
        $tenantId = getTenantId();

        if (!$mobile || !$staffId) {
            return response()->json(['visits' => []]);
        }

        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

        if (!in_array($staffId, $allowedEmployeeIds)) {
            abort(403, 'Unauthorized access.');
        }

        $visits = TodayVisit::where('mobile_number', $mobile)
            ->where('staff_id', $staffId)
            ->where('tenant_id', $tenantId)
            ->orderBy('created_at', 'desc')
            ->get(['id', 'created_at', 'shopname', 'mobile_number', 'short_note', 'address', 'photo_path']);

        $result = $visits->map(function ($v) {
            $photoUrl = null;
            if ($v->photo_path) {
                try {
                    $photoUrl = config('filesystems.disks.s3.bucket')
                        ? \Storage::disk('s3')->url($v->photo_path)
                        : \Storage::url($v->photo_path);
                } catch (\Exception $e) {
                    $photoUrl = null;
                }
            }
            return [
                'date_time' => $v->created_at->format('d M Y, h:i A'),
                'shop'      => $v->shopname ?? '—',
                'mobile'    => $v->mobile_number ?? '—',
                'note'      => $v->short_note ?? '—',
                'address'   => $v->address ?? '—',
                'photo'     => $photoUrl,
            ];
        });

        return response()->json(['visits' => $result]);
    }

    // ─────────────────────────────────────────────────────────────
    //  SHOW  –  single day detail page
    // ─────────────────────────────────────────────────────────────
    public function show(Request $request, $staff_id, $date)
    {
        if (!PermissionHelper::checkPermission('visits', 'view')) {
            abort(403, 'Unauthorized access.');
        }

        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        if (!in_array($staff_id, $allowedEmployeeIds)) {
            abort(403, 'Unauthorized access.');
        }

        $tenantId = getTenantId();

        $visits = TodayVisit::with('staff')
            ->where('staff_id', $staff_id)
            ->whereDate('created_at', $date)
            ->where('tenant_id', $tenantId)
            ->orderBy('created_at', 'asc')
            ->get();

        if ($visits->isEmpty()) {
            return redirect()->route('admin.visits.index')->with('error', 'No visits found.');
        }

        $staff     = $visits->first()->staff;
        $visitDate = Carbon::parse($date)->format('d M Y');

        return view('admin.visits.show', compact('visits', 'staff', 'visitDate', 'date'));
    }

    // ─────────────────────────────────────────────────────────────
    //  SHARED helper – apply date filter to any query builder
    // ─────────────────────────────────────────────────────────────
    private function applyDateFilter($query, $dateFilter, $fromDate, $toDate)
    {
        if ($dateFilter && $dateFilter !== 'all') {
            $now = Carbon::now();
            switch ($dateFilter) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    break;
                case 'this_month':
                    $query->whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()]);
                    break;
                case 'last_month':
                    $s = $now->copy()->subMonth()->startOfMonth();
                    $e = $now->copy()->subMonth()->endOfMonth();
                    $query->whereBetween('created_at', [$s, $e]);
                    break;
                case 'last_3_months':
                    $query->where('created_at', '>=', $now->copy()->subMonths(3)->startOfDay());
                    break;
                case 'last_6_months':
                    $query->where('created_at', '>=', $now->copy()->subMonths(6)->startOfDay());
                    break;
                case '1_year':
                    $query->where('created_at', '>=', $now->copy()->subYear()->startOfDay());
                    break;
                case '2_years':
                    $query->where('created_at', '>=', $now->copy()->subYears(2)->startOfDay());
                    break;
            }
        } elseif ($fromDate && $toDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($fromDate)->startOfDay(),
                Carbon::parse($toDate)->endOfDay(),
            ]);
        }
    }


    
    public function export(Request $request)
    {
        try {

            // if (!PermissionHelper::checkPermission('visits', 'view')) {
            //     abort(403, 'Unauthorized access.');
            // }

              $user = auth()->user();

                if (!$user->isAdmin() && !$user->isSuperAdmin()) {
                    abort(403, 'Unauthorized access.');
                }

            $tenantId = getTenantId();

            $fromDate   = $request->input('from_date');
            $toDate     = $request->input('to_date');
            $dateFilter = $request->input('date_filter');

            // Default today
            if (!$request->has('date_filter') && !$fromDate && !$toDate) {
                $dateFilter = 'today';
            }

           // $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

            $query = TodayVisit::with('staff')
                // ->whereIn('staff_id', $allowedEmployeeIds)
                ->where('tenant_id', $tenantId)
                ->orderBy('created_at', 'desc');


            // Apply same filter
            $this->applyDateFilter($query, $dateFilter, $fromDate, $toDate);


            $visits = $query->get([
                'id',
                'tenant_id',
                'staff_id',
                'created_at',
                'shopname',
                'mobile_number',
                'short_note',
                'address'
            ]);


            return Excel::download(
                new VisitsExport($visits),
                'employee_visits_' . now()->format('d_m_Y') . '.xlsx'
            );

        } catch (\Exception $e) {

            \Log::error('Visit Export Error: '.$e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'request' => $request->all()
            ]);

            return back()->with(
                'error',
                'Unable to export visits. Please try again.'
            );
        }
    }

}