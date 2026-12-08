<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experience Certificate - {{ $employee->full_name ?? $employee->name ?? ' Employee Name' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@700;800&family=DM+Mono:wght@500;600&display=swap" rel="stylesheet">

    <!-- html2pdf.js for high-res PDF Download -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    @php
        // -------------------------------------------------------------
        // TOP PHP DYNAMIC / FALLBACK VARIABLES
        // (Bad me aap inko controller se dynamic pass kar sakte hain)
        // -------------------------------------------------------------
        $emp = $employee ?? null;

        // Tenant / Company Details
        $tenantId = function_exists('getTenantId') ? getTenantId() : null;
        $tenantObj = function_exists('getTenantDetails') ? getTenantDetails() : null;
        if (!$tenantObj && $tenantId && class_exists('\App\Models\Tenant')) {
            $tenantObj = \App\Models\Tenant::find($tenantId);
        }

        $companyName    = isset($companyName) ? $companyName : ($tenantObj->name ?? 'Chalo Online Test');
        $companyAddress = isset($companyAddress) ? $companyAddress : ($tenantObj->address ?? '83A Narendra Tiwari Marg, Sudama Nagar, Indore');
        $companyEmail   = isset($companyEmail) ? $companyEmail : ($tenantObj->email ?? 'support@chaloonline.in');
        $companyPhone   = isset($companyPhone) ? $companyPhone : ($tenantObj->phone ?? '+91 8888888888');
        
        $companyLogo = isset($companyLogo) ? $companyLogo : null;
        if (!$companyLogo && !empty($tenantObj->logo) && class_exists('\Storage')) {
            $companyLogo = \Storage::disk('s3')->url($tenantObj->logo);
        }

        // Employee Details
        $employeeName = isset($employeeName) ? $employeeName : ($emp->full_name ?? $emp->name ?? 'Employee name');
        $employeeCode = isset($employeeCode) ? $employeeCode : ($emp->employee_code ?? $emp->employee_id ?? 'CHAL00000');
        $designation  = isset($designation) ? $designation : ($emp->position ?? $emp->designation ?? 'Junior Developer');
        $department   = isset($department) ? $department : ($emp->department ?? 'Information Technology');
        $location     = isset($location) ? $location : (($emp->current_city ?? 'Indore') . ', ' . ($emp->current_state ?? 'MP'));
        
        // Dates & Tenure
        $dojRaw       = $emp->date_of_joining ?? '2024-02-02';
        $lastDayRaw   = $emp->last_working_day ?? $emp->emp_end_date ?? date('Y-m-d');
        
        $dateOfJoining      = \Carbon\Carbon::parse($dojRaw)->format('d F Y');
        $dateOfJoiningShort = \Carbon\Carbon::parse($dojRaw)->format('d M Y');
        $lastWorkingDay     = \Carbon\Carbon::parse($lastDayRaw)->format('d F Y');
        $lastWorkingDayShort = \Carbon\Carbon::parse($lastDayRaw)->format('d M Y');
        
        // Tenure Calculation
        $startDate  = \Carbon\Carbon::parse($dojRaw);
        $endDate    = \Carbon\Carbon::parse($lastDayRaw);
        $diffYears  = $startDate->diffInYears($endDate);
        $diffMonths = $startDate->copy()->addYears($diffYears)->diffInMonths($endDate);
        
        $tenure = '';
        if ($diffYears > 0) {
            $tenure .= $diffYears . ' ' . ($diffYears == 1 ? 'Year' : 'Years');
        }
        if ($diffMonths > 0) {
            $tenure .= ($tenure ? ' ' : '') . $diffMonths . ' ' . ($diffMonths == 1 ? 'Month' : 'Months');
        }
        if (empty($tenure)) {
            $tenure = 'Under 1 Month';
        }

        // Reference & Issue Info
        $refNo     = isset($refNo) ? $refNo : ('COT/EXP/' . ($employeeCode ?: '0001') . '/' . date('Y'));
        $issueDate = isset($issueDate) ? $issueDate : date('d F Y');
        $monthYear = isset($monthYear) ? $monthYear : date('F Y');

        // Signatories
        $employeeSignName = isset($employeeSignName) ? $employeeSignName : $employeeName;
        $hrManagerName    = isset($hrManagerName) ? $hrManagerName : 'Amit Kumar Pandey';
        $hrManagerTitle   = isset($hrManagerTitle) ? $hrManagerTitle : 'HR Manager';
        $hrCompanyLabel   = isset($hrCompanyLabel) ? $hrCompanyLabel : $companyName;
        $authorizedName   = isset($authorizedName) ? $authorizedName : 'Founder & Director';
        $authorizedTitle  = isset($authorizedTitle) ? $authorizedTitle : 'Authorized Signatory';
    @endphp

    <style>
        :root {
            --y: #F5C400;
            --yd: #C49A00;
            --yl: #FFF8D6;
            --k: #0A0A0A;
            --k2: #141414;
            --w: #FFFFFF;
            --g1: #F5F4F0;
            --g2: #E8E6DF;
            --text: #1A1A1A;
            --muted: #7A7672;
            --border: #E0DDD5;
            --green: #1A9E5C;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', Arial, sans-serif;
            background: #2b2d30;
            color: var(--text);
            line-height: 1.45;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* ── PAGE CONTAINER (A4 Fit) ── */
        .page-container {
            width: 800px;
            max-width: 800px;
            margin: 25px auto 40px auto;
        }

        /* ── THE EXPERIENCE CERTIFICATE CARD ── */
        .cert-card {
            background: #FFFFFF;
            width: 800px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.4);
            border-radius: 4px;
            overflow: hidden;
            margin: 0 auto;
            position: relative;
        }

        /* Table Resets for Rock-Solid Multi-Column Layout */
        table.layout-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.layout-table td {
            vertical-align: top;
        }

        /* ── 1. HEADER (Dark theme) ── */
        .cert-header-table {
            background: #111111;
            padding: 20px 28px;
            width: 100%;
            border-collapse: collapse;
        }

        .cert-header-table td {
            vertical-align: middle;
        }

        .cert-company-name {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--y);
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .cert-company-name img {
            max-height: 36px;
            width: auto;
            display: block;
            margin-bottom: 4px;
        }

        .cert-company-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
            line-height: 1.4;
        }

        .cert-badge-label {
            background: var(--y);
            color: #0A0A0A;
            font-family: 'Syne', sans-serif;
            font-size: 12px;
            font-weight: 800;
            padding: 5px 16px;
            border-radius: 20px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            display: inline-block;
        }

        .cert-period {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
            margin-top: 6px;
        }

        .cert-confidential {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.35);
            margin-top: 2px;
        }

        /* ── 2. EMPLOYEE INFO BAR (4 Columns with Yellow Bottom Border) ── */
        .cert-emp-table {
            width: 100%;
            background: #F5F4F0;
            border-collapse: collapse;
            border-bottom: 3px solid var(--y);
            table-layout: fixed;
        }

        .cert-emp-table td {
            width: 25%;
            padding: 10px 18px;
            vertical-align: top;
            box-sizing: border-box;
        }

        .cert-emp-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #7A7672;
            margin-bottom: 2px;
        }

        .cert-emp-val {
            font-size: 12.5px;
            font-weight: 700;
            color: #0A0A0A;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ── 3. METRICS HIGHLIGHT ROW (4 Stats Box) ── */
        .cert-metrics-box {
            margin: 16px 28px 0 28px;
            background: #F5F4F0;
            border-radius: 6px;
            padding: 8px 10px;
        }

        .cert-metrics-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .cert-metrics-table td {
            width: 25%;
            text-align: center;
            vertical-align: middle;
            border-right: 1px solid #E2E0D8;
            padding: 4px 6px;
        }

        .cert-metrics-table td:last-child {
            border-right: none;
        }

        .cert-metric-label {
            font-size: 8.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #7A7672;
            margin-bottom: 2px;
        }

        .cert-metric-val {
            font-family: 'DM Mono', monospace;
            font-size: 13.5px;
            font-weight: 600;
            color: #0A0A0A;
        }

        /* ── 4. CERTIFICATE MAIN BODY ── */
        .cert-body {
            padding: 18px 28px 12px 28px;
        }

        .cert-salutation-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1.5px solid #E8E6DF;
            margin-bottom: 14px;
            padding-bottom: 8px;
        }

        .cert-salutation {
            font-family: 'Syne', sans-serif;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #0A0A0A;
            padding-bottom: 6px;
        }

        .cert-salutation span {
            display: inline-block;
            width: 4px;
            height: 13px;
            background: var(--y);
            margin-right: 6px;
            vertical-align: middle;
        }

        .cert-ref-no {
            font-size: 11px;
            color: var(--muted);
            font-family: 'DM Mono', monospace;
            text-align: right;
            padding-bottom: 6px;
        }

        .cert-content-text {
            font-size: 12.5px;
            line-height: 1.65;
            color: #2b2b2b;
            text-align: justify;
            margin-bottom: 12px;
        }

        .cert-highlight {
            font-weight: 700;
            color: #0A0A0A;
        }

        .cert-key-box {
            background: #FAFAFA;
            border-left: 3px solid var(--y);
            border-radius: 0 4px 4px 0;
            padding: 8px 14px;
            margin: 10px 0 12px 0;
            font-size: 12px;
            color: #444;
            line-height: 1.5;
        }

        /* ── 5. TAGS ── */
        .cert-tags-row {
            padding: 0 28px 8px 28px;
        }

        .badge-pill {
            display: inline-block;
            font-size: 9px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-right: 6px;
        }

        .badge-success {
            background: #E8F5E9;
            color: #1A9E5C;
            border: 1px solid #b8ebd2;
        }

        .badge-blue {
            background: #EBF0FF;
            color: #2B5CE6;
            border: 1px solid #c5d5fc;
        }

        .badge-warning {
            background: #FFF8D6;
            color: #C49A00;
            border: 1px solid #ffe082;
        }

        /* ── 6. FOOTER & 3-COLUMN SIGNATURES (Rock-solid table) ── */
        .cert-footer {
            padding: 8px 28px 18px 28px;
            border-top: 1px solid #E8E6DF;
            margin-top: 4px;
        }

        .cert-notice {
            font-size: 9.5px;
            color: #7A7672;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .cert-sig-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .cert-sig-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: bottom;
            padding: 0 10px;
        }

        .cert-sig-line {
            border-top: 1.5px solid #111;
            width: 75%;
            margin: 28px auto 6px auto;
        }

        .cert-sig-label {
            font-size: 9.5px;
            color: #0A0A0A;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .cert-sig-sub {
            font-size: 9.5px;
            color: #7A7672;
            margin-top: 2px;
        }

        /* ── 7. BOTTOM WATERMARK STRIP ── */
        .cert-watermark {
            text-align: center;
            padding: 8px;
            font-size: 9px;
            color: #999;
            background: #fafafa;
            border-top: 1px solid #eee;
            font-style: italic;
        }

        /* ── PRINT & PDF STYLES ── */
        @media print {
            body {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .preview-toolbar {
                display: none !important;
            }

            .page-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .cert-card {
                width: 100% !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
            }

            .cert-header-table {
                background: #111111 !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .cert-badge-label {
                background: #F5C400 !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .cert-emp-table {
                background: #F5F4F0 !important;
                border-bottom: 3px solid #F5C400 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .cert-metrics-box {
                background: #F5F4F0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .badge-pill {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .cert-watermark {
                background: #fafafa !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

    <!-- ── PAGE WRAPPER ── -->
    <div class="page-container">
        
        <!-- THE CERTIFICATE DOCUMENT (A4 Single Page Fit) -->
        <div class="cert-card" id="certificate-document">

            <!-- 1. LETTERHEAD HEADER (Dark Table Layout) -->
            <table class="cert-header-table">
                <tr>
                    <td style="width: 60%; text-align: left;">
                        @if(!empty($companyLogo))
                            <img src="{{ $companyLogo }}" alt="{{ $companyName }} Logo" style="max-height: 36px; margin-bottom: 4px;">
                        @else
                            <div class="cert-company-name">{{ $companyName }}</div>
                        @endif
                        <div class="cert-company-sub">{{ $companyAddress }}</div>
                        <div class="cert-company-sub">Email: {{ $companyEmail }} | Phone: {{ $companyPhone }}</div>
                    </td>
                    <td style="width: 40%; text-align: right;">
                        <div class="cert-badge-label">EXPERIENCE CERTIFICATE</div>
                        <div class="cert-period">Date: {{ $issueDate }}</div>
                        <div class="cert-confidential">Confidential — Official Record</div>
                    </td>
                </tr>
            </table>

            <!-- 2. EMPLOYEE INFO BAR (4 Columns Table with Yellow Border) -->
            <table class="cert-emp-table">
                <tr>
                    <td>
                        <div class="cert-emp-label">Employee Name</div>
                        <div class="cert-emp-val">{{ $employeeName }}</div>
                    </td>
                    <td>
                        <div class="cert-emp-label">Employee ID</div>
                        <div class="cert-emp-val">{{ $employeeCode }}</div>
                    </td>
                    <td>
                        <div class="cert-emp-label">Designation</div>
                        <div class="cert-emp-val">{{ $designation }}</div>
                    </td>
                    <td>
                        <div class="cert-emp-label">Department</div>
                        <div class="cert-emp-val">{{ $department }}</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="cert-emp-label">Date of Joining</div>
                        <div class="cert-emp-val">{{ $dateOfJoining }}</div>
                    </td>
                    <td>
                        <div class="cert-emp-label">Relieving Date</div>
                        <div class="cert-emp-val">{{ $lastWorkingDay }}</div>
                    </td>
                    <td>
                        <div class="cert-emp-label">Total Tenure</div>
                        <div class="cert-emp-val">{{ $tenure }}</div>
                    </td>
                    <td>
                        <div class="cert-emp-label">Work Location</div>
                        <div class="cert-emp-val">{{ $location }}</div>
                    </td>
                </tr>
            </table>

            <!-- 3. SUMMARY STATS ROW (4 Columns Horizontal Stat Box) -->
            <div class="cert-metrics-box">
                <table class="cert-metrics-table">
                    <tr>
                        <td>
                            <div class="cert-metric-label">Tenure Served</div>
                            <div class="cert-metric-val">{{ $tenure }}</div>
                        </td>
                        <td>
                            <div class="cert-metric-label">Joined On</div>
                            <div class="cert-metric-val">{{ $dateOfJoiningShort }}</div>
                        </td>
                        <td>
                            <div class="cert-metric-label">Relieved On</div>
                            <div class="cert-metric-val">{{ $lastWorkingDayShort }}</div>
                        </td>
                        <td>
                            <div class="cert-metric-label">Exit Status</div>
                            <div class="cert-metric-val" style="color: var(--green);">CLEARED</div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- 4. CERTIFICATE BODY -->
            <div class="cert-body">
                
                <!-- Salutation & Ref No Table -->
                <table class="cert-salutation-table">
                    <tr>
                        <td class="cert-salutation">
                            <span></span>TO WHOMSOEVER IT MAY CONCERN
                        </td>
                        <td class="cert-ref-no">
                            Ref: {{ $refNo }}
                        </td>
                    </tr>
                </table>

                <!-- Paragraph 1 -->
                <p class="cert-content-text">
                    This is to formally certify that <span class="cert-highlight">{{ $employeeName }}</span> 
                    (Employee ID: <span class="cert-highlight">{{ $employeeCode }}</span>) was employed with 
                    <span class="cert-highlight">{{ $companyName }}</span> from 
                    <span class="cert-highlight">{{ $dateOfJoining }}</span> to 
                    <span class="cert-highlight">{{ $lastWorkingDay }}</span>.
                </p>

                <!-- Paragraph 2 -->
                <p class="cert-content-text">
                    During their tenure of <span class="cert-highlight">{{ $tenure }}</span> with the organization, they served in the capacity of 
                    <span class="cert-highlight">{{ $designation }}</span> within the 
                    <span class="cert-highlight">{{ $department }}</span> department. In this role, they took active responsibility for their assignments and consistently demonstrated strong technical competence, diligence, and devotion towards company goals.
                </p>

                <!-- Paragraph 3 -->
                <p class="cert-content-text">
                    Throughout the course of their service, we found them to be sincere, industrious, disciplined, and proactive. Their character, conduct, and interpersonal relationships with colleagues and leadership have been exemplary.
                </p>

                <!-- Highlights Clearance Box -->
                <div class="cert-key-box">
                    <strong>Clearance & Transition:</strong> All assigned project responsibilities, company assets, and administrative formalities have been successfully completed and settled.
                </div>

                <!-- Paragraph 4 -->
                <p class="cert-content-text">
                    They were relieved from their duties with effect from the closing hours of 
                    <span class="cert-highlight">{{ $lastWorkingDay }}</span> following the acceptance of their resignation.
                </p>

                <p class="cert-content-text" style="margin-bottom: 6px;">
                    We express our sincere appreciation for their valuable contributions during their employment with us and wish them the very best in all their future career pursuits and personal endeavors.
                </p>

            </div>

            <!-- 5. VERIFICATION TAGS -->
            <div class="cert-tags-row">
                <span class="badge-pill badge-success">✓ Full-Time Relieved</span>
                <span class="badge-pill badge-blue">{{ $department }}</span>
                <span class="badge-pill badge-warning">All Assets Cleared</span>
            </div>

            <!-- 6. FOOTER & 3-COLUMN SIGNATURES (Table Layout) -->
            <div class="cert-footer">
                <div class="cert-notice">
                    This is an official document issued by the Human Resources Department of {{ $companyName }}. 
                    For any official background verification or reference checks, kindly contact via email at {{ $companyEmail }}.
                </div>

                <!-- Signatures 3 Columns Side-by-Side -->
                <table class="cert-sig-table">
                    <tr>
                        <!-- Left: Employee -->
                        <td>
                            <div class="cert-sig-line"></div>
                            <div class="cert-sig-label">Employee Signature</div>
                            <div class="cert-sig-sub">{{ $employeeSignName }}</div>
                        </td>

                        <!-- Center: HR Manager -->
                        <td>
                            <div class="cert-sig-line"></div>
                            <div class="cert-sig-label">{{ $hrManagerTitle }}</div>
                            <div class="cert-sig-sub">{{ $hrCompanyLabel }}</div>
                        </td>

                        <!-- Right: Authorized Signatory -->
                        <td>
                            <div class="cert-sig-line"></div>
                            <div class="cert-sig-label">{{ $authorizedTitle }}</div>
                            <div class="cert-sig-sub">{{ $authorizedName }}</div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- 7. BOTTOM WATERMARK STRIP -->
            <div class="cert-watermark">
                Generated by {{ $companyName }} HR System · {{ $companyEmail }} · This document is confidential
            </div>

        </div>
    </div>

    <!-- ── SCRIPT: Instant 1-Page PDF Download ── -->
    <script>
        function downloadCertificatePDF() {
            const btn = document.getElementById('btnDownload');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = 'Generating PDF...';
            btn.disabled = true;

            const element = document.getElementById('certificate-document');
            
            const cleanName = "{{ preg_replace('/[^A-Za-z0-9_-]/', '_', $employeeName) }}";
            const filename = `Experience_Certificate_${cleanName}.pdf`;

            const opt = {
                margin:       [0, 0, 0, 0],
                filename:     filename,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { 
                    scale: 2, 
                    useCORS: true, 
                    logging: false,
                    letterRendering: true,
                    scrollY: 0,
                    windowWidth: 800
                },
                jsPDF:        { 
                    unit: 'mm', 
                    format: 'a4', 
                    orientation: 'portrait' 
                },
                pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                btn.innerHTML = originalHTML;
                btn.disabled = false;
            }).catch(err => {
                console.error('PDF generation error, fallback to window.print():', err);
                btn.innerHTML = originalHTML;
                btn.disabled = false;
                window.print();
            });
        }
    </script>
</body>
</html>