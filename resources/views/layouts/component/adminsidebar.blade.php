 <div class="nav-section">Core</div>
 <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
     <span>📊</span> Dashboard
 </a>

 {{-- @php 
    $isSuperAdmin = $user->isSuperAdmin();
  @endphp
    @if ($isSuperAdmin)
    <a href="{{ route('superadmin.dashboard') }}" class="nav-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
        <span>📊</span> SuperAdmin Dashboard
    </a>
     
     @endif --}}

 <a href="{{ route('admin.employees.index') }}"
     class="nav-item {{ request()->routeIs('admin.employees*') ? 'active' : '' }}">
     <span>👥</span> Employees
 </a>
 <a href="{{ route('admin.departments.index') }}"
     class="nav-item {{ request()->routeIs('admin.departments*') ? 'active' : '' }}">
     <span>🏢</span> Departments
 </a>
 <a href="{{ route('admin.document.index') }}"
     class="nav-item {{ request()->routeIs('admin.document*') ? 'active' : '' }}">
     <span>📋</span> Document Tracker
 </a>
 {{-- <a href="{{ route('admin.onboarding.index') }}"
     class="nav-item {{ request()->routeIs('admin.onboarding*') ? 'active' : '' }}">
     <span></span> Onboarding Tracker
     @if ($onboardingPending ?? 0)
         <span class="nav-badge-count">{{ $onboardingPending }}</span>
     @endif
 </a> --}}
 <a href="{{ route('admin.offboarding.index') }}"
     class="nav-item {{ request()->routeIs('admin.offboarding*') ? 'active' : '' }}">
     <span>�</span> Offboarding & FNF
 </a>

 <div class="nav-section">Operations</div>



 <a href="{{ route('admin.ticket.index') }}"
     class="nav-item {{ request()->routeIs('admin.ticket.index*') ? 'active' : '' }}" class="nav-item ">
     <span>📨</span> Ticket Masters
 </a>


 @if ($tenant->id == 1)
     <a href="{{ route('admin.clients.index') }}"
         class="nav-item {{ request()->routeIs('admin.clients*') && !request()->routeIs('admin.clients.av-prime*') ? 'active' : '' }}">
         <span>📨</span> Fsr Client Management
     </a>
 @endif
 <a href="{{ route('admin.clients.av-prime') }}"
     class="nav-item {{ request()->routeIs('admin.clients.av-prime*') ? 'active' : '' }}">
     <span>📨</span> Client Management
 </a>




 <a href="{{ route('admin.ticket-trails.index') }}"
     class="nav-item {{ request()->routeIs('admin.ticket-trails*') ? 'active' : '' }}" class="nav-item ">
     <span>📨</span> Ticket Trail
 </a>

 <a href="{{ route('admin.assets.index') }}" class="nav-item {{ request()->routeIs('admin.asset*') ? 'active' : '' }}"
     class="nav-item ">
     <span>📨</span> Asset Assign
 </a>




 <!-- <a href="{{ route('admin.tasks.index') }}"
 <a href="{{ route('admin.assets.index') }}" class="nav-item {{ request()->routeIs('admin.asset*') ? 'active' : '' }}"
     class="nav-item ">
     <span>📨</span> Asset Assign
 </a>

 <a href="{{ route('admin.tasks.index') }}"
   class="nav-item {{ request()->routeIs('admin.tasks.index') ? 'active' : '' }}">
    <span>📨</span> Task Management
</a> -->

 <a href="{{ route('admin.tasksPerformance.index') }}"
     class="nav-item {{ request()->routeIs('admin.tasksPerformance.*') || request()->routeIs('admin.tasksPerformance.index') ? 'active' : '' }}">
     <span>📨</span> Task Performance
 </a>

 <a href="{{ route('admin.holidays.index') }}"
     class="nav-item {{ request()->routeIs('admin.holidays.index') ? 'active' : '' }}">
     <span>🕐</span> Holiday
 </a>

 <a href="{{ route('admin.attendance.index') }}"
     class="nav-item {{ request()->routeIs('admin.attendance.index') ? 'active' : '' }}">
     <span>🕐</span> Attendance
 </a>

 <a href="{{ route('admin.disputes.index') }}"
     class="nav-item {{ request()->routeIs('admin.disputes*') ? 'active' : '' }}">
     <span>📨</span> Dispute Register
 </a>

 <a href="{{ route('admin.visits.index') }}"
     class="nav-item {{ request()->routeIs('admin.visits*') ? 'active' : '' }}">
     <span>🏢</span> Visits
 </a>

 <a href="{{ route('admin.pjp.index') }}" class="nav-item {{ request()->routeIs('admin.pjp*') ? 'active' : '' }}">
     <span>📅</span> PJP Management
 </a>
 <!-- <a href="{{ route('admin.attendance.leaves') }}" class="nav-item {{ request()->routeIs('admin.attendance.leaves*') ? 'active' : '' }}">
    <span>🏖️</span> Leave Applications
    @if (($pendingTasks['pending_leaves'] ?? 0) > 0)
