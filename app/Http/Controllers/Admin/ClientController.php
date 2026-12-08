<?php

namespace App\Http\Controllers\Admin;

use App\Repositories\Admin\ClientRepositoryInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\FsrClients;
use App\Models\City;
use App\Models\State;
use App\Repositories\Admin\ActionTrailRepositoryInterface;


class ClientController extends Controller
{
    protected $clientRepository;
    protected $actionTrailRepository;

    public function __construct(ClientRepositoryInterface $clientRepository, ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->clientRepository = $clientRepository;
        $this->actionTrailRepository = $actionTrailRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            //, 'from_date', 'to_date'
            $filters = $request->only(['search', 'status']);
            $sortBy = $request->get('sort_by', 'created_at');
            $sortDir = $request->get('sort_dir', 'desc');

            $clients = $this->clientRepository->paginate(20, $filters, $sortBy, $sortDir);
            return response()->json($clients);
        }

        return view('admin.client.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $tenantId = getTenantId();
        
        $rules = [
            'shop_name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'mobile'    => ['required', 'regex:/^[0-9]{10}$/', 'unique:fsr_clients,mobile,NULL,id,tenant_id,' . $tenantId . ',deleted_at,NULL'],
            'email'     => 'nullable|email|unique:fsr_clients,email,NULL,id,tenant_id,' . $tenantId . ',deleted_at,NULL',
            'address'   => 'nullable|string',
            'status'    => 'nullable|in:active,inactive',
            'country_id' => 'nullable|integer',
            'state_id'   => 'nullable|integer',
            'city_id'    => 'nullable|integer',
            'contact_name' => 'nullable|array',
            'contact_name.*' => 'nullable|string|max:255',
            'contact_mobile' => 'nullable|array',
            'contact_mobile.*' => 'nullable|required_with:contact_name.*|regex:/^[0-9]{10}$/',
        ];

        if ($request->filled('username')) {
            $rules['username'] = ['required', 'string', 'unique:fsr_clients,username,NULL,id,tenant_id,' . $tenantId . ',deleted_at,NULL', 'regex:/^\S*$/'];
        }
        
        if ($request->isMethod('post')) {
            $rules['password'] = 'nullable|string|min:6';
        }

        $validated = $request->validate($rules, [
            'username.regex' => 'Username must not contain spaces.',
            'mobile.regex'   => 'Mobile number must be exactly 10 digits.',
            'mobile.unique'  => 'This mobile number is already registered.',
            'contact_mobile.*.required_with' => 'Mobile number is required if contact name is provided.',
            'contact_mobile.*.regex' => 'Contact mobile must be exactly 10 digits.'
        ]);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            $validated['password'] = ''; // Or some default
        }
        $validated['username'] = $validated['username'] ?? '';
        $validated['status'] = $validated['status'] ?? 'active';
        
        $user = auth()->user();
        if ($user) {
            $validated['updated_by_id'] = $user->id;
            $validated['updated_by_role'] = $user->role_id;
            $validated['updated_by'] = $user->id;
        }

