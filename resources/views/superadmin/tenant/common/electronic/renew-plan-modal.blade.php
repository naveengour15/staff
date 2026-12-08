@php
    // Directly Blade file me plans fetch kar rahe hain
    $plans = \App\Models\electronic\EcomPlan::get();
@endphp

<style>
    .plan-expired-model-box{
        max-width: inherit !important;
        max-height: inherit !important;
        background: transparent;
    }
     .form-label{
    font-size: 11px;
        font-weight: 700;
        color: var(--muted);
    }

    .form-control{
         font-size: 13px;
    }
</style>

<!-- ============ RENEW PLAN MODAL ELECTRONIC ============ -->
<div class="modal plan-expired-model-box fade" id="renewPlanModalElectronic" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg ">
        <div class="modal-content border-0 shadow">
            
            <form action="{{ route('superadmin.tenant.electronic.renew-plan') }}" method="POST" id="renewPlanFormElectronic">
                @csrf
                
                <!-- Hidden Fields -->
                <input type="hidden" name="tenant_id" id="modal_electronic_tenant_id">
                <input type="hidden" name="billing_id" id="modal_electronic_billing_id">

                <!-- Header -->
                <!-- Header -->
                <div class="modal-header bg-danger text-white border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <span id="modal_electronic_shop_name">Electronic</span> Shop Plan Expired - Renew Plan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-3">
                    
                    <!-- Alert -->
                    <div class="alert alert-danger d-flex align-items-center">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        <div>
                            <strong>Warning!</strong> Your electronic plan has expired. Please renew your plan to continue using our services.
                        </div>
                    </div>

                    <!-- Retailer Name & Contact Number Row -->
                    <div class="row">
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Retailer Name</label>
                            <input type="text" class="form-control" id="modal_electronic_retailer_name" name="retailer_name" readonly>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Contact Number</label>
                            <input type="text" class="form-control" id="modal_electronic_contact_number" name="contact_number" readonly>
                        </div>
                    </div>

                    <hr class="my-2">

                    <!-- Plan Selection & Duration Row -->
                    <div class="row">
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Select Plan <span class="text-danger">*</span></label>
                            <select name="plan_id" class="form-control plan_id_electronic" required>
                                <option value="">-- Select Plan --</option>
                                @if($plans->count())
                                    @foreach($plans as $plan)
                                        <option value="{{ $plan->id }}">
                                            {{ $plan->plan_name }} ({{ $plan->plan_for }})
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>No plans available</option>
                                @endif
                            </select>
                        </div>

                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Plan Duration <span class="text-danger">*</span></label>
                            <select name="plan_duration" class="form-control plan_duration_electronic" required>
                                <option value="">-- Select Duration --</option>
                                <option value="monthly">Monthly</option>
                                <option value="quarterly">Quarterly</option>
                                <option value="annually">Annually</option>
                            </select>
                        </div>
                    </div>

                    <!-- Total Amount & Payment Type Row -->
                    <div class="row">
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Total Amount <span class="text-danger">*</span></label>
                            <input type="text" name="total_amount" id="electronic_total_amount" class="form-control plan_amount_electronic" placeholder="Amount will auto-fill" readonly required>
                        </div>

                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Payment Type <span class="text-danger">*</span></label>
                            <select name="payment_type" class="form-control" required>
                                <option value="">-- Select Payment Type --</option>
                                <option value="bank">Bank</option>
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="emi">EMI</option>
                                <option value="exchange">Exchange</option>
                                <option value="upi">UPI</option>
                            </select>
                        </div>
                    </div>

                    <!-- Pay To -->
                    <div class="col-md-12 mt-2">
                        <label class="form-label fw-bold mb-1">Pay To <span class="text-danger">*</span></label>
                        <input type="text" name="pay_to" class="form-control" placeholder="Enter payment receiver name" required>
                    </div>

                    <!-- Which Service -->
                    <div class="col-md-12 mt-3">
                        <label class="form-label fw-bold mb-2"><b>Which service do you want?</b></label>
                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                <input type="radio" class="free_notification_electronic" name="free_notification" value="email" checked>
                                <span>Email</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                <input type="radio" class="free_notification_electronic" name="free_notification" value="sms">
                                <span>SMS</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                <input type="radio" class="free_notification_electronic" name="free_notification" value="whatsapp">
                                <span>WhatsApp</span>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Renew Plan Now
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<!-- ============ END MODAL ============ -->

<!-- ✅ CSS for Perfect Center -->


<!-- ✅ JavaScript - Autofill Data + Dynamic Amount -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    var modalElement = document.getElementById('renewPlanModalElectronic');
    
    if (modalElement) {
        
        // ===== 1. MODAL OPEN HONE PAR DATA AUTO-FILL =====
        modalElement.addEventListener('show.bs.modal', function (event) {
            
            var button = event.relatedTarget;
            
            if (!button) {
                console.error('❌ Button not found!');
                return;
            }
            
            var tenantId      = button.getAttribute('data-tenant-id');
            var billingId     = button.getAttribute('data-billing-id');
            var retailerName  = button.getAttribute('data-retailer-name');
            var shopName  = button.getAttribute('data-shop-name');
            var contactNumber = button.getAttribute('data-contact-number');
            
            document.getElementById('modal_electronic_tenant_id').value      = tenantId || '';
            document.getElementById('modal_electronic_billing_id').value     = billingId || '';
            document.getElementById('modal_electronic_retailer_name').value  = retailerName || 'N/A';
            document.getElementById('modal_electronic_contact_number').value = contactNumber || 'N/A';
           document.getElementById('modal_electronic_shop_name').innerText = shopName || 'Electronic';

            
            
            // Reset form fields on open
            $('.plan_id_electronic').val('');
            $('.plan_duration_electronic').val('');
            $('#electronic_total_amount').val('');

            // alert(tenantId)
            
            console.log('✅ Modal Open - Retailer:', retailerName, '| Contact:', contactNumber);
        });
        
        // ===== 2. PLAN YA DURATION CHANGE PAR AMOUNT AUTO-FILL (AJAX) =====
        $(document).on('change', '.plan_id_electronic, .plan_duration_electronic', function() {
            getPlanDetailElectronic();
        });
        
    } else {
        console.error('❌ Modal element not found!');
    }
    
});

// ===== AJAX Function for Plan Amount =====
function getPlanDetailElectronic() {
    
    let plan_id   = $('.plan_id_electronic').val();
    let duration  = $('.plan_duration_electronic').val();
    
    if (plan_id && duration) {
        
        // Show loading state
        $('#electronic_total_amount').val('Loading...');
        
        fetch("{{ route('superadmin.user-billing.get_plan_detail') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ 
                plan_id: plan_id,
                duration: duration
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.amount !== undefined && data.amount >= 0) {
                $('#electronic_total_amount').val(data.amount);
            } else {
                $('#electronic_total_amount').val('');
                console.warn('⚠️ Amount not found in response');
            }
        })
        .catch(error => {
            console.error(' Error fetching plan detail:', error);
            $('#electronic_total_amount').val('');
        });
    } else {
        $('#electronic_total_amount').val('');
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
