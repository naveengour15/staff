     
      <style>

            /* :root {
                --y: var(--y);
                --yd: #C49A00;
                --yl: #FFFADC;
                --k: #0A0A0A;
                --k2: #141414;
                --k3: #1E1E1E;
                --w: #FFFFFF;
                --g1: #F5F4F0;
                --g2: #E8E6DF;
                --text: #1A1A1A;
                --muted: #7A7672;
                --border: #E0DDD5;
                --green: #1A9E5C;
                --red: #D93B3B;
                --radius: 10px;
            } */

            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                font-family: 'DM Sans', sans-serif;
                background: var(--g1);
                color: var(--text);
            }

            /* ── GENERATOR PANEL ── */
            .gen-wrap {
                max-width: 1200px;
                margin: 0 auto;
                padding: 28px 20px;
                display: grid;
                grid-template-columns: 420px 1fr;
                gap: 24px;
                align-items: start;
            }

            .gen-panel {
                background: var(--w);
                border-radius: 14px;
                box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
                overflow: hidden;
                position: sticky;
                top: 20px;
            }

            .gen-panel-hdr {
                background: var(--k);
                padding: 18px 22px;
            }

            .gen-panel-hdr h2 {
                font-family: 'Syne', sans-serif;
                font-size: 16px;
                font-weight: 800;
                color: var(--y);
            }

            .gen-panel-hdr p {
                font-size: 11.5px;
                color: rgba(255, 255, 255, 0.45);
                margin-top: 3px;
            }

            .gen-body {
                padding: 20px;
                max-height: calc(100vh - 120px);
                overflow-y: auto;
            }

            .field-group {
                margin-bottom: 16px;
            }

            .field-group-title {
                font-size: 10px;
                font-weight: 700;
                letter-spacing: 1.2px;
                text-transform: uppercase;
                color: var(--yd);
                padding: 8px 0 10px;
                border-bottom: 1.5px solid var(--yl);
                margin-bottom: 12px;
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .field {
                margin-bottom: 10px;
            }

            .field label {
                display: block;
                font-size: 11px;
                font-weight: 600;
                color: var(--muted);
                text-transform: uppercase;
                letter-spacing: 0.4px;
                margin-bottom: 5px;
            }

            .field input,
            .field select {
                width: 100%;
                border: 1.5px solid var(--border);
                border-radius: 7px;
                padding: 8px 11px;
                font-family: 'DM Sans', sans-serif;
                font-size: 13px;
                background: var(--g1);
                color: var(--text);
                outline: none;
                transition: all 0.15s;
            }

            .field input:focus,
            .field select:focus {
                border-color: var(--yd);
                background: var(--w);
                box-shadow: 0 0 0 3px rgba(245, 196, 0, 0.12);
            }

            .field-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .calc-box {
                background: var(--yl);
                border: 1.5px solid var(--y);
                border-radius: 8px;
                padding: 12px 14px;
                margin-top: 14px;
            }

            .calc-row {
                display: flex;
                justify-content: space-between;
                font-size: 12.5px;
                padding: 3px 0;
            }

            .calc-row.total {
                font-weight: 700;
                font-size: 13.5px;
                border-top: 1.5px solid var(--yd);
                margin-top: 6px;
                padding-top: 8px;
                color: var(--green);
            }

            .calc-row.deduct {
                color: var(--red);
            }

            .calc-row.net {
                color: var(--k);
                font-size: 15px;
                font-family: 'Syne', sans-serif;
                border-top: 2px solid var(--k);
                margin-top: 6px;
                padding-top: 8px;
            }

            .btn-generate {
                width: 100%;
                padding: 13px;
                background: var(--y);
                color: var(--k);
                border: none;
                border-radius: 8px;
                font-family: 'Syne', sans-serif;
                font-size: 14px;
                font-weight: 800;
                cursor: pointer;
                margin-top: 14px;
                transition: all 0.2s;
                letter-spacing: 0.3px;
            }

            .btn-generate:hover {
                background: var(--yd);
                color: var(--w);
            }

            /* ── SLIP PREVIEW ── */
            .slip-preview-wrap {
                position: relative;
            }

            .preview-toolbar {
                background: var(--k3);
                border-radius: 10px 10px 0 0;
                padding: 12px 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .preview-toolbar span {
                font-size: 12px;
                color: rgba(255, 255, 255, 0.5);
            }

            .btn-print,
            .btn-download {
                padding: 8px 16px;
                border-radius: 6px;
                font-family: 'DM Sans', sans-serif;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                border: none;
                transition: all 0.15s;
            }

            .btn-print {
                background: rgba(255, 255, 255, 0.08);
                color: rgba(255, 255, 255, 0.7);
                margin-right: 6px;
            }

            .btn-download {
                background: var(--y);
                color: var(--k);
            }

            /* ── LEGAL NOTE ── */
            .legal-note {
                background: #fff8e1;
                border: 1.5px solid var(--y);
                border-radius: 8px;
                padding: 12px 14px;
                margin-top: 14px;
                font-size: 11.5px;
                color: #7a5c00;
                line-height: 1.6;
            }

            .legal-note strong {
                color: var(--k);
            }

            /* ═══════════════════════════════════════
                                                                                SALARY SLIP DOCUMENT STYLES
                                                                                (Print-ready — do not change)
                                                                            ═══════════════════════════════════════ */
            #salary-slip {
                background: var(--w);
                width: 100%;
                font-family: 'DM Sans', sans-serif;
                font-size: 12px;
                color: #111;
                border-radius: 0 0 10px 10px;
                overflow: hidden;
            }

            /* LETTERHEAD */
            .slip-header {
                background: var(--k2);
                padding: 22px 30px 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .slip-logo-block {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .slip-logo-icon {
                width: 42px;
                height: 42px;
                background: var(--y);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Syne', sans-serif;
                font-size: 18px;
                font-weight: 800;
                color: #0A0A0A;
            }

            .slip-company-name {
                font-family: 'Syne', sans-serif;
                font-size: 18px;
                font-weight: 800;
                color: var(--y);
            }

            .slip-company-sub {
                font-size: 10px;
                color: rgba(255, 255, 255, 0.45);
                margin-top: 2px;
                letter-spacing: 0.3px;
            }

            .slip-header-right {
                text-align: right;
            }

            .slip-payslip-label {
                background: var(--y);
                color: #0A0A0A;
                font-family: 'Syne', sans-serif;
                font-size: 11px;
                font-weight: 800;
                padding: 4px 12px;
                border-radius: 20px;
                letter-spacing: 0.8px;
                text-transform: uppercase;
            }

            .slip-period {
                font-size: 11px;
                color: rgba(255, 255, 255, 0.5);
                margin-top: 6px;
            }

            /* EMPLOYEE INFO BAR */
            .slip-emp-bar {
                background: #F5F4F0;
                padding: 14px 30px;
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 14px;
                border-bottom: 2px solid var(--y);
            }

            .slip-emp-field {}

            .slip-emp-label {
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.8px;
                color: #7A7672;
                margin-bottom: 3px;
            }

            .slip-emp-val {
                font-size: 12.5px;
                font-weight: 600;
                color: #0A0A0A;
            }

            /* EARNINGS / DEDUCTIONS TABLE */
            .slip-body {
                padding: 20px 30px;
            }

            .slip-tables {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            .slip-table-title {
                font-family: 'Syne', sans-serif;
                font-size: 11px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.8px;
                padding: 8px 12px;
                color: #fff;
                margin-bottom: 0;
            }

            .earnings-title {
                background: var(--k2);
            }

            .deductions-title {
                background: #D93B3B;
            }

            .slip-table {
                width: 100%;
                border-collapse: collapse;
            }

            .slip-table thead th {
                background: var(--y);
                color: #0A0A0A;
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.6px;
                padding: 6px 10px;
                text-align: left;
            }

            .slip-table thead th:last-child {
                text-align: right;
            }

            .slip-table tbody tr {
                border-bottom: 1px solid #E8E6DF;
            }

            .slip-table tbody tr:last-child {
                border-bottom: none;
            }

            .slip-table tbody td {
                padding: 7px 10px;
                font-size: 12px;
            }

            .slip-table tbody td:last-child {
                text-align: right;
                font-family: 'DM Mono', monospace;
                font-size: 11.5px;
            }

            .slip-table tfoot td {
                padding: 8px 10px;
                font-weight: 700;
                font-size: 12.5px;
                background: #F5F4F0;
                border-top: 2px solid #E0DDD5;
            }

            .slip-table tfoot td:last-child {
                text-align: right;
                font-family: 'DM Mono', monospace;
            }

            /* NET PAY BOX */
            .slip-net {
                margin-top: 16px;
                background: var(--k2);
                border-radius: 10px;
                padding: 16px 20px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .slip-net-label {
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1px;
                color: rgba(255, 255, 255, 0.5);
            }

            .slip-net-amount {
                font-family: 'Syne', sans-serif;
                font-size: 26px;
                font-weight: 800;
                color: var(--y);
            }

            .slip-net-words {
                font-size: 11.5px;
                color: rgba(255, 255, 255, 0.6);
                margin-top: 3px;
                font-style: italic;
            }

            .slip-net-breakdown {
                text-align: right;
            }

            /* WORKING DAYS ROW */
            .slip-days-row {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 10px;
                margin-top: 14px;
                background: #F5F4F0;
                border-radius: 8px;
                padding: 12px 16px;
            }

            .slip-day-item {
                text-align: center;
            }

            .slip-day-label {
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.6px;
                color: #7A7672;
                margin-bottom: 3px;
            }

            .slip-day-val {
                font-family: 'DM Mono', monospace;
                font-size: 16px;
                font-weight: 500;
                color: #0A0A0A;
            }

            /* TAX REGIME + FOOTER */
            .slip-footer {
                padding: 14px 30px 20px;
                border-top: 1px solid #E8E6DF;
                margin-top: 4px;
            }

            .slip-regime-tag {
                display: inline-block;
                background: #E8F5E9;
                color: #1A9E5C;
                border: 1px solid #b8ebd2;
                border-radius: 20px;
                font-size: 10px;
                font-weight: 700;
                padding: 2px 10px;
                text-transform: uppercase;
                letter-spacing: 0.4px;
            }

            .slip-notice {
                font-size: 10px;
                color: #7A7672;
                margin-top: 8px;
                line-height: 1.6;
            }

            .slip-sig-row {
                display: grid;
                grid-template-columns: 1fr 1fr 1fr;
                gap: 20px;
                margin-top: 20px;
                padding-top: 14px;
                border-top: 1px dashed #E0DDD5;
            }

            .slip-sig-box {
                text-align: center;
            }

            .slip-sig-line {
                border-top: 1.5px solid #111;
                width: 80%;
                margin: 28px auto 6px;
            }

            .slip-sig-label {
                font-size: 10px;
                color: #7A7672;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.4px;
            }

            .slip-watermark {
                text-align: center;
                padding: 10px;
                font-size: 9.5px;
                color: #aaa;
                background: #fafafa;
                border-top: 1px solid #eee;
                font-style: italic;
                letter-spacing: 0.2px;
            }

            .badge-pf {
                background: #fff3e0;
                var(--w)-space: wrap;
                color: #e07a00;
                border: 1px solid #ffd0a0;
                font-size: 9px;
                font-weight: 700;
                padding: 2px 8px;
                border-radius: 10px;
                text-transform: uppercase;
            }

            .badge-esi {
                background: #fff3e0;
                color: #e07a00;
                border: 1px solid #ffd0a0;
                font-size: 9px;
                font-weight: 700;
                padding: 2px 8px;
                border-radius: 10px;
                text-transform: uppercase;
            }

            /* ── PRINT STYLES ── */
            @media print {

                /* ── BASIC RESET ── */
                body {
                    background: var(--w) !important;
                }

                html,
                body {
                    height: auto !important;
                    overflow: visible !important;
                }

                /* ── HIDE UI ELEMENTS ── */
                .gen-wrap {
                    display: block !important;
                    padding: 0 !important;
                }

                .gen-panel,
                .preview-toolbar,
                .legal-note {
                    display: none !important;
                }

                .topbar {
                    display: none !important;
                }

                .gen-body {
                    max-height: none !important;
                    overflow: visible !important;
                }

                /* ── SLIP CONTAINER ── */
                .payroll-slip-box,
                .slip-preview-wrap {
                    height: auto !important;
                    overflow: visible !important;
                    display: block !important;
                    box-shadow: none !important;
                }

                #salary-slip {
                    font-size: 11px !important;
                    width: 100% !important;
                    max-width: 100% !important;
                    height: auto !important;
                    overflow: visible !important;
                    display: block !important;
                }

                /* ── DESKTOP LAYOUT FORCE ── */
                .slip-header {
                    flex-direction: row !important;
                    align-items: center !important;
                }

                .slip-header-right {
                    text-align: right !important;
                }

                .slip-emp-bar {
                    grid-template-columns: repeat(4, 1fr) !important;
                    padding: 14px 30px !important;
                }

                .slip-tables {
                    grid-template-columns: 1fr 1fr !important;
                }

                .slip-days-row {
                    grid-template-columns: repeat(4, 1fr) !important;
                }

                .slip-day-item {
                    text-align: center !important;
                }

                .slip-body {
                    padding: 20px 30px !important;
                }

                .slip-sig-row {
                    grid-template-columns: repeat(3, 1fr) !important;
                }

                .slip-table tbody td:last-child {
                    text-align: right !important;
                }

                .slip-net {
                    flex-wrap: nowrap !important;
                }

                /* ── PAGE BREAK CONTROL ── */
                .slip-footer {
                    padding: 14px 30px 20px !important;
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                }

                .slip-sig-row {
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                }

                .slip-watermark {
                    page-break-before: avoid !important;
                    break-before: avoid !important;
                }

                .slip-net {
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                }

                /* ── COLOR PRINT FIX ── */
                .slip-header,
                .slip-emp-bar,
                .slip-table thead th,
                .slip-net,
                .earnings-title,
                .deductions-title {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
            }
        </style>

        <style>
            .content,
            .main-content,
            .page-content,
            .payroll-slip-box {
                overflow-y: auto;
            }

            /* responsive css start  */

            @media(max-width:1199px) {
                .slip-net {
                    flex-wrap: wrap;
                    gap: 10px;
                }
            }

            @media(max-width:991px) {
                .slip-tables {
                    grid-template-columns: 1fr;
                }

                .slip-body {
                    padding: 20px 20px;
                }

                .slip-header {
                    flex-direction: column;
                    align-items: start;
                    gap: 10px;
                }

                .slip-header-right {
                    text-align: left;
                }

                .slip-footer {
                    padding: 14px 20px 20px;
                }

                .slip-emp-bar {
                    grid-template-columns: repeat(2, 1fr);
                    padding: 14px 14px;
                }

                .slip-days-row {
                    grid-template-columns: repeat(2, 1fr);
                }

                .slip-day-item {
                    text-align: start;
                }
            }


            @media(max-width:575px) {
                .preview-toolbar {
                    flex-wrap: wrap;
                    gap: 10px;
                }

                .slip-sig-row {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                }

                .slip-table tbody td:last-child {
                    text-align: left;
                }

                .badge-pf {
                    var(--w)-space: nowrap;
                }

                .slip-logo-block {
                    flex-wrap: wrap;
                }
            }
        </style>
     <div class="preview-toolbar">
         <span>📄 Live Preview — Salary Slip</span>
            <div>
              <button class="btn-print" onclick="printSlip()">🖨 Print</button>
              <button class="btn-download" onclick="downloadPDF()">↓ Download PDF</button>
            </div>
     </div>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script>
            function printSlip() {
                const styles = [...document.styleSheets].map(ss => {
                    try {
                        return [...ss.cssRules].map(r => r.cssText).join('')
                    } catch (e) {
                        return '';
                    }
                }).join('');

                const slip = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Salary Slip</title>
                    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=DM+Mono&family=Syne:wght@700;800&display=swap" rel="stylesheet">
                    <style>
                        ${styles}
                        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                        body { margin: 0; background: var(--w); }
                    </style>
                </head>
                <body>
                    ${document.getElementById('salary-slip').outerHTML}
                    <script>window.onload = () => { setTimeout(() => { window.print(); window.close(); }, 800); }<\/script>
                </body>
                </html>
            `;

                const win = window.open('', '_blank');

                if (!win) {
                    alert('Please allow popups for this site.');
                    return;
                }

                win.document.write(slip);
                win.document.close();
            }

            async function downloadPDF() {
                const slip = document.getElementById('salary-slip');
                const buttons = document.querySelectorAll('.btn-print, .btn-download');

                if (!slip) {
                    alert('Salary slip content not found.');
                    return;
                }

                buttons.forEach(button => button.disabled = true);

                try {
                    if (typeof html2canvas === 'undefined' || typeof window.jspdf === 'undefined') {
                        throw new Error('PDF libraries are not loaded');
                    }

                    const canvas = await html2canvas(slip, {
                        scale: 2,
                        useCORS: true,
                        logging: false,
                        backgroundColor: '#ffffff',
                        windowWidth: slip.scrollWidth,
                        windowHeight: slip.scrollHeight
                    });

                    const imgData = canvas.toDataURL('image/png');
                    const pdf = new window.jspdf.jsPDF({ orientation: 'portrait', unit: 'pt', format: 'a4' });
                    const pageWidth = pdf.internal.pageSize.getWidth();
                    const pageHeight = pdf.internal.pageSize.getHeight();
                    const margin = 18;
                    const imgWidth = pageWidth - (margin * 2);
                    const imgHeight = (canvas.height * imgWidth) / canvas.width;

                    /*let heightLeft = imgHeight;
                    let position = margin;

                    pdf.addImage(imgData, 'PNG', margin, position, imgWidth, imgHeight);
                    heightLeft -= (pageHeight - (margin * 2));

                    while (heightLeft > 0) {
                        position = margin - ((pageHeight - (margin * 2)) - heightLeft);
                        pdf.addPage();
                        pdf.addImage(imgData, 'PNG', margin, position, imgWidth, imgHeight);
                        heightLeft -= (pageHeight - (margin * 2));
                    }*/

                    const ratio = Math.min(
                        imgWidth / canvas.width,
                        (pageHeight - (margin * 2)) / canvas.height
                    );

                    const finalWidth = canvas.width * ratio;
                    const finalHeight = canvas.height * ratio;

                    pdf.addImage(
                        imgData,
                        'PNG',
                        (pageWidth - finalWidth) / 2,
                        margin,
                        finalWidth,
                        finalHeight
                    );

                    const employeeCode = '{{ $payroll->employee->employee_code ?? "employee" }}';
                    pdf.save(`salary-slip-${employeeCode}.pdf`);
                } catch (error) {
                    console.error(error);
                    alert('PDF export failed. Please try the print option instead.');
                } finally {
                    buttons.forEach(button => button.disabled = false);
                }
            }
        </script>