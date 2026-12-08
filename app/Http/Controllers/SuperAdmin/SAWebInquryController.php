<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Models\AdminUser;
use App\Models\AllWebInquiry;
use App\Models\State;
use App\Models\City;
use App\Models\Tenant;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SAWebInquryController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(Request $request)
    {
        $query = AllWebInquiry::query();

         if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                  ->orWhere('business_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('state', 'like', "%{$search}%");
            });
        }

        if ($request->filled('inquiry_status')) {
            $query->where('inquiry_status', $request->inquiry_status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('created_at', '>=', $request->start_date)
                  ->whereDate('created_at', '<=', $request->end_date);
        }

        // $inquiries = $query->orderBy('created_at', 'desc')->paginate(20);
         $inquiries = $query
            ->with('stateRelation')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('superadmin.web_inqury.index', compact('inquiries'));
      
    }

  
}
