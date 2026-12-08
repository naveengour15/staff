@extends('layouts.admin')

@section('title', 'Create New Access')
@section('page-title', 'Create New Access')
@section('page-sub', 'Grant login access to an employee')

@section('content')

<style>
  @media(max-width:575px){
    .form-grid {
    grid-template-columns: 1fr;
}
  }
</style>
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Create New Access</h1>
    <p>Grant login access and assign role to an employee</p>
  </div>
  <a href="{{ route('admin.access.index') }}" class="btn btn-outline">← Back to Access Management</a>
</div>

@if ($errors->any())
  <div class="alert-error" style="background:var(--redl);border:1px solid #f5c0c0;color:var(--red);padding:12px 16px;border-radius:8px;margin-bottom:20px;">
    <ul style="margin:0;padding-left:18px;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('admin.access.store') }}">
  @csrf

  <div class="card" style="margin-bottom:20px;">
    <div class="card-hdr">
      <span class="card-hdr-title">👤 Employee Selection</span>
    </div>
    <div class="card-body">
      <div class="field">
        <label class="lbl">Select Employee *</label>
        <select name="employee_id" id="employeeSelect" required onchange="loadEmployeeDetails(this.value)">
          <option value="">-- Select an Employee --</option>
          @foreach($employees as $emp)
            <option value="{{ $emp->id }}" 
                    data-email="{{ $emp->email }}" 
                    data-phone="{{ $emp->phone }}"
                    data-name="{{ $emp->full_name }}"
                    data-code="{{ $emp->employee_code }}"
                    data-dept="{{ $emp->department ?? '' }}"
                    data-position="{{ $emp->position ?? '' }}"
                    data-role_id="{{ $emp->role_id ?? '' }}"
                    {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
          {{ $emp->full_name }} ({{ $emp->department ?? 'N/A' }}) - {{ $emp->employee_code }} 
            </option>
          @endforeach
        </select>
      </div>

      {{-- Employee Details Preview --}}
      <div id="employeeDetails" style="display:none;margin-top:15px;padding:15px;background:var(--g1);border-radius:8px;">
        <div style="font-size:14px;font-weight:700;margin-bottom:10px;">Employee Details</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div><strong>Name:</strong> <span id="empName">—</span></div>
          <div><strong>Code:</strong> <span id="empCode">—</span></div>
          <div><strong>Email:</strong> <span id="empEmail">—</span></div>
          <div><strong>Phone:</strong> <span id="empPhone">—</span></div>
          <div><strong>Department:</strong> <span id="empDept">—</span></div>
          <div><strong>Position:</strong> <span id="empPosition">—</span></div>
           <div><strong>Role ID:</strong> <span id="empRoleId">—</span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card" style="margin-bottom:20px;">
    <div class="card-hdr">
      <span class="card-hdr-title">🔐 Login Setup</span>
    </div>
    <div class="card-body">
      <div class="form-grid">
        <div class="field">
          <label class="lbl">Mobile Number *</label>
          <input type="text" name="mobile" id="mobileInput" value="{{ old('mobile') }}" placeholder="+919876543210" required>
          <small style="color:var(--muted);">This will be used for OTP login</small>
        </div>

        <div class="field">
          <label class="lbl">Assign Role *</label>
          <select name="role_id" id="roleSelect" required>
            <option value="">-- Select Role --</option>
            @foreach($roles as $role)
              <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                {{ $role->name }} (Level {{ $role->hierarchy_level }})
              </option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label class="lbl" style="display:flex;align-items:center;gap:8px;">
            <input type="checkbox" name="is_active" value="1" checked style="width:18px;height:18px;">
            <span>Account Active</span>
          </label>
        </div>

        <div class="field">
          <label class="lbl" style="display:flex;align-items:center;gap:8px;">
            <input type="checkbox" name="can_login" value="1" checked style="width:18px;height:18px;">
            <span>Allow Login</span>
          </label>
        </div>

        <div class="field">
          <label class="lbl" style="display:flex;align-items:center;gap:8px;">
            <input type="checkbox" name="otp_enabled" value="1" checked style="width:18px;height:18px;">
            <span>Enable OTP Login</span>
          </label>
          <small style="color:var(--muted);">Employee will login via mobile + OTP</small>
        </div>
      </div>
    </div>
  </div>

  <div class="card" style="margin-bottom:20px;">
    <div class="card-hdr" style="flex-wrap:wrap; gap:10px;">
      <span class="card-hdr-title">📁 Module Access</span>
      <div>
        <button type="button" class="btn btn-outline btn-xs" onclick="selectAllModules()">Select All</button>
        <button type="button" class="btn btn-outline btn-xs" onclick="deselectAllModules()">Deselect All</button>
      </div>
    </div>
    <div class="card-body">
      <p style="font-size:13px;color:var(--muted);margin-bottom:15px;">Select which modules this employee can access in the admin panel.</p>
      {{-- <div style="display:grid;gap:15px;">
        @php
          $permissionTypes = ['view', 'add', 'edit', 'delete', 'import', 'export'];
        @endphp
        @foreach($modules as $key => $label)
          <div class="module-access-item" style="background:var(--g1);border-radius:8px;padding:12px;border:1px solid var(--border);">
            <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin-bottom:10px;padding-bottom:10px;border-bottom:1px solid rgba(0,0,0,0.05);">
              <input type="checkbox" name="modules[]" value="{{ $key }}" 
                     class="module-master-checkbox"
                     onchange="toggleModulePermissions(this, '{{ $key }}')"
                     {{ in_array($key, old('modules', [])) ? 'checked' : '' }}
                     style="width:20px;height:20px;">
              <span style="font-weight:600;font-size:15px;">{{ $label }}</span>
            </label>
            
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(100px, 1fr));gap:10px;padding-left:30px;">
              @foreach($permissionTypes as $type)
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                  <input type="checkbox" name="permissions[{{ $key }}][{{ $type }}]" value="1"
                         class="permission-checkbox permission-{{ $key }}"
                         {{ old("permissions.$key.$type") ? 'checked' : '' }}
                         style="width:16px;height:16px;">
                  <span style="text-transform:capitalize;">{{ $type }}</span>
                </label>
              @endforeach
            </div>
          </div>
        @endforeach
      </div> --}}

       <div style="display:grid;gap:15px;">
        {{-- @php
          $permissionTypes = ['view', 'add', 'edit', 'delete', 'import', 'export'];
        @endphp --}}

        @php
            $keyedPermissions = collect(); // create page me empty rahega
            //  $keyedPermissions = $permissions->keyBy('module_name');
             
            $permissionTypes = ['view', 'add', 'edit', 'delete', 'import', 'export'];

           $disabledPermissions= [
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
              {{-- <input type="checkbox" name="modules[]" value="{{ $module->slug }}"
                     class="module-master-checkbox"
                        onchange="toggleModulePermissions(this, '{{ $module->slug }}')"
                        {{ in_array($module->slug, old('modules', [])) ? 'checked' : '' }}
                     style="width:20px;height:20px;"> --}}
                    

                     <input type="checkbox" name="modules[]" value="{{ $module->slug }}"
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
                  {{-- <input type="checkbox"  name="permissions[{{ $module->slug }}][{{ $type }}]" value="1"
                         class="permission-checkbox permission-{{ $module->slug }}"
                           {{ old("permissions.{$module->slug}.{$type}") ? 'checked' : '' }}
                         style="width:16px;height:16px;"> --}}

                         {{-- <input type="checkbox"
                              name="permissions[{{ $module->slug }}][{{ $type }}]"
                              value="1"
                              class="permission-checkbox permission-{{ $module->slug }}"
                              data-module="{{ $module->slug }}"
                              {{ old("permissions.{$module->slug}.{$type}") ? 'checked' : '' }}
                              style="width:16px;height:16px;"> --}}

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

  <div style="display:flex;gap:10px;">
    <button type="submit" class="btn btn-primary">✅ Create Access</button>
    <a href="{{ route('admin.access.index') }}" class="btn btn-outline">Cancel</a>
  </div>
</form>

@push('scripts')
<script>
function loadEmployeeDetails(empId) {
  const select = document.getElementById('employeeSelect');
  const option = select.options[select.selectedIndex];
  
  if (!option.value) {
    document.getElementById('employeeDetails').style.display = 'none';
    return;
  }
  
  document.getElementById('empName').textContent = option.dataset.name;
  document.getElementById('empCode').textContent = option.dataset.code;
  document.getElementById('empEmail').textContent = option.dataset.email;
  document.getElementById('empPhone').textContent = option.dataset.phone;
  document.getElementById('empDept').textContent = option.dataset.dept || 'N/A';
  document.getElementById('empPosition').textContent = option.dataset.position || 'N/A';
  document.getElementById('empRoleId').textContent = option.dataset.role_id || 'N/A';
  
  // Auto-fill mobile from employee phone
  // if (option.dataset.phone && !document.getElementById('mobileInput').value) {
  //   document.getElementById('mobileInput').value = option.dataset.phone;
  // }
   document.getElementById('mobileInput').value = option.dataset.phone;
   document.getElementById('roleSelect').value = option.dataset.role_id;
  document.getElementById('employeeDetails').style.display = 'block';
}

// function toggleModulePermissions(masterCb, moduleKey) {
//   const permissions = document.querySelectorAll(`.permission-${moduleKey}`);
//   permissions.forEach(cb => cb.checked = masterCb.checked);
// }

// function selectAllModules() {
//   document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = true);
// }

// function deselectAllModules() {
//   document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
// }
</script>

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
 * Permission hierarchy rules
 */
const dependencyMap = {
    delete: ['edit', 'add', 'view'],
    edit: ['add', 'view'],
    add: ['view'],
    import: ['view'],
    export: ['view']
};


/**
 * Auto handle permission logic
 */
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.permission-checkbox').forEach(cb => {

        cb.addEventListener('change', function () {

            if (this.disabled) return;

            const moduleKey = this.dataset.module || getModuleKey(this);

            const moduleCheckbox = document.querySelector(
                `.module-master-checkbox[value="${moduleKey}"]`
            );

            const permissionName = this.name
                .match(/\[(.*?)\]\[(.*?)\]/)?.[2]; // get add/edit/delete/view

            const isChecked = this.checked;

            /**
             * STEP 1: APPLY DEPENDENCY (TOP → DOWN)
             */
            if (isChecked && dependencyMap[permissionName]) {

                dependencyMap[permissionName].forEach(dep => {

                    const depCheckbox = document.querySelector(
                        `input[name="permissions[${moduleKey}][${dep}]"]`
                    );

                    if (depCheckbox && !depCheckbox.disabled) {
                        depCheckbox.checked = true;
                    }
                });
            }

            /**
             * STEP 2: VIEW UNCHECK → ALL UNCHECK
             */
            if (permissionName === 'view' && !isChecked) {

                document.querySelectorAll(
                    `input[name^="permissions[${moduleKey}]"]`
                ).forEach(cb => {

                    if (!cb.disabled) {
                        cb.checked = false;
                    }
                });
            }

            /**
             * STEP 3: MODULE AUTO CHECK LOGIC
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
 * Helper: extract module key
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
             *
            if (this === viewCheckbox && !this.checked) {

                /*if (addCheckbox) addCheckbox.checked = false;
                if (editCheckbox) editCheckbox.checked = false;
                if (deleteCheckbox) deleteCheckbox.checked = false;
                if (importCheckbox) importCheckbox.checked = false;
                if (exportCheckbox) exportCheckbox.checked = false;*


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
        //cb.checked = true;
        if (!cb.disabled) {
            cb.checked = true;
        }
    });

    document.querySelectorAll('.permission-checkbox').forEach(cb => {
       // cb.checked = true;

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
        cb.checked = false;
    });
}
</script>
@endpush
@endsection
