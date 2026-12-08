@extends('layouts.admin')

@section('title', 'Onboarding Tracker')
@section('page-title', 'Onboarding Tracker')
@section('page-sub', 'Track employee onboarding progress')

@section('content')

<style>
  .onboarding-filter-form{
    display:flex;
    align-items: flex-end;
    gap: 10px;
  }

  .onboarding-flter-btn{
    display: flex;
    gap: 10px;
  }

  .onboarding-input-fields{
    width:100%;
    display:grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
  }

  @media(max-width:1199px){
     .onboarding-input-fields{
    grid-template-columns: repeat(2, 1fr);
   }
    .onboarding-filter-form {
      flex-wrap: wrap;
    }
  }

   @media (max-width:991px){
        .tbl-wrap {
            overflow-x:hidden;
        }
        .position-name{
          justify-content: end;
        }
        .tbl-wrap table,
        .tbl-wrap thead,
        .tbl-wrap tbody,
        .tbl-wrap th,;
        .tbl-wrap td,
        .tbl-wrap tr{
          display:block;
          width:100%;
        }

      .tbl-wrap thead{
        display:none;
      }

      .tbl-wrap tbody{
        display:flex;
        flex-direction:column;
        gap:14px;
      }

      .tbl-wrap tr{
        background:var(--w);
        border:1px solid #e5e7eb;
        border-radius:14px;
        padding:14px;
        box-shadow:0 2px 10px rgba(0,0,0,.05);
      }

      .tbl-wrap td{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:12px;
        padding:10px 0;
        border:none;
        border-bottom:1px dashed #e5e7eb;
        font-size:14px;
      }

      .tbl-wrap td:last-child{
        border-bottom:none;
        padding-bottom:0;
      }

      .tbl-wrap td::before{
        content:attr(data-label);
        font-weight:700;
        /* min-width:120px; */
        color:#111827;
      }

      /* Employee row left side same */
      .tbl-wrap td:first-child{
        justify-content:flex-start;
        align-items:center;
      }

      .tbl-wrap td:first-child::before{
        display:none;
      }

      .tbl-wrap td:last-child > div{
        flex-wrap:wrap;
        justify-content:flex-end;
      }
      .tbl-wrap td{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:12px;
      }

      .tbl-wrap td[data-label="Position"]{
        align-items:center;
      }

      .tbl-wrap td[data-label="Position"] .position-name{
        margin-left:auto;
        text-align:right;
      }
  }

  @media(max-width:575px){
    .onboarding-input-fields {
      grid-template-columns: repeat(1, 1fr);
    }
    .onboarding-flter-btn {
    width: 100%;
    }
     .onboarding-flter-btn .btn{
    width: 50%;
    justify-content: center;
    }
  }
</style>


<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Onboarding Tracker</h1>
    <p>Monitor and manage pending employee onboarding</p>
  </div>
</div>

<div class="card" style="margin-bottom: 20px;">
  <div class="card-body">
    <form method="GET" action="{{ route('admin.onboarding.index') }}" class="onboarding-filter-form">
      <div class="onboarding-input-fields">
      <div class="field">
        <label class="lbl">Search Name / Email</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
      </div>
      <div class="field">
        <label class="lbl">Department</label>
        <select name="department" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
          <option value="">All Departments</option>
          @foreach($departments as $dept)
              <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label class="lbl">Position</label>
        <select name="position" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
          <option value="">All Positions</option>
          @foreach($roles as $role)
              <option value="{{ $role->id }}" {{ request('position') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label class="lbl">Status</label>
        <select name="status" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
          <option value="">All Statuses</option>
          <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="probation" {{ request('status') == 'probation' ? 'selected' : '' }}>On Probation</option>
          <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
      </div>
       </div>
      <div class="onboarding-flter-btn">
        <button type="submit" class="btn btn-primary" style="padding: 8px 16px;">Filter</button>
        <a href="{{ route('admin.onboarding.index') }}" class="btn btn-outline" style="padding: 8px 16px;">Clear</a>
      </div>
    </form>
  </div>
</div>

@if($employees->count() > 0)
<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">Pending Onboarding ({{ $employees->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Employee</th>
            <th>Position</th>
            <th>Department</th>
            <th>DOJ</th>
            <th>Status</th>
            <th>Onboarding Token</th>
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
            <td data-label="DOJ">{{ $emp->date_of_joining?->format('d M Y') ?? 'N/A' }}</td>
            <td data-label="status">
              @if($emp->onboarding_completed_at)
                <span class="badge badge-green">✅ Completed</span>
              @elseif($emp->status === 'probation')
                <span class="badge badge-yellow">🔄 On Probation</span>
              @else
                <span class="badge badge-orange">⏳ Pending</span>
              @endif
            </td>
            {{-- <td><code style="font-size:11px;background:var(--g1);padding:2px 6px;border-radius:4px;">{{ substr($emp->onboarding_token ?? 'N/A', 0, 12) }}...</code></td> --}}
            <td data-label="token">
                <code style="font-size:11px;background:var(--g1);padding:2px 6px;border-radius:4px;">
                    {{ optional($emp->created_at)->format('d M Y') }}
                </code>
            </td>
            <td data-label="action">
              <div style="display:flex;gap:6px;">
                @if(!$emp->onboarding_completed_at)
                  {{-- @if(\App\Helpers\PermissionHelper::checkPermission('onboarding-tracker', 'edit')) --}}
                <form method="POST" action="{{ route('admin.onboarding.remind', $emp) }}">
                  @csrf
                  <button type="submit" class="btn btn-outline btn-xs">📧 Send Reminder</button>
                </form>
                 {{-- @endif --}}
                    {{-- @if(\App\Helpers\PermissionHelper::checkPermission('onboarding-tracker', 'edit')) --}}
                <form method="POST" action="{{ route('admin.onboarding.complete', $emp) }}">
                  @csrf
                  <button type="submit" class="btn btn-green btn-xs">✅ Mark Complete</button>
                </form>
                {{-- @endif --}}
                 @endif
                   {{-- @if(\App\Helpers\PermissionHelper::checkPermission('employees', 'view')) --}}
                <a href="{{ route('admin.employees.show', $emp->id) }}" class="btn btn-primary btn-xs">
                  👁 View 
                </a>
                  {{-- @endif --}}
                </div>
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
@else
<div class="alert-strip success">
  ✅ All employees have completed their onboarding!
</div>
@endif
@endsection
