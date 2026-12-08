@extends('layouts.admin')

@section('title', 'FNF Eligibility Check')
@section('page-title', 'FNF Eligibility Check')
@section('page-sub', 'Check employees eligible for full & final settlement')

@section('content')
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>FNF Eligibility Check</h1>
    <p>Employees in notice period or exited eligible for FNF</p>
  </div>
  <a href="{{ route('admin.offboarding.index') }}" class="btn btn-outline">← Back to Offboarding</a>
</div>

@if($employees->count() > 0)
<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">Eligible Employees ({{ $employees->count() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Employee</th>
            <th>Position</th>
            <th>Department</th>
            <th>Status</th>
            <th>FNF Eligible</th>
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
            <td>{{ $emp->position }}</td>
            <td><span class="badge badge-blue">{{ $emp->department }}</span></td>
            <td>
              @if($emp->status === 'notice_period')
                <span class="badge badge-orange">Notice Period</span>
              @elseif($emp->status === 'exited')
                <span class="badge badge-gray">Exited</span>
              @else
                <span class="badge badge-blue">{{ ucfirst($emp->status) }}</span>
              @endif
            </td>
            <td>
              @if($emp->offboarding && $emp->offboarding->fnf_processed_at)
                <span class="badge badge-green">✅ Processed</span>
              @else
                <span class="badge badge-yellow">⏳ Pending</span>
              @endif
            </td>
            <td>
              {{-- @if($emp->offboarding) --}}
              @if(
                    $emp->offboarding &&
                    \App\Helpers\PermissionHelper::checkPermission('offboarding', 'view')
                )
                <a href="{{ route('admin.offboarding.show', $emp->offboarding) }}" class="btn btn-outline btn-xs">View Details</a>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@else
<div class="alert-strip success">
  ✅ No employees currently eligible for FNF.
</div>
@endif
@endsection
