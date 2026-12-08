@extends('layouts.admin')

@section('title', 'Staff Admin Dashboard')
@section('page-title', 'Staff Admin Dashboard')
@section('page-sub', 'Welcome to Staff Admin Panel')

@section('content')
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Staff Admin Dashboard</h1>
    <p>Welcome to the Staff Admin Panel</p>
  </div>
</div>

<div class="alert-strip success">
  ✅ Staff Admin panel is now active and working!
</div>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-label">Total Employees</div>
    <div class="stat-val">0</div>
    <div class="stat-sub">Active records</div>
  </div>
  
  <div class="stat-card green">
    <div class="stat-label">Present Today</div>
    <div class="stat-val">0</div>
    <div class="stat-sub">Attendance marked</div>
  </div>
  
  <div class="stat-card blue">
    <div class="stat-label">My Leaves</div>
    <div class="stat-val">View</div>
    <div class="stat-sub">Leave applications</div>
  </div>
  
  <div class="stat-card red">
    <div class="stat-label">Compliance Gaps</div>
    <div class="stat-val">0</div>
    <div class="stat-sub">Need attention</div>
  </div>
</div>

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">Quick Actions</span>
  </div>
  <div class="card-body">
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a href="#" class="btn btn-primary btn-sm">Mark Attendance</a>
      <a href="#" class="btn btn-outline btn-sm">View Employees</a>
      <a href="{{ route('staffadmin.leaves.index') }}" class="btn btn-outline btn-sm">Leave Requests</a>
      <a href="#" class="btn btn-outline btn-sm">Reports</a>
    </div>
  </div>
</div>
@endsection
