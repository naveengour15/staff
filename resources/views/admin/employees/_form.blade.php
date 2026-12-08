@php
  $employee = $employee ?? null;
  $departments = $departments ?? collect();
  $employmentTypes = ['Full-Time', 'Part-Time', 'Contractual', 'Intern', 'Probation'];
  $statuses = ['active' => 'Active', 'probation' => 'Probation', 'notice_period' => 'Notice Period', 'exited' => 'Exited' , 'upcoming' => 'Upcoming'];
  $genders = ['Male', 'Female', 'Non-Binary', 'Prefer not to say'];
  $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
  $compliance = $employee?->compliance;
  $documents = $employee?->documents?->keyBy('type') ?? collect();
  $resolveS3Url = function (?string $path): ?string {
    if (!$path) {
      return null;
    }

    try {
      return Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(20));
    } catch (\Throwable $e) {
      try {
        return Storage::disk('s3')->url($path);
      } catch (\Throwable $e) {
        return null;
      }
    }
  };

  $documentLabels = [
    'id_proof' => 'ID Proof',
    'pan_card' => 'PAN Card',
    'address_proof' => 'Address Proof',
    'bank_document' => 'Bank Document',
    'driving_license' => 'Driving License',
    'passport_photo' => 'Passport Photo',
    'offer_letter' => 'Offer Letter',
    'employer_proof' => 'Employer Proof',
    'academic_certificates' => 'Academic Certificates',
    'police_verification' => 'Police Verification',
    'nda_signed' => 'NDA Signed',
    'rule_book_ack' => 'Rule Book Ack',
    'travel_policy_ack' => 'Travel Policy Ack',
    'tnc_signed' => 'T&C Signed',
    'signature' => 'Signature',
  ];
@endphp

<style>
  .tbl-wrap{
    width:100%;
    overflow-x:auto;
}

#documentsTable{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}

#documentsTable thead tr{
    background:var(--light);
    border-bottom:2px solid var(--border);
}

#documentsTable th,
#documentsTable td{
    padding:12px 10px;
    text-align:left;
}

#documentsTable tbody tr{
    border-bottom:1px solid var(--border);
}

@media(max-width:991px){

    #documentsTable,
    #documentsTable tbody,
    #documentsTable tr,
    #documentsTable td{
        display:block;
        width:100%;
    }

    #documentsTable thead{
        display:none;
    }

    #documentsTable tr{
        background:#fff;
        border:1px solid var(--border);
        border-radius:14px;
        padding:10px;
        margin-bottom:16px;
    }

    #documentsTable td{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:15px;
        padding:12px 10px;
        border-bottom:1px dashed #e5e7eb;
        text-align:right;
    }

    /* First td left me */
    #documentsTable td:first-child{
        justify-content:flex-start;
        text-align:left;
        font-weight:600;
    }

    #documentsTable td:first-child::before{
        display:none;
    }

    #documentsTable td:last-child{
        border-bottom:none;
    }

    #documentsTable td::before{
        content:attr(data-label);
        font-weight:600;
        color:#111827;
        text-align:left;
        flex-shrink:0;
    }
}

</style>

