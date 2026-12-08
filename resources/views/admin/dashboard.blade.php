@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-sub', 'Overview')

@section('content')

<style>
  .alert-strip {
    display: inline-block;
  }

  .admin-quick-action{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:12px;
    margin-top:4px;
  }


  @media(max-width:767px){
    .admin-health-info{
          grid-template-columns: 1fr !important;
    }

    .admin-quick-action{
      grid-template-columns: repeat(2,1fr);
    }
  }
</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>{{ getGreeting() }}, {{ auth()->user()->name }} 👋</h1>
    <p>Here's what needs your attention today · {{ now()->format('l, d F Y') }}</p>
  </div>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('admin.employees.create') }}" class="btn btn-yellow">＋ Add Employee</a>
    @php
      $user = auth()->user();

      $isSuperAdmin = $user->isSuperAdmin();
    @endphp
    {{-- @if($isSuperAdmin)
    <a href="{{ route('superadmin.fsr.dashboard') }}" class="btn btn-primary" style="background:#E8521A;color:#fff;border:none;">FSR Dashboard</a>
    @endif --}}

    {{-- ******service center redirect*********** --}}
    @if($isSuperAdmin)
        <a href="{{ route('service-center.admin.dashboard') }}" class="btn btn-primary header-btn" style="white-space: nowrap;">
              Service Center
        </a>
      @endif
    {{-- **************************************** --}}
  </div>
</div>

{{-- Alerts --}}
<!-- @if($stats['compliance_gaps'] > 0)
<div class="alert-strip danger">
  ⚠️ <strong>{{ $stats['compliance_gaps'] }} employees</strong> have critical compliance gaps (missing NDA, Police Verification, or signed policies). Immediate action required.
</div>
@endif -->

<!-- @if($probation_due->count() > 0)
<div class="alert-strip warn">
  📅 <strong>{{ $probation_due->count() }} employees</strong> have 90-day probation reviews due within the next 30 days.
</div>
@endif

@if(now()->lt($payroll_deadline))
<div class="alert-strip info">
  💰 <strong>Payroll cycle closes in {{ now()->diffInDays($payroll_deadline) }} days.</strong>
  {{ $pending_ta->count() }} TA claims pending approval.
</div>
@endif -->

{{-- Stats --}}
<div class="stat-grid">
<div class="stat-card">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
    <div class="stat-label">Total Employees</div>
    <div class="stat-val">{{ $stats['working_employees'] }}</div>
    <div class="stat-sub">Total · as of today</div>
  </div>
    <div class="stat-card">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
    <div class="stat-label">Active Employees</div>
    <div class="stat-val">{{ $stats['active_employees'] }}</div>
    <div class="stat-sub">Active · as of today</div>
  </div>
   <div class="stat-card blue">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🎯</div>
    <div class="stat-label">On Probation</div>
    <div class="stat-val" style="color:var(--blue);">{{ $stats['probation'] }}</div>
    <div class="stat-sub">On Probation · as of today</div>
  </div>
      <div class="stat-card">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
    <div class="stat-label">Notice Period</div>
    <div class="stat-val">{{ $stats['notice_period'] }}</div>
    <div class="stat-sub">Notice Period · as of today</div>
  </div>
        <div class="stat-card">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
    <div class="stat-label">Exited</div>
    <div class="stat-val">{{ $stats['exited'] }}</div>
    <div class="stat-sub">Exited · as of today</div>
  </div>
  <div class="stat-card red">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
    <div class="stat-label">Compliance Gaps</div>
    <div class="stat-val" style="color:var(--red);">{{ $stats['compliance_gaps'] }}</div>
    <div class="stat-sub">Documents missing or unsigned</div>
  </div>
  <div class="stat-card green">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">✅</div>
    <div class="stat-label">Fully Onboarded</div>
    <div class="stat-val" style="color:var(--green);">{{ $stats['fully_onboarded'] }}</div>
    <div class="stat-sub">All formalities complete</div>
  </div>
   <div class="stat-card">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
    <div class="stat-label"> All Employees</div>
    <div class="stat-val">{{ $stats['total_employees'] }}</div>
    <div class="stat-sub">All · as of today</div>
  </div>
</div>

