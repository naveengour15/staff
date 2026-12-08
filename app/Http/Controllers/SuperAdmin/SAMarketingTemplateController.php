<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Models\electronic\MarketingTemplateRequest as ElectronicMarketingTemplateRequest;
use App\Models\electronic\MarketingApproveTemplate as ElectronicMarketingApproveTemplate;

use App\Models\MarketingTemplateRequest as StaffMarketingTemplateRequest;
use App\Models\MarketingApproveTemplate as StaffMarketingApproveTemplate;

use App\Models\restaurant\MarketingTemplateRequest as RestaurantMarketingTemplateRequest;
use App\Models\restaurant\MarketingApproveTemplate  as RestaurantMarketingApproveTemplate;


use App\Models\appointments\MarketingTemplateRequest as AppointmentMarketingTemplateRequest;
use App\Models\appointments\MarketingApproveTemplate as AppointmentMarketingApproveTemplate;



class SAMarketingTemplateController extends Controller
{

    /*private function getModels($type)
    {
        if ($type == 'staff') {
            return [
                'requestModel' => StaffMarketingTemplateRequest::class,
                'approveModel' => StaffMarketingApproveTemplate::class,
            ];
        }

        return [
            'requestModel' => ElectronicMarketingTemplateRequest::class,
            'approveModel' => ElectronicMarketingApproveTemplate::class,
        ];
    }*/

    private function getModels($module)
    {
        switch ($module) {

            case 'staff':
                return [
                    'requestModel' => StaffMarketingTemplateRequest::class,
                    'approveModel' => StaffMarketingApproveTemplate::class,
                ];

            case 'electronic':
                return [
                    'requestModel' => ElectronicMarketingTemplateRequest::class,
                    'approveModel' => ElectronicMarketingApproveTemplate::class,
                ];

            case 'restaurant':
                return [
                    'requestModel' => RestaurantMarketingTemplateRequest::class,
                    'approveModel' => RestaurantMarketingApproveTemplate::class,
                ];

            case 'appointment':
                return [
                    'requestModel' => AppointmentMarketingTemplateRequest::class,
                    'approveModel' => AppointmentMarketingApproveTemplate::class,
                ];

            default:
                abort(404, 'Invalid Module');
        }
    }

      /*public function index(Request $request)
    {
        //$templates = TemplateRequest::query()
        $templates = MarketingTemplateRequest::with([
        'approvedTemplate'
            ])
            ->withExists([
                'approvedTemplate'
            ])

             // Tenant Filter
            ->when($request->filled('id'), function ($q) use ($request) {
                $q->where('tenant_id', $request->id);
            })


            ->when($request->search, function ($q) use ($request) {

                $search = $request->search;

                $q->where(function ($query) use ($search) {

                    $query->where('tenant_id', 'like', "%{$search}%")
                        ->orWhere('template_name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('language', 'like', "%{$search}%");
                });
            })

            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })

            ->latest()
            ->paginate(10);

        return view(
            'superadmin.marketing-template.index',
            compact('templates')
        );
    }*/

     public function index(Request $request)
    {
       // $models = $this->getModels($request->type);
       $models = $this->getModels($request->module);

        $requestModel = $models['requestModel'];

        $templates = $requestModel::with('approvedTemplate')
            ->withExists('approvedTemplate')

            ->when($request->filled('id'), function ($q) use ($request) {
                $q->where('tenant_id', $request->id);
            })

            ->when($request->search, function ($q) use ($request) {

                $search = $request->search;

                $q->where(function ($query) use ($search) {

                    $query->where('tenant_id', 'like', "%{$search}%")
                        ->orWhere('template_name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('language', 'like', "%{$search}%");
                });
            })

            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })

            ->latest()
            ->paginate(10);

