@extends('layouts.admin')

@section('title', 'Compliance & Legal')
@section('page-title', 'Compliance & Legal')
@section('page-sub', 'Monitor regulatory compliance and legal requirements')

@section('content')

<style>
    .select2-selection__rendered{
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

  .tbl-wrap{
  width:100%;
  overflow-x:auto;
}

.compliance-table{
  width:100%;
  border-collapse:collapse;
}

.compliance-table th,
.compliance-table td{
  padding:14px;
  border:1px solid #e5e7eb;
  vertical-align:top;
}

#filterForm{
  display: flex;
  gap: 10px;
align-items: end;
}

.compliance-filter-wrapper{
  width: 100%;
  display: grid;
  grid-template-columns: repeat(4,1fr);
  gap: 10px;
}

.comliance-filter-btn {
    display: flex;
    gap: 10px;
}

@media(max-width:1199px){
   #filterForm {
    flex-wrap: wrap;
    justify-content: end;
  }
}

@media (max-width:991px){
  .card-02{
    background: transparent;
    box-shadow: none;
  }

  .card-02 .card-body{
     padding: 0;
  }

  .card-02 .card-hdr{
    padding: 14px 0px;
     border-bottom: none;
  }

 .compliance-filter-wrapper{
    grid-template-columns: repeat(2,1fr);
   }

  .compliance-table,
  .compliance-table thead,
  .compliance-table tbody,
  .compliance-table th,
  .compliance-table td,
  .compliance-table tr{
    display:block;
    width:100%;
  }

  .compliance-table thead{
    display:none;
  }

  .compliance-table tbody{
    display:flex;
    flex-direction:column;
    gap:16px;
  }

  .compliance-table tr{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:16px;
    padding:14px;
    box-shadow:0 2px 10px rgba(0,0,0,0.06);
  }

  .compliance-table td{
    border:none;
    border-bottom:1px dashed #ddd;
    padding:12px 0;
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:15px;
    font-size:14px;
  }

  .compliance-table td:last-child{
    border-bottom:none;
  }

  .compliance-table td::before{
    content:attr(data-label);
    font-weight:600;
    color:#555;
    min-width:130px;
  }

  /* right side content */
  .compliance-table td > *{
    margin-left:auto;
    text-align:right;
  }

  /* employee left */
  .compliance-table td:first-child{
    display:block !important;
    text-align:left !important;
  }

  .compliance-table td:first-child::before{
    display:block;
    margin-bottom:10px;
    text-align:left;
  }

  .compliance-table td:first-child > *{
    margin-left:0 !important;
    text-align:left !important;
    justify-content:flex-start !important;
  }

  .compliance-table td:first-child div{
    text-align:left !important;
  }
}

  @media(max-width:575px){
    .compliance-filter-wrapper{
      grid-template-columns: repeat(1,1fr);
   } 
    .form-grid {
      grid-template-columns: 1fr;
    }
   .field.span2 {
    grid-column: span 1;
   }
   .modal-footer {
    padding: 16px 10px;
  }
  .comliance-filter-btn {
    width: 100%;
  }
    .comliance-filter-btn .btn{
    width: 50%;
    justify-content: center;
   }
  }

</style>
   @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Compliance & Legal</h1>
    <p>Track employee compliance and legal documentation</p>
  </div>
  <div style="display:flex;gap:10px; flex-wrap:wrap;">
       @if(\App\Helpers\PermissionHelper::checkPermission('compliance', 'view'))
    <a href="{{ route("$routePrefix.compliance.audit") }}" class="btn btn-outline">📋 Audit Trail</a>
      @endif
       @if(\App\Helpers\PermissionHelper::checkPermission('compliance', 'add'))
    <form method="POST" action="{{ route("$routePrefix.compliance.mass-reminder") }}" style="display:inline;">
      @csrf
      <button type="submit" class="btn btn-yellow">📧 Send Mass Reminders</button>
    </form>
      @endif
  </div>
</div>

