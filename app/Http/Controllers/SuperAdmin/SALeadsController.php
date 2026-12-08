<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class SALeadsController extends Controller
{
    /**
     * Display a listing of leads with filters & pagination.
     */
    public function index(Request $request)
    {
        $query = DB::table('leads');

        // Search
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('business_name', 'like', "%{$q}%")
                    ->orWhere('email',         'like', "%{$q}%")
                    ->orWhere('phone',         'like', "%{$q}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // City filter
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        // Source filter
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        $total  = $query->count();
        
        $allowedPerPages = [10, 25, 50, 100, 500, 1000, 2000, 5000];
        $perPage = (int) $request->get('per_page', 25);
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 25;
        }

        $page   = max(1, (int) $request->get('page', 1));
        $offset = ($page - 1) * $perPage;
        $pages  = $total > 0 ? (int) ceil($total / $perPage) : 1;

        $leads = $query->orderBy('created_at', 'desc')
                       ->offset($offset)
                       ->limit($perPage)
                       ->get();

        // Stats
        $stats = DB::table('leads')
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status='new'        THEN 1 ELSE 0 END) as new_count,
                SUM(CASE WHEN status='contacted'  THEN 1 ELSE 0 END) as contacted,
                SUM(CASE WHEN status='interested' THEN 1 ELSE 0 END) as interested,
                SUM(CASE WHEN status='converted'  THEN 1 ELSE 0 END) as converted,
                SUM(CASE WHEN status='rejected'   THEN 1 ELSE 0 END) as rejected
            ")
            ->first();

        return view('superadmin.leads.index', compact(
            'leads', 'total', 'page', 'pages', 'perPage', 'stats'
        ));
    }

    /**
     * Update lead status via AJAX.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:new,contacted,interested,converted,rejected']);

        DB::table('leads')->where('id', $id)->update([
            'status'     => $request->status,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Store a new lead.
     */
    public function store(Request $request)
    {
        $request->validate([
            'business_name' => 'nullable|string|max:255',
            'contact_name'  => 'nullable|string|max:255',
            'email'         => 'nullable|email|max:255',
            'phone'         => 'nullable|string|max:20',
            'city'          => 'nullable|string|max:255',
            'category'      => 'nullable|string|max:255',
            'website'       => 'nullable|string|max:255',
            'source'        => 'nullable|string|max:255',
            'leadtype'      => 'nullable|in:customer,retailer,other',
            'status'        => 'required|in:new,contacted,interested,converted,rejected'
        ]);

        DB::table('leads')->insert([
            'business_name' => $request->business_name,
            'contact_name'  => $request->contact_name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'city'          => $request->city,
            'category'      => $request->category,
            'website'       => $request->website,
            'source'        => $request->source,
            'leadtype'      => $request->leadtype ?? 'other',
            'status'        => $request->status,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Update an existing lead.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'business_name' => 'nullable|string|max:255',
            'contact_name'  => 'nullable|string|max:255',
            'email'         => 'nullable|email|max:255',
            'phone'         => 'nullable|string|max:20',
            'city'          => 'nullable|string|max:255',
            'category'      => 'nullable|string|max:255',
            'website'       => 'nullable|string|max:255',
            'source'        => 'nullable|string|max:255',
            'leadtype'      => 'nullable|in:customer,retailer,other',
            'status'        => 'required|in:new,contacted,interested,converted,rejected'
        ]);

        DB::table('leads')->where('id', $id)->update([
            'business_name' => $request->business_name,
            'contact_name'  => $request->contact_name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'city'          => $request->city,
            'category'      => $request->category,
            'website'       => $request->website,
            'source'        => $request->source,
            'leadtype'      => $request->leadtype ?? 'other',
            'status'        => $request->status,
            'updated_at'    => now(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete a lead via AJAX.
     */
    public function destroy($id)
    {
        DB::table('leads')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Export filtered leads as CSV.
     */
    public function export(Request $request)
    {
        $query = DB::table('leads');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('business_name', 'like', "%{$q}%")
                    ->orWhere('email',         'like', "%{$q}%")
                    ->orWhere('phone',         'like', "%{$q}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        $leads = $query->orderBy('created_at', 'desc')->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename=leads_' . date('Ymd_His') . '.csv',
        ];

        $callback = function () use ($leads) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM
            fputcsv($out, ['ID', 'Business Name', 'Contact', 'Phone', 'Email', 'Website', 'Address', 'City', 'Category', 'Source', 'Status', 'Created At']);
            foreach ($leads as $l) {
                fputcsv($out, [
                    $l->id,
                    $l->business_name ?? '',
                    $l->contact_name  ?? '',
                    $l->phone         ?? '',
                    $l->email         ?? '',
                    $l->website       ?? '',
                    $l->address       ?? '',
                    $l->city          ?? '',
                    $l->category      ?? '',
                    $l->source        ?? '',
                    $l->status        ?? '',
                    $l->created_at    ?? '',
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Download sample CSV template.
     */
    public function sampleCsv()
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename=sample_leads.csv',
        ];

        $callback = function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['business_name', 'contact_name', 'email', 'phone', 'website', 'address', 'city', 'category', 'leadtype']);
            fputcsv($out, ['ABC Digital Agency', 'Rahul Sharma',  'rahul@abcdigital.in', '9876543210', 'abcdigital.in',  'MG Road, Indore',       'Indore', 'Digital Marketing', 'retailer']);
            fputcsv($out, ['XYZ Traders',        'Priya Singh',   'priya@xyztraders.com','9123456789', '',               'Shop 4, Gandhi Nagar',  'Bhopal', 'Retail', 'other']);
            fputcsv($out, ['Tech Solutions Pvt', 'Amit Kumar',    'amit@techsol.in',     '9988776655', 'techsol.in',     'IT Park, Pune',         'Pune',   'Software', 'customer']);
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import leads from CSV or XLSX file.
     */
    public function import(Request $request)
    {
        $importId = $request->input('import_id', time());
        \Illuminate\Support\Facades\Cache::put('import_progress_' . $importId, ['imported' => 0, 'total' => 0], 300);

        $request->validate([
            'xl_file' => 'required|file|mimes:csv,xlsx,xls|max:5120',
        ]);

        $file     = $request->file('xl_file');
        $ext      = strtolower($file->getClientOriginalExtension());
        $tmpPath  = $file->getRealPath();
        
        $leadType = $request->input('leadtype', 'other');

        if (!in_array($ext, ['csv', 'xlsx'])) {
            return response()->json(['error' => 'Sirf CSV ya XLSX file upload karo. Purana .xls format support nahi hai.'], 400);
        }

        $rows = [];

        if ($ext === 'csv') {
            $handle = fopen($tmpPath, 'r');
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") rewind($handle);
            $header = array_map('strtolower', array_map('trim', fgetcsv($handle)));
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 2) continue;
                $rows[] = array_combine(
                    array_slice($header, 0, count($row)),
                    array_slice($row,    0, count($header))
                );
            }
            fclose($handle);

        } elseif ($ext === 'xlsx') {
            $zip = new ZipArchive();
            if ($zip->open($tmpPath) !== true) {
                return response()->json(['error' => 'XLSX file corrupt hai ya open nahi ho sakti.'], 400);
            }

            // Shared strings
            $sharedStrings = [];
            $ssXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($ssXml) {
                $ss = simplexml_load_string($ssXml);
                foreach ($ss->si as $si) {
                    $text = '';
                    foreach ($si->r as $r) { $text .= (string)$r->t; }
                    if (empty($text)) $text = (string)$si->t;
                    $sharedStrings[] = $text;
                }
            }

            $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
            $zip->close();

            if (!$sheetXml) {
                return response()->json(['error' => 'XLSX mein sheet data nahi mila.'], 400);
            }

            $xml = simplexml_load_string($sheetXml);
            $xml->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            $sheetRows = $xml->xpath('//x:row');

            $header = [];
            foreach ($sheetRows as $rowEl) {
                $cells = [];
                foreach ($rowEl->c as $cell) {
                    preg_match('/^([A-Z]+)/', (string)$cell['r'], $colMatch);
                    $col = $colMatch[1] ?? '';
                    $colIdx = 0;
                    for ($i = 0; $i < strlen($col); $i++) {
                        $colIdx = $colIdx * 26 + (ord($col[$i]) - ord('A') + 1);
                    }
                    $colIdx--;
                    $val = '';
                    if ((string)$cell['t'] === 's') {
                        $val = $sharedStrings[(int)$cell->v] ?? '';
                    } elseif (isset($cell->v)) {
                        $val = (string)$cell->v;
                    }
                    $cells[$colIdx] = $val;
                }
                $maxIdx = empty($cells) ? 0 : max(array_keys($cells));
                $filled = [];
                for ($i = 0; $i <= $maxIdx; $i++) { $filled[] = $cells[$i] ?? ''; }

                if (empty($header)) {
                    $header = array_map('strtolower', array_map('trim', $filled));
                } else {
                    if (count($filled) < 2) continue;
                    $rows[] = array_combine(
                        array_slice($header, 0, count($filled)),
                        array_slice($filled, 0, count($header))
                    );
                }
            }
        }

        if (empty($rows)) {
            return response()->json(['error' => 'File mein koi data nahi mila. Header row zaroori hai.'], 400);
        }

        $totalRows = count($rows);
        \Illuminate\Support\Facades\Cache::put('import_progress_' . $importId, ['imported' => 0, 'total' => $totalRows], 300);

        // Column mapping
        $colToField = [];
        $map = [
            'business_name' => ['business_name','business','name','company','firm'],
            'contact_name'  => ['contact_name','contact','person','owner'],
            'email'         => ['email','e-mail','mail'],
            'phone'         => ['phone','mobile','contact_no','number','ph','cell'],
            'website'       => ['website','web','url','site'],
            'address'       => ['address','addr','location'],
            'city'          => ['city','town'],
            'category'      => ['category','industry','business_type'],
            'leadtype'      => ['leadtype','lead_type','type'],
        ];
        foreach ($map as $field => $aliases) {
            foreach ($aliases as $alias) { $colToField[$alias] = $field; }
        }

        $imported = 0;
        $skipped  = 0;

        foreach ($rows as $row) {
            $data = [];
            foreach ($row as $col => $val) {
                $field = $colToField[trim(strtolower($col))] ?? null;
                if ($field && !isset($data[$field])) {
                    $data[$field] = trim($val);
                }
            }

            $bn  = substr($data['business_name'] ?? '', 0, 200);
            $cn  = substr($data['contact_name']  ?? '', 0, 150);
            $em  = substr($data['email']         ?? '', 0, 150);
            $ph  = substr($data['phone']         ?? '', 0, 20);
            $web = substr($data['website']       ?? '', 0, 255);
            $adr = substr($data['address']       ?? '', 0, 300);
            $ct  = substr($data['city']          ?? '', 0, 100);
            $cat = substr($data['category']      ?? '', 0, 100);
            
            // Prefer CSV row leadtype, fallback to global selection
            $lt  = strtolower(substr($data['leadtype'] ?? '', 0, 50));
            if (!in_array($lt, ['customer', 'retailer', 'other'])) {
                $lt = $leadType;
            }

            if (empty($bn) && empty($em)) { $skipped++; continue; }

            // Duplicate check
            $dupQuery = DB::table('leads');
            $dupCheck = false;
            if (!empty($ph)) {
                $dupQuery->where('phone', $ph);
                $dupCheck = $dupQuery->exists();
            }

            if ($dupCheck) { $skipped++; continue; }

            DB::table('leads')->insert([
                'business_name' => $bn,
                'contact_name'  => $cn,
                'email'         => $em,
                'phone'         => $ph,
                'website'       => $web,
                'address'       => $adr,
                'city'          => $ct,
                'category'      => $cat,
                'source'        => 'XL Import',
                'status'        => 'new',
                'leadtype'      => $lt,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
            $imported++;

            if ($imported % 10 === 0) {
                \Illuminate\Support\Facades\Cache::put('import_progress_' . $importId, ['imported' => $imported, 'total' => $totalRows], 300);
            }
        }

        return response()->json([
            'success'  => true,
            'imported' => $imported,
            'skipped'  => $skipped,
            'total'    => count($rows),
        ]);
    }

    public function importProgress(Request $request)
    {
        $id = $request->get('id');
        $data = \Illuminate\Support\Facades\Cache::get('import_progress_' . $id, ['imported' => 0, 'total' => 0]);
        return response()->json($data);
    }

    /**
     * Display lead settings.
     */
    public function settings()
    {
        $settings = DB::table('lead_settings')->first();
        return view('superadmin.leads.settings', compact('settings'));
    }

    /**
     * Store lead settings.
     */
    public function storeSettings(Request $request)
    {
        $data = $request->except('_token');
        $settings = DB::table('lead_settings')->first();

        if ($settings) {
            DB::table('lead_settings')->where('id', $settings->id)->update($data + ['updated_at' => now()]);
        } else {
            DB::table('lead_settings')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        }

        return redirect()->back()->with('success', 'Settings saved!');
    }

    /**
     * Display lead templates.
     */
    public function templates(Request $request)
    {
        $editTemplate = null;
        if ($request->has('edit')) {
            $editTemplate = DB::table('lead_templates')->where('id', $request->edit)->first();
        }

        $templates = DB::table('lead_templates')->orderBy('channel')->orderBy('name')->get();

        return view('superadmin.leads.templates', compact('templates', 'editTemplate'));
    }

    /**
     * Store or update a lead template.
     */
    public function storeTemplate(Request $request)
    {
        $tid = $request->input('tid');
        $data = $request->only(['name', 'channel', 'subject', 'body', 'wa_template_name', 'wa_language']);

        if ($tid) {
            DB::table('lead_templates')->where('id', $tid)->update($data + ['updated_at' => now()]);
            $msg = 'Template updated!';
        } else {
            DB::table('lead_templates')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
            $msg = 'Template saved!';
        }

        return redirect()->route('superadmin.leads.templates')->with('success', $msg);
    }

    /**
     * Delete a lead template.
     */
    public function destroyTemplate($id)
    {
        DB::table('lead_templates')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Template deleted.');
    }

    /**
     * Show send campaign page.
     */
    public function sendCampaign()
    {
        $templates = DB::table('lead_templates')->orderBy('channel')->orderBy('name')->get();
        
        $leadStats = DB::table('leads')
            ->select('status', DB::raw('COUNT(*) as c'))
            ->groupBy('status')
            ->pluck('c', 'status');

        $typeStats = DB::table('leads')
            ->select('leadtype', DB::raw('COUNT(*) as c'))
            ->groupBy('leadtype')
            ->pluck('c', 'leadtype');

        $categoryStats = DB::table('leads')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category', DB::raw('COUNT(*) as c'))
            ->groupBy('category')
            ->pluck('c', 'category');

        $categories = $categoryStats->keys();
        $totalLeads = DB::table('leads')->count();

        return view('superadmin.leads.send', compact('templates', 'leadStats', 'typeStats', 'categoryStats', 'categories', 'totalLeads'));
    }

    /**
     * API to fetch leads for selection.
     */
    public function getLeadsApi(Request $request)
    {
        $filter = $request->get('filter');
        $leadtype = $request->get('leadtype');
        $category = $request->get('category');
        
        if ($filter !== 'all' && $filter !== 'new' && $filter !== 'interested') {
            return response()->json(['ids' => [], 'leads' => []]);
        }

        $query = DB::table('leads');
        if ($filter === 'new') $query->where('status', 'new');
        if ($filter === 'interested') $query->where('status', 'interested');
        if (!empty($leadtype) && $leadtype !== 'all') $query->where('leadtype', $leadtype);
        if (!empty($category) && $category !== 'all') $query->where('category', 'like', "%{$category}%");
        
        $leads = $query->select('id', 'business_name', 'phone', 'email', 'contact_name')->get();
        $ids = $leads->pluck('id')->toArray();

        // Facet 1: Lead Type Stats
        $qType = DB::table('leads');
        if ($filter === 'new') $qType->where('status', 'new');
        if ($filter === 'interested') $qType->where('status', 'interested');
        if (!empty($category) && $category !== 'all') $qType->where('category', 'like', "%{$category}%");
        $typeStats = $qType->select('leadtype', DB::raw('COUNT(*) as c'))->groupBy('leadtype')->pluck('c', 'leadtype');
        $typeTotal = $qType->count();

        // Facet 2: Category Stats
        $qCat = DB::table('leads')->whereNotNull('category')->where('category', '!=', '');
        if ($filter === 'new') $qCat->where('status', 'new');
        if ($filter === 'interested') $qCat->where('status', 'interested');
        if (!empty($leadtype) && $leadtype !== 'all') $qCat->where('leadtype', $leadtype);
        $categoryStats = $qCat->select('category', DB::raw('COUNT(*) as c'))->groupBy('category')->pluck('c', 'category');
        
        $qCatTotal = DB::table('leads');
        if ($filter === 'new') $qCatTotal->where('status', 'new');
        if ($filter === 'interested') $qCatTotal->where('status', 'interested');
        if (!empty($leadtype) && $leadtype !== 'all') $qCatTotal->where('leadtype', $leadtype);
        $catTotalLeadCount = $qCatTotal->count();

        // Facet 3: Lead Status Stats
        $qStatus = DB::table('leads');
        if (!empty($leadtype) && $leadtype !== 'all') $qStatus->where('leadtype', $leadtype);
        if (!empty($category) && $category !== 'all') $qStatus->where('category', 'like', "%{$category}%");
        $statusStats = $qStatus->select('status', DB::raw('COUNT(*) as c'))->groupBy('status')->pluck('c', 'status');
        $statusTotal = $qStatus->count();

        return response()->json([
            'ids' => $ids, 
            'leads' => $leads,
            'stats' => [
                'type' => $typeStats,
                'category' => $categoryStats,
                'status' => $statusStats,
                'total_type' => $typeTotal,
                'total_cat' => $catTotalLeadCount,
                'total_status' => $statusTotal
            ]
        ]);
    }

    /**
     * Process sending campaign.
     */

    public function processCampaign(Request $request)
    {
        $leadIds = json_decode($request->input('lead_ids', '[]'), true);
        $templateId = (int) $request->input('template_id');
        $channels = json_decode($request->input('channels', '[]'), true);
        $campName = $request->input('campaign_name', 'Campaign');

        if (empty($leadIds) || empty($channels) || !$templateId) {
            return response()->json(['error' => 'Leads, template aur channel select karo.'], 400);
        }

        $tpl = DB::table('lead_templates')->where('id', $templateId)->first();
        if (!$tpl) return response()->json(['error' => 'Template nahi mila.'], 400);

        // 1. Campaign create karein (Background queue ke liye)
        $campId = DB::table('campaigns')->insertGetId([
            'template_id' => $templateId,
            'name'        => $campName,
            'channel'     => implode(',', $channels),
            'total_leads' => count($leadIds),
            'total_sent'  => 0,
            'failed'      => 0,
            'status'      => 'pending',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        $sent = 0; 
        $failed = 0; 
        $results = [];

        // 2. Logs create karein aur pre-validation karein
        foreach ($leadIds as $lid) {
            $lead = DB::table('leads')->where('id', $lid)->first();
            if (!$lead) continue;

            $contactName = $lead->contact_name ?: $lead->business_name;

            foreach ($channels as $ch) {
                // Agar contact info missing hai, toh turant fail mark karo
                if (($ch === 'whatsapp' || $ch === 'sms') && empty($lead->phone)) {
                    $failed++;
                    $status = 'failed';
                    $error = 'Phone number missing';
                } elseif ($ch === 'email' && empty($lead->email)) {
                    $failed++;
                    $status = 'failed';
                    $error = 'Email address missing';
                } else {
                    // Valid hai, toh queue (pending) mein daal do
                    $sent++;
                    $status = 'pending';
                    $error = 'Queued for background processing';
                }

                // Database mein entry
                DB::table('campaign_logs')->insert([
                    'campaign_id' => $campId,
                    'lead_id'     => $lid,
                    'channel'     => $ch,
                    'status'      => $status,
                    'error_msg'   => $status === 'failed' ? $error : null,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                $results[] = ['lead' => $contactName, 'channel' => $ch, 'status' => $status, 'error' => $error];
            }

            // Lead status update (new -> contacted)
            if ($lead->status === 'new') {
                DB::table('leads')->where('id', $lid)->update(['status' => 'contacted', 'updated_at' => now()]);
            }
        }

        // 3. Campaign totals update karein
        DB::table('campaigns')->where('id', $campId)->update([
            'total_sent' => $sent,
            'failed'     => $failed,
            'updated_at' => now()
        ]);

        // 4. Exact same clean response for frontend
        return response()->json([
            'success' => true, 
            'sent'    => $sent, 
            'failed'  => $failed, 
            'results' => $results
        ]);
    }
    // public function processCampaign(Request $request)
    // {
    //     $leadIds = json_decode($request->input('lead_ids', '[]'), true);
    //     $templateId = (int) $request->input('template_id');
    //     $channels = json_decode($request->input('channels', '[]'), true);
    //     $campName = $request->input('campaign_name', 'Campaign');

    //     if (empty($leadIds) || empty($channels) || !$templateId) {
    //         return response()->json(['error' => 'Leads, template aur channel select karo.'], 400);
    //     }

    //     $tpl = DB::table('lead_templates')->where('id', $templateId)->first();
    //     if (!$tpl) return response()->json(['error' => 'Template nahi mila.'], 400);

    //     $set = DB::table('lead_settings')->first();
    //     if (!$set) return response()->json(['error' => 'Settings mein API keys configure karo pehle.'], 400);

    //     $channelStr = implode(',', $channels);
    //     $totalLeads = count($leadIds);

    //     $campId = DB::table('campaigns')->insertGetId([
    //         'template_id' => $templateId,
    //         'name' => $campName,
    //         'channel' => $channelStr,
    //         'total_leads' => $totalLeads,
    //         'status' => 'running',
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ]);

    //     $sent = 0; $failed = 0; $results = [];

    //     foreach ($leadIds as $lid) {
    //         $lead = DB::table('leads')->where('id', $lid)->first();
    //         if (!$lead) continue;

    //         $contactName = $lead->contact_name ?: $lead->business_name;
    //         $body = str_replace(
    //             ['{name}', '{business_name}', '{phone}', '{email}', '{city}'],
    //             [$contactName, $lead->business_name, $lead->phone, $lead->email, $lead->city],
    //             $tpl->body
    //         );
    //         $subject = str_replace(
    //             ['{name}', '{business_name}'],
    //             [$contactName, $lead->business_name],
    //             $tpl->subject ?? ''
    //         );

    //         foreach ($channels as $ch) {
    //             $status = 'failed'; $errMsg = '';

    //             if ($ch === 'whatsapp') {
    //                 $apiType = $set->wa_api_type ?? 'meta';
    //                 $canSend = ($apiType === 'meta' && !empty($set->wa_access_token))
    //                         || ($apiType === '3rd_party' && !empty($set->wa_api_url));
    //                 if ($canSend && !empty($lead->phone)) {
    //                     $vars = [
    //                         'name' => $contactName,
    //                         'business_name' => $lead->business_name,
    //                         'phone' => $lead->phone,
    //                         'email' => $lead->email,
    //                         'city' => $lead->city
    //                     ];
    //                     $r = $this->sendWhatsApp($lead->phone, $body, $set, $tpl, $vars);
    //                     $status = $r['success'] ? 'sent' : 'failed';
    //                     $errMsg = $r['error'] ?? '';
    //                 } else {
    //                     $errMsg = 'WhatsApp config missing ya lead ka phone number nahi hai';
    //                 }

    //             } elseif ($ch === 'sms' && !empty($set->twilio_sid) && !empty($lead->phone)) {
    //                 $r = $this->sendSMS($lead->phone, $body, $set);
    //                 $status = $r['success'] ? 'sent' : 'failed';
    //                 $errMsg = $r['error'] ?? '';

    //             } elseif ($ch === 'email' && !empty($set->smtp_host) && !empty($lead->email)) {
    //                 $r = $this->sendEmail($lead->email, $subject, $body, $set);
    //                 $status = $r['success'] ? 'sent' : 'failed';
    //                 $errMsg = $r['error'] ?? '';
    //             } else {
    //                 $errMsg = 'Config missing or lead has no '.$ch.' contact';
    //             }

    //             DB::table('campaign_logs')->insert([
    //                 'campaign_id' => $campId,
    //                 'lead_id' => $lid,
    //                 'channel' => $ch,
    //                 'status' => $status,
    //                 'error_msg' => substr($errMsg, 0, 1000), // Ensure it fits
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ]);

    //             if ($status === 'sent') $sent++;
    //             else $failed++;

    //             $results[] = ['lead' => $contactName, 'channel' => $ch, 'status' => $status, 'error' => $errMsg];
    //         }

    //         // Update lead status
    //         if ($lead->status === 'new') {
    //             DB::table('leads')->where('id', $lid)->update(['status' => 'contacted', 'updated_at' => now()]);
    //         }
    //     }

    //     DB::table('campaigns')->where('id', $campId)->update([
    //         'total_sent' => $sent,
    //         'failed' => $failed,
    //         'status' => 'completed',
    //         'updated_at' => now()
    //     ]);

    //     return response()->json(['success' => true, 'sent' => $sent, 'failed' => $failed, 'results' => $results]);
    // }

    private function sendWhatsApp($phone, $message, $set, $tpl, $vars = []) {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($phone) === 10) $phone = '91' . $phone;

        $apiType = $set->wa_api_type ?? 'meta';

        if ($apiType === 'meta') {
            if (empty($set->wa_phone_number_id) || empty($set->wa_access_token)) {
                return ['success' => false, 'error' => 'Meta API: Phone Number ID aur Access Token required hain.'];
            }

            $waTemplateName = $tpl->wa_template_name ?? '';
            $waLanguage     = $tpl->wa_language ?: 'en';

            if (!empty($waTemplateName)) {
                $originalBody = $tpl->body ?? '';

                $data = [
                    'messaging_product' => 'whatsapp',
                    'recipient_type'    => 'individual',
                    'to'                => $phone,
                    'type'              => 'template',
                    'template'          => [
                        'name'     => $waTemplateName,
                        'language' => ['code' => $waLanguage],
                    ],
                ];

                $parameters = [];
                // Extract all {variable} placeholders from the original template
                if (preg_match_all('/\{([a-z_]+)\}/i', $originalBody, $matches)) {
                    foreach ($matches[1] as $varName) {
                        $val = $vars[$varName] ?? '';
                        $parameters[] = [
                            'type'           => 'text',
                            'parameter_name' => $varName,
                            'text'           => (string) substr($val, 0, 1024)
                        ];
                    }
                }

                if (!empty($parameters)) {
                    $data['template']['components'] = [
                        [
                            'type'       => 'body',
                            'parameters' => $parameters,
                        ],
                    ];
                }
            } else {
                $data = [
                    'messaging_product' => 'whatsapp',
                    'to'                => $phone,
                    'type'              => 'text',
                    'text'              => ['body' => $message],
                ];
            }

            \Illuminate\Support\Facades\Log::info('Meta API Payload: ' . json_encode($data));

            $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->withToken($set->wa_access_token)
                ->post("https://graph.facebook.com/v25.0/{$set->wa_phone_number_id}/messages", $data);

            \Illuminate\Support\Facades\Log::info('Meta API Response: ' . $response->body());

            if ($response->successful() && isset($response['messages'])) {
                return ['success' => true];
            }
            return ['success' => false, 'error' => 'Meta API Error: ' . ($response['error']['message'] ?? $response->body())];
        }

        if ($apiType === '3rd_party') {
            if (empty($set->wa_api_url)) {
                return ['success' => false, 'error' => '3rd Party API URL missing hai.'];
            }

            $payload = [
                'phone'   => $phone,
                'to'      => $phone,
                'number'  => $phone,
                'message' => $message,
                'body'    => $message,
            ];

            $headers = [];
            if (!empty($set->wa_api_key)) {
                $headers['Authorization'] = 'Bearer ' . $set->wa_api_key;
                $headers['apikey'] = $set->wa_api_key;
            }

            \Illuminate\Support\Facades\Log::info('3rd Party API Payload: ' . json_encode($payload));

            $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->withHeaders($headers)
                ->post($set->wa_api_url, $payload);

            \Illuminate\Support\Facades\Log::info('3rd Party API Response: ' . $response->body());

            if ($response->successful()) {
                return ['success' => true];
            }
            return ['success' => false, 'error' => '3rd Party Error: ' . $response->body()];
        }

        return ['success' => false, 'error' => 'Unknown wa_api_type: ' . $apiType];
    }

    private function sendSMS($phone, $message, $set) {
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        if (!str_starts_with($phone, '+')) $phone = '+91' . ltrim($phone, '0');
        
        $url = "https://api.twilio.com/2010-04-01/Accounts/{$set->twilio_sid}/Messages.json";
        
        $response = \Illuminate\Support\Facades\Http::withoutVerifying()
            ->withBasicAuth($set->twilio_sid, $set->twilio_token)
            ->asForm()
            ->post($url, [
                'From' => $set->twilio_from,
                'To' => $phone,
                'Body' => $message
            ]);

        if ($response->successful() && isset($response['sid'])) {
            return ['success' => true];
        }
        return ['success' => false, 'error' => $response['message'] ?? 'SMS error'];
    }

    private function sendEmail($toEmail, $subject, $body, $set) {
        try {
            // Configure mailer dynamically
            config([
                'mail.mailers.smtp.host' => $set->smtp_host,
                'mail.mailers.smtp.port' => $set->smtp_port ?? 587,
                'mail.mailers.smtp.encryption' => ($set->smtp_encryption === 'none') ? null : $set->smtp_encryption,
                'mail.mailers.smtp.username' => $set->smtp_user,
                'mail.mailers.smtp.password' => $set->smtp_pass,
                'mail.from.address' => $set->smtp_from_email,
                'mail.from.name' => $set->smtp_from_name ?: 'Lead Scraper',
                'mail.mailers.smtp.stream' => [
                    'ssl' => [
                        'allow_self_signed' => true,
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                    ],
                ],
            ]);

            \Illuminate\Support\Facades\Mail::purge('smtp');

            $isHtml = ($body !== strip_tags($body));

            \Illuminate\Support\Facades\Mail::html($isHtml ? $body : nl2br(e($body)), function ($message) use ($toEmail, $subject) {
                $message->to($toEmail)
                        ->subject($subject ?: 'Message from us');
            });

            return ['success' => true];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Display campaign logs.
     */
    public function campaigns()
    {
        $campaigns = DB::table('campaigns as c')
            ->leftJoin('lead_templates as t', 'c.template_id', '=', 't.id')
            ->select('c.*', 't.name as tname', 't.channel as tchannel')
            ->orderBy('c.created_at', 'desc')
            ->limit(100)
            ->get();

        return view('superadmin.leads.campaigns', compact('campaigns'));
    }

    /**
     * Display details for a specific campaign.
     */
    public function campaignDetail($id)
    {
        $campaign = DB::table('campaigns as c')
            ->leftJoin('lead_templates as t', 'c.template_id', '=', 't.id')
            ->where('c.id', $id)
            ->select('c.*', 't.name as tname', 't.body as tbody', 't.channel as tchannel')
            ->first();

        if (!$campaign) {
            return redirect()->route('superadmin.leads.campaigns')->with('error', 'Campaign nahi mili.');
        }

        $logs = DB::table('campaign_logs as cl')
            ->join('leads as l', 'cl.lead_id', '=', 'l.id')
            ->where('cl.campaign_id', $id)
            ->select('cl.*', 'l.business_name', 'l.contact_name', 'l.phone', 'l.email', 'l.city')
            ->orderBy('cl.created_at', 'desc')
            ->get();

        $sentCount = DB::table('campaign_logs')->where('campaign_id', $id)->where('status', 'sent')->count();
        $failedCount = DB::table('campaign_logs')->where('campaign_id', $id)->where('status', 'failed')->count();
        
        // If the campaign is still running and some logs are missing, we use total_leads from campaign
        // Or if completed, we sum sent + failed.
        $totalCount = max($campaign->total_leads, $sentCount + $failedCount);
        $successRate = $totalCount > 0 ? round(($sentCount / $totalCount) * 100) : 0;

        return view('superadmin.leads.campaign_detail', compact('campaign', 'logs', 'sentCount', 'failedCount', 'totalCount', 'successRate'));
    }

    /**
     * Display scraper page.
     */
    public function scraper()
    {
        return view('superadmin.leads.scraper');
    }

    /**
     * Process lead scraping via AI.
     */
    public function processScrape(Request $request)
    {
        $keyword  = trim($request->input('keyword', ''));
        $city     = trim($request->input('city', ''));
        $mapsUrl  = trim($request->input('maps_url', ''));
        $count    = min((int) $request->input('count', 10), 30);
        $source   = $request->input('source', 'AI Scraper');

        if ($source === 'Google Maps') {
            if (empty($mapsUrl)) {
                return response()->json(['error' => 'Google Maps URL is required.'], 400);
            }
        } else {
            if (empty($keyword)) {
                return response()->json(['error' => 'Keyword required'], 400);
            }
        }

        $set = DB::table('lead_settings')->first();
        if (!$set || empty($set->openrouter_api_key)) {
            return response()->json(['error' => 'Settings mein OpenRouter API key save karo pehle.'], 400);
        }

        $apiKey = $set->openrouter_api_key;
        $model  = $set->openrouter_model ?: 'mistralai/mistral-7b-instruct:free';
        $loc    = $city ? " in $city" : '';

        if ($source === 'Google Maps') {
            $prompt = "You are a factual business data extractor with internet access. Please extract $count 100% REAL and VERIFIABLE business listings from this Google Maps Search URL: \"$mapsUrl\".\nCRITICAL RULES:\n1. DO NOT HALLUCINATE OR GUESS. Every business name, phone number, and address MUST be a real, existing business found via that query or URL.\n2. If you do not know the real phone number or email, leave the string EMPTY \"\". Do NOT generate fake numbers like 9876543210 or contact@domain.com.\n3. Phone numbers MUST be valid Indian format if present.\nReturn ONLY a valid JSON array. Each object must have:\n- business_name\n- contact_name\n- email\n- phone\n- website\n- address\n- city\n- category\n\nExample:\n[{\"business_name\":\"Real Tech Solutions\",\"contact_name\":\"\",\"email\":\"\",\"phone\":\"9821436587\",\"website\":\"realtech.in\",\"address\":\"MG Road, Indore\",\"city\":\"Indore\",\"category\":\"Digital Marketing\"}]\n\nGenerate exactly $count entries now:";
        } else {
            $prompt = "You are a factual business data extractor. Generate $count 100% REAL and VERIFIABLE business leads for \"$keyword\"$loc.\nCRITICAL RULES:\n1. DO NOT HALLUCINATE OR GUESS. Every business name, phone number, and address MUST be a real, existing business.\n2. If you do not know the real phone number or email, leave the string EMPTY \"\". Do NOT generate fake numbers like 9876543210 or contact@domain.com.\n3. Phone numbers MUST be valid Indian format if present.\nReturn ONLY a valid JSON array, no markdown. Each object must have:\n- business_name\n- contact_name\n- email\n- phone\n- website\n- address\n- city\n- category\n\nExample:\n[{\"business_name\":\"Real Tech Solutions\",\"contact_name\":\"\",\"email\":\"\",\"phone\":\"9821436587\",\"website\":\"realtech.in\",\"address\":\"MG Road, Indore\",\"city\":\"Indore\",\"category\":\"Digital Marketing\"}]\n\nGenerate exactly $count entries now:";
        }

        $payload = [
            'model'    => $model,
            'messages' => [['role' => 'user', 'content' => $prompt]],
            'max_tokens'=> 3000,
        ];

        $response = \Illuminate\Support\Facades\Http::withoutVerifying()
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer'  => 'https://masteraifinder.com',
                'X-Title'       => 'Lead Scraper Pro',
            ])
            ->timeout(60)
            ->post('https://openrouter.ai/api/v1/chat/completions', $payload);

        if (!$response->successful()) {
            return response()->json(['error' => 'OpenRouter API Error: ' . $response->body()], 500);
        }

        $data = $response->json();
        if (empty($data['choices'][0]['message']['content'])) {
            return response()->json(['error' => 'OpenRouter error: No content in response.'], 500);
        }

        $raw = $data['choices'][0]['message']['content'];
        preg_match('/\[.*\]/s', $raw, $matches);
        if (empty($matches[0])) {
            return response()->json(['error' => 'AI se valid JSON nahi mila. Raw: ' . substr($raw, 0, 200)], 500);
        }

        $leads = json_decode($matches[0], true);
        if (!is_array($leads)) {
            return response()->json(['error' => 'JSON parse error.'], 500);
        }

        $saved = 0;
        foreach ($leads as $l) {
            $bn  = substr($l['business_name'] ?? '', 0, 200);
            $cn  = substr($l['contact_name'] ?? '', 0, 150);
            $em  = substr($l['email'] ?? '', 0, 150);
            $ph  = substr($l['phone'] ?? '', 0, 20);

            // Duplicate check
            $query = DB::table('leads')->where(function($q) use ($bn, $cn, $em) {
                if (!empty($em)) $q->orWhere('email', $em);
                if (!empty($bn)) $q->orWhere('business_name', $bn);
                if (!empty($cn)) $q->orWhere('contact_name', $cn);
            });

            if ($query->exists()) {
                continue;
            }

            $web = substr($l['website'] ?? '', 0, 255);
            $adr = substr($l['address'] ?? '', 0, 300);
            $ct  = substr($l['city'] ?? $city, 0, 100);
            $cat = substr($l['category'] ?? $keyword, 0, 100);

            DB::table('leads')->insert([
                'business_name' => $bn,
                'contact_name'  => $cn,
                'email'         => $em,
                'phone'         => $ph,
                'website'       => $web,
                'address'       => $adr,
                'city'          => $ct,
                'category'      => $cat,
                'source'        => $source,
                'status'        => 'new',
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
            $saved++;
        }

        return response()->json(['success' => true, 'saved' => $saved, 'leads' => $leads]);
    }
}
