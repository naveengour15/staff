@props([
    'name' => 'employee_id',
    'label' => 'Employee',
    'required' => true,
    'placeholder' => 'Select Employee',
    'selected' => null,
    'employees' => null,
    'allowClear'=> true,
    'statusFilter' => null, // Pass array of statuses to filter, e.g. ['active', 'probation']
])

@php
    if (!$employees) {
        $user = auth()->user();
        $query = \App\Models\Employee::query();
        
        $tenantId = getTenantId();
        $query->where('tenant_id', $tenantId);

        if (!$user->isSuperAdmin() && !$user->isAdmin()) {
            $query->where('phone', $user->mobile);
        }
        
        if ($statusFilter) {
            $query->whereIn('status', $statusFilter);
        } else {
            // Default to active employees if no filter provided
            $query->whereIn('status', ['active', 'probation', 'notice_period']);
        }
        $employees = $query->orderBy('employee_code')->get();
    }
@endphp

<div class="field">
    @if($label)
    <label class="lbl">{{ $label }} @if($required)*@endif (Count: {{ count($employees) }})</label>
    @endif
    <select 
    name="{{ $name }}" 
    class="employee-select form-control"
    {{ $required ? 'required' : '' }} 
    {{ $attributes->except('style') }} 
    style="{{ $attributes->get('style', '') }}"
    >
    
        <option value="">{{ $placeholder }}</option>
        @foreach($employees as $emp)
            <option value="{{ $emp->id }}" 
                {{ $selected == $emp->id ? 'selected' : '' }}
                data-code="{{ $emp->employee_code }}"
                data-name="{{ $emp->full_name }}"
                data-department="{{ is_string($emp->department) ? $emp->department : ($emp->department->name ?? '') }}"
                data-position="{{ is_string($emp->position) ? $emp->position : ($emp->position->name ?? '') }}">
                {{ $emp->full_name }} ({{ $emp->employee_code }} - @if(is_string($emp->department) && $emp->department){{ $emp->department }}@elseif($emp->department && isset($emp->department->name)){{ $emp->department->name }}@endif)
            </option>
        @endforeach
    </select>
    @error($name)
        <span style="color:var(--red);font-size:11px;margin-top:4px;">{{ $message }}</span>
    @enderror
</div>

@once
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.employee-select').each(function() {
        var $this = $(this);
        var $modal = $this.closest('.modal, .modal-overlay, .modal-content');
        
        var options = {
            placeholder: "Search Employee",
            allowClear: true,
            width: '100%',
            matcher: function(params, data) {
                if ($.trim(params.term) === '') {
                    return data;
                }
                let term = params.term.toLowerCase();
                let text = data.text.toLowerCase();
                if (text.includes(term)) {
                    return data;
                }
                return null;
            }
        };

        if ($modal.length) {
            options.dropdownParent = $modal;
        }

        $this.select2(options);
    });
});
</script>
@endpush
@endonce