<div class="admin-health-info" style="display:grid;grid-template-columns:1.4fr 1fr;gap:16px;">
  {{-- Recent Activity --}}
  <div class="card">
    <div class="card-hdr">
      <div class="card-hdr-title">Recent Activity</div>
      <span style="font-size:11px;color:var(--muted);">
        @if(count($recent_activities) > 0 && $recent_activities[0]->performed_at->isToday())
          Today's activities
        @else
          Last 10 actions
        @endif
      </span>
    </div>
    <div class="card-body" style="padding:14px 20px; max-height: 400px; overflow-y: auto;">
      @forelse($recent_activities as $log)
      <div style="display:flex;gap:14px;padding:8px 0;border-bottom:1px solid var(--g2);">
        <div style="width:28px;height:28px;border-radius:50%;background:var(--y);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0;">
          {{ strtoupper(substr($log->adminUser->name ?? 'SY', 0, 2)) }}
        </div>
        <div>
          <div style="font-size:13px;font-weight:600;"> {{ $log->adminUser->name ?? 'System' }} · {{ $log->performed_at->diffForHumans() }}</div>
          <div style="font-size:11px;color:var(--muted);">
          {{ $log->action }}  
          </div>
        </div>
      </div>
      @empty
      <div style="text-align:center;padding:20px;color:var(--muted);font-size:13px;">No activity yet.</div>
      @endforelse
    </div>

    {{-- **************Probation status start************ --}}

<div class="card-body" style="padding:14px 20px; max-height:400px; overflow-y:auto;">
  @forelse($expired_probation_employees as $emp)
  @php
      $endDate = \Carbon\Carbon::parse($emp->probation_end_date);
      $diff = abs((int) now()->diffInDays($endDate)); // ✅ Integer cast - no decimals
      $statusText = $diff > 0 ? "{$diff} days overdue" : "Expired Today";
  @endphp
  <div style="display:flex; gap:14px; padding:8px 0; border-bottom:1px solid var(--g2); align-items:center;">
    <div style="width:28px; height:28px; border-radius:50%; background:var(--y); display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:700; flex-shrink:0;">
      {{ strtoupper(substr($emp->full_name ?? 'EM', 0, 2)) }}
    </div>
    
    <div style="flex:1; min-width:0;">
      <div style="font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
        {{ $emp->full_name }}
        <span style="font-size:11px; color:var(--muted); font-weight:400;"> · {{ $endDate->format('d M Y') }}</span>
      </div>
      <div style="font-size:11px; color:#dc3545; font-weight:500;">
        ⚠️ Probation expired {{ $statusText }}
      </div>
    </div>

   <button type="button" 
              onclick="openConfirmModal({{ $emp->id }}, '{{ addslashes($emp->employee_code) }}', '{{ addslashes($emp->full_name) }}','{{ $endDate->format('d M Y') }}')" 
              style="padding:6px 14px; background:var(--y); color:var(--w); border:none; border-radius:4px; font-size:12px; font-weight:500; cursor:pointer; white-space:nowrap; flex-shrink:0;">
         Confirm
      </button>
  </div>

  @empty
  
  @endforelse
  @include('admin.common.probation')
  
    

</div>


    {{-- **************Probation status end************ --}}
    
  </div>

  {{-- Compliance Health --}}
  <div class="card">
    <div class="card-hdr"><div class="card-hdr-title">Compliance Health</div></div>
    <div class="card-body">
      @php $total = \App\Models\Employee::count() ?: 1; @endphp
      @foreach($compliance_health as $key => $pair)
      @php [$done, $all] = $pair; $pct = $all > 0 ? round(($done/$all)*100) : 0; @endphp
      <div style="margin-bottom:10px;">
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px;">
          <span>{{ ucwords(str_replace('_', ' ', $key)) }}</span>
          <span style="font-weight:700;">{{ $done }}/{{ $all }}</span>
        </div>
        <div class="prog-bar">
          <div class="prog-fill {{ $pct < 50 ? 'red' : ($pct < 80 ? 'yellow' : '') }}" style="width:{{ $pct }}%"></div>
        </div>
      </div>
      @endforeach

      @include('admin.common.birthdays')
    </div>
  </div>
</div>

