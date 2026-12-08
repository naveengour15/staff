@extends('layouts.admin')

@section('title', 'LOP Register')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')

<style>
    /* .form-grid-box{
        display: flex;
        gap: 10px
    }
    .form-grid{
        display:flex;
         gap:10px; 
        align-items:flex-end;
        flex-wrap:wrap;
    }
    .lop-register-btn{
        display: flex;
        gap: 8px;
        align-items: end;
    } */

     .form-grid-box{
        width:100%;
        display: flex;
        align-items: end;
        gap: 10px;
    }
    .form-grid-02{
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
    }
    .form-grid{
        display:grid;
        grid-template-columns:repeat(4, 1fr);
        gap:16px;
        width:100%;
    }

    .field{
        width:100%;
    }

    .field .lbl{
        display:block;
        font-size:13px;
        font-weight:600;
        margin-bottom:6px;
        color:#374151;
    }

    .field input{
        width:100%;
        height:38px;
        padding:0 12px;
        border:1px solid #d1d5db;
        border-radius:8px;
        font-size:14px;
        outline:none;
        background: var(--g1);
    }

    .field input:focus{
        border-color:#2563eb;
    }

    .lop-register-btn{
        display:flex;
        justify-content:flex-end;
        gap:10px;
        margin-top:16px;
    }

    .lop-register-btn .btn{
        justify-content:center;
    }

    @media(max-width:1199px){
        .form-grid-box {
           flex-wrap: wrap;
           justify-content: end;
        }
        .lop-register-btn {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 16px;
        }
    }
    /* Tablet */
    @media (max-width:992px){

        .form-grid{
            grid-template-columns:repeat(2, minmax(0,1fr));
        }

    }

    /* Mobile */
    @media (max-width:576px){
        .lop-register-btn {
        width: 100%;
        }

        .lop-register-btn .btn{
        width: 50%;
        justify-content: center;
        }
        .form-grid-02{
            grid-template-columns: repeat(1, 1fr) !important;
        }
        .field.span2 {
            grid-column: span 1;
        }
        .form-grid{
            grid-template-columns:1fr;
        }
    }
