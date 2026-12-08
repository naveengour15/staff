<?php

namespace App\Http\Controllers\Fsr;

use App\Repositories\Admin\ClientRepositoryInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\fsr\FsrClientRole;
use App\Models\fsr\FsrNewClient;
use App\Models\City;
use App\Models\State;
use App\Models\Country;


use App\Repositories\Admin\ActionTrailRepositoryInterface;

class FsrClientController extends Controller
{
 
    protected $clientRepository;
    protected $actionTrailRepository;

    public function __construct(ClientRepositoryInterface $clientRepository, ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->clientRepository = $clientRepository;
        $this->actionTrailRepository = $actionTrailRepository;
    }

 
     public function index(Request $request)
    {
        if ($request->ajax()) {
            $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy  = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');
            $perPage = (int) $request->get('per_page', 20);

            $clients = $this->clientRepository->paginate($perPage, $filters, $sortBy, $sortDir);

            return response()->json($clients);
        }

        // Non-AJAX: pass summary counts to the view
        $base = FsrNewClient::query();
        $totalCount    = $base->count();
        $activeCount   = (clone $base)->where('status', 'active')->count();
        $inactiveCount = (clone $base)->where('status', 'inactive')->count();

        $roles = FsrClientRole::where('role_status', 'ACTIVE')->get();

        return view('superadmin.fsr.clients.index', compact('totalCount', 'activeCount', 'inactiveCount', 'roles'));
    }   

   
    public function create()
    {
        //
    }

 
        public function store(Request $request)
    {
       
        $role = FsrClientRole::findOrFail($request->role_id);
        $rules = [
            'role_id'      => 'required|exists:fsr_client_role,id',
          'company_name'   => 'required|string|max:191',
            'fullname' => 'required|string|max:255',
            'mobile'    => ['required', 'regex:/^[0-9]{10}$/',\Illuminate\Validation\Rule::unique('fsr_new_clients', 'mobile')->whereNull('deleted_at')],
            'email'     => [
                'required', 
                'email',
                  \Illuminate\Validation\Rule::unique('fsr_new_clients', 'email')->whereNull('deleted_at'),
            ],
            'address1' => 'nullable|string',
            'address2' => 'nullable|string',
            'country'     => 'nullable|string|max:191',
            'state'       => 'nullable|string|max:191',
            'city'        => 'nullable|string|max:191',

           'country_id' => 'nullable|in:101',
            'state_id'   => 'nullable|exists:states,id',
            'city_id'    => 'nullable|exists:cities,id',
            'status'      => 'nullable|in:active,inactive',

            'contact_name' => 'nullable|array',
            'contact_name.*' => 'nullable|string|max:255',
            'contact_mobile' => 'nullable|array',
            'contact_mobile.*' => 'nullable|required_with:contact_name.*|regex:/^[0-9]{10}$/',
        ];

        $validated = $request->validate($rules, [
           
            'mobile.regex'   => 'Mobile number must be exactly 10 digits.',
            'mobile.unique'  => 'This mobile number is already registered.',
            'contact_mobile.*.required_with' => 'Mobile number is required if contact name is provided.',
            'contact_mobile.*.regex' => 'Contact mobile must be exactly 10 digits.'
        ]);

       
        return \DB::transaction(function () use ($validated, $request, $role) {
      
            $state   = State::find($request->state_id);
            $city    = City::find($request->city_id);
            $fsrData = [
                
                'role_id'      => $request->role_id,
                'role_name'    => $role->role_name,
                'fullname'     => $validated['fullname'],
                'company_name' => $validated['company_name'],
                'mobile' => $validated['mobile'],
                'email' => $validated['email'] ?? '',
                'address1' => $validated['address1'] ?? '',
                'address2' => $validated['address2'] ?? '',
                'country_name' => 'India',
                'state_name'    => $state?->name,
                'city_name'     => $city?->name,

                'status' => $validated['status'] ?? 'active',
                'created_by'   => auth()->id(),
                'updated_by'   => auth()->id(),
            ];
            $client = $this->clientRepository->create($fsrData);

            // Handle Contacts
            if ($request->has('contact_name')) {
                foreach ($request->contact_name as $index => $name) {
                    if (!empty($name) || !empty($request->contact_mobile[$index])) {
                        $client_contacts=\App\Models\ClientContact::create([
                            'client_id' => $client->id,
                            'name' => $name,
                            'mobile' => $request->contact_mobile[$index],
                            'status' => 'active',
                            'updated_by_id' => auth()->id(),
                            'updated_by_role' => auth()->user()->role_id ?? null,
                            
                        ]);

                        $this->actionTrailRepository->storeActionTrail([
                            'table_name'   => 'client_contacts',
                            'reference_id' => $client_contacts->id,
                            'action'       => 'add',
                            'details'      => $client_contacts->toArray(),
                        ]);
                    }
                }
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Client created successfully',
                    'client'  => $client
                ]);
            }

            return redirect()->route('superadmin.fsr.clients.index')->with('success', 'Client created successfully');
        });
    }
 

    public function edit(string $id)
    {
        $client = FsrNewClient::findOrFail($id);

        $contacts = \App\Models\ClientContact::where('client_id', $id)->get();

        // Name se State ID nikalo
        $state = State::where('name', $client->state_name)->first();

        // Name + State se City ID nikalo
        $city = null;

        if ($state) {
            $city = City::where('state_id', $state->id)
                        ->where('name', $client->city_name)
                        ->first();
        }

        if (request()->ajax()) {

            return response()->json([
                'success' => true,
                'client' => [
                    'id' => $client->id,
                    'company_name' => $client->company_name,
                    'fullname' => $client->fullname,
                    'mobile' => $client->mobile,
                    'email' => $client->email,
                    'address1' => $client->address1,
                    'address2' => $client->address2,
                    'status' => $client->status,
                    'role_id' => $client->role_id,

                    'country_id' => 101,
                    'state_id'   => optional($state)->id,
                    'city_id'    => optional($city)->id,
                ],
                'contacts' => $contacts
            ]);
        }

        return view('superadmin.fsr.clients.edit', compact('client', 'contacts'));
    }


    public function update(Request $request, string $id)
    {
      

        $rules = [
            'role_id' => 'required|exists:fsr_client_role,id',
             'company_name' => 'required|string|max:255',
            'fullname' => 'required|string|max:255',
            'mobile' => [
                'required',
                'regex:/^[0-9]{10}$/',
                \Illuminate\Validation\Rule::unique('fsr_new_clients', 'mobile')
                    ->ignore($id)
                    ->whereNull('deleted_at')
            ],
             'email' => [
                'required',
                'email',
                \Illuminate\Validation\Rule::unique('fsr_new_clients', 'email')
                    ->ignore($id)
                    ->whereNull('deleted_at')
            ],
            'address1' => 'nullable|string',
            'address2' => 'nullable|string',

            'status'    => 'nullable|in:active,inactive',
            'country_id' => 'nullable|in:101',
            'state_id'   => 'nullable|exists:states,id',
            'city_id'    => 'nullable|exists:cities,id',

            'contact_name' => 'nullable|array',
            'contact_name.*' => 'nullable|string|max:255',
            'contact_mobile' => 'nullable|array',
            'contact_mobile.*' => 'nullable|required_with:contact_name.*|regex:/^[0-9]{10}$/',
        ];

        $validated = $request->validate($rules, [
           
            'mobile.regex'   => 'Mobile number must be exactly 10 digits.',
            'mobile.unique'  => 'This mobile number is already registered.',
            'contact_mobile.*.required_with' => 'Mobile number is required if contact name is provided.',
            'contact_mobile.*.regex' => 'Contact mobile must be exactly 10 digits.'
        ]);

    
        return \DB::transaction(function () use ($validated, $request, $id) {
            $state = State::find($request->state_id);
            $city  = City::find($request->city_id);

        
            $fsrData = [
                'role_id'      => $request->role_id,
                'role_name'    => optional(FsrClientRole::find($request->role_id))->role_name,

                'company_name' => $validated['company_name'],
                'fullname'     => $validated['fullname'],
                'mobile' => $validated['mobile'],
                'email' => $validated['email'],
               
                'address1'     => $validated['address1'] ?? '',
                'address2'     => $validated['address2'] ?? '',
               
                'country_id'   => 101,
                'state_id'     => $request->state_id,
                'city_id'      => $request->city_id,

                'country_name' => 'India',
                'state_name'   => $state?->name,
                'city_name'    => $city?->name,
                'status' => $validated['status'] ?? 'active',
                'updated_by'   => auth()->id(),
            ];
            $client = $this->clientRepository->update($id, $fsrData);

            // Sync Contacts (Preserve existing, delete removed, add new)
            $existingIds = array_filter($request->contact_id ?? []);
            \App\Models\ClientContact::where('client_id', $id)
                ->whereNotIn('id', $existingIds)
                ->delete();

            if ($request->has('contact_name')) {
                foreach ($request->contact_name as $index => $name) {
                    $mobile = $request->contact_mobile[$index] ?? '';
                    $contactId = $request->contact_id[$index] ?? null;

                    if (!empty($name) || !empty($mobile)) {
                        $client_contacts=\App\Models\ClientContact::updateOrCreate(
                            ['id' => $contactId, 'client_id' => $id],
                            [
                               
                                'name' => $name,
                                'mobile' => $mobile,
                                'status' => 'active',
                                'updated_by_id' => auth()->id(),
                                'updated_by_role' => auth()->user()->role_id ?? null,
                            ]
                        );

                        $this->actionTrailRepository->storeActionTrail([
                            'table_name'   => 'client_contacts',
                            'reference_id' => $client_contacts->id,
                            'action'       => 'add',
                            'details'      => $client_contacts->toArray(),
                        ]);
                    }
                }
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Client updated successfully',
                    'client'  => $client
                ]);
            }

            return redirect()->route('superadmin.fsr.clients.index')->with('success', 'Client updated successfully');
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deleted = $this->clientRepository->delete($id);

        if (request()->ajax()) {
            return response()->json([
                'success' => $deleted ? true : false,
                'message' => $deleted ? 'Client deleted successfully' : 'Failed to delete client'
            ]);
        }

        return redirect()->route('superadmin.fsr.clients.index')->with('success', 'Client deleted successfully');
    }

    public function getCountries()
    {
        return response()->json(\DB::table('countries')->select('id', 'name')->get());
    }

    public function getStates($countryId)
    {
        return response()->json(\DB::table('states')->where('country_id', $countryId)->select('id', 'name')->get());
    }

    public function getCities($stateId)
    {
        return response()->json(\DB::table('cities')->where('state_id', $stateId)->select('id', 'name')->get());
    }


     public function export(Request $request)
    {
        $filters = $request->only([
            'search',
            'status',
            'from_date',
            'to_date'
        ]);

        $sortBy  = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $roleId = $request->get('role_id');

        $clients = $this->clientRepository
            ->getFiltered($filters, $sortBy, $sortDir,$roleId);

        $filename = "clients_" . now()->format('Y_m_d_His') . ".csv";

        $headers = [
            "Content-Type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate",
            "Expires"             => "0",
        ];

        $columns = [
            'ID',
            'Role',
            'Company Name',
            'Full Name',
            'Mobile',
            'Email',
            'Address 1',
            'Address 2',
            'Country',
            'State',
            'City',
            'Status',
            'Created At',
            'Contacts'
        ];

        $callback = function () use ($clients, $columns) {

            $file = fopen('php://output', 'w');

            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, $columns);

            foreach ($clients as $client) {

                $contacts = \App\Models\ClientContact::where('client_id', $client->id)
                    ->get()
                    ->map(function ($contact) {
                        return trim($contact->name . ' (' . $contact->mobile . ')');
                    })
                    ->implode(', ');

                fputcsv($file, [
                    $client->id,
                    $client->role_name,
                    $client->company_name,
                    $client->fullname,
                    $client->mobile,
                    $client->email,
                    $client->address1,
                    $client->address2,
                    $client->country_name,
                    $client->state_name,
                    $client->city_name,
                    ucfirst($client->status),
                    optional($client->created_at)->format('d-m-Y H:i'),
                    $contacts,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function findColumnIndex($headers, $synonyms)
    {
        foreach ($headers as $index => $header) {
            $normalizedHeader = strtolower(str_replace([' ', '_', '-'], '', trim($header)));
            foreach ($synonyms as $synonym) {
                $normalizedSynonym = strtolower(str_replace([' ', '_', '-'], '', trim($synonym)));
                if ($normalizedHeader === $normalizedSynonym) {
                    return $index;
                }
            }
        }
        return false;
    }

    

    public function channelBalance(Request $request, $id)
    {
        
        $clients = FsrNewClient::where('channel_client_id', $id)->get();

        if ($clients->isEmpty()) {

            if ($request->ajax()) {
                return response('No Data Found.', 404);
            }

            return redirect()
                ->route('superadmin.fsr.clients.index')
                ->with('error', 'No Data Found.');
        }

        return view('superadmin.fsr.clients.channel_balance', compact('clients'));
    }


    
    public function masterDistributor(Request $request)
    {
        // $roleId = FsrClientRole::where('role_name', 'Master Distributor')->value('id');
        // $base = FsrNewClient::where('role_id', $roleId);
          
         $role = FsrClientRole::where('role_name', 'Master Distributor')->first();
           
            if (!$role) {

            return view('superadmin.fsr.clients.master_distributor', [
                'totalCount'    => 0,
                'activeCount'   => 0,
                'inactiveCount' => 0,
                'roleId'        => null,
                'roleName'      => 'Master Distributor',
            ])->with('error', 'Master Distributor role not found.');
        }
        $roleId = $role->id;
        $roleName = $role->role_name;

        $base = FsrNewClient::where('role_id', $roleId)->whereHas('role', function ($q) {
        $q->where('role_status', 'ACTIVE');
        });

        if ($request->ajax()) {
            // $clients = (clone $base)->latest()->paginate(20);
               $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy  = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');
            $perPage = (int) $request->get('per_page', 20);

            $clients = $this->clientRepository->paginate($perPage, $filters, $sortBy, $sortDir,  $roleId );

            return response()->json($clients);
        }

            $totalCount    = (clone $base)->count();
            $activeCount   = (clone $base)->where('status', 'active')->count();
            $inactiveCount = (clone $base)->where('status', 'inactive')->count();
      

        return view('superadmin.fsr.clients.master_distributor', compact(
            'totalCount',
            'activeCount',
            'inactiveCount',
              'roleId',
            'roleName'
        ));
    }

    public function nationalDistributor(Request $request)
    {
        // $roleId = FsrClientRole::where('role_name', 'National Distributor')->value('id');
        // $base = FsrNewClient::where('role_id', $roleId);
      
         $role = FsrClientRole::where('role_name', 'National Distributor')->first();

          if (!$role) {

            return view('superadmin.fsr.clients.national_distributor', [
                'totalCount'    => 0,
                'activeCount'   => 0,
                'inactiveCount' => 0,
                'roleId'        => null,
                'roleName'      => 'Master Distributor',
            ])->with('error', 'Master Distributor role not found.');
        }

        $roleId = $role->id;
        $roleName = $role->role_name;

        $base = FsrNewClient::where('role_id', $roleId)->whereHas('role', function ($q) {
        $q->where('role_status', 'ACTIVE');
        });

        if ($request->ajax()) {
            // $clients = (clone $base)->latest()->paginate(20);

            $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy  = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');
            $perPage = (int) $request->get('per_page', 20);
          
            $clients = $this->clientRepository->paginate($perPage, $filters, $sortBy, $sortDir,  $roleId);
            return response()->json($clients);
        }

        $totalCount    = (clone $base)->count();
        $activeCount   = (clone $base)->where('status', 'active')->count();
        $inactiveCount = (clone $base)->where('status', 'inactive')->count();

        return view('superadmin.fsr.clients.national_distributor', compact(
            'totalCount',
            'activeCount',
            'inactiveCount',
              'roleId',
            'roleName'
        ));
    }

    public function superDistributor(Request $request)
    {
        // $roleId = FsrClientRole::where('role_name', 'Super Distributor')->value('id');

        // $base = FsrNewClient::where('role_id', $roleId);

          $role = FsrClientRole::where('role_name', 'Super Distributor')->first();

            if (!$role) {

            return view('superadmin.fsr.clients.super_distributor', [
                'totalCount'    => 0,
                'activeCount'   => 0,
                'inactiveCount' => 0,
                'roleId'        => null,
                'roleName'      => 'Master Distributor',
            ])->with('error', 'Master Distributor role not found.');
        }

            $roleId = $role->id;
            $roleName = $role->role_name;
          $base = FsrNewClient::where('role_id', $roleId)->whereHas('role', function ($q) {
          $q->where('role_status', 'ACTIVE');
         });

        if ($request->ajax()) {
            // $clients = (clone $base)->latest()->paginate(20);
         
            $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy  = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');
            $perPage = (int) $request->get('per_page', 20);
          
            $clients = $this->clientRepository->paginate($perPage, $filters, $sortBy, $sortDir,  $roleId);

         
            return response()->json($clients);
        }

        $totalCount    = (clone $base)->count();
        $activeCount   = (clone $base)->where('status', 'active')->count();
        $inactiveCount = (clone $base)->where('status', 'inactive')->count();

        return view('superadmin.fsr.clients.super_distributor', compact(
            'totalCount',
            'activeCount',
            'inactiveCount',
              'roleId',
            'roleName'
        ));
    }

    public function distributor(Request $request)
    {
        // $roleId = FsrClientRole::where('role_name', 'Distributor')->value('id');
        // $base = FsrNewClient::where('role_id', $roleId);

         $role = FsrClientRole::where('role_name', 'Distributor')->first();

           if (!$role) {

            return view('superadmin.fsr.clients.distributor', [
                'totalCount'    => 0,
                'activeCount'   => 0,
                'inactiveCount' => 0,
                'roleId'        => null,
                'roleName'      => 'Master Distributor',
            ])->with('error', 'Master Distributor role not found.');
        }
            $roleId = $role->id;
            $roleName = $role->role_name;
          $base = FsrNewClient::where('role_id', $roleId)->whereHas('role', function ($q) {
          $q->where('role_status', 'ACTIVE');
         });


        if ($request->ajax()) {
            // $clients = (clone $base)->latest()->paginate(20);
            
            $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy  = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');
            $perPage = (int) $request->get('per_page', 20);
          
            $clients = $this->clientRepository->paginate($perPage, $filters, $sortBy, $sortDir,  $roleId);

            return response()->json($clients);
        }

        $totalCount    = (clone $base)->count();
        $activeCount   = (clone $base)->where('status', 'active')->count();
        $inactiveCount = (clone $base)->where('status', 'inactive')->count();

        return view('superadmin.fsr.clients.distributor', compact(
            'totalCount',
            'activeCount',
            'inactiveCount',
              'roleId',
            'roleName'
        ));
    }

    public function fos(Request $request)
    {
        // $roleId = FsrClientRole::where('role_name', 'FOS')->value('id');
        // $base = FsrNewClient::where('role_id', $roleId);

        $role = FsrClientRole::where('role_name', 'FOS')->first();

          if (!$role) {

            return view('superadmin.fsr.clients.fos', [
                'totalCount'    => 0,
                'activeCount'   => 0,
                'inactiveCount' => 0,
                'roleId'        => null,
                'roleName'      => 'Master Distributor',
            ])->with('error', 'Master Distributor role not found.');
        }
            $roleId = $role->id;
            $roleName = $role->role_name;
        $base = FsrNewClient::where('role_id', $roleId)->whereHas('role', function ($q) {
         $q->where('role_status', 'ACTIVE');
         });
        

        if ($request->ajax()) {
            // $clients = (clone $base)->latest()->paginate(20);
            
            $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy  = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');
            $perPage = (int) $request->get('per_page', 20);
          
            $clients = $this->clientRepository->paginate($perPage, $filters, $sortBy, $sortDir,  $roleId);

            return response()->json($clients);
        }

        $totalCount    = (clone $base)->count();
        $activeCount   = (clone $base)->where('status', 'active')->count();
        $inactiveCount = (clone $base)->where('status', 'inactive')->count();

        return view('superadmin.fsr.clients.fos', compact(
            'totalCount',
            'activeCount',
            'inactiveCount',
              'roleId',
            'roleName'
        ));
    }

    public function retailer(Request $request)
    {
        // $roleId = FsrClientRole::where('role_name', 'Retailer')->value('id');
        // $base = FsrNewClient::where('role_id', $roleId);

         $role = FsrClientRole::where('role_name', 'Retailer')->first();

           if (!$role) {

            return view('superadmin.fsr.clients.retailer', [
                'totalCount'    => 0,
                'activeCount'   => 0,
                'inactiveCount' => 0,
                'roleId'        => null,
                'roleName'      => 'Master Distributor',
            ])->with('error', 'Master Distributor role not found.');
        }

            $roleId = $role->id;
            $roleName = $role->role_name;
        $base = FsrNewClient::where('role_id', $roleId)->whereHas('role', function ($q) {
        $q->where('role_status', 'ACTIVE');
        });

        if ($request->ajax()) {
            // $clients = (clone $base)->latest()->paginate(20);
          
            $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy  = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');
            $perPage = (int) $request->get('per_page', 20);
          
            $clients = $this->clientRepository->paginate($perPage, $filters, $sortBy, $sortDir,  $roleId);

          
            return response()->json($clients);
        }

        $totalCount    = (clone $base)->count();
        $activeCount   = (clone $base)->where('status', 'active')->count();
        $inactiveCount = (clone $base)->where('status', 'inactive')->count();

        return view('superadmin.fsr.clients.retailer', compact(
            'totalCount',
            'activeCount',
            'inactiveCount',
              'roleId',
            'roleName'
        ));
    }

    public function miniRetailer(Request $request)
    {
        // $roleId = FsrClientRole::where('role_name', 'Mini Retailer')->value('id');
        // $base = FsrNewClient::where('role_id', $roleId);

         $role = FsrClientRole::where('role_name', 'Mini Retailer')->first();
           if (!$role) {

            return view('superadmin.fsr.clients.mini_retailer', [
                'totalCount'    => 0,
                'activeCount'   => 0,
                'inactiveCount' => 0,
                'roleId'        => null,
                'roleName'      => 'Master Distributor',
            ])->with('error', 'Master Distributor role not found.');
        }

            $roleId = $role->id;
            $roleName = $role->role_name;
        $base = FsrNewClient::where('role_id', $roleId)->whereHas('role', function ($q) {
        $q->where('role_status', 'ACTIVE');
        });

        if ($request->ajax()) {
            // $clients = (clone $base)->latest()->paginate(20);
          
            $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy  = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');
            $perPage = (int) $request->get('per_page', 20);
          
            $clients = $this->clientRepository->paginate($perPage, $filters, $sortBy, $sortDir,  $roleId);

          
            return response()->json($clients);
        }

        $totalCount    = (clone $base)->count();
        $activeCount   = (clone $base)->where('status', 'active')->count();
        $inactiveCount = (clone $base)->where('status', 'inactive')->count();

        return view('superadmin.fsr.clients.mini_retailer', compact(
            'totalCount',
            'activeCount',
            'inactiveCount',
              'roleId',
            'roleName'
        ));
    }

    /*public function viewDetails(Request $request, $id)
    {
   
        // $clients = FsrNewClient::where('channel_client_id', $roleId)->orderBy('fullname')->get();
          $clients = FsrNewClient::where('channel_client_id', $id)->get();

        if ($clients->isEmpty()) {

            if ($request->ajax()) {
                return response('No Data Found.',404);
            }

            return back()->with('error','No Data Found.');
        }

         $backUrl = $request->get('back');
        return view('superadmin.fsr.clients.view_detail', compact('clients','backUrl'));
    }*/

  
  
    public function viewDetails(Request $request, $id)
    {
        $clients = FsrNewClient::where('channel_client_id', $id)->get();

        if ($clients->isEmpty()) {

            if ($request->ajax()) {
                return response('No Data Found.', 404);
            }

            return back()->with('error', 'No Data Found.');
        }

        $backUrl = $request->get('back');

        return view('superadmin.fsr.clients.view_detail', compact('clients', 'backUrl'));
    }

}