        return view(
            'superadmin.marketing-template.index',
            compact('templates')
        );
    }

   /* public function getApproveData($id)
    {
        try {

            $template = MarketingTemplateRequest::findOrFail($id);

            $approved = MarketingApproveTemplate::where(
                'marketing_template_requests_id',
                $id
            )->first();

            return response()->json([
                'success'  => true,
                'template' => $template,
                'approved' => $approved,
            ]);

        } catch (\Exception $e) {

            Log::error('Marketing Template Fetch Error', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch template data.'
            ], 500);
        }
    }*/

      public function getApproveData(Request $request, $id)
    {
        try {

           // $models = $this->getModels($request->type);
            $models = $this->getModels($request->module);

            $requestModel = $models['requestModel'];
            $approveModel = $models['approveModel'];

            $template = $requestModel::findOrFail($id);

            $approved = $approveModel::where(
                'marketing_template_requests_id',
                $id
            )->first();

            return response()->json([
                'success'  => true,
                'template' => $template,
                'approved' => $approved,
            ]);

        } catch (\Exception $e) {

            Log::error('Marketing Template Fetch Error', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch template data.'
            ], 500);
        }
    }

    /*public function approveTemplate(Request $request
    {
        
        try {
    
            DB::beginTransaction();

            $request->validate([
                'template_request_id' => 'required',
                'name' => 'required',
                'channel' => 'required',
                'body' => 'required',
                'type' => 'required',
                'average_cost' => 'nullable|numeric',
            ]);

            $templateRequest = MarketingTemplateRequest::findOrFail(
                $request->template_request_id
            );

            $data = [];

            if (
                isset($request->parameter_name) &&
                isset($request->parameter_value)
            ) {
                foreach ($request->parameter_name as $index => $name) {

                    $data[] = [
                        'name'  => $name,
                        'value' => $request->parameter_value[$index] ?? ''
                    ];
                }
            }

            MarketingApproveTemplate::updateOrCreate(

                [
                    'marketing_template_requests_id' => $templateRequest->id
                ],

                [
                    'tenant_id'        => $templateRequest->tenant_id,
                    'name'             => $request->name,
                    'channel'          => $request->channel,
                    'type'             => $request->type,
                    'average_cost'     => $request->average_cost,
                    'subject'          => $request->subject,
                    'body'             => $request->body,
                    'wa_template_name' => $request->wa_template_name,
                    'wa_language'      => $request->wa_language,
                    'data'             => json_encode($data),
                ]
            );

            $templateRequest->update([
                'status'      => 'approved',
                'reviewed_at' => now(),
            ]);

            DB::commit();

            return redirect()->back()->with(
                'success',
                'Template Approved Successfully.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Marketing Template Approval Error', [
                'template_request_id' => $request->template_request_id ?? null,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return redirect()->back()->with(
                'error',
                'Something went wrong. Please try again.'
            );
        }
    }*/

      public function approveTemplate(Request $request)
    {
        try {

            DB::beginTransaction();

            $request->validate([
                'template_request_id' => 'required',
                'name' => 'required',
                'channel' => 'required',
                'body' => 'required',
                'type' => 'required',
                'average_cost' => 'nullable|numeric',
            ]);

            //$models = $this->getModels($request->type);
            $models = $this->getModels($request->module);

            $requestModel = $models['requestModel'];
            $approveModel = $models['approveModel'];

            $templateRequest = $requestModel::findOrFail(
                $request->template_request_id
            );

            $data = [];

            if (
                isset($request->parameter_name) &&
                isset($request->parameter_value)
            ) {

                foreach ($request->parameter_name as $index => $name) {

                    $data[] = [
                        'name'  => $name,
                        'value' => $request->parameter_value[$index] ?? '',
                    ];
                }
            }

            $approveModel::updateOrCreate(

                [
                    'marketing_template_requests_id' => $templateRequest->id
                ],

                [
                    'tenant_id'        => $templateRequest->tenant_id,
                    'name'             => $request->name,
                    'channel'          => $request->channel,
                    'type'             => $request->type,
                    'average_cost'     => $request->average_cost,
                    'subject'          => $request->subject,
                    'body'             => $request->body,
                    'wa_template_name' => $request->wa_template_name,
                    'wa_language'      => $request->wa_language,
                    'data'             => json_encode($data),
                ]
            );

            $templateRequest->update([
                'status'      => 'approved',
                'reviewed_at' => now(),
            ]);

            DB::commit();

            return redirect()->back()->with(
                'success',
                'Template Approved Successfully.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Marketing Template Approval Error', [
                'template_request_id' => $request->template_request_id ?? null,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return redirect()->back()->with(
                'error',
                'Something went wrong. Please try again.'
            );
        }
    }
}