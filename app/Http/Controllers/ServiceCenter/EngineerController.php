<?php

namespace App\Http\Controllers\ServiceCenter;

use App\Http\Controllers\Controller;
use App\Models\servicecenter\ServiceCenter;
use App\Models\servicecenter\ServiceCenterStaff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EngineerController extends Controller
{
    /**
     * Staff Listing
     */
    public function index()
    {
        $staffs = ServiceCenterStaff::with('serviceCenter')
             ->where('designation', 'Engineer')
            ->latest()
            ->get();

        $serviceCenters = ServiceCenter::orderBy('service_center_name')->get();

        return view('servicecenter.admin.engineers', compact('staffs', 'serviceCenters'));
    }

    /**
     * Register Staff
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_center_id' => 'required|exists:service_centers,id',
            'name'              => 'required|string|max:100',
            'mobile_no'         => 'required|digits:10|unique:service_center_staff,mobile_no',
            'email'             => 'nullable|email|unique:service_center_staff,email',
            'specialization'    => 'nullable|string|max:100',
            'password'          => 'required|min:6',
        ]);

        DB::beginTransaction();

        try {

            $serviceCenter = ServiceCenter::findOrFail($request->service_center_id);

            $lastId = ServiceCenterStaff::max('id') + 1;
            $staffCode = 'STF' . str_pad($lastId, 5, '0', STR_PAD_LEFT);

            ServiceCenterStaff::create([
                'tenant_id'         => $serviceCenter->tenant_id,
                'service_center_id' => $serviceCenter->id,
                'staff_code'        => $staffCode,
                'full_name'         => $request->name,
                'mobile_no'         => $request->mobile_no,
                'email'             => $request->email,
                'designation'       => 'Engineer',
                'specialization'    => $request->specialization,
                'password'          => Hash::make($request->password),
                'status'            => 'active',
            ]);

            DB::commit();

            return redirect()
                ->route('service-center.admin.engineers')
                ->with('success', 'Staff registered successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Delete Staff
     */
    public function destroy($id)
    {
        $staff = ServiceCenterStaff::findOrFail($id);

        $staff->delete();

        return redirect()
            ->route('service-center.admin.engineers')
            ->with('success', 'Staff deleted successfully.');
    }

    /**
     * Toggle Status
     */
    public function toggleStatus($id)
    {
    
        $staff = ServiceCenterStaff::findOrFail($id);

        $staff->status = $staff->status == 'active'
            ? 'inactive'
            : 'active';

        $staff->save();

        return response()->json([
            'success' => true,
            'status'  => $staff->status,
        ]);
    }
}