{{-- Quick Actions --}}
<div class="admin-quick-action">
  <a href="{{ route('admin.employees.create') }}" style="background:var(--k);color:var(--y);border-radius:10px;padding:16px;text-align:center;text-decoration:none;display:block;">
    <div style="font-size:24px;margin-bottom:6px;">＋</div>
    <div style="font-family:'Syne',sans-serif;font-size:12px;font-weight:700;">Add Employee</div>
  </a>
  <a href="{{ route('admin.compliance.index') }}" style="background:var(--redl);color:var(--red);border-radius:10px;padding:16px;text-align:center;text-decoration:none;display:block;border:1px solid #f5c0c0;">
    <div style="font-size:24px;margin-bottom:6px;">⚠️</div>
    <div style="font-family:'Syne',sans-serif;font-size:12px;font-weight:700;">Fix Compliance</div>
  </a>
  <a href="{{ route('admin.payroll.index') }}" style="background:var(--yl);color:var(--yd);border-radius:10px;padding:16px;text-align:center;text-decoration:none;display:block;border:1px solid var(--y);">
    <div style="font-size:24px;margin-bottom:6px;">💰</div>
    <div style="font-family:'Syne',sans-serif;font-size:12px;font-weight:700;">Process Payroll</div>
  </a>
  <a href="{{ route('admin.communication.index') }}" style="background:var(--bluel);color:var(--blue);border-radius:10px;padding:16px;text-align:center;text-decoration:none;display:block;border:1px solid #c0d4ff;">
    <div style="font-size:24px;margin-bottom:6px;">📢</div>
    <div style="font-family:'Syne',sans-serif;font-size:12px;font-weight:700;">Broadcast</div>
  </a>
</div>

{{-- Status Update Modal --}}
<div id="statusModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:white;border-radius:12px;padding:24px;max-width:400px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
    <h3 style="margin:0 0 8px;font-size:18px;">Update Document Status</h3>
    <p style="color:var(--muted);font-size:13px;margin:0 0 16px;" id="modalDocType"></p>
    
    <form id="statusForm" method="POST">
      @csrf
      @method('PATCH')
      
      <label class="lbl" style="display:block;margin-bottom:8px;font-size:13px;font-weight:600;">Status</label>
      <select name="status" id="statusSelect" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;margin-bottom:16px;font-size:14px;">
        <option value="uploaded">📄 Uploaded (Pending Review)</option>
        <option value="verified">✅ Verified</option>
        <option value="rejected">❌ Rejected</option>
      </select>
 
      <div id="rejectionReasonField" style="display:none;margin-bottom:16px;">
        <label class="lbl" style="display:block;margin-bottom:8px;font-size:13px;font-weight:600;">Rejection Reason (Optional)</label>
        <textarea name="rejection_reason" id="rejectionReason" rows="3" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;resize:vertical;" placeholder="Provide reason for rejection..."></textarea>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="button" onclick="closeStatusModal()" class="btn btn-outline" style="flex:1;">Cancel</button>
        <button type="submit" class="btn btn-primary" style="flex:1;">Update Status</button>
      </div>
    </form>
  </div>
</div>



