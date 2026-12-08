@extends('layouts.admin')

@section('title', 'Manage Access - ' . $user->name)
@section('page-title', 'Manage Access')
@section('page-sub', $user->name)

@section('content')
<style>
   .manage-access-form{
    display: flex;
    flex-direction: column;
    gap: 20px;
   }
.form-grid-02{
  grid-template-columns: repeat(2,1fr);
}

  @media(max-width:575px){
    .form-grid-02{
      grid-template-columns: repeat(1,1fr);
   }
  }
</style>
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Manage Access: {{ $user->name }}</h1>
    <p>Control login method and module permissions</p>
  </div>
  <a href="{{ route('admin.access.index') }}" class="btn btn-outline">← Back</a>
</div>

@if(session('success'))
  <div class="alert-success" style="background:var(--greenl);border:1px solid #b0e6cc;color:var(--green);padding:12px 16px;border-radius:8px;margin-bottom:20px;">
    {{ session('success') }}
  </div>
@endif
@if(session('error'))
  <div class="alert-success" style="background:var(--red)10;border:1px solid #e6b0b0;color:var(--red);padding:12px 16px;border-radius:8px;margin-bottom:20px;">
    {{ session('error') }}
  </div>
@endif
@if($errors->any())
  <div class="alert-success" style="background:var(--red)10;border:1px solid #e6b0b0;color:var(--red);padding:12px 16px;border-radius:8px;margin-bottom:20px;">
    <ul style="margin:0;padding-left:18px;">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('admin.access.update', $user) }}">
  @csrf
  @method('POST')

  <div class="manage-access-form">
    {{-- Account Settings --}}
    <div class="card">
      <div class="card-hdr">
        <span class="card-hdr-title">Account Settings</span>
      </div>
      <div class="card-body">
        <div class="form-grid form-grid-02">
          <div class="field">
            <label class="lbl">Mobile Number</label>
            <input type="text" name="mobile" value="{{ old('mobile', $user->mobile) }}" placeholder="+919876543210">
            <small style="color:#666;">Required for OTP login</small>
          </div>

          <div class="field">
            <label class="lbl">Assign Role</label>
            <select name="role_id">
              <option value="">No Role</option>
              @foreach(\App\Models\Role::active()->get() as $role)
                <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                  {{ $role->name }} (Level {{ $role->hierarchy_level }})
                </option>
              @endforeach
            </select>
          </div>

          <div class="field">
            <label class="lbl" style="display:flex;align-items:center;gap:8px;">
              <input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }} style="width:18px;height:18px;">
              <span>Account Active</span>
            </label>
          </div>

          <div class="field">
            <label class="lbl" style="display:flex;align-items:center;gap:8px;">
              <input type="checkbox" name="can_login" value="1" {{ $user->can_login ? 'checked' : '' }} style="width:18px;height:18px;">
              <span>Allow Login</span>
            </label>
          </div>

          <div class="field">
            <label class="lbl" style="display:flex;align-items:center;gap:8px;">
              <input type="checkbox" name="otp_enabled" value="1" {{ $user->otp_enabled ? 'checked' : '' }} style="width:18px;height:18px;">
              <span>Enable OTP Login</span>
            </label>
            <small style="color:#666;">User will login with mobile + OTP instead of password</small>
          </div>
        </div>
      </div>
    </div>

    {{-- Module Access --}}
    <div class="card">
      <div class="card-hdr" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <span class="card-hdr-title">Manual Module Access</span>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button type="button" class="btn btn-outline btn-xs" onclick="selectAllModules()">Select All</button>
          <button type="button" class="btn btn-outline btn-xs" onclick="deselectAllModules()">Deselect All</button>
          <button type="button" class="btn btn-primary btn-xs" onclick="openAddModuleModal()">Add Module</button>
        </div>
      </div>
      <div class="card-body">
        <p style="font-size:13px;color:var(--muted);margin-bottom:15px;">
          Grant access to specific modules. These override role permissions.
        </p>
        {{-- <div style="display:grid;gap:15px;">
          @php
            $keyedPermissions = $permissions->keyBy('module_name');
            $permissionTypes = ['view', 'add', 'edit', 'delete', 'import', 'export'];
          @endphp
          @foreach($modules as $key => $label)
            @php
              $p = $keyedPermissions->get($key);
              $isModuleChecked = in_array($key, $user->manual_module_access ?? []);
            @endphp
            <div class="module-access-item" style="background:var(--g1);border-radius:8px;padding:12px;border:1px solid var(--border);">
              <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin-bottom:10px;padding-bottom:10px;border-bottom:1px solid rgba(0,0,0,0.05);">
                <input type="checkbox" name="modules[]" value="{{ $key }}" 
                       class="module-master-checkbox"
                       onchange="toggleModulePermissions(this, '{{ $key }}')"
                       {{ $isModuleChecked ? 'checked' : '' }}
                       style="width:20px;height:20px;">
                <span style="font-weight:600;font-size:15px;">{{ $label }}</span>
              </label>
              
              <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(100px, 1fr));gap:10px;padding-left:30px;">
                @foreach($permissionTypes as $type)
                  <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                    <input type="checkbox" name="permissions[{{ $key }}][{{ $type }}]" value="1"
                           class="permission-checkbox permission-{{ $key }}"
                           data-module="{{ $key }}"
                           {{ optional($p)->$type ? 'checked' : '' }}
                           style="width:16px;height:16px;">
                    <span style="text-transform:capitalize;">{{ $type }}</span>
                  </label>
                @endforeach
              </div>
            </div>
          @endforeach
        </div> --}}

          <div style="display:grid;gap:15px;">
          @php
            $keyedPermissions = $permissions->keyBy('module_name');
            $permissionTypes = ['view', 'add', 'edit', 'delete', 'import', 'export'];
            
            // Define disabled permissions per module slug
            // Format: 'module-slug' => ['permission-type-1', 'permission-type-2']
            $disabledPermissions = [
              'asset-assign' => ['import', 'export'],
              'attendance' => ['delete', 'import', 'export'],
              'communication' => ['edit', 'delete', 'import', 'export'],
              'compliance' => ['add', 'delete', 'import', 'export'],
              'departments' => ['import', 'export'],
              
              'disputes' => ['add', 'edit'],
              'document-tracker' => ['add', 'edit', 'delete', 'import', 'export'],
              'employees' => ['add', 'edit', 'import', 'export'],
              'holiday' => ['import', 'export'],
              'leaves-applications' => ['delete', 'import', 'export'],
              'offboarding' => ['edit', 'delete', 'import', 'export'],
              'onboarding-tracker' => ['delete', 'import', 'export'],
              'payroll' => ['view', 'add', 'edit', 'delete', 'import', 'export'],
              'performance' => ['edit', 'delete', 'import', 'export'],
              'reports' => ['add', 'edit', 'delete', 'import'],
              'roles' => ['delete', 'import', 'export'],
              'roles-access' => ['view','add', 'edit', 'delete', 'import', 'export'],
              'tasks' => ['import', 'export'],
              'ticket' => ['delete', 'import', 'export'],
              'travel-claims' => ['add', 'edit', 'delete', 'import', 'export'],
              'visits' => ['add', 'edit', 'delete', 'import', 'export'],
              'pjp' => ['add', 'delete', 'import', 'export'],

            ];
          @endphp
          @foreach($modules as $module)
             @php
                $p = $keyedPermissions->get($module->slug);
                if($module->slug == 'onboarding-tracker'){
                  continue;
                }
                $isModuleChecked = in_array(
                    $module->slug,
                    $user->manual_module_access ?? []
                );
                
                // Get disabled permissions for this module
                $moduleDisabledPerms = $disabledPermissions[$module->slug] ?? [];
            @endphp
            <div class="module-access-item" style="background:var(--g1);border-radius:8px;padding:12px;border:1px solid var(--border);">
              <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin-bottom:10px;padding-bottom:10px;border-bottom:1px solid rgba(0,0,0,0.05);">
                <input type="checkbox" name="modules[]"   value="{{ $module->slug }}" 
                       class="module-master-checkbox"
                        onchange="toggleModulePermissions(this, '{{ $module->slug }}')"
                         {{ $isModuleChecked ? 'checked' : '' }}
                       style="width:20px;height:20px;">
                <span style="font-weight:600;font-size:15px;">{{ $module->name }}</span>
              </label>
              
              <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(100px, 1fr));gap:10px;padding-left:30px;">
                @foreach($permissionTypes as $type)
                  @php
                    $isDisabled = in_array($type, $moduleDisabledPerms);
                  @endphp
                  <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:{{ $isDisabled ? 'not-allowed' : 'pointer' }};opacity:{{ $isDisabled ? '0.5' : '1' }};">
                    <input type="checkbox"  
                            name="permissions[{{ $module->slug }}][{{ $type }}]" 
                            value="1"
                            class="permission-checkbox permission-{{ $module->slug }}"
                            data-module="{{ $module->slug }}"
                            {{ optional($p)->$type ? 'checked' : '' }}
                            {{ $isDisabled ? 'disabled' : '' }}
                            style="width:16px;height:16px;{{ $isDisabled ? 'cursor:not-allowed;' : '' }}">
                    <span style="text-transform:capitalize;">{{ $type }}</span>
                  </label>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <div style="margin-top:20px;">
    <button type="submit" class="btn btn-primary">Update Access</button>
    <a href="{{ route('admin.access.index') }}" class="btn btn-outline">Cancel</a>
  </div>
