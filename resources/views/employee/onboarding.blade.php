<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Employee Onboarding — {{ getTenantName() }}</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
@include('layouts.colour_theme')
<style>
{{-- Paste full CSS from chalo_onboarding.html here (or load from public/css/onboarding.css) --}}
:root{
  --yellow:#F5C400;--yellow-light:#FFF3B0;--yellow-dark:#C49A00;
  --black:#0D0D0D;--dark:#1A1A1A;--mid:#2C2C2C;--gray:#888;
  --light-gray:#F0F0F0;--white:#FFFFFF;--green:#2D9E6B;--red:#D94040;--border:#E0E0E0;--radius:12px;
}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:#F7F6F2;color:var(--dark);min-height:100vh;}
.top-nav{background:var(--black);padding:14px 32px;display:flex;align-items:center;gap:14px;position:sticky;top:0;z-index:100;}
.main{max-width:860px;margin:32px auto;padding:0 20px 80px;}
.card{background:var(--white);border-radius:var(--radius);box-shadow:0 4px 24px rgba(0,0,0,0.08);margin-bottom:20px;overflow:hidden;}
.card-header{background:var(--black);color:var(--white);padding:18px 28px;display:flex;align-items:center;gap:12px;}
.card-header .icon{width:32px;height:32px;background:var(--y);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;}
.card-body{padding:28px;}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.field{display:flex;flex-direction:column;gap:6px;}
.field.span2{grid-column:span 2;}
label.lbl{font-size:12px;font-weight:600;color:var(--mid);text-transform:uppercase;letter-spacing:0.5px;}
label.lbl .req{color:var(--red);}
input[type=text],input[type=date],input[type=email],input[type=tel],input[type=number],select,textarea{
  border:1.5px solid var(--border);border-radius:8px;padding:10px 14px;font-family:inherit;font-size:14px;
  color:var(--dark);background:#FAFAFA;transition:all 0.2s;outline:none;width:100%;}
input:focus,select:focus,textarea:focus{border-color:var(--yellow-dark);background:var(--white);box-shadow:0 0 0 3px rgba(245,196,0,0.15);}
.btn{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:8px;font-family:inherit;font-size:14px;font-weight:600;cursor:pointer;border:none;transition:all 0.2s;}
.btn-primary{background:var(--y);color:var(--black);}
.btn-primary:hover{background:var(--yellow-dark);color:white;}
.btn-secondary{background:transparent;color:var(--mid);border:1.5px solid var(--border);}
.btn-success{background:var(--green);color:white;}
.section-label{font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:var(--yellow-dark);margin:24px 0 14px;padding-bottom:8px;border-bottom:2px solid var(--yellow-light);display:flex;align-items:center;gap:8px;}
.step-tab{flex:1;display:flex;align-items:center;gap:8px;padding:14px 16px;cursor:pointer;border-bottom:3px solid transparent;font-size:12.5px;font-weight:500;color:var(--gray);white-space:nowrap;}
.step-tab.active{color:var(--black);border-bottom-color:var(--y);}
.step-tab.done{color:var(--green);}
.step-num{width:22px;height:22px;border-radius:50%;background:var(--light-gray);color:var(--gray);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;}
.step-tab.active .step-num{background:var(--y);color:var(--black);}
.step-tab.done .step-num{background:var(--green);color:white;}
.agree-box{display:flex;align-items:flex-start;gap:12px;padding:16px 18px;background:var(--yellow-light);border:1.5px solid var(--y);border-radius:10px;margin-top:14px;cursor:pointer;}
.agree-box input[type=checkbox]{width:18px;height:18px;accent-color:var(--yellow-dark);flex-shrink:0;margin-top:2px;}
.policy-scroll{border:1.5px solid var(--border);border-radius:10px;height:280px;overflow-y:scroll;padding:20px 24px;font-size:13px;line-height:1.7;color:#333;background:#FAFAFA;}
.otp-box{border:1.5px solid var(--border);border-radius:12px;padding:20px;background:#FAFAFA;}
.sig-container{border:2px solid var(--border);border-radius:10px;overflow:hidden;}
.sig-tools{background:var(--light-gray);padding:8px 14px;display:flex;align-items:center;gap:10px;border-bottom:1px solid var(--border);}
.ts-badge{font-family:'DM Mono',monospace;font-size:11px;background:var(--light-gray);padding:4px 10px;border-radius:6px;color:var(--gray);display:inline-block;margin-top:8px;}
.section-ack{display:flex;gap:14px;background:#FFFBEB;border:1.5px solid #F5C400;border-left:4px solid #C49A00;border-radius:10px;padding:16px 18px;margin-top:20px;align-items:flex-start;}
.future-changes-notice{display:flex;gap:12px;align-items:flex-start;background:#F0F4FF;border:1.5px solid #BFD0FF;border-left:4px solid #3B5BDB;border-radius:10px;padding:14px 16px;margin-top:12px;font-size:12.5px;color:#1D2C6B;line-height:1.6;}
.upload-item{border:1.5px dashed var(--border);border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:12px;cursor:pointer;transition:all 0.2s;position:relative;background:#FAFAFA;}
.upload-item.uploaded{border-color:var(--green);border-style:solid;background:#f0fdf7;}
.upload-item input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
.upload-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.legal-notice{background:var(--black);color:rgba(255,255,255,0.7);border-radius:10px;padding:16px 20px;font-size:12px;line-height:1.6;display:flex;gap:12px;align-items:flex-start;margin-bottom:20px;}
.form-nav{display:flex;justify-content:space-between;align-items:center;margin-top:24px;padding-top:20px;border-top:1px solid var(--border);}
.page{display:none;}
.page.active{display:block;animation:fadeIn 0.3s ease;}
@keyframes fadeIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
@media(max-width:600px){.form-grid{grid-template-columns:1fr;}.field.span2{grid-column:span 1;}.upload-grid{grid-template-columns:1fr;}.top-nav{padding:12px 16px;}.card-body{padding:20px;}.main{padding:0 12px 60px;}}
</style>
</head>
<body>

{{-- TOP NAV --}}
<nav class="top-nav">
  {{-- <img src="{{ asset('assets/chalo-logo.png') }}" alt="Chalo Online" style="height:32px;filter:invert(1);"> --}}
         @php
            $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();
         @endphp
                
         @if($tenant && $tenant?->dark_logo)
             <img src="{{ Storage::disk('s3')->url($tenant->dark_logo) }}"
              style="height:30px;width:auto;"
              alt="Logo">
         @endif
  <div>
    <div style="color:white;font-weight:700;font-size:14px;">Digital Employee Onboarding</div>
    <div style="color:rgba(255,255,255,0.5);font-size:11px;">{{ $tenant->address ?? '' }}</div>
  </div>
  <div style="margin-left:auto;background:rgba(245,196,0,0.15);border:1px solid rgba(245,196,0,0.3);color:var(--y);font-size:11px;padding:4px 10px;border-radius:20px;font-weight:600;">🔒 SECURE FORM</div>
</nav>

{{-- PROGRESS STEPS --}}
<div style="background:white;border-bottom:1px solid var(--border);padding:0 32px;overflow-x:auto;">
  <div style="display:flex;min-width:700px;" id="progress-steps">
    @foreach(['Joining Form','Terms & Conditions','NDA','Rule Book','Travel Policy','Documents','Sign & Submit'] as $i => $step)
    <div class="step-tab {{ $i === 0 ? 'active' : '' }}" id="tab-{{ $i+1 }}" onclick="goToPage({{ $i+1 }})">
      <div class="step-num">{{ $i+1 }}</div> {{ $step }}
    </div>
    @endforeach
  </div>
</div>

<div class="main">

  <div class="legal-notice">
    <div style="font-size:18px;">⚖️</div>
    <div>
      <strong style="color:var(--y);">Legal Notice:</strong>
      This digital onboarding form is legally binding under the Information Technology Act, 2000 (India).
      Your electronic signature, OTP-verified mobile, IP address, and submission timestamp will be recorded.
      All future communications and policy amendments will be sent to your <strong style="color:var(--y);">registered email address</strong>.
      All disputes must be raised via email to
      <strong style="color:var(--y);">{{ $tenant->email ?? '' }}</strong>.
    </div>
  </div>

  <form method="POST" action="{{ route('onboarding.submit') }}" id="onboarding-form" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="token" value="{{ $employee->onboarding_token }}">
    <input type="hidden" name="signature_data" id="signature-data-input">
    <input type="hidden" name="otp_verified_mobile" id="otp-verified-mobile-input">

    {{-- ─── PAGE 1: JOINING FORM ─── --}}
    <div class="page active" id="page-1">
      <div class="card">
        <div class="card-header">
          <div class="icon">📋</div>
          <div>
            <h2 style="font-size:15px;font-weight:600;">Joining Form</h2>
            <p style="font-size:12px;opacity:0.6;">Welcome, {{ $employee->full_name }}. Please complete all sections accurately.</p>
          </div>
        </div>
        <div class="card-body">

          {{-- Employment Details (pre-filled, read-only) --}}
          <div class="section-label">🗓 Employment Details</div>
          <div class="form-grid">
            <div class="field">
              <label class="lbl">Date of Joining</label>
              <input type="text" value="{{ $employee->date_of_joining?->format('d M Y') }}" readonly style="background:#F0F0F0;color:#888;">
            </div>
            <div class="field">
              <label class="lbl">Position</label>
              <input type="text" value="{{ $employee->position }}" readonly style="background:#F0F0F0;color:#888;">
            </div>
            <div class="field">
              <label class="lbl">Department</label>
              <input type="text" value="{{ $employee->department }}" readonly style="background:#F0F0F0;color:#888;">
            </div>
            <div class="field">
              <label class="lbl">Employment Type</label>
              <input type="text" value="{{ $employee->employment_type }}" readonly style="background:#F0F0F0;color:#888;">
            </div>
          </div>

          {{-- Personal Information --}}
          <div class="section-label">👤 Personal Information</div>
          <div class="form-grid">
            <div class="field span2">
              <label class="lbl">Full Name <span class="req">*</span></label>
              <input type="text" name="full_name" value="{{ old('full_name', $employee->full_name) }}" required oninput="updateDeclName()">
              @error('full_name')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
            </div>
            <div class="field">
              <label class="lbl">Date of Birth <span class="req">*</span></label>
              <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
            </div>
            <div class="field">
              <label class="lbl">Gender <span class="req">*</span></label>
              <select name="gender" required>
                <option value="">Select</option>
                @foreach(['Male','Female','Non-Binary','Prefer not to say'] as $g)
                <option value="{{ $g }}" {{ old('gender') === $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label class="lbl">Category</label>
              <select name="category">
                <option value="">Select</option>
                @foreach(['General','OBC','SC','ST','EWS'] as $c)
                <option value="{{ $c }}" {{ old('category') === $c ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label class="lbl">Blood Group</label>
              <select name="blood_group">
                <option value="">Select</option>
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-','Not Sure'] as $bg)
                <option value="{{ $bg }}" {{ old('blood_group') === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                @endforeach
              </select>
            </div>
          </div>

          {{-- Current Address --}}
          <div class="section-label">📍 Current Address</div>
          <div class="form-grid">
            <div class="field span2">
              <label class="lbl">Address <span class="req">*</span></label>
              <input type="text" name="current_address" value="{{ old('current_address') }}" required placeholder="House No., Street, Locality">
            </div>
            <div class="field"><label class="lbl">City <span class="req">*</span></label><input type="text" name="current_city" value="{{ old('current_city') }}" required></div>
            <div class="field"><label class="lbl">State</label><input type="text" name="current_state" value="{{ old('current_state') }}"></div>
            <div class="field"><label class="lbl">Zip Code</label><input type="text" name="current_zip" value="{{ old('current_zip') }}"></div>
            <div class="field"><label class="lbl">Country</label><input type="text" name="current_country" value="{{ old('current_country','India') }}"></div>
            <div class="field"><label class="lbl">Phone <span class="req">*</span></label><input type="tel" name="phone" value="{{ old('phone', $employee->phone) }}" required></div>
            <div class="field"><label class="lbl">Email <span class="req">*</span></label><input type="email" name="email" value="{{ old('email', $employee->email) }}" required></div>
          </div>

          {{-- Permanent Address --}}
          <div class="section-label" style="justify-content:space-between;">
            <span>🏠 Permanent Address</span>
            <label style="display:flex;align-items:center;gap:7px;font-size:12px;font-weight:600;cursor:pointer;background:var(--yellow-light);border:1.5px solid var(--y);border-radius:20px;padding:4px 12px;text-transform:none;letter-spacing:0;">
              <input type="checkbox" id="same-as-current" onchange="copyCurrentToPerm(this)" style="accent-color:var(--yellow-dark);width:14px;height:14px;">
              Same as Current Address
            </label>
          </div>
          <div class="form-grid" id="perm-grid">
            <div class="field span2"><label class="lbl">Permanent Address</label><input type="text" name="permanent_address" id="perm-addr" value="{{ old('permanent_address') }}"></div>
            <div class="field"><label class="lbl">City</label><input type="text" name="permanent_city" id="perm-city" value="{{ old('permanent_city') }}"></div>
            <div class="field"><label class="lbl">State</label><input type="text" name="permanent_state" id="perm-state" value="{{ old('permanent_state') }}"></div>
            <div class="field"><label class="lbl">Zip Code</label><input type="text" name="permanent_zip" id="perm-zip" value="{{ old('permanent_zip') }}"></div>
          </div>

          {{-- Employment History --}}
          <div class="section-label" style="justify-content:space-between;">
            <span>💼 Employment History</span>
            <label style="display:flex;align-items:center;gap:7px;font-size:12px;font-weight:600;cursor:pointer;background:var(--yellow-light);border:1.5px solid var(--y);border-radius:20px;padding:4px 12px;text-transform:none;letter-spacing:0;">
              <input type="checkbox" id="is-fresher" name="is_fresher" value="1" onchange="toggleFresher(this)" style="accent-color:var(--yellow-dark);width:14px;height:14px;">
              I am a Fresher
            </label>
          </div>
          <div id="emp-history-block" class="form-grid">
            <div class="field"><label class="lbl">Last Employer</label><input type="text" name="last_employer" id="last-employer" value="{{ old('last_employer') }}"></div>
            <div class="field"><label class="lbl">Job Title</label><input type="text" name="last_job_title" id="last-title" value="{{ old('last_job_title') }}"></div>
            <div class="field"><label class="lbl">Start Date</label><input type="date" name="emp_start_date" id="emp-start" value="{{ old('emp_start_date') }}"></div>
            <div class="field"><label class="lbl">End Date</label><input type="date" name="emp_end_date" id="emp-end" value="{{ old('emp_end_date') }}"></div>
          </div>

          {{-- Government IDs --}}
          <div class="section-label">🪪 Government Identifiers</div>
          <div class="form-grid">
            <div class="field"><label class="lbl">Aadhaar Number <span class="req">*</span></label><input type="text" name="aadhaar_number" value="{{ old('aadhaar_number') }}" required maxlength="14" placeholder="XXXX XXXX XXXX"></div>
            <div class="field"><label class="lbl">PAN Card Number <span class="req">*</span></label><input type="text" name="pan_number" value="{{ old('pan_number') }}" required maxlength="10" placeholder="ABCDE1234F" style="text-transform:uppercase;"></div>
          </div>
          <div class="section-ack">
            <div style="font-size:20px;flex-shrink:0;">✋</div>
            <div>
              <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:6px;">Acknowledgement — Government Identifiers</div>
              <div style="font-size:12.5px;color:#5A4A00;margin-bottom:10px;">I confirm these government ID details are correct and belong to me. Submitting incorrect government identification is punishable under Indian law.</div>
              <label style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer;"><input type="checkbox" name="govid_ack" required style="accent-color:var(--yellow-dark);width:16px;height:16px;"> I confirm the above details are true and accurate.</label>
            </div>
          </div>

          {{-- Bank Details --}}
          <div class="section-label">🏦 Bank Details</div>
          <div class="form-grid">
            <div class="field"><label class="lbl">Account Holder <span class="req">*</span></label><input type="text" name="account_holder" value="{{ old('account_holder') }}" required></div>
            <div class="field"><label class="lbl">Bank Name <span class="req">*</span></label><input type="text" name="bank_name" value="{{ old('bank_name') }}" required placeholder="e.g. SBI, HDFC"></div>
            <div class="field"><label class="lbl">Account Number <span class="req">*</span></label><input type="text" name="account_number" value="{{ old('account_number') }}" required></div>
            <div class="field"><label class="lbl">IFSC Code <span class="req">*</span></label><input type="text" name="ifsc_code" value="{{ old('ifsc_code') }}" required style="text-transform:uppercase;"></div>
          </div>
          <div class="section-ack">
            <div style="font-size:20px;">✋</div>
            <div>
              <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:6px;">Acknowledgement — Bank Details</div>
              <div style="font-size:12.5px;color:#5A4A00;margin-bottom:10px;">I confirm these bank details are accurate and authorise {{ getTenantName() }} to use them for salary disbursements.</div>
              <label style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer;"><input type="checkbox" name="bank_ack" required style="accent-color:var(--yellow-dark);width:16px;height:16px;"> I confirm the above bank details are correct.</label>
            </div>
          </div>

          {{-- Nominee & Emergency --}}
          <div class="section-label">🧑‍👧 Nominee & Emergency Contact</div>
          <div class="form-grid">
            <div class="field"><label class="lbl">Nominee Name</label><input type="text" name="nominee_name" value="{{ old('nominee_name') }}"></div>
            <div class="field"><label class="lbl">Relation</label><input type="text" name="nominee_relation" value="{{ old('nominee_relation') }}" placeholder="e.g. Father, Spouse"></div>
            <div class="field"><label class="lbl">Emergency Contact <span class="req">*</span></label><input type="tel" name="emergency_phone" value="{{ old('emergency_phone') }}" required></div>
            <div class="field"><label class="lbl">Emergency Name</label><input type="text" name="emergency_name" value="{{ old('emergency_name') }}"></div>
          </div>

          {{-- Master Declaration --}}
          <div style="background:var(--black);border-radius:12px;padding:20px 24px;margin-top:16px;">
            <div style="color:var(--y);font-weight:700;font-size:12px;letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">📜 Joining Form — Overall Declaration</div>
            <div style="color:rgba(255,255,255,0.8);font-size:13px;line-height:1.8;margin-bottom:14px;">
              I, <strong style="color:var(--y);" id="decl-name">{{ $employee->full_name }}</strong>, hereby declare that all information furnished in this Joining Form is true, correct, and complete. I understand that any misrepresentation may result in immediate dismissal and/or legal proceedings by <strong style="color:var(--y);"> {{ getTenantName() }} </strong>.
            </div>
            <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;">
              <input type="checkbox" name="joining_declare" required style="accent-color:var(--y);width:16px;height:16px;flex-shrink:0;margin-top:2px;">
              <span style="color:rgba(255,255,255,0.9);font-size:13px;">I agree to the above declaration and confirm this form is submitted voluntarily and in good faith.</span>
            </label>
          </div>

        </div>
      </div>
      <div class="form-nav">
        <div></div>
        <div><button type="button" class="btn btn-primary" onclick="nextPage(1)">Continue to Terms & Conditions →</button></div>
      </div>
    </div>

    {{-- Pages 2–7 follow same pattern — policy scrolls, agree boxes, OTP, signature --}}
    {{-- Condensed here: dev team should expand each following the HTML reference file --}}

    {{-- ─── PAGE 7: SIGN & SUBMIT ─── --}}
    <div class="page" id="page-7">
      <div class="card">
        <div class="card-header">
          <div class="icon">✍️</div>
          <div><h2 style="font-size:15px;font-weight:600;">Digital Signature & Final Submission</h2></div>
        </div>
        <div class="card-body">

          {{-- OTP Verification --}}
          <div class="section-label">📱 Mobile OTP Verification</div>
          <div class="otp-box" id="otp-section">
            <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Verify your mobile number</div>
            <div style="font-size:12.5px;color:var(--gray);margin-bottom:14px;">An OTP will be sent to verify your identity before final submission.</div>
            <div style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
              <div style="flex:1;min-width:180px;">
                <label class="lbl" style="margin-bottom:6px;display:block;">Mobile Number <span class="req">*</span></label>
                <div style="display:flex;">
                  <span style="background:var(--light-gray);border:1.5px solid var(--border);border-right:none;border-radius:8px 0 0 8px;padding:10px 12px;font-size:13px;color:var(--gray);">+91</span>
                  <input type="tel" id="otp-mobile" maxlength="10" placeholder="XXXXXXXXXX" style="border-radius:0 8px 8px 0;flex:1;" oninput="this.value=this.value.replace(/\D/g,'')">
                </div>
              </div>
              <button type="button" id="send-otp-btn" class="btn btn-primary" onclick="sendOTP()" style="height:42px;">Send OTP 📲</button>
            </div>
            <div id="otp-input-section" style="display:none;margin-top:16px;">
              <div style="background:#f0fdf7;border:1.5px solid var(--green);border-radius:10px;padding:12px 16px;margin-bottom:14px;font-size:13px;color:#1e7a52;">
                ✅ OTP sent to +91 <span id="otp-mobile-display"></span>
                <span id="otp-dev-hint" style="display:block;margin-top:4px;font-family:monospace;font-size:12px;"></span>
              </div>
              <div style="display:flex;gap:10px;align-items:flex-end;">
                <div style="flex:1;">
                  <label class="lbl" style="margin-bottom:6px;display:block;">Enter OTP <span class="req">*</span></label>
                  <input type="text" id="otp-input" maxlength="6" placeholder="• • • • • •" style="font-size:22px;letter-spacing:10px;text-align:center;font-family:'DM Mono',monospace;" oninput="this.value=this.value.replace(/\D/g,'');checkOTP()">
                </div>
                <button type="button" id="verify-otp-btn" class="btn btn-success" onclick="verifyOTP()" style="height:42px;" disabled>Verify ✓</button>
              </div>
              <div id="otp-error" style="color:var(--red);font-size:12px;margin-top:6px;display:none;">❌ Incorrect OTP. Try again.</div>
            </div>
            <div id="otp-verified-badge" style="display:none;background:#f0fdf7;border:1.5px solid var(--green);border-radius:10px;padding:14px 16px;margin-top:14px;align-items:center;gap:12px;">
              ✅ <strong>Mobile Verified!</strong> +91 <span id="verified-number"></span>
            </div>
          </div>

          {{-- Signature Pad --}}
          <div class="section-label" style="margin-top:24px;">✍️ Your Signature</div>
          <div class="sig-container">
            <div class="sig-tools">
              <span style="font-size:11px;font-weight:700;color:var(--gray);">Pen:</span>
              <button type="button" onclick="setPen(1.5,this)" class="pen-btn" style="padding:4px 8px;border:1.5px solid var(--border);border-radius:6px;background:white;cursor:pointer;font-size:11px;">S</button>
              <button type="button" onclick="setPen(2.5,this)" class="pen-btn active" style="padding:4px 8px;border:1.5px solid var(--yellow-dark);background:var(--y);border-radius:6px;cursor:pointer;font-size:11px;">M</button>
              <button type="button" onclick="setPen(4,this)" class="pen-btn" style="padding:4px 8px;border:1.5px solid var(--border);border-radius:6px;background:white;cursor:pointer;font-size:11px;">L</button>
              <button type="button" onclick="clearSig()" style="margin-left:auto;padding:6px 12px;background:#fff0f0;color:var(--red);border:1px solid #ffd0d0;border-radius:6px;cursor:pointer;font-size:12px;font-family:inherit;">Clear</button>
            </div>
            <div style="position:relative;">
              <canvas id="sig-canvas" height="160" style="display:block;cursor:crosshair;width:100%;touch-action:none;"></canvas>
              <div id="sig-hint" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);color:#CCC;font-size:15px;font-style:italic;pointer-events:none;">Sign here ✍️</div>
              <div style="position:absolute;bottom:10px;left:0;right:0;border-bottom:1px dashed #CCC;margin:0 24px;"></div>
            </div>
          </div>

          <div style="margin-top:12px;">
            <span class="ts-badge" id="ts-display">📅 Loading...</span>
            <span class="ts-badge">🌐 IP recorded for legal evidence</span>
          </div>

          {{-- Final Agreement --}}
          <div class="agree-box" style="margin-top:20px;">
            <input type="checkbox" id="final-agree" name="final_agree" onchange="toggleSubmit()">
            <label for="final-agree" style="font-size:13px;font-weight:500;">
              I confirm this digital signature is my own and I am submitting this form voluntarily.
              I understand this is a legally binding submission under the <strong>Information Technology Act, 2000</strong> and the <strong>Indian Contract Act, 1872</strong>.
            </label>
          </div>

          <div id="submit-error" style="color:var(--red);font-size:12px;margin-top:8px;display:none;">⚠️ Please draw your signature and verify your mobile OTP before submitting.</div>

        </div>
      </div>
      <div class="form-nav">
        <button type="button" class="btn btn-secondary" onclick="prevPage(7)">← Back</button>
        <div>
          <button type="submit" id="submit-btn" class="btn btn-success" disabled onclick="return validateFinalSubmit()" style="font-size:15px;padding:14px 32px;">
            ✅ Submit Onboarding Form
          </button>
        </div>
      </div>
    </div>

  </form>
</div>

<script>
// ── STATE ──
let currentPage = 1;
let sigCanvas, ctx, isDrawing = false;
let penSize = 2.5, penColor = '#0D0D0D';
let sigHasSig = false, otpVerified = false;
let generatedOTP = '';
let scrolled = { tnc: false, nda: false, rulebook: false, travel: false };

// ── INIT ──
window.onload = function() {
    initSig();
    setInterval(updateTS, 1000);
};

function updateTS() {
    const el = document.getElementById('ts-display');
    if(el) el.textContent = '📅 ' + new Date().toLocaleString('en-IN', {dateStyle:'long', timeStyle:'medium'}) + ' IST';
}

// ── PAGE NAV ──
function goToPage(n) { if(n < currentPage) showPage(n); }

function nextPage(from) {
    if(from === 1 && !validatePage1()) return;
    if(from === 2 && !document.getElementById('tnc-agree')?.checked) return;
    if(from === 3 && !document.getElementById('nda-agree')?.checked) return;
    if(from === 4 && !document.getElementById('rulebook-agree')?.checked) return;
    if(from === 5 && !document.getElementById('travel-agree')?.checked) return;
    showPage(from + 1);
}
function prevPage(from) { showPage(from - 1); }

function showPage(n) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    const pg = document.getElementById('page-' + n);
    if(pg) pg.classList.add('active');
    document.querySelectorAll('.step-tab').forEach(function(t, i) {
        t.classList.remove('active','done');
        if(i+1 < n) t.classList.add('done');
        if(i+1 === n) t.classList.add('active');
    });
    currentPage = n;
    window.scrollTo({top:0, behavior:'smooth'});
    if(n === 7) { setTimeout(function(){if(sigCanvas) sigCanvas.width = sigCanvas.offsetWidth; initSig();}, 100); }
}

function validatePage1() {
    var required = ['full_name','date_of_birth','gender','current_address','current_city','phone','email','aadhaar_number','pan_number','account_holder','bank_name','account_number','ifsc_code','emergency_phone'];
    var ok = true;
    required.forEach(function(name) {
        var el = document.querySelector('[name="'+name+'"]');
        if(el && !el.value.trim()) { el.style.borderColor='var(--red)'; ok = false; }
        else if(el) el.style.borderColor='';
    });
    if(!ok) alert('Please fill all required fields.');
    return ok;
}

// ── SCROLL-GATE ──
function checkScroll(policy) {
    var el = document.getElementById(policy+'-scroll');
    var agreeBox = document.getElementById(policy+'-agree-box');
    var nextBtn = document.getElementById(policy+'-next');
    if(!el) return;
    var pct = el.scrollTop / (el.scrollHeight - el.clientHeight);
    if(pct > 0.85) {
        if(agreeBox) { agreeBox.style.opacity='1'; agreeBox.style.pointerEvents='auto'; }
    }
}

// ── ADDRESS COPY ──
function copyCurrentToPerm(cb) {
    var map = [['current_address','permanent_address'],['current_city','permanent_city'],['current_state','permanent_state'],['current_zip','permanent_zip']];
    map.forEach(function(pair) {
        var src = document.querySelector('[name="'+pair[0]+'"]');
        var dst = document.querySelector('[name="'+pair[1]+'"]');
        if(src && dst) {
            if(cb.checked) { dst.value = src.value; dst.disabled = true; dst.style.background='#F0F0F0'; }
            else { dst.disabled = false; dst.style.background=''; }
        }
    });
}

// ── FRESHER TOGGLE ──
function toggleFresher(cb) {
    var ids = ['last-employer','last-title','emp-start','emp-end'];
    ids.forEach(function(id) {
        var el = document.getElementById(id);
        if(!el) return;
        if(cb.checked) { el.value = 'N/A'; el.disabled = true; el.style.background='#F0F0F0'; }
        else { el.value = ''; el.disabled = false; el.style.background=''; }
    });
}

// ── OTP ──
function sendOTP() {
    var mob = document.getElementById('otp-mobile').value.trim();
    if(mob.length !== 10) { alert('Enter a valid 10-digit mobile number.'); return; }

    // Call Laravel OTP route
    fetch('{{ route("otp.send") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
        body: JSON.stringify({ mobile: mob })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if(data.success) {
            document.getElementById('otp-mobile-display').textContent = mob;
            document.getElementById('verified-number').textContent = mob;
            document.getElementById('otp-input-section').style.display = 'block';
            document.getElementById('send-otp-btn').textContent = '✓ Sent';
            document.getElementById('send-otp-btn').disabled = true;
            // Dev mode: show OTP in UI (remove in production)
            @if(config('app.env') === 'local')
            document.getElementById('otp-dev-hint').textContent = 'Dev mode OTP: check laravel.log';
            @endif
        }
    });
}

function checkOTP() {
    document.getElementById('verify-otp-btn').disabled = document.getElementById('otp-input').value.length < 6;
}

function verifyOTP() {
    var mob = document.getElementById('otp-mobile').value.trim();
    var otp = document.getElementById('otp-input').value.trim();

    fetch('{{ route("otp.verify") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
        body: JSON.stringify({ mobile: mob, otp: otp })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if(data.success) {
            otpVerified = true;
            document.getElementById('otp-verified-badge').style.display = 'flex';
            document.getElementById('otp-input-section').style.display = 'none';
            document.getElementById('otp-verified-mobile-input').value = mob;
            toggleSubmit();
        } else {
            document.getElementById('otp-error').style.display = 'block';
            document.getElementById('otp-input').value = '';
            document.getElementById('verify-otp-btn').disabled = true;
        }
    });
}

// ── SIGNATURE ──
function initSig() {
    sigCanvas = document.getElementById('sig-canvas');
    if(!sigCanvas) return;
    sigCanvas.width = sigCanvas.offsetWidth || 700;
    ctx = sigCanvas.getContext('2d');
    ctx.fillStyle = '#fff'; ctx.fillRect(0,0,sigCanvas.width,sigCanvas.height);
    ctx.strokeStyle = penColor; ctx.lineWidth = penSize; ctx.lineCap = 'round'; ctx.lineJoin = 'round';

    function getPos(e) {
        var r = sigCanvas.getBoundingClientRect();
        return { x:(e.clientX-r.left)*(sigCanvas.width/r.width), y:(e.clientY-r.top)*(sigCanvas.height/r.height) };
    }
    sigCanvas.addEventListener('mousedown', function(e){ isDrawing=true; var p=getPos(e); ctx.beginPath(); ctx.moveTo(p.x,p.y); document.getElementById('sig-hint').style.opacity='0'; sigHasSig=true; });
    sigCanvas.addEventListener('mousemove', function(e){ if(!isDrawing)return; ctx.strokeStyle=penColor; ctx.lineWidth=penSize; var p=getPos(e); ctx.lineTo(p.x,p.y); ctx.stroke(); ctx.beginPath(); ctx.moveTo(p.x,p.y); });
    sigCanvas.addEventListener('mouseup', function(){ isDrawing=false; ctx.beginPath(); });
    sigCanvas.addEventListener('mouseleave', function(){ isDrawing=false; });
    sigCanvas.addEventListener('touchstart', function(e){ e.preventDefault(); isDrawing=true; var p=getPos(e.touches[0]); ctx.beginPath(); ctx.moveTo(p.x,p.y); sigHasSig=true; document.getElementById('sig-hint').style.opacity='0'; }, {passive:false});
    sigCanvas.addEventListener('touchmove', function(e){ e.preventDefault(); if(!isDrawing)return; var p=getPos(e.touches[0]); ctx.lineTo(p.x,p.y); ctx.stroke(); ctx.beginPath(); ctx.moveTo(p.x,p.y); }, {passive:false});
    sigCanvas.addEventListener('touchend', function(){ isDrawing=false; });
}

function setPen(s, btn) {
    penSize = s;
    document.querySelectorAll('.pen-btn').forEach(function(b){ b.style.background='white'; b.style.borderColor='var(--border)'; });
    btn.style.background='var(--y)'; btn.style.borderColor='var(--yellow-dark)';
}

function clearSig() {
    if(!ctx)return; ctx.fillStyle='#fff'; ctx.fillRect(0,0,sigCanvas.width,sigCanvas.height);
    sigHasSig=false; document.getElementById('sig-hint').style.opacity='1';
}

function toggleSubmit() {
    var btn = document.getElementById('submit-btn');
    if(btn) btn.disabled = !(document.getElementById('final-agree').checked && otpVerified && sigHasSig);
}

function validateFinalSubmit() {
    if(!sigHasSig || !otpVerified) { document.getElementById('submit-error').style.display='block'; return false; }
    document.getElementById('signature-data-input').value = sigCanvas.toDataURL();
    return true;
}

function updateDeclName() {
    var el = document.getElementById('decl-name');
    var input = document.querySelector('[name="full_name"]');
    if(el && input) el.textContent = input.value || '{{ $employee->full_name }}';
}
</script>
</body>
</html>
