<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Onboarding Success — Chalo Online HR</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--y:#F5C400;--k:#0A0A0A;--green:#1A9E5C;--greenl:#E6F7EE;--g1:#F5F4F0;--blue:#2B5CE6;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:var(--g1);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
.card{background:white;border-radius:14px;box-shadow:0 2px 16px rgba(0,0,0,0.07);max-width:550px;width:100%;padding:40px;text-align:center;}
.icon{width:80px;height:80px;border-radius:50%;background:var(--greenl);display:inline-flex;align-items:center;justify-content:center;font-size:40px;margin-bottom:20px;}
h1{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;margin-bottom:12px;color:var(--k);}
p{font-size:15px;color:#7A7672;line-height:1.6;margin-bottom:16px;}
.ref-box{background:var(--g1);padding:16px;border-radius:10px;margin:20px 0;border:2px dashed var(--y);}
.ref-code{font-family:'DM Mono',monospace;font-size:22px;font-weight:700;color:var(--k);letter-spacing:2px;}
.btn{display:inline-block;padding:12px 28px;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;cursor:pointer;border:none;transition:all 0.15s;}
.btn-primary{background:var(--k);color:white;}
.btn-outline{background:transparent;color:var(--k);border:1.5px solid #E0DDD5;}
.btn-group{display:flex;gap:12px;justify-content:center;margin-top:24px;}
</style>
</head>
<body>
<div class="card">
  <div class="icon">🎉</div>
  <h1>Submission Successful!</h1>
  <p>Your onboarding form has been submitted successfully. Please save your reference number for future correspondence.</p>

  <div class="ref-box">
    <div style="font-size:12px;font-weight:700;text-transform:uppercase;color:#7A7672;margin-bottom:8px;">Reference Number</div>
    <div class="ref-code">{{ $ref }}</div>
  </div>

  <p style="font-size:13px;">Our HR team will review your submission and get back to you within 2-3 business days.</p>

  <div class="btn-group">
    <a href="{{ url('/') }}" class="btn btn-outline">Back to Home</a>
  </div>
</div>
</body>
</html>
