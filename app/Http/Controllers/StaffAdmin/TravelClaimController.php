<?php

namespace App\Http\Controllers\StaffAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TravelClaim;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\Visibility;
use Illuminate\Support\Facades\Log;
use App\Helpers\PermissionHelper;


class TravelClaimController extends Controller
{
    //     private function getEmployee()
    // {
    //     $user = auth()->user();

    //     $employee = Employee::where('employee_code', $user->employee_code)
    //         ->orWhere('email', $user->email)
    //         ->orWhere('phone', $user->mobile)
    //         ->first();

    //     return $employee;
    // }

    private function getEmployee()
    {
        try {
            $user = auth()->user();
            $tenantId = getTenantId();
            $employee = Employee::where('employee_code', $user->employee_code)
                ->orWhere('email', $user->email)
                ->orWhere('phone', $user->mobile)
                ->where('tenant_id', $tenantId)
                ->first();

            return $employee;

        } catch (\Exception $e) {
            Log::error('Error in getEmployee()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return null;
        }
    }


    // Show travel claim page
    // public function index()
    // {
    //     $claims = TravelClaim::with('employee')
    //     ->latest()
    //     ->paginate(10);

    //    return view('staffadmin.travel-claim.index', compact('claims'));
    // }

    public function index()
    {
        try {
            $tenantId = getTenantId();
            $employee = $this->getEmployee();

            if (!$employee) {
                Log::warning('Employee not found in index()', [
                    'user_id' => auth()->id()
                ]);

                return back()->with('error', 'Employee not found');
            }

            $claims = TravelClaim::with('employee')
                ->where('employee_id', $employee->id) //  MAIN FILTER
                ->where('tenant_id', $tenantId)
                ->latest()
                ->paginate(10);
                //$modulePermission = PermissionHelper::module('travel-claims');

            // return view('staffadmin.travel-claim.index', compact('claims', 'modulePermission'));
             return view('staffadmin.travel-claim.index', compact('claims'));

        } catch (\Exception $e) {
            Log::error('Error in TravelClaim index()', [
                'message' => $e->getMessage()
            ]);

            return back()->with('error', 'Something went wrong while loading claims.');
        }
    }

    // Store travel claim
    // public function store(Request $request)
    // {
       
    //     $validator = Validator::make($request->all(), [
    //         'travel_date' => 'required|date',
    //         'purpose' => 'required|string',
    //         'mode' => 'required|string',
    //         'amount_claimed' => 'required|numeric',     
    //         'receipt.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    //     ]);

    //     if ($validator->fails()) {
    //         return back()->withErrors($validator)->withInput();
    //     }

    //     $employee = $this->getEmployee();
    //     // VERY IMPORTANT safety check
    //     if (!$employee) {
    //         return back()->with('error', 'Employee not found');
    //     }

    //     $filesPath = [];

    //     if ($request->hasFile('receipt')) {
    //         foreach ($request->file('receipt') as $file) {

    //             if ($file && $file->isValid()) {

    //                 $filename = 'travel-claims/' . uniqid() . '_' . $file->getClientOriginalName();

    //                 Storage::disk('s3')->put(
    //                     $filename,
    //                     file_get_contents($file->getRealPath()),
    //                     ['visibility' => 'public']
    //                 );

    //                 $filesPath[] = $filename;
    //             }
    //         }
    //     }

        
    //     TravelClaim::create([
    //         'employee_id' => $employee->id,
    //         'travel_date' => $request->travel_date,
    //         'purpose' => $request->purpose,
    //         'mode' => $request->mode,
    //         'amount_claimed' => $request->amount_claimed,
    //          'receipt_path' => $filesPath,
    //         'status' => 'pending',
    //     ]);

    //     return back()->with('success', 'Claim submitted successfully');
    // }


     // Store travel claim
    // public function store(Request $request)
    // {
    //     try {

    //         $validator = Validator::make($request->all(), [
    //             'travel_date' => 'required|date',
    //             'purpose' => 'required|string',
    //             'mode' => 'required|string',
    //             'amount_claimed' => 'required|numeric',
    //             'receipt.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    //         ]);

    //         if ($validator->fails()) {
    //             return back()->withErrors($validator)->withInput();
    //         }

    //         $employee = $this->getEmployee();

    //         if (!$employee) {
    //             Log::warning('Employee not found while submitting claim', [
    //                 'user_id' => auth()->id()
    //             ]);

    //             return back()->with('error', 'Employee not found');
    //         }

    //         $filesPath = [];

    //         if ($request->hasFile('receipt')) {
    //             foreach ($request->file('receipt') as $file) {

    //                 if ($file && $file->isValid()) {

    //                     $filename = 'travel-claims/' . uniqid() . '_' . $file->getClientOriginalName();

    //                     Storage::disk('s3')->put(
    //                         $filename,
    //                         file_get_contents($file->getRealPath()),
    //                         ['visibility' => 'public']
    //                     );

    //                     $filesPath[] = $filename;
    //                 }
    //             }
    //         }

    //         TravelClaim::create([
    //             'employee_id' => $employee->id,
    //             'travel_date' => $request->travel_date,
    //             'purpose' => $request->purpose,
    //             'mode' => $request->mode,
    //             'amount_claimed' => $request->amount_claimed,
    //             'receipt_path' => $filesPath,
    //             'status' => 'pending',
    //         ]);

    //         Log::info('Travel claim submitted successfully', [
    //             'employee_id' => $employee->id,
    //             'amount' => $request->amount_claimed
    //         ]);

    //         return back()->with('success', 'Claim submitted successfully');

    //     } catch (\Exception $e) {

    //         Log::error('Error in TravelClaim store()', [
    //             'message' => $e->getMessage(),
    //             'request_data' => $request->all(),
    //             'trace' => $e->getTraceAsString()
    //         ]);

    //         return back()->with('error', 'Something went wrong. Please try again.');
    //     }
    // }

public function store(Request $request)
{
    try {

        Log::info('TravelClaim store() started', [
            'user_id' => auth()->id(),
            'request_data' => $request->except(['receipt']) // files exclude
        ]);

        $validator = Validator::make($request->all(), [
            'travel_date' => 'required|date',
            'purpose' => 'required|string',
            'mode' => 'required|string',
            'amount_claimed' => 'required|numeric',
            // 'receipt.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'receipt.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,heic',
        ]);

        if ($validator->fails()) {

            Log::warning('Validation failed in TravelClaim store()', [
                'errors' => $validator->errors()->toArray()
            ]);

            return back()->withErrors($validator)->withInput();
        }

        $tenantId = getTenantId();
        $employee = $this->getEmployee();

        if (!$employee) {

            Log::warning('Employee not found while submitting claim', [
                'user_id' => auth()->id()
            ]);

            return back()->with('error', 'Employee not found');
        }

        $filesPath = [];

        // ================= IMAGE LOGIC START =================
        if ($request->hasFile('receipt')) {

            $files = $request->file('receipt');

            Log::info('Receipt files detected', [
                'total_files' => count($files)
            ]);

            foreach ($files as $index => $file) {

                try {

                    if (!$file) {
                        Log::warning("File is null", ['index' => $index]);
                        continue;
                    }

                    Log::info("Processing file", [
                        'index' => $index,
                        'original_name' => $file->getClientOriginalName(),
                        'mime' => $file->getMimeType(),
                        'size_kb' => round($file->getSize() / 1024, 2)
                    ]);

                    if (!$file->isValid()) {
                        Log::error("File is not valid", [
                            'index' => $index,
                            'error_code' => $file->getError()
                        ]);
                        continue;
                    }

                    // if ($file->getSize() > 2048 * 1024) {
                    //     Log::warning("File too large", [
                    //         'index' => $index,
                    //         'size' => $file->getSize()
                    //     ]);
                    //     continue;
                    // }

                    $filename = 'travel-claims/' . uniqid() . '_' . $file->getClientOriginalName();

                    Log::info("Uploading to S3", [
                        'index' => $index,
                        'path' => $filename
                    ]);

                    Storage::disk('s3')->put(
                        $filename,
                        file_get_contents($file->getRealPath()),
                        ['visibility' => 'public']
                    );

                    $filesPath[] = $filename;

                    Log::info("Upload success", [
                        'index' => $index,
                        'path' => $filename
                    ]);

                } catch (\Exception $fileError) {

                    Log::error("Error uploading file", [
                        'index' => $index,
                        'message' => $fileError->getMessage()
                    ]);
                }
            }

        } else {
            Log::warning('No receipt files found in request');
        }
        // ================= IMAGE LOGIC END =================

        TravelClaim::create([
            'tenant_id' =>$tenantId,
            'employee_id' => $employee->id,
            'travel_date' => $request->travel_date,
            'purpose' => $request->purpose,
            'mode' => $request->mode,
            'amount_claimed' => $request->amount_claimed,
            'receipt_path' => $filesPath,
            'status' => 'pending',
        ]);

        Log::info('Travel claim submitted successfully', [
            'employee_id' => $employee->id,
            'amount' => $request->amount_claimed,
            'uploaded_files' => $filesPath
        ]);

        return back()->with('success', 'Claim submitted successfully');

    } catch (\Exception $e) {

        Log::error('Error in TravelClaim store()', [
            'message' => $e->getMessage(),
            'request_data' => $request->all(),
            'trace' => $e->getTraceAsString()
        ]);

        return back()->with('error', 'Something went wrong. Please try again.');
    }
}
   
}