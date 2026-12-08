@extends('layouts.admin')

@section('title', 'Permissions Management')
@section('page-title', 'Permissions Management')
@section('page-sub', 'View and manage system permissions')

@section('content')
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Permissions Management</h1>
    <p>Manage system permissions for roles and users</p>
  </div>
  <a href="{{ route('admin.roles.index') }}" class="btn btn-outline">← Back to Roles</a>
</div>

{{-- Stats Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:20px;margin-bottom:20px;">
  <div class="stat-card">
    <div class="stat-label">Total Permissions</div>
    <div class="stat-val">{{ $permissions->total() }}</div>
    <div class="stat-sub">System permissions defined</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Active Permissions</div>
    <div class="stat-val" style="color:var(--green);">{{ $permissions->where('is_active', true)->count() }}</div>
    <div class="stat-sub">Currently enabled</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Modules</div>
    <div class="stat-val" style="color:var(--blue);">{{ $permissions->pluck('module')->unique()->count() }}</div>
    <div class="stat-sub">Different modules</div>
  </div>
</div>

{{-- Permissions Table --}}
<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">All Permissions ({{ $permissions->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Permission Name</th>
            <th>Module</th>
            <th>Action</th>
            <th>Group</th>
            <th>Status</th>
            <th>Assigned Roles</th>
          </tr>
        </thead>
        <tbody>
          @foreach($permissions as $permission)
          <tr>
            <td>
              <div style="font-weight:600;">{{ $permission->name }}</div>
              <small style="color:var(--muted);">{{ $permission->description }}</small>
            </td>
            <td>
              <span class="badge badge-blue">{{ ucfirst($permission->module) }}</span>
            </td>
            <td>
              <span class="badge badge-purple">{{ ucfirst($permission->action) }}</span>
            </td>
            <td>{{ ucwords(str_replace('-', ' ', $permission->group)) }}</td>
            <td>
              @if($permission->is_active)
                <span class="badge badge-green">Active</span>
              @else
                <span class="badge badge-red">Inactive</span>
              @endif
            </td>
            <td>
              @if($permission->roles->count() > 0)
                <span style="font-size:12px;">{{ $permission->roles->pluck('name')->join(', ', ' & ') }}</span>
              @else
                <span style="color:var(--muted);font-size:12px;">Not assigned</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $permissions->links() }}
    </div>
  </div>
</div>
@endsection
