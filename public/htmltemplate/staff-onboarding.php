<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Invoice</title>
<head>

<style>
    .print-header {
                flex-direction: column;
                gap: 10px;
            }

            .print-title-block {
                text-align: left;
            }


             /* PRINT DOCUMENT STYLES */
        .print-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 16px;
            border-bottom: 3px solid #0D0D0D;
            margin-bottom: 20px;
        }
 
        .print-logo-block {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .print-logo-co {
            height: 44px;
        }

        .print-co-name {
            font-size: 18px;
            font-weight: 800;
            color: #0D0D0D;
        }

        .print-co-addr {
            font-size: 11px;
            color: #666;
            margin-top: 2px;
        }

        .print-title-block {
            text-align: left;
        }

        .print-doc-title {
            font-size: 16px;
            font-weight: 800;
            color: #0D0D0D;
            letter-spacing: 0.5px;
        }

        .print-ref {
            font-size: 12px;
            color: #F5C400;
            background: #0D0D0D;
            padding: 2px 10px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 4px;
            font-family: monospace;
        }

        .print-ts {
            font-size: 11px;
            color: #888;
            margin-top: 4px;
        }

        .print-footer {
            margin-top: 32px;
            padding-top: 12px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #888;
            text-align: center;
        }

        .print-section {
            margin-bottom: 20px;
        }

        .print-section-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #C49A00;
            border-bottom: 2px solid #FFF3B0;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .print-row {
            display: flex;
            gap: 24px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .print-field {
            flex: 1;
            min-width: 140px;
        }

        .print-field-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #888;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .print-field-value {
            font-size: 13px;
            font-weight: 500;
            color: #1A1A1A;
            border-bottom: 1px solid #E0E0E0;
            padding-bottom: 3px;
            min-height: 20px;
        }

        .print-sig-box {
            border: 1.5px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            display: inline-block;
        }

        .print-meta-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 12px;
            padding: 10px 14px;
            background: #f8f8f8;
            border-radius: 8px;
            font-size: 11px;
        }

        .print-meta-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .print-meta-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            font-weight: 700;
        }

        .print-meta-value {
            font-size: 11px;
            color: #333;
            font-family: monospace;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #print-document,
            #print-document * {
                visibility: visible;
            }

            #print-document {
                display: block !important;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                padding: 24px;
                font-family: 'DM Sans', Arial, sans-serif;
                background: white;
                z-index: 9999;
            }

            .top-nav,
            .step-indicator {
                display: none !important;
            }
        }
    </style>

</head>
<body>

