@extends('layouts.admin')

@section('title', 'Probation Reviews')
@section('page-title', 'Probation Reviews')
@section('page-sub', 'Manage employees on probation')

@section('content')
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Probation Reviews</h1>
    <p>Review and confirm employees completing probation period</p>
  </div>
  <a href="{{ route('admin.performance.index') }}" class="btn btn-outline">← Back to Performance</a>
</div>

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">Employees on Probation ({{ $employees->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Employee</th>
            <th>Position</th>
            <th>Department</th>
            <th>Date of Joining</th>
            <th>Probation Ends</th>
            <th>Days Remaining</th>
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
            <td>{{ $emp->date_of_joining?->format('d M Y') ?? 'N/A' }}</td>
            <td>{{ $emp->probation_end_date?->format('d M Y') ?? 'N/A' }}</td>
            <td>
              @if($emp->probation_end_date)
                {{ max(0, now()->diffInDays($emp->probation_end_date, false)) }} days
              @else
                N/A
              @endif
            </td>
            <td>
                {{-- @if(auth()->user()->role_id == 1 || optional($modulePermission)->edit) --}}
         
                {{-- @php
                    $manageableIds = \App\Helpers\PermissionHelper::getManageableEmployeeIds();
                @endphp

                @if(
                    \App\Helpers\PermissionHelper::checkPermission('performance', 'edit')
                    && in_array($emp->id, $manageableIds)
                ) --}}

               @if(\App\Helpers\PermissionHelper::checkPermission('performance', 'edit')) 
              <form method="POST" action="{{ route('admin.performance.probation.review', $emp) }}" style="display:inline;">
                @csrf
                <input type="hidden" name="status" value="active">
                <input type="hidden" name="confirmed_at" value="{{ now()->toDateString() }}">
                <button type="submit" class="btn btn-green btn-xs">✅ Confirm Employment</button>
              </form>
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
@endsection