        return \DB::transaction(function () use ($validated, $request, $tenantId) {
            $fsrData = [
                'tenant_id' => $tenantId,
                'shop_name' => $validated['shop_name'],
                'retailer' => $validated['full_name'],
                'mobile' => $validated['mobile'],
                'email' => $validated['email'],
                'address_1' => $validated['address'],
                'city_id' => $validated['city_id'] ?? null,
                'state_id' => $validated['state_id'] ?? null,
                'inactive' => ($validated['status'] ?? 'active') === 'inactive' ? 1 : 0,
                'updated_by'=>$validated['updated_by'] ?? null,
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
                            'tenant_id' => $tenantId,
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

            return redirect()->route('admin.clients.index')->with('success', 'Client created successfully');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tenantId = getTenantId();
        $client = FsrClients::where('tenant_id', $tenantId)->findOrFail($id);
        $contacts = \App\Models\ClientContact::where('client_id', $id)->where('tenant_id', $tenantId)->get();

        if (request()->ajax()) {
            $clientData = $client->toArray();
            $clientData['full_name'] = $client->retailer ?: ($client->mini_retailer ?: ($client->distributor_name ?: ($client->super_distributor_name ?: '')));
            $clientData['address'] = $client->address_1;
            $clientData['status'] = $client->inactive > 0 ? 'inactive' : 'active';
            $clientData['country_id'] = 101; // India default
            
            return response()->json([
                'success' => true,
                'client'  => $clientData,
                'contacts' => $contacts
            ]);
        }

        return view('admin.client.edit', compact('client', 'contacts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tenantId = getTenantId();

        $rules = [
            'shop_name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'mobile'    => ['required', 'regex:/^[0-9]{10}$/', 'unique:fsr_clients,mobile,' . $id . ',id,tenant_id,' . $tenantId . ',deleted_at,NULL'],
            'email'     => ['nullable', 'email', 'unique:fsr_clients,email,' . $id . ',id,tenant_id,' . $tenantId . ',deleted_at,NULL'],
            'address'   => 'nullable|string',
            'status'    => 'nullable|in:active,inactive',
            'country_id' => 'nullable|integer',
            'state_id'   => 'nullable|integer',
            'city_id'    => 'nullable|integer',
            'contact_name' => 'nullable|array',
            'contact_name.*' => 'nullable|string|max:255',
            'contact_mobile' => 'nullable|array',
            'contact_mobile.*' => 'nullable|required_with:contact_name.*|regex:/^[0-9]{10}$/',
        ];

        if ($request->filled('username')) {
            $rules['username'] = ['required', 'string', 'unique:fsr_clients,username,' . $id . ',id,tenant_id,' . $tenantId . ',deleted_at,NULL', 'regex:/^\S*$/'];
        }

        $validated = $request->validate($rules, [
            'username.regex' => 'Username must not contain spaces.',
            'mobile.regex'   => 'Mobile number must be exactly 10 digits.',
            'mobile.unique'  => 'This mobile number is already registered.',
            'contact_mobile.*.required_with' => 'Mobile number is required if contact name is provided.',
            'contact_mobile.*.regex' => 'Contact mobile must be exactly 10 digits.'
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user = auth()->user();
        if ($user) {
            $validated['updated_by_id'] = $user->id;
            $validated['updated_by_role'] = $user->role_id;
        }

        return \DB::transaction(function () use ($validated, $request, $id, $tenantId) {
            $fsrData = [
                'tenant_id' => $tenantId,
                'shop_name' => $validated['shop_name'],
                'retailer' => $validated['full_name'],
                'mobile' => $validated['mobile'],
                'email' => $validated['email'],
                'address_1' => $validated['address'],
                'city_id' => $validated['city_id'] ?? null,
                'state_id' => $validated['state_id'] ?? null,
                'inactive' => ($validated['status'] ?? 'active') === 'inactive' ? 1 : 0,
            ];
            $client = $this->clientRepository->update($id, $fsrData);

            // Sync Contacts (Preserve existing, delete removed, add new)
            $existingIds = array_filter($request->contact_id ?? []);
            \App\Models\ClientContact::where('tenant_id', $tenantId)->where('client_id', $id)
                ->whereNotIn('id', $existingIds)
                ->delete();

            if ($request->has('contact_name')) {
                foreach ($request->contact_name as $index => $name) {
                    $mobile = $request->contact_mobile[$index] ?? '';
                    $contactId = $request->contact_id[$index] ?? null;

                    if (!empty($name) || !empty($mobile)) {
                        $client_contacts=\App\Models\ClientContact::updateOrCreate(
                            ['id' => $contactId, 'client_id' => $id, 'tenant_id' => $tenantId],
                            [
                                'tenant_id' => $tenantId,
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

            return redirect()->route('admin.clients.index')->with('success', 'Client updated successfully');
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

        return redirect()->route('admin.clients.index')->with('success', 'Client deleted successfully');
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
        $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        $clients = $this->clientRepository->getFiltered($filters, $sortBy, $sortDir);
        
        $filename = "clients_" . date('Y-m-d_H-i-s') . ".csv";
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Shop Name', ' Name','Mobile', 'Email', 'Address', 'Status', 'Created At',];

        $callback = function() use($clients, $columns) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM
            fputs($file, "\xEF\xBB\xBF");
            
            fputcsv($file, $columns);

            foreach ($clients as $client) {
                // Format contacts: Name1 Mobile1, Name2 Mobile2
                // $contactsString = $client->contacts->map(function($c) {
                //     return trim("{$c->name} {$c->mobile}");
                // })->implode(', ');


                fputcsv($file, [
                 $client->id,
                $client->shop_name,
                $client->retailer,
               '="' . $client->mobile . '"',
                $client->email,
                $client->address_1,
                $client->status,
                '="' . ($client->created_at ? $client->created_at->format('d-m-Y H:i') : '') . '"',
                    // $contactsString
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt,xlsx,xls'
        ]);

        $file = $request->file('csv_file');
        
        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
            $worksheet = $spreadsheet->getActiveSheet();
            $allRows = $worksheet->toArray();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to parse file: ' . $e->getMessage()
            ]);
        }

        if (empty($allRows)) {
            return response()->json([
                'success' => false,
                'message' => 'The uploaded file is empty.'
            ]);
        }

        // The first row is the header
        $headers = array_shift($allRows);

        $formatType = null;
        if ($this->findColumnIndex($headers, ['mini retailer']) !== false) {
            $formatType = 2; // Mini Retailer format
        } elseif ($this->findColumnIndex($headers, ['retailer']) !== false) {
            $formatType = 1; // Retailer format
        } elseif ($this->findColumnIndex($headers, ['Super Distributor Name']) !== false) {
            $formatType = 4; // User ID format
        }elseif ($this->findColumnIndex($headers, ['distributor name', 'distributor']) !== false) {
            $formatType = 3; // Distributor format
        }

        if ($formatType === null) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: The uploaded sheet format could not be recognized. The first row must contain one of these columns: "Retailer", "Mini Retailer", "Distributor Name", or "Super Distributor Name".'
            ]);
        }

        $synonymsMap = [
            'user_id' => ['user id', 'userid', 'user_id', 'user'],
            'master_distributor' => ['master distributor', 'masterdistributor', 'master_distributor'],
            'national_distributor' => ['national distributor', 'nationaldistributor', 'national_distributor'],
            'zonal_distributor' => ['zonal distributor', 'zonaldistributor', 'zonal_distributor'],
            'super_distributor' => ['super distributor', 'superdistributor'],
            'super_distributor_name' => ['super distributor name', 'superdistributorname', 'super_distributor_name'],
            'distributor_name' => ['distributor name', 'distributorname', 'distributor_name', 'distributor'],
            'retailer' => ['retailer', 'retailer name', 'retailer_name'],
            'mini_retailer' => ['mini retailer', 'miniretailer', 'mini_retailer'],
            'shop_name' => ['shop name', 'shopname', 'shop_name', 'shop'],
            'mobile' => ['mobile', 'mobile number', 'mobile_number', 'phone', 'phone number', 'contact'],
            'email' => ['email', 'email address', 'email_address', 'mail'],
            'address_1' => ['address 1', 'address1', 'address_1'],
            'address_2' => ['address 2', 'address2', 'address_2'],
            'city' => ['city', 'city name', 'city_name'],
            'state' => ['state', 'state name', 'state_name'],
            'postal_code' => ['postal code', 'postalcode', 'postal_code', 'zip', 'zip code', 'zipcode'],
            'fl_credit' => ['fl credit', 'flcredit', 'fl_credit'],
            'fl_return' => ['fl return', 'flreturn', 'fl_return'],
            'fl_debit' => ['fl debit', 'fldebit', 'fl_debit'],
            'fl_activation' => ['fl activation', 'flactivation', 'fl_activation'],
            'fl_balance' => ['fl balance', 'flbalance', 'fl_balance'],
            'apple_credit' => ['apple credit', 'applecredit', 'apple_credit'],
            'apple_return' => ['apple return', 'applereturn', 'apple_return'],
            'apple_debit' => ['apple debit', 'appledebit', 'apple_debit'],
            'apple_activation' => ['apple activation', 'appleactivation', 'apple_activation'],
            'apple_balance' => ['apple balance', 'applebalance', 'apple_balance'],
            'uninstall' => ['uninstall'],
            'inactive' => ['inactive'],
            'install' => ['install'],
            'total_uninstall' => ['total uninstall', 'totaluninstall', 'total_uninstall'],
            'total_inactive' => ['total inactive', 'totalinactive', 'total_inactive'],
            'total_install' => ['total install', 'totalinstall', 'total_install'],
            'total_balance' => ['total balance', 'totalbalance', 'total_balance'],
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
                'message' => 'Validation failed: The "Mobile" column is missing from the sheet.'
            ]);
        }

        $rows = [];
        $errors = [];
        $sheetMobiles = [];
        $rowNum = 2; // Row 1 is header

        foreach ($allRows as $row) {
            $row = array_map(function($cell) {
                return $cell !== null ? trim((string)$cell) : '';
            }, $row);

            // Skip empty rows
            if (empty(array_filter($row))) {
                $rowNum++;
                continue;
            }

            $mobileIndex = $indicesMap['mobile'];
            $mobile = isset($row[$mobileIndex]) ? preg_replace('/[^0-9]/', '', $row[$mobileIndex]) : '';

            // Clean country prefix 91 if it results in a 10-digit number
            if (strlen($mobile) === 12 && str_starts_with($mobile, '91')) {
                $mobile = substr($mobile, 2);
            }

            // Clean leading 0 if it results in a 10-digit number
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
                    'row' => $row,
                    'mobile' => $mobile,
                ];
            }
            $rowNum++;
        }

        if (empty($rows)) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: No valid rows were found in the uploaded sheet.',
                'errors' => array_values(array_unique($errors))
            ]);
        }

        $cityCache = [];
        $stateCache = [];

        $decimalFields = [
            'fl_credit', 'fl_return', 'fl_debit', 'fl_activation', 'fl_balance',
            'apple_credit', 'apple_return', 'apple_debit', 'apple_activation', 'apple_balance',
            'total_balance'
        ];
        
        $integerFields = [
            'user_id', 'uninstall', 'inactive', 'install',
            'total_uninstall', 'total_inactive', 'total_install'
        ];

        $created = 0;
        $updated = 0;

        $tenantId = getTenantId();
        \DB::beginTransaction();
        try {
            foreach ($rows as $item) {
                $row = $item['row'];
                $mobile = $item['mobile'];

                // City & State ID Resolution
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

                if ($stateId && empty($stateName)) {
                    $stateRow = State::where('id', $stateId)->first();
                    if ($stateRow) {
                        $stateName = $stateRow->name;
                    }
                }

                // Map Attributes
                $data = [
                    'updated_by' => auth()->id() ?: 1
                ];

                foreach ($indicesMap as $field => $index) {
                    if (in_array($field, ['city', 'state'])) {
                        continue;
                    }

                    $val = isset($row[$index]) ? trim($row[$index]) : '';

                    if (in_array($field, $decimalFields)) {
                        $cleanedVal = preg_replace('/[^\d.]/', '', $val);
                        $data[$field] = is_numeric($cleanedVal) ? (float)$cleanedVal : 0.00;
                    } elseif ($field === 'user_id') {
                        $cleanedVal = preg_replace('/[^\d]/', '', $val);
                        $data[$field] = is_numeric($cleanedVal) ? (int)$cleanedVal : null;
                    } elseif (in_array($field, $integerFields)) {
                        $cleanedVal = preg_replace('/[^\d]/', '', $val);
                        $data[$field] = is_numeric($cleanedVal) ? (int)$cleanedVal : 0;
                    } else {
                        $data[$field] = $val !== '' ? $val : null;
                    }
                }

                $data['city_id'] = $cityId;
                $data['city'] = $cityName !== '' ? $cityName : null;
                $data['state_id'] = $stateId;
                $data['state'] = $stateName !== '' ? $stateName : null;

                // Lookup existing FsrClients by mobile
                $fsrClient = FsrClients::where('tenant_id', $tenantId)->where('mobile', $mobile)->first();
                if ($fsrClient) {
                    $fsrClient->update($data);
                    $updated++;
                } else {
                    $data['tenant_id'] = $tenantId;
                    $data['mobile'] = $mobile;
                    FsrClients::create($data);
                    $created++;
                }
            }

            \DB::commit();

            $formatNames = [
                1 => 'Retailer',
                2 => 'Mini Retailer',
                3 => 'Distributor',
                4 => 'Super Distributor'
            ];
            $formatName = $formatNames[$formatType] ?? 'Unknown';

            if (!empty($errors)) {
                return response()->json([
                    'success' => false,
                    'message' => "Import completed with warnings ($formatName Format): $created created, $updated updated. Some invalid rows were skipped.",
                    'errors' => array_values(array_unique($errors))
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => "Import completed ($formatName Format): $created created, $updated updated successfully."
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error importing sheet: ' . $e->getMessage()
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
