<?php
namespace App\Repositories\Fsr;

use Illuminate\Http\Request;
use App\Models\fsr\FsrCustomer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Repositories\Fsr\FsrCustomerRepositoryInterface;
use App\Models\fsr\FsrCustomerEmiPending;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
class FsrCustomerRepository implements FsrCustomerRepositoryInterface
{
 
    protected $actionTrailRepository;

    public function __construct(ActionTrailRepositoryInterface $actionTrailRepository)
    {

        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function store(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'customer_id' => 'required|string|max:100',
                'customer_name' => 'nullable|string|max:255',
                'mobile' => 'nullable|string|max:15',
                'imei1' => 'nullable|string|max:50',
                'email' => 'nullable|email|max:255',
                'whatsapp' => 'nullable|string|max:15',
                'product_type' => 'nullable|string|max:100',
                'imei2' => 'nullable|string|max:50',
                'serial_number' => 'nullable|string|max:100',
                'city' => 'nullable|string|max:100',
                'guarantor_name' => 'nullable|string|max:255',
                'guarantor_mobile' => 'nullable|string|max:15',
            ]);

            if ($validator->fails()) {
                return [
                    'success' => false,
                    'status' => 422,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ];
            }
            $oldCustomerData = FsrCustomer::where('customer_id', $request->customer_id)->first();

            $oldData = $oldCustomerData ? $oldCustomerData->toArray() : [];

            $customer = FsrCustomer::updateOrCreate(
                [
                    'customer_id' => $request->customer_id,
                ],
                [
                    'customer_name' => $request->customer_name,
                    'product_type' => $request->product_type,
                    'imei1'  => $request->imei1,
                    'imei2' => $request->imei2,
                    'serial_number' => $request->serial_number,
                    'email' => $request->email,                    
                    'mobile' => $request->mobile,
                    'whatsapp' => $request->whatsapp,
                    'city' => $request->city,
                    'guarantor_name' => $request->guarantor_name,
                    'guarantor_mobile' => $request->guarantor_mobile,
                    'profile_photo' => $request->profile_photo,
                    'signature_photo' => $request->signature_photo,
                    'tax_identity1_front_photo' => $request->tax_identity1_front_photo,
                    'tax_identity1_back_photo' => $request->tax_identity1_back_photo,
                    'tax_identity2_front_photo' => $request->tax_identity2_front_photo,
                    'tax_identity2_back_photo' => $request->tax_identity2_back_photo,
                    'status' => 'inactive',
                ]
            );

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'fsr_customer',
                'reference_id' => $customer->id,
                'action'       => $customer->wasRecentlyCreated? 'add' : 'edit',
                'old_details'  => $oldData,
                'details'      => $customer->toArray(),
            ]);


            return [
                'success' => true,
                'status' => 200,
                'message' => $customer->wasRecentlyCreated
                    ? 'Customer created successfully.'
                    : 'Customer updated successfully.',
                'data' => $customer,
            ];
        } catch (\Exception $e) {
            Log::error('FSR Customer Store Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->except([
                    'profile_photo',
                    'signature_photo',
                    'tax_identity1_front_photo',
                    'tax_identity1_back_photo',
                    'tax_identity2_front_photo',
                    'tax_identity2_back_photo',
                ]),
            ]);
            return [
                'success' => false,
                'status' => 500,
                'message' => $e->getMessage(),
            ];
        }
    }

    

}