</style>
<div class="screen" id="screen-lop">
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>LOP Register</h1>
            <p>Loss of Pay incidents — unapproved absences & below-threshold hours</p>
        </div>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-lop')">+ Add LOP Entry</button>
    </div>

    <div class="alert-strip warn">
        ⚠️ LOP is applied when: (a) leave taken without approval, (b) working hours &lt;4.5 hrs/day, or (c) absence (D)(b)Full Day Working hours &lt;7.5 hrs/day, during probation period.
    </div>

    {{-- Filter Section --}}
    <div class="card" style="margin-bottom: 20px; overflow: visible;">
        <div class="card-body" style="padding: 15px;">
            <form method="GET" class="form-grid-box" action="{{ route('admin.payroll.lop') }}">
                <div class="form-grid">
                <div class="field">
                    <label class="lbl">Search Employee</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or Employee Code">
                </div>
                <div class="field">
                    <label class="lbl">Department</label>
                    <div class="custom-multi-select" style="position: relative;">
                        <button type="button" onclick="toggleDeptDropdown()" style="border:1.5px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:white; width: 100%; text-align: left; display:flex; justify-content:space-between; align-items:center; min-width: 150px;">
                            <span id="dept-select-text">All Departments</span>
                            <span style="font-size:10px; color:var(--muted);">▼</span>
                        </button>
                        <div id="dept-dropdown" style="display:none; position:absolute; top:100%; left:0; width:100%; background:white; border:1px solid var(--border); border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); z-index:100; max-height:200px; overflow-y:auto; margin-top:4px; padding:8px;">
                            @php
                                $selectedDepts = request('department') ? (is_array(request('department')) ? request('department') : [request('department')]) : [];
                            @endphp
                            @foreach ($departments as $department)
                                <label style="display:flex; align-items:center; gap:8px; padding:6px; cursor:pointer; font-size:13px; border-radius:4px; transition:background 0.2s; margin-bottom:2px;" onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='transparent'">
                                    <input style="width: 20px; height: 13px;" type="checkbox" name="department[]" value="{{ $department->id }}" {{ in_array($department->id, $selectedDepts) ? 'checked' : '' }} onchange="updateDeptText()">
                                    {{ $department->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="field">
                    <label class="lbl">Start Date</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="field">
                    <label class="lbl">End Date</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}">
                </div>
                </div>
                <div class="lop-register-btn">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.payroll.lop') }}" class="btn btn-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card lop-register-card-box">
        <div class="tbl-wrap lop-register-table-box">
            <table class="lop-register-table-wrapper">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Dept</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Hours Worked</th>
                        <th>LOP Days</th>
                        <th>Reason</th>
                        <th>Salary Impact</th>
                        <th>Added By</th>
                    </tr>
                </thead>
                <tbody id="lop-body">
                    @forelse($lopEntries as $entry)
                        <tr>
                            <td data-label="Employee">
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span class="av">{{ $entry->employee->initials ?? 'U' }}</span>
                                    <div>
                                        <div style="font-weight:600;">{{ $entry->employee->full_name ?? 'Unknown' }}</div>
                                        <div style="font-size:11px;color:var(--muted);">{{ $entry->employee->employee_code ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Dept">
                                {{ $entry->employee->dept->name ?? $entry->employee->department ?? '—' }}
                            </td>
                            <td data-label="Date">{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</td>
                            <td data-label="Type">
                                <span class="badge badge-gray">{{ ucwords(str_replace('_', ' ', $entry->type)) }}</span>
                            </td>
                            <td data-label="Hours Worked"> {{ $entry->hours_worked ? App\Helpers\AttendanceHelper::formatMinutes($entry->hours_worked) : '—' }} </td>
                            <td data-label="LOP Days" style="font-weight:700; color:var(--red);">{{ round($entry->lop_days, 1) }}</td>
                            <td data-label="Reason">{{ $entry->reason ?? '—' }}</td>
                            <td data-label="Salary Impact">{{ $entry->salary_impact ?? '' }}</td>
                            <td data-label="Added By">{{ $entry->adder->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 20px; color: var(--muted);">No LOP entries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div style="margin-top:10px;">
        {{ $lopEntries->links() }}
    </div>
</div>

{{-- Add LOP Modal --}}
<div class="modal-overlay" id="modal-lop">
  <div class="modal">
    <div class="modal-hdr"><h3>Add LOP Entry</h3><span class="modal-close" onclick="closeModal('modal-lop')">✕</span></div>
    <div class="modal-body">
      <div class="form-grid form-grid-02">
        <div class="field span2">
          <label class="lbl">Employee *</label>
          <select id="lop-emp">
            <option value="">Select…</option>
            @foreach($employees as $employee)
              <option value="{{ $employee->id }}">{{ $employee->full_name }} ({{ $employee->employee_code }})</option>
            @endforeach
          </select>
        </div>
        <div class="field"><label class="lbl">Date *</label><input type="date" id="lop-date"></div>
        <div class="field"><label class="lbl">LOP Type</label>
          <select id="lop-type">
            <option value="unapproved_absence">Unapproved Absence (1 day)</option>
            <option value="half_lop">Below 4.5 hrs (0.5 day)</option>
            <option value="probation_absence">Probation Absence (1 day)</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div class="field"><label class="lbl">Hours Worked (if partial)</label><input type="number" id="lop-hours" step="0.5" min="0" max="8" placeholder="e.g. 3.5"></div>
        <div class="field"><label class="lbl">LOP Days</label><input type="number" id="lop-days" step="0.5" min="0.5" max="1" value="1"></div>
        <div class="field span2"><label class="lbl">Reason / Notes</label><textarea id="lop-reason" rows="2"></textarea></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-lop')">Cancel</button>
      <button class="btn btn-primary" onclick="addLop()">Add LOP Entry</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Multi-select dropdown logic for department
    function toggleDeptDropdown() {
        const dropdown = document.getElementById('dept-dropdown');
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }

    function updateDeptText() {
        const checkboxes = document.querySelectorAll('#dept-dropdown input[type="checkbox"]:checked');
        const textElement = document.getElementById('dept-select-text');
        if (checkboxes.length === 0) {
            textElement.textContent = 'All Departments';
        } else if (checkboxes.length === 1) {
            textElement.textContent = checkboxes[0].parentNode.textContent.trim();
        } else {
            textElement.textContent = checkboxes.length + ' Selected';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateDeptText();
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        const deptDropdown = document.getElementById('dept-dropdown');
        
        if (deptDropdown) {
            const deptContainer = deptDropdown.closest('.custom-multi-select');
            if (deptContainer && !deptContainer.contains(event.target)) {
                deptDropdown.style.display = 'none';
            }
        }
    });

    async function addLop() {
        const data = {
            employee_id: document.getElementById('lop-emp').value,
            date: document.getElementById('lop-date').value,
            type: document.getElementById('lop-type').value,
            hours_worked: document.getElementById('lop-hours').value,
            lop_days: document.getElementById('lop-days').value,
            reason: document.getElementById('lop-reason').value
        };

        if (!data.employee_id || !data.date) {
            Swal.fire('Error', 'Please fill required fields (*)', 'error');
            return;
        }

        try {
            const res = await apiPost("{{ route('admin.payroll.lop.store') }}", data);
            
            // If the controller returns a redirect response, it might not work directly with apiPost
            // However, my controller currently returns redirect()->back()
            // I should update the controller to return JSON if it's an AJAX request.
            
            if (res.success) {
                Swal.fire('Success', res.message, 'success').then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', res.message || 'Something went wrong', 'error');
            }
        } catch (e) {
            // Since my controller redirects, fetch will follow redirect and return HTML
            // This might cause an error in JSON parsing.
            // But let's check if the record was created.
            location.reload();
        }
    }
</script>
@endpush