<div class="card" style="margin-top: 20px">
  <div class="card-hdr">
    <span class="card-hdr-title">
      Pending Employee Documents ({{ $documents->flatten()->count() }})
    </span>
  </div>

  <div class="card-body">

    @forelse($documents as $employeeId => $docs)
      @php
        $employee = $docs->first()->employee;
      @endphp

      {{-- EMPLOYEE CARD --}}
      <div style="border:1px solid var(--g2);border-radius:10px;margin-bottom:18px;overflow:hidden;">

        {{-- Employee Header --}}
        <div style="display:flex;align-items:center;gap:12px;padding:12px;background:#f9f9f9;border-bottom:1px solid var(--g2);">

       
          {{-- Name --}}
          <div>
            <div style="font-weight:700;">
              {{ $employee?->full_name }}
            </div>
            <div style="font-size:12px;color:var(--muted);">
              Employee ID: {{ $employee?->id }}
            </div>
          </div>
        </div>

        {{-- DOCUMENT ROWS --}}
        @foreach($docs->groupBy('type') as $type => $typeDocs)
        
          @php $doc = $typeDocs->first(); 
            $allDocs = $typeDocs
              ->where('type', $type)
              ->where('employee_id', $doc->employee_id);
          @endphp
          <div style="display:grid;grid-template-columns:90px 1fr 140px 140px 140px;gap:10px;align-items:center;padding:12px;border-bottom:1px solid #eee;">
            <div>
             @foreach($allDocs as $doclist)
              
                @php
                  $ext = strtolower(pathinfo($doclist->original_name, PATHINFO_EXTENSION));
                  $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                  $url = null;
                  try {
                      if ($isImage && config('filesystems.disks.s3.bucket')) {
                          $url = Storage::disk('s3')->url($doclist->file_path);
                      }
                  } catch (\Exception $e) {
                      $url = null;
                  }
                @endphp
                <a href="{{ route('admin.employees.documents.download', $doclist->id) }}" target="_blank" titile="{{ $doc->original_name }}" style="text-decoration:none;color:inherit;">
                  
                  @if($isImage && $url)
                   
                           <img src="{{ $url }}" style="width:60px;height:60px;object-fit:cover;border-radius:6px;cursor:pointer;">
                @else
                    <div style="width:60px;height:60px;display:flex;align-items:center;justify-content:center;background:#eee;border-radius:6px;">
                        📄
                    </div>
                  
                @endif
                </a>
               
            @endforeach  
              </div>

            {{-- Type --}}
            <div>
              <div style="font-weight:600;">
                {{ ucfirst(str_replace('_',' ',$doc->type)) }}
              </div>

               <div>
              
              @if($doc->status == 'verified')
                <span class="badge badge-green">Verified</span>
              @elseif($doc->status == 'uploaded')
                <span class="badge badge-yellow">Pending Review</span>
              @elseif($doc->status == 'pending')
                <span class="badge badge-yellow">Pending</span>
              @elseif($doc->status == 'rejected')
                <span class="badge badge-yellow">Rejected</span>
              @else
                <span class="badge badge-gray">{{ $doc->status }}</span>
              @endif
            </div>
             <div style="font-size:12px;">
              {{ $doc->created_at->format('d M Y') }}
            </div>
            </div>
           
            {{-- Action --}}
            <div style="display:flex;gap:6px;">
                <button onclick="openStatusModal({{ $doc->id }}, '{{ $doc->type }}', '{{ $doc->status }}')"
                    class="btn btn-xs"
                    style="background:var(--black);color:var(--white);border:none;">
                    ✏️ Update Status
                </button>
            </div>
          </div>
        @endforeach
      </div>
    @empty
      <div class="alert-strip info">
        No pending documents found.
      </div>
    @endforelse

  </div>
</div>

<div id="imagePreviewModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;
background:rgba(0,0,0,0.85);z-index:2000;align-items:center;justify-content:center;">

  <span onclick="closeImage()" 
        style="position:absolute;top:20px;right:30px;font-size:32px;color:#fff;cursor:pointer;">
        &times;
  </span>

  <img id="previewImg" style="max-width:90%;max-height:90%;border-radius:10px;">
</div>

@endsection

@push('scripts')
<script>
function openStatusModal(docId, docType, currentStatus) {
  document.getElementById('statusModal').style.display = 'flex';
  document.getElementById('modalDocType').textContent = 'Document: ' + docType.replace(/_/g, ' ').toUpperCase();
  document.getElementById('statusForm').action = '/admin/employees/documents/' + docId + '/status';
  document.getElementById('statusSelect').value = currentStatus;
  
  // Show/hide rejection reason field
  toggleRejectionReason(currentStatus);
  
  // Listen for status change
  document.getElementById('statusSelect').addEventListener('change', function() {
    toggleRejectionReason(this.value);
  });
}

function closeStatusModal() {
  document.getElementById('statusModal').style.display = 'none';
  document.getElementById('statusForm').reset();
}

function toggleRejectionReason(status) {
  const field = document.getElementById('rejectionReasonField');
  if (status === 'rejected') {
    field.style.display = 'block';
    document.getElementById('rejectionReason').setAttribute('required', 'required');
  } else {
    field.style.display = 'none';
    document.getElementById('rejectionReason').removeAttribute('required');
  }
}

// Close modal on outside click
document.getElementById('statusModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeStatusModal();
  }
});

function openImage(src) {
  document.getElementById('imagePreviewModal').style.display = 'flex';
  document.getElementById('previewImg').src = src;
}

function closeImage() {
  document.getElementById('imagePreviewModal').style.display = 'none';
}

</script>
@endpush
