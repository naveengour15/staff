@extends('layouts.admin')

@section('title', 'Access & Roles Management')
@section('page-title', 'Access & Roles Management')
@section('page-sub', 'Manage employee login access and module permissions')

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

   .tbl-wrap td[data-label="Employee"] {
    justify-content: flex-start;
    border-bottom: none;
    padding-bottom: 4px;
  }

  .tbl-wrap td[data-label="Employee"]::before {
    display: none;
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
  }

  /* Checkbox card ke top-right corner mein */
  .tbl-wrap td[data-label="select"] {
    position: absolute;
    top: 26px;
    right: 20px;
    width: auto;
    border: none;
    padding: 0;
    justify-content: flex-end;
  }

  .tbl-wrap td[data-label="select"]::before {
    display: none;
  }

  /* Row ko relative karo taaki checkbox position ho sake */
  .tbl-wrap tbody tr {
    position: relative;
  }
}
</style>
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Access & Roles Management</h1>
    <p>Control employee login access and module permissions</p>
  </div>
  <div style="display:flex;gap:10px;align-items:center;">
    <a href="{{ route('admin.access.create') }}" class="btn btn-primary">+ Create New Access</a>
  </div>
</div>

{{-- Bulk Actions --}}

<div class="card" style="margin-bottom:20px;">
  <div class="card-hdr">
    <span class="card-hdr-title">Bulk Actions</span>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('admin.access.bulk-update') }}" id="bulkActionForm">
      @csrf
      <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <span style="font-weight:600;"><span id="selectedCount">0</span> users selected</span>
        <button type="button" onclick="setBulkAction('enable_login')" class="btn btn-outline btn-xs">✓ Enable Login</button>
        <button type="button" onclick="setBulkAction('disable_login')" class="btn btn-outline btn-xs">✗ Disable Login</button>
        <button type="button" onclick="setBulkAction('activate')" class="btn btn-outline btn-xs">🟢 Activate</button>
        <button type="button" onclick="setBulkAction('deactivate')" class="btn btn-outline btn-xs">🔴 Deactivate</button>
      </div>
      <input type="hidden" name="action" id="bulkAction">
      <div id="bulkUserIds"></div>
    </form>
  </div>
</div>

{{-- Users Table --}}
<div class="card card-02">
  <div class="card-hdr" style="flex-wrap: wrap; gap:10px;">
    <span class="card-hdr-title">Employees ({{ $users->total() }})</span>

        <form action="{{ route('admin.access.index') }}" method="GET" style="display:flex;gap:5px;">
      <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name, email, code..." style="width:100%;padding:7px 12px;font-size:13px;">
      <button type="submit" class="btn btn-yellow btn-sm">Search</button>
      @if(request('search'))
        <a href="{{ route('admin.access.index') }}" class="btn btn-primary btn-sm">Clear</a>
      @endif
    </form>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th style="width:40px;"><input type="checkbox" id="selectAll" onchange="toggleAll(this)"></th>
            <th>Employee</th>
            <th>Mobile</th>
            <th>Role</th>
            <th>Login Method</th>
            <th>Status</th>
            <th>Can Login</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $user)
          <tr>
            <td data-label="select">
              <input type="checkbox" class="user-checkbox" value="{{ $user->id }}" onchange="updateCount()">
            </td>
            <td data-label="Employee">
              <div style="display:flex;align-items:center;gap:10px;">
                <span class="av">{{ $user->initials }}</span>
                <div>
                  <div style="font-weight:600;">{{ $user->name }}</div>
                  <small style="color:#666;">{{ $user->email }}</small>
                </div>
              </div>
            </td>
            <td data-label="Mobile">{{ $user->mobile ?? '—' }}</td>
            <td data-label="Role">
              @if($user->assignedRole)
                <span class="badge badge-blue">{{ $user->assignedRole->name }}</span>
              @else
                <span class="badge badge-yellow">No Role</span>
              @endif
            </td>
            <td data-label="Login Method"> 
              @if($user->shouldUseOtpLogin())
                <span class="badge badge-green">📱 OTP</span>
              @else
                <span class="badge badge-purple">🔑 Password</span>
              @endif
            </td>
            <td data-label="Status">
              @if($user->is_active)
                <span class="badge badge-green">Active</span>
              @else
                <span class="badge badge-red">Inactive</span>
              @endif
            </td>
            <td data-label="Can Login">
              @if($user->can_login)
                <span class="badge badge-green">✓ Yes</span>
              @else
                <span class="badge badge-red">✗ No</span>
              @endif
            </td>
                
            <td data-label="Actions">
              <div style="display:flex;gap:5px; flex-wrap:wrap;">
               
                <a href="{{ route('admin.access.show', $user) }}" class="btn btn-outline btn-xs">Manage Access</a>
               
                
                <form action="{{ route('admin.access.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete access for {{ $user->name }}?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                </form>
           
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $users->links() }}
    </div>
  </div>
</div>

@push('scripts')
<script>
function toggleAll(source) {
  document.querySelectorAll('.user-checkbox').forEach(cb => cb.checked = source.checked);
  updateCount();
}

function updateCount() {
  const count = document.querySelectorAll('.user-checkbox:checked').length;
  document.getElementById('selectedCount').textContent = count;
}

function setBulkAction(action) {
  const checkboxes = document.querySelectorAll('.user-checkbox:checked');
  if (checkboxes.length === 0) {
    alert('Please select at least one user');
    return;
  }

  if (!confirm(`Are you sure you want to ${action.replace('_', ' ')} ${checkboxes.length} users?`)) {
    return;
  }

  document.getElementById('bulkAction').value = action;
  const container = document.getElementById('bulkUserIds');
  container.innerHTML = '';
  checkboxes.forEach(cb => {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'user_ids[]';
    input.value = cb.value;
    container.appendChild(input);
  });
  document.getElementById('bulkActionForm').submit();
}
</script>
@endpush
@endsection