{{-- Filter Card --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-hdr">
    <span class="card-hdr-title">🔍 Filter & Bulk Actions</span>
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route("$routePrefix.compliance.index") }}" id="filterForm">
      <div class="compliance-filter-wrapper">
        <div class="field">
          <label class="lbl">Select Employee</label>
          <select name="employee_id" id="filter_employee">
            <option value="">All Employees</option>
            @foreach($allEmployees as $emp)
              <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
               {{ $emp->full_name }} - {{ $emp->employee_code }} 
              </option>
            @endforeach
          </select>
        </div>
        
        <div class="field">
          <label class="lbl">Department</label>
          <select name="department" id="filter_department">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
              <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                {{ $dept }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label class="lbl">Risk Level</label>
          <select name="risk_level" id="filter_risk_level">
            <option value="">All Risk Levels</option>
            <option value="low" {{ request('risk_level') == 'low' ? 'selected' : '' }}>Low Risk</option>
            <option value="medium" {{ request('risk_level') == 'medium' ? 'selected' : '' }}>Medium Risk</option>
            <option value="high" {{ request('risk_level') == 'high' ? 'selected' : '' }}>High Risk</option>
          </select>
        </div>

        <div class="field">
          <label class="lbl">Employment Status</label>
          <select name="status" id="filter_status">
            <option value="">All Statuses</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="probation" {{ request('status') == 'probation' ? 'selected' : '' }}>Probation</option>
            <option value="notice_period" {{ request('status') == 'notice_period' ? 'selected' : '' }}>Notice Period</option>
          </select>
        </div>
      </div>
      
      <div class="comliance-filter-btn">
        <button type="submit" class="btn btn-primary" style="white-space: nowrap;">Apply Filters</button>
        <a href="{{ route("$routePrefix.compliance.index") }}" style="white-space: nowrap;" class="btn btn-outline">Clear Filters</a>
      </div>
    </form>
  </div>
</div>

<div class="card card-02">
  <div class="card-hdr">
    <span class="card-hdr-title">Compliance Records ({{ $compliances->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
     <table class="compliance-table">
        <thead>
          <tr>
            <th>Employee</th>
            <th>NDA</th>
            <th>T&C</th>
            <th>Rule Book</th>
            <th>Travel Policy</th>
            <th>POSH</th>
            <th>Police Verification</th>
            <th>Background Check</th>
            <th>Risk Level</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($compliances as $compliance)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <span class="av">{{ $compliance->employee->initials ?? 'U' }}</span>
                <div>
                  <div style="font-weight:600;">{{ $compliance->employee->full_name ?? 'Unknown' }}</div>
                  <small style="color:#666;">{{ $compliance->employee->employee_code ??'' }}</small>
                </div>
              </div>
            </td>
            <td data-label="NDA">{{ $compliance->nda_signed ? '✅' : '❌' }}</td>
            <td data-label="T&C">{{ $compliance->tnc_signed ? '✅' : '❌' }}</td>
            <td data-label="Rule Book">{{ $compliance->rule_book_signed ? '✅' : '❌' }}</td>
            <td data-label="Travel Policy">{{ $compliance->travel_policy_signed ? '✅' : '❌' }}</td>
            <td data-label="POSH">{{ $compliance->posh_completed ? '✅' : '❌' }}</td>
            <td data-label="Police Verification">
              @if($compliance->police_verification)
                <span class="badge badge-green">Verified</span>
              @else
                <span class="badge badge-yellow">Pending</span>
              @endif
            </td>
            <td data-label="Background Check">
              @if($compliance->bg_check_status === 'clear')
                <span class="badge badge-green">Clear</span>
              @elseif($compliance->bg_check_status === 'in_progress')
                <span class="badge badge-orange">In Progress</span>
              @elseif($compliance->bg_check_status === 'adverse')
                <span class="badge badge-red">Adverse</span>
              @else
                <span class="badge badge-yellow">Pending</span>
              @endif
            </td>
            <td data-label="Risk Level">
              @if($compliance->risk_level === 'low')
                <span class="badge badge-green">Low Risk</span>
              @elseif($compliance->risk_level === 'medium')
                <span class="badge badge-orange">Medium Risk</span>
              @else
                <span class="badge badge-red">High Risk</span>
              @endif
            </td>
            <td data-label="Actions">
              @if(\App\Helpers\PermissionHelper::checkPermission('compliance', 'edit'))
              <button class="btn btn-outline btn-xs" onclick="openEditCompliance({{ $compliance->employee_id }})">Edit</button>
             @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $compliances->links() }}
    </div>
  </div>
</div>

{{-- Edit Compliance Modal --}}
<div class="modal-overlay" id="editComplianceModal">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Update Compliance</h3>
      <span class="modal-close" onclick="closeModal('editComplianceModal')">&times;</span>
    </div>
    <form method="POST" id="complianceUpdateForm">
      @csrf
      @method('POST')
      <div class="modal-body">
        <div class="form-grid">
          <div class="field">
            <label class="lbl">Employee</label>
            <input type="text" id="comp_employee_name" readonly style="background:#f5f5f5;font-weight:600;">
            <input type="hidden" name="employee_id" id="comp_employee_id">
          </div>
          <div class="field">
            <label class="lbl">Background Check Status</label>
            <select name="bg_check_status" id="comp_bg_status">
              <option value="pending">Pending</option>
              <option value="in_progress">In Progress</option>
              <option value="clear">Clear</option>
              <option value="adverse">Adverse</option>
            </select>
          </div>
          <div class="field">
            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
              <input type="checkbox" name="nda_signed" id="comp_nda" value="1" style="width:18px;height:18px;cursor:pointer;"> 
              <span style="font-weight:500;">✅ NDA Signed</span>
            </label>
          </div>
          <div class="field">
            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
              <input type="checkbox" name="tnc_signed" id="comp_tnc" value="1" style="width:18px;height:18px;cursor:pointer;"> 
              <span style="font-weight:500;">✅ Terms & Conditions</span>
            </label>
          </div>
          <div class="field">
            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
              <input type="checkbox" name="rule_book_signed" id="comp_rulebook" value="1" style="width:18px;height:18px;cursor:pointer;"> 
              <span style="font-weight:500;">✅ Rule Book</span>
            </label>
          </div>
          <div class="field">
            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
              <input type="checkbox" name="travel_policy_signed" id="comp_travel" value="1" style="width:18px;height:18px;cursor:pointer;"> 
              <span style="font-weight:500;">✅ Travel Policy</span>
            </label>
          </div>
          <div class="field">
            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
              <input type="checkbox" name="posh_completed" id="comp_posh" value="1" style="width:18px;height:18px;cursor:pointer;"> 
              <span style="font-weight:500;">✅ POSH Completed</span>
            </label>
          </div>
          <div class="field">
            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
              <input type="checkbox" name="police_verification" id="comp_police" value="1" style="width:18px;height:18px;cursor:pointer;"> 
              <span style="font-weight:500;">✅ Police Verified</span>
            </label>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('editComplianceModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Update Compliance</button>
      </div>
    </form>
  </div>
</div>

{{-- Compliance Data for JavaScript --}}
<script>
// Store all compliance data in JavaScript for modal population
const complianceData = @json($allComplianceData);
</script>

@push('scripts')
<script>
const complianceUpdateUrl = "{{ route('admin.compliance.update', ':id') }}";

function openEditCompliance(empId) {
  console.log('Opening edit for employee:', empId);
  console.log('Available compliance data:', complianceData);
  
  // Set employee ID and form action
  document.getElementById('comp_employee_id').value = empId;
  document.getElementById('complianceUpdateForm').action = complianceUpdateUrl.replace(':id', empId);

  // Get employee name from compliance data and display it
  const data = complianceData[empId] || complianceData[String(empId)];
  if (data && data.employee) {
    document.getElementById('comp_employee_name').value = data.employee.employee_code + ' - ' + data.employee.full_name;
  } else {
    // If employee data not in compliance object, find it from the table
    const row = document.querySelector(`button[onclick="openEditCompliance(${empId})"]`).closest('tr');
    const empName = row.querySelector('td:nth-child(1) div div').textContent;
    const empCode = row.querySelector('td:nth-child(1) div small').textContent;
    document.getElementById('comp_employee_name').value = empCode + ' - ' + empName;
  }

  // Populate checkboxes with current compliance data
  if (data) {
    document.getElementById('comp_nda').checked = data.nda_signed == 1 || data.nda_signed === true;
    document.getElementById('comp_tnc').checked = data.tnc_signed == 1 || data.tnc_signed === true;
    document.getElementById('comp_rulebook').checked = data.rule_book_signed == 1 || data.rule_book_signed === true;
    document.getElementById('comp_travel').checked = data.travel_policy_signed == 1 || data.travel_policy_signed === true;
    document.getElementById('comp_posh').checked = data.posh_completed == 1 || data.posh_completed === true;
    document.getElementById('comp_police').checked = data.police_verification == 1 || data.police_verification === true;
    document.getElementById('comp_bg_status').value = data.bg_check_status || 'pending';
  } else {
    // Reset all checkboxes if no data exists
    document.getElementById('comp_nda').checked = false;
    document.getElementById('comp_tnc').checked = false;
    document.getElementById('comp_rulebook').checked = false;
    document.getElementById('comp_travel').checked = false;
    document.getElementById('comp_posh').checked = false;
    document.getElementById('comp_police').checked = false;
    document.getElementById('comp_bg_status').value = 'pending';
  }

  openModal('editComplianceModal');
}
</script>
@endpush
@endsection