<div id="print-document">
    <div class="print-header">
        <div class="print-logo-block">
            <div class="print-logo-co">CO</div>
            <div>
                <div class="print-co-name">CHALO ONLINE</div>
                <div class="print-co-addr">83A Narendra Tiwari Marg, Sudama Nagar, Indore 452010</div>
            </div>
        </div> 
        <div class="print-title-block">
            <div class="print-doc-title">EMPLOYEE JOINING RECORD</div>
            <div class="print-ref" id="print-ref">Ref: — </div>
                <div class="print-ts" id="print-ts">Submitted: — </div>
                </div>
            </div>
            <div id="print-body">


                <div class="print-section">
                <div class="print-section-title">Employment Details</div>
                <div class="print-row">
                    <div class="print-field"><div class="print-field-label">Full Name</div><div class="print-field-value"><?= $fullname ?></div></div>
                    <div class="print-field"><div class="print-field-label">Date of Joining</div><div class="print-field-value"><?= $doj  ?></div></div>
                    <div class="print-field"><div class="print-field-label">Position</div><div class="print-field-value"><?= $position ?></div></div>
                    <div class="print-field"><div class="print-field-label">Dept</div><div class="print-field-value"><?= $department ?></div></div>
                </div>
                <div class="print-row">
                    <div class="print-field"><div class="print-field-label">Employment Type</div><div class="print-field-value"><?= $emptype ?></div></div>
                    <div class="print-field"><div class="print-field-label">Employee ID</div><div class="print-field-value"><?= $empid ?></div></div>
                    <div class="print-field"><div class="print-field-label">Reporting Manager</div><div class="print-field-value"><?= $manager ?></div></div>
                </div>
                </div>
                <div class="print-section">
                <div class="print-section-title">Personal Information</div>
                <div class="print-row">
                    <div class="print-field"><div class="print-field-label">DOB</div><div class="print-field-value"> <?= $dob ?></div></div>
                    <div class="print-field"><div class="print-field-label">Gender</div><div class="print-field-value"><?= $gender ?></div></div>
                    <div class="print-field"><div class="print-field-label">Blood Group</div><div class="print-field-value"><?= $bloodgroup ?></div></div>
                    <div class="print-field"><div class="print-field-label">Category</div><div class="print-field-value"><?= $category ?></div></div>
                </div>
                <div class="print-row">
                    <div class="print-field" style="flex:2"><div class="print-field-label">Current Address</div><div class="print-field-value"><?= $curraddr ?>, <?= $currcity ?>, <?= $currstate ?> – <?= $currzip ?></div></div>
                    <div class="print-field"><div class="print-field-label">Phone</div><div class="print-field-value"><?= $phone ?></div></div>
                    <div class="print-field"><div class="print-field-label">Email</div><div class="print-field-value"><?= $email ?></div></div>
                </div>
                <div class="print-row">
                    <div class="print-field" style="flex:2"><div class="print-field-label">Permanent Address</div><div class="print-field-value"><?= $permaddr ?>, <?= $permcity ?>, <?= $permstate ?> – <?= $permzip ?></div></div>
                </div>
                </div>
                <div class="print-section">
                <div class="print-section-title">Government Identifiers & Bank Details</div>
                <div class="print-row">
                    <div class="print-field"><div class="print-field-label">Aadhaar (masked)</div><div class="print-field-value">XXXX XXXX <?= $accountno ?></div></div>
                    <div class="print-field"><div class="print-field-label">PAN</div><div class="print-field-value"><?= $pan ?></div></div>
                    <div class="print-field"><div class="print-field-label">Bank</div><div class="print-field-value"><?= $bankbankname ?></div></div>
                    <div class="print-field"><div class="print-field-label">IFSC</div><div class="print-field-value"><?= $ifsc ?></div></div>
                </div>
                <div class="print-row">
                    <div class="print-field"><div class="print-field-label">A/c Holder</div><div class="print-field-value"><?= $bankname ?></div></div>
                    <div class="print-field"><div class="print-field-label">A/c No. (masked)</div><div class="print-field-value">XXXX XXXX <?= $accountno ?></div></div>
                </div>
                </div>
                <div class="print-section">
                <div class="print-section-title">Employment History</div>
                <div class="print-row">
                    <div class="print-field"><div class="print-field-label">Last Employer</div><div class="print-field-value"><?= $lastemployer ?></div></div>
                    <div class="print-field"><div class="print-field-label">Job Title</div><div class="print-field-value"><?= $jobtitle ?></div></div>
                    <div class="print-field"><div class="print-field-label">Period</div><div class="print-field-value"> <?= $empstart ?> →  <?= $empend ?></div></div>
                </div>
                </div>
                <div class="print-section">
                <div class="print-section-title">Nominee & Emergency Contact</div>
                <div class="print-row">
                    <div class="print-field"><div class="print-field-label">Nominee</div><div class="print-field-value"><?= $nomname ?> (<?= $nomrelation ?>)</div></div>
                    <div class="print-field"><div class="print-field-label">Emergency Contact</div><div class="print-field-value"><?= $emername ?> — <?= $emerphone ?> (<?= $emerrelation ?>)</div></div>
                </div>
                </div>
                <div class="print-section">
                <div class="print-section-title">Policy Agreements</div>
                <div class="print-row">
                    <div class="print-field"><div class="print-field-label">Terms &amp; Conditions</div><div class="print-field-value">✅ Accepted</div></div>
                    <div class="print-field"><div class="print-field-label">NDA</div><div class="print-field-value">✅ Accepted</div></div>
                    <div class="print-field"><div class="print-field-label">Rule Book</div><div class="print-field-value">✅ Accepted</div></div>
                    <div class="print-field"><div class="print-field-label">Travel Policy</div><div class="print-field-value">✅ Accepted</div></div>
                    <div class="print-field"><div class="print-field-label">Future Comms (Email)</div><div class="print-field-value">✅ Acknowledged</div></div>
                    <div class="print-field"><div class="print-field-label">Dispute via Email</div><div class="print-field-value">✅ Acknowledged</div></div>
                </div>
                </div>
                <div class="print-section">
                <div class="print-section-title">Signature & Verification</div>
                
                <div class="print-meta-row">
                    <div class="print-meta-item"><div class="print-meta-label">Reference No.</div><div class="print-meta-value">${ref}</div></div>
                    <div class="print-meta-item"><div class="print-meta-label">Submission Time</div><div class="print-meta-value">${submissionTime} IST</div></div>
                    <div class="print-meta-item"><div class="print-meta-label">Legal Basis</div><div class="print-meta-value">IT Act 2000 · Indian Contract Act 1872</div></div>
                </div>
                </div>
            </div>
            <div class="print-footer">
                <div>This document is system-generated and constitutes a legally binding record under the
                    Information Technology Act, 2000 (India).</div>
                <div style="margin-top:4px;opacity:0.6;font-size:9px;">Chalo Online · 83A Narendra Tiwari
                    Marg, Sudama Nagar, Indore 452010 · support@chaloonline.in · +91 78801 34001</div>
            </div>
        </div>

    </div>
</div>
</body>
</html>

