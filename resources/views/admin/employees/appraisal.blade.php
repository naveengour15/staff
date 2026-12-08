<style>
    label{
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .form-grid-02{
        grid-template-columns: repeat(2, 1fr);
    }

    @media(max-width:575px){
        .form-grid-02{
           grid-template-columns: repeat(1, 1fr);
        }
    }
</style>

<!-- 📦 Appraisal Modal -->
<div class="modal-overlay" id="appraisalModal">

    <div class="modal modal-lg">

        <!-- Form -->
        <form id="appraisalForm"
              method="POST"
              action="{{ route('admin.appraisal.save') }}">

            @csrf

            <!-- Hidden -->
            <input type="hidden" name="employee_id">
            <input type="hidden" name="updated_by_id" value="{{ auth()->id() }}">
            <input type="hidden" name="updated_by_name" value="{{ auth()->user()->name ?? '' }}">
            <input type="hidden" name="updated_date" value="{{ date('Y-m-d') }}">

            <!-- Header -->
            <div class="modal-hdr">

                <h3 id="appraisalEmployeeTitle">
                    Employee Appraisal - 
                </h3>

                <span class="modal-close"
                      onclick="closeModal('appraisalModal')">
                    &times;
                </span>

            </div>

            <!-- Body -->
            <div class="modal-body">

                <div class="form-grid form-grid-02">

                    <!-- Employee Code -->
                    <div class="field">
                        <label>Employee Code</label>

                        <input type="text"
                               name="employee_code"
                               class="form-control"
                               readonly>
                    </div>

                    <!-- Department -->
                    <div class="field">
                        <label>Department</label>

                        <select name="department_id"
                                class="form-control"
                                required>

                            <option value="">Select Department</option>

                            @foreach($departments as $department)
                                <option value="{{ $department }}">
                                    {{ $department }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                   <!-- Current Salary -->
                    <div class="field">
                        <label>Current Salary</label>

                        <input type="number"
                            name="current_salary"
                            class="form-control"
                            placeholder="Current Salary"
                            step="0.01">
                    </div>

                    <!-- New Salary -->
                    <div class="field">
                        <label>New Salary</label>

                        <input type="number"
                            name="new_salary"
                            class="form-control"
                            placeholder="New Salary"
                            step="0.01">
                    </div>

                    <!-- Effective Date -->
                    <div class="field">
                        <label>Effective Month</label>

                        {{-- <input type="month"
                            name="effective_month"
                            class="form-control"
                            value="{{ date('Y-m') }}"
                            required> --}}
                            <input type="month"
                                name="effective_month"
                                class="form-control"
                                value="{{ date('Y-m') }}"
                                min="{{ date('Y-m', strtotime('-1 month')) }}"
                                max="{{ date('Y-m', strtotime('+12 months')) }}"
                                required>
                    </div>

                    <!-- Status -->
                    <div class="field">
                        <label>Status</label>

                        <select name="status"
                                class="form-control">

                            
                            <option value="Approved">Approved</option>
                            <option value="Pending">Pending</option>
                            <option value="Rejected">Rejected</option>

                        </select>
                    </div>

                </div>

            </div>

            <!-- Footer -->
            <div class="modal-footer">

                <button type="button"
                        class="btn btn-outline"
                        onclick="closeModal('appraisalModal')">
                    Cancel
                </button>

                <button type="submit"
                        class="btn btn-primary">
                    Save Appraisal
                </button>

            </div>

        </form>

    </div>

</div>

<!-- ✅ Success Message Toast (Hidden by default) -->
<div id="appraisalSuccessMsg" style="display:none; position: fixed; top: 20px; right: 20px; background: #28a745; color: #fff; padding: 14px 20px; border-radius: 6px; z-index: 9999; box-shadow: 0 4px 10px rgba(0,0,0,0.2); font-weight: 500;">
    ✅ Appraisal saved successfully!
</div>

<!-- AJAX Script -->
<script>
document.getElementById('appraisalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const formData = new FormData(form);
    const csrfToken = form.querySelector('input[name="_token"]').value;
    const submitBtn = form.querySelector('button[type="submit"]');
    const successMsg = document.getElementById('appraisalSuccessMsg');

    // Button disable during request
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            successMsg.style.display = 'block';
            setTimeout(() => successMsg.style.display = 'none', 3000);
            
            // Modal close & form reset
            closeModal('appraisalModal');
            form.reset();
            
            // Optional: Reload table/data if needed
            window.location.reload(); 
        } else {
            alert(data.message || 'Error saving appraisal.');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Something went wrong. Please try again.');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Save Appraisal';
    });
});
</script>