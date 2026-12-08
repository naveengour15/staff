
<style>
    .pos-plan-modal .plan-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin: 15px 0;
    }
    
    .pos-plan-modal .plan-item {
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.2s;
        background: #fff;
    }
    
    .pos-plan-modal .plan-item:hover {
        border-color: #dc3545;
    }
    
    .pos-plan-modal .plan-item.selected {
        border-color: #198754;
        background: #f0f7ff;
    }
    
    .pos-plan-modal .plan-item.selected::after {
        content: '✓';
        position: absolute;
        top: 8px;
        right: 8px;
        background: #198754;
        color: #fff;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
    }
    
    .pos-plan-modal .plan-item {
        position: relative;
    }
    
    .pos-plan-modal .plan-name {
        font-size: 14px;
        font-weight: 700;
        color: #071f5e;
        margin-bottom: 8px;
    }
    
    .pos-plan-modal .plan-price {
        font-size: 20px;
        font-weight: 900;
        color:var(--black);
        margin-bottom: 4px;
    }
    
    .pos-plan-modal .plan-price .old-price {
        font-size: 12px;
        color: #999;
        text-decoration: line-through;
        margin-right: 5px;
        font-weight: 500;
    }
    
    .pos-plan-modal .plan-validity {
        font-size: 11px;
        color: #666;
        margin-bottom: 8px;
    }
    
    .pos-plan-modal .plan-features {
        font-size: 10px;
        color: #555;
        line-height: 1.6;
    }
    
    .pos-plan-modal .date-info {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 12px;
        margin-top: 15px;
        display: none;
    }
    
    .pos-plan-modal .date-info.show {
        display: block;
    }
    
    .pos-plan-modal .date-row {
        display: flex;
        justify-content: space-between;
        padding: 4px 0;
        font-size: 12px;
    }
    
    .pos-plan-modal .date-label {
        color: #666;
    }
    
    .pos-plan-modal .date-value {
        font-weight: 700;
        color: #071f5e;
    }
    .renewal-modal-box{
        background-color: transparent;
        box-shadow: none;
        max-width: inherit;
    }

    .btn-primary{
        background-color: var(--black) !important;
        color: var(--white) !important;
        padding: 9px 18px;
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-outline{
         padding: 9px 18px;
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        font-weight: 600;
    }


    /* Date Input Styling */
.pos-plan-modal .date-edit-input {
    width: auto;
    display: inline-block;
    padding: 4px 10px;
    font-weight: 700;
    color: #071f5e;
    background: #fff;
    border: 1.5px solid #ced4da;
    border-radius: 6px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s;
}

.pos-plan-modal .date-edit-input:hover {
    border-color: #198754;
}

.pos-plan-modal .date-edit-input:focus {
    outline: none;
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
}

/* Align items properly in date row */
.pos-plan-modal .date-row {
    display: flex;
    justify-content: space-between;
    align-items: center; /* Input ko vertically center karega */
    padding: 6px 0;
    font-size: 13px;
}
    
</style>

<!-- POS Plan Renewal Modal -->
<div class="modal fade pos-plan-modal renewal-modal-box" id="posRenewPlanModalAllTenantPos" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="{{ route('superadmin.tenant.pos.renew-plan') }}" method="POST" id="renewPlanFormAllTenantPos">
                @csrf
                <input type="hidden" name="tenant_id" id="modal_tenant_id_pos">
                <input type="hidden" name="billing_id" id="modal_billing_id_pos">
                <input type="hidden" name="tenant_type" id="modal_tenant_type_pos">
                <input type="hidden" name="plan_id" id="selected_plan_id_pos">
                <input type="hidden" name="total_amount" id="selected_total_amount_pos">
                <input type="hidden" name="start_date" id="selected_start_date_pos">
                <input type="hidden" name="expiry_date" id="selected_expiry_date_pos">

                <!-- Header -->
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-gem me-2"></i>
                        Renew POS Plan - <span id="modal_shop_name_pos">Shop</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    
                    <!-- Retailer Info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Retailer Name</label>
                            <input type="text" class="form-control form-control-sm" id="modal_retailer_name_pos" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Contact Number</label>
                            <input type="text" class="form-control form-control-sm" id="modal_contact_number_pos" readonly>
                        </div>
                    </div>

                    <hr>

                    <!-- Select Plan -->
                    <label class="form-label fw-bold">Select Plan <span class="text-danger">*</span></label>
                    <div class="plan-grid" id="planCardsContainerPos">
                        <div class="text-center text-muted py-4">
                            <div class="spinner-border spinner-border-sm"></div> Loading plans...
                        </div>
                    </div>

                    <!-- Date Info -->
                    <!-- Date Info -->
                    <div class="date-info" id="dateInfoBoxPos">
                        <div class="date-row">
                            <span class="date-label"><i class="bi bi-calendar-check me-1"></i> Start Date:</span>
                            <input type="date" id="startDateInputPos" class="form-control form-control-sm date-edit-input">
                        </div>
                        <div class="date-row">
                            <span class="date-label"><i class="bi bi-calendar-x me-1"></i> Expiry Date:</span>
                            <span class="date-value" id="expiryDateDisplayPos">--</span>
                        </div>
                        <div class="date-row">
                            <span class="date-label"><i class="bi bi-calendar-range me-1"></i> Total Duration:</span>
                            <span class="date-value" id="totalDaysDisplayPos">--</span>
                        </div>
                    </div>

                    <hr>

                    <!-- Payment Details -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Payment Type <span class="text-danger">*</span></label>
                            <select name="payment_type" class="form-control form-control-sm" required>
                                <option value="">Select Payment Type</option>
                                <option value="bank">Bank</option>
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="upi">UPI</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Pay To <span class="text-danger">*</span></label>
                            <input type="text" name="pay_to" class="form-control form-control-sm" placeholder="Receiver name" required>
                        </div>
                    </div>

                    <!-- Notification -->
                    {{-- <div class="mb-3">
                        <label class="form-label small fw-bold">Notification Preference</label>
                        <div class="d-flex gap-3">
                            <label class="d-flex align-items-center gap-1">
                                <input type="radio" name="free_notification" value="email" checked> Email
                            </label>
                            <label class="d-flex align-items-center gap-1">
                                <input type="radio" name="free_notification" value="sms"> SMS
                            </label>
                            <label class="d-flex align-items-center gap-1">
                                <input type="radio" name="free_notification" value="whatsapp"> WhatsApp
                            </label>
                        </div>
                    </div> --}}

                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-primary" id="renewSubmitBtnPos" disabled>
                        <i class="bi bi-check-circle me-1"></i> Renew Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let selectedPlanPos = null;

document.addEventListener('DOMContentLoaded', function() {
    var modalElement = document.getElementById('posRenewPlanModalAllTenantPos');
    
    if (modalElement) {
        modalElement.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            if (!button) return;
            
            // Set data
            document.getElementById('modal_tenant_id_pos').value = button.getAttribute('data-tenant-id') || '';
            document.getElementById('modal_billing_id_pos').value = button.getAttribute('data-billing-id') || '';
            document.getElementById('modal_tenant_type_pos').value = button.getAttribute('data-type-tenant-pos') || 'electronic-pos';
            document.getElementById('modal_retailer_name_pos').value = button.getAttribute('data-retailer-name') || 'N/A';
            document.getElementById('modal_contact_number_pos').value = button.getAttribute('data-contact-number') || 'N/A';
            document.getElementById('modal_shop_name_pos').innerText = button.getAttribute('data-shop-name') || 'Shop';
            
            // Reset
            selectedPlanPos = null;
            document.getElementById('dateInfoBoxPos').classList.remove('show');
            document.getElementById('renewSubmitBtnPos').disabled = true;
            document.getElementById('startDateInputPos').value = ''; // ✅ Reset date input
            
            // Fetch plans
            fetchPosPlansPos(button.getAttribute('data-type-tenant-pos'));
        });
    }

    // ✅ NEW: Listen for date changes and recalculate expiry
    document.getElementById('startDateInputPos').addEventListener('change', function() {
        if (selectedPlanPos) {
            calculateDatesPos();
        }
    });
});

