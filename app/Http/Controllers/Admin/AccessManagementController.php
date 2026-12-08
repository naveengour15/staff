<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Repositories\Admin\AccessRepositoryInterface;
use Illuminate\Validation\Rule;


class AccessManagementController extends Controller
{
    protected $repo;

    public function __construct(AccessRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Display access management page
     */
    public function index(Request $request)
    {
        $users = $this->repo->getAll($request);
        $search = $request->search;
        return view('admin.access.index', compact('users', 'search'));
    }

    /**
     * Show form to create new access
     */
    public function create()
    {
        $data = $this->repo->getCreateData();
        return view('admin.access.create', $data);
    }

    /**
     * Store new access for an employee
     */
    public function store(Request $request)
    {
        $response = $this->repo->store($request);
        // Handle JsonResponse from repository
        $data = $response->getData();

        if (isset($data->status) && $data->status == true) {
            return redirect()
                ->route('admin.access.index')
                ->with('success', $data->message);
        }

        return redirect()
            ->back()
            ->with('error', $data->message ?? 'Failed to send admin user credentials to the employee');
    }

    /**
     * Show user access details
     */
    public function show(AdminUser $user)
    {
        $data = $this->repo->show($user);
        return view('admin.access.show', $data);
    }

    /**
     * Update user access settings
     */
    public function update(Request $request, AdminUser $user)
    {
        try {
            $this->repo->update($request, $user);
            return back()->with('success', 'Access updated');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store new module from access modal
     */
    public function storeModule(Request $request)
    {
        $tenantId = getTenantId();
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [ 'required', 'string', 'max:255', Rule::unique('modules', 'slug')->where(function ($query) use ($tenantId) { return $query->where('tenant_id', $tenantId); }), ],
            'status' => 'required|in:active,inactive',
        ]);

        try {
            \App\Models\Module::create([
                'tenant_id' => $tenantId,
                'name' => $request->name,
                'slug' => \Illuminate\Support\Str::slug($request->slug),
                'status' => $request->status,
            ]);

            return back()->with('success', 'Module added successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Bulk update user access
     */
    public function bulkUpdate(Request $request)
    {
        $count = $this->repo->bulkUpdate($request);
        return back()->with('success', "$count users updated");
    }

    /**
     * Delete user access
     */
    public function destroy(AdminUser $user)
    {
          try {
            $name = $this->repo->delete($user);
            return redirect()->route('admin.access.index')
                ->with('success', "Deleted $name");

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

   
}
