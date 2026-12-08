@extends('layouts.admin')
@section('title', 'Employee Bank Details')
@section('page-title', 'Employee Bank Details')
@section('page-sub', 'Bank Account Information')

@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp

    <style>
        .bank-details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .bank-stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-bottom: 4px solid var(--y);
        }

        .bank-stat-card.green { border-bottom-color: #10b981; }
        .bank-stat-card.orange { border-bottom-color: #f97316; }

        .bank-stat-label {
            font-size: 11px;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .bank-stat-value {
            font-size: 26px;
            font-weight: 700;
            color: #111827;
        }

        .bank-filter-box {
            display: flex;
            align-items: end;
            gap: 10px;
            border-radius: 12px;
            padding: 20px;
            background: var(--w);
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        .bank-filter-inner {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .bank-filter-btn {
            display: flex;
            gap: 10px;
        }

        .bank-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* .bank-table th {
            background: #f9fafb;
            padding: 12px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: #374151;
            text-transform: uppercase;
            border-bottom: 2px solid #e5e7eb;
        } */

        .bank-table td {
            padding: 12px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 13px;
        }

        .bank-table tbody tr:hover {
            background: #f9fafb;
        }

        .verified-badge {
            background: #d1fae5;
            color: #065f46;
            padding: 4px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
        }

        .pending-badge {
            background: #fef3c7;
            color: #92400e;
            padding: 4px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
        }

        .input-field{
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        @media(max-width:1199px){
            .bank-filter-box {
              flex-direction: column;
              align-items: start;
            }
        }

        @media (max-width: 991px) {
            .card-02{
                background: transparent;
                border: none;
                padding: 0;
                box-shadow: none;
            }
            .bank-details-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .bank-filter-inner {
                grid-template-columns: repeat(2, 1fr);
            }

            .bank-table,
            .bank-table thead,
            .bank-table tbody,
            .bank-table tr {
                display: block;
            }

            .bank-table thead {
                display: none;
            }

            .bank-table tbody tr {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                margin-bottom: 15px;
                padding: 12px;
            }

            .bank-table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px;
                border-bottom: 1px solid #eee;
            }

            .bank-table tbody td:last-child {
                border-bottom: none;
            }

            .bank-table tbody td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #6b7280;
                font-size: 11px;
            }
            .employee-detail{
                text-align: end;
            }
        }

        @media (max-width: 575px) {
            .bank-details-grid {
                grid-template-columns: 1fr;
            }

            .bank-filter-inner {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Employee Bank Details</h1>
            <p>{{ $totalEmployees }} employees with bank information</p>
        </div>
        <div class="page-hdr-right">
           
            <a href="{{ route($routePrefix . '.employees.index') }}" class="btn btn-outline btn-sm">
                ← Back to Employees
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="bank-details-grid">
        <div class="bank-stat-card">
            <div class="bank-stat-label">Total Employees</div>
            <div class="bank-stat-value">{{ $totalEmployees }}</div>
            <div class="stat-sub">All Active Employees</div>
        </div>
        <div class="bank-stat-card green">
            <div class="bank-stat-label">Bank Details Verified</div>
            <div class="bank-stat-value" style="color: var(--green);">{{ $verifiedCount }}</div>
            <div class="stat-sub">With Bank Document</div>
        </div>
        <div class="bank-stat-card orange">
            <div class="bank-stat-label">Pending Verification</div>
            <div class="bank-stat-value" style="color: var(--orange);">{{ $pendingCount }}</div>
            <div class="stat-sub">Missing Bank Document</div>
        </div>
    </div>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route($routePrefix . '.employees.bank-details') }}" class="bank-filter-box">
        <div class="bank-filter-inner">
            <div class="input-field">
                <label class="lbl">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by name, code, bank, account...">
            </div>
            
           <div class="input-field">
                <label class="lbl">Bank Verify</label>
                <select name="bank_verified">
                    <option value="">All Verification Status</option>
                    <option value="verified" {{ request('bank_verified') == 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="pending" {{ request('bank_verified') == 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <div class="custom-multi-select input-field" style="position: relative;">
                <label class="lbl">Department</label>
                <button type="button" onclick="toggleBankDeptDropdown()"
                    style="border:1.5px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:white; width: 100%; text-align: left; display:flex; justify-content:space-between; align-items:center;">
                    <span id="bank-dept-text">
                        @php
                            $selectedDepts = request('department') 
                                ? (is_array(request('department')) ? request('department') : [request('department')]) 
                                : [];
                        @endphp
                        @if(count($selectedDepts) === 0)
                            All Departments
                        @elseif(count($selectedDepts) === 1)
                            {{ $selectedDepts[0] }}
                        @else
                            {{ count($selectedDepts) }} Selected
                        @endif
                    </span>
                    <span style="font-size:10px; color:var(--muted);">▼</span>
                </button>
                <div id="bank-dept-dropdown"
                    style="display:none; position:absolute; top:100%; left:0; width:100%; background:white; border:1px solid var(--border); border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); z-index:100; max-height:200px; overflow-y:auto; margin-top:4px; padding:8px;">
                    
                    @foreach($departments as $dept)
                        <label style="display:flex; align-items:center; gap:8px; padding:6px; cursor:pointer; font-size:13px; border-radius:4px; transition:background 0.2s; margin-bottom:2px;"
                            onmouseover="this.style.background='#f3f4f6'"
                            onmouseout="this.style.background='transparent'">
                            <input style="width:20px;" type="checkbox" name="department[]" value="{{ $dept }}" 
                                {{ in_array($dept, $selectedDepts) ? 'checked' : '' }} 
                                onchange="updateBankDeptText()">
                            {{ $dept }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="custom-multi-select input-field" style="position: relative;">
                <label class="lbl">Status</label>
                    <button type="button" onclick="toggleStatusDropdown()"
                        style="border:1.5px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:white; width: 100%; text-align: left; display:flex; justify-content:space-between; align-items:center; min-width: 150px;">
                        <span id="status-select-text">All Statuses</span>
                        <span style="font-size:10px; color:var(--muted);">▼</span>
                    </button>
                    <div id="status-dropdown"
                        style="display:none; position:absolute; top:100%; left:0; width:100%; background:white; border:1px solid var(--border); border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); z-index:100; max-height:200px; overflow-y:auto; margin-top:4px; padding:8px;">
                        @php
                            $selectedStatuses = request('status')
                                ? (is_array(request('status'))
                                    ? request('status')
                                    : [request('status')])
                                : [];
                        @endphp
                        @foreach (['upcoming' => 'Upcoming', 'active' => 'Active', 'probation' => 'Probation', 'notice_period' => 'Notice Period', 'exited' => 'Exited'] as $val => $label)
                            <label
                                style="display:flex; align-items:center; gap:8px; padding:6px; cursor:pointer; font-size:13px; border-radius:4px; transition:background 0.2s; margin-bottom:2px;"
                                onmouseover="this.style.background='#f3f4f6'"
                                onmouseout="this.style.background='transparent'">
                                <input style="width:20px;" type="checkbox" name="status[]" value="{{ $val }}"
                                    {{ in_array($val, $selectedStatuses) ? 'checked' : '' }} onchange="updateStatusText()">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>
        </div>
        <div class="bank-filter-btn">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route($routePrefix . '.employees.bank-details') }}" class="btn btn-outline">Reset</a>
        </div>
    </form>
    @include('admin.employees.tab-employee')
    {{-- Bank Details Table --}}
    <div class="card card-02">
        <div class="tbl-wrap">
            <table class="bank-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Status</th>
                        <th>Bank Name</th>
                        <th>Account Number</th>
                        <th>IFSC Code</th>
                        <th>Account Holder</th>
                        <th>Verification</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td data-label="Employee">
                                <div class="employee-detail" style="display:flex;align-items:center;gap:10px;">
                                    <div class="av" style="font-size:12px;">{{ $emp->initials }}</div>
                                    <div>
                                        <div style="font-weight:600;font-size:13px;">{{ $emp->full_name }}</div>
                                        <div style="font-size:11px;color:var(--muted);">{{ $emp->email }}</div>
                                        <div style="font-size:11px;color:var(--muted);">{{ $emp->phone }}</div>
                                        <div style="font-size:11px;color:var(--muted);">{{ $emp->employee_code }}</div>
                                        <div style="font-size:11px;color:var(--muted);">
                                               Department:  
                                            <span
                                    style="background:var(--g2);color:var(--muted);font-size:10px;font-weight:700;padding:2px 7px;border-radius:4px;text-transform:uppercase;">
                                 {{ Str::words($emp->department, 1, '') }}
                                </span>
                                                </div>
                                    </div>
                                </div>
                            </td>

                            <td data-label="Status">
                                @php
                                    $statusMap = [
                                        'upcoming' => 'badge-yellow',
                                        'active' => 'badge-green',
                                        'probation' => 'badge-blue',
                                        'notice_period' => 'badge-orange',
                                        'exited' => 'badge-gray',
                                    ];
                                @endphp
                                <span
                                    class="badge {{ $statusMap[$emp->status] ?? 'badge-gray' }}">{{ ucfirst(str_replace('_', ' ', $emp->status)) }}</span>
                                
                            </td>

                      
                           
                          
                            <td data-label="Bank Name">
                                {{ $emp->bank_name ?? '—' }}
                            </td>
                            <td data-label="Account Number" style="font-family:monospace;">
                                {{ $emp->account_number ?? '—' }}
                            </td>
                            <td data-label="IFSC Code" style="font-family:monospace;">
                                {{ $emp->ifsc_code ?? '—' }}
                            </td>
                            <td data-label="Account Holder">
                                {{ $emp->account_holder ?? '—' }}
                            </td>
                            <td data-label="Verification">
                                @if($emp->bank_document)
                                    <span class="verified-badge">✓ Verified</span>
                                @else
                                    <span class="pending-badge"> Pending</span>
                                @endif
                            </td>
                            
                           
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:40px;color:var(--muted);">
                                No bank details found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:14px 20px;">{{ $employees->withQueryString()->links() }}</div>
    </div>

   

  
<script>
    function toggleBankDeptDropdown() {
        const dropdown = document.getElementById('bank-dept-dropdown');
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }

    function updateBankDeptText() {
        const checkboxes = document.querySelectorAll('#bank-dept-dropdown input[type="checkbox"]:checked');
        const textElement = document.getElementById('bank-dept-text');
        
        if (checkboxes.length === 0) {
            textElement.textContent = 'All Departments';
        } else if (checkboxes.length === 1) {
            textElement.textContent = checkboxes[0].value;
        } else {
            textElement.textContent = checkboxes.length + ' Selected';
        }
    }

    // Outside click par dropdown close
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('bank-dept-dropdown');
        if (dropdown) {
            const container = dropdown.closest('.custom-multi-select');
            if (container && !container.contains(event.target)) {
                dropdown.style.display = 'none';
            }
        }
    });
</script>
   <script>
        function toggleDeptDropdown() {
            const dropdown = document.getElementById('dept-dropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        function toggleStatusDropdown() {
            const dropdown = document.getElementById('status-dropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        function updateStatusText() {
            const checkboxes = document.querySelectorAll('#status-dropdown input[type="checkbox"]:checked');
            const textElement = document.getElementById('status-select-text');
            if (checkboxes.length === 0) {
                textElement.textContent = 'All Statuses';
            } else if (checkboxes.length === 1) {
                textElement.textContent = checkboxes[0].value;
            } else {
                textElement.textContent = checkboxes.length + ' Selected';
            }
        }

        function updateDeptText() {
            const checkboxes = document.querySelectorAll('#dept-dropdown input[type="checkbox"]:checked');
            const textElement = document.getElementById('dept-select-text');
            if (checkboxes.length === 0) {
                textElement.textContent = 'All Departments';
            } else if (checkboxes.length === 1) {
                textElement.textContent = checkboxes[0].value;
            } else {
                textElement.textContent = checkboxes.length + ' Selected';
            }
        }

        document.addEventListener('DOMContentLoaded', updateDeptText);

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const deptDropdown = document.getElementById('dept-dropdown');
            const statusDropdown = document.getElementById('status-dropdown');

            if (deptDropdown) {
                const deptContainer = deptDropdown.closest('.custom-multi-select');
                if (deptContainer && !deptContainer.contains(event.target)) {
                    deptDropdown.style.display = 'none';
                }
            }

            if (statusDropdown) {
                const statusContainer = statusDropdown.closest('.custom-multi-select');
                if (statusContainer && !statusContainer.contains(event.target)) {
                    statusDropdown.style.display = 'none';
                }
            }
        });

        function toggleMenu(id) {
            const menu = document.getElementById(id);
            const allMenus = document.querySelectorAll('.dropdown-menu');

            allMenus.forEach(m => {
                if (m.id !== id) m.style.display = 'none';
            });

            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        document.addEventListener('click', function(event) {
            if (!event.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(m => m.style.display = 'none');
            }
        });
    </script>
@endsection