<span class="nav-badge-count">{{ $pendingTasks['pending_leaves'] }}</span>
@endif
  </a> -->

 <a href="{{ route('admin.leavePerformance.index') }}"
     class="nav-item {{ request()->routeIs('admin.leavePerformance*') ? 'active' : '' }}">
     <span>🏖️</span> Leave Performance
 </a>


 <a href="{{ route('admin.payroll.index') }}"
     class="nav-item {{ request()->routeIs('admin.payroll.index') ? 'active' : '' }}">
     <span>💰</span> Payroll & TA
     @if ($pendingTA ?? 0)
         <span class="nav-badge-count">{{ $pendingTA }}</span>
     @endif
 </a>
 <a href="{{ route('admin.payroll.lop') }}"
     class="nav-item {{ request()->routeIs('admin.payroll.lop*') ? 'active' : '' }}">
     <span>📉</span> LOP Register
 </a>
 <a href="{{ route('admin.payroll.ta') }}"
     class="nav-item {{ request()->routeIs('admin.payroll.ta') ? 'active' : '' }}">
     <span>🚗</span> Travel Claims
 </a>
 <a href="{{ route('admin.performance.index') }}"
     class="nav-item {{ request()->routeIs('admin.performance*') ? 'active' : '' }}">
     <span>🎯</span> Performance & KRA
 </a>

 <div class="nav-section">Legal & Compliance</div>
 <a href="{{ route('admin.compliance.index') }}"
     class="nav-item {{ request()->routeIs('admin.compliance*') ? 'active' : '' }}">
     <span>⚖️</span> Compliance & Legal
     @if ($complianceGaps ?? 0)
         <span class="nav-badge-count">{{ $complianceGaps }}</span>
     @endif
 </a>


 <div class="nav-section">Admin</div>
 <a href="{{ route('admin.action-trail.index') }}"
     class="nav-item {{ request()->routeIs('admin.action-trail.index') ? 'active' : '' }}">
     <span>🕐</span> Action-Trails
 </a>
 <a href="{{ route('admin.communication.index') }}"
     class="nav-item {{ request()->routeIs('admin.communication*') ? 'active' : '' }}">
     <span>📢</span> Communications
 </a>
 <a href="{{ route('admin.reports.index') }}"
     class="nav-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
     <span>📈</span> Reports
 </a>
 <a href="{{ route('admin.roles.index') }}" class="nav-item {{ request()->routeIs('admin.roles*') ? 'active' : '' }}">
     <span>🔑</span> Roles
 </a>
 {{-- <a href="{{ route('admin.permissions.index') }}" class="nav-item {{ request()->routeIs('admin.permissions*') ? 'active' : '' }}">
    <span>🛡️</span> Permissions
  </a> --}}
 <a href="{{ route('admin.access.index') }}"
     class="nav-item {{ request()->routeIs('admin.access*') ? 'active' : '' }}">
     <span>🔐</span>Roles Access
 </a>


 {{-- <div class="nav-section">Settings</div>
 <a href="{{ route('admin.whatsapp-template-settings.index') }}"
     class="nav-item {{ request()->routeIs('admin.whatsapp-template-settings*') ? 'active' : '' }}">
     <span>🔐</span>Whatsapp Template Settings
 </a> --}}

 {{-- <a href="{{ route('admin.web-inquiries.index') }}"
     class="nav-item {{ request()->routeIs('admin.web-inquiries*') ? 'active' : '' }}">
     <span>🌐</span>All Store inquiry
 </a> --}}

 <a href="{{ route('admin.billing.index') }}"
     class="nav-item {{ request()->routeIs('admin.billing*') ? 'active' : '' }}">
     <span>🔐</span>Billing
 </a>

 <a href="{{ route('admin.setting.index') }}"
     class="nav-item {{ request()->routeIs('admin.setting*') ? 'active' : '' }}">
     <span>🔐</span>Setting
 </a>
