<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;

use Illuminate\Http\Request;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class TenantController extends Controller
{
     public function profile(Request $request)
    {
        $tenant_id = $request->tenant->id; 
        $tenant=Tenant::where('id', $tenant_id)->with(['user'])->first();
        echo"<pre>";print_r($tenant);die;
        return view('admin.setting.profile', compact('tenant'));
    }
}
