 
 @if(!empty($offerLetter))

{!! $offerLetter !!}

@else
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <title>Offer Letter Generator — {{ getTenantName() }}</title> --}}

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    @include('layouts.colour_theme')

    <style>
    /* :root {
    --y:#F5C400; --yd:#C49A00; --yl:#FFFADC;
    --k:#0A0A0A; --w:#FFFFFF; --g1:#F5F4F0;
    --g2:#E8E6DF; --border:#E0DDD5; --muted:#7A7672;
    --green:#1A9E5C; --red:#D93B3B;
    } */
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'DM Sans',sans-serif;background:var(--g1);}

    /* ── GENERATOR TOOLBAR ── */
    .toolbar{background:var(--k);padding:14px 32px;display:flex;align-items:center;gap:16px;position:sticky;top:0;z-index:200;}
    .toolbar-logo{font-family:'Syne',sans-serif;font-size:16px;font-weight:800;color:var(--y);}
    .toolbar select, .toolbar input{
    background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);
    color:var(--w);border-radius:6px;padding:7px 12px;font-family:'DM Sans',sans-serif;
    font-size:13px;outline:none;
    }
    .toolbar select option{background:#1a1a1a;color:var(--w);}
    .toolbar input::placeholder{color:rgba(255,255,255,0.35);}
    .toolbar-sep{width:1px;height:28px;background:rgba(255,255,255,0.1);}
    .btn-print{padding:8px 18px;background:var(--y);color:var(--k);border:none;border-radius:6px;font-family:'Syne',sans-serif;font-size:12px;font-weight:800;cursor:pointer;letter-spacing:0.3px;}
    .toolbar label{font-size:11px;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:0.6px;}

    /* ── PAGE WRAPPER ── */
    .page-wrap{max-width:860px;margin:30px auto 60px;padding:0 20px;}

    /* ═══════════════════════════════════════
    OFFER LETTER DOCUMENT STYLES
    ═══════════════════════════════════════ */
    .offer-letter{
        background:var(--w);
        position:relative;
        box-shadow:0 8px 40px rgba(0,0,0,0.12);
        border-radius:4px;
        /* overflow:hidden; */
    }

    /* Yellow left bar — matches your existing design */
    /* .offer-letter::before{
    content:'';
    position:absolute;
    left:0;top:0;bottom:0;
    width:42px;
    background:var(--y);
    z-index:1;
    } */

    /* Purana ::before remove karke ye use karein */
    .offer-letter {
        position: relative;
        background: var(--w);
        /* Direct Solid Left Border */
        border-left: 42px solid var(--y) !important;
        box-sizing: border-box;
    }

    .ol-inner span, 
    .ol-inner strong, 
    .ol-inner b {
        vertical-align: baseline !important;
        line-height: inherit !important;
        display: inline !important;
    }


    /* Inner content (shifted right of yellow bar) */
    .ol-inner{
        /* margin-left:42px; */
        padding:32px 40px 0px 40px !important;
        position:relative;
    }

    /* HEADER */
    .ol-header{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        padding-bottom:20px;
        border-bottom:2px solid #f0f0f0;
        margin-bottom:22px;
    }
    .ol-logo{display:flex;align-items:center;gap:12px;}
    /* .ol-logo-icon{
    background:var(--k);
    border-radius:8px;
    width:52px;height:52px;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;
    } */
    .ol-logo-icon svg{width:38px;height:38px;}
    .ol-brand{font-family:'Syne',sans-serif;font-size:20px;font-weight:800;color:var(--k);line-height:1;}
    .ol-brand-sub{font-size:10px;color:var(--muted);letter-spacing:0.4px;margin-top:3px;}
    .ol-addr{text-align:right;font-size:11px;color:var(--muted);line-height:1.7;}
    .ol-addr strong{color:var(--k);font-size:12px;}

    /* TITLE */
    .ol-title{
    font-family:'Syne',sans-serif;
    font-size:20px;font-weight:800;
    text-align:center;
    letter-spacing:0.3px;
    margin-bottom:20px;
    color:var(--k);
    }

    /* ADDRESSEE */
    .ol-to{font-size:13.5px;line-height:1.8;margin-bottom:16px;color:#222;}
    .ol-subject{font-size:13.5px;font-weight:700;margin-bottom:18px;color:var(--k);}
    .ol-dear{font-size:13.5px;margin-bottom:12px;}

    /* BODY TEXT */
    .ol-body{font-size:13px;line-height:1.85;color:#222;}
    .ol-body p{margin-bottom:12px;}

    /* SECTION HEADINGS */
    .ol-section{
    font-size:13.5px;font-weight:700;
    margin:20px 0 10px;
    color:var(--k);
    display:flex;align-items:center;gap:8px;
    }
    .ol-section-num{
    background:var(--y);
    color:var(--k);
    font-family:'Syne',sans-serif;
    font-size:11px;font-weight:800;
    padding:2px 8px;
    border-radius:4px;
    letter-spacing:0.3px;
    }

    /* FIELD BLANKS */
    .blank{
    display:inline-block;
    /* min-width:160px; */
    color:var(--k);
    font-weight:600;
    padding:0 4px;
    }

    .blank.filled{
    color:var(--yd);
    border-bottom-color:var(--yd);
    }

    /* LISTS */
    .ol-list{margin:8px 0 12px 20px;}
    .ol-list li{font-size:13px;line-height:1.85;margin-bottom:4px;color:#333;}
    .ol-list li::marker{color:var(--yd);}

    /* COMPENSATION TABLE */
    .comp-table{width:100%;border-collapse:collapse;margin:10px 0 14px;}
    .comp-table th{background:var(--k);color:var(--y);font-family:'Syne',sans-serif;font-size:11px;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;padding:8px 14px;text-align:left;}
    .comp-table td{padding:9px 14px;font-size:13px;border-bottom:1px solid var(--g2);}
    .comp-table tr:last-child td{border-bottom:none;}
    .comp-table tr:nth-child(even) td{background:#fafaf7;}
    .comp-table td:last-child{font-weight:600;color:var(--green);}

    /* LEAVE TABLE */
    .leave-table{width:100%;border-collapse:collapse;margin:10px 0 14px;}
    .leave-table th{background:var(--k);color:var(--y);font-family:'Syne',sans-serif;font-size:10px;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;padding:7px 12px;text-align:left;}
    .leave-table td{padding:7px 12px;font-size:12.5px;border-bottom:1px solid var(--g2);}
    .leave-table tr:last-child td{border-bottom:2px solid var(--k);}
    .leave-table tfoot td{font-weight:700;font-size:13px;padding:8px 12px;}

    /* POLICY TAGS */
    .policy-tag{display:inline-flex;align-items:center;gap:5px;background:var(--yl);color:var(--yd);border:1px solid var(--y);border-radius:20px;font-size:10px;font-weight:700;padding:2px 10px;text-transform:uppercase;letter-spacing:0.4px;margin:2px 3px;}
    .policy-tag.green{background:#e8f5f0;color:var(--green);border-color:#b8ebd2;}
    .policy-tag.red{background:#fdeaea;color:var(--red);border-color:#f5c0c0;}

    /* SIGNATURE SECTION */
    .ol-sig-area{margin-top:28px;padding-top:20px;border-top:1px dashed #ddd;}
    .ol-sig-grid{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-top:16px;}
    .ol-sig-box{}
    .ol-sig-line{border-top:1.5px solid #111;width:200px;margin-bottom:6px;}
    .ol-sig-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:var(--muted);}
    .ol-sig-name{font-size:12px;color:#444;margin-top:2px;}

    /* ACCEPTANCE BOX */
    .acceptance-box{background:var(--g1);border:1.5px solid var(--border);border-radius:8px;padding:16px 20px;margin-top:16px;}
    .acceptance-box h4{font-family:'Syne',sans-serif;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;color:var(--k);}
    .acc-field{display:flex;align-items:center;gap:10px;margin-bottom:10px;font-size:12.5px;}
    .acc-field label{width:80px;font-weight:600;color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:0.3px;}
    .acc-field .acc-line{flex:1;border-bottom:1.5px solid #aaa;}

    /* FOOTER */
    .ol-footer{
        background:var(--k);
        margin:24px -40px 0px -40px !important;
        padding:12px 40px;
    }

    
    .ol-footer span{font-size:10.5px;color:#ffffffd9;}
    .ol-footer strong{color:var(--y);}

    /* LAW BADGE */
    .law-badge{display:flex;flex-wrap:wrap;gap:6px;margin:10px 0;}

    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);          /* White */
    }

    /* ── PRINT ── */
    /* @media print {
    body{background:var(--w);}
    .toolbar{display:none;}
    .page-wrap{margin:0;padding:0;max-width:100%;}
    .offer-letter{box-shadow:none;border-radius:0;}
    .offer-letter::before{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
    .comp-table th,.leave-table th,.ol-footer{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
    .policy-tag{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
    } */

    .ol-logo-icon img{
        width:180px;
        height:60px;
        border-radius:8px;
        object-fit:contain;
        display:block;
    }

    /* deepak css  */

    /* deepak css start  */

    /* Signature Section Fix */
.ol-sig-area {
    margin-top: 20px !important;
    padding-top: 15px !important;
    border-top: 1px dashed #ddd;
    page-break-inside: avoid !important;
    break-inside: avoid !important;
}

.ol-sig-grid {
    display: flex !important;
    justify-content: space-between !important;
    align-items: flex-start !important;
    gap: 20px !important;
    width: 100% !important;
}

.ol-sig-box {
    flex: 1 !important;
    max-width: 45% !important;
}

.ol-sig-line {
    border-top: 1.5px solid #111;
    width: 100% !important;
    max-width: 180px;
    margin-bottom: 6px;
}

/* Container ko pure page ki height match karwane ke liye */
.offer-letter {
    display: flex !important;
    flex-direction: column !important;
    min-height: 100vh !important; /* Full page height */
    position: relative !important;
    background: var(--w, #ffffff) !important;
    border-left: 42px solid var(--y) !important; /* Left Pink Border */
    box-sizing: border-box !important;
    overflow: hidden !important;
    margin: 0 !important;
}

/* Middle content area space ko flexible karne ke liye */
.ol-inner {
    flex: 1 0 auto !important; /* Content jitna bhi ho, space push karega */
    display: flex !important;
    flex-direction: column !important;
    padding: 24px 32px 0px 32px !important;
    box-sizing: border-box !important;
}

/* Footer ko bottom edge par permanent lock karne ke liye */
.ol-footer {
    margin-top: auto !important; /* Content ke kitne bhi chote hone par footer niche hi rahega */
    margin-left: -32px !important; /* Left alignment compensation */
    margin-right: -32px !important; /* Right alignment compensation */
    margin-bottom: 0 !important;
    padding: 14px 32px !important;
    background: var(--k, #4A0E17) !important; /* Dark Maroon Color */
    width: calc(100% + 64px) !important;
    box-sizing: border-box !important;
}

.ol-sig-area {
    margin-top: 16px !important;
    padding-top: 16px !important;
    border-top: 1px dashed #ddd;
}

.acceptance-box {
    background: var(--g1);
    border: 1.5px solid var(--border);
    border-radius: 8px;
    padding: 16px 20px;
    margin-top: 24px !important; /* Top gap kam karne ke liye */
    margin-bottom: 20px;
}


/* Display Grid ko Display Table me override karein (Pure CSS Fix) */
.ol-sig-grid {
    display: table !important;
    width: 100% !important;
    table-layout: fixed !important;
}

.ol-sig-box {
    display: table-cell !important;
    width: 50% !important;
    vertical-align: top !important;
}

/* Left aur Right Box me spacing maintain karne ke liye */
.ol-sig-box:first-child {
    padding-right: 20px;
}

.ol-sig-box:last-child {
    padding-left: 20px;
}

.offer-letter {
    position: relative !important;
    overflow: hidden !important; /* Visual overflow handle karne ke liye */
}

@media print {
    html, body {
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .offer-letter {
        /* min-height: 100vh !important; */
        /* height: 100vh !important;  */
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
    }

    .ol-footer {
        margin-bottom: 0 !important;
        position: relative !important;
        bottom: 0 !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
    }
}

    </style>

    {{-- @if(!empty($isPdf))

        <style>

        @page {
            margin-left: 60px;
        }

        /* PDF Yellow Side Strip */
        body:before{
            content:"";
            position: fixed;
            left:0;
            top:0;
            bottom:0;
            width:35px;
            background:#f4c400;
            z-index:-1;
        }

        </style>

        @else

        <style>

        .yellow-line{
            height:100%;
        }

        </style>

    @endif --}}

    </head>
    <body>

    <!-- ── GENERATOR TOOLBAR ── -->
    {{--
        <div class="toolbar">
        <span class="toolbar-logo">CO</span>
        <span style="color:rgba(255,255,255,0.5);font-size:12px;">Offer Letter Generator</span> 
        <div class="toolbar-sep"></div>

        <div style="display:flex;flex-direction:column;gap:3px;">
            <label>Department</label>
            <select id="sel-dept" onchange="updateLetter()">
        
            <option value="">{{ $employee->department }}</option>
            </select>
        </div>

        <div style="display:flex;flex-direction:column;gap:3px;">
            <label>Designation</label>
            <select id="sel-desg" onchange="updateLetter()">
            <option value="">{{ $employee->position}}</option>
            </select>
        </div>

        <div class="toolbar-sep"></div>

        <div style="display:flex;flex-direction:column;gap:3px;">
            <label>Employee Name</label>
            <input type="text" id="inp-name" value="{{ $employee->full_name}}" placeholder="Full Name" oninput="updateLetter()" style="width:160px;">
        </div>

        <div style="display:flex;flex-direction:column;gap:3px;">
            <label>Location</label>
            <input type="text" id="inp-loc" value="{{  $employee->current_city   }}" placeholder="City, State" oninput="updateLetter()" style="width:130px;">
        </div>

    
        <div style="display:flex;flex-direction:column;gap:3px;">
        <label>Offer Deadline</label>

        <input type="date"
            id="inp-deadline"
            value="{{ $employee->offer_deadline }}"
            onchange="saveDeadline(this.value)"
            style="width:140px;">
        </div>

        <div class="toolbar-sep"></div>
        @if(\App\Helpers\PermissionHelper::checkPermission('employees', 'export'))
        <button class="btn-print" onclick="window.print()">🖨 Print / Save PDF</button>
        @endif
        </div> 
    --}}
    @if(empty($isPdf))
    @include('admin.components.offer-letter-toolbar')
    @endif
   
    <!-- ── OFFER LETTER ── -->
    <div class="page-wrap">
    <div class="offer-letter">
    <div class="ol-inner">

    <!-- HEADER -->
    <div class="ol-header">
        <div class="ol-logo">
        <!-- {{ getTenantName() }} Logo (SVG approximation of your branding) -->
        <div class="ol-logo-icon">
            {{-- <svg viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="60" height="60" rx="8" fill="#F5C400"/>
            <text x="5" y="42" font-family="Arial Black,sans-serif" font-size="22" font-weight="900" fill="#0A0A0A">CO</text>
            </svg> --}}
            {{-- <img src="{{ asset('assets/images/logo2.png') }}" alt="Logo"> --}}

            @php
                $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();
            @endphp
                    
            {{-- @if($tenant && $tenant?->dark_logo)
                <img src="{{ Storage::disk('s3')->url($tenant->dark_logo) }}"
                style="height:30px;width:auto;"
                alt="Logo">
            @endif --}}

            @if(!empty($companyLogo))
                <img src="{{ $companyLogo }}"
                    style="height:30px;width:auto;"
                    alt="Logo">
            @endif
        </div>
        </div>
        <div class="ol-addr">
            <strong>{{ getTenantName() }}</strong>

            @if($tenant?->address)
                <div>{{ $tenant->address ?? ''}}</div>
            @endif

            @if($tenant?->email)
                <div>{{ $tenant->email ?? ''}}</div>
            @endif

            @if($tenant?->phone)
                <div>+91 {{ $tenant->phone ?? ''}}</div>
            @endif
        </div>
    </div>

    <!-- TITLE -->
    <div class="ol-title">OFFER LETTER</div>

    <!-- ADDRESSEE -->
    <div class="ol-to">
        To,<br>
        {{-- <strong id="letter-name">__________________</strong><br> --}}
        <strong id="letter-name">{{ $employee->full_name}}</strong><br>
        {{-- <span id="letter-loc">__________________</span> --}}
        <span id="letter-loc">{{ $employee->current_address }},{{  $employee->current_city }}</span>
    </div>

    <div class="ol-subject">Subject: Letter of Offer — <span id="letter-desg">{{ $employee->position }}</span></div>

    <div class="ol-dear ol-body">Dear <span id="letter-firstname">{{ explode(' ', $employee->full_name)[0] }}</span>,</div>

    <div class="ol-body">
        <p>
        Thank you for your interest in career opportunities with <strong>{{ getTenantName() }}</strong>. Having successfully completed our selection process, we are pleased to extend this formal offer of employment to you.
        </p>
        <p>
        You are offered the position of <strong id="letter-desg2">{{  $employee->position }}</strong> in the <strong id="letter-dept-name">{{ $employee->department }}</strong> department, effective from <span class="blank wide" id="letter-doj">{{ $employee->date_of_joining?->format('d F Y') }}</span>, and you will report to <span class="blank wide" id="letter-rm">{{ $employee->reporting_manager ?? '________________' }}</span>.
        </p>
    </div>

    <!-- I. JOB POSITION -->
    <div class="ol-section"><span class="ol-section-num">I</span> Job Position — <span id="letter-desg3">{{  $employee->position }}</span></div>
    <div class="ol-body">
        <p id="letter-position-desc">This is a full-time position. The standard work schedule is <strong>6 (six) days per week</strong> with a weekly off as decided by your reporting manager. A minimum of <strong>8 hours</strong> constitutes a full working day; a minimum of <strong>4.5 hours</strong> constitutes a half day. Hours below 4.5 in any given day will be treated as Loss of Pay (LOP). Working hours are governed by the <strong>Madhya Pradesh Shops and Establishments Act, 1958</strong>.</p>
        <p>Your specific roles and responsibilities will be communicated by your reporting manager at the time of joining. The company reserves the right to assign additional or altered duties as per operational requirements, in accordance with applicable law.</p>
    </div>

    <!-- II. COMPENSATION -->
    <div class="ol-section"><span class="ol-section-num">II</span> Compensation & Benefits</div>
    <div class="ol-body">
        <table class="comp-table">
        <thead><tr><th>Component</th><th>Amount / Details</th></tr></thead>
        <tbody>
            <tr><td>Gross Monthly Salary (CTC)</td><td><span class="blank wide">Rs {{ $employee->gross_salary }}</span> per month</td></tr>
            <tr><td>Travel Allowance (TA)</td><td>Up to Rs 5,000 per month — subject to prior written approval from reporting manager and submission of claims as per TA policy</td></tr>
            <tr><td>Provident Fund (EPF)</td><td>As per Employees' Provident Funds &amp; Miscellaneous Provisions Act, 1952 — applicable as per statutory threshold</td></tr>
            <tr><td>Gratuity</td><td>As per Payment of Gratuity Act, 1972 — payable after 5 years of continuous service</td></tr>
        </tbody>
        </table>
        <p style="font-size:12px;color:var(--muted);">Note: The salary mentioned above is the in-hand / take-home amount after applicable statutory deductions including Loss of Pay (LOP) for days not worked. TDS on salary will be deducted as per the applicable Income Tax Act, 1961 provisions.</p>
    </div>

    <!-- III. LEAVE ENTITLEMENTS -->
    <div class="ol-section"><span class="ol-section-num">III</span> Leave Entitlements</div>
    <div class="ol-body">
        <p>{{ getTenantName() }} provides the following paid leave entitlements per calendar year, in addition to statutory leaves as mandated by applicable Indian law:</p>

        <table class="leave-table">
        <thead><tr><th>Leave Type</th><th>Entitlement</th><th>Eligibility</th><th>Key Conditions</th></tr></thead>
        <tbody>
            <tr>
            <td><strong>Paid Leave (PL)</strong></td>
            <td><strong>18 days</strong> per calendar year</td>
            <td>After successful completion of <strong>90-day probation</strong></td>
            <td>
                Carry forward max <strong>6 days</strong> to next year; balance lapses.<br>
                Not reimbursable in cash under any circumstances, including FNF.
            </td>
            </tr>
            <tr>
            <td><strong>National &amp; Festival Holidays</strong></td>
            <td>As declared annually</td>
            <td>All employees (including during probation)</td>
            <td>Holiday list communicated by management at the start of each year.</td>
            </tr>
            <tr>
            <td><strong>Maternity Leave</strong></td>
            <td>26 weeks</td>
            <td>Female employees (as per statute)</td>
            <td>As per Maternity Benefit Act, 1961 (amended 2017). Applies regardless of probation status.</td>
            </tr>
        </tbody>
        <tfoot>
            <tr><td colspan="4"><strong>Total paid leave per year (post-probation):</strong> 18 Paid Leaves + National &amp; Festival Holidays</td></tr>
        </tfoot>
        </table>

        <p><strong>Working Hours &amp; Attendance Policy:</strong></p>
        <ul class="ol-list">
        <li><strong>Work Week:</strong> 6 (six) days per week. Weekly off as decided by your reporting manager.</li>
        <li><strong>Full Day:</strong> Minimum <strong>8 hours</strong> of work counts as a full working day.</li>
        <li><strong>Half Day:</strong> Minimum <strong>4.5 hours</strong> of work counts as a half working day (0.5 leave deducted).</li>
        <li>Working hours below 4.5 hours in a day will be treated as <strong>Loss of Pay (LOP)</strong> unless covered by approved leave.</li>
        </ul>

        <p><strong>Leave Application Rules:</strong></p>
        <ul class="ol-list">
        <li>All leave requests must be submitted at least <strong>7 (seven) working days in advance</strong> via the HR system or email to the reporting manager.</li>
        <li>Leaves taken without prior approval will be marked as <strong>LOP (Loss of Pay)</strong> and will not be converted to paid leave retrospectively.</li>
        <li>Leaves are <strong>not available during the probation period</strong> (first 90 days). Any absence during probation will be treated as LOP.</li>
        <li>A maximum of <strong>6 (six) unused paid leaves</strong> may be carried forward to the next calendar year. All remaining unused leaves will lapse on 31st December and cannot be claimed.</li>
        <li><strong>Paid leaves cannot be encashed or reimbursed in cash</strong> under any circumstances, including Full &amp; Final Settlement (FNF). No monetary compensation will be paid for unused leave balances.</li>
        <li>Leaves during notice period are subject to management approval and cannot be adjusted against the notice period.</li>
        </ul>
    </div>

    <!-- IV. INCENTIVES & APPRAISAL -->
    <div class="ol-section"><span class="ol-section-num">IV</span> Incentives &amp; Performance Appraisal</div>
    <div class="ol-body">
        <p>You are eligible for incentives and performance appraisals subject to the following terms:</p>
        <ul class="ol-list">
        <li>Performance appraisals are conducted <strong>annually</strong>, with mid-year review at the 6-month mark.</li>
        <li>Increment range: <strong>8% to 15%</strong> of gross salary, based on performance rating and Board approval.</li>
        <li>Incentives in the first year will be <strong>prorated</strong> based on the number of months worked. Payment of incentives will apply in the next salary cycle, provided you are in continuous employment.</li>
        <li>All incentive structures are subject to the <strong>KRA targets</strong> communicated by your reporting manager at the start of each quarter.</li>
        <li>The Board of Directors' decision on incentives and appraisals shall be final and binding.</li>
        </ul>
    </div>

    <!-- V. KEY RESPONSIBILITY AREAS (DEPT-SPECIFIC) -->
    <div class="ol-section"><span class="ol-section-num">V</span> Key Responsibility Areas (KRA)</div>
    <div class="ol-body">
        <p>Your primary KRAs for this role are as follows. Additional responsibilities may be assigned by your reporting manager from time to time:</p>
        <ul class="ol-list" id="letter-kras">
        <!-- Filled by JS -->
        </ul>
    </div>

    <!-- VI. PROBATION -->
    <div class="ol-section"><span class="ol-section-num">VI</span> Probation Period</div>
    <div class="ol-body">
        <p>Your employment will commence with a probationary period of <strong>90 (ninety) calendar days</strong> from the date of joining. During this period, your performance, conduct, and suitability for the role will be assessed.</p>
        <ul class="ol-list">
        <li>Upon successful completion of probation, you will be issued a <strong>Confirmation Letter</strong> and your employment will be regularised as a full-time, permanent employee.</li>
        <li>The company reserves the right to <strong>extend the probation</strong> by a further 30–90 days if performance is deemed unsatisfactory, by providing written notice.</li>
        <li>During probation, either party may terminate employment with <strong>one week's written notice</strong>.</li>
        </ul>
    </div>

    <!-- VII. TERMINATION & SEPARATION -->
    <div class="ol-section"><span class="ol-section-num">VII</span> Termination &amp; Separation Policy</div>
    <div class="ol-body">
        <p>This employment is governed by the laws of India and applicable state legislation. Either party may terminate this employment by providing written notice as follows:</p>
        <table class="comp-table">
        <thead><tr><th>Employee Status</th><th>Notice by Employee</th><th>Notice by Company</th></tr></thead>
        <tbody>
            <tr><td>During Probation</td><td>1 (one) week</td><td>1 (one) week / immediately with pay-in-lieu</td></tr>
            <tr><td>After Confirmation</td><td>1 (one) month</td><td>1 (one) month / pay-in-lieu</td></tr>
        </tbody>
        </table>
        <p><strong>Termination for Cause (Immediate, without notice or compensation)</strong> applies in case of:</p>
        <ul class="ol-list">
        <li>Proven misconduct, fraud, or dishonesty</li>
        <li>Sexual harassment as defined under the POSH Act, 2013</li>
        <li>Negative background or document verification</li>
        <li>Wilful damage to company property, data, or reputation</li>
        <li>Documented gross negligence after prior warnings</li>
        <li>Unauthorised financial dealings, conflict of interest, or breach of confidentiality</li>
        <li>Violation of any statute, regulation, or company policy</li>
        </ul>
        <p>Full &amp; Final Settlement (FNF) will be processed within 45 days of the last working day, subject to completion of exit formalities, return of company property, and a minimum of <strong>14 working days</strong> of service from the date of joining.</p>
    </div>

    <!-- VIII. POLICIES & COMPLIANCE -->
    <div class="ol-section"><span class="ol-section-num">VIII</span> Company Policies &amp; Statutory Compliance</div>
    <div class="ol-body">
        <p>By accepting this offer, you agree to abide by all company policies in force or as amended from time to time, including but not limited to:</p>
        <div class="law-badge">
        <span class="policy-tag">POSH Act 2013</span>
        <span class="policy-tag">IT Act 2000</span>
        <span class="policy-tag">DPDP Act 2023</span>
        <span class="policy-tag green">MP Shops &amp; Est. Act 1958</span>
        <span class="policy-tag green">EPF Act 1952</span>
        <span class="policy-tag green">Gratuity Act 1972</span>
        <span class="policy-tag">Confidentiality Policy</span>
        <span class="policy-tag">Travel &amp; Expense Policy</span>
        <span class="policy-tag">Code of Conduct</span>
        <span class="policy-tag">NDA</span>
        </div>
        <ul class="ol-list" style="margin-top:10px;">
        <li><strong>Background Verification:</strong> This offer is conditional upon satisfactory background verification including identity, address, prior employment, and academic credentials. Any misrepresentation will result in immediate termination.</li>
        <li><strong>Confidentiality &amp; NDA:</strong> You will be required to sign a Non-Disclosure Agreement (NDA) on your date of joining. All business information, client data, pricing, product details, and company strategies must be kept strictly confidential during and after employment.</li>
        <li><strong>POSH Policy:</strong> {{ getTenantName() }} has a zero-tolerance policy toward sexual harassment at the workplace. All complaints will be addressed through the Internal Complaints Committee (ICC) as mandated by the Sexual Harassment of Women at Workplace (Prevention, Prohibition &amp; Redressal) Act, 2013.</li>
        <li><strong>Intellectual Property:</strong> All work product, code, content, designs, or inventions created during the course of employment are the exclusive property of {{ getTenantName() }}.</li>
        <li><strong>Data Privacy:</strong> Employee data will be processed in accordance with the Digital Personal Data Protection Act, 2023 (DPDP Act).</li>
        </ul>
    </div>

    <!-- IX. JOINING FORMALITIES -->
    <div class="ol-section"><span class="ol-section-num">IX</span> Joining Formalities</div>
    <div class="ol-body">
        <p>Before or on your date of joining, you are required to submit the following documents to the HR department (originals for verification; self-attested copies for records):</p>
        <ul class="ol-list">
        <li>Aadhaar Card &amp; PAN Card (mandatory)</li>
        <li>Passport-size photographs (4 copies)</li>
        <li>Educational qualification certificates (all degrees)</li>
        <li>Previous employment offer letter(s) and relieving / experience letter(s), if applicable</li>
        <li>Last 3 months' salary slips from previous employer (if applicable)</li>
        <li>Cancelled cheque / bank passbook copy for salary account</li>
        <li>Address proof (Aadhaar / Voter ID / Utility Bill)</li>
        <li>Police verification certificate (if already obtained)</li>
        </ul>
        <p>Failure to submit required documents within <strong>15 working days</strong> of the date of joining may result in withholding of salary and may affect confirmation of employment.</p>
    </div>

    <!-- X. AGREEMENT & ACCEPTANCE -->
    <div class="ol-section"><span class="ol-section-num">X</span> Agreement &amp; Acceptance</div>
    <div class="ol-body">
        <p>This offer letter, together with the NDA and Employee Handbook (shared at the time of joining), constitutes the entire agreement between you and {{ getTenantName() }}. This letter supersedes all prior written or oral representations.</p>
        <ul class="ol-list">
        <li>Any modification to the terms of employment must be in writing and signed by both parties and an authorised officer of {{ getTenantName() }}.</li>
        <li>This agreement is governed exclusively by the <strong>laws of India</strong>. Any dispute shall be subject to the exclusive jurisdiction of courts in <strong>Indore, Madhya Pradesh</strong>.</li>
        <li>To accept this offer, please sign and return the duplicate copy by <strong id="letter-deadline">  {{ $employee->offer_deadline 
            ? \Carbon\Carbon::parse($employee->offer_deadline)->format('d F Y') 
            : '11/05/26' }}</strong>. This offer will lapse automatically thereafter.</li>
        </ul>
        <p style="margin-top:12px;">We look forward to your contribution and are excited to welcome you to the <strong >{{ getTenantName() }}</strong> family.</p>
    </div>


    <!-- SIGNATURES -->

    @if(!empty($isPdf))

        <table width="100%" cellspacing="0" cellpadding="0">
        <tr>

        <td width="50%" valign="top">

        <div style="margin-bottom:40px;">
        Sincerely,
        </div>

        <div style="border-top:1px solid #000;width:180px;"></div>

        <div style="margin-top:8px;font-weight:bold;">
        AUTHORISED SIGNATORY
        </div>

        <div>
        Founder &amp; Director, {{ $ownerName }}
        </div>

        </td>


        <td width="50%" valign="top">

        <div style="margin-bottom:40px;">
        &nbsp;
        </div>

        <div style="border-top:1px solid #000;width:180px;"></div>

        <div style="margin-top:8px;font-weight:bold;">
        HR MANAGER
        </div>

        <div>
        {{ getTenantName() }}
        </div>

        </td>

        </tr>
        </table>


    @else

     <!-- Browser wala existing design -->

        <!-- SIGNATURES -->
        <div class="ol-sig-area" style="page-break-inside: avoid; break-inside: avoid;">
            <div class="ol-sig-grid">
            <div class="ol-sig-box">
                <div style="margin-bottom:20px;">Sincerely,</div>
                <div class="ol-sig-line"></div>
                <div class="ol-sig-label">Authorised Signatory</div>
                <div class="ol-sig-name">Founder &amp; Director, {{ $ownerName }}</div>
            </div>
            <div class="ol-sig-box">
                <div style="margin-bottom:20px;"></div>
                <div class="ol-sig-line"></div>
                <div class="ol-sig-label">HR Manager</div>
                <div class="ol-sig-name" >{{ getTenantName() }}</div>
            </div>
            </div>
        </div>

    @endif

        <div class="acceptance-box" style="margin-top:24px; page-break-inside: avoid; break-inside: avoid;">
        <h4>Acceptance by Employee</h4>
        <p style="font-size:12.5px;margin-bottom:14px;color:#444;">I, <strong id="accept-name">{{ $employee->full_name}}</strong>, have read, understood, and accept all the terms and conditions of this offer letter. I confirm that all information provided during the selection process is true and accurate.</p>
        <div class="acc-field"><label>Signature</label><div class="acc-line"></div></div>
        <div class="acc-field"><label>Name</label><div class="acc-line">{{ $employee->full_name}}</div></div>
        <div class="acc-field"><label>Date</label><div class="acc-line"></div></div>
        <div class="acc-field"><label>Place</label><div class="acc-line">{{ $employee->current_address }},{{ $employee->current_city }}</div></div>
        </div>
    

    <div class="ol-footer" style="display:flex; align-items:center; justify-content:space-between;">
        <span >{{ getTenantName() }} · {{ $tenant->address ?? '' }}</span>
        <span><strong>{{ $tenant->email ?? ''}}  </strong> &nbsp; +91 {{ $tenant->phone ?? ''}}</span>
    </div>

    </div><!-- .ol-inner -->
    </div><!-- .offer-letter -->
    </div><!-- .page-wrap -->

    <script>
        
    // ════════════════════════════════════════════════════════
    // DEPARTMENT & DESIGNATION DATA
    // ════════════════════════════════════════════════════════
    const DEPTS = {
    sales: {
        name: 'Sales & Business Development',
        designations: [
        'Sales Executive',
        'Team Leader — Sales',
        'Territory Sales Manager (TSM)',
        'Area Sales Manager (ASM)',
        'Regional Sales Manager (RSM)',
        'National Sales Manager (NSM)',
        ],
        kras: {
        'Sales Executive': [
            'Generate leads and conduct daily field visits to prospective restaurant owners and businesses within the assigned territory.',
            'Achieve monthly sales targets for {{ getTenantName() }} subscriptions and onboarding as communicated by the reporting manager.',
            'Conduct product demonstrations and present {{ getTenantName() }}'s value proposition to potential clients.',
            'Maintain accurate and up-to-date records of all leads, visits, and conversions in the CRM / reporting system.',
            'Ensure smooth handover of new clients to the Operations / Onboarding team within stipulated timelines.',
            'Submit daily call reports and weekly activity summaries to the reporting manager.',
            'Collect feedback from the market and escalate competitor activity to the reporting manager.',
        ],
        'Team Leader — Sales': [
            'Lead, motivate, and manage a team of Sales Executives to meet and exceed monthly targets.',
            'Conduct daily morning briefings, set daily targets, and review EOD reports for team members.',
            'Achieve individual sales targets alongside managing team performance.',
            'Plan beat routes and territory coverage for the team on a weekly basis.',
            'Identify training needs and coach junior team members on sales techniques and product knowledge.',
            'Ensure all team members maintain accurate CRM data and submit timely reports.',
            'Escalate unresolved client issues and market feedback to the ASM / reporting manager.',
        ],
        'Territory Sales Manager (TSM)': [
            'Own and manage complete sales operations for the assigned territory, including lead generation, conversions, and retention.',
            'Build, manage, and expand a network of channel partners, sub-distributors, and direct clients in the territory.',
            'Achieve monthly, quarterly, and annual revenue targets as set by the Area Sales Manager.',
            'Lead and coach a team of Sales Executives and Team Leaders within the territory.',
            'Plan and execute local BTL marketing activities, demos, and events to drive brand awareness.',
            'Conduct regular client visits, review meetings, and ensure high customer satisfaction and retention.',
            'Submit weekly territory performance reports and provide market intelligence to senior management.',
            'Identify and onboard new restaurant partners and ensure timely onboarding in coordination with the Operations team.',
        ],
        'Area Sales Manager (ASM)': [
            'Own complete P&L responsibility for the assigned area, covering multiple territories and TSMs.',
            'Recruit, train, and manage a high-performing sales team across the area.',
            'Drive channel partner network expansion and ensure partner health across all territories.',
            'Set monthly and quarterly targets for TSMs and review performance against KPIs.',
            'Develop and execute area-level sales strategies aligned with national goals.',
            'Represent {{ getTenantName() }} in key client meetings, partner onboarding events, and stakeholder engagements.',
            'Provide weekly and monthly area performance reports, market analysis, and competitor landscape updates to the RSM / management.',
            'Ensure 100% compliance with company policies, reporting protocols, and documentation standards across the team.',
        ],
        'Regional Sales Manager (RSM)': [
            'Lead, manage, and grow sales operations across all areas within the assigned region.',
            'Own the regional revenue target and drive consistent achievement across all ASMs and teams.',
            'Design and implement regional go-to-market strategies in alignment with the national sales plan.',
            'Identify high-potential markets, var(--w)space opportunities, and new channel partner verticals.',
            'Build leadership capability within the regional team through structured coaching and mentoring.',
            'Monitor and review key metrics including revenue, market share, partner count, and retention.',
            'Represent the region in senior leadership reviews and provide strategic insights to management.',
            'Ensure adherence to company policies, legal compliance, and brand standards across all area teams.',
        ],
        'National Sales Manager (NSM)': [
            'Own and drive the national sales strategy, revenue targets, and channel development plan.',
            'Build and manage a national team of RSMs, ASMs, and field sales leaders across all regions.',
            'Develop and implement go-to-market plans for new geographies, verticals, and product lines.',
            'Drive strategic partnerships, large enterprise sales, and key account management at the national level.',
            'Report to the Founder / Board with monthly, quarterly, and annual performance reviews.',
            'Define sales processes, tools, CRM adoption, and reporting standards across the national team.',
            'Lead market expansion initiatives, competitive analysis, and pricing strategies.',
        ],
        },
    },

    digital: {
        name: 'Digital Marketing & Content',
        designations: [
        'Content Creator / Writer',
        'Social Media Executive',
        'Digital Marketing Executive',
        'Video Production Executive',
        'SEO / SEM Specialist',
        'Digital Marketing Manager',
        ],
        kras: {
        'Content Creator / Writer': [
            'Create high-quality written and visual content for {{ getTenantName() }}'s social media platforms, website, blog, and marketing materials.',
            'Write Hinglish and English copy for Instagram reels, Facebook posts, WhatsApp broadcasts, and ad creatives.',
            'Develop video scripts, reel ideas, and short-form content for product promotions and brand campaigns.',
            'Research industry trends, competitor content, and audience insights to craft engaging, platform-specific content.',
            'Coordinate with the design and marketing teams to ensure brand consistency across all content.',
            'Publish content as per the monthly content calendar and meet all deadlines.',
            'Track content performance metrics and share weekly reports with the marketing lead.',
        ],
        'Social Media Executive': [
            'Manage and grow {{ getTenantName() }}'s presence across Instagram, Facebook, LinkedIn, YouTube, and WhatsApp.',
            'Plan, schedule, and publish content as per the approved content calendar.',
            'Engage with followers, respond to DMs and comments, and build community around the brand.',
            'Monitor social media analytics and prepare weekly performance reports (reach, engagement, follower growth).',
            'Run and manage paid social media ad campaigns (Meta Ads Manager) and report on ROAS.',
            'Stay updated on social media trends, algorithm changes, and viral formats relevant to the brand.',
            'Coordinate with the content team for reels, stories, and campaign assets.',
        ],
        'Digital Marketing Executive': [
            'Plan and execute digital marketing campaigns across Google, Meta, and other platforms.',
            'Manage paid ad budgets, optimize campaigns for ROAS/CPA, and report weekly performance.',
            'Work on SEO improvements including on-page optimization, keyword research, and link-building.',
            'Coordinate email marketing and WhatsApp broadcast campaigns.',
            'Track website traffic, conversions, and user behaviour using Google Analytics.',
            'A/B test creatives, landing pages, and ad copies to improve performance.',
            'Prepare monthly digital marketing reports with insights and recommendations.',
        ],
        'Video Production Executive': [
            'Shoot, edit, and produce high-quality video content for Instagram Reels, YouTube, and ads.',
            'Manage the full video production cycle — scripting, shooting, editing, sound, and final delivery.',
            'Operate camera equipment, lighting, and audio tools for location and studio shoots.',
            'Create motion graphics, captions, and branded templates for video content.',
            'Ensure all video output meets platform-specific specs and brand guidelines.',
            'Coordinate shoots with the sales and marketing teams for product demos and testimonials.',
            'Maintain a library of all video assets and ensure organized storage.',
        ],
        'SEO / SEM Specialist': [
            'Own and execute the SEO and SEM strategy for {{ getTenantName() }}'s web properties.',
            'Conduct keyword research, competitor analysis, and technical SEO audits.',
            'Optimize website content, meta tags, internal links, and page speed.',
            'Manage Google Ads campaigns including Search, Display, and Shopping.',
            'Build and execute a backlink acquisition strategy through outreach and partnerships.',
            'Monitor rankings, organic traffic, and keyword performance using SEMrush / Ahrefs / Google Search Console.',
            'Provide monthly SEO reports and recommendations to the marketing manager.',
        ],
        'Digital Marketing Manager': [
            'Lead the entire digital marketing function including content, social, paid, SEO, and email.',
            'Set strategy, KPIs, and quarterly OKRs for the digital marketing team.',
            'Manage ad budgets across channels and ensure cost-effective customer acquisition.',
            'Oversee brand identity, tone of voice, and visual consistency across all digital touchpoints.',
            'Collaborate with the product and sales teams on campaign planning and lead generation.',
            'Build and mentor a team of content creators, social media executives, and ad specialists.',
            'Report directly to the Founder on marketing performance, brand metrics, and growth strategy.',
        ],
        },
    },

    tech: {
        name: 'Technology & Product',
        designations: [
        'Software Developer (Backend)',
        'Software Developer (Frontend)',
        'Full Stack Developer',
        'Mobile App Developer',
        'QA / Testing Engineer',
        'Product Manager',
        'UI / UX Designer',
        'DevOps / System Administrator',
        ],
        kras: {
        'Software Developer (Backend)': [
            'Design, develop, and maintain scalable backend APIs and services using PHP / Laravel (or assigned stack).',
            'Write clean, testable, and well-documented code following company coding standards.',
            'Collaborate with the product and frontend teams to define API contracts and system design.',
            'Perform code reviews and provide constructive technical feedback to peers.',
            'Identify, debug, and resolve production issues with high priority and efficiency.',
            'Contribute to sprint planning, estimation, and retrospectives in an Agile environment.',
            'Ensure all backend systems meet performance, security, and scalability standards.',
        ],
        'Software Developer (Frontend)': [
            'Build responsive, pixel-perfect UI components using the assigned frontend framework (React / Vue / HTML-CSS-JS).',
            'Implement designs from Figma / XD mockups with high accuracy and cross-browser compatibility.',
            'Optimize frontend performance including load times, caching, and rendering efficiency.',
            'Integrate frontend components with backend APIs and handle state management.',
            'Write unit and integration tests for UI components.',
            'Collaborate with designers and backend developers in Agile sprints.',
            'Maintain and document the component library and front-end codebase.',
        ],
        'Full Stack Developer': [
            'Develop and maintain end-to-end features spanning both frontend and backend systems.',
            'Architect scalable solutions and contribute to technical decision-making for new features.',
            'Write and review code for both frontend (React/Vue) and backend (Laravel/Node) layers.',
            'Own feature development from design review to deployment and post-launch monitoring.',
            'Debug and resolve production issues across the full stack.',
            'Collaborate with the product manager and design team on solution design.',
            'Document technical specifications and maintain the engineering wiki.',
        ],
        'Mobile App Developer': [
            'Develop, maintain, and enhance {{ getTenantName() }}'s mobile applications for iOS and/or Android.',
            'Build features aligned with the product roadmap using Flutter / React Native / native development.',
            'Ensure app performance, stability, and compatibility across device models and OS versions.',
            'Integrate mobile apps with backend APIs, push notification services, and third-party SDKs.',
            'Publish app updates to the Play Store / App Store and manage release cycles.',
            'Fix bugs, crashes, and performance issues reported via crash reporting tools.',
            'Participate in code reviews and contribute to mobile engineering best practices.',
        ],
        'QA / Testing Engineer': [
            'Design, write, and execute manual and automated test cases for all product features.',
            'Identify, document, and track bugs using the company's project management tools.',
            'Perform regression testing, smoke testing, and UAT for every release cycle.',
            'Set up and maintain automated test scripts using Selenium / Cypress / or assigned tool.',
            'Collaborate with developers to ensure bugs are fixed and verified before release.',
            'Define and enforce QA standards, test plans, and release checklists.',
            'Report testing progress and quality metrics to the engineering manager.',
        ],
        'Product Manager': [
            'Own and maintain the product roadmap for {{ getTenantName() }}'s core platform and features.',
            'Conduct market research, competitive analysis, and user interviews to identify product opportunities.',
            'Define product requirements through detailed PRDs and user stories.',
            'Work closely with engineering, design, sales, and operations to prioritize and ship features.',
            'Run sprint planning, backlog grooming, and product review meetings.',
            'Define and track product KPIs including activation, retention, and NPS.',
            'Communicate product updates to internal stakeholders and external partners.',
            'Translate customer feedback and sales intelligence into actionable product improvements.',
        ],
        'UI / UX Designer': [
            'Create wireframes, prototypes, and high-fidelity designs for web and mobile platforms.',
            'Conduct user research, usability testing, and design audits to improve the product experience.',
            'Maintain and evolve the {{ getTenantName() }} design system including components, typography, and colour.',
            'Collaborate with product managers and developers to ensure accurate implementation of designs.',
            'Design marketing materials including social media creatives, banners, and landing pages.',
            'Ensure all designs are accessible, responsive, and aligned with brand guidelines.',
            'Deliver design assets in formats ready for developer handoff via Figma.',
        ],
        'DevOps / System Administrator': [
            'Manage and maintain cloud infrastructure (AWS / GCP / DigitalOcean) including servers, databases, and CDN.',
            'Set up and maintain CI/CD pipelines for continuous integration and deployment.',
            'Monitor system uptime, performance, and security; respond to incidents with minimal downtime.',
            'Manage SSL certificates, DNS configurations, domain renewals, and security patches.',
            'Automate infrastructure provisioning, scaling, and backup processes.',
            'Enforce security best practices including access control, firewall rules, and vulnerability scanning.',
            'Document all infrastructure architecture and maintain runbooks for common operations.',
        ],
        },
    },

    ops: {
        name: 'Operations',
        designations: [
        'Operations Executive',
        'Client Onboarding Executive',
        'Customer Relationship Executive',
        'Operations Manager',
        ],
        kras: {
        'Operations Executive': [
            'Manage day-to-day operational tasks including coordination with sales, technology, and support teams.',
            'Maintain and update MIS reports, dashboards, and trackers on a daily/weekly basis.',
            'Process client onboarding requests, coordinate data setup, and ensure go-live within agreed timelines.',
            'Follow up with internal teams and clients to resolve pending items and ensure SLA compliance.',
            'Prepare daily, weekly, and monthly operational reports for management review.',
            'Identify bottlenecks in operational workflows and suggest process improvements.',
            'Support ad-hoc projects and cross-functional tasks as assigned by the Operations Manager.',
        ],
        'Client Onboarding Executive': [
            'Own the end-to-end onboarding process for new restaurant clients on the {{ getTenantName() }} platform.',
            'Coordinate with clients to collect menu data, branding assets, and operational details for platform setup.',
            'Configure client accounts on the {{ getTenantName() }} admin panel and conduct initial training sessions.',
            'Ensure clients are live on the platform within the agreed onboarding timeline (SLA).',
            'Provide first-week handholding support and resolve setup-related queries.',
            'Maintain onboarding tracker and update status daily in the CRM / MIS system.',
            'Collaborate with the sales and tech teams to resolve client-specific technical requirements.',
            'Collect client feedback post-onboarding and report patterns to the product team.',
        ],
        'Customer Relationship Executive': [
            'Serve as the primary point of contact for assigned restaurant clients after onboarding.',
            'Conduct regular check-ins, QBRs (quarterly business reviews), and satisfaction calls.',
            'Proactively identify clients at risk of churn and escalate to the manager with an action plan.',
            'Handle client complaints and requests, ensuring resolution within defined SLA timelines.',
            'Drive client adoption of new features, upgrades, and platform capabilities.',
            'Maintain accurate client account records in the CRM system.',
            'Gather testimonials, case studies, and referrals from happy clients.',
            'Report monthly client health scores, retention metrics, and at-risk accounts to the Operations Manager.',
        ],
        'Operations Manager': [
            'Own end-to-end operations for client onboarding, account management, and support functions.',
            'Lead and manage the operations team to ensure delivery against SLAs and OKRs.',
            'Design and implement scalable operational processes, SOPs, and quality standards.',
            'Monitor key operational metrics including TAT, SLA compliance, client satisfaction, and churn.',
            'Collaborate with product, sales, and tech teams to align on roadmap priorities and client needs.',
            'Prepare monthly operations performance reports for leadership review.',
            'Manage vendor relationships, tool subscriptions, and third-party service providers.',
            'Drive process automation and efficiency improvement initiatives across the operations function.',
        ],
        },
    },

    hr: {
        name: 'Human Resources',
        designations: [
        'HR Executive',
        'Recruitment Executive',
        'HR Manager',
        ],
        kras: {
        'HR Executive': [
            'Manage end-to-end employee onboarding including joining formalities, document collection, and system setup.',
            'Maintain accurate and up-to-date employee records including personal information, salary data, and attendance.',
            'Coordinate monthly payroll processing in collaboration with finance, including salary calculation, LOP computation, and payslip generation.',
            'Administer leave management including leave applications, approval tracking, and balance maintenance.',
            'Support recruitment activities including posting job descriptions, scheduling interviews, and coordinating offer letters.',
            'Ensure statutory compliance including EPF, ESI, PT, and other applicable regulations.',
            'Handle employee queries related to HR policies, leaves, salary, and documentation.',
            'Maintain confidentiality of all employee data and adhere to the DPDP Act, 2023.',
            'Prepare monthly HR MIS reports including headcount, attrition, and compliance status.',
        ],
        'Recruitment Executive': [
            'Manage the full recruitment lifecycle from job posting to offer rollout for all open positions.',
            'Source candidates through job portals (Naukri, LinkedIn, Indeed), social media, referrals, and walk-ins.',
            'Screen applications, conduct initial HR rounds, and coordinate technical / functional interviews.',
            'Maintain a candidate database and track all applications through the ATS / recruitment tracker.',
            'Coordinate with hiring managers to define job requirements and evaluation criteria.',
            'Manage offer negotiations, issue offer letters, and ensure smooth pre-joining communication.',
            'Track recruitment metrics including TAT, source effectiveness, offer acceptance rate, and cost per hire.',
            'Build talent pipelines for frequently hired roles and maintain relationships with placement consultants.',
        ],
        'HR Manager': [
            'Lead and manage all HR functions including recruitment, onboarding, payroll, compliance, and employee relations.',
            'Design and implement HR policies, processes, and the employee handbook in line with Indian labour law.',
            'Own the monthly payroll process — ensure accuracy of salary calculations, LOP, and statutory deductions.',
            'Ensure 100% completion of joining formalities and document collection for all employees including remote staff.',
            'Manage performance appraisal cycles, increment processing, and confirmation of probationary employees.',
            'Handle employee grievances, disciplinary actions, and conduct formal proceedings in accordance with company policy and applicable law.',
            'Ensure statutory compliance under EPF, ESI, Shops & Establishments Act, Maternity Benefit Act, POSH Act, and other applicable regulations.',
            'Build and maintain an accurate employee master database and HR MIS dashboard.',
            'Report to the Founder / management on HR metrics including headcount, attrition, payroll cost, and compliance status.',
        ],
        },
    },

    finance: {
        name: 'Finance & Accounts',
        designations: [
        'Accounts Executive',
        'Finance Executive',
        'Finance Manager',
        ],
        kras: {
        'Accounts Executive': [
            'Process and record day-to-day financial transactions including invoices, receipts, and payments.',
            'Maintain books of accounts using the assigned accounting software (Tally / Zoho Books / QuickBooks).',
            'Perform bank reconciliations, creditor / debtor reconciliations on a weekly basis.',
            'Process vendor payments, employee reimbursements, and travel claims within defined timelines.',
            'Assist with GST data preparation, filing support, and TDS compliance.',
            'Generate monthly account statements, outstanding reports, and MIS for the Finance Manager.',
            'Maintain filing systems for all financial documents, vouchers, and contracts.',
            'Support the Finance Manager during month-end close, audits, and financial reviews.',
        ],
        'Finance Executive': [
            'Manage accounts payable and receivable, including invoice processing and collections.',
            'Prepare and file GST returns (GSTR-1, GSTR-3B) and assist with TDS / TCS compliance.',
            'Prepare monthly P&L, balance sheet, and cash flow statements.',
            'Support payroll processing coordination with HR and ensure accurate salary disbursements.',
            'Assist in audit preparation, provide documentation, and respond to auditor queries.',
            'Monitor company expenses against budget and flag variances to the Finance Manager.',
            'Maintain and reconcile all bank accounts and investment records.',
            'Prepare MIS reports and financial dashboards for management review.',
        ],
        'Finance Manager': [
            'Own the complete finance function including accounting, compliance, payroll, and financial reporting.',
            'Prepare monthly, quarterly, and annual financial statements (P&L, Balance Sheet, Cash Flow).',
            'Manage GST, TDS, Professional Tax, and other statutory compliances ensuring timely filing.',
            'Develop and maintain the annual budget, monitor actuals vs. plan, and report variances.',
            'Lead statutory audit, internal audit, and due diligence processes.',
            'Manage banking relationships, working capital, and treasury operations.',
            'Provide financial insights, cost analysis, and investment recommendations to the Founder.',
            'Build and manage the finance team, ensure accurate books of accounts, and maintain audit readiness.',
            'Implement financial controls, approval workflows, and expense policies across the organisation.',
        ],
        },
    },

    admin: {
        name: 'Admin / Office',
        designations: [
        'Office Assistant',
        'Admin Executive',
        'Office Manager',
        ],
        kras: {
        'Office Assistant': [
            'Manage day-to-day office administrative tasks including reception, courier, and housekeeping coordination.',
            'Maintain office supplies inventory and coordinate timely procurement.',
            'Assist with travel bookings, hotel arrangements, and logistics for company employees.',
            'Manage incoming and outgoing correspondence, emails, and physical mail.',
            'Coordinate with vendors, maintenance staff, and service providers.',
            'Assist the HR and management teams with documentation, filing, and administrative support.',
            'Ensure the office premises are clean, organized, and well-maintained at all times.',
        ],
        'Admin Executive': [
            'Manage all office administration activities including facilities, vendor management, and procurement.',
            'Maintain contracts and agreements with office vendors, landlords, and service providers.',
            'Manage company assets including laptops, phones, and office equipment — maintain asset register.',
            'Coordinate travel logistics, hotel bookings, and reimbursement processing for employees.',
            'Assist management in scheduling, meeting coordination, and minute-taking.',
            'Maintain compliance documentation, business registrations, and government filings.',
            'Support HR with document management, filing, and onboarding logistics.',
            'Prepare monthly administrative expense reports and track budget.',
        ],
        'Office Manager': [
            'Oversee all administrative and facility management functions of the {{ getTenantName() }} office.',
            'Manage vendor contracts, lease agreements, AMCs, and service provider relationships.',
            'Plan and manage the administrative budget; track and report monthly expenses.',
            'Supervise admin staff and ensure high standards of office operations and cleanliness.',
            'Coordinate with IT, HR, and finance teams on cross-functional administrative matters.',
            'Manage compliance with local authorities, municipal regulations, and office licences.',
            'Organize company events, offsites, team activities, and internal communications.',
            'Ensure the security, safety, and smooth functioning of office premises at all times.',
        ],
        },
    },
    };

    // ════════════════════════════════════════════════════════
    // GENERATE / UPDATE LETTER
    // ════════════════════════════════════════════════════════
    /*function populateDesignations() {
    const dept = document.getElementById('sel-dept').value;
    const desgSel = document.getElementById('sel-desg');
    desgSel.innerHTML = '';
    DEPTS[dept].designations.forEach(d => {
        const opt = document.createElement('option');
        opt.value = d; opt.textContent = d;
        desgSel.appendChild(opt);
    });
    }*/

    function formatOfferDeadline(dateValue) {
    if (!dateValue) return '_______________________'; // blank if no date

    const d = new Date(dateValue);
    return d.toLocaleDateString('en-IN', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
    }

    function populateDesignations() {
    const dept = document.getElementById('sel-dept').value;
    const desgSel = document.getElementById('sel-desg');

    const currentDesg = "{{ $employee->position ?? '------------------'}}"; // Blade value

    desgSel.innerHTML = '';

    DEPTS[dept].designations.forEach(d => {
        const opt = document.createElement('option');
        opt.value = d;
        opt.textContent = d;

        //  Auto select employee designation
        if (d === currentDesg) {
        opt.selected = true;
        }

        desgSel.appendChild(opt);
    });
    }

    function updateLetter() {
    const dept   = document.getElementById('sel-dept').value;
    const desg   = document.getElementById('sel-desg').value;
    const name   = document.getElementById('inp-name').value.trim();
    const loc    = document.getElementById('inp-loc').value.trim();
    const ddl    = document.getElementById('inp-deadline').value;

    const deptObj  = DEPTS[dept];
    const kras     = deptObj.kras[desg] || [];
    const fname    = name ? name.split(' ')[0] : '__________________';
    // const dispName = name || '__________________';
    // const dispLoc  = loc  || '__________________';

    // Format deadline
    // let ddlStr = '_______________________';
    // if(ddl) {
    //     const d = new Date(ddl);
    //     ddlStr = d.toLocaleDateString('en-IN', {day:'numeric', month:'long', year:'numeric'});
    // }

    // ✔ Sahi Code
const dispName = name || '__________________';
const dispLoc  = loc  || '__________________';

// Format deadline
// const ddlStr = formatOfferDeadline(ddl);

    const ddlStr = formatOfferDeadline(ddl);

    // Update fields
    set('letter-name',      dispName);
    set('letter-loc',       dispLoc);
    set('letter-firstname', fname);
    set('letter-desg',      desg || '__________________');
    set('letter-desg2',     desg || '__________________');
    set('letter-desg3',     desg || '__________________');
    set('letter-dept-name', deptObj.name);
    set('letter-deadline',  ddlStr);
    set('accept-name',      dispName);

    // KRAs
    const kraUl = document.getElementById('letter-kras');
    kraUl.innerHTML = kras.map(k => `<li>${k}</li>`).join('');

    // Style blank/filled
    ['letter-name','letter-loc','accept-name'].forEach(id => {
        const el = document.getElementById(id);
        if(el) {
        if(id === 'letter-name' && name) el.style.fontWeight = '700';
        }
    });
    }




    function set(id, val) {
    const el = document.getElementById(id);
    if(el) el.textContent = val;
    }

    // ── INIT ──
    populateDesignations();
    updateLetter();

    // When dept changes, repopulate designations then update
    document.getElementById('sel-dept').addEventListener('change', function() {
    populateDesignations();
    updateLetter();
    });
    document.getElementById('sel-desg').addEventListener('change', updateLetter);
    </script>

    <script>
    function saveDeadline(value) {
    fetch("{{ route('admin.employees.saveDeadline', $employee->id) }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                offer_deadline: value
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                updateDeadlineView(value);
    
            }
        });
    }


    function updateDeadlineView(value){
        let ddlStr = '_______________________';

        if(value){
            const d = new Date(value);
            ddlStr = d.toLocaleDateString('en-IN', {
                day:'numeric',
                month:'long',
                year:'numeric'
            });
        }
        document.getElementById('letter-deadline').textContent = ddlStr;

    }

    </script>


    </body>
    </html>
 @endif