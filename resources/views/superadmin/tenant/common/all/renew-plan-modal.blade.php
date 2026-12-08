<style>
    .plan-expired-model-box{
        max-width: inherit !important;
        max-height: inherit !important;
        background: transparent;
    }
    .plan-expired-model-box .form-label{
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
    }
    .plan-expired-model-box .form-control,
    .plan-expired-model-box .form-select{
        font-size: 13px;
    }
</style>

<!-- ============ RENEW PLAN MODAL (Common for All Tenants) ============ -->
<div class="modal plan-expired-model-box fade" id="renewPlanModalAllTenant" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            
            <form action="{{ route('superadmin.tenant.electronic.renew-plan') }}" method="POST" id="renewPlanFormAllTenant">
                @csrf
                
                <!-- Hidden Fields -->
                <input type="hidden" name="tenant_id" id="modal_tenant_id">
                <input type="hidden" name="billing_id" id="modal_billing_id">
                <input type="hidden" name="tenant_type" id="modal_tenant_type">

                <!-- Header -->
                <!-- Header with Badge Style -->
                <div class="modal-header bg-danger text-white border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <span id="modal_tenant_type_display" 
                            class="badge bg-warning text-dark text-uppercase me-2">
                            Tenant
                        </span>
                        <span id="modal_shop_name">Shop</span> Plan Expired - Renew Plan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-3">
                    
                    <!-- Alert -->
                    <div class="alert alert-danger d-flex align-items-center py-2">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        <div>
                            <strong>Warning!</strong> Your plan has expired. Please renew your plan to continue using our services.
                        </div>
                    </div>

                    <!-- Retailer Name & Contact Number Row -->
                    <div class="row">
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Retailer Name</label>
                            <input type="text" class="form-control" id="modal_retailer_name" name="retailer_name" readonly>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Contact Number</label>
                            <input type="text" class="form-control" id="modal_contact_number" name="contact_number" readonly>
                        </div>
                    </div>

                    <hr class="my-2">

                    <!-- Plan Selection & Duration Row -->
                    <div class="row">
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Select Plan <span class="text-danger">*</span></label>
                            <select name="plan_id" class="form-control plan_id_common" required>
                                <option value="">-- Select Plan --</option>
                                <!-- ✅ Plans yahan AJAX se dynamically aayenge -->
                            </select>
                        </div>

                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Plan Duration <span class="text-danger">*</span></label>
                            <select name="plan_duration" class="form-control plan_duration_common" required>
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
                            <input type="text" name="total_amount" id="total_amount_common" class="form-control" placeholder="Amount will auto-fill" readonly required>
                        </div>

                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Payment Type <span class="text-danger">*</span></label>
                            <select name="payment_type" class="form-control" required>
                                <option value="">-- Select Payment Type --</option>
                                <option value="bank">Bank</option>
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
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
                                <input type="radio" name="free_notification" value="email" checked>
                                <span>Email</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                <input type="radio" name="free_notification" value="sms">
                                <span>SMS</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                <input type="radio" name="free_notification" value="whatsapp">
                                <span>WhatsApp</span>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Renew Plan Now</button>
                </div>

            </form>

        </div>
    </div>
</div>
<!-- ============ END MODAL ============ -->

<!-- ✅ JavaScript - Dynamic Plans + Amount + Autofill -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    var modalElement = document.getElementById('renewPlanModalAllTenant');
    
    if (modalElement) {
        
        // ===== 1. MODAL OPEN HONE PAR =====
        modalElement.addEventListener('show.bs.modal', function (event) {
            
            var button = event.relatedTarget;
            
            if (!button) {
                console.error('❌ Button not found!');
                return;
            }
            
            // Data attributes se values lo
            var tenantId      = button.getAttribute('data-tenant-id');
            var billingId     = button.getAttribute('data-billing-id');
            var retailerName  = button.getAttribute('data-retailer-name');
            var shopName      = button.getAttribute('data-shop-name');
            var contactNumber = button.getAttribute('data-contact-number');
            var tenantType    = button.getAttribute('data-type-tenant');

            var displayType = cleanTenantType(tenantType);
            
            // Fields me set karo
            document.getElementById('modal_tenant_id').value      = tenantId || '';
            document.getElementById('modal_billing_id').value     = billingId || '';
            document.getElementById('modal_tenant_type').value    = tenantType || 'staff';
            document.getElementById('modal_retailer_name').value  = retailerName || 'N/A';
            document.getElementById('modal_contact_number').value = contactNumber || 'N/A';
            document.getElementById('modal_shop_name').innerText  = shopName || 'Tenant';

            document.getElementById('modal_tenant_type_display').innerText = displayType;
            
            // Reset form fields
            $('.plan_id_common').html('<option value="">Loading plans...</option>');
            $('.plan_duration_common').val('');
            $('#total_amount_common').val('');
            
            // ✅ AJAX se plans fetch karo based on tenant_type
            fetchPlansByType(tenantType);
            
            console.log('✅ Modal Open - Type:', tenantType, '| Retailer:', retailerName);
        });
        
        // ===== 2. PLAN YA DURATION CHANGE PAR AMOUNT AUTO-FILL =====
        $(document).on('change', '.plan_id_common, .plan_duration_common', function() {
            getPlanDetailCommon();
        });
        
    } else {
        console.error('❌ Modal element not found!');
    }
    
});


// ***************************
function cleanTenantType(type) {
    if (!type) return 'Tenant';
    
    type = type.toLowerCase();
    
    if (type.includes('electronic')) return 'Electronic';
    if (type.includes('restaurant') || type.includes('resturant')) return 'Restaurant';
    if (type.includes('appointment')) return 'Appointment';
    if (type.includes('staff')) return 'Staff';
    
    return type.charAt(0).toUpperCase() + type.slice(1);
}

// ===== AJAX Function to Fetch Plans by Tenant Type =====
function fetchPlansByType(tenantType) {
    
    fetch("{{ route('superadmin.tenant.get-plans-by-type') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ 
            tenant_type: tenantType
        })
    })
    .then(res => res.json())
    .then(data => {
        
        let selectBox = $('.plan_id_common');
        selectBox.html('<option value="">-- Select Plan --</option>');
        
        if (data.plans && data.plans.length > 0) {
            data.plans.forEach(function(plan) {
                selectBox.append(`<option value="${plan.id}">${plan.plan_name} </option>`);
            });
        } else {
            selectBox.html('<option value="" disabled>No plans available</option>');
        }
        
        console.log('✅ Plans loaded:', data.plans);
    })
    .catch(error => {
        console.error('❌ Error fetching plans:', error);
        $('.plan_id_common').html('<option value="" disabled>Error loading plans</option>');
    });
}

// ===== AJAX Function for Plan Amount =====
function getPlanDetailCommon() {
    
    let plan_id     = $('.plan_id_common').val();
    let duration    = $('.plan_duration_common').val();
    let tenant_type = $('#modal_tenant_type').val();
    
    if (plan_id && duration) {
        
        $('#total_amount_common').val('Loading...');
        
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
                duration: duration,
                tenant_type: tenant_type
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.amount !== undefined && data.amount >= 0) {
                $('#total_amount_common').val(data.amount);
            } else {
                $('#total_amount_common').val('');
                console.warn('⚠️ Amount not found in response');
            }
        })
        .catch(error => {
            console.error('❌ Error fetching plan detail:', error);
            $('#total_amount_common').val('');
        });
    } else {
        $('#total_amount_common').val('');
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>