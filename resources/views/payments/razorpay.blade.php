{{-- ✅ RAZORPAY MODAL - Always Load HTML, Conditional Auto-Open --}}

{{-- 🔹 Modal HTML (Always present in DOM) --}}
<div id="razorpay-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999; align-items:center; justify-content:center; backdrop-filter:blur(3px);">
    <div style="background:white; padding:25px 30px; border-radius:12px; max-width:480px; width:90%; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.3); animation:modalSlide 0.3s ease;">
        
        {{-- Header --}}
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid #eee;">
            <h3 style="margin:0; color:#1f2937; font-size:18px;">💳 Complete Payment</h3>
            <button onclick="closeRzpModal()" style="background:none; border:none; font-size:24px; cursor:pointer; color:#6b7280;">&times;</button>
        </div>
        
        {{-- Details --}}
        <div style="background:#f8fafc; padding:15px; border-radius:8px; margin-bottom:20px; border:1px solid #e2e8f0;">
            <p style="margin:8px 0; color:#374151;"><strong>📦 Plan:</strong> <span id="rzp-plan-name">Loading...</span></p>
            <p style="margin:8px 0; color:#374151;"><strong>⏱ Duration:</strong> <span id="rzp-duration">-</span></p>
            <p style="margin:8px 0; color:#374151;"><strong>👤 For:</strong> <span id="rzp-plan-for">-</span></p>
            <hr style="border:0; border-top:1px dashed #cbd5e1; margin:12px 0;">
            <p style="margin:8px 0; font-size:20px; font-weight:700; color:#f97316; text-align:center;">
                Pay: ₹<span id="rzp-amount">0.00</span>
            </p>
        </div>
        
        {{-- Messages --}}
        <div id="rzp-message" style="margin:10px 0; min-height:24px;"></div>
        <div id="rzp-loader" style="display:none; text-align:center; margin:15px 0; color:#6b7280;">
            <span style="display:inline-block; animation:spin 1s linear infinite;">⏳</span> Processing...
        </div>
        
        {{-- Buttons --}}
        <button id="rzp-pay-btn"   style="background:#f97316; color:white; padding:14px 20px; border:none; border-radius:8px; font-size:16px; font-weight:600; cursor:pointer; width:100%;">
            🔐 Pay Securely with Razorpay
        </button>
        <button onclick="closeRzpModal()" style="background:#6b7280; color:white; padding:12px 20px; border:none; border-radius:8px; font-size:14px; cursor:pointer; width:100%; margin-top:12px;">
            Cancel
        </button>
    </div>
</div>

<style>
@keyframes modalSlide { from { opacity:0; transform:translateY(-20px); } to { opacity:1; transform:translateY(0); } }
@keyframes spin { to { transform:rotate(360deg); } }
#razorpay-modal button:hover { opacity:0.95; }
#razorpay-modal button:disabled { opacity:0.6; cursor:not-allowed; }
</style>

{{-- ✅ Razorpay Script (Always load) --}}
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

{{-- ✅ JavaScript Functions (Always define, conditional auto-open) --}}
<script>
// ✅ Global: Store modal data
window.razorpayModalData = null;

// ✅ Close Modal Function (Global)
window.closeRzpModal = function() {
    const modal = document.getElementById('razorpay-modal');
    if(modal) {
        modal.style.opacity = '0';
        modal.style.transition = 'opacity 0.2s ease';
        setTimeout(() => {
            modal.style.display = 'none';
            modal.style.opacity = '1';
        }, 200);
    }
};

// ✅ Close on outside click
document.addEventListener('click', function(e) {
    const modal = document.getElementById('razorpay-modal');
    if(modal && e.target === modal) closeRzpModal();
});

// ✅ MAIN FUNCTION: Open Razorpay Modal (Called from buyPlan onclick)
window.openRazorpayModal = function(data) {
    console.log('🪄 openRazorpayModal called with:', data);
    
    // Store globally
    window.razorpayModalData = data;
    
    // Update UI
    document.getElementById('rzp-plan-name').textContent = data.plan_name || 'N/A';
    document.getElementById('rzp-duration').textContent = data.duration ? data.duration.charAt(0).toUpperCase() + data.duration.slice(1) : '';
    document.getElementById('rzp-plan-for').textContent = data.plan_for || 'N/A';
    document.getElementById('rzp-amount').textContent = parseFloat(data.amount).toFixed(2);
    
    // Reset state
    document.getElementById('rzp-message').innerHTML = '';
    document.getElementById('rzp-loader').style.display = 'none';
    const payBtn = document.getElementById('rzp-pay-btn');
    payBtn.disabled = false;
    payBtn.innerHTML = '🔐 Pay Securely with Razorpay';
    payBtn.style.display = 'block';
    
    // Show modal
    const modal = document.getElementById('razorpay-modal');
    modal.style.display = 'flex';
    setTimeout(() => modal.style.opacity = '1', 10);
    
    // Attach pay handler (remove old first)
    payBtn.onclick = null;
    payBtn.addEventListener('click', function handlePay(e) {
        e.preventDefault();
        closeRzpModal();
        processRazorpayPayment(window.razorpayModalData);
    }, { once: true });
};

