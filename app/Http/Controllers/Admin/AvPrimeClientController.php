<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\ClientContact;
use App\Models\City;
use App\Models\State;
use App\Models\Country;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;

class AvPrimeClientController extends Controller
{
    protected $actionTrailRepository;

    public function __construct(ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->actionTrailRepository = $actionTrailRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $tenantId = getTenantId();
            $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
            $sortBy = $request->get('sort_by', 'id');
            $sortDir = $request->get('sort_dir', 'desc');

            $allowedSorts = ['id', 'shop_name', 'full_name', 'mobile', 'email', 'status', 'created_at'];
            if (!in_array($sortBy, $allowedSorts)) {
                $sortBy = 'id';
            }

            $query = Client::with(['contacts', 'city', 'state', 'country'])
                ->where('tenant_id', $tenantId);

            if (!empty($filters['search'])) {
                $search = $filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('shop_name', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('pincode', 'like', "%{$search}%");
                });
            }

            if (!empty($filters['status'])) {
                $query->where('status', $filters['status']);
            }

            if (!empty($filters['from_date'])) {
                $query->whereDate('created_at', '>=', $filters['from_date']);
            }

            if (!empty($filters['to_date'])) {
                $query->whereDate('created_at', '<=', $filters['to_date']);
            }

            $clients = $query->orderBy($sortBy, $sortDir)->paginate(20);

