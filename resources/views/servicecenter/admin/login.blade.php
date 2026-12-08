<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Service Ticket Tracker — Chalo Online</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Syne:wght@600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@include('servicecenter.admin.common.style')
</head>
<body>
<div class="login-screen" id="login-screen">
  <div class="login-bg-pattern"></div>
  <div class="login-box">
    <div class="login-hdr">
      <div class="login-logo">CHALO ONLINE</div>
      <div class="login-sub">Service Center &amp; Ticket Tracking System</div>
    </div>
    {{-- <div class="role-tabs"> --}}
      {{-- <div class="role-tab active" data-role="admin" onclick="switchRoleTab('admin')">Admin</div> --}}
      {{-- <div class="role-tab" data-role="sc" onclick="switchRoleTab('sc')">Service Center</div> --}}
      {{-- <div class="role-tab" data-role="eng" onclick="switchRoleTab('eng')">Engineer</div> --}}
    {{-- </div> --}}
    <div class="login-body" style="padding-top:30px;">
      <div class="login-err" id="login-err"></div>

      @if ($errors->any())
    <div class="login-err" style="display:block;">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@if(session('error'))
    <div class="login-err" style="display:block;">
        {{ session('error') }}
    </div>
@endif

{{-- <form action="{{ route('service-center.admin.login.submit') }}" method="POST"> --}}
<form action="{{ route('login.submit') }}" method="POST">

    @csrf

    <div class="field">
        <label class="lbl">Email / Mobile</label>
        <input type="text"
               name="login"
               value="{{ old('login') }}"
               placeholder="Enter Email or Mobile"
               required>
    </div>

    <div class="field">
        <label class="lbl">Password</label>
        <input type="password"
               name="password"
               placeholder="Enter Password"
               required>
    </div>

    <button class="btn btn-yellow btn-block"
            type="submit"
            style="margin-top:8px;padding:10px;">
        Login →
    </button>

</form>
    </div>
  </div>
  <div class="login-track-link" onclick="openTrack()">📦 Customer? Track your ticket status →</div>
</div>

<!-- ═══════════ CUSTOMER TRACK SCREEN (no login required) ═══════════ -->
<div class="track-screen" id="track-screen">
  <div class="track-back" onclick="closeTrack()">← Back to Login</div>
  <div class="track-box">
    <div class="login-hdr" style="border-radius:16px 16px 0 0;">
      <div class="login-logo">TRACK YOUR TICKET</div>
      <div class="login-sub">Enter your Serial No &amp; Mobile Number</div>
    </div>
    <div class="login-body">
      <div class="form-grid">
        <div class="field"><label class="lbl">Customer Serial No</label><input type="text" id="trk-serial" placeholder="e.g. SN20260011"></div>
        <div class="field"><label class="lbl">Mobile No</label><input type="text" id="trk-mobile" placeholder="10-digit mobile"></div>
      </div>
      <button class="btn btn-yellow btn-block" style="margin-top:14px;padding:10px;" onclick="doTrack()">🔍 Track Ticket</button>
      <div id="trk-result" style="margin-top:18px;"></div>
    </div>
  </div>
</div>

<div id="toast"></div>
<script src="app.js"></script>
<script>
// If already logged in, skip straight to the app instead of showing the login form again.
if(currentUser){
  const homes = { admin:'a-dashboard.html', sc:'s-dashboard.html', eng:'e-tickets.html' };
  window.location.href = homes[currentUser.role] || 'a-dashboard.html';
}
</script>
</body>
</html>
