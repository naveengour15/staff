@extends('layouts.admin')

@section('title', 'Performance & KRA')
@section('page-title', 'Performance & KRA')
@section('page-sub', 'Manage employee key result areas and performance')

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

/* desktop */
.kra-table-wrapper{
  width:100%;
  border-collapse:collapse;
}

.kra-table-wrapper th,
.kra-table-wrapper td{
  padding:14px;
  border:1px solid #e5e7eb;
  vertical-align:top;
}

/* =========================
   CARD VIEW UNDER 991
=========================*/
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
  /* employee row full left */
  .kra-table-wrapper td:first-child{
    display:block !important;
    text-align:left !important;
  }

  .kra-table-wrapper td:first-child::before{
    display:block;
    margin-bottom:10px;
    text-align:left;
  }

  .kra-table-wrapper td:first-child > *{
    margin-left:0 !important;
    text-align:left !important;
    justify-content:flex-start !important;
  }

  .kra-table-wrapper td:first-child div{
    text-align:left !important;
  }

  .kra-table-wrapper,
  .kra-table-wrapper thead,
  .kra-table-wrapper tbody,
  .kra-table-wrapper th,
  .kra-table-wrapper td,
  .kra-table-wrapper tr{
    display:block;
    width:100%;
  }

  .kra-table-wrapper thead{
    display:none;
  }

  .kra-table-wrapper tbody{
    display:flex;
    flex-direction:column;
    gap:16px;
  }

  .kra-table-wrapper tr{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:16px;
    padding:14px;
    box-shadow:0 2px 10px rgba(0,0,0,0.06);
  }

  .kra-table-wrapper td{
    border:none;
    border-bottom:1px dashed #ddd;
    padding:12px 0;
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:15px;
    font-size:14px;
  }

  .kra-table-wrapper td:last-child{
    border-bottom:none;
  }

  .kra-table-wrapper td::before{
    content:attr(data-label);
    font-weight:600;
    color:#555;
    /* min-width:120px; */
  }

  /* right content */
  .kra-table-wrapper td > *{
    margin-left:auto;
    text-align:right;
  }

  /* employee left */
  .kra-table-wrapper td:first-child{
    display:block;
  }

  .kra-table-wrapper td:first-child::before{
    display:block;
    margin-bottom:10px;
  }

  .kra-table-wrapper td:first-child > *{
    margin-left:0;
    text-align:left;
  }
  .position-name{
    justify-content: end;
  }
}


  @media(max-width:575px){
    .form-grid {
      grid-template-columns: 1fr;
    }
   .field.span2 {
    grid-column: span 1;
   }
  }

</style>
   @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Performance & KRA</h1>
    <p>Track employee performance and key result areas</p>
  </div>
  <div style="display:flex;gap:10px; flex-wrap:wrap;">
    {{-- @if(auth()->user()->role_id == 1 || optional($modulePermission)->edit) --}}
     @if(\App\Helpers\PermissionHelper::checkPermission('performance', 'view'))
    <a href="{{ route("$routePrefix.performance.probation") }}" class="btn btn-outline">👥 Probation Reviews</a>
    @endif

     {{-- @if(auth()->user()->role_id == 1 || optional($modulePermission)->add) --}}
     @if(\App\Helpers\PermissionHelper::checkPermission('performance', 'add'))
    <button class="btn btn-yellow" onclick="openModal('addKraModal')">+ Add KRA</button>
    @endif
  </div>
</div>

<div class="card card-02">
  <div class="card-hdr">
    <span class="card-hdr-title">Active Employees ({{ $employees->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap kra-table">
      <table class="kra-table-wrapper">
        <thead>
          <tr>
            <th>Employee</th>
            <th>Position</th>
            <th>Department</th>
            <th>KRAs Assigned</th>
            <th>Avg Score</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($employees as $emp)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <span class="av">{{ $emp->initials }}</span>
                <div>
                  <div style="font-weight:600;">{{ $emp->full_name }}</div>
                  <div style="font-size:11px;color:var(--muted);">{{ $emp->email }}</div>
                </div>
              </div>
            </td>
            <td data-label="Position">
              <div class="position-name">
                    {{ $emp->position }}
              </div>
            </td>
            <td data-label="Department"><span class="badge badge-blue">{{ $emp->department }}</span></td>
            <td data-label="KRAs Assigned">{{ $emp->kras->count() }}</td>
            <td data-label="Avg Score">
              @if($emp->kras->count() > 0)
                <span class="badge badge-green">{{ number_format($emp->kras->avg('score_percent'), 1) }}%</span>
              @else
                <span class="badge badge-gray">N/A</span>
              @endif
            </td>
            <td data-label="Actions">
              @if(\App\Helpers\PermissionHelper::checkPermission('performance', 'view'))
              <button class="btn btn-outline btn-xs" onclick="viewEmployeeKras({{ $emp->id }})">View KRAs</button>
               @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $employees->links() }}
    </div>
  </div>
</div>

{{-- Add KRA Modal --}}
<div class="modal-overlay" id="addKraModal">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Add Key Result Area</h3>
      <span class="modal-close" onclick="closeModal('addKraModal')">&times;</span>
    </div>
    <form method="POST" action="{{ route("$routePrefix.performance.kra.store") }}">
      @csrf
      <div class="modal-body">
        <div class="form-grid">
          <x-employee-select 
            name="employee_id" 
            label="Employee" 
            :selected="old('employee_id')"
          />
          <div class="field">
            <label class="lbl">Month</label>
            <select name="month" required>
              @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
              @endfor
            </select>
          </div>
          <div class="field">
            <label class="lbl">Year *</label>
            <input type="number" name="year" value="{{ date('Y') }}" required>
          </div>
          <div class="field">
            <label class="lbl">Target Value *</label>
            <input type="number" name="target_value" step="0.01" placeholder="e.g., 100" required>
          </div>
          <div class="field span2">
            <label class="lbl">Target Description *</label>
            <textarea name="target_description" rows="3" required placeholder="Describe the KRA target"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('addKraModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Add KRA</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function viewEmployeeKras(empId) {
  // Implementation to show employee KRAs in a modal or navigate to detail page
  alert('View KRAs for employee ID: ' + empId);
}
</script>
@endpush
@endsection
