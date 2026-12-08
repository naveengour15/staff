<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Admin') — Chalo Online</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
<style>
:root{--y:#F5C400;--k:#0A0A0A;--k2:#141414;--g1:#F5F4F0;--border:#E0DDD5;--text:#1A1A1A;--muted:#7A7672;--radius:10px;--shadow:0 2px 16px rgba(0,0,0,.07);--sidebar:230px;}
*{box-sizing:border-box;margin:0;padding:0;}
html{font-size:14px;}
body{font-family:'DM Sans',sans-serif;background:var(--g1);color:var(--text);}
.app-screen{display:flex;height:100vh;}
.sidebar{width:var(--sidebar);background:var(--k);flex-shrink:0;display:flex;flex-direction:column;overflow-y:auto;}
.sb-logo{padding:18px 16px 14px;border-bottom:1px solid rgba(255,255,255,.07);}
.sb-logo-name{font-family:'Syne',sans-serif;font-size:15px;font-weight:800;color:var(--y);}
.sb-logo-sub{font-size:10px;color:rgba(255,255,255,.3);margin-top:2px;}
.sb-sect{padding:14px 14px 4px;font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.22);}
.sb-item{display:flex;align-items:center;gap:9px;padding:9px 14px;margin:1px 8px;border-radius:7px;cursor:pointer;color:rgba(255,255,255,.5);font-size:12.5px;font-weight:500;text-decoration:none;}
.sb-item:hover{background:rgba(255,255,255,.06);color:rgba(255,255,255,.8);}
.sb-item.active{background:var(--y);color:var(--k);font-weight:700;}
.sb-bottom{margin-top:auto;padding:12px;border-top:1px solid rgba(255,255,255,.07);}
.sb-user{padding:10px 12px;background:rgba(245,196,0,.08);border:1px solid rgba(245,196,0,.2);border-radius:8px;font-size:11px;color:rgba(255,255,255,.6);margin-bottom:8px;}
.sb-user strong{display:block;color:var(--y);font-size:12px;margin-bottom:2px;}
.sb-logout{display:flex;align-items:center;gap:8px;justify-content:center;padding:8px;border-radius:7px;background:rgba(255,255,255,.06);color:rgba(255,255,255,.6);font-size:12px;font-weight:600;cursor:pointer;border:none;width:100%;}
.sb-logout:hover{background:rgba(217,59,59,.2);color:#ff9d9d;}
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;}
.topbar{background:#fff;border-bottom:1px solid var(--border);padding:0 24px;height:54px;display:flex;align-items:center;gap:14px;flex-shrink:0;}
.topbar-title{font-family:'Syne',sans-serif;font-size:15px;font-weight:700;}
.topbar-sub{font-size:11.5px;color:var(--muted);}
.content{flex:1;overflow-y:auto;padding:22px 24px;}
.card{background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:16px;}
.card-hdr{padding:13px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-hdr-title{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;}
.card-body{padding:18px;}
.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:7px;font-size:12.5px;font-weight:600;cursor:pointer;border:none;text-decoration:none;}
.btn-primary{background:var(--k);color:#fff;}
.btn-yellow{background:var(--y);color:var(--k);}
.btn-outline{background:transparent;color:var(--text);border:1.5px solid var(--border);}
.btn-red{background:#FDEAEA;color:#A02020;border:1px solid #f5c0c0;}
.btn-sm{padding:5px 11px;font-size:11.5px;}
table{width:100%;border-collapse:collapse;font-size:12.5px;}
thead th{background:var(--k);color:var(--y);font-size:9.5px;font-weight:700;letter-spacing:.7px;text-transform:uppercase;padding:9px 14px;text-align:left;}
tbody tr{border-bottom:1px solid var(--border);}
tbody td{padding:10px 14px;vertical-align:middle;}
.badge{display:inline-flex;padding:2px 8px;border-radius:20px;font-size:10.5px;font-weight:700;}
.badge-green{background:#E6F7EE;color:#127240;}
.badge-gray{background:#ECEAE3;color:var(--muted);}
input,select,textarea{border:1.5px solid var(--border);border-radius:7px;padding:8px 11px;font-size:13px;background:var(--g1);width:100%;outline:none;}
label{font-size:10.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.4px;display:block;margin-bottom:5px;}
.field{margin-bottom:14px;}
.alert{padding:10px 14px;border-radius:8px;font-size:12.5px;margin-bottom:14px;}
.alert-ok{background:#E6F7EE;color:#127240;border:1px solid #b8ebd2;}
.alert-err{background:#FDEAEA;color:#A02020;border:1px solid #f5c0c0;}
.page-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:10px;}
.page-hdr h2{font-family:'Syne',sans-serif;font-size:18px;font-weight:800;}
</style>
@stack('styles')
</head>
<body>
<div class="app-screen">
  @include('servicecenter.admin.layouts.sidemenu')
  <div class="main">
    <div class="topbar">
      <div>
        <div class="topbar-title">@yield('title')</div>
        <div class="topbar-sub">@yield('subtitle')</div>
      </div>
      <div style="margin-left:auto;">@yield('topbar-action')</div>
    </div>
    <div class="content">
      @if (session('status'))
        <div class="alert alert-ok">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert-err">{{ $errors->first() }}</div>
      @endif
      @yield('content')
    </div>
  </div>
</div>
@stack('scripts')
</body>
</html>
