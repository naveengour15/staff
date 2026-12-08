@extends('layouts.admin')

@section('title', 'Offboarding Details')
@section('page-title', 'Offboarding Details')
@section('page-sub', $offboarding->employee->full_name ?? 'Employee')

@section('content')
<style>
  .offboarding-info{
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
  }

  @media(max-width:991px){
    .offboarding-info{
    grid-template-columns: repeat(1, 1fr);
  }
  }
</style>
   @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Offboarding Details</h1>
    <p>{{ $offboarding->employee->full_name ?? 'Unknown ' }} - {{ $offboarding->employee->position ?? 'N/A' }}</p>
  </div>
  <a href="{{ route("$routePrefix.offboarding.index") }}" class="btn btn-outline">← Back to Offboarding</a>
</div>

<div class="offboarding-info">
  <div class="card">
    <div class="card-hdr">
      <span class="card-hdr-title">Offboarding Information</span>
      <span class="badge {{ $offboarding->status === 'settled' ? 'badge-green' : 'badge-yellow' }}">
        {{ ucfirst($offboarding->status) }}
      </span>
    </div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Resignation Date</div>
          <div style="font-size:14px;font-weight:600;">{{ $offboarding->resignation_date?->format('d M Y') ?? 'N/A' }}</div>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Last Working Day</div>
          <div style="font-size:14px;font-weight:600;">{{ $offboarding->last_working_day?->format('d M Y') ?? 'N/A' }}</div>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Notice Period (Days)</div>
          <div style="font-size:14px;">{{ $offboarding->notice_days ?? 'N/A' }}</div>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Initiated By</div>
          <div>{{ $offboarding->initiated_by }}</div>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Asset Return Status</div>
          <div>{{ $offboarding->assets_returned ? '✅ Returned' : '❌ Pending' }}</div>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Exit Interview</div>
          <div>{{ $offboarding->exit_interview_done ? '✅ Completed' : '❌ Pending' }}</div>
        </div>

         @if($offboarding->notes)
          <div style="margin-top:20px;">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">
              Notes / Description
            </div>
            <div style="font-size:14px;line-height:1.6;background:#f8f9fa;padding:12px;border-radius:6px;">
              {{ $offboarding->notes }}
            </div>
          </div>
        @endif
      </div>

      @if($offboarding->fnf_processed_at)
      <div class="alert-strip success">
        ✅ FNF was processed on {{ $offboarding->fnf_processed_at->format('d M Y, h:i A') }}
      </div>
      @else
      <div class="alert-strip warn">
        ⚠️ FNF settlement is still pending
      </div>
      @endif
    </div>
  </div>

  <div>
    <div class="card">
      <div class="card-hdr">
        <span class="card-hdr-title">Employee Details</span>
      </div>
      <div class="card-body">
        <div style="text-align:center;margin-bottom:16px;">
          <div style="width:60px;height:60px;border-radius:50%;background:var(--y);display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:22px;font-family:'Syne',sans-serif;">
            {{ $offboarding->employee->initials ?? 'U' }}
          </div>
        </div>
        <div style="text-align:center;">
          <div style="font-weight:700;font-size:16px;">{{ $offboarding->employee->full_name ?? 'N/A'}}</div>
          <div style="font-size:12px;color:var(--muted);margin-top:4px;">{{ $offboarding->employee->position ?? 'N/A' }}</div>
          <div style="font-size:12px;color:var(--muted);">{{ $offboarding->employee->department ?? 'N/A' }}</div>
          <div style="font-size:12px;color:var(--muted);margin-top:4px;">{{ $offboarding->employee->email ?? 'N/A' }}</div>
        </div>
      </div>
    </div>

   

    {{-- @if(!$offboarding->fnf_processed_at) --}}
    @if(
    !$offboarding->fnf_processed_at &&
    \App\Helpers\PermissionHelper::checkPermission('offboarding', 'edit')
    )
    <div class="card" style="margin-top:18px;">
      <div class="card-hdr">
        <span class="card-hdr-title">FNF Actions</span>
      </div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.offboarding.fnf.approve', $offboarding) }}">
          @csrf
          <button type="submit" class="btn btn-green" style="width:100%;">✅ Approve FNF Settlement</button>
        </form>
      </div>
    </div>
    @endif


  </div>
</div>
@endsection
