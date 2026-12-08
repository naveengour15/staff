<style>
    .website_pricing {
        color: #000;
    }

    .plan {
        padding: 35px 0px;
    }

    .website_pricing .billing-toggle {
        text-align: center;
        margin-bottom: 20px;
        font-size: 21px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .website_pricing .switch {
        display: inline-block;
        width: 50px;
        height: 24px;
        margin: 0 10px;
        background: #ddd;
        border-radius: 20px;
        position: relative;
        cursor: pointer;
    }

    .website_pricing .switch::after {
        content: '';
        width: 20px;
        height: 20px;
        background: #fff;
        border-radius: 50%;
        position: absolute;
        top: 2px;
        left: 2px;
        transition: 0.3s;
    }

    .website_pricing input[type="checkbox"]:checked+.switch::after {
        transform: translateX(26px);
    }

    .website_pricing input[type="checkbox"]:checked+.switch {
        background: #000000;
    }

    .website_pricing table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .website_pricing th,
    .website_pricing td {
        border: 1px solid #eee;
        padding: 15px;
    }

    .website_pricing td:first-child {
        text-align: left;
        padding-left: 30px;
        font-weight: bold;
    }

    .website_pricing th {
        background: #f4f6f8;
    }

    .website_pricing .plan h3 {
        margin: 0;
        font-size: 20px;
    }

    .website_pricing .price {
        font-size: 22px;
        font-weight: bold;
        margin: 10px 0;
        color:var(--k);
        display: flex;
        align-items: baseline;
        justify-content: center;
        flex-wrap: wrap;
    }

    .website_pricing .price p {
        width: 100%;
    }

    .my_lable {
        background: #dcdcdc;
        font-size: 13px;
        padding: 5px 15px;
        border-radius: 20px;
        color: #000;
        margin-top: 10px;
        display: inline-block;
        font-weight: 600;
    }

    .website_pricing .price del {
        color: #888;
        font-size: 16px;
        margin: 0 7px;
    }

    .website_pricing .desc {
        font-size: 14px;
        color: #666;
        margin-bottom: 15px;
    }

    .website_pricing a {
        background: var(--w);
        color: var(--k);
        border: 2px solid var(--k);
        padding: 10px 18px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
        text-decoration: none;
        margin: 10px 0px;
        display: flex;
        justify-content: center;
    }

    .website_pricing a:hover {
        background:var(--k);
        color: var(--w);
    }

    .website_pricing .popular {
        border-radius: 10px;
        background: #fffaf5;
        padding: 50px 0;
    }

    .website_pricing .popular a:hover{
         background-color: var(--y);
         color: var(--k);
    }

    .website_pricing .mobile-plans {
        display: none;
    }

    .website_pricing .mobile-card {
        background: #ececec;
        margin-bottom: 20px;
        padding: 20px;
        border-radius: 10px;
    }

    .website_pricing .mobile-card h3 {
        margin: 0;
        font-size: 22px;
    }

    .website_pricing .mobile-card .price {
        font-size: 20px;
        font-weight: bold;
        color:var(--k);
        margin: 10px 0;
    }

    .website_pricing .mobile-card ul {
        list-style: none;
        padding: 0;
        margin: 15px 0;
    }

    .website_pricing .mobile-card ul li {
        margin: 8px 0;
        font-size: 14px;
        padding-left: 20px;
        position: relative;
    }

    .get-started-btn.disabled {
        pointer-events: none;
        opacity: 0.5;
        cursor: not-allowed;
    }

    .pricing-section {
        margin: auto;
        text-align: center;
        padding: 40px 0 !important;
    }

    .pricing-section h1 {
        font-size: 36px;
        margin-bottom: 20px;
    }

    .billing-toggle {
        display: inline-flex;
        background: #eaeaea;
        border-radius: 8px;
        padding: 5px;
        margin-bottom: 40px;
    }

    .billing-toggle button {
        padding: 10px 18px;
        border: none;
        background: transparent;
        cursor: pointer;
        font-weight: 600;
        border-radius: 6px;
    }

    .billing-toggle .active {
        background: #111;
        color: #fff;
    }

    .pricing-section .pricing-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .pricing-section .card {
        background: #fff;
        border-radius: 14px;
        padding: 30px;
        text-align: left;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        position: relative;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .pricing-section .card h3 {
        font-size: 20px;
        margin-bottom: 10px;
        text-align: center;
        color: #000;
    }

    .pricing-section .price {
        font-size: 36px;
        font-weight: 700;
        color: var(--k);
    }

    .pricing-section .price span {
        font-size: 14px;
        font-weight: 400;
        color: #666;
    }

    .pricing-section .price .price-value{
        color: var(--k) !important;
    }

    .pricing-section .desc {
        margin: 10px 0 25px;
        color: #555;
    }k

    .pricing-section .btn {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        background: var(--w);
        border: 2px solid var(--border);
        justify-content: center;
        border-color: var(--k);
        color: var(--k)
        margin-bottom: 10px;
    }

    .pricing-section .btn-primary {
        background: #111;
        color: #fff;
    }

    .pricing-section .btn-outline {
        background: transparent;
        border: 1px solid #ccc;
        color: #000;
    }

    .pricing-section .features {
        margin-top: 25px;
    }

    .pricing-section .features h4 {
        font-size: 14px;
        margin-bottom: 15px;
        color: #888;
    }

    .pricing-section .features ul {
        list-style: none;
        padding: 0;
    }

    .pricing-section .features li {
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        font-size: 14px;
        color: #000;
    }

    .pricing-section .features li::before {
        content: "✔";
        color: #2ecc71;
        margin-right: 10px;
        font-weight: bold;
    }

    .pricing-section .card.popular {
        background: var(--w);
        color: var(--k);
        transform: scale(1.05);
    }

    .pricing-section .card.popular h3 {
        color: #fff !important;
    }

    .pricing-section .card.popular .price {
        color: #fff !important;
    }

    .pricing-section .card.popular .price span {
        color: var(--w) !important;
    }

    .pricing-section .card.popular .features h4 {
        color: #cbd5e1;
    }

    .pricing-section .card.popular .features li {
        color: #fff !important;
    }

    .pricing-section .popular-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        background: var(--y);
        color: #000;
        font-size: 12px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 8px;
    }

    .pricing-section .card.popular .btn-primary {
        background: var(--w) !important;
        color: var(--k) !important;
    }

    .pricing-section .card.popular .btn-outline {
        border-color: #555;
        color: #fff;
    }

    .pricing-section .pricing-cards .btn-primary:active {
        background-color: var(--y);
    }

    .plan_duaration {
        accent-color: var(--y);
    }

    .free_notification {
        accent-color: var(--y);
    }

    .pricingsele {
        display: flex;
        justify-content: center;
        gap: 10px;
        background: var(--w);
        border: 1px solid var(--border);
        padding: 10px;
        max-width: 370px;
        border-radius: 8px;
        margin: 0 auto 20px auto;
        font-weight: bold;
    }

    .pricingsele > div {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .pricingsele input[type="radio"] {
        height: 16px;
        width: 16px;
    }

    .pricingselesms {
        display: flex;
        justify-content: center;
        gap: 10px;
        padding: 10px;
        max-width: 334px;
        border-radius: 8px;
        background: var(--w);
        border: 1px solid var(--border);
        margin: 0 auto 70px auto;
        font-weight: bold;
    }

    .pricingselesms > div {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .pricingselesms input[type="radio"] {
        height: 16px;
        width: 16px;
    }

    .price-btn-box{
        border: 1px solid transparent;
        background-color: var(--k);
        color: var(--w);
        padding: 6px 12px;
        border-radius: 8px;
    }

    .price-btn-box span{
        font-size: 14px;
    }

    .price .price-value{
        font-size: 40px !important;
        font-weight: bold !important;
        margin-left: 5px;
    }

    .price > span + span {
        font-size: 16px !important;
        margin-left: 0;
        text-transform: capitalize;
    }

    .notification-info {
        background: #f0f0f0;
        padding: 10px;
        border-radius: 8px;
        margin-top: 15px;
        font-size: 13px;
        color: #000;
    }

    .pricing-section .card.popular .notification-info {
        background: rgba(255,255,255,0.1);
        color: #fff;
    }

    @media(max-width:1199px){
        .price .price-value {
            font-size: 30px !important;
        }
        .pricing-section .price {
            font-size: 26px;
        }
        .pricing-section .popular-badge {
            top: 10px;
        }
    }

     @media(max-width:991px){
        .pricing-section .pricing-cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 768px) {
        .website_pricing table {
            display: none;
        }

        .website_pricing .mobile-plans {
            display: block;
        }
        .mobilevuw .innerboxmobilevuw {
            padding: 15px;
        }
        .mobilevuw {
            margin-bottom: 15px;
        }
    }

    @media(max-width:575px) {
        .pricingsele input[type="radio"] {
            height: 15px;
            width: 15px;
        }
        .pricingsele {
            max-width: 375px;
            font-size: 16px;
            gap: 10px;
            padding: 10px;
        }
        .pricingselesms input[type="radio"] {
            height: 15px;
            width: 15px;
        }
        .pricingselesms > div {
            font-size: 14px;
        }
        .pricingselesms {
            gap: 10px;
        }
        .features ul {
            padding-left: 0;
        }
        .pricing-section .pricing-cards {
            grid-template-columns: repeat(1, 1fr);
        }
    }
</style>

<div class="billing-section website_pricing">
<section class="pricing-section">

    <div class="pricingsele">
        <div class="price-btn-box">  
            <input type="radio" class="plan_duaration" name="plan_duaration" checked value="monthly"> <span>Monthly</span>
        </div>
         <div class="price-btn-box">  
            <input type="radio" class="plan_duaration" name="plan_duaration" value="quarterly"> <span>Quarterly</span>
        </div>
         <div class="price-btn-box">  
            <input type="radio" class="plan_duaration" name="plan_duaration" value="annually"> <span>Annually</span>
        </div>
    </div>
    
    <div class="pricingselesms">
         <div class="price-btn-box">   
            <input type="radio" class="free_notification" name="free_notification" checked value="email"> <span> Email</span>
        </div>
         <div class="price-btn-box">  
            <input type="radio" class="free_notification" name="free_notification" value="sms"> <span> SMS</span>
        </div>
         <div class="price-btn-box">  
            <input type="radio" class="free_notification" name="free_notification" value="whatsapp"> <span> What'sapp</span>
        </div>
    </div>

    <div class="pricing-cards">
        @php
            // Prepare notification limits for JS
            $limits = [];
            $popularPlanIndex = 1; // Second plan (index 1) will be popular
            
            foreach($plans as $index => $p) {
                $limits[$index] = [
                    'email' => (int)$p->email,
                    'sms' => (int)$p->sms,
                    'whatsapp' => (int)$p->whatsapp
                ];
            }
            
            // Get active billing duration if exists
            $activeDuration = $activeBilling ? $activeBilling->plan_duration : null;
        @endphp

        @foreach ($plans as $index => $plan)
        @php
            // Dynamic button name based on index
            $btnName = 'planBtn_' . $index;
            
            // Check if this is the popular plan (second plan by default)
            $isPopular = ($index === $popularPlanIndex);
            
            // Determine initial display price (Monthly by default)
            $initialOffer = $plan->monthly_offer_price;
            $initialRegular = $plan->monthly_plan_price;
            $displayPrice = ($initialOffer > 0 && $initialOffer < $initialRegular) ? $initialOffer : $initialRegular;
            
            // Parse plan_services (supports JSON string or Array)
            $services = null;
            if (!empty($plan->plan_services)) {
                $services = is_string($plan->plan_services) ? json_decode($plan->plan_services, true) : $plan->plan_services;
            }
            
            // Check if this plan is active
            $isActivePlan = ($activePlanId == $plan->id);
        @endphp
            <div class="card {{ $isPopular ? 'popular' : '' }}" data-plan-index="{{ $index }}" data-plan-id="{{ $plan->id }}">

                @if($isPopular)
                    <div class="popular-badge">Popular</div>
                @endif

                <h3>{{ $plan->plan_name }}</h3>

                {{-- Dynamic Price Container --}}
                <div class="price" 
                     data-plan-index="{{ $index }}"
                     data-monthly-offer="{{ $plan->monthly_offer_price }}" 
                     data-monthly-regular="{{ $plan->monthly_plan_price }}"
                     data-quarterly-offer="{{ $plan->quarterly_offer_price }}" 
                     data-quarterly-regular="{{ $plan->quarterly_plan_price }}"
                     data-annually-offer="{{ $plan->annually_offer_price }}" 
                     data-annually-regular="{{ $plan->annually_plan_price }}">
                    
                    ₹ 
                    <span class="price-value">{{ number_format($displayPrice, 0) }}</span>
                    <span class="price-duration">/Monthly</span>
                </div>

                {{-- CTA Button --}}
                @if ($isActivePlan)
                    @if($activeDuration == 'monthly' || $activeDuration == 'quarterly' || $activeDuration == 'annually')
                        <button class="btn btn-outline" disabled style="color: #009688; opacity: 1; background: #00968812; border-color: #009688;">
                            Active Plan ({{ ucfirst($activeDuration) }})
                        </button>
                    @else
                        <button class="btn btn-outline" disabled style="color: #009688; opacity: 1; background: #00968812; border-color: #009688;">
                            Active Plan
                        </button>
                    @endif
                @else
                   <a href="#"
                       class="btn"
                       id="{{ $btnName }}" 
                       onclick="buyPlanDynamic({{ $plan->id }}); return false;">
                        Get started
                    </a> 
                @endif

                {{-- FEATURES --}}
                <div class="features">
                    <h4>FEATURES</h4>

                    @if(is_array($services) && count($services) > 0)
                        {{-- Dynamic Features from Database --}}
                        <ul>
                            @foreach($services as $service)
                                <li>{{ $service }}</li>
                            @endforeach
                        </ul>
                    @else
                        {{-- Default features if no services in DB --}}
                        <ul>
                            <li>Website Development</li>
                            <li>Basic SEO Setup</li>
                            <li>Mobile Responsive</li>
                        </ul>
                    @endif
                    
                    {{-- Dynamic Notification Info --}}
                    <div class="notification-info">
                        <b>You got <span class="notification-count" data-plan-index="{{ $index }}">{{ $plan->email }}</span> Free notification, select notification type?</b>
                    </div>
                </div>

            </div>
        @endforeach

    </div>
</section>

</div>
@include('payments.razorpay')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
// ✅ Dynamic Plan Limits for JS (Fetched from DB)
const planNotificationLimits = @json($limits);
const activePlanId = {{ $activePlanId ?? 'null' }};
const activeDuration = @json($activeDuration);

// ✅ Wrapper for buyPlan to pass dynamic duration
function buyPlanDynamic(planId) {
    const duration = document.querySelector('input[name="plan_duaration"]:checked').value;
    const notification = document.querySelector('input[name="free_notification"]:checked').value;
    if (typeof buyPlan === 'function') {
        buyPlan(planId, duration ,notification);
    } else {
        console.error('buyPlan function not found.');
    }
}

// ✅ Dynamic Price & Notification Count Updater
document.addEventListener('DOMContentLoaded', function() {
    const durationRadios = document.querySelectorAll('input[name="plan_duaration"]');
    const notificationRadios = document.querySelectorAll('input[name="free_notification"]');
    const priceCards = document.querySelectorAll('.price');
    const notificationCounts = document.querySelectorAll('.notification-count');

    function updatePrices() {
        const selectedDuration = document.querySelector('input[name="plan_duaration"]:checked').value;
        
        priceCards.forEach(card => {
            const offerPrice = parseFloat(card.getAttribute(`data-${selectedDuration}-offer`)) || 0;
            const regularPrice = parseFloat(card.getAttribute(`data-${selectedDuration}-regular`)) || 0;
            
            const priceValueEl = card.querySelector('.price-value');
            const priceDurationEl = card.querySelector('.price-duration');
            
            const priceToDisplay = (offerPrice > 0 && offerPrice < regularPrice) ? offerPrice : regularPrice;
            
            if(priceValueEl) {
                priceValueEl.innerText = Number(priceToDisplay).toLocaleString('en-IN', {maximumFractionDigits: 0});
            }
            
            if(priceDurationEl) {
                let durationText = '/Monthly';
                if(selectedDuration === 'quarterly') durationText = '/Quarterly';
                if(selectedDuration === 'annually') durationText = '/Annually';
                priceDurationEl.innerText = durationText;
            }
        });
    }

    function updateNotificationCounts() {
        const selectedType = document.querySelector('input[name="free_notification"]:checked').value;
        
        notificationCounts.forEach(countEl => {
            const planIndex = parseInt(countEl.getAttribute('data-plan-index'));
            
            if(planNotificationLimits && planNotificationLimits[planIndex]) {
                const count = planNotificationLimits[planIndex][selectedType] || 0;
                countEl.innerText = count;
            }
        });
    }

    durationRadios.forEach(radio => {
        radio.addEventListener('change', updatePrices);
    });

    notificationRadios.forEach(radio => {
        radio.addEventListener('change', updateNotificationCounts);
    });

    // Initial update on page load
    updatePrices();
    updateNotificationCounts();
});
</script>

<script>
// ✅ FIXED: CSRF Token Handling (Original Razorpay Script - Unchanged)
async function buyPlan(planId, duration,notification, csrfToken) {
    
    const btn = event?.target;
    const originalText = btn?.innerHTML || 'Buy Plan';
    
    if(btn) { btn.disabled = true; btn.innerHTML = '⏳ Processing...'; }
    
    try {
        const token = csrfToken 
            ?? document.querySelector('meta[name="csrf-token"]')?.content 
            ?? document.querySelector('input[name="_token"]')?.value
            ?? '{{ csrf_token() }}';
        
        console.log('🔐 CSRF Token:', token ? token.substring(0,20)+'...' : 'NOT FOUND');
        
        const response = await fetch("{{ route('admin.billing_plans.payments') }}", {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ plan_id: planId, duration: duration , notification: notification })
        });
        
        if(response.status === 419) {
            throw new Error('CSRF token expired. Please refresh the page.');
        }
        
        const result = await response.json();
        
        
        if(btn) { btn.disabled = false; btn.innerHTML = originalText; }
        
        if(result?.success && result?.data) {
            
            if(typeof openRazorpayModal === 'function') {
                openRazorpayModal(result.data);
            } else {
                alert('⚠️ Modal not loaded. Refresh page.');
            }
        } else {
            if (result.plan == 'free') {
                  Swal.fire({
                        icon: 'success',
                        title: 'Plan Purchased',
                        text: result.message || 'Free plan activated successfully.',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = result.redirect;
                    });
            }else{
               alert('❌ ' + (result?.message || 'Something went wrong'));
            }
        }
        
    } catch (error) {
        console.error('💥 Error:', error);
        if(btn) { btn.disabled = false; btn.innerHTML = originalText; }
        
        if(error.message.includes('CSRF')) {
            alert('🔄 Session expired. Page will refresh...');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            alert('❌ ' + error.message);
        }
    }
}
</script>

<script>
// Original Pagination Script (Unchanged)
var billPageSize = 5;
var billCurrentPage = 1;

function initBillingPagination() {
    var $table = $('#billing-table');
    if (!$table.length) return;

    var $rows = $table.find('tbody tr');

    if (!$rows.length) {
        $('#billing-pagination').hide();
        return;
    }

    function render() {
        var totalRows = $rows.length;
        var totalPages = Math.max(1, Math.ceil(totalRows / billPageSize));

        billCurrentPage = Math.min(Math.max(billCurrentPage, 1), totalPages);

        var start = (billCurrentPage - 1) * billPageSize;
        var end = start + billPageSize;

        $rows.hide();
        $rows.slice(start, end).show();

        if (totalRows > billPageSize) {
            $('#billing-pagination').css('display', 'flex');
        } else {
            $('#billing-pagination').hide();
        }

        $('#bill-prev').prop('disabled', billCurrentPage <= 1);
        $('#bill-next').prop('disabled', billCurrentPage >= totalPages);

        $('#bill-page-info').text(
            'Page ' + billCurrentPage + ' of ' + totalPages + ' (' + totalRows + ' records)'
        );
    }

    $(document).off('click.billPrev').on('click.billPrev', '#bill-prev', function () {
        if (billCurrentPage > 1) {
            billCurrentPage--;
            render();
        }
    });

    $(document).off('click.billNext').on('click.billNext', '#bill-next', function () {
        billCurrentPage++;
        render();
    });

    render();
}

initBillingPagination();
</script>