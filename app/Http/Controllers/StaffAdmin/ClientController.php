<?php

namespace App\Http\Controllers\StaffAdmin;

use App\Http\Controllers\Controller;
use App\Models\restaurant\Tenant;
use App\Models\Employee;
use App\Models\restaurant\CrBdmAction;
use App\Models\restaurant\CrBdmActionType;
use App\Models\restaurant\CrBdmActionFollow;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;


class ClientController extends Controller
{


    public function index()
    {
        $user = auth()->user();
        $tenantId = getTenantId();
        // Step 1: Employee find karo using employee_code
        $employee = Employee::where('tenant_id', $tenantId)->where('employee_code', $user->employee_code)->first();

       if (!$employee) {
            return back()->with('error', 'Employee not found');
        }
        // Step 2: Employee ID se clients lao
        $clients = Tenant::where('bdm_id', $employee->id)->get();
            $clients = Tenant::with('latestBilling')
        ->where('bdm_id', $employee->id)
        ->get();


        return view('staffadmin.clients.index', compact('clients'));
    }

    

    public function viewClient($id)
    {
        $tenant = Tenant::findOrFail($id);

        $data['tenant'] = $tenant;

    

            $data['actions'] = CrBdmAction::with('type')
                ->whereHas('type', function ($q) use ($tenant) {
                    $q->where('tenant_id', $tenant->id)
                    ->where('type', 'daily');
                })
                ->get();


        return view('staffadmin.clients.viewclient', $data);
    }



  
            public function storeAction(Request $request)
        {
          
             $authUser = Auth::user();
            $tenant   = $authUser->tenant;
           
            $tenantId = $request->tenant_id;
            
            $bdmActionType = CrBdmActionType::firstOrCreate(
                [
                    'type' => $request->type,
                    'tenant_id' => $tenantId
                ],
                [
                    'bdm_id' => $authUser->tenant->bdm_id ?? null,
                
                    'status' => 'active',
                    'updated_by_id' =>$tenantId->id,
                    'updated_by_name' => $tenantId->name,
                    'updated_by_role_id' =>$tenantId->updated_by_role_id
                ]
            );

            // ✅ Actions save
            foreach ($request->action as $act) {
                CrBdmAction::create([
                    'tenant_id' => $tenantId,
                    'bdm_action_type_id' => $bdmActionType->id,
                    'title' => $request->title,
                    'action' => $act,
                    'status' => 'active',
                    'updated_by_id' => $tenantId->id,
                    'updated_by_name' => $tenantId->name,
                    'updated_by_role_id' => $tenantId->updated_by_role_id
                ]);
            }

            return redirect()
                ->route('staff.clients.view-client', $tenantId)
                ->with('success', 'BDM Action Created Successfully');
        }

        public function storeFollowAction(Request $request)
        {
            
            $authUser = Auth::user();
            $tenant   = $authUser->tenant;
            $tenantId = $tenant->id ?? null;

            $date = $request->date;
            $checkedIds = $request->bdm_action_ids ?? [];
            $type = $request->type;
        
            CrBdmActionFollow::where('date', $date)
            ->whereHas('action.type', function ($q) use ($type, $tenantId) {
                $q->where('type', $type)
                ->where('tenant_id', $tenantId);
            })
            ->update(['status' => 'pending']);

        
            foreach ($checkedIds as $actionId) {

                CrBdmActionFollow::updateOrCreate(
                    [
                        'bdm_action_id' => $actionId,
                        'date' => $date
                    ],
                    [
                        'tenant_id' => $tenantId,
                        'status' => 'completed',
                        'updated_by_id' => $authUser->id,
                        'updated_by_name' => $authUser->name,
                        'updated_by_role_id' => $authUser->updated_by_role_id
                    ]
                );
            }

            return [
                'status' => true,
                'msg' => 'Actions saved successfully'
            ];
        }

   
    // public function getActions($type)
    // {
    //     $authUser = Auth::user();
    //     $tenantId = $authUser->tenant->id ?? null;

    //     $today = now()->toDateString();

    //     $actions = CrBdmAction::with(['follows' => function ($q) use ($today) {
    //             $q->where('date', $today);
    //         }])
    //         ->whereHas('type', function ($q) use ($type, $tenantId) {
    //             $q->where('type', $type)
    //             ->where('tenant_id', $tenantId);
    //         })
    //         ->latest()
    //         ->get();

    //     return response()->json($actions);
    // }

        public function getActions(Request $request, $type)
    {
        $tenantId = $request->tenant_id;

        $actions = CrBdmAction::with('type')
            ->where('tenant_id', $tenantId)
            ->whereHas('type', function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->latest()
            ->get();

        return response()->json($actions);
    }

}