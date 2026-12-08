@extends('layouts.admin')

@section('title', 'My Dashboard')
@section('page-title', 'My Dashboard')
@section('page-sub', 'Welcome, ' . auth()->user()->name)

@section('content')
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>My Dashboard</h1>
    <p>Your pending tasks and activities</p>
  </div>
  <div style="display:flex;gap:10px;align-items:center;">
    <span class="badge badge-blue">Role: {{ auth()->user()->assignedRole->name ?? 'N/A' }}</span>
  </div>
</div>

{{-- Stats Grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:20px;margin-bottom:30px;">
  @if(($pendingTasks['pending_leaves'] ?? 0) > 0)
  <div class="stat-card">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🏖️</div>
    <div class="stat-label">Pending Leaves</div>
    <div class="stat-val">{{ $pendingTasks['pending_leaves'] }}</div>
    <div class="stat-sub">Leave requests awaiting review</div>
  </div>
  @endif

  @if(($pendingTasks['pending_payroll'] ?? 0) > 0)
  <div class="stat-card yellow">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">💰</div>
    <div class="stat-label">Pending Payroll</div>
    <div class="stat-val" style="color:var(--yellow);">{{ $pendingTasks['pending_payroll'] }}</div>
    <div class="stat-sub">Payroll entries to process</div>
  </div>
  @endif

  @if(($pendingTasks['pending_travel'] ?? 0) > 0)
  <div class="stat-card">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">✈️</div>
    <div class="stat-label">Travel Claims</div>
    <div class="stat-val">{{ $pendingTasks['pending_travel'] }}</div>
    <div class="stat-sub">Travel claims pending approval</div>
  </div>
  @endif

  @if(($pendingTasks['compliance_gaps'] ?? 0) > 0)
  <div class="stat-card red">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
    <div class="stat-label">Compliance Gaps</div>
    <div class="stat-val" style="color:var(--red);">{{ $pendingTasks['compliance_gaps'] }}</div>
    <div class="stat-sub">Documents missing or unsigned</div>
  </div>
  @endif

  @if(($pendingTasks['pending_onboarding'] ?? 0) > 0)
  <div class="stat-card">
    <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
    <div class="stat-label">Pending Onboarding</div>
    <div class="stat-val">{{ $pendingTasks['pending_onboarding'] }}</div>
    <div class="stat-sub">Employees to onboard</div>
  </div>
  @endif
</div>

{{-- Quick Actions --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-hdr">
    <span class="card-hdr-title">Quick Actions</span>
  </div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(200px, 1fr));gap:15px;">
      @can('view', 'employees')
        <a href="{{ route('admin.employees.index') }}" class="action-card">
          <div style="font-size:28px;margin-bottom:8px;">👥</div>
          <div style="font-weight:600;">View Employees</div>
        </a>
      @endcan

      @can('view', 'leaves')
        <a href="{{ route('admin.attendance.leaves') }}" class="action-card">
          <div style="font-size:28px;margin-bottom:8px;">🏖️</div>
          <div style="font-weight:600;">Manage Leaves</div>
        </a>
      @endcan

      @can('view', 'attendance')
        <a href="{{ route('admin.attendance.index') }}" class="action-card">
          <div style="font-size:28px;margin-bottom:8px;">📊</div>
          <div style="font-weight:600;">View Attendance</div>
        </a>
      @endcan

      @can('view', 'compliance')
        <a href="{{ route('admin.compliance.index') }}" class="action-card">
          <div style="font-size:28px;margin-bottom:8px;">⚖️</div>
          <div style="font-weight:600;">Compliance</div>
        </a>
      @endcan

      @can('view', 'reports')
        <a href="{{ route('admin.reports.index') }}" class="action-card">
          <div style="font-size:28px;margin-bottom:8px;">📈</div>
          <div style="font-weight:600;">Reports</div>
        </a>
      @endcan
    </div>
  </div>
</div>

<style>
.action-card {
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  padding:20px;
  background:var(--g1);
  border-radius:8px;
  text-decoration:none;
  color:var(--text);
  transition:all 0.2s;
}
.action-card:hover {
  background:var(--yl);
  transform:translateY(-2px);
  box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
</style>
@endsection