// ✅ Process Payment via AJAX
async function processRazorpayPayment(data) {
    const btn = document.getElementById('rzp-pay-btn');
    const loader = document.getElementById('rzp-loader');
    const message = document.getElementById('rzp-message');
    
    btn.disabled = true;
    btn.innerHTML = '⏳ Creating Order...';
    loader.style.display = 'block';
    message.innerHTML = '';

    try {
        // Step 1: Create Order (if order_id not already present)
        let orderId = data.order_id;
        let amount = data.amount_paise || Math.round(data.amount * 100);
        
        if(!orderId) {
            const orderRes = await fetch(data.create_order_url || "{{ route('admin.payments.create.order') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ billing_id: data.billing_id })
            });
            const orderData = await orderRes.json();
            if(!orderData.success) throw new Error(orderData.message);
            orderId = orderData.order_id;
            amount = orderData.amount;
        }

        // Step 2: Open Razorpay
        const options = {
            "key": data.key || "{{ env('RAZORPAY_KEY') }}",
            "amount": amount,
            "currency": "INR",
            "name": "{{ config('app.name', 'Your App') }}",
            "description": "Buy: " + (data.plan_name || 'Plan'),
            "order_id": orderId,
            "handler": async function(response) {
                try {
                    // Step 3: Verify
                    const verifyRes = await fetch(data.verify_url || "{{ route('admin.payments.verify') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature,
                            billing_id: data.billing_id
                        })
                    });
                    const verifyData = await verifyRes.json();
                    
                    if(verifyData.success) {
                        message.innerHTML = '<div style="color:#f97316;">✅ Payment successful!</div>';
                        btn.style.display = 'none';
                        
                        // Clear session if URL provided
                        if(data.clear_session_url) {
                            await fetch(data.clear_session_url, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });
                        }
                        
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        throw new Error(verifyData.message);
                    }
                } catch(err) {
                    message.innerHTML = '<div style="color:#dc2626;">❌ ' + err.message + '</div>';
                    btn.disabled = false;
                    btn.innerHTML = '🔐 Pay Securely with Razorpay';
                    loader.style.display = 'none';
                }
            },
            "prefill": {
                "name": "{{ Auth::user()->name ?? '' }}",
                "email": "{{ Auth::user()->email ?? '' }}",
                "contact": data.contact || "{{ Auth::user()->tenant->phone ?? '' }}"
            },
            "notes": data.notes || {},
            "theme": { "color": "#f97316" },
            "modal": {
                "ondismiss": function() {
                    btn.disabled = false;
                    btn.innerHTML = '🔐 Pay Securely with Razorpay';
                    loader.style.display = 'none';
                }
            }
        };
        
        const rzp = new Razorpay(options);
        rzp.open();

    } catch(error) {
        console.error('💥 Payment Error:', error);
        message.innerHTML = '<div style="color:#dc2626;">❌ ' + error.message + '</div>';
        btn.disabled = false;
        btn.innerHTML = '🔐 Pay Securely with Razorpay';
        loader.style.display = 'none';
    }
}

// ✅ Auto-Open Modal on Page Load (Only if session has razorpay_ready)
document.addEventListener('DOMContentLoaded', function() {
    @if(session('razorpay_ready') && session('razorpay_billing_id'))
        console.log('🔄 Auto-opening modal from session...');
        
        const sessionData = {
            billing_id: {{ session('razorpay_billing_id') }},
            plan_name: "{{ session('razorpay_notes.plan_name') ?? '' }}",
            duration: "{{ session('razorpay_notes.plan_duration') ?? '' }}",
            plan_for: "{{ session('razorpay_notes.plan_for') ?? '' }}",
            amount: {{ session('razorpay_amount') }},
            amount_paise: {{ (int)(session('razorpay_amount') * 100) }},
            key: "{{ session('razorpay_key') }}",
            contact: "{{ session('razorpay_notes.contact') ?? '' }}",
            notes: {!! json_encode(session('razorpay_notes', [])) !!},
            create_order_url: "{{ route('admin.payments.create.order') }}",
            verify_url: "{{ route('admin.payments.verify') }}",
            clear_session_url: "{{ route('admin.payments.clear.session') }}"
        };
        
        // Small delay for smooth UX
        setTimeout(() => {
            if(typeof openRazorpayModal === 'function') {
                openRazorpayModal(sessionData);
            }
        }, 300);
    @endif
});
</script>