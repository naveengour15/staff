@php
    $tenantId = getTenantId();
    $employee = \App\Models\Employee::where('employee_code', auth()->user()->employee_code)
        ->orWhere('email', auth()->user()->email)
        ->orWhere('phone', auth()->user()->mobile)
        ->where('tenant_id', $tenantId)
        ->first();
@endphp
<div class="nav-section">My Workspace</div>
<a href="{{ route('staff.dashboard') }}" class="nav-item {{ request()->routeIs('staff.dashboard*') ? 'active' : '' }}">
    <span>📊</span> Dashboard
</a>

<a href="{{ route('staff.profile') }}" class="nav-item {{ request()->routeIs('staff.profile*') ? 'active' : '' }}">
    <span>👤</span> Profile & Documents
</a>

@if (in_array('leaves-applications', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.leavePerformance.index') }}"
        class="nav-item {{ request()->routeIs('staff.leavePerformance*') ? 'active' : '' }}">
        <span>🏖️</span> Leave Performance
    </a>
@else
    <a href="{{ route('staff.leaves.index') }}"
        class="nav-item {{ request()->routeIs('staff.leaves*') ? 'active' : '' }}">
        <span>🏖️</span> My Leaves
    </a>
@endif

@if (in_array('asset-assign', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.assets.index') }}"
        class="nav-item {{ request()->routeIs('staff.assets*') ? 'active' : '' }}">
        <span>📨</span> Asset Assign
    </a>
@else
    <a href="{{ route('staff.assets.myindex') }}"
        class="nav-item {{ request()->routeIs('staff.assets.*') ? 'active' : '' }}">
        <span>📨</span> Asset
    </a>
@endif


@if (($employee && $employee->department === 'Sales') || auth()->user()->isAdmin())
    {{-- @if ($employee && $employee->department === 'Sales' && \App\Helpers\PermissionHelper::can('travel-claims', 'view')) --}}
    <a href="{{ route('staff.clients') }}"
        class="nav-item {{ request()->routeIs('staff.clients*') ? 'active' : '' }}">
        <span>📨</span> Clients
    </a>
@endif

@if (in_array('attendance', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <div class="nav-section">Attendance</div>
    <a href="{{ route('staff.attendance.index') }}"
        class="nav-item {{ request()->routeIs('staff.attendance*') ? 'active' : '' }}">
        <span>🕐</span> My Attendance
    </a>
@endif

@if (in_array('disputes', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <div class="nav-section">Grievances</div>
    <a href="{{ route('staff.disputes.index') }}"
        class="nav-item {{ request()->routeIs('staff.disputes*') ? 'active' : '' }}">
        <span>📨</span> Disputes register
    </a>
@else
    <a href="{{ route('staff.my_disputes.index') }}"
        class="nav-item {{ request()->routeIs('staff.my_disputes*') ? 'active' : '' }}">
        <span>📨</span> MY Dispute
    </a>
@endif

@if (in_array('employees', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.employees.index') }}"
        class="nav-item {{ request()->routeIs('staff.employees*') ? 'active' : '' }}">
        <span>👥</span> Employees
    </a>
@endif

<a href="{{ route('staff.holidays.index') }}"
    class="nav-item {{ request()->routeIs('staff.holiday.index') ? 'active' : '' }}">
    <span>🕐</span> Holiday
</a>

@if (in_array('departments', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.departments.index') }}"
        class="nav-item {{ request()->routeIs('staff.departments*') ? 'active' : '' }}">
        <span>🏢</span> Departments
    </a>
@endif

@if (in_array('reports', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <div class="nav-section">Reports</div>
    <a href="{{ route('staff.reports.index') }}"
        class="nav-item {{ request()->routeIs('staff.reports*') ? 'active' : '' }}">
        <span>�</span> My Reports
    </a>
@endif

@if (in_array('performance', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <div class="nav-section">Performance</div>
    <a href="{{ route('staff.performance.index') }}"
        class="nav-item {{ request()->routeIs('staff.performance*') ? 'active' : '' }}">
        <span>🎯</span> Performance & KRA
    </a>
@endif
<?php ?>
@if ((in_array('visits', $manualModules)) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.visits.index') }}"
        class="nav-item {{ request()->routeIs('staff.visits*') ? 'active' : '' }}">
        <span>🏢</span> Visits
    </a>
@endif


@if (in_array('communication', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.communication.index') }}"
        class="nav-item {{ request()->routeIs('staff.communication*') ? 'active' : '' }}">
        <span>📢</span> Communications
    </a>
@endif
@if (in_array('compliance', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.compliance.index') }}"
        class="nav-item {{ request()->routeIs('staff.compliance*') ? 'active' : '' }}">
        <span>⚖️</span> Compliance & Legal
        @if ($complianceGaps ?? 0)
            <span class="nav-badge-count">{{ $complianceGaps }}</span>
        @endif
    </a>
@endif

@if (in_array('document-tracker', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.document.index') }}"
        class="nav-item {{ request()->routeIs('staff.document*') ? 'active' : '' }}">
        <span>📋</span> Document Tracker
    </a>
@endif
@if (in_array('offboarding', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <div class="nav-section">Exit</div>
    <a href="{{ route('staff.offboarding.index') }}"
        class="nav-item {{ request()->routeIs('staff.offboarding*') ? 'active' : '' }}">
        <span></span> Offboarding
    </a>
@endif

@if ((in_array('travel-claims', $manualModules)) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.payroll.ta') }}"
        class="nav-item {{ request()->routeIs('staff.payroll.ta') ? 'active' : '' }}">
        <span>🚗</span> Travel Claims
    </a>
@elseif ($employee && $employee->department === 'Sales')
    <a href="{{ route('staffadmin.travel-claim.index') }}"
        class="nav-item {{ request()->routeIs('staffadmin.travel-claim.index') ? 'active' : '' }}">
        <span>🚗</span> My Travel Claims
    </a>
@endif

@if (in_array('tasks', $manualModules) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.tasksPerformance.index') }}"
        class="nav-item {{ request()->routeIs('staff.tasksPerformance.*') || request()->routeIs('staff.tasks*') ? 'active' : '' }}">
        <span>📨</span> Task Performance
    </a>
@else
    <a href="{{ route('staff.tasks.index') }}"
        class="nav-item {{ request()->routeIs('staff.tasks*') ? 'active' : '' }}">
        <span>📨</span> Task Management
    </a>
@endif

@if (in_array('tickets', $manualModules)|| auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.ticket-trails.index') }}"
        class="nav-item {{ request()->routeIs('staff.ticket-trails*') ? 'active' : '' }}" class="nav-item ">
        <span>📨</span> Ticket Trail
    </a>
@endif

@if ((in_array('pjp', $manualModules)) || auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <a href="{{ route('staff.pjp.index') }}" class="nav-item {{ request()->routeIs('staff.pjp*') ? 'active' : '' }}">
        <span>📅</span> PJP Management
    </a>
@elseif ($employee && $employee->department === 'Sales')
    <a href="{{ route('staff.pjp_staff.index') }}" class="nav-item {{ request()->routeIs('staff.pjp_staff*') ? 'active' : '' }}">
        <span>📅</span> PJP
    </a>
@endif
