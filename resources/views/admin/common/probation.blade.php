
<!-- ✅ ✅ ✅ CONFIRMATION MODAL (Modern Design) -->
<div id="confirmModal" class="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); backdrop-filter:blur(4px); z-index:9999; justify-content:center; align-items:center; animation:fadeIn 0.2s ease;">
  
  <style>
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .modal-content { animation: slideUp 0.3s ease; }
    .btn-hover:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: all 0.2s ease; }
    .btn-hover:active { transform: translateY(0); }
  </style>

  <div class="modal-content" style="background:#fff; width:95%; max-width:500px; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,0.3); overflow:hidden;">
    
    <!-- ✅ Modal Header with Icon -->
    <div style="background:#f5c400; padding:20px 24px; display:flex; align-items:center; gap:12px;">
      <div style="width:40px; height:40px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:18px;">⚠️</div>
      <div style="flex:1;">
        <h4 style="margin:0; font-size:17px; font-weight:600; color:#fff;">Confirm Employee</h4>
        <p style="margin:2px 0 0; font-size:13px; color:rgba(255,255,255,0.9);">Probation confirmation action</p>
      </div>
      <button onclick="closeConfirmModal()" style="background:none; border:none; color:#fff; font-size:24px; cursor:pointer; padding:4px; border-radius:6px; transition:background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='none'">&times;</button>
    </div>
    
    <!-- ✅ Modal Body -->
    <div style="padding:24px;">
      
      <!-- Employee Info Card -->
      <div style="background:#f8f9fa; border-left:4px solid #f5c400; border-radius:8px; padding:14px 16px; margin-bottom:20px;">
        <p style="margin:0; font-size:14px; color:#333;">
          You are about to confirm probation for: <strong><span id="confirmProbEndDate"></span></strong>
        </p>
        <p style="margin:6px 0 0; font-size:16px; font-weight:600; color:#2d3748;" >
          <!-- Employee name will be inserted here -->
          <span id="confirmEmpName"></span> (<span id="confirmEmpCode"></span>)
        </p>
        
        
      </div>

      <!-- Action Details -->
      <div style="display:grid; gap:12px; margin-bottom:24px;">
        
        <div style="display:flex; align-items:center; gap:10px; padding:10px 14px; background:#eff6ff; border-radius:8px; border:1px solid #bfdbfe;">
          <span style="font-size:18px;">📅</span>
          <span style="font-size:13px; color:#1e40af; font-weight:500;">Confirmation date: <strong>{{ now()->format('d M Y, h:i A') }}</strong></span>
        </div>
        
      </div>
      
      <!-- Divider -->
      <div style="border-top:1px solid #eee; margin:0 -24px 24px;"></div>
      
      <!-- Modal Actions -->
      <div style="display:flex; gap:12px; justify-content:flex-end;">
        <button type="button" onclick="closeConfirmModal()" 
                class="btn-hover"
                style="padding:10px 24px; background:#fff; color:#4b5563; border:2px solid #e5e7eb; border-radius:10px; cursor:pointer; font-size:14px; font-weight:500; min-width:100px;">
          Cancel
        </button>
        <button type="button" id="confirmSubmitBtn" onclick="submitConfirmation()" 
                class="btn-hover"
                style="padding:10px 24px; background:#f5c400; color:#fff; border:none; border-radius:10px; cursor:pointer; font-size:14px; font-weight:600; min-width:140px; display:flex; align-items:center; justify-content:center; gap:8px; box-shadow:0 4px 14px rgba(16, 185, 129, 0.3);">
          <span id="confirmBtnText">Confirm</span>
          <span id="confirmBtnLoader" style="display:none; font-size:16px;">⏳</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Toast Notification -->
<div id="toast" style="position:fixed; top:15px; right:15px; padding:12px 24px; border-radius:8px; color:#fff; display:none; z-index:10000; font-size:14px; font-weight:500; box-shadow:0 4px 12px rgba(0,0,0,0.15);"></div>

<!-- ✅ JavaScript Routes -->
<script>
// ✅ ROUTES - Placeholder ko abhi replace MAT karo, baad me karenge
const ROUTES = {
    confirm: "{{ route('admin.employees.confirm-probation', ':id') }}", 
};

let currentEmpId = null;

// ✅ Open Confirmation Modal
function openConfirmModal(empId,empCode, empName ,probEndDate) {
    currentEmpId = empId;
    document.getElementById('confirmEmpName').innerText = empName;
    document.getElementById('confirmEmpCode').innerText = empCode;
    document.getElementById('confirmProbEndDate').innerText = probEndDate;
    document.getElementById('confirmModal').style.display = 'flex';
}

// ✅ Close Confirmation Modal
function closeConfirmModal() {
    document.getElementById('confirmModal').style.display = 'none';
    currentEmpId = null;
    resetConfirmButton();
}

// ✅ Reset Confirm Button State
function resetConfirmButton() {
    const btn = document.getElementById('confirmSubmitBtn');
    const btnText = document.getElementById('confirmBtnText');
    const btnLoader = document.getElementById('confirmBtnLoader');
    
    btn.disabled = false;
    btnText.style.display = 'inline';
    btnLoader.style.display = 'none';
}

// ✅ Submit Confirmation via AJAX
async function submitConfirmation() {
    if(!currentEmpId) {
        showToast('❌ Employee ID not found');
        return;
    }
    
    const btn = document.getElementById('confirmSubmitBtn');
    const btnText = document.getElementById('confirmBtnText');
    const btnLoader = document.getElementById('confirmBtnLoader');
    
    // Disable button + show loader
    btn.disabled = true;
    btnText.style.display = 'none';
    btnLoader.style.display = 'inline';
    
    try {
        // ✅ Yahan placeholder ko actual ID se replace karo
        const url = ROUTES.confirm.replace(':id', currentEmpId);
        
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                status: 'active',
                // ✅ Agar controller me 'now()' use kar rahe ho toh yeh bhejne ki zarurat nahi
                // But agar bhejna hai toh:
                confirmed_at: new Date().toISOString() // ✅ Full timestamp with time
            })
        });
        
        const result = await res.json();
        
        if(result.success) {
            showToast('✅ Employee confirmed successfully!');
            
            // ✅ Remove row from list with animation
            const row = document.getElementById(`emp-row-${currentEmpId}`);
            if(row) {
                row.style.transition = 'opacity 0.3s, transform 0.3s';
                row.style.opacity = '0';
                row.style.transform = 'translateX(20px)';
                setTimeout(() => row.remove(), 300);
            }
            
            setTimeout(() => {
                closeConfirmModal();
                refreshProbationCount();
            }, 500);
            
        } else {
            showToast('❌ ' + (result.message || 'Confirmation failed'));
            resetConfirmButton();
        }
    } catch(err) {
        showToast('❌ Network error: ' + err.message);
        console.error(err);
        resetConfirmButton();
    }
}

// ✅ Show Toast Notification
function showToast(msg) {
    const t = document.getElementById('toast');
    t.innerText = msg;
    t.style.background = msg.includes('✅') ? '#28a745' : '#dc3545';
    t.style.display = 'block';
    
    setTimeout(() => {
        window.location.reload();
    }, 2000);
}

// ✅ Close modal on outside click
document.getElementById('confirmModal').addEventListener('click', function(e) {
    if(e.target.id === 'confirmModal') closeConfirmModal();
});

// ✅ Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') closeConfirmModal();
});
</script>