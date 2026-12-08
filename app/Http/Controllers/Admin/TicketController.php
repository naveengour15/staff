<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterTicketCategory;
use App\Models\TicketCategory;
use App\Models\TicketSubcategory;
use App\Models\TicketDescription;
use App\Models\CallCategory;
use Illuminate\Http\Request;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class TicketController extends Controller
{
    protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(
    ActionTrailRepositoryInterface $actionTrailRepository
    ){
        $this->actionTrailRepository = $actionTrailRepository;
    }
    public function index()
    {
        try {

            $tenantId = getTenantId();
            $masters = MasterTicketCategory::where('tenant_id', $tenantId)->latest()->paginate(20);


            $categories = TicketCategory::with('masterCategory')
                ->where('tenant_id', $tenantId)
                ->latest()
                ->paginate(20);

            $subcategories = TicketSubcategory::with(['masterCategory', 'ticketCategory'])
                ->where('tenant_id', $tenantId)
                ->latest()
                ->paginate(20);

            $descriptions = TicketDescription::with(['masterCategory', 'category', 'subcategory'])
                ->where('tenant_id', $tenantId)
                ->latest()
                ->paginate(20);

            $call_categories = CallCategory::latest()->where('tenant_id', $tenantId)->paginate(20);

            // Fetch all for dropdowns
            $all_masters = MasterTicketCategory::where('tenant_id', $tenantId)->get();
            $all_categories = TicketCategory::where('tenant_id', $tenantId)->get();
            $all_subcategories = TicketSubcategory::where('tenant_id', $tenantId)->get();

            return view('admin.ticket.index', compact(
                'masters',
                'categories',
                'subcategories',
                'descriptions',
                'call_categories',
                'all_masters',
                'all_categories',
                'all_subcategories'
            ));

        } catch (\Exception $e) {

            return back()->with('error', $e->getMessage());
        }
    }

    // master
    public function masterStore(Request $request)
    {
        try {

            $request->validate([
                'name' => 'required|unique:master_ticket_categories,name',
            ], [
                'name.required' => 'Master name is required.',
                'name.unique' => 'Master name already exists.',
            ]);

            $tenantId = getTenantId();

             $MasterTicketCategory =MasterTicketCategory::create([
                'tenant_id' => $tenantId,
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status ?? 'active',
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'master_ticket_categories',
                'reference_id' => $MasterTicketCategory->id,
                'action'       => 'add',
              
                'details'      => $MasterTicketCategory->toArray(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Master category created']);
            }
            return redirect()->back()->with('success', 'Master category created');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function masterUpdate(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|unique:master_ticket_categories,name,'.$id,
            ], [
                'name.required' => 'Master name is required.',
                'name.unique' => 'Master name already exists.',
            ]);

            $tenantId = getTenantId();
            $data = MasterTicketCategory::where('tenant_id', $tenantId)->findOrFail($id);
            $oldData = $data->toArray();

            $data->update([
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
            ]);

             $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'master_ticket_categories',
                'reference_id' => $data->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $data->toArray(),
            ]);


            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Master updated']);
            }
            return redirect()->back()->with('success', 'Master updated');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function masterDelete(Request $request, $id)
    {
        try {

            $tenantId = getTenantId();
            $data = MasterTicketCategory::where('tenant_id', $tenantId)->findOrFail($id);
            MasterTicketCategory::where('tenant_id', $tenantId)->findOrFail($id)->delete();

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'master_ticket_categories',
                'reference_id' => $id,
                'action'       => 'delete',
                'old_details'  => $data,
            
            ]);
            

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Master deleted']);
            }
            return redirect()->back()->with('success', 'Master deleted');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // category
    public function categoryStore(Request $request)
    {
        try {

            $request->validate([
                'master_category_id' => 'required',
                'name' => 'required|unique:ticket_categories,name',
            ], [
                'name.unique' => 'Category name already exists.',
            ]);

            $tenantId = getTenantId();
            $TicketCategory=TicketCategory::create([
                'tenant_id' => $tenantId,
                'master_category_id' => $request->master_category_id,
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status ?? 'active',
            ]);

             $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'ticket_categories',
                'reference_id' => $TicketCategory->id,
                'action'       => 'add',
              
                'details'      => $TicketCategory->toArray(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Category created']);
            }
            return redirect()->back()->with('success', 'Category created');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function categoryEdit($id)
    {
        try {

            $tenantId = getTenantId();
            $data = TicketCategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail();

            return response()->json([
                'status' => true,
                'data' => $data,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function categoryUpdate(Request $request, $id)
    {
        try {

            $request->validate([
                'master_category_id' => 'required',
                'name' => 'required|unique:ticket_categories,name,'.$id,
            ], [
                'master_category_id.required' => 'Master category is required.',
                'name.required' => 'Category name is required.',
                'name.unique' => 'Category name already exists.',
            ]);

            $tenantId = getTenantId();
            $data = TicketCategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail();
            $oldData = $data->toArray();
            $data->update([
                'master_category_id' => $request->master_category_id,
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
            ]);

             $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'ticket_categories',
                'reference_id' => $data->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $data->toArray(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Category updated successfully']);
            }
            return redirect()->back()->with('success', 'Category updated successfully');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function categoryDelete(Request $request, $id)
    {
        try {

            $tenantId = getTenantId();
              $data = TicketCategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail();
            TicketCategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail()->delete();

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'ticket_categories',
                'reference_id' => $id,
                'action'       => 'delete',
                'old_details'  => $data,
            
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Category deleted successfully']);
            }
            return redirect()->back()->with('success', 'Category deleted successfully');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function subStore(Request $request)
    {
        try {

            $request->validate([
                'master_category_id' => 'required',
                'ticket_category_id' => 'required',
                'name' => 'required',
            ], [
                'master_category_id.required' => 'Master category is required.',
                'ticket_category_id.required' => 'Category is required.',
                'name.required' => 'Sub category name is required.',
                'name.unique' => 'Sub category name already exists.',
            ]);

            $tenantId = getTenantId();

            $TicketSubcategory=TicketSubcategory::create([
                'tenant_id' => $tenantId,
                'master_category_id' => $request->master_category_id,
                'ticket_category_id' => $request->ticket_category_id,
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status ?? 'active',
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'ticket_subcategories',
                'reference_id' => $TicketSubcategory->id,
                'action'       => 'add',
              
                'details'      => $TicketSubcategory->toArray(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Sub category created']);
            }
            return redirect()->back()->with('success', 'Sub category created');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function subEdit($id)
    {
        try {

            $tenantId = getTenantId();
            $data = TicketSubcategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail();

            return response()->json([
                'status' => true,
                'data' => $data,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function subUpdate(Request $request, $id)
    {
        try {

            $request->validate([
                'master_category_id' => 'required',
                'ticket_category_id' => 'required',
                'name' => 'required|unique:ticket_subcategories,name,'.$id,
            ], [
                'master_category_id.required' => 'Master category is required.',
                'ticket_category_id.required' => 'Category is required.',
                'name.required' => 'Sub category name is required.',
                'name.unique' => 'Sub category name already exists.',
            ]);

            $request->validate([
                'master_category_id' => 'required',
                'ticket_category_id' => 'required',
                'name' => 'required|unique:ticket_subcategories,name,'.$id,
            ], [
                'master_category_id.required' => 'Master category is required.',
                'ticket_category_id.required' => 'Category is required.',
                'name.required' => 'Sub category name is required.',
                'name.unique' => 'Sub category name already exists.',
            ]);

           $tenantId = getTenantId();
           $data = TicketSubcategory::where('tenant_id', $tenantId)->findOrFail($id);
           $oldData = $data->toArray();

            $data->update([
                'master_category_id' => $request->master_category_id,
                'ticket_category_id' => $request->ticket_category_id,
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'ticket_subcategories',
                'reference_id' => $data->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $data->toArray(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Sub category updated']);
            }
            return redirect()->back()->with('success', 'Sub category updated');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function subDelete(Request $request, $id)
    {
        try {

            $tenantId = getTenantId();
            $data = TicketSubcategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail();
            TicketSubcategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail()->delete();

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'ticket_subcategories',
                'reference_id' => $id,
                'action'       => 'delete',
                'old_details'  => $data,
            
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Sub category deleted']);
            }
            return redirect()->back()->with('success', 'Sub category deleted');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // description
    public function descStore(Request $request)
    {
        try {
            $request->validate([
                'master_category_id' => 'required',
                'ticket_category_id' => 'required',
                'ticket_subcategory_id' => 'required',
                'description' => 'required',
            ]);

            $tenantId = getTenantId();
            $TicketDescription=TicketDescription::create([
                'tenant_id' => $tenantId,
                'master_category_id' => $request->master_category_id,
                'ticket_category_id' => $request->ticket_category_id,
                'ticket_subcategory_id' => $request->ticket_subcategory_id,
                'description' => $request->description,
                'status' => $request->status ?? 'active',
            ]);

             $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'ticket_descriptions',
                'reference_id' => $TicketDescription->id,
                'action'       => 'add',
              
                'details'      => $TicketDescription->toArray(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Ticket description created']);
            }
            return redirect()->back()->with('success', 'Ticket description created');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function descUpdate(Request $request, $id)
    {
        try {
            $request->validate([
                'master_category_id' => 'required',
                'ticket_category_id' => 'required',
                'ticket_subcategory_id' => 'required',
                'description' => 'required',
            ]);

            $tenantId = getTenantId();
            $data = TicketDescription::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail();
            $oldData = $data->toArray();
            $data->update([
                'master_category_id' => $request->master_category_id,
                'ticket_category_id' => $request->ticket_category_id,
                'ticket_subcategory_id' => $request->ticket_subcategory_id,
                'description' => $request->description,
                'status' => $request->status,
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'ticket_descriptions',
                'reference_id' => $data->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $data->toArray(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Ticket description updated']);
            }
            return redirect()->back()->with('success', 'Ticket description updated');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function descDelete(Request $request, $id)
    {
        try {
            $tenantId = getTenantId();
            $data = TicketDescription::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail();
            TicketDescription::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail()->delete();
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'ticket_descriptions',
                'reference_id' => $id,
                'action'       => 'delete',
                'old_details'  => $data,
            
            ]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Ticket description deleted']);
            }
            return redirect()->back()->with('success', 'Ticket description deleted');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // call category
    public function callStore(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|unique:call_categories,name',
            ]);

            $tenantId = getTenantId();
            $CallCategory=CallCategory::create([
                'tenant_id' => $tenantId,
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status ?? 'active',
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'call_categories',
                'reference_id' => $CallCategory->id,
                'action'       => 'add',
              
                'details'      => $CallCategory->toArray(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Call category created']);
            }
            return redirect()->back()->with('success', 'Call category created');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function callUpdate(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|unique:call_categories,name,'.$id,
            ]);

            $tenantId = getTenantId();
            $data = $data = CallCategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail();
            $oldData = $data->toArray();
            $data->update([
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
            ]);

             $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'call_categories',
                'reference_id' => $data->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $data->toArray(),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Call category updated']);
            }
            return redirect()->back()->with('success', 'Call category updated');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function callDelete(Request $request, $id)
    {
        try {
            $tenantId = getTenantId();
            $data = $data = CallCategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail();
            CallCategory::where('id', $id)->where('tenant_id', $tenantId)->firstOrFail()->delete();
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'call_categories',
                'reference_id' => $id,
                'action'       => 'delete',
                'old_details'  => $data,
            
            ]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Call category deleted']);
            }
            return redirect()->back()->with('success', 'Call category deleted');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getByMasterCategory($masterId)
    {
        $tenantId = getTenantId();
        $master = MasterTicketCategory::with([
            'categories:id,name,master_category_id'
        ])
        ->where('tenant_id', $tenantId)
        ->findOrFail($masterId);

        return response()->json([
            'status' => true,
            'data' => $master?->categories ?? []
        ]);
    }

}
