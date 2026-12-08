{{-- ══════════════════════════════════════════════════════ --}}
{{-- resources/views/admin/employees/index.blade.php      --}}
{{-- ══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Salary History')
@section('page-title', 'Salary History')
@section('page-sub', 'All Records')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
  
    <style>
        .content{
            overflow-y: auto;
        }
        .state-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .alert-strip {
            display: inline-block;
        }


        /* search box styling */
        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: white;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 8px 12px;
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            font-size: 13px;
            width: 100%;
        }

        .download-sample-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .download-sample-box .btn {
            width: auto;
        }


        .tbl-wrap {
            width: 100%;
            overflow-x: auto;
            /* 992px+ pe scrollbar */
        }

        .emp-list-table {
            width: 100%;
            min-width: 900px;
            /* 992px+ pe horizontal scroll force */
            border-collapse: collapse;
        }

        .emp-filter-info {
            display: flex;
            align-items: start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .emp-filter-inner {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .emp-filter-btn {
            display: flex;
            gap: 10px;
        }

        /* alert */

        .alert {
            #position: relative;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
            display: flex;

        }

        .alert-success {
            background: #ecfdf3;
            color: #027a48;
            border-color: #abefc6;
        }

        .alert-danger {
            background: #fef3f2;
            color: #b42318;
            border-color: #fecdca;
        }

        .alert-warning {
            background: #fffaeb;
            color: #b54708;
            border-color: #fedf89;
        }

        .alert-close {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: inherit;
            line-height: 1;
        }

        .select2-selection__rendered {
            background: var(--g1);
            border-radius: 7px;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1.5px solid var(--border) !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            display: flex;
            justify-content: start;
            align-items: center;
            padding: 4px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 6px !important;
        }

        .Offboarding-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .stat-val-text{
            font-size: 22px;
        }

        @media(max-width:1400px){
              .stat-val-text {
                font-size:  18px !important;
            }
        }

        @media (max-width: 991px) {
            .card {
                background: transparent;
                box-shadow: none;
            }

            .state-grid {
                grid-template-columns: repeat(2, 1fr);
            }


            .emp-filter-inner {
                grid-template-columns: repeat(2, 1fr);
            }

            .emp-list {
                text-align: right;
            }

            .tbl-wrap {
                overflow-x: unset;
            }

            .emp-list-table {
                min-width: unset;
                width: 100%;
            }

            .emp-list-table,
            thead,
            tbody,
            tr {
                display: block;
            }

            thead {
                display: none;
            }

            tbody tr {
                border: 1px solid #e5e7eb;
                border-radius: 10px;
                margin-bottom: 14px;
                padding: 12px;
                background: #fff;
            }

            tbody td {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 7px 4px;
                border-bottom: none;
                font-size: 13px;
                gap: 8px;
            }

            tbody td::before {
                content: attr(data-label);
                font-size: 11px;
                color: #6b7280;
                font-weight: 600;
                white-space: nowrap;
                flex-shrink: 0;
                text-align: start;
            }

            /* Pehla td (Employee info) - header style */
            tbody td:first-child {
                flex-direction: row;
                align-items: center;
                justify-content: flex-start;
                padding-bottom: 10px;
                margin-bottom: 4px;
                border-bottom: 1px solid #e5e7eb;
            }

            tbody td:first-child::before {
                display: none;
            }

            .emp-filter-info {
                flex-wrap: wrap;
            }

            .price-box {
                text-align: end;
            }
        }

        @media(max-width:767px) {
            .emp-filter-inner {
                width: 100%;
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:575px) {
            .emp-filter-inner {
                grid-template-columns: repeat(1, 1fr);
            }

            .emp-filter-btn .btn {
                width: 50%;
                justify-content: center;
            }

            .emp-filter-btn {
                width: 100%;
            }

            .emplyee-filter-btn {
                flex-wrap: wrap;
                justify-content: end;
            }

            .state-grid {
                grid-template-columns: repeat(1, 1fr);
            }
        }

       
.payment-panel-inner{
    padding:15px;
    background:#f8fafc;
}
     
  .history-table th{
        background: #f5f4f0;
    color: #000000;
   }

    </style>



    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Salary History</h1>
        </div>

         <div class="employee-edit-left-btn">
             <a href="{{ route('admin.employees.index') }}" class="btn btn-outline">← Back </a>
        </div>
    </div>

    
    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">
            <span>✅ {{ session('success') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
        <div class="alert alert-danger">
            <span>❌ {{ session('error') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-warning">
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>

            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

  


    <div class="state-grid">
     
         <div class="stat-card red">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;"></div>
            <div class="stat-label">Total Pending Amount</div>
            <div class="stat-val stat-val-text" style="color:var(--red);">
                ₹{{ number_format($totalPendingAmount,2) }}</div>
      
        </div>

         <div class="stat-card green">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;"></div>
            <div class="stat-label">Total Paid Amount</div>
            <div class="stat-val stat-val-text" style="color:var(--green);">
                ₹{{ number_format($totalPaidAmount,2) }}</div>
           
        </div>

       
    </div>

    
    <form method="GET"
      action="{{ route('admin.employees.salary.history',$employee->id) }}"
      class="emp-filter-box">

        <div class="emp-filter-info">

            <div class="emp-filter-inner">

                {{-- Year --}}
                <div>
                    <select name="year">
                        <option value="">All Years</option>

                        @foreach($years as $year)
                            <option value="{{ $year }}"
                                {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Month --}}
                <div>
                    <select name="month">
                        <option value="">All Months</option>

                        @for($i=1;$i<=12;$i++)
                            <option value="{{ $i }}"
                                {{ request('month') == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

            </div>

            <div class="emp-filter-btn">

                <button type="submit" class="btn btn-primary">
                    Filter
                </button>

                <a href="{{ route('admin.employees.salary.history',$employee->id) }}"
                class="btn btn-outline">
                    Reset
                </a>

            </div>

        </div>

    </form>


    {{-- ******************************* --}}

    <div class="card">
        <div class="tbl-wrap">
            <table class="emp-list-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Total Amount</th>
                        <th>Arrear Amount</th>
                        <th>Net Salary</th>
                        <th>Pending Amount</th>
                        <th>Total Paid Amount</th>
                              <th>Action</th>
                    </tr>
                </thead>
                
                 <tbody>
                    @forelse($salaryHistory as $row)
                    <tr>
                      <td>{{ $row['month'] }}</td>

                        <td>₹{{ number_format($row['total_amount'],2) }}</td>

                        <td style="font-weight:700;color:var(--red);">₹{{ number_format($row['arrear_amount'],2) }}</td>

                        <td data-label="Net Salary" style="font-weight:700;">₹{{ number_format($row['net_salary'],2) }}</td>

                        <td  style="font-weight:700;color:var(--red);" >₹{{ number_format($row['pending_amount'],2) }}</td>

                        <td data-label="Paid" style="color:var(--green); font-weight:600;" >₹{{ number_format($row['paid_amount'],2) }}</td>
                        <td>
                        <button
                            type="button"
                            class="btn btn-sm btn-primary btn-payment-history"
                            data-payroll="{{ $row['payroll_id'] }}"
                            data-panel="payment-panel-{{ $row['payroll_id'] }}">
                            📋 Payment History
                        </button>
                    </td>
                    </tr>
                    {{-- <tr class="payment-panel-row" id="payment-panel-{{ $row['payroll_id'] }}">
                        <td colspan="7">
                            <div class="payment-panel-inner">
                                <div class="payment-panel-loading">
                                    ⏳ Loading payment history...
                                </div>
                            </div>
                        </td>
                    </tr> --}}

                    <tr class="payment-panel-row"
    id="payment-panel-{{ $row['payroll_id'] }}"
    style="display: none;">
    <td colspan="7">
        <div class="payment-panel-inner"></div>
    </td>
</tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">No salary history found.</td>
                    </tr>
                    @endforelse
                </tbody>
               
            </table>
        </div>
        {{-- <div style="padding:14px 20px;">{{ $employees->withQueryString()->links() }}</div> --}}
         <div style="padding:14px 20px;">{{ $payrolls->withQueryString()->links() }}</div>
    </div>


  
   
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
const paymentPanelUrl = "{{ route('admin.employees.payment.history') }}";
const paymentLoaded = {};

document.addEventListener('click', function (e) {

    const btn = e.target.closest('.btn-payment-history');
    if (!btn) return;

    const panelId = btn.dataset.panel;
    const payrollId = btn.dataset.payroll;

    const panelRow = document.getElementById(panelId);
    if (!panelRow) return;

    const inner = panelRow.querySelector('.payment-panel-inner');
    const isOpen = panelRow.style.display === 'table-row';

    // Close all other rows
    document.querySelectorAll('.payment-panel-row').forEach(function (row) {
        if (row !== panelRow) {
            row.style.display = 'none';

            const otherBtn = document.querySelector(
                '.btn-payment-history[data-panel="' + row.id + '"]'
            );

            if (otherBtn) {
                otherBtn.textContent = '📋 Payment History';
            }
        }
    });

    // Toggle current row
    if (isOpen) {
        panelRow.style.display = 'none';
        btn.textContent = '📋 Payment History';
        return;
    }

    // Already loaded
    if (paymentLoaded[panelId]) {
        panelRow.style.display = 'table-row';
        btn.textContent = '✖ Close';
        return;
    }

    // Show loading
    panelRow.style.display = 'table-row';
    inner.innerHTML = `
        <div class="payment-panel-loading" style="padding:20px;text-align:center;">
            ⏳ Loading payment history...
        </div>
    `;

    fetch(paymentPanelUrl + '?payroll_id=' + payrollId, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(function (response) {

        paymentLoaded[panelId] = true;

        let html = '';

        if (response.total > 0) {

            html += `
                <table class="history-table" width="100%">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Amount</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            response.payments.forEach(function (payment) {

                html += `
                    <tr>
                        <td>${payment.datetime}</td>
                        <td>₹ ${payment.amount}</td>
                        <td>${payment.notes ?? '-'}</td>
                    </tr>
                `;

            });

            html += `
                    </tbody>
                </table>
            `;

        } else {

            html = `
                <div style="padding:20px;text-align:center;">
                    No payment history found.
                </div>
            `;

        }

        inner.innerHTML = html;
        panelRow.style.display = 'table-row';
        btn.textContent = '✖ Close';

    })
    .catch(function () {

        inner.innerHTML = `
            <div style="padding:20px;color:red;text-align:center;">
                Unable to load payment history.
            </div>
        `;

        panelRow.style.display = 'table-row';
        btn.textContent = '✖ Close';

    });

});
</script>
@endpush
