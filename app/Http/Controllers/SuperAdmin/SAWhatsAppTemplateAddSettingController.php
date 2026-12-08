<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WhatsAppTemplateSetting;
use App\Repositories\Admin\WhatsAppTemplateSettingInterface;
use App\Models\electronic\ElectronicWhatsAppTemplateSetting;
use App\Models\restaurant\RestaurantWhatsAppTemplateSetting;
use App\Models\appointments\AppointmentWhatsAppTemplateSetting;

use App\Exports\WhatsAppTemplateExport;
use App\Imports\WhatsAppTemplateImport;
use Maatwebsite\Excel\Facades\Excel;

class SAWhatsAppTemplateAddSettingController extends Controller
{
    protected $repo;

    public function __construct(
        WhatsAppTemplateSettingInterface $repo
    ) {
        $this->repo = $repo;
    }

        public function index(Request $request)
        {
            
            $type = $request->type ?? 'staff';

            $filters = $request->only(['template_id', 'status','search']);

            switch ($type) {

                case 'electronic':

                    $query = ElectronicWhatsAppTemplateSetting::query();

                    if (!empty($filters['template_id'])) {
                        $query->where('id', $filters['template_id']);
                    }

                    if (!empty($filters['status'])) {
                        $query->where('status', $filters['status']);
                    }

                    if (!empty($filters['search'])) {
                        $query->where(function ($q) use ($filters) {
                            $q->where('template_name', 'like', '%' . $filters['search'] . '%')
                            ->orWhere('template_code', 'like', '%' . $filters['search'] . '%');
                        });
                    }

                    $records = $query->latest()->paginate(10);

                    break;

                    case 'resturant':

                        $query = RestaurantWhatsAppTemplateSetting::query();

                        if (!empty($filters['template_id'])) {
                            $query->where('id', $filters['template_id']);
                        }

                        if (!empty($filters['status'])) {
                            $query->where('status', $filters['status']);
                        }

                        if (!empty($filters['search'])) {
                            $query->where(function ($q) use ($filters) {
                                $q->where('template_name', 'like', '%' . $filters['search'] . '%')
                                ->orWhere('template_code', 'like', '%' . $filters['search'] . '%');
                            });
                        }
                        $records = $query->latest()->paginate(10);

                        break;

                    case 'appointment':

                        $query = AppointmentWhatsAppTemplateSetting::query();

                        if (!empty($filters['template_id'])) {
                            $query->where('id', $filters['template_id']);
                        }

                        if (!empty($filters['status'])) {
                            $query->where('status', $filters['status']);
                        }

                        if (!empty($filters['search'])) {
                            $query->where(function ($q) use ($filters) {
                                $q->where('template_name', 'like', '%' . $filters['search'] . '%')
                                ->orWhere('template_code', 'like', '%' . $filters['search'] . '%');
                            });
                        }
                        $records = $query->latest()->paginate(10);

                        break;

                default:

                   $query = WhatsAppTemplateSetting::query();

                if (!empty($filters['template_id'])) {
                    $query->where('id', $filters['template_id']);
                }

                if (!empty($filters['status'])) {
                    $query->where('status', $filters['status']);
                }

                if (!empty($filters['search'])) {
                    $query->where(function ($q) use ($filters) {
                        $q->where('template_name', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('template_code', 'like', '%' . $filters['search'] . '%');
                    });
                }

                $records = $query->with('tenant')->latest()->paginate(10);

                    // $records = $this->repo->getAll($filters);
            }
             $templateCount = $records->total();

            return view(
                'superadmin.whatsapp-template-settings.index',
                compact('records', 'type','templateCount')
            ); 
        }
    

        public function store(Request $request)
        {
            $this->repo->store($request->all());

            return response()->json([
                'success' => true
            ]);
        }

        public function update(Request $request, $id)
        {
            $this->repo->update($id, $request->all());

            return response()->json([
                'success' => true
            ]);
        }


        public function changeStatus(Request $request, $id)
        {
            $this->repo->updateStatus(
                $id,
                $request->status,
                $request->type
            );

            return response()->json([
                'success' => true
            ]);
        }
        
   

    


        public function exportTemplate()
        {
            return Excel::download(new WhatsAppTemplateExport, 'whatsapp_templates.xlsx');
        }

        public function importTemplate(Request $request)
        {
            $request->validate([
                'excel_file' => 'required|mimes:xlsx,xls,csv',
                'target_tenant_id' => 'required|integer',
            ]);

            try {
                Excel::import(new WhatsAppTemplateImport($request->target_tenant_id), $request->file('excel_file'));
                
                return redirect()->back()->with('success', 'Templates imported successfully for tenant ID: ' . $request->target_tenant_id);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
            }
        }
}