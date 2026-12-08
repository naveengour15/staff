@extends('layouts.admin')

@section('title', 'Offboarding & FNF')
@section('page-title', 'Offboarding & FNF')
@section('page-sub', 'Manage employee exit process and full & final settlement')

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
    /* padding: 4px; */
    height: 35px;
  }

  .select2-container--default .select2-selection--single .select2-selection__arrow {
    top: 6px !important;
  }

  .Offboarding-form{
     display: grid;
     grid-template-columns: 1fr 1fr;
     gap: 12px;
  }

  .holiday-table-wrapper{
        overflow-x: auto;
    }

    .holiday-table-wrapper table{
        min-width: 900px; /* apne hisab se adjust kar sakte ho */
        white-space: nowrap;
    }

    .web-inquiry-search-box{
      width: 100%;
       display: grid;
       grid-template-columns: repeat(3, 1fr);
       gap: 10px;
    }

    .web-inquery-search-filter-box{
      display: flex;
      gap: 10px;
      align-items: flex-end;
    }

    .web-inquery-filter-btn{
      display: flex;
      gap: 10px;
    }

    .web-inquiry-search-box .field1{
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .offboarding-status{
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .offboarding-update-btn .btn{
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 11px;
        }

  /* ===================================
   RESPONSIVE TABLE → CARD
=================================== */

@media(max-width:1199px){
  .web-inquery-search-filter-box {
   flex-wrap: wrap;
   justify-content: end;
  }
}

@media (max-width:991px){
  .card-02{
    background: transparent;
    box-shadow: none;
  }

  .card-02 .card-hdr{
    padding: 14px 0px;
    border-bottom: none;
  }

  .card-02 .card-body{
    padding: 0;
  }

  .tbl-wrap table,
  .tbl-wrap thead,
  .tbl-wrap tbody,
  .tbl-wrap tr,
  .tbl-wrap td{
    display:block;
    width:100%;
  }

  .tbl-wrap thead{
    display:none;
  }

  /* card */
  .tbl-wrap tbody tr{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:16px;
    margin-bottom:16px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
  }

  /* rows */
  .tbl-wrap tbody td{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:14px;
    padding:10px 0;
    border:none;
  }

  /* labels */
  .tbl-wrap tbody td::before{
    content:attr(data-label);
    font-weight:700;
    color:#111827;
  }

  /* =========================
     EMPLOYEE LEFT SIDE
  ========================= */

  .tbl-wrap tbody td[data-label="Employee"]{
    flex-direction:column;
    align-items:flex-start;
    justify-content:flex-start;
  }

  .tbl-wrap tbody td[data-label="Employee"]::before{
    margin-bottom:8px;
  }

  .employee-info{
    display:flex;
    align-items:flex-start;
    gap:10px;
    width:100%;
  }

  .employee-content{
    text-align:left;
  }

  .employee-name{
    font-weight:600;
  }

  .employee-designation{
    font-size:11px;
    color:var(--muted);
    margin-top:2px;
  }

  .employee-badge{
    margin-top:4px;
    font-size:10px;
    padding:1px 5px;
  }
  .tbl-wrap tbody td[data-label="Employee"]::before{
    display:none;
  }

  .tbl-wrap tbody td[data-label="Employee"]{
    padding-top:0;
  }

  .web-inquiry-search-box {
    grid-template-columns: repeat(2, 1fr) !important;
  }

    .web-inquery-search-filter-box{
      flex-direction: column;
    }

    .card-02{
      background: transparent;
      box-shadow: none;
    }

    .card-02 tbody{
      padding: 0;
    }
}
  
@media(max-width:575px){
  .web-inquiry-search-box {
    grid-template-columns: repeat(1, 1fr) !important;
  }

  .field.span2 {
    grid-column: span 1;
  }

  .Offboarding-form{
    grid-template-columns: 1fr;
  }
  /* .btn {
    padding: 9px 14px;
  } */
  .modal-footer {
    padding: 16px 10px;
  }
}

    @media(max-width:575px){
          .form-grid {
          grid-template-columns: 1fr;
      }
      .field.span2 {
          grid-column: span 1;
      }
        .web-inquery-filter-btn{
          width: 100%;
        }
        .web-inquery-filter-btn .btn{
          width: 50%;
          justify-content: center;
        }
    }

    .web-inquiry-search-box{
        width:100%;
        display:grid;
        grid-template-columns: repeat(4, 1fr);
        gap:10px;
    }

    .web-inquery-search-filter-box{
        display:flex;
        align-items:flex-end;
        gap:10px;
    }

    .web-inquery-filter-btn{
        display:flex;
        gap:10px;
        min-width:220px;
    }

    .web-inquery-filter-btn .btn{
        height:42px;
    }

    .performance-card .field label{
        margin-bottom:6px;
        display:block;
        font-size:12px;
        font-weight:600;
        text-transform:uppercase;
        color:#6b7280;
    }

    .performance-card input,
    .performance-card select{
        width:100%;
        height:38px;
        border:1px solid #d1d5db;
        border-radius:8px;
        padding:0 12px;
    }
</style>
   @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Offboarding & FNF</h1>
    <p>Track employee exit process and settlement</p>
  </div>

 
  <div style="display:flex;gap:10px; flex-wrap:wrap;">
      @if(\App\Helpers\PermissionHelper::checkPermission('offboarding', 'view'))
    <!-- <a href="{{ route('admin.offboarding.fnf-check') }}" class="btn btn-outline">💰 FNF Check</a> -->
      @endif
        @if(\App\Helpers\PermissionHelper::checkPermission('offboarding', 'add'))
    <button class="btn btn-yellow" onclick="openModal('initiateOffboardingModal')">+ Initiate Offboarding</button>
    @endif 
  </div>
</div>


 {{-- ── Filter Card ──────────────────────────────── --}}
    <div class="performance-card" style="margin-bottom: 25px; border-radius:12px; padding: 20px; background: var(--w); box-shadow: var(--shadow);">
        <form method="GET" action="{{ route('admin.offboarding.index') }}">
            <div class="web-inquery-search-filter-box">
                <div class="form-grid web-inquiry-search-box" style="align-items: flex-end;">
                    <div class="field1">
                        <label class="lbl">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search Name,Position....">
                    </div>

                    <div class="field1">
                      <label class="lbl">Status</label>
                      <select name="status">
                          <option value="">All Status</option>
                          <option value="initiated" {{ request('status') == 'initiated' ? 'selected' : '' }}>
                              Initiated
                          </option>
                          <option value="notice_period" {{ request('status') == 'notice_period' ? 'selected' : '' }}>
                              Notice Period
                          </option>
                          <option value="settled" {{ request('status') == 'settled' ? 'selected' : '' }}>
                              Settled
                          </option>
                          <option value="complete" {{ request('status') == 'complete' ? 'selected' : '' }}>
                              Complete
                          </option>
                      </select>
                  </div>

                    <div class="field1">
                      <label class="lbl">Start Date</label>
                      <input type="date" id="start_date" name="start_date"
                          value="{{ request('start_date') }}">
                  </div>

                  <div class="field1">
                      <label class="lbl">End Date</label>
                      <input type="date" id="end_date" name="end_date"
                          value="{{ request('end_date') }}">
                  </div>
                </div>
                <div class="web-inquery-filter-btn">
                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 39px; white-space:nowrap; justify-content: center;">
                        Filter
                    </button>
                    <a href="{{ route('admin.offboarding.index') }}" class="btn btn-outline"
                        style="width: 100%; height: 39px;  white-space:nowrap; justify-content: center;">
                        🧹 Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
<div class="card card-02">
  <div class="card-hdr">
    <span class="card-hdr-title">Offboarding Records ({{ $offboardings->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Employee</th>
            <th>Resignation Date</th>
            <th>Last Working Day</th>
            <th>Notice Days</th>
            <th>Status</th>
            <th>FNF Processed</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($offboardings as $offboarding)
          <tr>
            <td data-label="Employee">
              <div style="display:flex;align-items:center;gap:10px;">
                <span class="av">{{ $offboarding->employee->initials ?? 'U' }}</span>
                <div>
                  <div style="font-weight:600;">{{ $offboarding->employee->full_name ?? 'Unknown' }}</div>
                  <div style="font-size:11px;color:var(--muted);">{{ $offboarding->employee->position ?? 'N/A'  }}</div>
                  @if($offboarding->employee?->status === 'exited')
                    <span class="badge badge-gray" style="font-size:10px;padding:1px 5px;">Exited</span>
                  @endif
                </div>
              </div>
            </td>
            <td data-label="Resignation Date">{{ $offboarding->resignation_date?->format('d M Y') ?? 'N/A' }}</td>
            <td data-label="Last Working Day">{{ $offboarding->last_working_day?->format('d M Y') ?? 'N/A' }}</td>
            <td data-label="Notice Days">{{ $offboarding->notice_days ?? 'N/A' }}</td>
            <td data-label="Status">
              <div class="offboarding-status">
                <div>
                  @if($offboarding->status === 'initiated')
                    <span class="badge badge-yellow">🔄 Initiated</span>
                  @elseif($offboarding->status === 'settled')
                    <span class="badge badge-green">✅ Settled</span>
                  @elseif($offboarding->status === 'complete')
                    <span class="badge badge-gray">🚪 Complete</span>
                  @else
                    <span class="badge badge-gray">{{ ucfirst($offboarding->status) }}</span>
                </div>
                <div class="offboarding-update-btn">
                  @if($offboarding->status == 'notice_period')
                    @if(\App\Helpers\PermissionHelper::checkPermission('offboarding', 'add'))
                      <button class="btn btn-sm btn-yellow " 
                          data-employee="{{ $offboarding->employee->full_name ?? 'Unknown' }}"
                          data-employee-id="{{ $offboarding->employee_id }}"
                          data-resignation="{{ $offboarding->resignation_date?->format('Y-m-d') }}"
                          data-last-working="{{ $offboarding->last_working_day?->format('Y-m-d') }}"
                          data-offboarding-status="{{ $offboarding->status }}"
                          data-notes="{{ $offboarding->notes }}"
                          data-action="{{ route('admin.offboarding.update', $offboarding) }}"
                          onclick="openUpdateModal(this)">Update</button>
                    @endif 
                    {{-- <span class="badge badge-blue">🕒 Notice Period GG</span> --}}
                  @endif
                  
                  @endif
                </div>
              </div>
            </td>
            <td data-label="FNF Processed">
              @if($offboarding->fnf_processed_at)
                <span class="badge badge-green">✅ {{ $offboarding->fnf_processed_at->format('d M Y') }}</span>
              @else
                <span class="badge badge-red">❌ Pending</span>
              @endif
            </td>
           
             
            <td data-label="Actions">
               @if(\App\Helpers\PermissionHelper::checkPermission('offboarding', 'view'))
              <a href="{{ route("$routePrefix.offboarding.show", $offboarding) }}" class="btn btn-outline btn-xs">👁️ View</a>
                      @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $offboardings->links() }}
    </div>
  </div>
</div>

{{-- Initiate Offboarding Modal --}}
@if(\App\Helpers\PermissionHelper::checkPermission('offboarding', 'add'))
    @include('admin.component-modal.initiate_offboarding')
    @endif

{{-- <div class="modal-overlay" id="initiateOffboardingModal">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Initiate Offboarding</h3>
      <span class="modal-close" onclick="closeModal('initiateOffboardingModal')">&times;</span>
    </div>
    <form method="POST" action="{{ route('admin.offboarding.initiate') }}">
      @csrf
      <div class="modal-body">
        <div class="field" style="grid-column: span 2;">
          <x-employee-select 
            name="employee_id" 
            label="Employee" 
            :selected="old('employee_id')"
          />
          <div class="Offboarding-form">
          
            <div class="field">
                <label class="lbl">Resignation Date</label>
                <input type="date" name="resignation_date" required>
            </div>

            <div class="field">
                <label class="lbl">Last Working Day</label>
                <input type="date" name="last_working_day" required>
            </div>

        </div>


          <div class="field" style="grid-column: span 2;">
            <label class="lbl">Note / Description</label>
            <textarea name="notes" rows="3" placeholder="Enter offboarding notes...">{{ old('notes') }}</textarea>
          </div>

        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('initiateOffboardingModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Initiate Offboarding</button>
      </div>
    </form>
  </div>
</div> --}}
@endsection