</form>

<div id="addModuleModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);backdrop-filter:blur(1px);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:14px;width:min(520px,95%);padding:24px;box-shadow:0 20px 50px rgba(0,0,0,0.15);position:relative;">
    <button type="button" onclick="closeAddModuleModal()" style="position:absolute;top:16px;right:16px;border:none;background:none;font-size:22px;cursor:pointer;">×</button>
    <h3 style="margin:0 0 18px;font-size:18px;font-weight:700;">Add New Module</h3>
    <form method="POST" action="{{ route('admin.access.module.store') }}">
      @csrf
      <div class="field" style="margin-bottom:14px;">
        <label class="lbl">Name</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Module Name" required>
      </div>
      <div class="field" style="margin-bottom:14px;">
        <label class="lbl">Slug</label>
        <input type="text" name="slug" value="{{ old('slug') }}" placeholder="module-slug" required>
      </div>
      <div class="field" style="margin-bottom:14px;">
        <label class="lbl">Status</label>
        <select name="status" required>
          <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
          <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;">
        <button type="button" class="btn btn-outline" onclick="closeAddModuleModal()">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Module</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
{{-- <script>
function toggleModulePermissions(masterCb, moduleKey) {
  const permissions = document.querySelectorAll(`.permission-${moduleKey}`);
  permissions.forEach(cb => cb.checked = masterCb.checked);
}

function selectAllModules() {
  document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = true);
}

function deselectAllModules() {
  document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
}
</script> --}}