function fetchPosPlansPos(tenantType) {
    // ... (Yeh function same rahega, koi change nahi) ...
    const container = document.getElementById('planCardsContainerPos');
    fetch("{{ route('superadmin.tenant.get-plans-by-type-pos') }}", {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
        body: JSON.stringify({ tenant_type: tenantType })
    })
    .then(res => res.json())
    .then(data => {
        if (data.plans && data.plans.length > 0) {
            renderPosPlansPos(data.plans);
        } else {
            container.innerHTML = '<div class="text-center text-muted py-3">No plans available</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        container.innerHTML = '<div class="text-center text-danger py-3">Error loading plans</div>';
    });
}

// function renderPosPlansPos(plans) {
//     // ... (Yeh function same rahega) ...
//     const container = document.getElementById('planCardsContainerPos');
//     let html = '';
//     plans.forEach(plan => {
//         const hasOffer = plan.offer_price && plan.offer_price < plan.price;
//         html += `
//         <div class="plan-item" 
//              data-id="${plan.id}" data-name="${plan.plan_name}"
//              data-price="${hasOffer ? plan.offer_price : plan.price}"
//              data-validity="${plan.validity_days || 0}" data-extra="${plan.extra_days || 0}"
//              onclick="selectPosPlanPos(this)">
//             <div class="plan-name">${plan.plan_name}</div>
//             <div class="plan-price">
//                 ${hasOffer ? `<span class="old-price">₹${parseInt(plan.price).toLocaleString('en-IN')}</span>` : ''}
//                 ₹${parseInt(hasOffer ? plan.offer_price : plan.price).toLocaleString('en-IN')}
//             </div>
//             <div class="plan-validity"><i class="bi bi-calendar3"></i> ${plan.validity_days} Days ${plan.extra_days > 0 ? ` + ${plan.extra_days} Extra` : ''}</div>
//             <div class="plan-features">
//                 ${plan.sms > 0 ? `<div>📱 ${plan.sms} SMS</div>` : ''}
//                 ${plan.whatsapp > 0 ? `<div>💬 ${plan.whatsapp} WhatsApp</div>` : ''}
//                 ${plan.email > 0 ? `<div>📧 ${plan.email} Emails</div>` : ''}
//             </div>
//         </div>`;
//     });
//     container.innerHTML = html;
// }

function renderPosPlansPos(plans) {
    const container = document.getElementById('planCardsContainerPos');
    let html = '';
    
    plans.forEach(plan => {
        // ✅ FIXED: offer_price ko properly check karein (0 ko bhi valid maanein)
        // Sirf tab hi offer apply hoga jab offer_price ek number ho aur price se kam ho
        const hasOffer = typeof plan.offer_price === 'number' && plan.offer_price < plan.price;
        
        // Display price decide karein
        const displayPrice = hasOffer ? plan.offer_price : plan.price;
        
        html += `
        <div class="plan-item" 
             data-id="${plan.id}" data-name="${plan.plan_name}"
             data-price="${displayPrice}"
             data-validity="${plan.validity_days || 0}" data-extra="${plan.extra_days || 0}"
             onclick="selectPosPlanPos(this)">
            <div class="plan-name">${plan.plan_name}</div>
            <div class="plan-price">
                ${hasOffer ? `<span class="old-price">₹${parseInt(plan.price).toLocaleString('en-IN')}</span>` : ''}
                ₹${parseInt(displayPrice).toLocaleString('en-IN')}
            </div>
            <div class="plan-validity"><i class="bi bi-calendar3"></i> ${plan.validity_days} Days ${plan.extra_days > 0 ? ` + ${plan.extra_days} Extra` : ''}</div>
            <div class="plan-features">
                ${plan.sms > 0 ? `<div>📱 ${plan.sms} SMS</div>` : ''}
                ${plan.whatsapp > 0 ? `<div>💬 ${plan.whatsapp} WhatsApp</div>` : ''}
                ${plan.email > 0 ? `<div>📧 ${plan.email} Emails</div>` : ''}
            </div>
        </div>`;
    });
    
    container.innerHTML = html;
}

function selectPosPlanPos(el) {
    // 1. Remove selected class from all plans
    document.querySelectorAll('.plan-item').forEach(item => item.classList.remove('selected'));
    
    // 2. Add selected class to the clicked plan
    el.classList.add('selected');
    
    // 3. Store new plan data
    selectedPlanPos = {
        id: el.dataset.id,
        name: el.dataset.name,
        price: parseFloat(el.dataset.price),
        validity: parseInt(el.dataset.validity),
        extra: parseInt(el.dataset.extra)
    };
    
    // 4. Update hidden fields
    document.getElementById('selected_plan_id_pos').value = selectedPlanPos.id;
    document.getElementById('selected_total_amount_pos').value = selectedPlanPos.price;
    
    // ✅ 5. FIX: Hamesha Start Date ko "Aaj ki Date" par reset karein jab naya plan select ho
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('startDateInputPos').value = today;
    
    // 6. Recalculate Expiry Date based on new plan and today's date
    calculateDatesPos();
    
    // 7. Show date info box and enable submit button
    document.getElementById('dateInfoBoxPos').classList.add('show');
    document.getElementById('renewSubmitBtnPos').disabled = false;
}

function calculateDatesPos() {
    if (!selectedPlanPos) return;
    
    const startDateInput = document.getElementById('startDateInputPos');
    let startDate = new Date(startDateInput.value);
    
    // Agar invalid date hai, toh aaj ki date use karein
    if (isNaN(startDate.getTime())) {
        startDate = new Date();
        startDateInput.value = startDate.toISOString().split('T')[0];
    }
    
    const totalDays = selectedPlanPos.validity + selectedPlanPos.extra;
    const expiryDate = new Date(startDate);
    expiryDate.setDate(startDate.getDate() + totalDays);
    
    // Format dates for display
    const expiryStr = expiryDate.toLocaleDateString('en-IN', { 
        day: '2-digit', month: 'short', year: 'numeric' 
    });
    
    // Update display
    document.getElementById('expiryDateDisplayPos').textContent = expiryStr;
    document.getElementById('totalDaysDisplayPos').textContent = totalDays + ' Days';
    
    // Update hidden fields for form submission
    document.getElementById('selected_start_date_pos').value = startDate.toISOString().split('T')[0];
    document.getElementById('selected_expiry_date_pos').value = expiryDate.toISOString().split('T')[0];
}

// Form submit validation
document.getElementById('renewPlanFormAllTenantPos').addEventListener('submit', function(e) {
    if (!selectedPlanPos) {
        e.preventDefault();
        alert('Please select a plan');
        return false;
    }
    
    const btn = document.getElementById('renewSubmitBtnPos');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Processing...';
});
</script>