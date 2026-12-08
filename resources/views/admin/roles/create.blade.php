@extends('layouts.admin')

@section('title', 'Create Role')
@section('page-title', 'Create New Role')
@section('page-sub', 'Define role name and assign permissions')

@section('content')

<style>
  @media(max-width:575px){
    .form-grid {
    grid-template-columns:1fr;
}
  }
</style>
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Create New Role</h1>
    <p>Define role with specific permissions</p>
  </div>
  <a href="{{ route('admin.roles.index') }}" class="btn btn-outline">← Back to Roles</a>
</div>

<form method="POST" action="{{ route('admin.roles.store') }}">
  @csrf
  
  <div class="card" style="margin-bottom:20px;">
    <div class="card-hdr">
      <span class="card-hdr-title">Role Information</span>
    </div>
    <div class="card-body">
      <div class="form-grid">

      <div class="field">
        <label class="lbl">Department *</label>

        <select name="department_id" required>
            <option value="">Select Department</option>

            @foreach($department as $dept)
                <option value="{{ $dept->id }}"
                    {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>

        @error('department_id')
            <span style="color:var(--red);font-size:11px;">
                {{ $message }}
            </span>
        @enderror
    </div>



        <div class="field">
          <label class="lbl">Role Name *</label>
          <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., HR Manager" required>
          @error('name')
            <span style="color:var(--red);font-size:11px;">{{ $message }}</span>
          @enderror
        </div>
        
        <div class="field">
          <label class="lbl">Slug *</label>
          <input type="text" name="slug" value="{{ old('slug') }}" placeholder="e.g., hr-manager" required 
                 title="Lowercase letters, numbers, and hyphens only">
          @error('slug')
            <span style="color:var(--red);font-size:11px;">{{ $message }}</span>
          @enderror
        </div>
        
        <div class="field">
          <label class="lbl">Hierarchy Level *</label>
          <input type="number" name="hierarchy_level" value="{{ old('hierarchy_level', 0) }}" min="0" required>
          <small style="color:#666;">Higher number = more powerful role</small>
          @error('hierarchy_level')
            <span style="color:var(--red);font-size:11px;">{{ $message }}</span>
          @enderror
        </div>
        
        <div class="field" style="grid-column:1/-1;">
          <label class="lbl">Description</label>
          <textarea name="description" rows="2" placeholder="Brief description of this role...">{{ old('description') }}</textarea>
        </div>
      </div>
    </div>
  </div>
{{-- 
  <div class="card">
    <div class="card-hdr" style="flex-wrap: wrap; gap:10px;">
      <span class="card-hdr-title">Assign Permissions</span>
      <div>
        <button type="button" class="btn btn-outline btn-xs" onclick="selectAll()">Select All</button>
        <button type="button" class="btn btn-outline btn-xs" onclick="deselectAll()">Deselect All</button>
      </div>
    </div>
    <div class="card-body">
      @foreach($permissions as $group => $perms)
        <div style="margin-bottom:25px;">
          <h3 style="font-size:14px;font-weight:700;margin-bottom:12px;text-transform:uppercase;color:var(--muted);border-bottom:2px solid var(--border);padding-bottom:8px;">
            {{ ucwords(str_replace('-', ' ', $group)) }}
          </h3>
          <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(250px, 1fr));gap:10px;">
            @foreach($perms as $perm)
              <label style="display:flex;align-items:center;gap:8px;padding:8px;background:var(--g1);border-radius:6px;cursor:pointer;">
                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" 
                       {{ in_array($perm->id, old('permissions', [])) ? 'checked' : '' }}
                       style="width:16px;height:16px;">
                <div>
                  <div style="font-weight:500;font-size:13px;">{{ $perm->name }}</div>
                  <small style="color:#666;">{{ $perm->description }}</small>
                </div>
              </label>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </div> --}}

  <div style="margin-top:20px;display:flex;gap:10px;">
    <button type="submit" class="btn btn-primary">Create Role</button>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline">Cancel</a>
  </div>
</form>

@push('scripts')
<script>
function selectAll() {
  document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = true);
}

function deselectAll() {
  document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);
}
</script>
@endpush
@endsection
