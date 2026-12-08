<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\PayrollArrearPayment;
use App\Models\TravelClaim;
use App\Models\TravelClaimMonthly;
use App\Models\Employee;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Helpers\PermissionHelper;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Admin\PayrollRepositoryInterface;

class PayrollController extends Controller
{
    
    protected $payrollRepo;
    protected $actionTrailRepository;

    public function __construct(PayrollRepositoryInterface $payrollRepo , ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->payrollRepo = $payrollRepo;
        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function index(Request $request)
    {
        $tenantId = getTenantId();
        $search       = $request->search;
        // $departmentId = $request->department;
        $departmentId = $request->input('department');
        $paymentStatus = $request->payment_status; 
       

        // Default to previous month
        $monthYear = $request->month_year ?? Carbon::now()->subMonth()->format('m-Y');

        $month = $year = null;

        if ($monthYear) {
            [$month, $year] = explode('-', $monthYear);
        }
        $request->month_year = $monthYear;

        // ─── Summary Stats ─────────────────────────────────────────
        // Exclude FNF employees (notice_period and exited) from payroll summary
        $payrollQuery = Payroll::query()
               ->where('tenant_id', $tenantId)
               ->whereHas('employee', function ($q) use ($search, $departmentId, $month, $year) {
                $q->whereNull('deleted_at');
               // ->whereNotIn('status', ['notice_period', 'exited']);

                if (!empty($departmentId)) {

                    $depts = array_filter((array) $departmentId);

                    if (!empty($depts)) {
                        $q->whereIn('department_id', $depts);
                    }
                }

                if ($search) {
                    $q->where(function ($qq) use ($search) {
                        $qq->where('full_name', 'like', "%{$search}%")
                           ->orWhere('employee_code', 'like', "%{$search}%");
                    });
                }
                if ($month && $year) {

                    $selectedMonthYear = sprintf('%04d-%02d', $year, $month);

                    $q->where(function ($query) use ($selectedMonthYear) {
                        // 1. Include normal active employees who don't have offboarding records yet
                        $query->whereDoesntHave('offboarding')
                              // 2. OR include employees who are offboarding, but their resignation month is greater than or equal to the payroll month
                        ->orWhereHas('offboarding', function ($offboarding) use ($selectedMonthYear) {
                        $offboarding->whereRaw(
                            "DATE_FORMAT(resignation_date,'%Y-%m') >= ?",
                            [$selectedMonthYear]
                        );
                        });
                    });
                }
            })           
            ->when($month && $year, function ($q) use ($month, $year) {
                $q->where('month', $month)
                  ->where('year', $year);
            });
        $totalNetSalary  = (clone $payrollQuery)->sum('net_salary');
        $totalPaidSalary = (clone $payrollQuery)->with('payments')
            ->get()
            ->sum(fn($p) => $p->payments()->sum('amount'));

          
        $totalPendingSalary = $totalNetSalary - $totalPaidSalary;


        $this->updateClaimMonthly($month, $year);
        
        $claimsQuery = TravelClaim::query()
            ->where('tenant_id', $tenantId)
            ->when($month && $year, fn($q) => $q->whereMonth('travel_date', $month)->whereYear('travel_date', $year));
        $totalClaimsAmount = (clone $claimsQuery)->sum('amount_claimed');

        $rejectedClaimsCount = (clone $claimsQuery)->where('status', 'rejected')->count();
        $totalClaimsCount    = (clone $claimsQuery)->count();
        $approvedClaimsCount = (clone $claimsQuery)->where('status', '!=', 'pending')->where('status', '!=', 'rejected')->count();
        $totalApprovedAmount = (clone $claimsQuery)->where('status', '!=', 'pending')->where('status', '!=', 'rejected')->sum('approved_amount');
        
        $claimIds = (clone $claimsQuery)->pluck('id');
        $totalPaidClaims    = \App\Models\TravelClaimPayment::whereIn('travel_claim_id', $claimIds)->where('tenant_id', $tenantId)->sum('amount');
        $totalPendingClaims = $totalClaimsAmount - $totalPaidClaims;
        // ────────────────────────────────────────────────────────────

        $claims = $this->payrollRepo->getClaims();

        // Aggregated claims per employee for the selected month/year
        $monthlyClaims = \App\Models\TravelClaimMonthly::with(['employee','payments'])
            ->where('tenant_id', $tenantId)
            ->whereHas('employee', function ($q) use ($search, $departmentId, $tenantId) {
                $q->whereNull('deleted_at')
                ->where('tenant_id', $tenantId)
                ->whereNotIn('status', ['notice_period', 'exited'])
                ->where('department_id', 6);
                })
            ->when($paymentStatus, function ($q) use ($paymentStatus) {
                if ($paymentStatus === 'pending') {
                    $q->where('status', 'pending');
                } elseif ($paymentStatus === 'on_hold') {
                    $q->where('status', 'pending');
                } elseif ($paymentStatus === 'paid') {
                    $q->whereHas('payments')->where('status', 'cleared');
                } elseif ($paymentStatus === 'partial_payment') {
                    $q->whereHas('payments')->where('status', 'partial_payment');
                }
            })
            ->when($month && $year, fn($q) => $q->where('month', $month)->where('year', $year))
            ->select(
                'id',
                'employee_id',
                'status',
                'month',
                'year',
                'amount_claimed',
                'approved_amount_claimed'
            )
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate(10)
            ->withQueryString();
       
        return view('admin.payroll.index', [
            'payrolls'            => $this->payrollRepo->getPayrolls($search, $departmentId, $month, $year, $paymentStatus),
            'fnfPayrolls'         => $this->payrollRepo->getFnfPayrolls($search, $departmentId, $month, $year, $paymentStatus),
            'claims'              => $claims,
            'departments'         => $this->payrollRepo->getDepartments(),
            // Summary cards
            'totalNetSalary'      => $totalNetSalary,
            'totalPaidSalary'     => $totalPaidSalary,
            'totalPendingSalary'  => $totalPendingSalary,
            'totalClaimsCount'    => $totalClaimsCount,
            'approvedClaimsCount' => $approvedClaimsCount,
            'rejectedClaimsCount' => $rejectedClaimsCount,
            'totalClaimsAmount'   => $totalClaimsAmount,
            'totalApprovedAmount' => $totalApprovedAmount,
            'totalPaidClaims'     => $totalPaidClaims,
            'totalPendingClaims'  => $totalPendingClaims,
            'monthlyClaims'       => $monthlyClaims,
        ]);
    }

    function getWeekOff($month, $year)
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end   = Carbon::create($year, $month, 1)->endOfMonth();

        $period = CarbonPeriod::create($start, $end);

        $sundays = 0;

        foreach ($period as $date) {
            if ($date->isSunday()) {
                $sundays++;
            }
        }

        return $sundays;
    }

