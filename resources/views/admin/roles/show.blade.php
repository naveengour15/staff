@extends('layouts.admin')

@section('title', 'Role Details - ' . $role->name)
@section('page-title', $role->name)
@section('page-sub', $role->description ?? 'Role details and permissions')

@section('content')
<style>
  @media (max-width: 991px) {
     .card-02{
            background: transparent !important;
            box-shadow: none !important;
        }

        .card-02 .card-body{
           padding: 0;
        }

        .card-02 .card-hdr{
            padding: 14px 0px;
            border-bottom: none;
        }
      .tbl-wrap td:first-child {
        justify-content: flex-start;
        border-bottom: none;
        padding-bottom: 4px;
      }

.tbl-wrap td:first-child::before {
  display: none; /* Role Name label chhupao */
}
  /* Table structure tod do */
  .tbl-wrap table,
  .tbl-wrap thead,
  .tbl-wrap tbody,
  .tbl-wrap tr,
  .tbl-wrap th,
  .tbl-wrap td {
    display: block;
    width: 100%;
  }

  /* Header chhupa do */
  .tbl-wrap thead tr {
    position: absolute;
    top: -9999px;
    left: -9999px;
  }

  /* Har row = ek card */
  .tbl-wrap tbody tr {
    background: var(--w, #fff);
    border: 1.5px solid var(--border, #E0DDD5);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  }

  /* Har cell ke aage label lagao */
  .tbl-wrap td {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 7px 0;
    border: none;
    border-bottom: 1px solid var(--border, #E0DDD5);
    font-size: 13px;
  }

  .tbl-wrap td:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }

  .tbl-wrap td:first-child {
    padding-top: 0;
  }

  /* data-label se label show karo */
  .tbl-wrap td::before {
    content: attr(data-label);
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--muted, #7A7672);
    white-space: nowrap;
    flex-shrink: 0;
  }

  /* Action buttons wrap */
  .tbl-wrap td:last-child {
    flex-wrap: wrap;
    justify-content: flex-end;
  }
}
</style>
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>{{ $role->name }}</h1>
    <p>{{ $role->description ?? 'No description' }}</p>
  </div>
  <div style="display:flex;gap:10px;">
    @if(!$role->is_system)
      <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-primary">✏️ Edit Role</a>
    @endif
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline">← Back to Roles</a>
  </div>
</div>

{{-- Role Info Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:20px;margin-bottom:20px;">
  <div class="stat-card">
    <div class="stat-label">Role Slug</div>
    <div class="stat-val" style="font-size:14px;">{{ $role->slug }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Hierarchy Level</div>
    <div class="stat-val" style="color:var(--blue);">{{ $role->hierarchy_level }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Permissions</div>
    <div class="stat-val" style="color:var(--green);">{{ $role->permissions->count() }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Assigned Users</div>
    <div class="stat-val" style="color:var(--yd);">{{ $role->adminUsers->count() }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Status</div>
    <div class="stat-val">
      @if($role->is_active)
        <span class="badge badge-green">Active</span>
      @else
        <span class="badge badge-red">Inactive</span>
      @endif
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-label">System Role</div>
    <div class="stat-val">
      @if($role->is_system)
        <span class="badge badge-purple">🔒 Yes</span>
      @else
        <span class="badge badge-yellow">No</span>
      @endif
    </div>
  </div>
</div>

{{-- Assigned Users --}}
<div class="card card-02" style="margin-bottom:20px;">
  <div class="card-hdr">
    <span class="card-hdr-title">👥 Assigned Users ({{ $role->adminUsers->count() }})</span>
  </div>
  <div class="card-body">
    @if($role->adminUsers->count() > 0)
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>User</th>
              <th>Email</th>
              <th>Status</th>
              <th>Last Login</th>
            </tr>
          </thead>
          <tbody>
            @foreach($role->adminUsers as $user)
            <tr>
              <td data-label="User">
                <div style="display:flex;align-items:center;gap:10px;">
                  <span class="av" style="width:32px;height:32px;font-size:12px;">{{ $user->initials }}</span>
                  <div>
                    <div style="font-weight:600;">{{ $user->name }}</div>
                    @if($user->mobile)
                      <small style="color:var(--muted);">{{ $user->mobile }}</small>
                    @endif
                  </div>
                </div>
              </td>
              <td data-label="Email">{{ $user->email }}</td>
              <td data-label="Status">
                @if($user->is_active)
                  <span class="badge badge-green">Active</span>
                @else
                  <span class="badge badge-red">Inactive</span>
                @endif
              </td data-label="Last Login">
              <td>{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div style="text-align:center;padding:30px;color:var(--muted);">
        No users assigned to this role.
      </div>
    @endif
  </div>
</div>

{{-- Assigned Permissions --}}
<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">🔑 Assigned Permissions ({{ $role->permissions->count() }})</span>
  </div>
  <div class="card-body">
    @php
      $groupedPermissions = $role->permissions->groupBy('group');
    @endphp
    
    @foreach($groupedPermissions as $group => $perms)
    <div style="margin-bottom:20px;">
      <h3 style="font-size:14px;font-weight:700;margin-bottom:12px;text-transform:uppercase;color:var(--muted);border-bottom:2px solid var(--border);padding-bottom:8px;">
        {{ ucwords(str_replace('-', ' ', $group)) }}
      </h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(250px, 1fr));gap:8px;">
        @foreach($perms as $perm)
        <div style="display:flex;align-items:center;gap:8px;padding:10px;background:var(--g1);border-radius:6px;">
          @if($perm->is_active)
            <span style="color:var(--green);">✅</span>
          @else
            <span style="color:var(--red);">❌</span>
          @endif
          <div>
            <div style="font-weight:500;font-size:13px;">{{ $perm->name }}</div>
            <small style="color:var(--muted);">{{ ucfirst($perm->action) }} → {{ ucfirst($perm->module) }}</small>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endforeach

    @if($role->permissions->count() == 0)
      <div style="text-align:center;padding:30px;color:var(--muted);">
        No permissions assigned to this role.
      </div>
    @endif
  </div>
</div>
@endsection