<div style="display:flex;flex-direction:column;gap:24px;">
  <div>
    <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Employment Details</div>
    <div class="form-grid">
      <div class="field">
        <label class="lbl">Employee Code</label>
        <input type="text" name="employee_code" value="{{ old('employee_code', $employee->employee_code ?? $employeeCode) }}" placeholder="e.g. CHALO0001">
        @error('employee_code')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Full Name *</label>
        <input type="text" name="full_name" value="{{ old('full_name', $employee->full_name ?? '') }}" required placeholder="As per ID proof">
        @error('full_name')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Personal Email *</label>
        <input type="email" name="email" value="{{ old('email', $employee->email ?? '') }}" required placeholder="employee@email.com">
        @error('email')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Mobile Number *</label>
        <input type="tel" name="phone" value="{{ old('phone', $employee->phone ?? '') }}"  required   maxlength="10"  minlength="10"  pattern="[0-9]{10}" placeholder="+91 XXXXX XXXXX"  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);">
        @error('phone')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Date of Joining *</label>
        <input type="date" name="date_of_joining" value="{{ old('date_of_joining', isset($employee) && $employee->date_of_joining ? $employee->date_of_joining->format('Y-m-d') : '') }}" required>
        @error('date_of_joining')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Date of Birth</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($employee) && $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '') }}">
        @error('date_of_birth')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
    
      
      <div class="field">
        <label class="lbl">Department *</label>

          <select name="department_id" id="department_id" required>
              <option value="">Select</option>

              @foreach($departments as $dept)
                  <option value="{{ $dept->id }}"
                      {{ old('department_id', $employee->department_id ?? '') == $dept->id ? 'selected' : '' }}>
                      {{ $dept->name }}
                  </option>
              @endforeach
          </select>
      </div>

      <div class="field">
          <label class="lbl">Designation *</label>

          <select name="role_id" id="role_id" required>
              <option value="">Select Role</option>

              @foreach($roles as $role)
                  <option value="{{ $role->id }}"
                      data-department="{{ $role->department_id }}"
                      {{ old('role_id', $employee->role_id ?? '') == $role->id ? 'selected' : '' }}>
                      {{ $role->name }}
                  </option>
              @endforeach
          </select>

          @error('role_id')
              <span style="color:var(--red);font-size:11px;">
                  {{ $message }}
              </span>
          @enderror
      </div>

      <div class="field">
        <label class="lbl">Employment Type *</label>
        <select name="employment_type" required>
          @foreach($employmentTypes as $type)
            <option value="{{ $type }}" {{ old('employment_type', $employee->employment_type ?? 'Full-Time') === $type ? 'selected' : '' }}>{{ $type }}</option>
          @endforeach
        </select>
        @error('employment_type')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      
      <div class="field">
        <label class="lbl">Gross Salary (₹/month) *</label>
        <input type="number" name="gross_salary" value="{{ old('gross_salary', $employee->gross_salary ?? '') }}" required step="0.01" min="0">
        @error('gross_salary')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Status *</label>
        <select name="status" id="emp_status" required>
          @foreach($statuses as $key => $label)
            @if($employee?->status == 'exited')
           
              <option value="{{ $key }}" {{ old('status', $employee->status ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @elseif($key !== 'exited')
          
            <option value="{{ $key }}" {{ old('status', $employee->status ?? 'probation') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endif
          @endforeach
        </select>
        @error('status')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      {{-- <div class="field">
        <label class="lbl">Reporting Manager</label>
        <input type="text" name="reporting_manager" value="{{ old('reporting_manager', $employee->reporting_manager ?? '') }}" placeholder="Manager name">
        @error('reporting_manager')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div> --}}
      <input type="hidden" name="reporting_manager" id="reportingManagerName">
      <div class="field">
        <label class="lbl">Reporting Manager</label>
        <select name="reporting_manager_id" id="reportingManager">
              <option value="">Select Manager</option>
            @foreach($employees as $emp)
                <option 
                    value="{{ $emp->id }}" 
                    data-name="{{ $emp->full_name }}"
                    data-role="{{ $emp->role_id }}"
                    data-department="{{ $emp->department_id }}"
                    {{ old('reporting_manager_id', $employee->reporting_manager_id ?? '') == $emp->id ? 'selected' : '' }}>
                    {{ $emp->full_name }}
                </option>
            @endforeach
        </select>
        @error('reporting_manager_id')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>


      <div class="field">
        <label class="lbl">Probation End Date</label>
        <input type="date" id="probation_end_date" name="probation_end_date" value="{{ old('probation_end_date', isset($employee) && $employee->probation_end_date ? $employee->probation_end_date->format('Y-m-d') : '') }}">
        @error('probation_end_date')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Confirmed At</label>
        <input type="datetime-local" id="confirmed_at" name="confirmed_at" value="{{ old('confirmed_at', isset($employee) && $employee->confirmed_at ? $employee->confirmed_at->format('Y-m-d\\TH:i') : '') }}">
        @error('confirmed_at')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
    </div>
  </div>

  <div>
    <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Personal & Address Details</div>
    <div class="form-grid">
      <div class="field">
        <label class="lbl">Gender</label>
        <select name="gender">
          <option value="">Select</option>
          @foreach($genders as $gender)
            <option value="{{ $gender }}" {{ old('gender', $employee->gender ?? '') === $gender ? 'selected' : '' }}>{{ $gender }}</option>
          @endforeach
        </select>
        @error('gender')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Category</label>
        <input type="text" name="category" value="{{ old('category', $employee->category ?? '') }}" placeholder="General / OBC / SC / ST">
        @error('category')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Blood Group</label>
        <select name="blood_group">
          <option value="">Select</option>
          @foreach($bloodGroups as $group)
            <option value="{{ $group }}" {{ old('blood_group', $employee->blood_group ?? '') === $group ? 'selected' : '' }}>{{ $group }}</option>
          @endforeach
        </select>
        @error('blood_group')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Current Address</label>
        <textarea name="current_address" rows="3" placeholder="Current address">{{ old('current_address', $employee->current_address ?? '') }}</textarea>
        @error('current_address')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Current City</label>
        <input type="text" name="current_city" value="{{ old('current_city', $employee->current_city ?? '') }}">
        @error('current_city')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Current State</label>
        <input type="text" name="current_state" value="{{ old('current_state', $employee->current_state ?? '') }}">
        @error('current_state')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Current ZIP</label>
        <input type="text" name="current_zip" value="{{ old('current_zip', $employee->current_zip ?? '') }}">
        @error('current_zip')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Current Country</label>
        <input type="text" name="current_country" value="{{ old('current_country', $employee->current_country ?? 'India') }}">
        @error('current_country')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Permanent Address</label>
        <textarea name="permanent_address" rows="3" placeholder="Permanent address">{{ old('permanent_address', $employee->permanent_address ?? '') }}</textarea>
        @error('permanent_address')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Permanent City</label>
        <input type="text" name="permanent_city" value="{{ old('permanent_city', $employee->permanent_city ?? '') }}">
        @error('permanent_city')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Permanent State</label>
        <input type="text" name="permanent_state" value="{{ old('permanent_state', $employee->permanent_state ?? '') }}">
        @error('permanent_state')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Permanent ZIP</label>
        <input type="text" name="permanent_zip" value="{{ old('permanent_zip', $employee->permanent_zip ?? '') }}">
        @error('permanent_zip')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Permanent Country</label>
        <input type="text" name="permanent_country" value="{{ old('permanent_country', $employee->permanent_country ?? 'India') }}">
        @error('permanent_country')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
    </div>
  </div>

  <div>
    <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Identity, Bank & Emergency</div>
    <div class="form-grid">
      <div class="field">
        <label class="lbl">Aadhaar Number</label>
        <input type="text" name="aadhaar_number" value="{{ old('aadhaar_number', $employee->aadhaar_number ?? '') }}">
        @error('aadhaar_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">PAN Number</label>
        <input type="text" name="pan_number" value="{{ old('pan_number', $employee->pan_number ?? '') }}">
        @error('pan_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Passport Number</label>
        <input type="text" name="passport_number" value="{{ old('passport_number', $employee->passport_number ?? '') }}">
        @error('passport_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Driving License Number</label>
        <input type="text" name="driving_license_number" value="{{ old('driving_license_number', $employee->driving_license_number ?? '') }}">
        @error('driving_license_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Bank Name</label>
        <input type="text" name="bank_name" value="{{ old('bank_name', $employee->bank_name ?? '') }}">
        @error('bank_name')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Account Holder</label>
        <input type="text" name="account_holder" value="{{ old('account_holder', $employee->account_holder ?? '') }}">
        @error('account_holder')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Account Number</label>
        <input type="text" name="account_number" value="{{ old('account_number', $employee->account_number ?? '') }}">
        @error('account_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">IFSC Code</label>
        <input type="text" name="ifsc_code" value="{{ old('ifsc_code', $employee->ifsc_code ?? '') }}">
        @error('ifsc_code')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Nominee Name</label>
        <input type="text" name="nominee_name" value="{{ old('nominee_name', $employee->nominee_name ?? '') }}">
        @error('nominee_name')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Nominee Relation</label>
        <input type="text" name="nominee_relation" value="{{ old('nominee_relation', $employee->nominee_relation ?? '') }}">
        @error('nominee_relation')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Emergency Contact Name</label>
        <input type="text" name="emergency_name" value="{{ old('emergency_name', $employee->emergency_name ?? '') }}">
        @error('emergency_name')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Emergency Contact Phone</label>
        <input type="text" name="emergency_phone" value="{{ old('emergency_phone', $employee->emergency_phone ?? '') }}">
        @error('emergency_phone')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Emergency Contact Relation</label>
        <input type="text" name="emergency_relation" value="{{ old('emergency_relation', $employee->emergency_relation ?? '') }}">
        @error('emergency_relation')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
    </div>
  </div>

  <div>
    <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Previous Employment & Onboarding</div>
    <div class="form-grid">
      <div class="field">
        <label class="lbl">Is Fresher</label>
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;min-height:42px;">
          <input type="checkbox" name="is_fresher" value="1" {{ old('is_fresher', $employee->is_fresher ?? false) ? 'checked' : '' }} style="accent-color:var(--yd);">
          Mark employee as fresher
        </label>
        @error('is_fresher')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Last Employer</label>
        <input type="text" name="last_employer" value="{{ old('last_employer', $employee->last_employer ?? '') }}">
        @error('last_employer')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Last Job Title</label>
        <input type="text" name="last_job_title" value="{{ old('last_job_title', $employee->last_job_title ?? '') }}">
        @error('last_job_title')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Previous Employer Address</label>
        <textarea name="previous_employer_address" rows="3">{{ old('previous_employer_address', $employee->previous_employer_address ?? '') }}</textarea>
        @error('previous_employer_address')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Previous Employment Start</label>
        <input type="date" name="emp_start_date" value="{{ old('emp_start_date', isset($employee) && $employee->emp_start_date ? $employee->emp_start_date->format('Y-m-d') : '') }}">
        @error('emp_start_date')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Previous Employment End</label>
        <input type="date" name="emp_end_date" value="{{ old('emp_end_date', isset($employee) && $employee->emp_end_date ? $employee->emp_end_date->format('Y-m-d') : '') }}">
        @error('emp_end_date')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Responsibilities</label>
        <textarea name="responsibilities" rows="3">{{ old('responsibilities', $employee->responsibilities ?? '') }}</textarea>
        @error('responsibilities')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Reason for Leaving</label>
        <textarea name="reason_for_leaving" rows="3">{{ old('reason_for_leaving', $employee->reason_for_leaving ?? '') }}</textarea>
        @error('reason_for_leaving')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Education Details</label>
        <textarea name="education_details" rows="3">{{ old('education_details', $employee->education_details ?? '') }}</textarea>
        @error('education_details')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Current Step</label>
        <input type="number" name="current_step" min="0" value="{{ old('current_step', $employee->current_step ?? '') }}">
        @error('current_step')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Onboarding Completed At</label>
        <input type="datetime-local" name="onboarding_completed_at" value="{{ old('onboarding_completed_at', isset($employee) && $employee->onboarding_completed_at ? $employee->onboarding_completed_at->format('Y-m-d\\TH:i') : '') }}">
        @error('onboarding_completed_at')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Notes</label>
        <textarea name="notes" rows="3">{{ old('notes', $employee->notes ?? '') }}</textarea>
        @error('notes')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-top:12px;">
      @foreach([
        'joining_form_declared' => 'Joining form declared',
        'employment_history_ack' => 'Employment history acknowledged',
        'government_id_ack' => 'Government ID acknowledged',
        'bank_details_ack' => 'Bank details acknowledged',
        'nominee_emergency_ack' => 'Nominee and emergency details acknowledged',
      ] as $field => $label)
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
          <input type="checkbox" name="{{ $field }}" value="1" {{ old($field, $employee->{$field} ?? false) ? 'checked' : '' }} style="accent-color:var(--yd);">
          {{ $label }}
        </label>
      @endforeach
    </div>
  </div>

  <div>
    <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Imported Metadata & Document Paths</div>
    <div class="form-grid">
      <div class="field">
        <label class="lbl">IP Address</label>
        <input type="text" name="ip_address" value="{{ old('ip_address', $employee->ip_address ?? '') }}">
        @error('ip_address')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Latitude</label>
        <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $employee->latitude ?? '') }}">
        @error('latitude')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Longitude</label>
        <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $employee->longitude ?? '') }}">
        @error('longitude')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Device</label>
        <textarea name="device" rows="3">{{ old('device', $employee->device ?? '') }}</textarea>
        @error('device')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Aadhaar Document</label>
        <input type="text" name="aadhar_document" value="{{ old('aadhar_document', $employee->aadhar_document ?? '') }}">
        @error('aadhar_document')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">PAN Document</label>
        <input type="text" name="pan_document" value="{{ old('pan_document', $employee->pan_document ?? '') }}">
        @error('pan_document')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Passport Document</label>
        <input type="text" name="passport_document" value="{{ old('passport_document', $employee->passport_document ?? '') }}">
        @error('passport_document')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Driving License Document</label>
        <input type="text" name="driving_license_document" value="{{ old('driving_license_document', $employee->driving_license_document ?? '') }}">
        @error('driving_license_document')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Degree Certificate</label>
        <input type="text" name="degree_certificate" value="{{ old('degree_certificate', $employee->degree_certificate ?? '') }}">
        @error('degree_certificate')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Work Permit</label>
        <input type="text" name="work_permit" value="{{ old('work_permit', $employee->work_permit ?? '') }}">
        @error('work_permit')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Profile Image</label>
        <input type="text" name="profile_image" value="{{ old('profile_image', $employee->profile_image ?? '') }}">
        @error('profile_image')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Shift Time</label>
        <select name="shift_time_id" required>
        <option value="">Select</option>
        @foreach($shiftTimes as $shift)
          <option value="{{ $shift->id }}"
            {{ old('shift_time_id', $employee->shift_time_id ?? '') == $shift->id ? 'selected' : '' }}>
           {{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }} to {{\Carbon\Carbon::parse($shift->end_time)->format('h:i A')  }}
          </option>
        @endforeach
      </select>
      </div>
    </div>
  </div>

  <div>
    <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Compliance Details</div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:12px;">
      @foreach([
        'nda_signed' => 'NDA signed',
        'tnc_signed' => 'T&C signed',
        'rule_book_signed' => 'Rule book signed',
        'travel_policy_signed' => 'Travel policy signed',
        'posh_completed' => 'POSH completed',
        'police_verification' => 'Police verification completed',
      ] as $field => $label)
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
          <input type="checkbox" name="compliance[{{ $field }}]" value="1" {{ old('compliance.' . $field, $compliance?->{$field} ?? false) ? 'checked' : '' }} style="accent-color:var(--yd);">
          {{ $label }}
        </label>
      @endforeach
    </div>
    <div class="form-grid">
      <div class="field">
        <label class="lbl">Background Check Status</label>
        <select name="compliance[bg_check_status]">
          @foreach(['pending' => 'Pending', 'in_progress' => 'In Progress', 'clear' => 'Clear', 'adverse' => 'Adverse'] as $value => $label)
            <option value="{{ $value }}" {{ old('compliance.bg_check_status', $compliance?->getAttributes()['bg_check_status'] ?? 'pending') === $value ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
        @error('compliance.bg_check_status')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="lbl">Background Check Notes</label>
        <textarea name="compliance[bg_check_notes]" rows="3">{{ old('compliance.bg_check_notes', $compliance?->bg_check_notes ?? '') }}</textarea>
        @error('compliance.bg_check_notes')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
      </div>
    </div>
  </div>

  <div>
    <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Documents Table Entries</div>
    {{-- Upload Section --}}
    <div style="background:#f8f9fa;border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:16px;">
      <div style="font-size:13px;font-weight:600;margin-bottom:12px;">Upload Document</div>
      <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
        <div class="field" style="flex:1;min-width:200px;margin:0;>
          <label class="lbl">Document Type</label>
          <select id="documentTypeSelect" style="width:100%;">
            <option value="">Select document type</option>
            @foreach($documentLabels as $type => $label)
              <option value="{{ $type }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="field field-02" style="flex:2;min-width:300px;margin:0;">
          <label class="lbl">File</label>
          <input style="font-size:11px" type="file" id="documentFileInput" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif,.webp,.bmp,.tif,.tiff,.svg">
        </div>
        <div style="flex:0;">
          @if(\App\Helpers\PermissionHelper::checkPermission('employees', 'edit'))
          <button type="button" id="uploadDocumentBtn" class="btn btn-primary" style="white-space:nowrap;padding: 10px 18px;">
            📤 Upload
          </button>
          @endif
        </div>
      </div>
      <div id="uploadProgress" style="display:none;margin-top:12px;">
        <div style="background:#e9ecef;border-radius:4px;height:8px;overflow:hidden;">
          <div id="uploadProgressBar" style="background:var(--primary);height:100%;width:0%;transition:width 0.3s;"></div>
        </div>
        <div id="uploadProgressText" style="font-size:11px;color:var(--muted);margin-top:4px;">Uploading...</div>
      </div>
    </div>

    {{-- Documents Table --}}
    <div class="tbl-wrap" style="max-height:400px;overflow-y:auto;">
      <table id="documentsTable">
        <thead>
          <tr>
            <th>Type</th>
            <th>File Name</th>
            <th>Size</th>
            <th>Upload Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="documentsTableBody">
          @if($documents->count() > 0)
            @foreach($documents as $doc)
              <tr data-document-id="{{ $doc->id }}">
                <td><span class="badge badge-blue">{{ $documentLabels[$doc->type] ?? ucfirst(str_replace('_', ' ', $doc->type)) }}</span></td>
                <td data-label="File Name">{{ $doc->original_name }}</td>
                <td data-label="Size">{{ $doc->file_size ? number_format($doc->file_size / 1024, 2) . ' KB' : 'N/A' }}</td>
                <td data-label="Upload Date">{{ $doc->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
                <td data-label="Status">
                  <div>
                  @if($doc->status === 'verified')
                    <span class="badge badge-green">✅ Verified</span>
                  @elseif($doc->status === 'uploaded')
                    <span class="badge badge-yellow">📄 Uploaded</span>
                  @elseif($doc->status === 'rejected')
                    <span class="badge badge-red">❌ Rejected</span>
                    @if($doc->rejection_reason)
                      <div style="font-size:10px;color:var(--red);margin-top:2px;" title="{{ $doc->rejection_reason }}">⚠️ {{ Str::limit($doc->rejection_reason, 30) }}</div>
                    @endif
                  @else
                    <span class="badge badge-gray">{{ ucfirst($doc->status) }}</span>
                  @endif
                  </div>
                </td>
                
                <td data-label="Actions" style="display:flex;gap:6px;flex-wrap:wrap;">
                   <div>
                  {{-- @php
                    $documentUrl = $resolveS3Url($doc->file_path);
                  @endphp --}}

                  @php
                      $documentUrl = isset($resolveS3Url) 
                          ? $resolveS3Url($doc->file_path) 
                          : null;
                  @endphp
                  @if($documentUrl)
                    <a href="{{ $documentUrl }}" target="_blank" rel="noopener" class="btn btn-outline btn-xs">
                      👁️ View
                    </a>
                  @endif
            
                  <button type="button" onclick="deleteDocument({{ $doc->id }}, '{{ $documentLabels[$doc->type] ?? ucfirst(str_replace('_', ' ', $doc->type)) }}')" 
                          class="btn btn-xs" 
                          style="background:var(--red);color:var(--white);border:none;">
                    🗑️ Delete
                  </button>
                   </div>
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">
                No documents uploaded yet. Use the form above to upload documents.
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
    <div style="font-size:11px;color:var(--muted);margin-top:8px;">Upload PDF, DOC, DOCX, or image files (max 10MB). Each document type can only have one file at a time.</div>
  </div>
</div> 


<script>
document.addEventListener('DOMContentLoaded', function () {

    const departmentDropdown = document.querySelector('[name="department_id"]');
    const managerDropdown   = document.getElementById('reportingManager');
    const managerNameInput  = document.getElementById('reportingManagerName');

    //  clone safe copy
    const allOptions = Array.from(managerDropdown.options).map(opt => opt.cloneNode(true));

    // =========================
    // 🔹 Department filter
    // =========================
    function filterManagers() {
        const selectedDept = departmentDropdown.value;

        managerDropdown.innerHTML = '<option value="">Select Manager</option>';

        allOptions.forEach(option => {
            if (!option.value) return;

            if (option.dataset.role == 1) {
                managerDropdown.appendChild(option.cloneNode(true));
                return; // Isko filter nahi karenge, direct add karke next pe chalenge
            }

            if (!selectedDept || option.dataset.department == selectedDept) {
                managerDropdown.appendChild(option.cloneNode(true));
            }
        });

        //  agar edit mode hai to selected wapas set karo
        const selectedManagerId = "{{ old('reporting_manager_id', $employee->reporting_manager_id ?? '') }}";
        if (selectedManagerId) {
            managerDropdown.value = selectedManagerId;
        }
    }

    departmentDropdown.addEventListener('change', filterManagers);

    // =========================
    // 🔹 Manager select → name set
    // =========================
    managerDropdown.addEventListener('change', function () {
        let selected = this.options[this.selectedIndex];
        let name = selected.getAttribute('data-name') || '';
        managerNameInput.value = name;
    });

    // =========================
    //  IMPORTANT FIX (on load)
    // =========================
    filterManagers(); // ye line hi tumhara main fix hai

    // set name on load
    if (managerDropdown.value) {
        let selected = managerDropdown.options[managerDropdown.selectedIndex];
        managerNameInput.value = selected?.getAttribute('data-name') || '';
    }

});
</script>

{{-- ✅ JavaScript for Auto-Fill & Smart Clear --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('emp_status');
    const probationInput = document.getElementById('probation_end_date');
    const confirmedInput = document.getElementById('confirmed_at');

    if (!statusSelect || !probationInput || !confirmedInput) return;

    // 📅 Helper: Yesterday's date (YYYY-MM-DD) - Local Timezone
    const getYesterday = () => {
        const d = new Date();
        d.setDate(d.getDate() - 1);
        const pad = n => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    };

    // ⏰ Helper: Current datetime (YYYY-MM-DDTHH:mm) - Local Timezone
    const getNowLocal = () => {
        const d = new Date();
        const pad = n => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
    };

    // 🔹 Auto-fill only if fields are empty
    function autoFillDates() {
        if (!probationInput.value) {
            probationInput.value = getYesterday();
            probationInput.dataset.autoFilled = 'true';
        }
        if (!confirmedInput.value) {
            confirmedInput.value = getNowLocal();
            confirmedInput.dataset.autoFilled = 'true';
        }
    }

    // 🔹 Clear only if they were auto-filled
    function clearAutoFilledDates() {
        if (probationInput.dataset.autoFilled === 'true') {
            probationInput.value = '';
            delete probationInput.dataset.autoFilled;
        }
        if (confirmedInput.dataset.autoFilled === 'true') {
            confirmedInput.value = '';
            delete confirmedInput.dataset.autoFilled;
        }
    }

    // 👤 User manually edits? Remove auto-fill flag
    probationInput.addEventListener('input', () => delete probationInput.dataset.autoFilled);
    confirmedInput.addEventListener('input', () => delete confirmedInput.dataset.autoFilled);

    // 🔄 Status Change Logic
    statusSelect.addEventListener('change', function() {
        if (this.value === 'active') {
            autoFillDates();
        } else {
            clearAutoFilledDates();
        }
    });

    // 📥 Page Load Initialization (for edit mode or default 'active')
    if (statusSelect.value === 'active') {
        autoFillDates();
    }
});

</script>
<!-- filter roles by department id  -->



<script>
document.addEventListener('DOMContentLoaded', function () {

    const departmentSelect = document.getElementById('department_id');
    const roleSelect = document.getElementById('role_id');

    function filterRoles() {

        const selectedDepartment = departmentSelect.value;
        const roleOptions = roleSelect.querySelectorAll('option');

        roleOptions.forEach(option => {

            // Skip default option
            if (option.value === '') {
                option.style.display = 'block';
                return;
            }

            const deptId = option.getAttribute('data-department');

            if (deptId === selectedDepartment) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });

        // Reset role if mismatched
        const selectedRole = roleSelect.options[roleSelect.selectedIndex];

        if (
            selectedRole &&
            selectedRole.value !== '' &&
            selectedRole.getAttribute('data-department') !== selectedDepartment
        ) {
            roleSelect.value = '';
        }
    }

    // On change
    departmentSelect.addEventListener('change', filterRoles);

    // On page load (edit mode)
    filterRoles();

});
</script>