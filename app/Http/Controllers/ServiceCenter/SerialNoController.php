<?php

namespace App\Http\Controllers\ServiceCenter;

use App\Http\Controllers\Controller;
use App\Models\servicecenter\Product;
use App\Models\servicecenter\ProductCategory;
use App\Models\State;
use App\Models\City;
use App\Models\servicecenter\ProductSerialNumber;
use App\Models\servicecenter\ServiceCenter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Storage;


use Milon\Barcode\Facades\DNS1DFacade; // ✅ 1D Barcodes (C128) ke liye
use Milon\Barcode\Facades\DNS2DFacade; 
class SerialNoController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        $serials = ProductSerialNumber::with(['product', 'category', 'subCategory'])
                ->when($request->filled('q'), function ($query) use ($request) {
                    $search = $request->string('q');

                    $query->where(function ($q) use ($search) {
                        // Search by Serial No
                        $q->where('serial_no', 'like', "%{$search}%")

                        // Search by Product Name (from products table)
                        ->orWhereHas('product', function ($p) use ($search) {
                            $p->where('product_name', 'like', "%{$search}%")
                            ->orWhere('model_name', 'like', "%{$search}%");
                        });
                    });
                })
                ->when($request->filled('status'), function ($q) use ($request) {
                    $q->where('status', $request->string('status'));
                })
                ->latest()
                ->paginate(20)
                ->withQueryString();

                // echo "<pre>";
                // print_r($serials);
                // die;

        $categories = ProductCategory::with('subCategories')->orderBy('name')->get();
        $products = Product::with(['category', 'subCategory'])->orderBy('product_name')->get();
        
        // Dynamic Location Data
        $states = State::where('status', 'active')->orderBy('name')->get();
        $cities = City::where('status', 'active')->orderBy('name')->get();
        $dealers = ServiceCenter::where('status', 'active')->get();

        return view('servicecenter.admin.serialno-list', compact('serials' ,'categories', 'products', 'states', 'cities', 'dealers'));
    }

    public function serialNoGenerate(): \Illuminate\View\View
    {
        $categories = ProductCategory::with('subCategories')->orderBy('name')->get();
        $products = Product::with(['category', 'subCategory'])->orderBy('product_name')->get();
        
        // Dynamic Location Data
        $states = State::where('status', 'active')->orderBy('name')->get();
        $cities = City::where('status', 'active')->orderBy('name')->get();
        $dealers = ServiceCenter::where('status', 'active')->get();

        return view('servicecenter.admin.serialno-generate', compact('categories', 'products', 'states', 'cities', 'dealers'));
    }

     public function getLastSerial(Request $request)
    {
        $productId = $request->input('product_id');
        if (!$productId) {
            return response()->json(['last_serial' => null]);
        }

        // Database se us product ka aakhri serial number lao
        $lastSerial = ProductSerialNumber::where('product_id', $productId)
            ->orderBy('id', 'desc')
            ->value('serial_no');

        return response()->json(['last_serial' => $lastSerial]);
    }

    
    // public function bulkGenerate(Request $request)
    // {
    //     DB::beginTransaction();

    //     try {
    //         $data = $request->validate([
    //             'product_id'   => ['required', 'exists:products,id'],
            
    //             'category_id'  => ['nullable'],
            
    //             'quantity'     => ['required', 'integer', 'min:1', 'max:1000'],
            
    //             'last_serial'  => ['nullable', 'string', 'max:255'],
    //             'status'       => ['required', 'in:in_stock,dispatched,installed,in_service'],
    //         ]);

    //         $product = Product::findOrFail($data['product_id']);

    //         $prefix = 'SN' . now()->format('y');
    //         $startNum = 1;
    //         $numLength = 4;

    //         $lastSerialInput = !empty($data['last_serial']) ? trim($data['last_serial']) : null;

    //         if ($lastSerialInput) {
    //             if (preg_match('/^(.*?)(\d+)$/', $lastSerialInput, $match)) {
    //                 $prefix = $match[1];
    //                 $numLength = strlen($match[2]);
                    
    //                 // ✅ FIX 1: Global check karein (product_id hata diya)
    //                 $existsInDb = ProductSerialNumber::where('serial_no', $lastSerialInput)->exists();

    //                 if ($existsInDb) {
    //                     $startNum = (int) $match[2] + 1;
    //                 } else {
                      
    //                     $startNum = (int) $match[2];
    //                 }
    //             }
    //         }

    //         $generatedSerials = [];
    //         $currentNum = $startNum;

    //         for ($i = 0; $i < $data['quantity']; $i++) {
    //             $candidate = $prefix . str_pad($currentNum, $numLength, '0', STR_PAD_LEFT);

    //             while (ProductSerialNumber::where('serial_no', $candidate)->exists()) {
    //                 $currentNum++;
    //                 $candidate = $prefix . str_pad($currentNum, $numLength, '0', STR_PAD_LEFT);
    //             }

    //             $generatedSerials[] = [
    //                 'tenant_id'       => getTenantId(),
    //                 'category_id'     => $product->category_id,
    //                 'sub_category_id' => $product->sub_category_id,
    //                 'product_id'      => $product->id,
                
    //                 'serial_no'       => $candidate,
    //                 'status'          => $data['status'],
    //                 'created_at'      => now(),
    //                 'updated_at'      => now(),
    //             ];

    //             $currentNum++; 
    //         }


    //         ProductSerialNumber::insert($generatedSerials);

    //         DB::commit();

    //         return back()->with('status', "Successfully generated {$data['quantity']} serial numbers.");

    //     } catch (\Throwable $e) {
    //         DB::rollBack();

    //         Log::error('Bulk Serial Generation Error', [
    //             'message' => $e->getMessage(),
    //             'line' => $e->getLine(),
    //             'file' => $e->getFile(),
    //             'request' => $request->all(),
    //         ]);

    //         return back()
    //             ->withInput()
    //             ->with('error', 'Failed to generate serial numbers. Please check logs.');
    //     }
    // }
       public function bulkGenerate_localimagework(Request $request)
        {
            DB::beginTransaction();

            try {
                $data = $request->validate([
                    'product_id'   => ['required', 'exists:products,id'],
                    'category_id'  => ['nullable'],
                    'quantity'     => ['required', 'integer', 'min:1', 'max:1000'],
                    'last_serial'  => ['nullable', 'string', 'max:255'],
                    'status'       => ['required', 'in:in_stock,dispatched,installed,in_service'],
                ]);

                $product = Product::findOrFail($data['product_id']);

                $prefix = 'SN' . now()->format('y');
                $startNum = 1;
                $numLength = 4;

                $lastSerialInput = !empty($data['last_serial']) ? trim($data['last_serial']) : null;

                if ($lastSerialInput) {
                    if (preg_match('/^(.*?)(\d+)$/', $lastSerialInput, $match)) {
                        $prefix = $match[1];
                        $numLength = strlen($match[2]);
                        
                        $existsInDb = ProductSerialNumber::where('serial_no', $lastSerialInput)->exists();

                        if ($existsInDb) {
                            $startNum = (int) $match[2] + 1;
                        } else {
                            $startNum = (int) $match[2];
                        }
                    }
                }

                $generatedSerials = [];
                $currentNum = $startNum;

                $baseUrl = route('service-center.admin.public.serial.details', ['serial_no' => 'PLACEHOLDER']);

                for ($i = 0; $i < $data['quantity']; $i++) {
                    $candidate = $prefix . str_pad($currentNum, $numLength, '0', STR_PAD_LEFT);

                    // Safety net for duplicates
                    while (ProductSerialNumber::where('serial_no', $candidate)->exists()) {
                        $currentNum++;
                        $candidate = $prefix . str_pad($currentNum, $numLength, '0', STR_PAD_LEFT);
                    }

                    $qrUrl = str_replace('PLACEHOLDER', $candidate, $baseUrl);

                    // ✅ 1. QR Code Generate karein
                    $qrDataUri = DNS2DFacade::getBarcodePNG($qrUrl, 'QRCODE', 4, 4);
                    
                    if ($qrDataUri === false) {
                        throw new \Exception("QR Code generation failed for: " . $candidate);
                    }

                    // Milon package pure base64 string return karta hai (bina prefix ke)
                    // Safety check: agar prefix hai toh hata dein, warna direct decode karein
                    if (strpos($qrDataUri, 'base64,') !== false) {
                        $qrRawData = base64_decode(explode('base64,', $qrDataUri)[1]);
                    } else {
                        $qrRawData = base64_decode($qrDataUri);
                    }
                    
                    $qrFileName = 'qrcodes/qr_' . $candidate . '.png';
                    Storage::disk('public')->put($qrFileName, $qrRawData);

                    // ✅ 2. Barcode Generate karein
                    $barcodeDataUri = DNS1DFacade::getBarcodePNG($candidate, 'C128', 2, 40);
                    
                    if ($barcodeDataUri === false) {
                        throw new \Exception("Barcode generation failed for: " . $candidate);
                    }

                    if (strpos($barcodeDataUri, 'base64,') !== false) {
                        $barcodeRawData = base64_decode(explode('base64,', $barcodeDataUri)[1]);
                    } else {
                        $barcodeRawData = base64_decode($barcodeDataUri);
                    }
                    
                    $barcodeFileName = 'barcodes/bar_' . $candidate . '.png';
                    Storage::disk('public')->put($barcodeFileName, $barcodeRawData);

                    // ✅ 3. Array mein data add karein
                    $generatedSerials[] = [
                        'tenant_id'       => getTenantId(),
                        'category_id'     => $product->category_id,
                        'sub_category_id' => $product->sub_category_id,
                        'product_id'      => $product->id,
                        'serial_no'       => $candidate,
                        'qr_code'         => $qrFileName,      
                        'barcode'         => $barcodeFileName, 
                        'status'          => $data['status'],
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ];

                    $currentNum++; 
                }

                // Bulk insert
                ProductSerialNumber::insert($generatedSerials);

                DB::commit();

                return back()->with('status', "Successfully generated {$data['quantity']} serial numbers. Images saved successfully.");

            } catch (\Throwable $e) {
                DB::rollBack();

                Log::error('Bulk Serial Generation Error', [
                    'message' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                    'request' => $request->all(),
                ]);

                return back()
                    ->withInput()
                    ->with('error', 'Failed to generate serial numbers: ' . $e->getMessage());
            }
        }

       public function bulkGenerate(Request $request)
        {
            DB::beginTransaction();

            try {
                $data = $request->validate([
                    'product_id'   => ['required', 'exists:products,id'],
                    'category_id'  => ['nullable'],
                    'quantity'     => ['required', 'integer', 'min:1', 'max:1000'],
                    'last_serial'  => ['nullable', 'string', 'max:255'],
                    'status'       => ['required', 'in:in_stock,dispatched,installed,in_service'],
                ]);

                $product = Product::findOrFail($data['product_id']);

                $prefix = 'SN' . now()->format('y');
                $startNum = 1;
                $numLength = 4;

                $lastSerialInput = !empty($data['last_serial']) ? trim($data['last_serial']) : null;

                if ($lastSerialInput) {
                    if (preg_match('/^(.*?)(\d+)$/', $lastSerialInput, $match)) {
                        $prefix = $match[1];
                        $numLength = strlen($match[2]);
                        
                        $existsInDb = ProductSerialNumber::where('serial_no', $lastSerialInput)->exists();

                        if ($existsInDb) {
                            $startNum = (int) $match[2] + 1;
                        } else {
                            $startNum = (int) $match[2];
                        }
                    }
                }

                $generatedSerials = [];
                $currentNum = $startNum;

                $baseUrl = route('service-center.admin.public.serial.details', ['serial_no' => 'PLACEHOLDER']);

                for ($i = 0; $i < $data['quantity']; $i++) {
                    $candidate = $prefix . str_pad($currentNum, $numLength, '0', STR_PAD_LEFT);

                    // Safety net for duplicates
                    while (ProductSerialNumber::where('serial_no', $candidate)->exists()) {
                        $currentNum++;
                        $candidate = $prefix . str_pad($currentNum, $numLength, '0', STR_PAD_LEFT);
                    }

                    $qrUrl = str_replace('PLACEHOLDER', $candidate, $baseUrl);

                    // ✅ 1. QR Code Generate karein (Exact Product Controller Style)
                    $qrDataUri = DNS2DFacade::getBarcodePNG($qrUrl, 'QRCODE', 4, 4);
                    
                    if (strpos($qrDataUri, 'base64,') !== false) {
                        $qrRawData = base64_decode(explode('base64,', $qrDataUri)[1]);
                    } else {
                        $qrRawData = base64_decode($qrDataUri);
                    }
                    
                    $qrFileName = 'qrcodes/qr_' . $candidate . '.png';
                    
                    // 🚀 S3 Save (Exact same syntax as Product Controller)
                    \Illuminate\Support\Facades\Storage::disk('s3')->put(
                        $qrFileName,
                        $qrRawData,
                        ['visibility' => 'public']
                    );

                    // ✅ 2. Barcode Generate karein (Exact Product Controller Style)
                    $barcodeDataUri = DNS1DFacade::getBarcodePNG($candidate, 'C128', 2, 40);
                    
                    if (strpos($barcodeDataUri, 'base64,') !== false) {
                        $barcodeRawData = base64_decode(explode('base64,', $barcodeDataUri)[1]);
                    } else {
                        $barcodeRawData = base64_decode($barcodeDataUri);
                    }
                    
                    $barcodeFileName = 'barcodes/bar_' . $candidate . '.png';
                    
                    // 🚀 S3 Save (Exact same syntax as Product Controller)
                    \Illuminate\Support\Facades\Storage::disk('s3')->put(
                        $barcodeFileName,
                        $barcodeRawData,
                        ['visibility' => 'public']
                    );

                    // ✅ 3. Array mein data add karein (Relative Path save hoga, jaise Product me hota hai)
                    $generatedSerials[] = [
                        'tenant_id'       => getTenantId(),
                        'category_id'     => $product->category_id,
                        'sub_category_id' => $product->sub_category_id,
                        'product_id'      => $product->id,
                        'serial_no'       => $candidate,
                        'qr_code'         => $qrFileName,      // ✅ Relative Path (e.g., qrcodes/qr_SN260001.png)
                        'barcode'         => $barcodeFileName, // ✅ Relative Path
                        'status'          => $data['status'],
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ];

                    $currentNum++; 
                }

                // Bulk insert
                ProductSerialNumber::insert($generatedSerials);

                DB::commit();

                return back()->with('status', "Successfully generated {$data['quantity']} serial numbers. Images saved to S3.");

            } catch (\Throwable $e) {
                DB::rollBack();

                Log::error('Bulk Serial Generation Error', [
                    'message' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                    'request' => $request->all(),
                ]);

                return back()
                    ->withInput()
                    ->with('error', 'Failed to generate serial numbers: ' . $e->getMessage());
            }
        }

    public function updateStatus(Request $request, ProductSerialNumber $serial): RedirectResponse
    {
        $data = $request->validate([
            'status'    => ['required', 'in:in_stock,dispatched,installed,in_service'],
            'dealer_id' => ['nullable', 'exists:service_centers,id'],
        ]);

        $serial->update($data);

        return back()->with('status', 'Serial record status updated.');
    }

    public function exportCsv()
    {
        $serials = ProductSerialNumber::with(['product', 'category', 'subCategory'])->get();

        return response()->streamDownload(function () use ($serials) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Serial No', 'Product', 'Category', 'Sub Category', 'Dealer', 'Status', 'Created On']);

            foreach ($serials as $s) {
                fputcsv($out, [
                    $s->serial_no,
                    $s->product->product_name ?? '',
                    $s->category->name ?? '',
                    $s->subCategory->name ?? '',
                    $s->dealer->service_center_name ?? '', // ✅ Fixed: using service_center_name
                    ucfirst(str_replace('_', ' ', $s->status)),
                    $s->created_at?->format('Y-m-d'),
                ]);
            }

            fclose($out);
        }, 'serial-records.csv');
    }

    // ************public details************
    public function publicDetails($serial_no)
    {
        
        $serial = ProductSerialNumber::with([
            'product',
            'product.category',
            'product.subCategory',
        ])->where('serial_no', $serial_no)->first();

        if (!$serial) {
            return view('servicecenter.admin.public.serial-not-found', ['serial_no' => $serial_no]);
        }
         return view('servicecenter.admin.public.serial-details', compact('serial'));
    }
    
}