<script>
function toggleModulePermissions(masterCb, moduleKey) {
    const permissions = document.querySelectorAll(`.permission-${moduleKey}`);

    permissions.forEach(cb => {
         if (!cb.disabled) {
        cb.checked = masterCb.checked;
        }
    });
}


/**
 * Permission dependency flow
 */
const permissionFlow = {
    delete: ['edit', 'add', 'view'],
    edit: ['add', 'view'],
    add: ['view'],
    import: ['view'],
    export: ['view']
};


/**
 * Init all permission listeners
 */
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.permission-checkbox').forEach(cb => {

        cb.addEventListener('change', function () {

            if (this.disabled) return;

            const moduleKey = this.dataset.module || getModuleKey(this);

            const moduleCheckbox = document.querySelector(
                `.module-master-checkbox[value="${moduleKey}"]`
            );

            const permissionName = this.name.match(/\[(.*?)\]\[(.*?)\]/)?.[2];
            const isChecked = this.checked;

            const viewCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][view]"]`
            );

            const addCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][add]"]`
            );

            const editCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][edit]"]`
            );

            const deleteCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][delete]"]`
            );

            const importCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][import]"]`
            );

            const exportCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][export]"]`
            );

            /**
             * STEP 1: APPLY HIERARCHY (MAIN FIX)
             */
            if (isChecked && permissionFlow[permissionName]) {

                permissionFlow[permissionName].forEach(dep => {

                    const depCheckbox = document.querySelector(
                        `input[name="permissions[${moduleKey}][${dep}]"]`
                    );

                    if (depCheckbox && !depCheckbox.disabled) {
                        depCheckbox.checked = true;
                    }
                });
            }

            /**
             * STEP 2: NON-VIEW → FORCE VIEW CHECK
             */
            if (this !== viewCheckbox && isChecked) {
                if (viewCheckbox && !viewCheckbox.disabled) {
                    viewCheckbox.checked = true;
                }
            }

            /**
             * STEP 3: VIEW UNCHECK → ALL UNCHECK
             */
            if (this === viewCheckbox && !isChecked) {

                if (addCheckbox && !addCheckbox.disabled) addCheckbox.checked = false;
                if (editCheckbox && !editCheckbox.disabled) editCheckbox.checked = false;
                if (deleteCheckbox && !deleteCheckbox.disabled) deleteCheckbox.checked = false;
                if (importCheckbox && !importCheckbox.disabled) importCheckbox.checked = false;
                if (exportCheckbox && !exportCheckbox.disabled) exportCheckbox.checked = false;

                if (moduleCheckbox) {
                    moduleCheckbox.checked = false;
                }
            }

            /**
             * STEP 4: MODULE AUTO CHECK
             */
            const allModulePermissions = document.querySelectorAll(
                `.permission-${moduleKey}`
            );

            let anyChecked = false;

            allModulePermissions.forEach(cb => {
                if (cb.checked) anyChecked = true;
            });

            if (moduleCheckbox) {
                moduleCheckbox.checked = anyChecked;
            }
        });
    });

});