    public function run(Request $request)
    { 
        $response = $this->payrollRepo->runPayroll($request->month, $request->year);
        if($response['status'] === true){
            $status = 'success';
        }else {
            $status = 'error';
        }
        return back()->with($status, $response['message']);
    }

    
    public function update(Request $request, Payroll $payroll)
    {
        $request->validate([
            'status' => 'required|in:pending,processed,on_hold,partial_payment',
        ]);

        try {

            // If clearing status, we record a full payment if not already recorded
            if ($request->status === 'processed') {
                $alreadyPaid = $payroll->payments()->sum('amount');

                $arrear = PayrollArrearPayment::where([
                        'tenant_id' => $payroll->tenant_id,
                        'payroll_id' => $payroll->id,
                    ])->sum('amount');
  
                $remaining = $payroll->net_salary + $arrear - $alreadyPaid;
                
                if ($remaining > 0) {
                    $this->payrollRepo->recordPayment($payroll->id, [
                        'amount' => $remaining,
                        'alreadyPaid' => $alreadyPaid,
                        'payment_date' => now()->format('Y-m-d'),
                        'notes' => 'Full payment on status cleared',
                        'status' => 'processed'
                    ]);
                } else {
                    $this->payrollRepo->updateStatus($payroll, $request->status);
                }
            } else {
                $this->payrollRepo->updateStatus($payroll, $request->status);
            }

            if ($request->wantsJson()) {
                return response()->json(['status' => true, 'message' => 'Payroll updated successfully.']);
            }

            return back()->with('success', 'Payroll updated successfully.');

        } catch (\Exception $e) {
            Log::error('Payroll Update Failed', [
                'error' => $e->getMessage(),
                'payroll_id' => $payroll->id,
                'request' => $request->all()
            ]);
            
            if ($request->wantsJson()) {
                return response()->json(['status' => false, 'message' => 'Something went wrong.'], 500);
            }
            return back()->with('error', 'Something went wrong.');
        }
    }