            return response()->json($clients);
        }

        return view('admin.client-av-prime.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $tenantId = getTenantId();

        $rules = [
            'shop_name'      => 'required|string|max:255',
            'full_name'      => 'required|string|max:255',
            'mobile'         => ['required', 'regex:/^[0-9]{10}$/', 'unique:clients,mobile,NULL,id,tenant_id,' . $tenantId . ',deleted_at,NULL'],
            'email'          => 'nullable|email|unique:clients,email,NULL,id,tenant_id,' . $tenantId . ',deleted_at,NULL',
            'address'        => 'nullable|string',
            'status'         => 'nullable|in:active,inactive',
            'country_id'     => 'nullable|integer',
            'state_id'       => 'nullable|integer',
            'city_id'        => 'nullable|integer',
            'pincode'        => 'nullable|string|max:20',
            'contact_name'   => 'nullable|array',
            'contact_name.*' => 'nullable|string|max:255',
            'contact_mobile' => 'nullable|array',
            'contact_mobile.*' => 'nullable|required_with:contact_name.*|regex:/^[0-9]{10}$/',
        ];

        if ($request->filled('username')) {
            $rules['username'] = ['required', 'string', 'unique:clients,username,NULL,id,tenant_id,' . $tenantId . ',deleted_at,NULL', 'regex:/^\S*$/'];
        }

        if ($request->filled('password')) {
            $rules['password'] = 'nullable|string|min:6';
        }

        $validated = $request->validate($rules, [
            'username.regex'                 => 'Username must not contain spaces.',
            'username.unique'                => 'This username is already taken.',
            'mobile.regex'                   => 'Mobile number must be exactly 10 digits.',
            'mobile.unique'                  => 'This mobile number is already registered.',
            'email.unique'                   => 'This email address is already registered.',
            'contact_mobile.*.required_with' => 'Mobile number is required if contact name is provided.',
            'contact_mobile.*.regex'         => 'Contact mobile must be exactly 10 digits.',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            $validated['password'] = bcrypt('123456');
        }

        $validated['tenant_id'] = $tenantId;
        $validated['status'] = $validated['status'] ?? 'active';
        $validated['username'] = !empty($validated['username']) ? $validated['username'] : ($validated['mobile'] ?? '');

        $user = auth()->user();
        if ($user) {
            $validated['updated_by_id'] = $user->id;
            $validated['updated_by_role'] = $user->role_id ?? null;
        }

        try {
            return DB::transaction(function () use ($validated, $request, $tenantId) {
                $clientData = [
                    'tenant_id'       => $tenantId,
                    'shop_name'       => $validated['shop_name'],
                    'full_name'       => $validated['full_name'],
                    'username'        => $validated['username'],
                    'password'        => $validated['password'],
                    'mobile'          => $validated['mobile'],
                    'email'           => $validated['email'] ?? null,
                    'address'         => $validated['address'] ?? null,
                    'country_id'      => $validated['country_id'] ?? 101,
                    'state_id'        => $validated['state_id'] ?? null,
                    'city_id'         => $validated['city_id'] ?? null,
                    'pincode'         => $validated['pincode'] ?? null,
                    'status'          => $validated['status'],
                    'updated_by_id'   => $validated['updated_by_id'] ?? null,
                    'updated_by_role' => $validated['updated_by_role'] ?? null,
                ];

                $client = Client::create($clientData);

                // Action trail for client creation
                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'clients',
                    'reference_id' => $client->id,
                    'action'       => 'add',
                    'details'      => $client->toArray(),
                ]);

                // Handle Contacts
                if ($request->has('contact_name')) {
                    foreach ($request->contact_name as $index => $name) {
                        $cMobile = $request->contact_mobile[$index] ?? null;
                        if (!empty($name) || !empty($cMobile)) {
                            $contact = ClientContact::create([
                                'tenant_id'       => $tenantId,
                                'client_id'       => $client->id,
                                'name'            => $name,
                                'mobile'          => $cMobile,
                                'status'          => 'active',
                                'updated_by_id'   => auth()->id(),
                                'updated_by_role' => auth()->user()->role_id ?? null,
                            ]);

                            $this->actionTrailRepository->storeActionTrail([
                                'table_name'   => 'client_contacts',
                                'reference_id' => $contact->id,
                                'action'       => 'add',
                                'details'      => $contact->toArray(),
                            ]);
                        }
                    }
                }

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Client created successfully',
                        'client'  => $client,
                    ]);
                }

                return redirect()->route('admin.clients.av-prime')->with('success', 'Client created successfully');
            });
        } catch (\Throwable $e) {
            Log::error('AV-Prime Client Create Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating client: ' . $e->getMessage(),
                ], 422);
            }

            return back()->withInput()->with('error', 'Error creating client: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tenantId = getTenantId();
        $client = Client::where('tenant_id', $tenantId)->findOrFail($id);
        $contacts = ClientContact::where('client_id', $id)->where('tenant_id', $tenantId)->get();

        if (request()->ajax()) {
            return response()->json([
                'success'  => true,
                'client'   => $client,
                'contacts' => $contacts,
            ]);
        }

        return response()->json([
            'success'  => true,
            'client'   => $client,
            'contacts' => $contacts,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tenantId = getTenantId();
        $client = Client::where('tenant_id', $tenantId)->findOrFail($id);

        $rules = [
            'shop_name'      => 'required|string|max:255',
            'full_name'      => 'required|string|max:255',
            'mobile'         => ['required', 'regex:/^[0-9]{10}$/', 'unique:clients,mobile,' . $id . ',id,tenant_id,' . $tenantId . ',deleted_at,NULL'],
            'email'          => ['nullable', 'email', 'unique:clients,email,' . $id . ',id,tenant_id,' . $tenantId . ',deleted_at,NULL'],
            'address'        => 'nullable|string',
            'status'         => 'nullable|in:active,inactive',
            'country_id'     => 'nullable|integer',
            'state_id'       => 'nullable|integer',
            'city_id'        => 'nullable|integer',
            'pincode'        => 'nullable|string|max:20',
            'contact_name'   => 'nullable|array',
            'contact_name.*' => 'nullable|string|max:255',
            'contact_mobile' => 'nullable|array',
            'contact_mobile.*' => 'nullable|required_with:contact_name.*|regex:/^[0-9]{10}$/',
        ];

        if ($request->filled('username')) {
            $rules['username'] = ['required', 'string', 'unique:clients,username,' . $id . ',id,tenant_id,' . $tenantId . ',deleted_at,NULL', 'regex:/^\S*$/'];
        }

        if ($request->filled('password')) {
            $rules['password'] = 'nullable|string|min:6';
        }

        $validated = $request->validate($rules, [
            'username.regex'                 => 'Username must not contain spaces.',
            'username.unique'                => 'This username is already taken.',
            'mobile.regex'                   => 'Mobile number must be exactly 10 digits.',
            'mobile.unique'                  => 'This mobile number is already registered.',
            'email.unique'                   => 'This email address is already registered.',
            'contact_mobile.*.required_with' => 'Mobile number is required if contact name is provided.',
            'contact_mobile.*.regex'         => 'Contact mobile must be exactly 10 digits.',
        ]);

        $user = auth()->user();
        if ($user) {
            $validated['updated_by_id'] = $user->id;
            $validated['updated_by_role'] = $user->role_id ?? null;
        }

        try {
            return DB::transaction(function () use ($validated, $request, $client, $id, $tenantId) {
                $oldData = $client->toArray();

                $clientData = [
                    'shop_name'       => $validated['shop_name'],
                    'full_name'       => $validated['full_name'],
                    'mobile'          => $validated['mobile'],
                    'email'           => $validated['email'] ?? null,
                    'address'         => $validated['address'] ?? null,
                    'country_id'      => $validated['country_id'] ?? 101,
                    'state_id'        => $validated['state_id'] ?? null,
                    'city_id'         => $validated['city_id'] ?? null,
                    'pincode'         => $validated['pincode'] ?? null,
                    'status'          => $validated['status'] ?? 'active',
                    'updated_by_id'   => $validated['updated_by_id'] ?? null,
                    'updated_by_role' => $validated['updated_by_role'] ?? null,
                ];

                if ($request->filled('username')) {
                    $clientData['username'] = $validated['username'];
                }

                if ($request->filled('password')) {
                    $clientData['password'] = bcrypt($validated['password']);
                }

                $client->update($clientData);

                // Action Trail
                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'clients',
                    'reference_id' => $client->id,
                    'action'       => 'edit',
                    'old_details'  => $oldData,
                    'details'      => $client->toArray(),
                ]);

                // Sync Contacts (Preserve existing, delete removed, add new)
                $existingIds = array_filter($request->contact_id ?? []);
                ClientContact::where('tenant_id', $tenantId)
                    ->where('client_id', $id)
                    ->whereNotIn('id', $existingIds)
                    ->delete();

                if ($request->has('contact_name')) {
                    foreach ($request->contact_name as $index => $name) {
                        $mobile = $request->contact_mobile[$index] ?? '';
                        $contactId = $request->contact_id[$index] ?? null;

                        if (!empty($name) || !empty($mobile)) {
                            $contact = ClientContact::updateOrCreate(
                                ['id' => $contactId, 'client_id' => $id, 'tenant_id' => $tenantId],
                                [
                                    'tenant_id'       => $tenantId,
                                    'name'            => $name,
                                    'mobile'          => $mobile,
                                    'status'          => 'active',
                                    'updated_by_id'   => auth()->id(),
                                    'updated_by_role' => auth()->user()->role_id ?? null,
                                ]
                            );

                            $this->actionTrailRepository->storeActionTrail([
                                'table_name'   => 'client_contacts',
                                'reference_id' => $contact->id,
                                'action'       => 'edit',
                                'details'      => $contact->toArray(),
                            ]);
                        }
                    }
                }

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Client updated successfully',
                        'client'  => $client,
                    ]);
                }

                return redirect()->route('admin.clients.av-prime')->with('success', 'Client updated successfully');
            });
        } catch (\Throwable $e) {
            Log::error('AV-Prime Client Update Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating client: ' . $e->getMessage(),
                ], 422);
            }

            return back()->withInput()->with('error', 'Error updating client: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tenantId = getTenantId();

        try {
            $client = Client::where('tenant_id', $tenantId)->findOrFail($id);
            $oldData = $client->toArray();

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'clients',
                'reference_id' => $id,
                'action'       => 'delete',
                'old_details'  => $oldData,
            ]);

            $deleted = $client->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => $deleted ? true : false,
                    'message' => $deleted ? 'Client deleted successfully' : 'Failed to delete client',
                ]);
            }

            return redirect()->route('admin.clients.av-prime')->with('success', 'Client deleted successfully');
        } catch (\Throwable $e) {
            Log::error('AV-Prime Client Delete Error: ' . $e->getMessage());

            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting client: ' . $e->getMessage(),
                ], 422);
            }

            return back()->with('error', 'Error deleting client: ' . $e->getMessage());
        }
    }

    public function getCountries()
    {
        return response()->json(DB::table('countries')->select('id', 'name')->get());
    }

    public function getStates($countryId)
    {
        return response()->json(DB::table('states')->where('country_id', $countryId)->select('id', 'name')->get());
    }

    public function getCities($stateId)
    {
        return response()->json(DB::table('cities')->where('state_id', $stateId)->select('id', 'name')->get());
    }

    /**
     * Export clients as CSV.
     */
    public function export(Request $request)
    {
        $tenantId = getTenantId();
        $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
        $sortBy = $request->get('sort_by', 'id');
        $sortDir = $request->get('sort_dir', 'desc');

        $query = Client::with(['contacts', 'city', 'state', 'country'])
            ->where('tenant_id', $tenantId);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('shop_name', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('pincode', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (!empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        $clients = $query->orderBy($sortBy, $sortDir)->get();

        $filename = "clients_av_prime_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0",
        ];

        $columns = ['ID', 'Shop Name', 'Client Name', 'Mobile', 'Email', 'Address', 'City', 'State', 'Pincode', 'Status', 'Contacts', 'Created At'];

        $callback = function () use ($clients, $columns) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            foreach ($clients as $client) {
                $contactsString = $client->contacts ? $client->contacts->map(function ($c) {
                    return trim("{$c->name} ({$c->mobile})");
                })->implode(', ') : '';

                fputcsv($file, [
                    $client->id,
                    $client->shop_name ?? '',
                    $client->full_name ?? '',
                    '="' . ($client->mobile ?? '') . '"',
                    $client->email ?? '',
                    $client->address ?? '',
                    $client->city?->name ?? '',
                    $client->state?->name ?? '',
                    $client->pincode ?? '',
                    ucfirst($client->status ?? 'active'),
                    $contactsString,
                    '="' . ($client->created_at ? $client->created_at->format('d-m-Y H:i') : '') . '"',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import clients from CSV/Excel into `clients` table.
     */
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt,xlsx,xls',
        ]);

        $file = $request->file('csv_file');

        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $worksheet = $spreadsheet->getActiveSheet();
            $allRows = $worksheet->toArray();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to parse file: ' . $e->getMessage(),
            ]);
        }

        if (empty($allRows)) {
            return response()->json([
                'success' => false,
                'message' => 'The uploaded file is empty.',
            ]);
        }

        // Header row
        $headers = array_shift($allRows);

        $synonymsMap = [
            'shop_name'     => ['shop name', 'shopname', 'shop_name', 'shop', 'business name', 'company name'],
            'full_name'     => ['full name', 'fullname', 'full_name', 'name', 'client name', 'clientname', 'retailer', 'owner name'],
            'mobile'        => ['mobile', 'mobile number', 'mobile_number', 'phone', 'phone number', 'contact'],
            'email'         => ['email', 'email address', 'email_address', 'mail'],
            'address'       => ['address', 'address 1', 'address_1', 'address1', 'full address', 'location'],
            'city'          => ['city', 'city name', 'city_name'],
            'state'         => ['state', 'state name', 'state_name'],
            'pincode'       => ['pincode', 'pin code', 'pin_code', 'postal code', 'postalcode', 'postal_code', 'zip', 'zip code', 'zipcode'],
            'status'        => ['status', 'client status'],
            'contact_name'  => ['contact name', 'contact person', 'contact_person', 'contact person name'],
            'contact_mobile'=> ['contact mobile', 'contact person mobile', 'contact_person_mobile', 'contact phone'],
        ];

        $indicesMap = [];
        foreach ($synonymsMap as $field => $synonyms) {
            $index = $this->findColumnIndex($headers, $synonyms);
            if ($index !== false) {
                $indicesMap[$field] = $index;
            }
        }

        if (!isset($indicesMap['mobile'])) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: The "Mobile" column is missing from the sheet.',
            ]);
        }

        $rows = [];
        $errors = [];
        $sheetMobiles = [];
        $rowNum = 2;

        foreach ($allRows as $row) {
            $row = array_map(function ($cell) {
                return $cell !== null ? trim((string)$cell) : '';
            }, $row);

            if (empty(array_filter($row))) {
                $rowNum++;
                continue;
            }

            $mobileIndex = $indicesMap['mobile'];
            $mobile = isset($row[$mobileIndex]) ? preg_replace('/[^0-9]/', '', $row[$mobileIndex]) : '';

            if (strlen($mobile) === 12 && str_starts_with($mobile, '91')) {
                $mobile = substr($mobile, 2);
            }

            if (strlen($mobile) === 11 && str_starts_with($mobile, '0')) {
                $mobile = substr($mobile, 1);
            }

            $rowHasError = false;

            if (empty($mobile)) {
                $errors[] = "Row $rowNum: Mobile number is missing.";
                $rowHasError = true;
            } elseif (strlen($mobile) !== 10) {
                $errors[] = "Row $rowNum: Mobile number ($mobile) must be exactly 10 digits.";
                $rowHasError = true;
            } else {
                if (in_array($mobile, $sheetMobiles)) {
                    $errors[] = "Row $rowNum: Duplicate mobile number ($mobile) found in the sheet.";
                    $rowHasError = true;
                } else {
                    $sheetMobiles[] = $mobile;
                }
            }

            if (!$rowHasError) {
                $rows[] = [
                    'rowNum' => $rowNum,
                    'row'    => $row,
                    'mobile' => $mobile,
                ];
            }
            $rowNum++;
        }

        if (empty($rows)) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: No valid rows were found in the uploaded sheet.',
                'errors'  => array_values(array_unique($errors)),
            ]);
        }

        $cityCache = [];
        $stateCache = [];
        $created = 0;
        $updated = 0;
        $tenantId = getTenantId();

        DB::beginTransaction();
        try {
            foreach ($rows as $item) {
                $row = $item['row'];
                $mobile = $item['mobile'];

                $shopName = isset($indicesMap['shop_name']) && isset($row[$indicesMap['shop_name']]) ? trim($row[$indicesMap['shop_name']]) : '';
                $fullName = isset($indicesMap['full_name']) && isset($row[$indicesMap['full_name']]) ? trim($row[$indicesMap['full_name']]) : '';
                $email = isset($indicesMap['email']) && isset($row[$indicesMap['email']]) ? trim($row[$indicesMap['email']]) : null;
                $address = isset($indicesMap['address']) && isset($row[$indicesMap['address']]) ? trim($row[$indicesMap['address']]) : null;
                $pincode = isset($indicesMap['pincode']) && isset($row[$indicesMap['pincode']]) ? trim($row[$indicesMap['pincode']]) : null;
                $statusVal = isset($indicesMap['status']) && isset($row[$indicesMap['status']]) ? strtolower(trim($row[$indicesMap['status']])) : 'active';
                $status = in_array($statusVal, ['active', 'inactive']) ? $statusVal : 'active';

                if (empty($shopName)) {
                    $shopName = !empty($fullName) ? $fullName : 'Shop - ' . $mobile;
                }
                if (empty($fullName)) {
                    $fullName = $shopName;
                }

                // City & State
                $cityName = isset($indicesMap['city']) && isset($row[$indicesMap['city']]) ? trim($row[$indicesMap['city']]) : '';
                $stateName = isset($indicesMap['state']) && isset($row[$indicesMap['state']]) ? trim($row[$indicesMap['state']]) : '';

                $cityId = null;
                $stateId = null;

                if (!empty($cityName)) {
                    $cityNameLower = strtolower($cityName);
                    if (array_key_exists($cityNameLower, $cityCache)) {
                        $cityRow = $cityCache[$cityNameLower];
                    } else {
                        $cityRow = City::whereRaw('LOWER(name) = ?', [$cityNameLower])->first();
                        $cityCache[$cityNameLower] = $cityRow;
                    }

                    if ($cityRow) {
                        $cityId = $cityRow->id;
                        $stateId = $cityRow->state_id;
                    }
                }

                if (!$stateId && !empty($stateName)) {
                    $stateNameLower = strtolower($stateName);
                    if (array_key_exists($stateNameLower, $stateCache)) {
                        $stateRow = $stateCache[$stateNameLower];
                    } else {
                        $stateRow = State::whereRaw('LOWER(name) = ?', [$stateNameLower])->first();
                        $stateCache[$stateNameLower] = $stateRow;
                    }

                    if ($stateRow) {
                        $stateId = $stateRow->id;
                    }
                }

                $data = [
                    'tenant_id'       => $tenantId,
                    'shop_name'       => $shopName,
                    'full_name'       => $fullName,
                    'username'        => $mobile,
                    'email'           => $email ?: null,
                    'address'         => $address ?: null,
                    'country_id'      => 101,
                    'state_id'        => $stateId,
                    'city_id'         => $cityId,
                    'pincode'         => $pincode ?: null,
                    'status'          => $status,
                    'updated_by_id'   => auth()->id(),
                    'updated_by_role' => auth()->user()->role_id ?? null,
                ];

                $existingClient = Client::where('tenant_id', $tenantId)->where('mobile', $mobile)->first();

                if ($existingClient) {
                    $existingClient->update($data);
                    $clientModel = $existingClient;
                    $updated++;
                } else {
                    $data['mobile'] = $mobile;
                    $data['password'] = bcrypt('123456');
                    $clientModel = Client::create($data);
                    $created++;
                }

                // Optional contacts import
                $contactName = isset($indicesMap['contact_name']) && isset($row[$indicesMap['contact_name']]) ? trim($row[$indicesMap['contact_name']]) : '';
                $contactMobile = isset($indicesMap['contact_mobile']) && isset($row[$indicesMap['contact_mobile']]) ? preg_replace('/[^0-9]/', '', trim($row[$indicesMap['contact_mobile']])) : '';

                if (!empty($contactName) || (!empty($contactMobile) && strlen($contactMobile) === 10)) {
                    ClientContact::firstOrCreate(
                        [
                            'tenant_id' => $tenantId,
                            'client_id' => $clientModel->id,
                            'mobile'    => $contactMobile ?: $mobile,
                        ],
                        [
                            'name'            => $contactName ?: $fullName,
                            'status'          => 'active',
                            'updated_by_id'   => auth()->id(),
                            'updated_by_role' => auth()->user()->role_id ?? null,
                        ]
                    );
                }
            }

            DB::commit();

            if (!empty($errors)) {
                return response()->json([
                    'success' => false,
                    'message' => "Import completed with warnings: $created created, $updated updated. Some invalid rows were skipped.",
                    'errors'  => array_values(array_unique($errors)),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => "Import completed successfully: $created created, $updated updated.",
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error importing sheet: ' . $e->getMessage(),
            ]);
        }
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
}
