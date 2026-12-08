
<style>
    .Offboarding-form{
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .field{
      gap: 10px;
    }

    .modal-footer {
      padding: 16px 16px;
    }

    .initiate-offboarding-form{
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap:10px;
    }

    .input-field{
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .update-Offboarding-form{
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }

    @media(max-width:991px){
      .offboarding-status{
          text-align: end;
      }
    }

    @media(max-width:575px){
      .initiate-offboarding-form {
          grid-template-columns: repeat(1, 1fr);
      }
      .update-Offboarding-form{
         grid-template-columns: repeat(1, 1fr);
    }

    }
</style>
{{-- Initiate Offboarding Modal --}}

<div class="modal-overlay" id="initiateOffboardingModal" attr="offboarding">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Initiate Offboarding</h3>
      <span class="modal-close" onclick="closeModal('initiateOffboardingModal')">&times;</span>
    </div>
    <form method="POST" action="{{ route('admin.offboarding.initiate') }}">
      @csrf
        <div class="modal-body">
          <div class="initiate-offboarding-form">
              <div class="input-field">
                @php
                  $allowedEmployeeIds = \App\Helpers\PermissionHelper::getAllowedEmployeeIds();
                  $employees = null;
                  if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                      $employees = \App\Models\Employee::whereIn('id', $allowedEmployeeIds)
                          ->whereIn('status', ['active', 'probation', 'notice_period'])
                          ->orderBy('employee_code')->get();
                  }
                @endphp
                <x-employee-select 
                  label="Employee" 
                  name="employee_id" 
                  :selected="old('employee_id')"
                  :employees="$employees"
                />
              </div>
        
              <div class="input-field">
                <label class="lbl">Resignation Date</label>
                <input type="date" name="resignation_date" required>
              </div>

              <div class="input-field">
                  <label class="lbl">Last Working Day</label>
                  <input type="date" name="last_working_day" required>
              </div>
            </div>
               <div class="input-field" style="margin-top: 10px">
                <label class="lbl">Note / Description</label>
                <textarea name="notes" rows="3" placeholder="Enter offboarding notes...">{{ old('notes') }}</textarea>
              </div>
        </div>

        <div class="modal-footer">
          <button type="button" style="white-space:nowrap;" class="btn btn-outline" onclick="closeModal('initiateOffboardingModal')">Cancel</button>
          <button type="submit" style="white-space:nowrap;" class="btn btn-primary">Initiate Offboarding</button>
        </div>
    </form>
  </div>
</div>





{{-- Simple Update Modal --}}
<div class="modal-overlay" id="initiateOffboardingModalUpdate" attr="offboarding">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Update Offboarding</h3>
      <span class="modal-close" onclick="document.getElementById('initiateOffboardingModalUpdate').style.display='none'">&times;</span>
    </div>
    <form method="POST" id="updateOffboardingForm">
      @csrf
      @method('POST')
      <div class="modal-body">
        <div class="update-Offboarding-form">
          {{-- Employee (Read-only) --}}
          <div class="field">
            <label class="lbl">Employee</label>
            <input type="text" id="updateEmployeeName" readonly style="background:#f3f4f6;">
            <input type="hidden" name="employee_id" id="updateEmployeeId">
          </div>

          {{-- Status Dropdown --}}
          <div class="field">
            <label class="lbl">Status</label>
            <select name="status" id="updateStatus" required onchange="handleStatusChange()">
              <option value="notice_period">Notice Period</option>
              <option value="initiated">Exited</option>  
            </select>
          </div>

            <div class="field">
              <label class="lbl">Resignation Date</label>
              <input type="date" name="resignation_date" id="updateResignationDate" required>
            </div>

            <div class="field">
              <label class="lbl">Last Working Day</label>
              <input type="date" name="last_working_day" id="updateLastWorkingDay" required>
            </div>
          </div>
          
          <div class="field" style="grid-column: span 2; margin-top: 10px;">
            <label class="lbl">Note / Description</label>
            <textarea name="notes" id="updateNotes" rows="3" placeholder="Enter offboarding notes..."></textarea>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" style="white-space:nowrap;" class="btn btn-outline" onclick="document.getElementById('initiateOffboardingModalUpdate').style.display='none'">Cancel</button>
        <button type="submit" style="white-space:nowrap;" class="btn btn-primary">Update Offboarding</button>
      </div>
    </form>
  </div>
</div>

<script>

function openUpdateModal(btn) {
    document.getElementById('updateOffboardingForm').action = btn.dataset.action;
    document.getElementById('updateEmployeeName').value = btn.dataset.employee;
    document.getElementById('updateEmployeeId').value = btn.dataset.employeeId;
    document.getElementById('updateResignationDate').value = btn.dataset.resignation;
    document.getElementById('updateLastWorkingDay').value = btn.dataset.lastWorking;
    document.getElementById('updateNotes').value = btn.dataset.notes;
    
    
    const status = btn.dataset.status || 'notice_period';
    document.getElementById('updateStatus').value = status;
    
    // Modal show karna
    document.getElementById('initiateOffboardingModalUpdate').style.display = 'flex';
}


function handleStatusChange() {
    const status = document.getElementById('updateStatus').value;
    const lastWorkingDayInput = document.getElementById('updateLastWorkingDay');
    
    if (status === 'initiated') {
        const today = new Date().toISOString().split('T')[0];
        lastWorkingDayInput.value = today;
    }
}


window.onclick = function(event) {
    const modal = document.getElementById('initiateOffboardingModalUpdate');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
}
</script>