/**
 * Extract module key safely
 */
function getModuleKey(element) {
    const match = element.name.match(/permissions\[(.*?)\]/);
    return match ? match[1] : '';
}



/**
 * Individual permission click
 */
/*document.addEventListener('DOMContentLoaded', function () {

    // ALL permission checkboxes
    document.querySelectorAll('.permission-checkbox').forEach(cb => {

        cb.addEventListener('change', function () {
            
            // Skip if checkbox is disabled
            if (this.disabled) {
                return;
            }

            const moduleKey = this.dataset.module || getModuleKey(this);
            const moduleCheckbox = document.querySelector(
                `.module-master-checkbox[value="${moduleKey}"]`
            );

            const viewCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][view]"]`
            );

            const addCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][add]"]`
            );

            const editCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][edit]"]`
            );

            const deleteCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][delete]"]`
            );

            const importCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][import]"]`
            );

            const exportCheckbox = document.querySelector(
                `input[name="permissions[${moduleKey}][export]"]`
            );

            // Agar koi bhi permission checked hai
            const anyChecked =
                viewCheckbox?.checked ||
                addCheckbox?.checked ||
                editCheckbox?.checked ||
                deleteCheckbox?.checked ||
                importCheckbox?.checked ||
                exportCheckbox?.checked;

            // module auto checked
            if (moduleCheckbox) {
                moduleCheckbox.checked = anyChecked;
            }

            /**
             * add/edit/delete/import/export checked
             * => view automatically checked
             *
            if (
                this !== viewCheckbox &&
                this.checked
            ) {
                if (viewCheckbox) {
                    viewCheckbox.checked = true;
                }
            }

            /**
             * Agar view unchecked kar diya
             * to baki sab bhi unchecked ho jaye
             * (but skip disabled checkboxes)
             *
            if (this === viewCheckbox && !this.checked) {

                if (addCheckbox && !addCheckbox.disabled) addCheckbox.checked = false;
                if (editCheckbox && !editCheckbox.disabled) editCheckbox.checked = false;
                if (deleteCheckbox && !deleteCheckbox.disabled) deleteCheckbox.checked = false;
                if (importCheckbox && !importCheckbox.disabled) importCheckbox.checked = false;
                if (exportCheckbox && !exportCheckbox.disabled) exportCheckbox.checked = false;

                if (moduleCheckbox) {
                    moduleCheckbox.checked = false;
                }
            }
        });
    });

}); 
*/


/*function getModuleKey(element) {
    const classes = Array.from(element.classList);

    const permissionClass = classes.find(cls => cls.startsWith('permission-'));

    return permissionClass.replace('permission-', '');
}*/

function selectAllModules() {

    document.querySelectorAll('.module-master-checkbox').forEach(cb => {
       if (!cb.disabled) {
        cb.checked = true;
        }
    });

    document.querySelectorAll('.permission-checkbox').forEach(cb => {
        if (!cb.disabled) {
            cb.checked = true;
        }
    });
}

function deselectAllModules() {

    document.querySelectorAll('.module-master-checkbox').forEach(cb => {
        cb.checked = false;
    });

    document.querySelectorAll('.permission-checkbox').forEach(cb => {
        if (!cb.disabled) {
            cb.checked = false;
        }
    });
}

function openAddModuleModal() {
    const modal = document.getElementById('addModuleModal');
    if (modal) {
        modal.style.display = 'flex';
    }
}

function closeAddModuleModal() {
    const modal = document.getElementById('addModuleModal');
    if (modal) {
        modal.style.display = 'none';
    }
}
</script>
@endpush
@endsection