    public function recordPayment(Request $request, Payroll $payroll)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
            'is_final' => 'nullable|boolean'
        ]);

        try {
            $data = $request->only(['amount', 'payment_date', 'notes']);
            
            // Determine new status
            $alreadyPaid = $payroll->payments()->sum('amount');
            $newTotal = $alreadyPaid + $request->amount;
          
            if ($request->is_final || $newTotal >= $payroll->net_salary) {
                $data['status'] = 'processed';
            } else {
                $data['status'] = 'partial_payment';
            }
            $data['is_final'] = '0';
            $data['final_payment']=0;

            if ($request->is_final =='1') {
                $data['status'] = 'processed';
                $data['is_final'] = $request->is_final;
                $data['final_payment'] =  $newTotal;

            }

    

            $data['alreadyPaid'] = $alreadyPaid;
            
            $this->payrollRepo->recordPayment($payroll->id, $data);

            return response()->json(['status' => true, 'message' => 'Payment recorded successfully']);

        } catch (\Exception $e) {
            Log::error('Payment Record Failed', ['error' => $e->getMessage()]);
            return response()->json(['status' => false, 'message' => 'Failed to record payment'], 500);
        }
    }

    public function payments(Payroll $payroll)
    {
        $payments = $payroll->payments()->with('payer')->latest()->get();
        return response()->json([
            'status' => true,
            'data' => $payments
        ]);
    }

   
     public function slip(Payroll $payroll)
    {
        
        $tenantId = getTenantId();
        $tenant = \App\Models\Tenant::find($tenantId);

        $employee = $payroll->employee;


        // ===== ARREAR =====
        $arrear = \App\Models\PayrollArrearPayment::where('payroll_id', $payroll->id)
            ->where('employee_id', $payroll->employee_id)
            ->first();

            $companyLogo = '';

        if ($tenant && $tenant->logo) {
            try {
                $image = file_get_contents(Storage::disk('s3')->url($tenant->logo));

                $companyLogo = 'data:image/webp;base64,' . base64_encode($image);
            } catch (\Exception $e) {
                $companyLogo = '';
            }
        }

          $companyLogo_dark = '';

        if ($tenant && $tenant->dark_logo) {
            try {
                $image = file_get_contents(Storage::disk('s3')->url($tenant->dark_logo));

                $companyLogo_dark = 'data:image/webp;base64,' . base64_encode($image);
            } catch (\Exception $e) {
                $companyLogo = '';
            }
        }
        // ===== SALARY CALCULATION =====

        $basic = number_format($payroll->net_salary * 0.4, 2, '.', '');
        $hra = number_format($basic * 0.4, 2, '.', '');
        $conv = number_format(1600, 2, '.', '');// Fixed conveyance allowance
        $med = number_format(1250, 2, '.', '');// Fixed medical allowance


        $special = number_format(
            $payroll->net_salary - ($basic + $hra + $conv + $med),
            2,
            '.',
            ''
        );


        if($special < 0){
            $special = 0;
        }


        // LOP

         $lopDays = $payroll->absent_days ?? 0;
        // $lopDays  = $payroll->working_days - ($payroll->total_earned_days ?? $payroll->days_present);


        $lopAmount = $payroll->working_days > 0
            ? ($payroll->gross_salary / $payroll->working_days) * $lopDays
            : 0;
        // $lopAmount= number_format(($payroll->gross_salary / $payroll->working_days) * $lopDays,
        //                      2,
        //                     '.',
        //                     '',
        //                 );



        $totalDeduction = $lopAmount;


        $netPay = number_format(
            $basic + 
            $hra + 
            $conv + 
            $med + 
            $special + 
            ($arrear->amount ?? 0),
            2,
            '.',
            ''
        );



        $variables = [

            // Company
            '<<TENANT_NAME>>' => getTenantName(),
            '<<COMPANY_EMAIL>>' => $tenant->email ?? '',
            '<<COMPANY_ADDRESS>>' => $tenant->address ?? '',
            // '<<COMPANY_LOGO>>' => $tenant->logo 
            //                         ? '<img src="'.Storage::disk('s3')->url($tenant->logo).'" style="max-height:42px;">'
            //                         : '',

             '<<COMPANY_LOGO>>' => $companyLogo
                                    ? '<img src="'.$companyLogo.'" style="max-height:42px;">'
                                    : '',    
             '<<COMPANY_LOGO_DARK>>' => $companyLogo_dark
                                    ? '<img src="'.$companyLogo_dark.'" style="max-height:42px;">'
                                    : '',     
                                    
                   
            '<<COMPANY_PINCODE>>'          =>  $tenant->pincode ?? '',
             '<<GST>>'                      =>  $tenant->gstin ?? '',
            '<<COMPANY_STATE>>'              => $tenant->state ?? '',
            '<<COMPANY_CITY>>'              => $tenant->city ?? '',                     

            // Employee

            '<<EMPLOYEE_NAME>>' =>  $payroll->employee->full_name ?? '',
            '<<EMPLOYEE_CODE>>' =>  $payroll->employee->employee_code ?? '',
            '<<DESIGNATION>>' =>  $payroll->employee->position ?? '',
            '<<DEPARTMENT>>' =>  $payroll->employee->department ?? '',

            '<<JOINING_DATE>>' =>  $payroll->employee->date_of_joining
                ? \Carbon\Carbon::parse( $payroll->employee->date_of_joining)->format('d M Y')
                : '',


            '<<LOCATION>>' =>
                ( $payroll->employee->current_city ?? '') . ',' .
                ( $payroll->employee->current_state ?? ''),

             '<<PAN_NUMBER>>' =>  $payroll->employee->pan_number ?? '',


            // Payroll Period

            '<<SALARY_MONTH>>' =>
                date('F Y', mktime(
                    0,
                    0,
                    0,
                    $payroll->month,
                    1,
                    $payroll->year
                )),


            // Attendance

            '<<MONTH_DAYS>>' => $payroll->working_days ?? 0,
            '<<WORKING_DAYS>>' => $payroll->total_earned_days ?? $payroll->days_present,


            '<<PRESENT_DAYS>>' => $payroll->days_present ?? 0,

            '<<HALF_DAYS>>' => $payroll->half_days ?? 0,

            '<<PAID_LEAVE>>' => $payroll->paid_leave ?? 0,

            '<<LEAVE_DAYS>>' => $payroll->leave_days ?? 0,

            '<<ABSENT_DAYS>>' => $payroll->absent_days ?? 0,

            '<<HOLIDAY_DAYS>>' => $payroll->holiday_days ?? 0,

            '<<WEEK_OFF>>' => $payroll->week_off ?? 0,

            '<<DAILY_RATE>>' =>  number_format( $payroll->daily_salary ?? $payroll->gross_salary / $payroll->working_days , 2),


            // Earnings

            '<<BASIC_SALARY>>' => number_format($basic,2),

            '<<HRA>>' => number_format($hra,2),

            '<<CONVEYANCE>>' => number_format($conv,2),

            '<<MEDICAL_ALLOWANCE>>' => number_format($med,2),

            '<<SPECIAL_ALLOWANCE>>' => number_format($special,2),

            '<<ARREAR>>' => number_format($arrear->amount ?? 0,2),


            '<<GROSS_EARNING>>' => number_format($netPay,2),



            // Deduction

            '<<LOP_DAYS>>' => $lopDays,

            '<<LOP_AMOUNT>>' => number_format($lopAmount,2),

            '<<TOTAL_DEDUCTION>>' =>
                number_format($totalDeduction,2),



            // Final

            '<<NET_PAY>>' =>
                number_format($netPay,2),


            '<<BANK_NAME>>' =>  $payroll->employee->bank_name ?? '',
            '<<IFSC_CODE>>' => $payroll->employee->ifsc_code ?? '',

            '<<ACCOUNT_NUMBER>>' =>
                $payroll->employee->account_number
                ? 'XXXX'.substr($payroll->employee->account_number,-4)
                : '',

                '<<PRINT_BUTTON>>' => '
                                        <button class="btn-print" onclick="printSlip()">
                                        🖨 Print
                                        </button>

                                        <button class="btn-download" onclick="downloadPDF()">
                                        ↓ Download PDF
                                        </button>
                                        ',


                '<<PF_NUMBER>>'   => $payroll->employee->pf_number ?? '',
                '<<UAN_NUMBER>>'  => $payroll->employee->uan_number ?? '',
                '<<ESIC_NUMBER>>' => $payroll->employee->esic_number ?? '',

        ];



        // $template = $tenant->setting->salary_slip ?? '';
        $template = $tenant->setting->salary_slip ?? null;

      if(!empty($template)) {
           // Custom Template
        $salarySlip = str_replace(
            array_keys($variables),
            array_values($variables),
            $template
        );

        // Colour theme inject
        $colourTheme = view('layouts.colour_theme')->render();

        $salarySlip = str_replace(
            '</head>',
            $colourTheme . '</head>',
            $salarySlip
        );

         
        // Toolbar inject
        // $toolbar = view('admin.components.salary_slip')->render();


        // $salarySlip = preg_replace(
        //     '/<body\b([^>]*)>/i',
        //     '<body$1>'.$toolbar,
        //     $salarySlip,
        //     1
        // );

        $toolbar = view('admin.components.salary_slip')->render();

        $salarySlip = preg_replace(
            '/<body\b([^>]*)>/i',
            '<body$1>'.$toolbar.'<div id="salary-slip">',
            $salarySlip,
            1
        );

        $salarySlip = str_replace(
            '</body>',
            '</div></body>',
            $salarySlip
        );


        return view(
            'admin.payroll.slip_sallary',
            compact(
                'payroll',
                'salarySlip',
                 'companyLogo'
            )
        );

        } else {

            // Default Old Design
            return view(
                'admin.payroll.slip_sallary',
                compact('payroll', 'companyLogo')
            );

        }

    }




    public function updateClaimStatus(Request $request, TravelClaimMonthly $claim)
    {
        $request->validate([
            'status' => 'required|in:approved,cleared,partial_payment',
        ]);

        try {
           
            if ($request->status === 'cleared') {
                $paid = $claim->payments()->sum('amount');
                $pending = $claim->approved_amount_claimed - $paid;

                if ($pending > 0) {
                    $this->payrollRepo->recordClaimPayment($claim->id, [
                        'amount'         => $pending,
                        'payment_date'   => now()->format('Y-m-d'),
                        'payment_method' => 'Bank Transfer',
                        'notes'          => 'Full clearance payment',
                        'status'         => 'cleared',
                    ]);
                } else {
                    // Already fully paid, just update status
                    $claim->update(['status' => 'cleared']);
                }
            } else {
                $claim->update(['status' => $request->status]);
            }

            if ($request->wantsJson()) {
                return response()->json(['status' => true, 'message' => 'Claim status updated successfully.']);
            }

            return back()->with('success', 'Claim status updated successfully.');
        } catch (\Exception $e) {
            Log::error('Claim Status Update Failed', ['error' => $e->getMessage()]);
            if ($request->wantsJson()) {
                return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Failed to update claim status.');
        }
    }

    public function recordClaimPayment(Request $request, TravelClaimMonthly $claim)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:0.01',
            'payment_date'   => 'required|date',
            'payment_method' => 'nullable|string',
            'notes'          => 'nullable|string',
        ]);

        try {
            $data = $request->only(['amount', 'payment_date', 'payment_method', 'notes']);

            // Compute new status based on total paid after this payment
            $alreadyPaid = $claim->payments()->sum('amount');
            $newTotal    = $alreadyPaid + $request->amount;

            
            $data['status'] = $newTotal >= $claim->approved_amount_claimed ? 'cleared' : 'partial_payment';
         
            $this->payrollRepo->recordClaimPayment($claim->id, $data);

            return response()->json([
                'status'  => true,
                'message' => 'Payment recorded successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Claim Payment Failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function claimPayments(TravelClaimMonthly $claim)
    {
        $payments = $claim->payments()->with('payer')->latest()->get();
        return response()->json([
            'status' => true,
            'data' => $payments
        ]);
    }

   

    public function taClaims(Request $request)
    {
        if (!PermissionHelper::checkPermission('travel-claims', 'view')) {
            abort(403, 'Unauthorized access to travel claims.');
        }

        $tenantId = getTenantId();

        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        $query = TravelClaim::with([
                    'employee' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    }
                ])
                ->where('tenant_id', $tenantId)
                ->whereIn('employee_id', $allowedEmployeeIds);

        
        // Month filter
        if ($request->month) {
            $query->whereMonth('travel_date', $request->month);
        }

        // Year filter
        if ($request->year) {
            $query->whereYear('travel_date', $request->year);
        }

        $claims = $query->latest()->paginate(10)->withQueryString();

        $years = TravelClaim::whereIn('employee_id', $allowedEmployeeIds)
                            ->where('tenant_id', $tenantId)
                            ->selectRaw('YEAR(travel_date) as year')
                            ->distinct()
                            ->orderByDesc('year')
                            ->pluck('year');
        $modulePermission = PermissionHelper::getModule('travel-claims');

        return view('admin.payroll.ta', compact('claims','years','modulePermission'));
      
    }

    public function approveTa(Request $request)
    {
        $tenantId = getTenantId();
        $claim = TravelClaim::where('employee_id', $request->employee_id)
                ->whereMonth('travel_date', $request->month)
                ->whereYear('travel_date', $request->year)
                ->where('tenant_id', $tenantId)
                ->latest('travel_date') // 🔥 last entry
                ->first();

        $request->validate([
                'approved_amount' => 'required|numeric',
                'note' => 'nullable|string'
            ]);


        if ($claim) {
            $claim->update([
                'approved_amount' => $request->approved_amount,
                'note' => $request->note,
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        }

        return back()->with('success', 'Monthly claim approved');
    }

    public function rejectTa(Request $request)
    {
        $tenantId = getTenantId();
        $claim = TravelClaim::where('employee_id', $request->employee_id)
            ->whereMonth('travel_date', $request->month)
            ->whereYear('travel_date', $request->year)
            ->where('tenant_id', $tenantId)
            ->latest('travel_date')
            ->first();

        $request->validate([
            'note' => 'required|string'
        ]);

        if ($claim) {
            $claim->update([
                'status' => 'rejected',
                'rejection_reason' => $request->note,
                'note' => $request->note
            ]);
        }

        return back()->with('success', 'Monthly claim rejected');
    }

    public function approveClaim(TravelClaim $claim, Request $request)
    {
        $request->validate([
            'approved_amount' => 'required|numeric|min:0',
            'note' => 'nullable|string',
        ]);

        $claim->update([
            'status' => 'approved',
            'approved_amount' => $request->approved_amount,
            'note' => $request->note,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Travel claim approved.');
    }

    /**
     * Store Arrear Payment
     */
    public function storeArrear(Request $request, Payroll $payroll)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
        ]);

        try {
            $tenantId = getTenantId();
            $arrear = PayrollArrearPayment::updateOrCreate(
                ['payroll_id' => $payroll->id,'tenant_id'  => $tenantId],
                [
                    'tenant_id'   => $tenantId,
                    'employee_id' => $payroll->employee_id,
                    'amount' => $request->amount,
                    'description' => $request->description,
                    'month' => $payroll->month,
                    'year' => $payroll->year,
                    'status' => 'paid',
                    'updated_by' => auth()->id(),
                ]
            );

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'payroll_arrear_payments',
                'reference_id' => $arrear->id,
                'action'       => 'add',
              
                'details'      => $arrear->toArray(),
            ]);


            if ($request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Arrear payment saved successfully.',
                    'data' => $arrear,
                ]);
            }

            return back()->with('success', 'Arrear payment saved successfully.');
        } catch (\Exception $e) {
            Log::error('Arrear Storage Failed', ['error' => $e->getMessage()]);
            if ($request->wantsJson()) {
                return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Failed to save arrear payment.');
        }
    }

    /**
     * Update Arrear Payment
     */
    public function updateArrear(Request $request, PayrollArrearPayment $arrear)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
        ]);

        try {
            $oldData = $arrear->toArray();
            $arrear->update([
                'amount' => $request->amount,
                'description' => $request->description,
            ]);

            
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'payroll_arrear_payments',
                'reference_id' => $arrear->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $arrear->toArray(),
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Arrear payment updated successfully.',
                    'data' => $arrear,
                    'updated_by' => auth()->id(),
                ]);
            }

            return back()->with('success', 'Arrear payment updated successfully.');
        } catch (\Exception $e) {
            Log::error('Arrear Update Failed', ['error' => $e->getMessage()]);
            if ($request->wantsJson()) {
                return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Failed to update arrear payment.');
        }
    }

    /**
     * Delete Arrear Payment
     */
    public function destroyArrear(Request $request, PayrollArrearPayment $arrear)
    {
        try {
            $arrear->delete();

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'payroll_arrear_payments',
                'reference_id' => $arrear->id,
                'action'       => 'delete',
                'old_details'  => $arrear,
            
            ]); 

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Arrear payment deleted successfully.',
                ]);
            }

            return back()->with('success', 'Arrear payment deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Arrear Deletion Failed', ['error' => $e->getMessage()]);
            if ($request->wantsJson()) {
                return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Failed to delete arrear payment.');
        }
    }


    public function rejectClaim(TravelClaim $claim, Request $request)
    {
        // if (!PermissionHelper::checkPermission('travel-claims', 'edit')) {
        //         abort(403, 'Unauthorized access.');
        //     }

        //     $manageableIds = PermissionHelper::getManageableEmployeeIds();

        //     if (!in_array($claim->employee_id, $manageableIds)) {
        //         abort(403, 'You can only manage your team claims.');
        //     }
        $claim->update([
            'status' => 'rejected',
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        $month = Carbon::parse($claim->travel_date)->month;
        $year  = Carbon::parse($claim->travel_date)->year;
        
        $totalClaimed = TravelClaim::where('tenant_id', $claim->tenant_id)
            ->where('employee_id', $claim->employee_id)
            ->where('status', '!=', 'rejected')
            ->whereMonth('travel_date', $month)
            ->whereYear('travel_date', $year)
            ->sum('amount_claimed');

        if ($totalClaimed > 0) {

            TravelClaimMonthly::updateOrCreate(
                [
                    'tenant_id' => $claim->tenant_id,
                    'employee_id' => $claim->employee_id,
                    'month' => $month,
                    'year' => $year,
                ],
                [
                    'amount_claimed' => $totalClaimed,
                ]
            );
        }


        return back()->with('success', 'Travel claim rejected.');
    }

   
    
    public function ta(Request $request)
    {
        if (!PermissionHelper::checkPermission('travel-claims', 'view')) {
            abort(403, 'Unauthorized access.');
        }

        $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        //$query = TravelClaim::with('employee')->where('tenant_id', $tenantId);

        $query = TravelClaim::with([
            'employee' => function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            }
        ])
        ->where('tenant_id', $tenantId);
        
        $query->whereIn('employee_id', $allowedEmployeeIds);        

        // FILTER
        if ($request->month) {
            $query->whereMonth('travel_date', $request->month);
        }

        if ($request->year) {
            $query->whereYear('travel_date', $request->year);
        }

        if ($request->search) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('full_name', 'like', '%' . $request->search . '%');
            });
        }

            //  YEAR LIST (DB se dynamic)
        $years = TravelClaim::whereIn('employee_id', $allowedEmployeeIds)
            ->where('tenant_id', $tenantId)
            ->selectRaw('YEAR(travel_date) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');


        $claims = $query->select(
                'employee_id',
                DB::raw('MONTH(travel_date) as month'),
                DB::raw('YEAR(travel_date) as year'),
                DB::raw('SUM(amount_claimed) as total_amount'),
                DB::raw('COUNT(*) as total_claims') 
            )
            ->with('employee')
            ->whereIn('employee_id', $allowedEmployeeIds)            
            ->groupBy('employee_id', 'month', 'year')
            ->paginate(10) 
            ->withQueryString();

        foreach ($claims as $claim) {
            $last = TravelClaim::where('employee_id', $claim->employee_id)
                ->whereMonth('travel_date', $claim->month)
                ->whereYear('travel_date', $claim->year)
                ->where('tenant_id', $tenantId)
                ->latest('travel_date')
                ->first();

            $claim->last_approved_amount = $last->approved_amount ?? 0;
            $claim->last_note = $last->note ?? null;
            $claim->last_status = $last->status ?? 'pending'; //  FIX
        }
        $modulePermission = PermissionHelper::getModule('travel-claims');

        return view('admin.payroll.taview', compact('claims','years','modulePermission'));
        //   return view('admin.payroll.taview', compact('claims','years'));

    }


     /**
     * Return JSON details of claims for a specific employee/month/year.
     */
    public function employeeMonthClaims(Request $request)
    {
        $tenantId = getTenantId();
        $employeeId = $request->input('employee_id');
        $month = $request->input('month');
        $year = $request->input('year');

        $query = TravelClaim::with(['employee'])
            ->where('tenant_id', $tenantId)
            ->where('employee_id', $employeeId);

        if ($month) {
            $query->whereMonth('travel_date', $month);
        }
        if ($year) {
            $query->whereYear('travel_date', $year);
        }

        $claims = $query->get();

        // Transform for front‑end consumption
        $data = $claims->map(function ($c) {

          
            return [
                'id' => $c->id,
                'travel_date' => $c->travel_date->format('Y-m-d'),
                'purpose' => $c->purpose,
                'mode' => $c->mode,
                'distance_km' => $c->distance_km,
                'amount_claimed' => $c->amount_claimed,
                'approved_amount' => $c->approved_amount,
                'status' => $c->status,
                'note' => $c->note,
                'employee_name' => $c->employee->full_name ?? 'Unknown',

            ];
        });

        return response()->json(['status' => true, 'claims' => $data]);
    } 


    public function updateEmpClaimStatus(Request $request, $employeeId)
    {
        $request->validate([
            'approved_amount' => 'required|numeric|min:0',
            'note' => 'nullable|string',
            'status' => 'required|in:approved,cleared,partial_payment',
        ]);

        try {
            $tenantId = getTenantId();
            $month = $request->month; // hidden field from form
            $year  = $request->year;  // hidden field from form
            
            $totalClaimed = TravelClaim::where('tenant_id', $tenantId)
                ->where('employee_id', $employeeId)
                ->whereMonth('travel_date', $month)
                ->whereYear('travel_date', $year)
                ->sum('amount_claimed');
            

            TravelClaimMonthly::updateOrCreate(
                [
                    'tenant_id' => $tenantId,
                    'employee_id' => $employeeId,
                    'month' => $month,
                    'year' => $year,
                ],
                [
                    'amount_claimed' => $totalClaimed,
                    'approved_amount_claimed' => $request->approved_amount ?? 0,                    
                    'remark' => $request->note,
                    'status' => $request->status,
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]
            );

            TravelClaim::where('tenant_id', $tenantId)
                ->where('employee_id', $employeeId)
                ->whereMonth('travel_date', $month)
                ->whereYear('travel_date', $year)
                ->update([
                    'status' => 'approved',
                    'approved_amount' => $request->approved_amount,
                    'note' => $request->note,
                    'approved_at' => now(),
                    'approved_by' => auth()->id(),
                ]);

            return back()->with('success', 'Claim approved successfully.');
            

        } catch (\Exception $e) {

            \Log::error('Claim Approval Failed', [
                'employee_id' => $employeeId,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', $e->getMessage());
        }
    }


    public function updateClaimMonthly($month, $year)
    {
        $tenantId = getTenantId();

        $employees = Employee::where('department', 'Sales')
            ->whereIn('status', ['probation', 'active', 'notice_period'])
            ->get();

        foreach ($employees as $employee) {

            $totalClaimed = TravelClaim::where('tenant_id', $tenantId)
                ->where('employee_id', $employee->id)
                ->where('status', '!=', 'rejected')
                ->whereMonth('travel_date', $month)
                ->whereYear('travel_date', $year)
                ->sum('amount_claimed');

            if ($totalClaimed > 0) {

                TravelClaimMonthly::updateOrCreate(
                    [
                        'tenant_id' => $tenantId,
                        'employee_id' => $employee->id,
                        'month' => $month,
                        'year' => $year,
                    ],
                    [
                        'amount_claimed' => $totalClaimed,
                    ]
                );
            }
        }
    }

}
