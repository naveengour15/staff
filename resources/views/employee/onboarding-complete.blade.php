<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Onboarding Complete — Chalo Online HR</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--y:#F5C400;--k:#0A0A0A;--green:#1A9E5C;--greenl:#E6F7EE;--g1:#F5F4F0;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:var(--g1);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
.card{background:white;border-radius:14px;box-shadow:0 2px 16px rgba(0,0,0,0.07);max-width:600px;width:100%;padding:40px;text-align:center;}
.icon{width:80px;height:80px;border-radius:50%;background:var(--greenl);display:inline-flex;align-items:center;justify-content:center;font-size:40px;margin-bottom:20px;}
h1{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;margin-bottom:12px;color:var(--k);}
p{font-size:15px;color:#7A7672;line-height:1.6;margin-bottom:16px;}
.badge{display:inline-block;padding:6px 14px;border-radius:20px;font-size:13px;font-weight:700;background:var(--greenl);color:var(--green);margin-bottom:20px;}
.details{text-align:left;background:var(--g1);padding:20px;border-radius:10px;margin-top:24px;}
.details div{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #E0DDD5;}
.details div:last-child{border-bottom:none;}
.details label{font-size:12px;font-weight:700;text-transform:uppercase;color:#7A7672;}
</style>
</head>
<body>
<div class="card">
  <div class="icon">✅</div>
  <span class="badge">Onboarding Complete</span>
  <h1>Thank You, {{ $employee->first_name ?? $employee->full_name }}!</h1>
  <p>Your onboarding process has been completed successfully. Our HR team has been notified and will review your submission.</p>

  <div class="details">
    <div>
      <label>Name</label>
      <span>{{ $employee->full_name }}</span>
    </div>
    <div>
      <label>Email</label>
      <span>{{ $employee->email }}</span>
    </div>
    <div>
      <label>Position</label>
      <span>{{ $employee->position }}</span>
    </div>
    <div>
      <label>Completed At</label>
      <span>{{ $employee->onboarding_completed_at?->format('d M Y, h:i A') ?? 'Just Now' }}</span>
    </div>
  </div>

  <p style="margin-top:24px;font-size:13px;">You will receive further communication from our HR team regarding your joining formalities.</p>
</div>
</body>
</html>
