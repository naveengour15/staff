<!-- Footer – only common utilities -->
<div id="toast"></div>

<script>
// Toast utility (used across the app)
let toastTimeout;
function T(msg){
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => el.classList.remove('show'), 3000);
}

// Simple navigation helper (shared by all pages)
function nav(view, el){
    document.querySelectorAll('.view').forEach(v=> v.style.display='block');
    const target = document.getElementById('view-'+view);
    if(target) target.style.display='block';
    document.querySelectorAll('.sbi').forEach(b=> b.classList.remove('on'));
    if(el) el.classList.add('on');
    const titles = {
        dashboard:'EMI Recovery Dashboard',
        customers:'Customers',
        device:'Device Detail',
        whatsapp:'WhatsApp Manager',
        log:'Recovery Log'
    };
    const topTitle = document.getElementById('topbar-title');
    if(topTitle) topTitle.textContent = titles[view] || view;
}

// Modal utilities
function openPayModal(id){
    // For demo, just set a placeholder name based on id (could be fetched dynamically)
    const nameMap = {1:'Ravi Kumar',2:'Priya Sharma',3:'Mohan Das',4:'Anita Verma',5:'Suresh Patel',6:'Rajan Mehta',7:'Kavita Joshi',8:'Deepak Singh',9:'Suman Yadav',10:'Ram Prasad',11:'Laxmi Bai',12:'Vijay Kumar'};
    const modal = document.getElementById('m-pay-update');
    if(modal){
        modal.classList.remove('hidden');
        // Update header info if needed (example placeholder)
        const titleDiv = modal.querySelector('.modal-title');
        if(titleDiv) titleDiv.textContent = 'Record Payment for ' + (nameMap[id] || 'Customer');
        // Set hidden id if needed
        document.getElementById('pay-customer-id')?.setAttribute('value', id);
    }
}
function closeModal(id){
    const el = document.getElementById(id);
    if(el) el.classList.add('hidden');
}
function setPT(mode){
    document.getElementById('pt-full').classList.toggle('on', mode==='full');
    document.getElementById('pt-partial').classList.toggle('on', mode==='partial');
}
function setPM(mode){
    document.getElementById('pm-upi').classList.toggle('on', mode==='upi');
    document.getElementById('pm-cash').classList.toggle('on', mode==='cash');
    document.getElementById('pm-bank').classList.toggle('on', mode==='bank');
}
function recordPayment(){
    const id = document.getElementById('pay-customer-id')?.value;
    const amt = document.getElementById('pay-amount')?.value;
    const date = document.getElementById('pay-date')?.value;
    T(`Payment recorded for ${id}: ₹${amt} on ${date}`);
    closeModal('m-pay-update');
}
// WhatsApp quick send
function sendWAQuick(id){
    T(`WhatsApp quick send for customer ${id}`);
}
</script>
