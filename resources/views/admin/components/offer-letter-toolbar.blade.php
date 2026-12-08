<style>
  
        
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:var(--g1);}

/* ── GENERATOR TOOLBAR ── */
.toolbar{background:var(--k);padding:14px 32px;display:flex;align-items:center;gap:16px;position:sticky;top:0;z-index:200;
    margin-bottom: 20px;}
.toolbar-logo{font-family:'Syne',sans-serif;font-size:16px;font-weight:800;color:var(--y);}
.toolbar select, .toolbar input{
  background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);
  color:var(--w);border-radius:6px;padding:7px 12px;font-family:'DM Sans',sans-serif;
  font-size:13px;outline:none;
}
.toolbar select option{background:#1a1a1a;color:var(--w);}
.toolbar input::placeholder{color:rgba(255,255,255,0.35);}
.toolbar-sep{width:1px;height:28px;background:rgba(255,255,255,0.1);}
.btn-print{padding:8px 18px;background:var(--y);color:var(--k);border:none;border-radius:6px;font-family:'Syne',sans-serif;font-size:12px;font-weight:800;cursor:pointer;letter-spacing:0.3px;}
.toolbar label{font-size:11px;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:0.6px;}

/* ── PAGE WRAPPER ── */
.page-wrap{max-width:860px;margin:30px auto 60px;padding:0 20px;}


/* ── PRINT ── */
@media print {
  body{background:var(--w);}
  .toolbar{display:none;}
  .page-wrap{margin:0;padding:0;max-width:100%;}
  .offer-letter{box-shadow:none;border-radius:0;}
  .offer-letter::before{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
  .comp-table th,.leave-table th,.ol-footer{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
  .policy-tag{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
}
  </style>
 <!-- ── GENERATOR TOOLBAR ── -->
<div class="toolbar">
  <span class="toolbar-logo">CO</span>
   <span style="color:rgba(255,255,255,0.5);font-size:12px;">Offer Letter Generator</span> 
  <div class="toolbar-sep"></div>

  <div style="display:flex;flex-direction:column;gap:3px;">
    <label>Department</label>
    <select id="sel-dept" onchange="updateLetter()">
      {{-- <option value="sales">Sales & Business Development</option>
      <option value="digital">Digital Marketing & Content</option>
      <option value="tech">Technology & Product</option>
      <option value="ops">Operations</option>
      <option value="hr">Human Resources</option>
      <option value="finance">Finance & Accounts</option>
      <option value="admin">Admin / Office</option> --}}
      <option value="">{{ $employee->department }}</option>
    </select>
  </div>

  <div style="display:flex;flex-direction:column;gap:3px;">
    <label>Designation</label>
    <select id="sel-desg" onchange="updateLetter()">
      <option value="">{{ $employee->position}}</option>
    </select>
  </div>

  <div class="toolbar-sep"></div>

  <div style="display:flex;flex-direction:column;gap:3px;">
    <label>Employee Name</label>
    <input type="text" id="inp-name" value="{{ $employee->full_name}}" placeholder="Full Name" oninput="updateLetter()" style="width:160px;">
  </div>

  <div style="display:flex;flex-direction:column;gap:3px;">
    <label>Location</label>
    <input type="text" id="inp-loc" value="{{  $employee->current_city   }}" placeholder="City, State" oninput="updateLetter()" style="width:130px;">
  </div>

  {{-- <div style="display:flex;flex-direction:column;gap:3px;">
    <label>Offer Deadline</label>
    <input type="date" id="inp-deadline" oninput="updateLetter()" style="width:140px;">
  </div> --}}

    <div style="display:flex;flex-direction:column;gap:3px;">
    <label>Offer Deadline</label>

    <input type="date"
        id="inp-deadline"
        value="{{ $employee->offer_deadline }}"
        onchange="saveDeadline(this.value)"
        style="width:140px;">
    </div>

    <div class="toolbar-sep"></div>
     @if(\App\Helpers\PermissionHelper::checkPermission('employees', 'export'))
    <button class="btn-print" onclick="window.print()">🖨 Print / Save PDF</button>
    @endif

    {{-- <a href="{{ route('admin.employees.send-offer-letter-email', $employee->id) }}" class="btn-print" id="sendOfferBtn">
        ✉ Send Email
    </a> --}}

    <a href="{{ route('admin.employees.send-offer-letter-email', $employee->id) }}"class="btn-print"id="sendOfferBtn"> ✉ Send Email</a>

    </div>
    
  {{-- @if(session('success'))
<div style="
    position: fixed;
    top: 90px;
    right: 25px;
    background:#d4edda;
    color:#155724;
    padding:12px 20px;
    border-radius:8px;
    border:1px solid #c3e6cb;
    min-width:320px;
    max-width:400px;
    z-index:9999;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    font-size:14px;
">
    ✅ {{ session('success') }}
</div>
@endif --}}
<div id="mailSendingBox" style="
display:none;
position:fixed;
top:90px;
right:25px;
background:#fff3cd;
color:#856404;
padding:14px 20px;
border-radius:8px;
border:1px solid #ffeeba;
min-width:340px;
z-index:99999;
box-shadow:0 4px 12px rgba(0,0,0,.15);
font-size:14px;
">
    <div style="display:flex;align-items:center;gap:10px;">
        <div style="
            width:18px;
            height:18px;
            border:3px solid #856404;
            border-top:3px solid transparent;
            border-radius:50%;
            animation:spin 1s linear infinite;
        "></div>

        <div>
            <strong>Sending Offer Letter...</strong><br>
            Please wait while email is being sent.
        </div>
    </div>
</div>

<style>
@keyframes spin{
    from{transform:rotate(0deg);}
    to{transform:rotate(360deg);}
}
</style>

@if(session('success'))
<div style="
position:fixed;
top:90px;
right:25px;
background:#d4edda;
color:#155724;
padding:12px 20px;
border-radius:8px;
border:1px solid #c3e6cb;
min-width:340px;
z-index:99999;
box-shadow:0 4px 12px rgba(0,0,0,.15);
font-size:14px;
">
    ✅ {{ session('success') }}
</div>

<script>
setTimeout(function(){
    document.querySelector('[style*="#d4edda"]')?.remove();
},4000);
</script>
@endif
<script>
document.addEventListener("DOMContentLoaded", function(){

    const btn = document.getElementById("sendOfferBtn");
    const loader = document.getElementById("mailSendingBox");

    if(btn){

        btn.addEventListener("click", function(){

            loader.style.display = "block";

            btn.style.pointerEvents = "none";
            btn.style.opacity = "0.6";
            btn.innerHTML = "⏳ Sending...";

        });

    }

});
</script>