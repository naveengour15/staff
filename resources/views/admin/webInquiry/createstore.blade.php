<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ getTenantName() }} Onboarding</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--y:#f5c400;--bg:#fff;--bg3:#f5f4f0;--bdr:#e8e6e0;--txt:#111;--txt2:#666;--txt3:#999}
.app{background:var(--bg);border-radius:20px;overflow:hidden;border:1.5px solid var(--bdr);font-family:var(--font-sans,system-ui,sans-serif);max-width:500px;margin:0 auto}
.header{background:var(--y);padding:20px 20px 0;position:relative;overflow:hidden}
.hd1{position:absolute;right:-20px;top:-20px;width:120px;height:120px;border-radius:50%;background:rgba(0,0,0,0.06)}
.hd2{position:absolute;right:20px;bottom:-30px;width:80px;height:80px;border-radius:50%;background:rgba(0,0,0,0.04)}
.hbrand{font-size:13px;font-weight:700;color:#000;letter-spacing:1px;text-transform:uppercase;margin-bottom:16px;display:flex;align-items:center;gap:6px}
.hbrand-icon{border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--y);font-size:14px}
.step-track{display:flex;align-items:center;margin-bottom:20px;position:relative;z-index:1}
.st-item{display:flex;align-items:center;flex:1}
.st-item:last-child{flex:0}
.st-bubble{width:34px;height:34px;border-radius:50%;background:#fff;border:2px solid rgba(0,0,0,0.15);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#000;flex-shrink:0;transition:all .3s}
.st-bubble.active{background:#000;color:var(--y);border-color:#000}
.st-bubble.done{background:#000;color:var(--y);border-color:#000}
.st-line{flex:1;height:2px;background:rgba(0,0,0,0.15);transition:background .3s}
.st-line.done{background:#000}
.htabs{display:flex;border-top:1.5px solid rgba(0,0,0,0.12);margin:0 -20px}
.htab{flex:1;padding:10px 0;text-align:center;font-size:10px;font-weight:700;color:rgba(0,0,0,0.4);border-bottom:3px solid transparent;transition:all .2s;text-transform:uppercase;letter-spacing:.4px}
.htab.active{color:#000;border-bottom-color:#000}
.body{padding:24px 20px}
.panel{display:none}.panel.show{display:block}
.prog-bar{height:4px;background:var(--bdr);border-radius:2px;margin-bottom:24px}
.prog-fill{height:100%;background:var(--y);border-radius:2px;transition:width .4s cubic-bezier(.4,0,.2,1)}
.eyebrow{display:flex;align-items:center;gap:8px;margin-bottom:10px}
.epill{background:var(--y);color:#000;font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;letter-spacing:.5px;text-transform:uppercase}
.eline{flex:1;height:1px;background:var(--bdr)}
.stitle{font-size:24px;font-weight:800;color:var(--txt);line-height:1.2;margin-bottom:4px}
.sdesc{font-size:13px;color:var(--txt2);margin-bottom:22px;line-height:1.5}
.field{margin-bottom:16px}
.flabel{font-size:11px;font-weight:700;color:var(--txt2);letter-spacing:.8px;text-transform:uppercase;display:flex;align-items:center;gap:6px;margin-bottom:7px}
.flabel-ic{font-size:13px;color:var(--y);background:#000;padding:3px;border-radius:4px;line-height:1;display:inline-flex}
.finput{width:100%;background:var(--bg3);border:1.5px solid var(--bdr);border-radius:12px;padding:13px 16px;font-size:15px;color:var(--txt);outline:none;font-family:inherit;transition:border-color .2s;-webkit-appearance:none}
.finput::placeholder{color:var(--txt3)}
.finput:focus{border-color:var(--y);background:#fff}
textarea.finput{resize:none;height:80px;line-height:1.5}
select.finput{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23999' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center;background-color:var(--bg3);cursor:pointer}
.g2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.otp-wrap{display:flex;gap:7px;margin-bottom:8px}
.otp-box{width:44px;height:54px;text-align:center;font-size:20px;font-weight:700;background:var(--bg3);border:1.5px solid var(--bdr);border-radius:12px;color:var(--txt);outline:none;transition:border-color .2s;font-family:inherit;flex-shrink:0}
.otp-box:focus{border-color:var(--y);background:#fff}
.otp-note{font-size:12px;color:var(--txt3)}.otp-note span{color:#a07800;cursor:pointer;font-weight:700;text-decoration:underline}
.divider{height:1px;background:var(--bdr);margin:4px 0 18px}
.btype-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-bottom:4px}
.btype-card{position:relative;cursor:pointer}
.btype-card input[type=radio]{position:absolute;opacity:0;width:0;height:0}
.btype-label{display:flex;flex-direction:column;align-items:flex-start;gap:6px;padding:14px 14px 12px;background:var(--bg3);border:1.5px solid var(--bdr);border-radius:14px;cursor:pointer;transition:all .2s;height:100%}
.btype-card input:checked+.btype-label{background:#fffbe6;border-color:var(--y);border-width:2px}
.btype-icon{width:38px;height:38px;border-radius:10px;background:#e8e6e0;display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--txt2);transition:all .2s;flex-shrink:0}
.btype-card input:checked+.btype-label .btype-icon{background:#000;color:var(--y)}
.btype-name{font-size:13px;font-weight:700;color:var(--txt);line-height:1.3}
.btype-sub{font-size:11px;color:var(--txt3);line-height:1.3}
.radio-dot{width:16px;height:16px;border-radius:50%;border:2px solid var(--bdr);background:#fff;margin-left:auto;align-self:flex-start;transition:all .2s;flex-shrink:0;display:flex;align-items:center;justify-content:center}
.btype-card input:checked+.btype-label .radio-dot{border-color:#000;background:#000}
.radio-inner{width:6px;height:6px;border-radius:50%;background:var(--y);display:none}
.btype-card input:checked+.btype-label .radio-dot .radio-inner{display:block}
.btn-next{width:100%;background:#000;color:var(--y);border:none;height:52px;border-radius:14px;font-size:15px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;letter-spacing:.2px;transition:opacity .15s;margin-top:8px}
.btn-next:hover{opacity:.88}
.btn-row{display:flex;gap:10px;margin-top:8px}
.btn-back{width:52px;height:52px;border-radius:14px;border:1.5px solid var(--bdr);background:var(--bg);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--txt2);font-size:20px;flex-shrink:0;transition:border-color .2s}
.btn-back:hover{border-color:#000;color:#000}

.success-wrap{padding:10px 0 20px;text-align:center}
.success-icon-ring{width:80px;height:80px;border-radius:50%;background:var(--y);margin:0 auto 20px;display:flex;align-items:center;justify-content:center;position:relative}
.success-icon-ring::after{content:'';position:absolute;inset:-5px;border-radius:50%;border:2px solid var(--y);opacity:.3}
.success-icon-ring i{font-size:36px;color:#000}
.success-title{font-size:22px;font-weight:800;color:var(--txt);margin-bottom:8px}
.success-divider{width:40px;height:3px;background:var(--y);border-radius:2px;margin:0 auto 20px}
.success-msg-card{background:var(--bg3);border:1.5px solid var(--bdr);border-radius:16px;padding:20px;text-align:left;position:relative;overflow:hidden}
.success-msg-card::before{content:'';position:absolute;top:0;left:0;width:4px;height:100%;background:var(--y);border-radius:2px 0 0 2px}
.success-msg-card p{font-size:14px;color:var(--txt2);line-height:1.7;margin:0}
.success-msg-card p strong{color:var(--txt);font-weight:700}
.success-num-badge{display:inline-flex;align-items:center;gap:6px;background:#000;color:var(--y);font-size:13px;font-weight:700;padding:6px 14px;border-radius:8px;margin-top:14px}
.success-ref{font-size:11px;color:var(--txt3);margin-top:16px;text-align:center}
</style>
</head>
<body>
<div class="app">
  <div class="header">
    <div class="hd1"></div><div class="hd2"></div>
    <div class="hbrand">
      <div class="hbrand-icon">
        {{-- <a href="{{ url('/') }}"><img src="https://chaloonline.in/websiteteheme/public/themes/frontend/chaloonline/logos/blacklogo.png" style="max-height: 35px; margin: 10px 0;" class="img-fluid" alt="doccure-logo"></a> --}}

        @php
            $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();
        @endphp
                
         @if($tenant && $tenant?->dark_logo)
             <img src="{{ Storage::disk('s3')->url($tenant->dark_logo) }}"
              style="height:30px;width:auto;"
              alt="Logo">
         @endif
      </div>
    </div>
    <div class="step-track">
      <div class="st-item"><div class="st-bubble active" id="b1"><i class="ti ti-device-mobile"></i></div><div class="st-line" id="l1"></div></div>
      <div class="st-item"><div class="st-bubble" id="b2">2</div><div class="st-line" id="l2"></div></div>
      <div class="st-item"><div class="st-bubble" id="b3">3</div><div class="st-line" id="l3"></div></div>
      <div class="st-item"><div class="st-bubble" id="b4">4</div><div class="st-line" id="l4"></div></div>
      <div class="st-bubble" id="b5"><i class="ti ti-check"></i></div>
    </div>
    <div class="htabs">
      <div class="htab active" id="t1">Mobile</div>
      <div class="htab" id="t2">Business</div>
      <div class="htab" id="t3">Type</div>
      <div class="htab" id="t4">Location</div>
      <div class="htab" id="t5">Done</div>
    </div>
  </div>

  <div class="body">
    <div class="prog-bar"><div class="prog-fill" id="prog" style="width:20%"></div></div>

    <div class="panel show" id="p1">
      <div class="eyebrow"><span class="epill">Step 1 of 4</span><div class="eline"></div></div>
      <div class="stitle">Number verify<br>karein</div>
      <div class="sdesc">Secure OTP bhejenge aapke mobile par</div>
      <div class="field">
        <div class="flabel"><span class="flabel-ic"><i class="ti ti-device-mobile"></i></span> Mobile Number</div>
     
        <input class="finput" type="tel" id="mob" name="phone"
       placeholder="+91 98765 43210"
       pattern="\d{10}"
       maxlength="10"
       inputmode="numeric"
       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
       required>
      </div>
      <div id="otp-sec" style="display:none">
        <div class="divider"></div>
        <div class="field">
          <div class="flabel"><span class="flabel-ic"><i class="ti ti-lock"></i></span> Enter OTP</div>
          <div class="otp-wrap">
            <input class="otp-box" maxlength="1" inputmode="numeric" type="text">
            <input class="otp-box" maxlength="1" inputmode="numeric" type="text">
            <input class="otp-box" maxlength="1" inputmode="numeric" type="text">
            <input class="otp-box" maxlength="1" inputmode="numeric" type="text">
            <input class="otp-box" maxlength="1" inputmode="numeric" type="text">
            <input class="otp-box" maxlength="1" inputmode="numeric" type="text">
          </div>
          <div class="otp-note">Code nahi aaya? <span id="resendOtp">Resend karein</span></div>
        </div>
      </div>
      <button class="btn-next" id="btn1">
        <i class="ti ti-send"></i>
        <span id="btn1txt">OTP Bhejo</span>
      </button>
    </div>

    <div class="panel" id="p2">
      <div class="eyebrow"><span class="epill">Step 2 of 4</span><div class="eline"></div></div>
      <div class="stitle">Business ki<br>details</div>
      <div class="sdesc">Aapka brand hum tak pohunche</div>
      <div class="field">
        <div class="flabel"><span class="flabel-ic"><i class="ti ti-building-store"></i></span> Business Name</div>
        <input class="finput" type="text" id="biz" placeholder="e.g. Sharma Enterprises"  required>
      </div>
      <div class="field">
        <div class="flabel"><span class="flabel-ic"><i class="ti ti-mail"></i></span> Email Address</div>
        <input class="finput" type="email" id="email" placeholder="you@business.com" required>
      </div>
      <div class="btn-row">
        <button class="btn-back" onclick="go(1)"><i class="ti ti-arrow-left"></i></button>
        <button class="btn-next" style="flex:1" onclick="step2()"><i class="ti ti-arrow-right"></i> Aage Badho</button>
      </div>
    </div>

    <div class="panel" id="p3">
      <div class="eyebrow"><span class="epill">Step 3 of 4</span><div class="eline"></div></div>
      <div class="stitle">Business type<br>chunein</div>
      <div class="sdesc">Aapka business kis category mein aata hai?</div>
      <div class="btype-grid">
        <div class="btype-card">
          <input type="radio" name="btype" id="bt3" value="staff">
          <label class="btype-label" for="bt3">
            <div style="display:flex;width:100%;justify-content:space-between;align-items:flex-start">
              <div class="btype-icon"><i class="ti ti-users"></i></div>
              <div class="radio-dot"><div class="radio-inner"></div></div>
            </div>
            <div class="btype-name">Staff Management</div>
            <div class="btype-sub">Team, HR, payroll</div>
          </label>
        </div>
        
        <div class="btype-card">
          <input type="radio" name="btype" id="bt1" value="electronic">
          <label class="btype-label" for="bt1">
            <div style="display:flex;width:100%;justify-content:space-between;align-items:flex-start">
              <div class="btype-icon"><i class="ti ti-device-laptop"></i></div>
              <div class="radio-dot"><div class="radio-inner"></div></div>
            </div>
            <div class="btype-name">Electronics Store</div>
            <div class="btype-sub">Gadgets, appliances</div>
          </label>
        </div>
        <div class="btype-card">
          <input type="radio" name="btype" id="bt5" value="quiz">
          <label class="btype-label" for="bt5">
            <div style="display:flex;width:100%;justify-content:space-between;align-items:flex-start">
              <div class="btype-icon"><i class="ti ti-brain"></i></div>
              <div class="radio-dot"><div class="radio-inner"></div></div>
            </div>
            <div class="btype-name">FSR Quiz</div>
            <div class="btype-sub">Quiz</div>
          </label>
        </div>

        {{-- <div class="btype-card">
          <input type="radio" name="btype" id="bt2" value="restaurant">
          <label class="btype-label" for="bt2">
            <div style="display:flex;width:100%;justify-content:space-between;align-items:flex-start">
              <div class="btype-icon"><i class="ti ti-tools-kitchen-2"></i></div>
              <div class="radio-dot"><div class="radio-inner"></div></div>
            </div>
            <div class="btype-name">Restaurant</div>
            <div class="btype-sub">Food, cafe, dhaba</div>
          </label>
        </div>
        
        <div class="btype-card">
          <input type="radio" name="btype" id="bt4" value="appointment">
          <label class="btype-label" for="bt4">
            <div style="display:flex;width:100%;justify-content:space-between;align-items:flex-start">
              <div class="btype-icon"><i class="ti ti-calendar-event"></i></div>
              <div class="radio-dot"><div class="radio-inner"></div></div>
            </div>
            <div class="btype-name">Appointment Booking</div>
            <div class="btype-sub">Salon, clinic, service</div>
          </label>
        </div> --}}
      </div>
      <div class="btn-row" style="margin-top:16px">
        <button class="btn-back" onclick="go(2)"><i class="ti ti-arrow-left"></i></button>
        <button class="btn-next" style="flex:1" onclick="step3()"><i class="ti ti-arrow-right"></i> Aage Badho</button>
      </div>
    </div>

    <div class="panel" id="p4">
      <div class="eyebrow"><span class="epill">Last step!</span><div class="eline"></div></div>
      <div class="stitle">Location<br>batao</div>
      <div class="sdesc">Aapki city se hum better serve karenge</div>
      <div class="g2">
        <div class="field">
          <div class="flabel"><span class="flabel-ic"><i class="ti ti-map"></i></span> State</div>
           <select class="finput" id="state" required>
            <option value="">Select State</option>
            @foreach($states as $state)
                <option value="{{ $state->id }}">{{ $state->name }}</option>
            @endforeach
        </select>
        </div>

      
        <div class="field">
          <div class="flabel"><span class="flabel-ic"><i class="ti ti-building-community"></i></span> City</div>
          
          <select class="finput" id="city" required>
            <option value="">Select City...</option>
          </select>
        </div>
      </div>
      <div class="field">
        <div class="flabel"><span class="flabel-ic"><i class="ti ti-map-pin"></i></span> Full Address</div>
        <textarea class="finput" id="addr" placeholder="Plot, street, area, landmark..."></textarea>
      </div>
      <div class="btn-row">
        <button class="btn-back" onclick="go(3)"><i class="ti ti-arrow-left"></i></button>
        <button class="btn-next" style="flex:1" onclick="submit()"><i class="ti ti-rocket"></i> Submit Karein</button>
      </div>
    </div>

    <div class="panel" id="p5">
      <div class="success-wrap">
        <div class="success-icon-ring"><i class="ti ti-circle-check"></i></div>
        <div class="success-title">Registration Successful</div>
        <div class="success-divider"></div>
        <div class="success-msg-card">
          <p>Thank you for registering with <strong>{{ getTenantName() }}</strong>. Your application has been received and is currently under review.</p>
          <p style="margin-top:10px">All further updates regarding your account activation and onboarding steps will be delivered directly to your registered mobile number.</p>
          <!-- <div class="success-num-badge">
            <i class="ti ti-device-mobile"></i>
            <span id="s-mob">—</span>
          </div> -->
          <p style="margin-top:14px;font-size:13px">If you have any queries, feel free to reach out to our support team.</p>
        </div>
        <!-- <div class="success-ref">Reference ID &nbsp;·&nbsp; <strong id="s-ref">—</strong></div> -->
      </div>

     <div style="margin-top:25px;text-align:center;">
          <a href="#"
            id="loginBtn"
            class="btn btn-primary"
            style="padding:12px 30px;border-radius:8px;font-size:15px;font-weight:600;min-width:200px;display:inline-flex;align-items:center;justify-content:center;gap:8px;text-decoration:none; background:#000; color: #f5c400;
                border-radius: 35px;" >
              <i class="ti ti-login"></i>
              Login Now
          </a>
      </div>
    </div>

  </div>
</div>
{{-- 
<script>
let otpSent=false;
const pcts=['20%','40%','60%','80%','100%'];
function go(n){
  document.querySelectorAll('.panel').forEach(p=>p.classList.remove('show'));
  document.getElementById('p'+n).classList.add('show');
  document.getElementById('prog').style.width=pcts[n-1];
  [1,2,3,4,5].forEach(i=>{
    const b=document.getElementById('b'+i);
    const t=document.getElementById('t'+i);
    b.className='st-bubble'+(i===n?' active':i<n?' done':'');
    if(i<n) b.innerHTML='<i class="ti ti-check"></i>';
    else if(i===1) b.innerHTML='<i class="ti ti-device-mobile"></i>';
    else if(i===5) b.innerHTML='<i class="ti ti-check"></i>';
    else b.textContent=i;
    if(t) t.className='htab'+(i===n?' active':'');
    if(i<5){const l=document.getElementById('l'+i);if(l)l.className='st-line'+(i<n?' done':'');}
  });
}
document.getElementById('btn1').addEventListener('click',function(){
  if(!otpSent){
    const m=document.getElementById('mob').value.trim();
    if(m.length<10){alert('Valid mobile number dalein');return;}
    document.getElementById('otp-sec').style.display='block';
    document.getElementById('btn1txt').textContent='Verify & Continue';
    document.querySelector('#btn1 i').className='ti ti-lock';
    otpSent=true;
    const boxes=document.querySelectorAll('.otp-box');
    boxes.forEach((b,i)=>{
      b.addEventListener('input',()=>{b.value=b.value.replace(/\D/,'');if(b.value&&i<5)boxes[i+1].focus();});
      b.addEventListener('keydown',e=>{if(e.key==='Backspace'&&!b.value&&i>0)boxes[i-1].focus();});
    });
    boxes[0].focus();
  }else{
    const otp=[...document.querySelectorAll('.otp-box')].map(x=>x.value).join('');
    if(otp.length<6){alert('Poora OTP dalein');return;}
    go(2);
  }
});
function step2(){
  if(!document.getElementById('biz').value.trim()||!document.getElementById('email').value.trim()){alert('Dono fields fill karein');return;}
  go(3);
}
function step3(){
  const sel=document.querySelector('input[name="btype"]:checked');
  if(!sel){alert('Business type select karein');return;}
  go(4);
}
function submit(){
  const st=document.getElementById('state').value;
  const ci=document.getElementById('city').value.trim();
  const ad=document.getElementById('addr').value.trim();
  if(!st||!ci||!ad){alert('Sabhi fields fill karein');return;}
  document.getElementById('s-mob').textContent=document.getElementById('mob').value;
  const ref='BIZ-'+Math.random().toString(36).substring(2,8).toUpperCase();
  document.getElementById('s-ref').textContent=ref;
  go(5);
}
</script> --}}




<script>
let otpSent = false;
let phoneNumber = '';
let inquiryId = null;

const pcts = ['20%','40%','60%','80%','100%'];

/* ================= STEP NAV ================= */
function go(n){
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('show'));
  document.getElementById('p'+n).classList.add('show');

  document.getElementById('prog').style.width = pcts[n-1];

  [1,2,3,4,5].forEach(i => {
    const b = document.getElementById('b'+i);
    const t = document.getElementById('t'+i);

    b.className = 'st-bubble' + (i===n?' active': i<n?' done':'');

    if(i<n) b.innerHTML = '<i class="ti ti-check"></i>';
    else if(i===1) b.innerHTML = '<i class="ti ti-device-mobile"></i>';
    else if(i===5) b.innerHTML = '<i class="ti ti-check"></i>';
    else b.textContent = i;

    if(t) t.className = 'htab' + (i===n?' active':'');

    if(i<5){
      const l = document.getElementById('l'+i);
      if(l) l.className = 'st-line' + (i<n?' done':'');
    }
  });
}

// /* ================= OTP CLICK ================= */
// document.getElementById('btn1').addEventListener('click', function () {

//   /* ---------------- SEND OTP ---------------- */
//   if (!otpSent) {

//     phoneNumber = document.getElementById('mob').value.trim();

//     if (phoneNumber.length < 10) {
//       alert('Valid mobile number dalein');
//       return;
//     }

//     fetch("{{ route('inquiry.send-otp') }}", {
//       method: "POST",
//       headers: {
//         "Content-Type": "application/json",
//         "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
//       },
//       body: JSON.stringify({ phone: phoneNumber })
//     })
//     .then(res => res.json())
//     .then(res => {

//       console.log(res);

//       if (!res.status) {
//         alert(res.message || 'OTP failed');
//         return;
//       }

//       if (res.status === 'blocked') {
//         alert(res.message);
//         return;
//       }

//       if (res.status === 'resume') {
//         inquiryId = res.enquiry_id;

//         document.getElementById('otp-sec').style.display = 'block';
//         document.getElementById('btn1txt').textContent = 'Verify OTP';
//         otpSent = true;

//         document.getElementById('biz').value = res.data?.business_name ?? '';
//         document.getElementById('email').value = res.data?.email ?? '';

//         go(Math.max(2, res.current_step || 2));
//         setupOtpBoxes();
//         return;
//       }

//       // NEW USER
//       inquiryId = res.enquiry_id;

//       document.getElementById('otp-sec').style.display = 'block';
//       document.getElementById('btn1txt').textContent = 'Verify OTP';
//       otpSent = true;

//       setupOtpBoxes();
//     });

//   }

//   /* ---------------- VERIFY OTP ---------------- */
//   else {

//     let otp = [...document.querySelectorAll('.otp-box')]
//       .map(x => x.value).join('');

//     if (otp.length < 6) {
//       alert('Poora OTP dalein');
//       return;
//     }

//     fetch("{{ route('inquiry.verify-otp') }}", {
//       method: "POST",
//       headers: {
//         "Content-Type": "application/json",
//         "Accept": "application/json",
//         "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
//       },
//       body: JSON.stringify({
//         phone: phoneNumber,
//         otp: otp
//       })
//     })
//     .then(res => res.json())
//     .then(res => {

//       console.log(res);

//       if (!res.status) {
//         alert(res.message || 'Invalid OTP');
//         return;
//       }

//       inquiryId = res.enquiry_id;

//       let step = res.current_step || 2;
//       if (step < 2) step = 2;

//       go(step);
//     });
//   }
// });


document.getElementById('btn1').addEventListener('click', function () {

  /* ================= SEND OTP ================= */
  if (!otpSent) {

    phoneNumber = document.getElementById('mob').value.trim();

    if (phoneNumber.length < 10) {
      alert('Valid mobile number dalein');
      return;
    }

    fetch("{{ route('inquiry.send-otp') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ phone: phoneNumber })
    })
    .then(res => res.json())
    .then(res => {

      console.log(res);

      if (res.status === 'blocked') {
        alert(res.message);
        return;
      }

      if (!res.status && res.status !== 'resume') {
        alert(res.message || 'OTP failed');
        return;
      }

      /* ================= RESUME ================= */
      if (res.status === 'resume') {

        inquiryId = res.enquiry_id;

        document.getElementById('otp-sec').style.display = 'block';
        document.getElementById('btn1txt').textContent = 'Verify OTP';
        otpSent = true;

        fillResumeData(res.data, res.current_step);
        setupOtpBoxes();
        return;
      }

      /* ================= NEW USER ================= */
      inquiryId = res.enquiry_id;

      document.getElementById('otp-sec').style.display = 'block';
      document.getElementById('btn1txt').textContent = 'Verify OTP';
      otpSent = true;

      setupOtpBoxes();
    });

  }

  /* ================= VERIFY OTP ================= */
  else {

    let otp = [...document.querySelectorAll('.otp-box')]
      .map(x => x.value).join('');

    if (otp.length < 6) {
      alert('Poora OTP dalein');
      return;
    }

    fetch("{{ route('inquiry.verify-otp') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({
        phone: phoneNumber,
        otp: otp
      })
    })
    .then(res => res.json())
    .then(res => {

      console.log(res);

      if (!res.status) {
        alert(res.message || 'Invalid OTP');
        return;
      }

      inquiryId = res.enquiry_id;

      let step = res.current_step || 2;
      if (step < 2) step = 2;

      go(step);
    });
  }
});


function fillResumeData(data, currentStep) {

  // Step fix
  go(currentStep);

  // Business info
  document.getElementById('biz').value = data.business_name ?? '';
  document.getElementById('email').value = data.email ?? '';
  document.getElementById('addr').value = data.address ?? '';

  // Location
  document.getElementById('state').value = data.state ?? '';

  // CITY fix
  if (data.city) {
    document.getElementById('city').innerHTML =
      `<option selected value="${data.city}">${data.city}</option>`;
  }

  // Business type FIX 🔥
  if (data.business_type) {
    const radio = document.querySelector(
      `input[name="btype"][value="${data.business_type}"]`
    );
    if (radio) radio.checked = true;
  }
}

/* ================= OTP BOX HANDLER ================= */
// function setupOtpBoxes(){
//   const boxes = document.querySelectorAll('.otp-box');

//   boxes.forEach((b,i) => {

//     b.value = '';

//     b.oninput = () => {
//       b.value = b.value.replace(/\D/g,'');
//       if(b.value && i < 5) boxes[i+1].focus();
//     };

//     b.onkeydown = (e) => {
//       if(e.key === 'Backspace' && !b.value && i > 0){
//         boxes[i-1].focus();
//       }
//     };
//   });

//   boxes[0].focus();
// }

function setupOtpBoxes() {
  const boxes = document.querySelectorAll('.otp-box');

  boxes.forEach((b, i) => {

    b.value = '';

    b.oninput = () => {
      b.value = b.value.replace(/\D/, '');
      if (b.value && i < boxes.length - 1) {
        boxes[i + 1].focus();
      }
    };

    b.onkeydown = (e) => {
      if (e.key === 'Backspace' && !b.value && i > 0) {
        boxes[i - 1].focus();
      }
    };
  });

  if (boxes.length) boxes[0].focus();
}

/* ================= STEP 2 ================= */
function validateEmail(email){
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function step2(){

  let name = document.getElementById('biz').value.trim();
  let email = document.getElementById('email').value.trim();

  if(!name || !email){
    alert('All fields required');
    return;
  }

  if(!validateEmail(email)){
    alert('Valid email enter karein');
    return;
  }

  fetch("{{ route('inquiry.save-step') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      id: inquiryId,
      step: 2,
      business_name: name,
      email: email
    })
  })
  .then(r => r.json())
  .then(r => {
    if(r.status) go(3);
  });
}

/* ================= STEP 3 ================= */
function step3(){

  let sel = document.querySelector('input[name="btype"]:checked');

  if(!sel){
    alert('Business type select karein');
    return;
  }

  fetch("{{ route('inquiry.save-step') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      id: inquiryId,
      step: 3,
      business_type: sel.value
    })
  })
  .then(r => r.json())
  .then(r => {
    if(r.status) go(4);
  });
}

/* ================= CITY LOAD ================= */
document.getElementById('state').addEventListener('change', function () {

  let stateId = this.value;
  let citySelect = document.getElementById('city');

  citySelect.innerHTML = '<option>Loading...</option>';

  fetch("{{ route('inquiry.get-cities') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ state_id: stateId })
  })
  .then(res => res.json())
  .then(res => {

    citySelect.innerHTML = '<option value="">Select City...</option>';

    if(res.status){
      res.data.forEach(city => {
        citySelect.innerHTML += `<option value="${city.name}">${city.name}</option>`;
      });
    }
  });
});

/* ================= STEP 4 ================= */
function submit(){

  let state = document.getElementById('state').value;
  let city = document.getElementById('city').value;
  let addr = document.getElementById('addr').value.trim();

  if(!state || !city || !addr){
    alert('All fields required');
    return;
  }

  fetch("{{ route('inquiry.save-step') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      id: inquiryId,
      step: 4,
      state: state,
      city: city,
      address: addr
    })
  })
  // .then(r => r.json())
  // .then(r => {
  //   if(r.status){
  //     go(5);
  //   }
  // });
  .then(r => r.json())
.then(r => {

    console.log(r);

    if (r.status) {

       if (r.login_url) {
            document.getElementById('loginBtn').href = r.login_url;
        }

        go(5);

    } else {

        alert(r.message);

    }

})
.catch(err => {
    console.error(err);
    alert('Something went wrong');
});
}

document.getElementById('resendOtp').addEventListener('click', function () {

  if (!phoneNumber) {
    alert('Pehle mobile number enter karein');
    return;
  }

  fetch("{{ route('inquiry.send-otp') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      phone: phoneNumber
    })
  })
  .then(res => res.json())
  .then(res => {

    console.log(res);

    if (res.status) {
      alert("OTP resend ho gaya ✔️");

      // reset OTP boxes
      document.querySelectorAll('.otp-box').forEach(b => b.value = '');

      document.querySelector('.otp-box')?.focus();
    }
    else {
      alert(res.message || "Resend failed");
    }
  });

});
</script>

</body>

</html>