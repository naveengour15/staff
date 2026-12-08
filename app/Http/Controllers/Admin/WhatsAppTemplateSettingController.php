<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WhatsAppTemplateSetting;
use App\Repositories\Admin\WhatsAppTemplateSettingInterface;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WhatsAppTemplateExport;
use App\Imports\WhatsAppTemplateImport;

class WhatsAppTemplateSettingController extends Controller
{
    protected $repo;

    public function __construct(
        WhatsAppTemplateSettingInterface $repo
    ) {
        $this->repo = $repo;
    }

    
    public function index(Request $request)
    {
        $filters = $request->only(['template_id', 'status']);
        $limit = $request->input('limit', 10);

        $templates = $this->repo->getAll($filters, $limit);

        $allTemplates = WhatsAppTemplateSetting::latest()->get();

        return view(
            'admin.whatsapp-template-settings.index',
            compact('templates', 'allTemplates')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'template_name' => 'required|string|max:255',
        ]);

        $store = $this->repo->store($request->all());

        if (!$store) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
            ], 500);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'WhatsApp template setting created successfully.',
        ]);
    }

    public function update(int $id, Request $request)
    {
        $request->validate([
            'template_name' => 'required|string|max:255',
            'language_code' => 'required|string|max:50',
        ]);

        $update = $this->repo->update($id, $request->all());

        if (!$update) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
            ], 500);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'WhatsApp template setting updated successfully.',
        ]);
    }

    public function updateStatus(Request $request, $id)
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
    public function statusUpdate(int $id, Request $request)
    {
        try {
            $request->validate([
                'status' => 'required|in:active,inactive'
            ]);


            $updated = $this->repo->statusUpdate($id, $request->status);

            if (!$updated) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong.'
                ], 500);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'WhatsApp template setting updated successfully.'
            ]);

        } catch (\Throwable $e) {

            \Log::error('Failed to update status', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong'
            ], 500);
        }
    }

    public function destroy(int $id)
    {
        $delete = $this->repo->delete($id);

        if (!$delete) {

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Template deleted successfully.'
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