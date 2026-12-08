<?php

namespace App\Http\Controllers\ServiceCenter;

use App\Http\Controllers\Controller;
use App\Models\servicecenter\ServiceCenter;
use App\Models\servicecenter\ServiceCenterStaff;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ServiceCenterController extends Controller
{
    /**
     * Display a listing of the service centers.
     */
    public function index(): View
    {
        $serviceCenters = ServiceCenter::with(['stateData', 'cityData'])
            ->withCount(['engineers']) 
            ->latest()
            ->get();
        
        $cities = City::where('status', 'active')
            ->orderBy('name')
            ->get();    

        return view('servicecenter.admin.service-centers', compact('serviceCenters', 'cities'));
    }

    /**
     * Store a newly created service center in storage.
     */
    // public function store(Request $request): RedirectResponse
    // {
    //     // Validate incoming request data matching the Blade form
    //     $data = $request->validate([
    //         'service_center_name' => ['required', 'string', 'max:255'],
    //         'owner_name'          => ['required', 'string', 'max:255'],
    //         'mobile_no'           => ['required', 'string', 'max:15', 'unique:service_centers,mobile_no'],
    //         'email'               => ['nullable', 'email', 'max:255', 'unique:service_centers,email'],
    //         'city'                => ['required',  'max:255'],
    //         'address'             => ['required', 'string'],
    //         'password'            => ['required', 'string', 'min:6'],
    //         'status'              => ['required', 'in:active,inactive'],
    //     ]);

    //     // If your database strictly requires 'service_center_type', uncomment the line below to set a default:
    //     // $data['service_center_type'] = $data['service_center_type'] ?? 'authorized';

    //     // Generate unique code and hash the password
    //     $data['service_center_code'] = $this->generateCode();
    //     $data['password'] = Hash::make($data['password']);
    //      $data['tenant_id'] = getTenantId();
    //     // Create the record
    //     ServiceCenter::create($data);

    //     // Redirect back to the index page with success message
    //     return redirect()
    //         ->route('service-center.admin.service-center')
    //         ->with('status', 'Service center registered successfully.');
    // }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'service_center_name' => ['required', 'string', 'max:255'],
            'owner_name'          => ['required', 'string', 'max:255'],
            'mobile_no'           => ['required', 'string', 'max:15', 'unique:service_centers,mobile_no'],
            'email'               => ['nullable', 'email', 'max:255', 'unique:service_centers,email'],
            'city'                => ['required', 'max:255'],
            'address'             => ['required', 'string'],
            'password'            => ['required', 'string', 'min:6'],
            'status'              => ['required', 'in:active,inactive'],
        ]);

        DB::beginTransaction();

        try {

            $plainPassword = $data['password'];

            $data['service_center_code'] = $this->generateCode();
            $data['tenant_id'] = getTenantId();
            $data['password'] = Hash::make($plainPassword);

            $serviceCenter = ServiceCenter::create($data);

            // Staff entry create
            $this->createDefaultStaff($serviceCenter, $plainPassword);

            DB::commit();

            return redirect()
                ->route('service-center.admin.service-center')
                ->with('status', 'Service center registered successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified service center from storage.
     */
    public function destroy(ServiceCenter $serviceCenter): RedirectResponse
    {
        DB::transaction(function () use ($serviceCenter) {
            $serviceCenter->engineers()->delete();
            $serviceCenter->delete();
        });

        return back()->with('status', 'Service center removed successfully.');
    }

    
    public function toggleStatus(ServiceCenter $serviceCenter)
    {
        $newStatus = $serviceCenter->status === 'active'
            ? 'inactive'
            : 'active';

        DB::transaction(function () use ($serviceCenter, $newStatus) {

            // Update Service Center
            $serviceCenter->update([
                'status' => $newStatus,
            ]);

            // Update all related Staff/Engineers
            $serviceCenter->engineers()->update([
                'status' => $newStatus,
            ]);

        });

        return response()->json([
            'success' => true,
            'status'  => $newStatus,
        ]);
    }

    /**
     * Generate a unique service center code.
     */
    private function generateCode(): string
    {
        do {
            $code = 'SC' . strtoupper(Str::random(6));
        } while (ServiceCenter::where('service_center_code', $code)->exists());

        return $code;
    }


    private function createDefaultStaff(ServiceCenter $serviceCenter, string $password): void
    {
        $lastId = (ServiceCenterStaff::max('id') ?? 0) + 1;

        $staffCode = 'STF' . str_pad($lastId, 5, '0', STR_PAD_LEFT);

        ServiceCenterStaff::create([
            'tenant_id'         => $serviceCenter->tenant_id,
            'service_center_id' => $serviceCenter->id,
            'staff_code'        => $staffCode,
            'full_name'         => $serviceCenter->owner_name,
            'mobile_no'         => $serviceCenter->mobile_no,
            'email'             => $serviceCenter->email,
            'designation'       => 'Admin',
            'specialization'    =>'Admin',
            'password'          => Hash::make($password),
            'status'            => 'active',
        ]);
    }
}