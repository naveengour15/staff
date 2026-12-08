@extends('layouts.admin')

@section('title', 'client contacts')
@section('page-title', 'Client Contact Management')
@section('page-sub', 'Manage client contact information')

@section('content')
<style>
  @media (max-width: 991px) {
  .tbl-wrap {
    overflow-x: unset;
  }

  .tbl-wrap table {
    min-width: unset;
    width: 100%;
  }

  .tbl-wrap table,
  .tbl-wrap thead,
  .tbl-wrap tbody,
  .tbl-wrap tr {
    display: block;
  }

  .tbl-wrap thead {
    display: none;
  }

  .tbl-wrap tbody tr {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    margin-bottom: 14px;
    padding: 12px 14px;
    background: #fff;
  }

  .tbl-wrap tbody td:first-child {
    display: flex;
    align-items: start;
    justify-content: flex-start;
    padding: 0px 0px 10px 0px;
    flex-direction: column;
    gap: 5px;
    margin-bottom: 6px;
    border-bottom: 1px solid #e5e7eb;
  }

  .tbl-wrap tbody td:first-child::before {
    display: none;
  }

  .tbl-wrap tbody td:not(:first-child) {
    display: flex;
    justify-content: space-between;
    align-items: start;
    padding: 8px 0;
    border-bottom: 0.5px solid #f3f4f6;
    font-size: 13px;
    gap: 8px;
  }

  .tbl-wrap tbody td:not(:first-child):last-child {
    border-bottom: none;
  }

  .tbl-wrap tbody td:not(:first-child)::before {
    content: attr(data-label);
    font-size: 12px;
    color: #6b7280;
    font-weight: 600;
    white-space: nowrap;
    padding-top: 3px;
  }

  .tbl-wrap tbody td:not(:first-child) > * {
        flex-wrap: wrap;
        justify-content: end;
  }
}
</style>
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Client Contact Management</h1>
    <p>Manage client contact information and relationships</p>
  </div>
  <div style="display:flex; flex-wrap:wrap; gap:10px;">
    <form method="POST" action="{{ route('admin.departments.sync-counts') }}" style="display:inline;">
      @csrf
      <button type="submit" class="btn btn-outline">🔄 Sync Employee Counts</button>
    </form>
    <a href="{{ route('admin.departments.create') }}" class="btn btn-yellow">+ Add Department</a>
  </div>
</div>

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">Departments ({{ $departments->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Department Name</th>
            <th>Code</th>
            <th>Department Head</th>
            <th>Employees</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($departments as $dept)
          <tr>
            <td >
              <div style="font-weight:600;">{{ $dept->name }}</div>
              @if($dept->description)
              <div style="font-size:11px;color:var(--muted);margin-top:2px;">{{ Str::limit($dept->description, 60) }}</div>
              @endif
            </td>
            <td data-label="Code"><code style="font-size:11px;background:var(--g1);padding:2px 6px;border-radius:4px;">{{ $dept->code ?? 'N/A' }}</code></td>
            <td data-label="Department Head" class="head-dep">{{ $dept->head_name ?? '—' }}</td>
            <td data-label="Employees">
              <span class="badge badge-blue">{{ $dept->employee_count }}</span>
            </td>
            <td data-label="Status">
              @if($dept->is_active)
                <span class="badge badge-green">✅ Active</span>
              @else
                <span class="badge badge-gray">❌ Inactive</span>
              @endif
            </td>
            <td data-label="Actions">
              <div style="display:flex;gap:6px; white-space:nowrap;">
                <a href="{{ route('admin.employees.index', ['department' => $dept->name]) }}" class="btn btn-outline btn-xs">👥 View Employees</a>
                <a href="{{ route('admin.departments.edit', $dept) }}" class="btn btn-outline btn-xs">✏️ Edit</a>
                <form method="POST" action="{{ route('admin.departments.destroy', $dept) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this department?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-xs">🗑️ Delete</button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center;padding:40px;color:var(--muted);">
              No departments found. Click "Add Department" to create one.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $departments->links() }}
    </div>
  </div>
</div>
@endsection
