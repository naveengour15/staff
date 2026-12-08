<script>
// ════════════════════════════════════════════════
// DATA LAYER
// ════════════════════════════════════════════════
const DB_KEY = 'stt_data_v3';

// Generates a small offline placeholder photo (no internet dependency) as a data URI
function genPlaceholderImg(label, bg, fg){
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="300" height="220"><rect width="300" height="220" fill="${bg}"/><text x="150" y="105" font-family="DM Sans, Arial" font-size="17" font-weight="700" fill="${fg}" text-anchor="middle">${label}</text><text x="150" y="128" font-family="DM Sans, Arial" font-size="11" fill="${fg}" text-anchor="middle" opacity="0.7">Sample photo</text></svg>`;
  return 'data:image/svg+xml;utf8,' + encodeURIComponent(svg);
}

function seedData(){
  return {
    serviceCenters: [
      {id:'SC001', name:'Bhopal Care Point', owner:'Rajesh Sharma', mobile:'9876500001', email:'bhopal@service.com', address:'Shop 12, MP Nagar Zone 2, Bhopal', city:'Bhopal', password:'sc123', status:'active', createdOn:'2026-01-10'},
      {id:'SC002', name:'Indore Service Hub', owner:'Amit Verma', mobile:'9876500002', email:'indore@service.com', address:'56 Vijay Nagar Square, Indore', city:'Indore', password:'sc123', status:'active', createdOn:'2026-02-05'},
      {id:'SC003', name:'Jabalpur Tech Fix', owner:'Sunil Patel', mobile:'9876500003', email:'jabalpur@service.com', address:'22 Napier Town, Jabalpur', city:'Jabalpur', password:'sc123', status:'active', createdOn:'2026-03-01'},
    ],
    engineers: [
      {id:'ENG001', scId:'SC001', name:'Vikram Singh', mobile:'9876511001', email:'vikram@bhopal.com', spec:'Electronics', password:'eng123', status:'active'},
      {id:'ENG002', scId:'SC001', name:'Rahul Yadav', mobile:'9876511002', email:'rahul@bhopal.com', spec:'Mechanical', password:'eng123', status:'active'},
      {id:'ENG003', scId:'SC002', name:'Deepak Chouhan', mobile:'9876511003', email:'deepak@indore.com', spec:'Electronics', password:'eng123', status:'active'},
      {id:'ENG004', scId:'SC003', name:'Manish Tiwari', mobile:'9876511004', email:'manish@jabalpur.com', spec:'Electrical', password:'eng123', status:'active'},
    ],
    tickets: [
      mkTicket('TKT0001','SN20260011','Prakash Malviya','9898000011','14 Shastri Nagar, Bhopal','AC not cooling properly, making noise.',
        'SC001','ENG001','in_progress',[
          {stage:'New', note:'Ticket created by Admin', by:'Admin'},
          {stage:'Assigned to Service Center', note:'Assigned to Bhopal Care Point', by:'Admin'},
          {stage:'Assigned to Engineer', note:'Assigned to Vikram Singh', by:'Bhopal Care Point'},
          {stage:'In Progress', note:'Engineer visited site, diagnosing compressor issue', by:'Vikram Singh'},
        ], null, 'urgent', genPlaceholderImg('Bill Receipt','#FFF3A0','#5a4a00')),
      mkTicket('TKT0002','SN20260022','Neha Joshi','9898000022','8 Saket Nagar, Bhopal','Washing machine not draining water.',
        'SC001','ENG002','part_pending',[
          {stage:'New', note:'Ticket created by Admin', by:'Admin'},
          {stage:'Assigned to Service Center', note:'Assigned to Bhopal Care Point', by:'Admin'},
          {stage:'Assigned to Engineer', note:'Assigned to Rahul Yadav', by:'Bhopal Care Point'},
          {stage:'In Progress', note:'Drain pump found faulty', by:'Rahul Yadav'},
          {stage:'Part Approval Pending', note:'Drain pump replacement requested — under warranty', by:'Rahul Yadav'},
        ], {needed:true,name:'Drain Pump Motor',photo:genPlaceholderImg('Drain Pump','#EBF0FF','#2B5CE6'),details:'Drain pump burnt, needs replacement',warranty:'yes',companyStatus:'pending',companyNote:'',companyDecisionOn:'',requestedOn:'2026-07-08',requestedBy:'Rahul Yadav',replacedOn:'',replacementNote:'',oldPartTracking:[]}, 'normal', genPlaceholderImg('Bill Receipt','#FFF3A0','#5a4a00')),
      mkTicket('TKT0003','SN20260033','Sanjay Rathore','9898000033','21 Vijay Nagar, Indore','Refrigerator compressor making loud sound, part replaced under warranty, old part return in progress.',
        'SC002','ENG003','part_replaced',[
          {stage:'New', note:'Ticket created by Admin', by:'Admin'},
          {stage:'Assigned to Service Center', note:'Assigned to Indore Service Hub', by:'Admin'},
          {stage:'Assigned to Engineer', note:'Assigned to Deepak Chouhan', by:'Indore Service Hub'},
          {stage:'In Progress', note:'Compressor found faulty on inspection', by:'Deepak Chouhan'},
          {stage:'Part Approval Pending', note:'Compressor replacement requested — under warranty', by:'Deepak Chouhan'},
          {stage:'Part Approved', note:'Warranty verified, approved for replacement', by:'Admin'},
          {stage:'Part Replaced', note:'Compressor replaced successfully on-site', by:'Deepak Chouhan'},
        ], {needed:true,name:'Compressor Unit',photo:genPlaceholderImg('Compressor','#F0E9FF','#7A3FE0'),details:'Compressor seized, replaced with new unit',warranty:'yes',companyStatus:'approved',companyNote:'Warranty valid till 2027, approved',companyDecisionOn:'2026-07-05',requestedOn:'2026-07-03',requestedBy:'Deepak Chouhan',replacedOn:'2026-07-06',replacementNote:'Old compressor removed and new unit fitted & tested',oldPartTracking:[
          {stage:'Collected by Engineer', date:'2026-07-06', note:'Old compressor collected from customer site'},
          {stage:'Reached Service Center', date:'2026-07-07', note:'Deposited at Indore Service Hub store'},
        ]}, 'urgent', genPlaceholderImg('Bill Receipt','#FFF3A0','#5a4a00')),
      mkTicket('TKT0004','SN20260044','Meena Agarwal','9898000044','5 Napier Town, Jabalpur','TV display flickering intermittently.',
        'SC003',null,'sc_assigned',[
          {stage:'New', note:'Ticket created by Admin', by:'Admin'},
          {stage:'Assigned to Service Center', note:'Assigned to Jabalpur Tech Fix', by:'Admin'},
        ], null, 'normal', genPlaceholderImg('Bill Receipt','#FFF3A0','#5a4a00')),
      mkTicket('TKT0005','SN20260055','Arvind Kumar','9898000055','30 Kolar Road, Bhopal','Microwave not heating food.',
        null,null,'new',[
          {stage:'New', note:'Ticket created by Admin — awaiting service center assignment', by:'Admin'},
        ], null, 'normal', null),
      mkTicket('TKT0006','SN20260066','Ritu Sharma','9898000066','12 New Market, Bhopal','Mixer grinder motor stopped working. Resolved, no part required.',
        'SC001','ENG001','closed',[
          {stage:'New', note:'Ticket created by Admin', by:'Admin'},
          {stage:'Assigned to Service Center', note:'Assigned to Bhopal Care Point', by:'Admin'},
          {stage:'Assigned to Engineer', note:'Assigned to Vikram Singh', by:'Bhopal Care Point'},
          {stage:'In Progress', note:'Checked motor wiring', by:'Vikram Singh'},
          {stage:'Closed', note:'Loose wiring fixed, no part replacement needed. Customer confirmed working.', by:'Vikram Singh'},
        ], null, 'normal', genPlaceholderImg('Bill Receipt','#FFF3A0','#5a4a00')),
    ],
    categories: [
      {id:'CAT001', name:'Air Conditioner'},
      {id:'CAT002', name:'Refrigerator'},
      {id:'CAT003', name:'Washing Machine'},
    ],
    subcategories: [
      {id:'SUB001', categoryId:'CAT001', name:'Split AC'},
      {id:'SUB002', categoryId:'CAT001', name:'Window AC'},
      {id:'SUB003', categoryId:'CAT002', name:'Double Door'},
      {id:'SUB004', categoryId:'CAT003', name:'Front Load'},
    ],
    catalog: [
      {id:'PRD001', code:'VS-AC-15T', name:'Voltas 1.5T Split AC', categoryId:'CAT001', subCategoryId:'SUB001', modelNo:'VS15-2026', photo:genPlaceholderImg('Split AC','#EBF0FF','#2B5CE6'), parts:[
        {id:'PT001', name:'Compressor', partNo:'CMP-VS15-A', manufacturer:'Voltas', photo:genPlaceholderImg('Compressor','#F0E9FF','#7A3FE0'), details:'1.5 ton rotary compressor', qty:1},
        {id:'PT002', name:'PCB Control Board', partNo:'PCB-VS15-C', manufacturer:'Voltas', photo:genPlaceholderImg('PCB','#FFF3E0','#E07A00'), details:'Main control board with display driver', qty:1},
        {id:'PT003', name:'Cooling Fan Motor', partNo:'FAN-VS15-M', manufacturer:'Voltas', photo:genPlaceholderImg('Fan Motor','#E6F7EE','#127240'), details:'Indoor unit blower motor', qty:1},
      ]},
      {id:'PRD002', code:'LG-WM-7K', name:'LG 7kg Front Load Washing Machine', categoryId:'CAT003', subCategoryId:'SUB004', modelNo:'LG7-2026', photo:genPlaceholderImg('Washing Machine','#FFF3A0','#5a4a00'), parts:[
        {id:'PT004', name:'Drain Pump Motor', partNo:'DPM-LG7-X', manufacturer:'LG', photo:genPlaceholderImg('Drain Pump','#EBF0FF','#2B5CE6'), details:'Water drain pump assembly', qty:1},
        {id:'PT005', name:'Drum Motor', partNo:'DRM-LG7-Y', manufacturer:'LG', photo:genPlaceholderImg('Drum Motor','#F0E9FF','#7A3FE0'), details:'Direct drive drum motor', qty:1},
      ]},
      {id:'PRD003', code:'SG-RF-253', name:'Samsung 253L Double Door Refrigerator', categoryId:'CAT002', subCategoryId:'SUB003', modelNo:'SG253-2026', photo:genPlaceholderImg('Refrigerator','#FDEAEA','#A02020'), parts:[
        {id:'PT006', name:'Compressor', partNo:'CMP-SG253', manufacturer:'Samsung', photo:genPlaceholderImg('Compressor','#F0E9FF','#7A3FE0'), details:'253L capacity compressor unit', qty:1},
        {id:'PT007', name:'Door Gasket', partNo:'GSK-SG253-D', manufacturer:'Samsung', photo:genPlaceholderImg('Door Gasket','#E6F7EE','#127240'), details:'Magnetic door seal gasket', qty:1},
      ]},
    ],
    products: [
      {serialNo:'SN20260011', billNo:'BILL-2601', productCode:'VS-AC-15T', model:'Voltas 1.5T Split AC', category:'Air Conditioner', subCategory:'Split AC', modelNo:'VS15-2026', catalogId:'PRD001', city:'Bhopal', state:'Madhya Pradesh', dealer:'Bhopal Care Point', status:'Installed', parts:[
        {name:'Compressor', partNo:'CMP-VS15-A', manufacturer:'Voltas', photo:genPlaceholderImg('Compressor','#F0E9FF','#7A3FE0'), details:'1.5 ton rotary compressor', qty:1, status:'original', fittedOn:'2024-05-10', ticketId:null},
        {name:'PCB Control Board', partNo:'PCB-VS15-C', manufacturer:'Voltas', photo:genPlaceholderImg('PCB','#FFF3E0','#E07A00'), details:'Main control board with display driver', qty:1, status:'original', fittedOn:'2024-05-10', ticketId:null},
        {name:'Cooling Fan Motor', partNo:'FAN-VS15-M', manufacturer:'Voltas', photo:genPlaceholderImg('Fan Motor','#E6F7EE','#127240'), details:'Indoor unit blower motor', qty:1, status:'original', fittedOn:'2024-05-10', ticketId:null},
      ]},
      {serialNo:'SN20260022', billNo:'BILL-2602', productCode:'LG-WM-7K', model:'LG 7kg Front Load Washing Machine', category:'Washing Machine', subCategory:'Front Load', modelNo:'LG7-2026', catalogId:'PRD002', city:'Bhopal', state:'Madhya Pradesh', dealer:'Bhopal Care Point', status:'Installed', parts:[
        {name:'Drain Pump Motor', partNo:'DPM-LG7-X', manufacturer:'LG', photo:genPlaceholderImg('Drain Pump','#EBF0FF','#2B5CE6'), details:'Water drain pump assembly', qty:1, status:'original', fittedOn:'2023-11-02', ticketId:null},
        {name:'Drum Motor', partNo:'DRM-LG7-Y', manufacturer:'LG', photo:genPlaceholderImg('Drum Motor','#F0E9FF','#7A3FE0'), details:'Direct drive drum motor', qty:1, status:'original', fittedOn:'2023-11-02', ticketId:null},
      ]},
      {serialNo:'SN20260033', billNo:'BILL-2603', productCode:'SG-RF-253', model:'Samsung 253L Double Door Refrigerator', category:'Refrigerator', subCategory:'Double Door', modelNo:'SG253-2026', catalogId:'PRD003', city:'Indore', state:'Madhya Pradesh', dealer:'Indore Service Hub', status:'Installed', parts:[
        {name:'Compressor', partNo:'CMP-SG253-OLD', manufacturer:'Samsung', photo:genPlaceholderImg('Compressor','#F0E9FF','#7A3FE0'), details:'253L capacity compressor unit', qty:1, status:'replaced', fittedOn:'2022-08-15', replacedOn:'2026-07-06', ticketId:'TKT0003'},
        {name:'Compressor', partNo:'CMP-SG253-NEW', manufacturer:'Samsung', photo:genPlaceholderImg('Compressor','#F0E9FF','#7A3FE0'), details:'253L capacity compressor unit (new)', qty:1, status:'current', fittedOn:'2026-07-06', ticketId:'TKT0003'},
        {name:'Door Gasket', partNo:'GSK-SG253-D', manufacturer:'Samsung', photo:genPlaceholderImg('Door Gasket','#E6F7EE','#127240'), details:'Magnetic door seal gasket', qty:1, status:'original', fittedOn:'2022-08-15', ticketId:null},
      ]},
    ],
    counters:{sc:4, eng:5, tkt:7, cat:3, sub:4, prd:3}
  };
}

function mkTicket(id,serial,name,mobile,address,issue,scId,engId,status,timelineStages,part,priority,billPhoto){
  const base = new Date('2026-07-01');
  const timeline = timelineStages.map((t,i)=>{
    const d = new Date(base); d.setDate(d.getDate()+i);
    return {status:t.stage, note:t.note, by:t.by, date:d.toISOString().slice(0,10)};
  });
  return {
    id, serialNo:serial, customerName:name, customerMobile:mobile, customerAddress:address,
    billPhoto: billPhoto || null, issueDetail:issue, createdOn: timeline[0].date, createdBy:'Admin',
    priority: priority || 'normal',
    scId: scId, scAssignedOn: scId?timeline[1] ? timeline[1].date : timeline[0].date : null,
    engId: engId, engAssignedOn: engId?timeline[2] ? timeline[2].date : null : null,
    status, timeline, feedback:[],
    part: part || {needed:false,name:'',photo:null,details:'',warranty:'',companyStatus:'',companyNote:'',companyDecisionOn:'',requestedOn:'',requestedBy:'',replacedOn:'',replacementNote:'',oldPartTracking:[]},
    closedOn: status==='closed' ? timeline[timeline.length-1].date : null
  };
}

function loadDB(){
  let raw = localStorage.getItem(DB_KEY);
  if(!raw){ const d = seedData(); localStorage.setItem(DB_KEY, JSON.stringify(d)); return d; }
  try{
    const d = JSON.parse(raw);
    if(!d.products) d.products = [];
    if(!d.categories) d.categories = [];
    if(!d.subcategories) d.subcategories = [];
    if(!d.catalog) d.catalog = [];
    if(!d.counters) d.counters = {sc:0,eng:0,tkt:0,cat:0,sub:0,prd:0};
    if(d.counters.cat===undefined) d.counters.cat = d.categories.length;
    if(d.counters.sub===undefined) d.counters.sub = d.subcategories.length;
    if(d.counters.prd===undefined) d.counters.prd = d.catalog.length;
    return d;
  }catch(e){ const d = seedData(); localStorage.setItem(DB_KEY, JSON.stringify(d)); return d; }
}
function saveDB(db){ localStorage.setItem(DB_KEY, JSON.stringify(db)); }

let DB = loadDB();

// ════════════════════════════════════════════════
// STATUS META
// ════════════════════════════════════════════════
const STATUS_META = {
  new:{label:'New', cls:'badge-gray'},
  sc_assigned:{label:'Assigned to Service Center', cls:'badge-blue'},
  engineer_assigned:{label:'Assigned to Engineer', cls:'badge-yellow'},
  in_progress:{label:'In Progress', cls:'badge-orange'},
  part_pending:{label:'Part Approval Pending', cls:'badge-purple'},
  part_approved:{label:'Part Approved', cls:'badge-green'},
  part_rejected:{label:'Part Rejected', cls:'badge-red'},
  part_replaced:{label:'Part Replaced', cls:'badge-green'},
  closed:{label:'Closed', cls:'badge-gray'},
};
function statusBadge(s){ const m = STATUS_META[s]||{label:s,cls:'badge-gray'}; return `<span class="badge ${m.cls}">${m.label}</span>`; }

// ════════════════════════════════════════════════
// AUTH
// ════════════════════════════════════════════════
const USER_KEY = 'stt_user_v1';
function loadUser(){ try{ const raw = localStorage.getItem(USER_KEY); return raw ? JSON.parse(raw) : null; }catch(e){ return null; } }
function saveUser(u){ if(u) localStorage.setItem(USER_KEY, JSON.stringify(u)); else localStorage.removeItem(USER_KEY); }
let currentUser = loadUser();

function switchRoleTab(role){
  document.querySelectorAll('.role-tab').forEach(t=>t.classList.toggle('active', t.dataset.role===role));
  document.getElementById('login-form-admin').style.display = role==='admin'?'block':'none';
  document.getElementById('login-form-sc').style.display = role==='sc'?'block':'none';
  document.getElementById('login-form-eng').style.display = role==='eng'?'block':'none';
  document.getElementById('login-err').style.display='none';
  populateLoginSelects();
}

function populateLoginSelects(){
  document.getElementById('sc-user').innerHTML = DB.serviceCenters.map(s=>`<option value="${s.id}">${s.name} (${s.id})</option>`).join('');
  document.getElementById('eng-user').innerHTML = DB.engineers.map(e=>{
    const sc = DB.serviceCenters.find(s=>s.id===e.scId);
    return `<option value="${e.id}">${e.name} — ${sc?sc.name:''} (${e.id})</option>`;
  }).join('');
}

function doLogin(){
  const role = document.querySelector('.role-tab.active').dataset.role;
  const errEl = document.getElementById('login-err');
  errEl.style.display='none';
  if(role==='admin'){
    const u=document.getElementById('admin-user').value.trim(), p=document.getElementById('admin-pass').value.trim();
    if(u==='admin' && p==='admin123'){ currentUser={role:'admin', id:'admin', name:'Admin'}; enterApp(); return; }
    showLoginErr('Invalid admin credentials.'); return;
  }
  if(role==='sc'){
    const id = document.getElementById('sc-user').value, p = document.getElementById('sc-pass').value.trim();
    const sc = DB.serviceCenters.find(s=>s.id===id);
    if(sc && sc.password===p){ currentUser={role:'sc', id:sc.id, name:sc.name}; enterApp(); return; }
    showLoginErr('Invalid service center password.'); return;
  }
  if(role==='eng'){
    const id = document.getElementById('eng-user').value, p = document.getElementById('eng-pass').value.trim();
    const eng = DB.engineers.find(e=>e.id===id);
    if(eng && eng.password===p){ currentUser={role:'eng', id:eng.id, name:eng.name}; enterApp(); return; }
    showLoginErr('Invalid engineer password.'); return;
  }
}
function showLoginErr(msg){ const e=document.getElementById('login-err'); e.textContent=msg; e.style.display='block'; }

// ── Customer public tracking (no login) ──
function openTrack(){
  document.getElementById('login-screen').classList.add('hidden');
  document.getElementById('track-screen').classList.add('open');
  document.getElementById('trk-result').innerHTML='';
  document.getElementById('trk-serial').value=''; document.getElementById('trk-mobile').value='';
}
function closeTrack(){
  document.getElementById('track-screen').classList.remove('open');
  document.getElementById('login-screen').classList.remove('hidden');
}
function doTrack(){
  const serial = document.getElementById('trk-serial').value.trim().toLowerCase();
  const mobile = document.getElementById('trk-mobile').value.trim();
  const box = document.getElementById('trk-result');
  if(!serial || !mobile){ box.innerHTML = `<div class="alert alert-err">Please enter both Serial No and Mobile No.</div>`; return; }
  const matches = DB.tickets.filter(t=> t.serialNo.toLowerCase()===serial && t.customerMobile===mobile);
  if(!matches.length){ box.innerHTML = `<div class="alert alert-err">No ticket found for this Serial No &amp; Mobile Number combination. Please check and try again.</div>`; return; }
  box.innerHTML = matches.map(t=>renderPublicTicket(t)).join('');
}
function renderPublicTicket(t){
  return `<div class="card" style="text-align:left;box-shadow:none;border:1px solid var(--border);margin-bottom:0;">
    <div class="card-hdr"><div class="card-hdr-title">${t.id} — ${t.customerName}</div>${statusBadge(t.status)}</div>
    <div class="card-body">
      ${t.priority==='urgent'?'<div class="alert alert-warn">⚡ This ticket is marked urgent.</div>':''}
      <div class="detail-grid">
        <div class="detail-item" style="grid-column:span 2;"><div class="detail-label">Issue Reported</div><div class="detail-val" style="font-weight:500;">${t.issueDetail}</div></div>
        <div class="detail-item"><div class="detail-label">Service Center</div><div class="detail-val">${scName(t.scId)}</div></div>
        <div class="detail-item"><div class="detail-label">Engineer Assigned</div><div class="detail-val">${engName(t.engId)}</div></div>
        <div class="detail-item"><div class="detail-label">Created On</div><div class="detail-val">${fmtDate(t.createdOn)}</div></div>
        <div class="detail-item"><div class="detail-label">Ticket Status</div><div class="detail-val">${statusBadge(t.status)}</div></div>
      </div>
      ${t.part && t.part.needed ? `<div class="alert alert-info">🔧 Part: <strong>${t.part.name}</strong> — ${t.part.companyStatus==='approved'?'Approved for replacement':t.part.companyStatus==='rejected'?'Replacement rejected':'Pending company approval'}${t.part.replacedOn?' · Replaced on '+fmtDate(t.part.replacedOn):''}</div>` : ''}
      <div class="section-title" style="margin-top:6px;">Status Timeline</div>
      <div class="timeline">
        ${t.timeline.map(e=>`<div class="tl-item"><div class="tl-dotwrap"><div class="tl-dot"></div><div class="tl-line"></div></div>
        <div class="tl-content"><div class="tl-title">${e.status}</div><div class="tl-date">${fmtDate(e.date)}</div></div></div>`).join('')}
      </div>
    </div>
  </div>`;
}

function logout(){
  currentUser=null;
  saveUser(null);
  window.location.href = 'index.html';
}

// function enterApp(){
//   saveUser(currentUser);
//   const homes = { admin:'a-dashboard.html', sc:'s-dashboard.html', eng:'e-tickets.html' };
//   window.location.href = homes[currentUser.role] || 'index.html';
// }

// ════════════════════════════════════════════════
// SIDEBAR / NAV
// ════════════════════════════════════════════════
function buildSidebar(){
  const sb = document.getElementById('sidebar');
  let html = `<div class="sb-logo"><div class="sb-logo-name">CHALO ONLINE</div><div class="sb-logo-sub">Service Ticket Tracker</div></div>`;

  if(currentUser.role==='admin'){
    html += `
    <div class="sb-sect">Tickets</div>
    <a class="sb-item" data-nav="a-dashboard" href="a-dashboard.html"><span class="sb-icon">📊</span> Dashboard</a>
    <a class="sb-item" data-nav="a-tickets" href="a-tickets.html"><span class="sb-icon">🎫</span> All Tickets</a>
    <a class="sb-item" data-nav="a-approvals" href="a-approvals.html"><span class="sb-icon">🛡️</span> Part Approvals <span class="sb-badge" id="approval-count">0</span></a>
    <div class="sb-sect">Network</div>
    <a class="sb-item" data-nav="a-centers" href="a-centers.html"><span class="sb-icon">🏢</span> Service Centers</a>
    <a class="sb-item" data-nav="a-engineers" href="a-engineers.html"><span class="sb-icon">🧑‍🔧</span> Engineers</a>
    <div class="sb-sect">Product Management</div>
    <a class="sb-item" data-nav="a-categories" href="a-categories.html"><span class="sb-icon">🗂️</span> Categories</a>
    <a class="sb-item" data-nav="a-catalog" href="a-catalog.html"><span class="sb-icon">🧩</span> Product Catalog</a>
    <a class="sb-item" data-nav="a-bulkgen" href="a-bulkgen.html"><span class="sb-icon">🏷️</span> Bulk Serial &amp; QR</a>
    <a class="sb-item" data-nav="a-products" href="a-products.html"><span class="sb-icon">📦</span> Serial Records</a>`;
  } else if(currentUser.role==='sc'){
    html += `
    <div class="sb-sect">Service Center</div>
    <a class="sb-item" data-nav="s-dashboard" href="s-dashboard.html"><span class="sb-icon">📊</span> Dashboard</a>
    <a class="sb-item" data-nav="s-tickets" href="s-tickets.html"><span class="sb-icon">🎫</span> My Tickets</a>
    <a class="sb-item" data-nav="s-engineers" href="s-engineers.html"><span class="sb-icon">🧑‍🔧</span> My Engineers</a>`;
  } else {
    html += `
    <div class="sb-sect">Engineer</div>
    <a class="sb-item" data-nav="e-tickets" href="e-tickets.html"><span class="sb-icon">🎫</span> My Tickets</a>`;
  }

  html += `<div class="sb-bottom">
    <div class="sb-user"><strong>${currentUser.name}</strong>${roleLabel(currentUser.role)}</div>
    <div class="sb-logout" onclick="logout()">↩ Logout</div>
  </div>`;
  sb.innerHTML = html;
}
function roleLabel(r){ return r==='admin'?'Administrator':r==='sc'?'Service Center':'Field Engineer'; }

function showScreen(name){
  document.querySelectorAll('.sb-item').forEach(i=>i.classList.toggle('active', i.dataset.nav===name));
  renderScreen(name);
}

// ════════════════════════════════════════════════
// SCREEN ROUTER
// ════════════════════════════════════════════════
const TITLES = {
  'a-dashboard':['Admin Dashboard','Full network overview & tracking'],
  'a-tickets':['All Tickets','Complete ticket list with full tracking'],
  'a-approvals':['Part Approvals','Warranty checks & replacement approvals'],
  'a-centers':['Service Centers','Manage registered service centers'],
  'a-engineers':['Engineers','All engineers across service centers'],
  'a-categories':['Categories','Manage product categories & sub-categories'],
  'a-catalog':['Product Catalog','Master products with parts (BOM) used in manufacturing'],
  'a-bulkgen':['Bulk Serial & QR Generator','Generate serial numbers and QR codes in bulk'],
  'a-products':['Serial Records','Every generated serial number with dealer, location & status'],
  's-dashboard':['Service Center Dashboard','Overview for ' + (currentUser?currentUser.name:'')],
  's-tickets':['My Tickets','Tickets assigned to your service center'],
  's-engineers':['My Engineers','Register & manage your engineers'],
  'e-tickets':['My Tickets','Tickets assigned to you'],
};

function renderScreen(name){
  const [title,sub] = TITLES[name] || ['','',];
  document.getElementById('topbar-title').textContent = title;
  document.getElementById('topbar-sub').textContent = name==='s-dashboard' ? ('Overview for ' + currentUser.name) : sub;
  const actionBtn = document.getElementById('topbar-action');
  actionBtn.style.display='none';

  const c = document.getElementById('content');

  if(name==='a-dashboard'){ c.innerHTML = tplAdminDashboard(); renderAdminDashboard(); }
  else if(name==='a-tickets'){ c.innerHTML = tplTicketList('admin'); renderTicketList('admin');
    actionBtn.style.display='inline-flex'; actionBtn.textContent='+ Create Ticket'; actionBtn.onclick=()=>openCreateTicket(); }
  else if(name==='a-approvals'){ c.innerHTML = tplApprovals(); renderApprovals(); }
  else if(name==='a-centers'){ c.innerHTML = tplCenters(); renderCenters();
    actionBtn.style.display='inline-flex'; actionBtn.textContent='+ Register Service Center'; actionBtn.onclick=()=>{document.getElementById('neng-sc-field');openModal('modal-sc');}; }
  else if(name==='a-engineers'){ c.innerHTML = tplEngineers('admin'); renderEngineers('admin');
    actionBtn.style.display='inline-flex'; actionBtn.textContent='+ Register Engineer'; actionBtn.onclick=()=>openAddEngineer(null); }
  else if(name==='a-categories'){ c.innerHTML = tplCategories(); renderCategories();
    actionBtn.style.display='inline-flex'; actionBtn.textContent='+ Add Category'; actionBtn.onclick=()=>openAddCategory(); }
  else if(name==='a-catalog'){ c.innerHTML = tplCatalog(); renderCatalog();
    actionBtn.style.display='inline-flex'; actionBtn.textContent='+ Add Product'; actionBtn.onclick=()=>openAddCatalogProduct(); }
  else if(name==='a-bulkgen'){ c.innerHTML = tplBulkGen(); initBulkGen(); }
  else if(name==='a-products'){ c.innerHTML = tplProducts(); renderProducts();
    actionBtn.style.display='inline-flex'; actionBtn.textContent='⬇ Export CSV'; actionBtn.onclick=()=>exportSerialsCSV(); }
  else if(name==='s-dashboard'){ c.innerHTML = tplSCDashboard(); renderSCDashboard(); }
  else if(name==='s-tickets'){ c.innerHTML = tplTicketList('sc'); renderTicketList('sc'); }
  else if(name==='s-engineers'){ c.innerHTML = tplEngineers('sc'); renderEngineers('sc');
    actionBtn.style.display='inline-flex'; actionBtn.textContent='+ Register Engineer'; actionBtn.onclick=()=>openAddEngineer(currentUser.id); }
  else if(name==='e-tickets'){ c.innerHTML = tplEngineerTickets(); renderEngineerTickets(); }

  updateApprovalBadge();
}

function updateApprovalBadge(){
  const n = DB.tickets.filter(t=>t.status==='part_pending').length;
  const b = document.getElementById('approval-count');
  if(b){ b.textContent=n; b.style.display = n>0?'inline-block':'none'; }
}

// ════════════════════════════════════════════════
// HELPERS
// ════════════════════════════════════════════════
function scName(id){ const s=DB.serviceCenters.find(x=>x.id===id); return s?s.name:'—'; }
function engName(id){ const e=DB.engineers.find(x=>x.id===id); return e?e.name:'—'; }
function fmtDate(d){ if(!d) return '—'; const dt=new Date(d); return dt.toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'}); }
function initials(name){ return (name||'?').split(' ').map(w=>w[0]).slice(0,2).join('').toUpperCase(); }
function pad(n,len){ return String(n).padStart(len,'0'); }

// Renders a small toggle switch + label for active/inactive status, wired to the given onchange handler function
function renderStatusToggle(id, status, fnName){
  const active = status==='active';
  return `<div class="toggle-wrap">
    <label class="toggle-switch"><input type="checkbox" ${active?'checked':''} onchange="${fnName}('${id}')"><span class="toggle-slider"></span></label>
    <span class="badge ${active?'badge-green':'badge-gray'}">${active?'Active':'Inactive'}</span>
  </div>`;
}
function getProduct(serialNo){ if(!serialNo) return null; return DB.products.find(p=>p.serialNo.toLowerCase()===serialNo.trim().toLowerCase()) || null; }

// Renders a read-only "current parts fitted" panel for a given serial no — used in Create Ticket lookup & Ticket Detail
function renderPartsInfoPanel(serialNo){
  const p = getProduct(serialNo);
  if(!p){
    return `<div class="alert alert-warn" style="margin-top:8px;">⚠️ No product record found for serial <strong>${serialNo}</strong>. You can generate it from <strong>Bulk Serial &amp; QR</strong> or check <strong>Serial Records</strong> to track its parts.</div>`;
  }
  const current = p.parts.filter(x=>x.status!=='replaced');
  const replaced = p.parts.filter(x=>x.status==='replaced');
  return `<div class="card" style="box-shadow:none;border:1px solid var(--border);margin-top:8px;margin-bottom:0;">
    <div class="card-hdr"><div class="card-hdr-title">📦 ${p.model}</div><span class="badge badge-blue">${p.category}</span></div>
    <div class="card-body" style="padding:12px 16px;">
      <div class="detail-label" style="margin-bottom:6px;">Currently Fitted Parts (as per manufacturer / last replacement)</div>
      <div class="tbl-wrap"><table><thead><tr><th>Part</th><th>Part No.</th><th>Manufacturer</th><th>Fitted On</th><th>Status</th></tr></thead>
      <tbody>${current.map(x=>`<tr><td>${x.name}</td><td>${x.partNo||'—'}</td><td>${x.manufacturer||'—'}</td><td>${fmtDate(x.fittedOn)}</td><td>${x.status==='current'?'<span class="badge badge-green">Replaced (Current)</span>':'<span class="badge badge-gray">Original</span>'}</td></tr>`).join('') || `<tr><td colspan="5" class="tbl-empty">No parts recorded</td></tr>`}</tbody></table></div>
      ${replaced.length ? `<div class="detail-label" style="margin:12px 0 6px;">Replacement History</div>
      <div class="tbl-wrap"><table><thead><tr><th>Part</th><th>Part No.</th><th>Replaced On</th><th>Ticket</th></tr></thead>
      <tbody>${replaced.map(x=>`<tr style="opacity:0.65;"><td>${x.name}</td><td>${x.partNo||'—'}</td><td>${fmtDate(x.replacedOn)}</td><td>${x.ticketId||'—'}</td></tr>`).join('')}</tbody></table></div>` : ''}
    </div>
  </div>`;
}

// Called after a part is confirmed replaced on a ticket — keeps the product registry's "currently fitted" parts in sync
function syncProductOnReplacement(t){
  if(!t.part || !t.part.needed) return;
  let p = getProduct(t.serialNo);
  if(!p){
    p = {serialNo:t.serialNo, model:'Unregistered Product', category:'Other', parts:[]};
    DB.products.push(p);
  }
  const today = t.part.replacedOn || new Date().toISOString().slice(0,10);
  // mark any existing current/original part with the same name as replaced
  p.parts.forEach(x=>{ if(x.name.toLowerCase()===t.part.name.toLowerCase() && x.status!=='replaced'){ x.status='replaced'; x.replacedOn=today; x.ticketId=t.id; } });
  // add the new part as the current one
  p.parts.push({name:t.part.name, partNo:'(new unit)', manufacturer:'—', status:'current', fittedOn:today, ticketId:t.id});
}

function openModal(id){ document.getElementById(id).classList.add('open'); }
function closeModal(id){ document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open');}));

function toast(msg, type){
  const t = document.getElementById('toast');
  t.textContent = msg; t.className = 'show ' + (type||'');
  setTimeout(()=>{ t.className=''; }, 2600);
}

function handlePhoto_old(input, previewId){
  const file = input.files[0];
  if(!file) return;
  const reader = new FileReader();
  reader.onload = e=>{
    document.getElementById(previewId).innerHTML = `<img src="${e.target.result}">`;
    input.dataset.b64 = e.target.result;
  };
  reader.readAsDataURL(file);
}
function showImg(src){
  if(!src){ toast('No photo uploaded','err'); return; }
  document.getElementById('modal-img-tag').src = src;
  openModal('modal-img');
}

function exportTicketsCSV(scope){
  let list = DB.tickets.slice();
  if(scope==='sc') list = list.filter(t=>t.scId===currentUser.id);
  if(!list.length){ toast('No tickets to export','err'); return; }
  const headers = ['Ticket ID','Serial No','Customer Name','Mobile','Address','Issue','Service Center','Engineer','Priority','Status','Created On','Part Needed','Part Name','Warranty','Company Approval','Closed On'];
  const rows = list.map(t=>[
    t.id, t.serialNo, t.customerName, t.customerMobile, t.customerAddress, t.issueDetail,
    scName(t.scId), engName(t.engId), t.priority||'normal', (STATUS_META[t.status]||{}).label||t.status,
    t.createdOn, t.part&&t.part.needed?'Yes':'No', t.part?t.part.name:'', t.part?t.part.warranty:'',
    t.part?t.part.companyStatus:'', t.closedOn||''
  ]);
  const csv = [headers, ...rows].map(r=>r.map(v=>`"${String(v||'').replace(/"/g,'""')}"`).join(',')).join('\n');
  const blob = new Blob([csv], {type:'text/csv;charset=utf-8;'});
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url; a.download = 'tickets_export_'+new Date().toISOString().slice(0,10)+'.csv';
  document.body.appendChild(a); a.click(); document.body.removeChild(a);
  URL.revokeObjectURL(url);
  toast('CSV exported: '+list.length+' tickets', 'ok');
}

// ════════════════════════════════════════════════
// ADMIN — DASHBOARD
// ════════════════════════════════════════════════
function tplAdminDashboard(){
  return `
  <div class="stat-row" id="a-stats"></div>
  <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:16px;">
    <div class="card">
      <div class="card-hdr"><div class="card-hdr-title">🎫 Recent Tickets</div><button class="btn btn-outline btn-sm" onclick="showScreen('a-tickets')">View All →</button></div>
      <div class="tbl-wrap"><table>
        <thead><tr><th>Ticket</th><th>Customer</th><th>Service Center</th><th>Engineer</th><th>Status</th><th></th></tr></thead>
        <tbody id="a-recent-body"></tbody>
      </table></div>
    </div>
    <div class="card">
      <div class="card-hdr"><div class="card-hdr-title">🛡️ Awaiting Part Approval</div><button class="btn btn-outline btn-sm" onclick="showScreen('a-approvals')">View All →</button></div>
      <div class="card-body" id="a-pending-approvals" style="padding:0;"></div>
    </div>
  </div>
  <div class="card">
    <div class="card-hdr"><div class="card-hdr-title">🏢 Service Center Performance</div></div>
    <div class="tbl-wrap"><table>
      <thead><tr><th>Service Center</th><th>City</th><th>Engineers</th><th>Open Tickets</th><th>Closed Tickets</th><th>Total</th></tr></thead>
      <tbody id="a-sc-perf"></tbody>
    </table></div>
  </div>`;
}

function renderAdminDashboard(){
  const tickets = DB.tickets;
  const open = tickets.filter(t=>t.status!=='closed');
  const closed = tickets.filter(t=>t.status==='closed');
  const pendingApproval = tickets.filter(t=>t.status==='part_pending');
  const unassigned = tickets.filter(t=>!t.scId);

  document.getElementById('a-stats').innerHTML = [
    {label:'Total Tickets', val:tickets.length, cls:'y'},
    {label:'Open Tickets', val:open.length, cls:'b'},
    {label:'Closed Tickets', val:closed.length, cls:'g'},
    {label:'Part Approvals Pending', val:pendingApproval.length, cls:'p'},
    {label:'Unassigned Tickets', val:unassigned.length, cls:'r'},
  ].map(s=>`<div class="stat-card ${s.cls}" onclick="showScreen('a-tickets')"><div class="stat-label">${s.label}</div><div class="stat-val">${s.val}</div></div>`).join('');

  document.getElementById('a-recent-body').innerHTML = tickets.slice().reverse().slice(0,6).map(t=>`
    <tr>
      <td><strong>${t.id}</strong><br><span style="font-size:10.5px;color:var(--muted);">${t.serialNo}</span></td>
      <td>${t.customerName}</td>
      <td>${scName(t.scId)}</td>
      <td>${engName(t.engId)}</td>
      <td>${statusBadge(t.status)}</td>
      <td><button class="btn btn-yellow btn-xs" onclick="openTicketDetail('${t.id}')">👁 View Tracking</button></td>
    </tr>`).join('') || `<tr><td colspan="6" class="tbl-empty">No tickets yet</td></tr>`;

  document.getElementById('a-pending-approvals').innerHTML = pendingApproval.length ? pendingApproval.map(t=>`
    <div style="padding:12px 18px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
      <div><strong style="font-size:12.5px;">${t.id}</strong><div style="font-size:11px;color:var(--muted);">${t.part.name} · ${scName(t.scId)}</div></div>
      <button class="btn btn-yellow btn-xs" onclick="openTicketDetail('${t.id}')">👁 View Tracking</button>
    </div>`).join('') : `<div class="tbl-empty">No pending approvals 🎉</div>`;

  document.getElementById('a-sc-perf').innerHTML = DB.serviceCenters.map(s=>{
    const scTkts = tickets.filter(t=>t.scId===s.id);
    const engCount = DB.engineers.filter(e=>e.scId===s.id).length;
    return `<tr>
      <td><strong>${s.name}</strong></td>
      <td>${s.city}</td>
      <td style="text-align:center;">${engCount}</td>
      <td style="text-align:center;color:var(--blue);font-weight:700;">${scTkts.filter(t=>t.status!=='closed').length}</td>
      <td style="text-align:center;color:var(--greend);font-weight:700;">${scTkts.filter(t=>t.status==='closed').length}</td>
      <td style="text-align:center;font-weight:700;">${scTkts.length}</td>
    </tr>`;
  }).join('') || `<tr><td colspan="6" class="tbl-empty">No service centers</td></tr>`;
}

// ════════════════════════════════════════════════
// SERVICE CENTER — DASHBOARD
// ════════════════════════════════════════════════
function tplSCDashboard(){
  return `
  <div class="stat-row" id="s-stats"></div>
  <div class="card">
    <div class="card-hdr"><div class="card-hdr-title">🎫 Recent Tickets</div><button class="btn btn-outline btn-sm" onclick="showScreen('s-tickets')">View All →</button></div>
    <div class="tbl-wrap"><table>
      <thead><tr><th>Ticket</th><th>Customer</th><th>Engineer</th><th>Status</th><th>Assigned On</th><th></th></tr></thead>
      <tbody id="s-recent-body"></tbody>
    </table></div>
  </div>
  <div class="card">
    <div class="card-hdr"><div class="card-hdr-title">🧑‍🔧 Engineer Workload</div></div>
    <div class="tbl-wrap"><table>
      <thead><tr><th>Engineer</th><th>Specialization</th><th>Open Tickets</th><th>Closed Tickets</th></tr></thead>
      <tbody id="s-eng-load"></tbody>
    </table></div>
  </div>`;
}
function renderSCDashboard(){
  const myTkts = DB.tickets.filter(t=>t.scId===currentUser.id);
  const open = myTkts.filter(t=>t.status!=='closed');
  const closed = myTkts.filter(t=>t.status==='closed');
  const unassignedEng = myTkts.filter(t=>t.scId && !t.engId);
  const myEngs = DB.engineers.filter(e=>e.scId===currentUser.id);

  document.getElementById('s-stats').innerHTML = [
    {label:'Total Tickets', val:myTkts.length, cls:'y'},
    {label:'Open Tickets', val:open.length, cls:'b'},
    {label:'Closed Tickets', val:closed.length, cls:'g'},
    {label:'Awaiting Engineer', val:unassignedEng.length, cls:'o'},
    {label:'My Engineers', val:myEngs.length, cls:'p'},
  ].map(s=>`<div class="stat-card ${s.cls}"><div class="stat-label">${s.label}</div><div class="stat-val">${s.val}</div></div>`).join('');

  document.getElementById('s-recent-body').innerHTML = myTkts.slice().reverse().slice(0,8).map(t=>`
    <tr>
      <td><strong>${t.id}</strong></td><td>${t.customerName}</td><td>${engName(t.engId)}</td>
      <td>${statusBadge(t.status)}</td><td>${fmtDate(t.scAssignedOn)}</td>
      <td><button class="btn btn-yellow btn-xs" onclick="openTicketDetail('${t.id}')">👁 View Tracking</button></td>
    </tr>`).join('') || `<tr><td colspan="6" class="tbl-empty">No tickets assigned yet</td></tr>`;

  document.getElementById('s-eng-load').innerHTML = myEngs.map(e=>{
    const et = myTkts.filter(t=>t.engId===e.id);
    return `<tr><td><span class="av">${initials(e.name)}</span> &nbsp;${e.name}</td><td>${e.spec}</td>
      <td style="text-align:center;color:var(--blue);font-weight:700;">${et.filter(t=>t.status!=='closed').length}</td>
      <td style="text-align:center;color:var(--greend);font-weight:700;">${et.filter(t=>t.status==='closed').length}</td></tr>`;
  }).join('') || `<tr><td colspan="4" class="tbl-empty">No engineers registered yet</td></tr>`;
}

// ════════════════════════════════════════════════
// TICKET LIST (admin & sc share layout)
// ════════════════════════════════════════════════
function tplTicketList(scope){
  return `
  <div class="filter-row">
    <div class="search-box">🔍 <input type="text" id="tl-search" placeholder="Search serial no, customer, mobile…" oninput="renderTicketList('${scope}')"></div>
    <select class="filter-select" id="tl-status" onchange="renderTicketList('${scope}')">
      <option value="">All Status</option>
      ${Object.keys(STATUS_META).map(k=>`<option value="${k}">${STATUS_META[k].label}</option>`).join('')}
    </select>
    <select class="filter-select" id="tl-priority" onchange="renderTicketList('${scope}')">
      <option value="">All Priority</option><option value="urgent">Urgent Only</option><option value="normal">Normal Only</option>
    </select>
    ${scope==='admin' ? `<select class="filter-select" id="tl-sc" onchange="renderTicketList('admin')"><option value="">All Service Centers</option>${DB.serviceCenters.map(s=>`<option value="${s.id}">${s.name}</option>`).join('')}</select>` : ''}
    <button class="btn btn-outline btn-sm" onclick="exportTicketsCSV('${scope}')">⬇ Export CSV</button>
  </div>
  <div class="card">
    <div class="tbl-wrap"><table>
      <thead><tr><th>Ticket</th><th>Customer</th><th>Mobile</th>${scope==='admin'?'<th>Service Center</th>':''}<th>Engineer</th><th>Priority</th><th>Status</th><th>Created</th><th></th></tr></thead>
      <tbody id="tl-body"></tbody>
    </table></div>
  </div>`;
}
function renderTicketList(scope){
  let list = DB.tickets.slice();
  if(scope==='sc') list = list.filter(t=>t.scId===currentUser.id);
  const q = (document.getElementById('tl-search')?.value||'').toLowerCase();
  const st = document.getElementById('tl-status')?.value||'';
  const pr = document.getElementById('tl-priority')?.value||'';
  const scF = document.getElementById('tl-sc')?.value||'';
  if(q) list = list.filter(t=> t.serialNo.toLowerCase().includes(q) || t.customerName.toLowerCase().includes(q) || t.customerMobile.includes(q));
  if(st) list = list.filter(t=>t.status===st);
  if(pr) list = list.filter(t=>(t.priority||'normal')===pr);
  if(scF) list = list.filter(t=>t.scId===scF);
  list = list.slice().reverse();

  document.getElementById('tl-body').innerHTML = list.map(t=>`
    <tr>
      <td><strong>${t.id}</strong><br><span style="font-size:10.5px;color:var(--muted);">${t.serialNo}</span></td>
      <td>${t.customerName}</td>
      <td>${t.customerMobile}</td>
      ${scope==='admin'?`<td>${scName(t.scId)}</td>`:''}
      <td>${engName(t.engId)}</td>
      <td>${t.priority==='urgent'?'<span class="badge badge-urgent">⚡ Urgent</span>':'<span class="badge badge-gray">Normal</span>'}</td>
      <td>${statusBadge(t.status)}</td>
      <td>${fmtDate(t.createdOn)}</td>
      <td><button class="btn btn-outline btn-xs" onclick="openTicketDetail('${t.id}')">👁 View Tracking</button></td>
    </tr>`).join('') || `<tr><td colspan="9" class="tbl-empty">No tickets found</td></tr>`;
}

// ════════════════════════════════════════════════
// APPROVALS (admin)
// ════════════════════════════════════════════════
function tplApprovals(){
  return `
  <div class="alert alert-info">🛡️ Review warranty status and approve or reject part replacement requests raised by engineers.</div>
  <div class="card">
    <div class="tbl-wrap"><table>
      <thead><tr><th>Ticket</th><th>Customer</th><th>Service Center</th><th>Engineer</th><th>Part Requested</th><th>Warranty</th><th>Requested On</th><th>Action</th></tr></thead>
      <tbody id="ap-body"></tbody>
    </table></div>
  </div>`;
}
function renderApprovals(){
  const list = DB.tickets.filter(t=>t.status==='part_pending');
  document.getElementById('ap-body').innerHTML = list.map(t=>`
    <tr>
      <td><strong>${t.id}</strong></td>
      <td>${t.customerName}</td>
      <td>${scName(t.scId)}</td>
      <td>${engName(t.engId)}</td>
      <td>${t.part.name}</td>
      <td>${t.part.warranty==='yes'?'<span class="badge badge-green">Yes</span>':'<span class="badge badge-red">No</span>'}</td>
      <td>${fmtDate(t.part.requestedOn)}</td>
      <td><button class="btn btn-yellow btn-xs" onclick="openTicketDetail('${t.id}')">👁 View Tracking</button></td>
    </tr>`).join('') || `<tr><td colspan="8" class="tbl-empty">No pending part approvals 🎉</td></tr>`;
}

// ════════════════════════════════════════════════
// SERVICE CENTERS (admin)
// ════════════════════════════════════════════════
function tplCenters(){
  return `<div class="card"><div class="tbl-wrap"><table>
    <thead><tr><th>Service Center</th><th>Owner</th><th>Mobile</th><th>City</th><th>Engineers</th><th>Tickets</th><th>Status</th></tr></thead>
    <tbody id="sc-body"></tbody>
  </table></div></div>`;
}
function renderCenters(){
  document.getElementById('sc-body').innerHTML = DB.serviceCenters.map(s=>{
    const engCount = DB.engineers.filter(e=>e.scId===s.id).length;
    const tktCount = DB.tickets.filter(t=>t.scId===s.id).length;
    return `<tr>
      <td><strong>${s.name}</strong><br><span style="font-size:10.5px;color:var(--muted);">${s.id} · ${s.address}</span></td>
      <td>${s.owner}</td><td>${s.mobile}</td><td>${s.city}</td>
      <td style="text-align:center;">${engCount}</td>
      <td style="text-align:center;">${tktCount}</td>
      <td>${renderStatusToggle(s.id, s.status, 'toggleSCStatus')}</td>
    </tr>`;
  }).join('') || `<tr><td colspan="7" class="tbl-empty">No service centers registered</td></tr>`;
}
function toggleSCStatus(id){
  const s = DB.serviceCenters.find(x=>x.id===id);
  if(!s) return;
  s.status = s.status==='active' ? 'inactive' : 'active';
  saveDB(DB);
  renderCenters();
  toast('Service center "'+s.name+'" marked '+s.status, s.status==='active'?'ok':'err');
}

function saveServiceCenter(){
  const name = document.getElementById('nsc-name').value.trim();
  const owner = document.getElementById('nsc-owner').value.trim();
  const mobile = document.getElementById('nsc-mobile').value.trim();
  const city = document.getElementById('nsc-city').value.trim();
  const address = document.getElementById('nsc-address').value.trim();
  const password = document.getElementById('nsc-pass').value.trim();
  if(!name||!owner||!mobile||!city||!address||!password){ toast('Please fill all required fields','err'); return; }
  DB.counters.sc++;
  const id = 'SC' + pad(DB.counters.sc,3);
  DB.serviceCenters.push({id,name,owner,mobile,email:document.getElementById('nsc-email').value.trim(),address,city,password,status:document.getElementById('nsc-status').value,createdOn:new Date().toISOString().slice(0,10)});
  saveDB(DB);
  closeModal('modal-sc');
  ['nsc-name','nsc-owner','nsc-mobile','nsc-email','nsc-city','nsc-address','nsc-pass'].forEach(id=>document.getElementById(id).value='');
  renderCenters();
  populateLoginSelects();
  toast('Service center "'+name+'" registered! Login ID: '+id, 'ok');
}

// ════════════════════════════════════════════════
// ENGINEERS
// ════════════════════════════════════════════════
function tplEngineers(scope){
  return `<div class="card"><div class="tbl-wrap"><table>
    <thead><tr><th>Engineer</th>${scope==='admin'?'<th>Service Center</th>':''}<th>Mobile</th><th>Specialization</th><th>Open Tickets</th><th>Closed Tickets</th><th>Status</th></tr></thead>
    <tbody id="eng-body-${scope}"></tbody>
  </table></div></div>`;
}
function renderEngineers(scope){
  let list = DB.engineers.slice();
  if(scope==='sc') list = list.filter(e=>e.scId===currentUser.id);
  document.getElementById('eng-body-'+scope).innerHTML = list.map(e=>{
    const et = DB.tickets.filter(t=>t.engId===e.id);
    return `<tr>
      <td><span class="av">${initials(e.name)}</span> &nbsp;<strong>${e.name}</strong><br><span style="font-size:10.5px;color:var(--muted);margin-left:38px;">${e.id}</span></td>
      ${scope==='admin'?`<td>${scName(e.scId)}</td>`:''}
      <td>${e.mobile}</td>
      <td>${e.spec}</td>
      <td style="text-align:center;color:var(--blue);font-weight:700;">${et.filter(t=>t.status!=='closed').length}</td>
      <td style="text-align:center;color:var(--greend);font-weight:700;">${et.filter(t=>t.status==='closed').length}</td>
      <td>${renderStatusToggle(e.id, e.status, 'toggleEngStatus')}</td>
    </tr>`;
  }).join('') || `<tr><td colspan="7" class="tbl-empty">No engineers registered</td></tr>`;
}
function toggleEngStatus(id){
  const e = DB.engineers.find(x=>x.id===id);
  if(!e) return;
  e.status = e.status==='active' ? 'inactive' : 'active';
  saveDB(DB);
  if(currentUser.role==='admin') renderEngineers('admin'); else renderEngineers('sc');
  toast('Engineer "'+e.name+'" marked '+e.status, e.status==='active'?'ok':'err');
}

// ════════════════════════════════════════════════
// CATEGORIES & SUB-CATEGORIES
// ════════════════════════════════════════════════
function catName(id){ const c=DB.categories.find(x=>x.id===id); return c?c.name:'—'; }
function subCatName(id){ const s=DB.subcategories.find(x=>x.id===id); return s?s.name:'—'; }
function subCatsOf(catId){ return DB.subcategories.filter(s=>s.categoryId===catId); }
function catalogOf(catId,subId){ return DB.catalog.filter(p=> (!catId||p.categoryId===catId) && (!subId||p.subCategoryId===subId) ); }

function tplCategories(){
  return `
  <div class="alert alert-info">🗂️ Categories aur unke sub-categories yahan manage karein — ye Product Catalog aur Bulk Serial Generator dono me dropdown ke roop me use hote hain.</div>
  <div id="cat-list"></div>`;
}
function renderCategories(){
  const wrap = document.getElementById('cat-list');
  if(!wrap) return;
  if(!DB.categories.length){ wrap.innerHTML = `<div class="card"><div class="card-body tbl-empty">Koi category nahi hai — "+ Add Category" par click karein.</div></div>`; return; }
  wrap.innerHTML = DB.categories.map(c=>{
    const subs = subCatsOf(c.id);
    const prodCount = DB.catalog.filter(p=>p.categoryId===c.id).length;
    return `<div class="card">
      <div class="card-hdr">
        <div class="card-hdr-title">${c.name} <span class="badge badge-gray" style="margin-left:6px;">${prodCount} product(s)</span></div>
        <div style="display:flex;gap:6px;">
          <button class="btn btn-outline btn-xs" onclick="openAddSubcategory('${c.id}')">+ Sub-category</button>
          <button class="btn btn-red btn-xs" onclick="deleteCategory('${c.id}')">Delete</button>
        </div>
      </div>
      <div class="card-body">
        ${subs.length ? `<div class="chip-list">${subs.map(s=>`<span class="cat-chip">${s.name} <span class="del" onclick="deleteSubcategory('${s.id}')">✕</span></span>`).join('')}</div>` : `<div style="font-size:12px;color:var(--muted);">Is category me abhi koi sub-category nahi hai.</div>`}
      </div>
    </div>`;
  }).join('');
}
function openAddCategory(){ document.getElementById('ncat-name').value=''; openModal('modal-category'); }
function saveCategory(){
  const name = document.getElementById('ncat-name').value.trim();
  if(!name){ toast('Please enter category name','err'); return; }
  if(DB.categories.some(c=>c.name.toLowerCase()===name.toLowerCase())){ toast('This category already exists','err'); return; }
  DB.counters.cat++;
  DB.categories.push({id:'CAT'+pad(DB.counters.cat,3), name});
  saveDB(DB); closeModal('modal-category'); renderCategories();
  toast('Category "'+name+'" added', 'ok');
}
function deleteCategory(id){
  if(DB.catalog.some(p=>p.categoryId===id)){ toast('Cannot delete — products exist in this category','err'); return; }
  DB.categories = DB.categories.filter(c=>c.id!==id);
  DB.subcategories = DB.subcategories.filter(s=>s.categoryId!==id);
  saveDB(DB); renderCategories();
  toast('Category deleted', 'ok');
}
function openAddSubcategory(catId){
  document.getElementById('nsub-cat-id').value = catId;
  document.getElementById('nsub-cat-label').textContent = catName(catId);
  document.getElementById('nsub-name').value = '';
  openModal('modal-subcategory');
}
function saveSubcategory(){
  const catId = document.getElementById('nsub-cat-id').value;
  const name = document.getElementById('nsub-name').value.trim();
  if(!name){ toast('Please enter sub-category name','err'); return; }
  DB.counters.sub++;
  DB.subcategories.push({id:'SUB'+pad(DB.counters.sub,3), categoryId:catId, name});
  saveDB(DB); closeModal('modal-subcategory'); renderCategories();
  toast('Sub-category "'+name+'" added', 'ok');
}
function deleteSubcategory(id){
  if(DB.catalog.some(p=>p.subCategoryId===id)){ toast('Cannot delete — products exist in this sub-category','err'); return; }
  DB.subcategories = DB.subcategories.filter(s=>s.id!==id);
  saveDB(DB); renderCategories();
  toast('Sub-category deleted', 'ok');
}

// ════════════════════════════════════════════════
// PRODUCT CATALOG — master products with parts (BOM)
// ════════════════════════════════════════════════
function tplCatalog_old(){
  if(!DB.categories.length){
    return `<div class="alert alert-warn">⚠️ Pehle kam se kam ek Category banayein, tab hi Product Catalog me product add kar payenge. <button class="btn btn-yellow btn-xs" style="margin-left:8px;" onclick="showScreen('a-categories')">Go to Categories →</button></div>`;
  }
  return `
  <div class="filter-row">
    <div class="search-box">🔍 <input type="text" id="catlg-search" placeholder="Search product code or name…" oninput="renderCatalog()"></div>
    <select class="filter-select" id="catlg-filter-cat" onchange="renderCatalog()"><option value="">All Categories</option>${DB.categories.map(c=>`<option value="${c.id}">${c.name}</option>`).join('')}</select>
  </div>
  <div class="card"><div class="tbl-wrap"><table>
    <thead><tr><th></th><th>Product Code</th><th>Product Name</th><th>Category</th><th>Sub-Category</th><th>Model No</th><th>Parts</th><th></th></tr></thead>
    <tbody id="catalog-body"></tbody>
  </table></div></div>`;
}
function renderCatalog_old(){
  const body = document.getElementById('catalog-body');
  if(!body) return;
  let list = DB.catalog.slice();
  const q = (document.getElementById('catlg-search')?.value||'').toLowerCase();
  const catF = document.getElementById('catlg-filter-cat')?.value||'';
  if(q) list = list.filter(p=>p.code.toLowerCase().includes(q) || p.name.toLowerCase().includes(q));
  if(catF) list = list.filter(p=>p.categoryId===catF);
  body.innerHTML = list.map(p=>`
    <tr>
      <td>${p.photo?`<img src="${p.photo}" class="thumb" style="width:44px;height:44px;" onclick="showImg('${p.photo}')">`:'—'}</td>
      <td><strong>${p.code}</strong></td>
      <td>${p.name}</td>
      <td><span class="badge badge-blue">${catName(p.categoryId)}</span></td>
      <td>${subCatName(p.subCategoryId)}</td>
      <td>${p.modelNo||'—'}</td>
      <td style="text-align:center;">${p.parts.length}</td>
      <td style="display:flex;gap:6px;"><button class="btn btn-outline btn-xs" onclick="viewCatalogProduct('${p.id}')">View</button><button class="btn btn-red btn-xs" onclick="deleteCatalogProduct('${p.id}')">✕</button></td>
    </tr>`).join('') || `<tr><td colspan="8" class="tbl-empty">Catalog abhi khali hai — "+ Add Product" se ek product add karein</td></tr>`;
}
function catSelectChanged_old(prefix){
  const catId = document.getElementById(prefix+'-cat').value;
  const subSel = document.getElementById(prefix+'-sub');
  subSel.innerHTML = '<option value="">Select Sub-category</option>' + subCatsOf(catId).map(s=>`<option value="${s.id}">${s.name}</option>`).join('');
}
function openAddCatalogProduct_old(){
  document.getElementById('cp-id').value='';
  document.getElementById('cp-code').value='';
  document.getElementById('cp-name').value='';
  document.getElementById('cp-model').value='';
  document.getElementById('cp-cat').innerHTML = '<option value="">Select Category</option>' + DB.categories.map(c=>`<option value="${c.id}">${c.name}</option>`).join('');
  document.getElementById('cp-cat').value='';
  catSelectChanged('cp');
  document.getElementById('cp-photo-input').dataset.b64='';
  document.getElementById('cp-photo-preview').innerHTML='';
  document.getElementById('cp-parts-rows').innerHTML='';
  addCatalogPartRow();
  document.querySelector('#modal-catalog-product .modal-hdr h3').textContent = '🧩 Add Product to Catalog';
  openModal('modal-catalog-product');
}
function addCatalogPartRow_old(p){
  const row = document.createElement('div');
  row.className = 'part-row-card';
  const photoId = 'cpp-photo-'+Math.random().toString(36).slice(2,8);
  row.innerHTML = `
    <div>
      <input type="file" accept="image/*" id="${photoId}" style="display:none;" onchange="handlePhoto(this,'${photoId}-prev')">
      <div id="${photoId}-prev" onclick="document.getElementById('${photoId}').click()">${p&&p.photo?`<img src="${p.photo}" class="prc-photo">`:`<div class="prc-photo-empty">📷 Photo</div>`}</div>
    </div>
    <div class="field"><label class="lbl">Part Name</label><input type="text" class="cpp-name" value="${p?p.name:''}" placeholder="e.g. Compressor"></div>
    <div class="field"><label class="lbl">Part S.No / Code</label><input type="text" class="cpp-partno" value="${p?p.partNo||'':''}" placeholder="e.g. CMP-1234"></div>
    <div class="field"><label class="lbl">Qty</label><input type="number" class="cpp-qty" value="${p&&p.qty?p.qty:1}" min="1"></div>
    <button type="button" class="btn btn-red btn-xs" onclick="this.closest('.part-row-card').remove()">✕</button>
    <div class="field" style="grid-column:2 / -1;"><label class="lbl">Part Details</label><textarea class="cpp-details" rows="1" placeholder="Spec / notes">${p?p.details||'':''}</textarea></div>`;
  document.getElementById('cp-parts-rows').appendChild(row);
  if(p && p.photo){ document.getElementById(photoId).dataset.b64 = p.photo; }
}
function saveCatalogProduct_old(){
  const id = document.getElementById('cp-id').value;
  const code = document.getElementById('cp-code').value.trim();
  const name = document.getElementById('cp-name').value.trim();
  const categoryId = document.getElementById('cp-cat').value;
  const subCategoryId = document.getElementById('cp-sub').value;
  const modelNo = document.getElementById('cp-model').value.trim();
  const photo = document.getElementById('cp-photo-input').dataset.b64 || (id ? (DB.catalog.find(p=>p.id===id)||{}).photo : null) || null;
  if(!code || !name || !categoryId){ toast('Please fill product code, name and category','err'); return; }
  const rows = document.querySelectorAll('#cp-parts-rows .part-row-card');
  const parts = [];
  rows.forEach((r,i)=>{
    const pname = r.querySelector('.cpp-name').value.trim();
    if(!pname) return;
    const partNo = r.querySelector('.cpp-partno').value.trim();
    const qty = parseInt(r.querySelector('.cpp-qty').value,10)||1;
    const details = r.querySelector('.cpp-details').value.trim();
    const fileInput = r.querySelector('input[type=file]');
    const ppp = fileInput ? (fileInput.dataset.b64||'') : '';
    parts.push({id:'PT'+Date.now()+i, name:pname, partNo, manufacturer:'', photo: ppp||null, details, qty});
  });
  if(!parts.length){ toast('Please add at least one part','err'); return; }
  if(id){
    const p = DB.catalog.find(x=>x.id===id);
    Object.assign(p, {code, name, categoryId, subCategoryId, modelNo, photo, parts});
    toast('Product "'+name+'" updated', 'ok');
  } else {
    if(DB.catalog.some(p=>p.code.toLowerCase()===code.toLowerCase())){ toast('This product code already exists','err'); return; }
    DB.counters.prd++;
    DB.catalog.push({id:'PRD'+pad(DB.counters.prd,3), code, name, categoryId, subCategoryId, modelNo, photo, parts});
    toast('Product "'+name+'" added to catalog with '+parts.length+' part(s)', 'ok');
  }
  saveDB(DB); closeModal('modal-catalog-product'); renderCatalog();
}
function editCatalogProduct_old(id){
  const p = DB.catalog.find(x=>x.id===id);
  if(!p) return;
  closeModal('modal-catalog-detail');
  document.getElementById('cp-id').value = p.id;
  document.getElementById('cp-code').value = p.code;
  document.getElementById('cp-name').value = p.name;
  document.getElementById('cp-model').value = p.modelNo||'';
  document.getElementById('cp-cat').innerHTML = '<option value="">Select Category</option>' + DB.categories.map(c=>`<option value="${c.id}">${c.name}</option>`).join('');
  document.getElementById('cp-cat').value = p.categoryId;
  catSelectChanged('cp');
  document.getElementById('cp-sub').value = p.subCategoryId||'';
  document.getElementById('cp-photo-input').dataset.b64 = p.photo||'';
  document.getElementById('cp-photo-preview').innerHTML = p.photo?`<img src="${p.photo}">`:'';
  document.getElementById('cp-parts-rows').innerHTML='';
  p.parts.forEach(pt=>addCatalogPartRow(pt));
  document.querySelector('#modal-catalog-product .modal-hdr h3').textContent = '🧩 Edit Product — '+p.name;
  openModal('modal-catalog-product');
}
function viewCatalogProduct_old(id){
  const p = DB.catalog.find(x=>x.id===id);
  if(!p) return;
  document.getElementById('catalog-detail-title').textContent = '🧩 '+p.code+' — '+p.name;
  document.getElementById('catalog-detail-body').innerHTML = `
    <div class="detail-grid">
      <div class="detail-item"><div class="detail-label">Category</div><div class="detail-val">${catName(p.categoryId)}</div></div>
      <div class="detail-item"><div class="detail-label">Sub-Category</div><div class="detail-val">${subCatName(p.subCategoryId)}</div></div>
      <div class="detail-item"><div class="detail-label">Model No</div><div class="detail-val">${p.modelNo||'—'}</div></div>
      <div class="detail-item"><div class="detail-label">Total Parts</div><div class="detail-val">${p.parts.length}</div></div>
    </div>
    <div class="section-title">🧩 Parts Used In This Product</div>
    ${p.parts.map(pt=>`
      <div class="part-view-card">
        ${pt.photo?`<img src="${pt.photo}" onclick="showImg('${pt.photo}')">`:`<div class="pv-empty">No Photo</div>`}
        <div>
          <div class="pv-name">${pt.name} ${pt.qty>1?`<span class="badge badge-gray">×${pt.qty}</span>`:''}</div>
          <div class="pv-meta">S.No / Code: ${pt.partNo||'—'}</div>
          ${pt.details?`<div class="pv-details">${pt.details}</div>`:''}
        </div>
      </div>`).join('')}
    <button class="btn btn-yellow btn-sm" style="margin-top:8px;" onclick="editCatalogProduct('${p.id}')">✏️ Edit Product</button>`;
  openModal('modal-catalog-detail');
}
function deleteCatalogProduct_old(id){
  if(DB.products.some(s=>s.catalogId===id)){ toast('Cannot delete — serial numbers already generated for this product','err'); return; }
  DB.catalog = DB.catalog.filter(p=>p.id!==id);
  saveDB(DB); renderCatalog();
  toast('Product removed from catalog', 'ok');
}

// ════════════════════════════════════════════════
// BULK SERIAL NUMBER + QR GENERATOR
// ════════════════════════════════════════════════
function tplBulkGen(){
  if(!DB.catalog.length){
    return `<div class="alert alert-warn">⚠️ Pehle Product Catalog me kam se kam ek product add karein. <button class="btn btn-yellow btn-xs" style="margin-left:8px;" onclick="showScreen('a-catalog')">Go to Catalog →</button></div>`;
  }
  return `
  <div class="card">
    <div class="card-hdr"><div class="card-hdr-title">Generate Serial Numbers</div></div>
    <div class="card-body">
      <div class="form-grid cols3">
        <div class="field"><label class="lbl">Category *</label><select id="bg-cat" onchange="catSelectChanged('bg');bgProductChanged();"></select></div>
        <div class="field"><label class="lbl">Sub-Category</label><select id="bg-sub" onchange="bgProductChanged()"></select></div>
        <div class="field"><label class="lbl">Product *</label><select id="bg-prod" onchange="bgUpdateHint()"></select></div>
        <div class="field"><label class="lbl">Bill No *</label><input type="text" id="bg-bill" placeholder="e.g. BILL-2026-101"></div>
        <div class="field"><label class="lbl">Last Serial No *</label><input type="text" id="bg-lastserial" placeholder="e.g. SN20260066" oninput="bgUpdateHint()"></div>
        <div class="field"><label class="lbl">Count (kitne generate karne hain) *</label><input type="number" id="bg-count" min="1" value="1" oninput="bgUpdateHint()"></div>
        <div class="field"><label class="lbl">City</label><input type="text" id="bg-city" placeholder="e.g. Indore"></div>
        <div class="field"><label class="lbl">State</label><input type="text" id="bg-state" placeholder="e.g. Madhya Pradesh"></div>
        <div class="field"><label class="lbl">Dealer</label><input type="text" id="bg-dealer" placeholder="e.g. Indore Service Hub"></div>
        <div class="field"><label class="lbl">Status</label><select id="bg-status">${['In Stock','Dispatched','Installed','In Service'].map(s=>`<option>${s}</option>`).join('')}</select></div>
      </div>
      <div id="bg-preview-hint" style="font-size:11.5px;color:var(--muted);margin-top:6px;"></div>
      <button class="btn btn-yellow" style="margin-top:14px;" onclick="generateBulkSerials()">⚡ Generate Serial Numbers &amp; QR</button>
    </div>
  </div>
  <div id="bg-result"></div>`;
}
function initBulkGen(){
  const catSel = document.getElementById('bg-cat');
  if(!catSel) return;
  catSel.innerHTML = '<option value="">Select Category</option>' + DB.categories.map(c=>`<option value="${c.id}">${c.name}</option>`).join('');
  catSelectChanged('bg');
  bgProductChanged();
}
function bgProductChanged(){
  const catId = document.getElementById('bg-cat').value;
  const subId = document.getElementById('bg-sub').value;
  const prodSel = document.getElementById('bg-prod');
  const list = catalogOf(catId, subId);
  prodSel.innerHTML = '<option value="">Select Product</option>' + list.map(p=>`<option value="${p.id}">${p.code} — ${p.name}</option>`).join('');
  bgUpdateHint();
}
function incrementSerial(serial, step){
  const m = serial.match(/^(.*?)(\d+)$/);
  if(!m) return serial + step;
  const prefix = m[1], numStr = m[2];
  const num = parseInt(numStr,10) + step;
  return prefix + String(num).padStart(numStr.length,'0');
}
function bgUpdateHint(){
  const hint = document.getElementById('bg-preview-hint');
  if(!hint) return;
  const last = document.getElementById('bg-lastserial').value.trim();
  const count = parseInt(document.getElementById('bg-count').value,10)||0;
  if(!last || !count){ hint.textContent=''; return; }
  hint.textContent = `Generate hoga: ${incrementSerial(last,1)} → ${incrementSerial(last,count)}  (total ${count} serial)`;
}
function generateBulkSerials(){
  const catId = document.getElementById('bg-cat').value;
  const prodId = document.getElementById('bg-prod').value;
  const bill = document.getElementById('bg-bill').value.trim();
  const last = document.getElementById('bg-lastserial').value.trim();
  const count = parseInt(document.getElementById('bg-count').value,10)||0;
  const city = document.getElementById('bg-city').value.trim();
  const state = document.getElementById('bg-state').value.trim();
  const dealer = document.getElementById('bg-dealer').value.trim();
  const status = document.getElementById('bg-status').value;
  if(!catId || !prodId || !bill || !last || !count){ toast('Please fill Category, Product, Bill No, Last Serial and Count','err'); return; }
  if(count>500){ toast('Ek baar me 500 se zyada serial generate na karein','err'); return; }
  const catalogProd = DB.catalog.find(p=>p.id===prodId);
  const today = new Date().toISOString().slice(0,10);
  const generated = [];
  let cursor = last;
  for(let i=0;i<count;i++){
    cursor = incrementSerial(cursor,1);
    if(DB.products.some(p=>p.serialNo===cursor)){ toast('Serial '+cursor+' already exists — generation stopped at '+generated.length,'err'); break; }
    const rec = {
      serialNo: cursor, billNo: bill, productCode: catalogProd.code, model: catalogProd.name, category: catName(catalogProd.categoryId),
      subCategory: subCatName(catalogProd.subCategoryId), modelNo: catalogProd.modelNo, catalogId: catalogProd.id,
      city, state, dealer, status,
      parts: catalogProd.parts.map(pt=>({name:pt.name, partNo:pt.partNo, manufacturer:pt.manufacturer||'', photo:pt.photo||null, details:pt.details||'', qty:pt.qty||1, status:'original', fittedOn:today, ticketId:null}))
    };
    DB.products.push(rec);
    generated.push(rec);
  }
  saveDB(DB);
  document.getElementById('bg-result').innerHTML = renderBulkGenResult(generated);
  if(generated.length) toast(generated.length+' serial number(s) generated for '+catalogProd.name, 'ok');
}
function renderBulkGenResult(list){
  if(!list.length) return '';
  return `
  <div class="card">
    <div class="card-hdr"><div class="card-hdr-title">✅ ${list.length} Serial(s) Generated</div>
      <button class="btn btn-outline btn-xs" onclick="showScreen('a-products')">View in Serial Records →</button></div>
    <div class="tbl-wrap"><table class="gen-preview-table">
      <thead><tr><th>SL</th><th>Bill No</th><th>Product Code</th><th>Product Name</th><th>Category</th><th>Model No</th><th>Serial No</th><th>City</th><th>State</th><th>Dealer</th><th>Status</th><th>QR</th></tr></thead>
      <tbody>${list.map((r,i)=>`<tr>
        <td>${i+1}</td><td>${r.billNo}</td><td>${r.productCode}</td><td>${r.model}</td><td>${r.category}</td><td>${r.modelNo||'—'}</td>
        <td><strong>${r.serialNo}</strong></td><td>${r.city||'—'}</td><td>${r.state||'—'}</td><td>${r.dealer||'—'}</td><td>${r.status}</td>
        <td><button class="btn btn-outline btn-xs" onclick="viewProduct('${r.serialNo}')">View QR</button></td>
      </tr>`).join('')}</tbody>
    </table></div>
  </div>`;
}

// ════════════════════════════════════════════════
// SERIAL RECORDS — every generated serial number
// ════════════════════════════════════════════════
const SERIAL_STATUSES = ['In Stock','Dispatched','Installed','In Service','Replaced','Scrapped'];
function tplProducts(){
  return `
  <div class="filter-row">
    <div class="search-box">🔍 <input type="text" id="prod-search" placeholder="Search serial no, bill no, product, dealer…" oninput="renderProducts()"></div>
    <select class="filter-select" id="prod-filter-cat" onchange="renderProducts()"><option value="">All Categories</option>${DB.categories.map(c=>`<option value="${c.name}">${c.name}</option>`).join('')}</select>
    <select class="filter-select" id="prod-filter-status" onchange="renderProducts()"><option value="">All Status</option>${SERIAL_STATUSES.map(s=>`<option>${s}</option>`).join('')}</select>
  </div>
  <div class="card"><div class="tbl-wrap"><table>
    <thead><tr><th>SL</th><th>Bill No</th><th>Product Code</th><th>Product Name</th><th>Category</th><th>Model No</th><th>Serial No</th><th>City</th><th>State</th><th>Dealer</th><th>Status</th><th></th></tr></thead>
    <tbody id="prod-body"></tbody>
  </table></div></div>`;
}
function renderProducts(){
  let list = DB.products.slice();
  const q = (document.getElementById('prod-search')?.value||'').toLowerCase();
  const catF = document.getElementById('prod-filter-cat')?.value||'';
  const stF = document.getElementById('prod-filter-status')?.value||'';
  if(q) list = list.filter(p=> (p.serialNo||'').toLowerCase().includes(q) || (p.billNo||'').toLowerCase().includes(q) || (p.model||'').toLowerCase().includes(q) || (p.dealer||'').toLowerCase().includes(q));
  if(catF) list = list.filter(p=>p.category===catF);
  if(stF) list = list.filter(p=>p.status===stF);
  document.getElementById('prod-body').innerHTML = list.map((p,i)=>`
    <tr>
      <td>${i+1}</td>
      <td>${p.billNo||'—'}</td>
      <td>${p.productCode||'—'}</td>
      <td>${p.model}</td>
      <td><span class="badge badge-blue">${p.category}</span></td>
      <td>${p.modelNo||'—'}</td>
      <td><strong>${p.serialNo}</strong></td>
      <td>${p.city||'—'}</td>
      <td>${p.state||'—'}</td>
      <td>${p.dealer||'—'}</td>
      <td><select class="status-select" onchange="updateSerialStatus('${p.serialNo}',this.value)">${SERIAL_STATUSES.map(s=>`<option ${p.status===s?'selected':''}>${s}</option>`).join('')}</select></td>
      <td><button class="btn btn-outline btn-xs" onclick="viewProduct('${p.serialNo}')">View →</button></td>
    </tr>`).join('') || `<tr><td colspan="12" class="tbl-empty">Koi serial record nahi hai — "Bulk Serial &amp; QR" se generate karein</td></tr>`;
}
function updateSerialStatus(serialNo, status){
  const p = getProduct(serialNo);
  if(!p) return;
  p.status = status;
  saveDB(DB);
  toast(serialNo+' marked '+status, 'ok');
}
function buildQRPayload(p){
  return `Serial:${p.serialNo}|Product:${p.model}|Code:${p.productCode||''}|Model:${p.modelNo||''}|Dealer:${p.dealer||''}`;
}
function viewProduct(serialNo){
  const p = getProduct(serialNo);
  if(!p){ toast('No record found for '+serialNo,'err'); return; }
  document.getElementById('prod-detail-title').textContent = '📦 '+p.serialNo+' — '+p.model;
  document.getElementById('prod-detail-body').innerHTML = `
    <div class="detail-grid">
      <div class="detail-item"><div class="detail-label">Bill No</div><div class="detail-val">${p.billNo||'—'}</div></div>
      <div class="detail-item"><div class="detail-label">Product Code</div><div class="detail-val">${p.productCode||'—'}</div></div>
      <div class="detail-item"><div class="detail-label">Category</div><div class="detail-val">${p.category}</div></div>
      <div class="detail-item"><div class="detail-label">Sub-Category</div><div class="detail-val">${p.subCategory||'—'}</div></div>
      <div class="detail-item"><div class="detail-label">Model No</div><div class="detail-val">${p.modelNo||'—'}</div></div>
      <div class="detail-item"><div class="detail-label">Status</div><div class="detail-val">${p.status||'—'}</div></div>
      <div class="detail-item"><div class="detail-label">City / State</div><div class="detail-val">${p.city||'—'}${p.state?', '+p.state:''}</div></div>
      <div class="detail-item"><div class="detail-label">Dealer</div><div class="detail-val">${p.dealer||'—'}</div></div>
    </div>
    <div class="section-title">🔳 QR Code</div>
    <div class="qr-box" style="max-width:220px;">
      <div class="qr-canvas-wrap" id="qr-render-target"></div>
      <div class="qr-cap">${p.serialNo}</div>
      <button class="btn btn-outline btn-xs" onclick="downloadQR('${p.serialNo}')">⬇ Download QR</button>
    </div>
    <div class="section-title">🧩 Parts Used In This Product</div>
    ${p.parts.map(pt=>`
      <div class="part-view-card">
        ${pt.photo?`<img src="${pt.photo}" onclick="showImg('${pt.photo}')">`:`<div class="pv-empty">No Photo</div>`}
        <div>
          <div class="pv-name">${pt.name} ${pt.qty>1?`<span class="badge badge-gray">×${pt.qty}</span>`:''} ${pt.status==='replaced'?'<span class="badge badge-red">Replaced</span>':pt.status==='current'?'<span class="badge badge-green">Current</span>':'<span class="badge badge-gray">Original</span>'}</div>
          <div class="pv-meta">S.No / Code: ${pt.partNo||'—'}${pt.manufacturer?' · '+pt.manufacturer:''} · Fitted: ${fmtDate(pt.fittedOn)}</div>
          ${pt.details?`<div class="pv-details">${pt.details}</div>`:''}
        </div>
      </div>`).join('')}
  `;
  openModal('modal-product-detail');
  setTimeout(()=>{
    const t = document.getElementById('qr-render-target');
    if(t && window.QRCode){ t.innerHTML=''; new QRCode(t, {text: buildQRPayload(p), width:150, height:150, colorDark:'#0A0A0A', colorLight:'#ffffff'}); }
  }, 30);
}
function downloadQR(serialNo){
  const t = document.getElementById('qr-render-target');
  const img = t?.querySelector('img'); const canvas = t?.querySelector('canvas');
  const src = img && img.src ? img.src : (canvas ? canvas.toDataURL('image/png') : null);
  if(!src){ toast('QR abhi ready nahi hai','err'); return; }
  const a = document.createElement('a'); a.href=src; a.download = serialNo+'_QR.png'; a.click();
}
function exportSerialsCSV(){
  if(!DB.products.length){ toast('No serial records to export','err'); return; }
  const headers = ['SL','Bill No','Product Code','Product Name','Category','Model No','Serial No','City','State','Dealer','Status'];
  const rows = DB.products.map((p,i)=>[i+1,p.billNo||'',p.productCode||'',p.model,p.category,p.modelNo||'',p.serialNo,p.city||'',p.state||'',p.dealer||'',p.status||'']);
  const csv = [headers.join(','), ...rows.map(r=>r.map(v=>`"${String(v).replace(/"/g,'""')}"`).join(','))].join('\n');
  const blob = new Blob([csv], {type:'text/csv'});
  const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'serial_records.csv'; a.click();
  toast('Serial records exported', 'ok');
}

function openAddEngineer(fixedSC){
  const field = document.getElementById('neng-sc-field');
  const sel = document.getElementById('neng-sc');
  if(fixedSC){
    field.style.display='none';
    sel.innerHTML = `<option value="${fixedSC}">${scName(fixedSC)}</option>`;
    sel.value = fixedSC;
  } else {
    field.style.display='flex';
    sel.innerHTML = DB.serviceCenters.map(s=>`<option value="${s.id}">${s.name}</option>`).join('');
  }
  openModal('modal-eng');
}

function saveEngineer(){
  const scId = document.getElementById('neng-sc').value;
  const name = document.getElementById('neng-name').value.trim();
  const mobile = document.getElementById('neng-mobile').value.trim();
  const password = document.getElementById('neng-pass').value.trim();
  if(!scId||!name||!mobile||!password){ toast('Please fill all required fields','err'); return; }
  DB.counters.eng++;
  const id = 'ENG' + pad(DB.counters.eng,3);
  DB.engineers.push({id,scId,name,mobile,email:document.getElementById('neng-email').value.trim(),spec:document.getElementById('neng-spec').value,password,status:'active'});
  saveDB(DB);
  closeModal('modal-eng');
  ['neng-name','neng-mobile','neng-email','neng-pass'].forEach(id=>document.getElementById(id).value='');
  if(currentUser.role==='admin') renderEngineers('admin'); else renderEngineers('sc');
  populateLoginSelects();
  toast('Engineer "'+name+'" registered! Login ID: '+id, 'ok');
}

// ════════════════════════════════════════════════
// CREATE TICKET (admin)
// ════════════════════════════════════════════════
function openCreateTicket(){
  document.getElementById('ntk-sc').innerHTML = `<option value="">— Assign later —</option>` + DB.serviceCenters.map(s=>`<option value="${s.id}">${s.name}</option>`).join('');
  ['ntk-serial','ntk-name','ntk-mobile','ntk-address','ntk-issue'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('ntk-priority').value='normal';
  document.getElementById('ntk-parts-info').innerHTML='';
  document.getElementById('ntk-bill-preview').innerHTML='';
  document.getElementById('ntk-bill-input').value='';
  document.getElementById('ntk-bill-input').removeAttribute('data-b64');
  openModal('modal-ticket');
}

// Looks up the Product Registry for a serial no and renders the current-fitted-parts panel
function checkPartsInfo(inputId, targetDivId){
  const serial = document.getElementById(inputId).value.trim();
  const target = document.getElementById(targetDivId);
  if(!serial){ target.innerHTML=''; return; }
  target.innerHTML = renderPartsInfoPanel(serial);
}

function saveTicket(){
  const serial = document.getElementById('ntk-serial').value.trim();
  const name = document.getElementById('ntk-name').value.trim();
  const mobile = document.getElementById('ntk-mobile').value.trim();
  const address = document.getElementById('ntk-address').value.trim();
  const issue = document.getElementById('ntk-issue').value.trim();
  const scId = document.getElementById('ntk-sc').value || null;
  const priority = document.getElementById('ntk-priority').value;
  if(!serial||!name||!mobile||!address||!issue){ toast('Please fill all required fields','err'); return; }
  DB.counters.tkt++;
  const id = 'TKT' + pad(DB.counters.tkt,4);
  const today = new Date().toISOString().slice(0,10);
  const billPhoto = document.getElementById('ntk-bill-input').dataset.b64 || null;

  const timeline = [{status:'New', note:'Ticket created by Admin', by:'Admin', date:today}];
  let status = 'new';
  if(scId){
    timeline.push({status:'Assigned to Service Center', note:'Assigned to '+scName(scId), by:'Admin', date:today});
    status = 'sc_assigned';
  }
  DB.tickets.push({
    id, serialNo:serial, customerName:name, customerMobile:mobile, customerAddress:address,
    billPhoto, issueDetail:issue, createdOn:today, createdBy:'Admin', priority,
    scId, scAssignedOn: scId?today:null, engId:null, engAssignedOn:null,
    status, timeline, feedback:[],
    part:{needed:false,name:'',photo:null,details:'',warranty:'',companyStatus:'',companyNote:'',companyDecisionOn:'',requestedOn:'',requestedBy:'',replacedOn:'',replacementNote:'',oldPartTracking:[]},
    closedOn:null
  });
  saveDB(DB);
  closeModal('modal-ticket');
  toast('Ticket '+id+' created successfully!', 'ok');
  showScreen('a-tickets');
}

// ════════════════════════════════════════════════
// EDIT TICKET (admin — full access)
// ════════════════════════════════════════════════
let editingTicketId = null;
function openEditTicket(id){
  const t = DB.tickets.find(x=>x.id===id);
  if(!t) return;
  editingTicketId = id;
  document.getElementById('etk-serial').value = t.serialNo;
  document.getElementById('etk-name').value = t.customerName;
  document.getElementById('etk-mobile').value = t.customerMobile;
  document.getElementById('etk-address').value = t.customerAddress;
  document.getElementById('etk-issue').value = t.issueDetail;
  document.getElementById('etk-priority').value = t.priority || 'normal';
  document.getElementById('etk-parts-info').innerHTML = renderPartsInfoPanel(t.serialNo);
  document.getElementById('etk-sc').innerHTML = `<option value="">— Unassigned —</option>` + DB.serviceCenters.map(s=>`<option value="${s.id}" ${s.id===t.scId?'selected':''}>${s.name}</option>`).join('');
  onEditScChange(t.engId);
  document.getElementById('etk-bill-preview').innerHTML = t.billPhoto ? `<img src="${t.billPhoto}">` : '';
  document.getElementById('etk-bill-input').value='';
  document.getElementById('etk-bill-input').removeAttribute('data-b64');
  closeModal('modal-detail');
  openModal('modal-edit-ticket');
}
function onEditScChange(preselectEngId){
  const scId = document.getElementById('etk-sc').value;
  const engs = scId ? DB.engineers.filter(e=>e.scId===scId) : [];
  document.getElementById('etk-eng').innerHTML = `<option value="">— Unassigned —</option>` + engs.map(e=>`<option value="${e.id}" ${e.id===preselectEngId?'selected':''}>${e.name} (${e.spec})</option>`).join('');
}
function saveEditTicket(){
  const t = DB.tickets.find(x=>x.id===editingTicketId);
  if(!t) return;
  const serial = document.getElementById('etk-serial').value.trim();
  const name = document.getElementById('etk-name').value.trim();
  const mobile = document.getElementById('etk-mobile').value.trim();
  const address = document.getElementById('etk-address').value.trim();
  const issue = document.getElementById('etk-issue').value.trim();
  if(!serial||!name||!mobile||!address||!issue){ toast('Please fill all required fields','err'); return; }
  const today = new Date().toISOString().slice(0,10);
  const newScId = document.getElementById('etk-sc').value || null;
  const newEngId = document.getElementById('etk-eng').value || null;
  const newBill = document.getElementById('etk-bill-input').dataset.b64;

  t.serialNo = serial; t.customerName = name; t.customerMobile = mobile;
  t.customerAddress = address; t.issueDetail = issue;
  t.priority = document.getElementById('etk-priority').value;
  if(newBill) t.billPhoto = newBill;

  if(newScId !== t.scId){
    t.scId = newScId; t.scAssignedOn = newScId ? today : null;
    if(!newScId){ t.engId=null; t.engAssignedOn=null; t.status='new'; }
    else if(t.status==='new') t.status='sc_assigned';
  }
  if(newEngId !== t.engId){
    t.engId = newEngId; t.engAssignedOn = newEngId ? today : null;
    if(newEngId && t.status==='sc_assigned') t.status='engineer_assigned';
    if(!newEngId && t.status==='engineer_assigned') t.status='sc_assigned';
  }
  t.timeline.push({status:'Ticket Details Updated', note:'Details edited by Admin', by:'Admin', date:today});
  saveDB(DB);
  closeModal('modal-edit-ticket');
  toast('Ticket '+t.id+' updated successfully!', 'ok');
  refreshAllViews();
}

// ════════════════════════════════════════════════
// ENGINEER — TICKET CARD VIEW (app style)
// ════════════════════════════════════════════════
function tplEngineerTickets(){
  return `<div class="eng-shell">
    <div class="filter-row">
      <select class="filter-select" style="flex:1;" id="et-status" onchange="renderEngineerTickets()">
        <option value="">All My Tickets</option>
        <option value="engineer_assigned">Newly Assigned</option>
        <option value="in_progress">In Progress</option>
        <option value="part_pending">Waiting on Part Approval</option>
        <option value="part_approved">Part Approved — To Fit</option>
        <option value="part_replaced">Part Replaced</option>
        <option value="closed">Closed</option>
      </select>
    </div>
    <div id="et-list"></div>
  </div>`;
}
function renderEngineerTickets(){
  let list = DB.tickets.filter(t=>t.engId===currentUser.id);
  const st = document.getElementById('et-status')?.value||'';
  if(st) list = list.filter(t=>t.status===st);
  list = list.slice().reverse();
  document.getElementById('et-list').innerHTML = list.map(t=>`
    <div class="tkt-card" style="${t.priority==='urgent'?'border-left-color:var(--red);':''}" onclick="openTicketDetail('${t.id}')">
      <div class="tkt-card-top">
        <div>
          <div class="tkt-card-id">${t.id} · ${t.serialNo}</div>
          <div class="tkt-card-name">${t.customerName}</div>
        </div>
        <div style="text-align:right;">${statusBadge(t.status)}${t.priority==='urgent'?'<br><span class="badge badge-urgent" style="margin-top:4px;">⚡ Urgent</span>':''}</div>
      </div>
      <div class="tkt-card-meta">📞 ${t.customerMobile} &nbsp;·&nbsp; 📍 ${t.customerAddress}</div>
      <div class="tkt-card-issue">${t.issueDetail}</div>
    </div>`).join('') || `<div class="tbl-empty">No tickets in this filter</div>`;
}

// ════════════════════════════════════════════════
// TICKET DETAIL (shared modal, role-aware actions)
// ════════════════════════════════════════════════
let detailTicketId = null;
let detailActiveTab = 'overview';

function openTicketDetail(id){
  const t = DB.tickets.find(x=>x.id===id);
  if(!t) return;
  detailTicketId = id;
  detailActiveTab = 'overview';
  document.getElementById('detail-title').textContent = t.id + ' — ' + t.customerName;
  document.querySelectorAll('#modal-detail .dtab').forEach(d=>d.classList.toggle('active', d.dataset.dtab==='overview'));
  renderDetailHeaderStrip(t);
  document.getElementById('detail-body').innerHTML = renderTabContent(t, 'overview');
  openModal('modal-detail');
}

function switchDetailTab(tab){
  detailActiveTab = tab;
  document.querySelectorAll('#modal-detail .dtab').forEach(d=>d.classList.toggle('active', d.dataset.dtab===tab));
  const t = DB.tickets.find(x=>x.id===detailTicketId);
  if(!t) return;
  document.getElementById('detail-body').innerHTML = renderTabContent(t, tab);
}

function renderDetailHeaderStrip(t){
  document.getElementById('detail-hdr-strip').innerHTML = `
    ${statusBadge(t.status)}
    ${t.priority==='urgent'?'<span class="badge badge-urgent">⚡ Urgent</span>':''}
    <span class="dhdr-meta">Serial: <strong>${t.serialNo}</strong> &nbsp;·&nbsp; ${scName(t.scId)} &nbsp;·&nbsp; ${engName(t.engId)}</span>
  `;
}

function renderTabContent(t, tab){
  if(tab==='overview') return renderOverviewTab(t);
  if(tab==='parts') return renderPartsTab(t);
  if(tab==='timeline') return renderTimelineTab(t);
  return renderActionsTab(t);
}

function renderPartsTab(t){
  let html = `<div class="section-title" style="border-top:none;padding-top:0;margin-top:0;">📦 Manufacturer Parts — Serial ${t.serialNo}</div>`;
  html += renderPartsInfoPanel(t.serialNo);
  if(currentUser.role==='admin' && !getProduct(t.serialNo)){
    html += `<button class="btn btn-yellow btn-sm" style="margin-top:12px;" onclick="closeModal('modal-detail');showScreen('a-bulkgen');toast('Select this ticket\\'s product & generate serial ${t.serialNo} from here','ok');">+ Register This Product's Serial</button>`;
  }
  return html;
}

function renderOverviewTab(t){
  let html = `
  <div class="kv-list">
    <div class="kv-row"><div class="kv-key">Customer</div><div class="kv-val">${t.customerName}</div></div>
    <div class="kv-row"><div class="kv-key">Mobile</div><div class="kv-val">${t.customerMobile}</div></div>
    <div class="kv-row"><div class="kv-key">Address</div><div class="kv-val">${t.customerAddress}</div></div>
    <div class="kv-row"><div class="kv-key">Issue Reported</div><div class="kv-val">${t.issueDetail}</div></div>
    <div class="kv-row"><div class="kv-key">Created On</div><div class="kv-val">${fmtDate(t.createdOn)}</div></div>
  </div>

  <div class="section-title" style="border-top:none;padding-top:0;margin-top:16px;">📄 Bill / Purchase Photo</div>
  ${t.billPhoto ? `<img class="thumb" src="${t.billPhoto}" onclick="showImg('${t.billPhoto}')">` : `<div class="photo-missing">📄<br>No bill photo uploaded</div>`}
  `;

  if(t.part && t.part.needed){
    html += `<div class="section-title">🔧 Part Replacement</div>
    <div class="kv-list">
      <div class="kv-row"><div class="kv-key">Part</div><div class="kv-val">${t.part.name}</div></div>
      <div class="kv-row"><div class="kv-key">Warranty Claimed</div><div class="kv-val">${t.part.warranty==='yes'?'Yes':'No'}</div></div>
      <div class="kv-row"><div class="kv-key">Details</div><div class="kv-val">${t.part.details}</div></div>
      <div class="kv-row"><div class="kv-key">Company Approval</div><div class="kv-val">${
        t.part.companyStatus==='approved'?'<span class="badge badge-green">Approved</span>':
        t.part.companyStatus==='rejected'?'<span class="badge badge-red">Rejected</span>':
        '<span class="badge badge-purple">Pending Review</span>'}</div></div>
      ${t.part.companyNote ? `<div class="kv-row"><div class="kv-key">Approval Note</div><div class="kv-val">${t.part.companyNote}</div></div>` : ''}
      ${t.part.replacedOn ? `<div class="kv-row"><div class="kv-key">Replaced On</div><div class="kv-val">${fmtDate(t.part.replacedOn)}</div></div>` : ''}
      ${t.part.replacementNote ? `<div class="kv-row"><div class="kv-key">Replacement Notes</div><div class="kv-val">${t.part.replacementNote}</div></div>` : ''}
    </div>
    <div style="margin-top:10px;"><div class="detail-label" style="margin-bottom:6px;">Part Photo</div>
      ${t.part.photo ? `<img class="thumb" src="${t.part.photo}" onclick="showImg('${t.part.photo}')">` : `<div class="photo-missing">📷<br>No part photo uploaded</div>`}
    </div>

    <div class="section-title">📦 Old Part Return Tracking (Service Center → Company)</div>
    <div class="timeline">
      ${t.part.oldPartTracking.length ? t.part.oldPartTracking.map(o=>`
        <div class="tl-item"><div class="tl-dotwrap"><div class="tl-dot" style="background:var(--blue);box-shadow:0 0 0 2px var(--blue);"></div><div class="tl-line"></div></div>
        <div class="tl-content"><div class="tl-title">${o.stage}</div><div class="tl-date">${fmtDate(o.date)}</div>${o.note?`<div class="tl-note">${o.note}</div>`:''}</div></div>
      `).join('') : `<div class="tbl-empty" style="padding:14px;">No return tracking entries yet</div>`}
    </div>`;
  }
  return html;
}

function renderTimelineTab(t){
  let html = `<div class="timeline">
    ${t.timeline.map(e=>`
      <div class="tl-item"><div class="tl-dotwrap"><div class="tl-dot"></div><div class="tl-line"></div></div>
      <div class="tl-content"><div class="tl-title">${e.status}</div><div class="tl-date">${fmtDate(e.date)} · by ${e.by}</div>${e.note?`<div class="tl-note">${e.note}</div>`:''}</div></div>
    `).join('')}
  </div>`;

  if(t.feedback.length){
    html += `<div class="section-title">💬 Engineer Feedback Log</div><div class="kv-list">`;
    t.feedback.forEach(f=>{
      html += `<div class="kv-row"><div class="kv-key">${fmtDate(f.date)}<br><span style="text-transform:none;font-weight:400;">${f.by}</span></div><div class="kv-val">${f.note}</div></div>`;
    });
    html += `</div>`;
  } else {
    html += `<div class="tbl-empty" style="padding:14px;">No feedback notes added yet</div>`;
  }
  return html;
}

function renderActionsTab(t){
  return `<div id="detail-actions">${renderActions(t)}</div>`;
}

function renderActions(t){
  const role = currentUser.role;
  let a = '';

  // ADMIN — full access to every control, at any stage
  if(role==='admin'){
    a += `<div style="margin-bottom:16px;"><button class="btn btn-outline btn-sm" onclick="openEditTicket('${t.id}')">✎ Edit Ticket Details</button></div>`;

    // Assign / Reassign Service Center
    a += `<div class="field" style="margin-bottom:8px;"><label class="lbl">${t.scId?'Reassign':'Assign'} Service Center</label>
      <select id="act-sc"><option value="">Select…</option>${DB.serviceCenters.map(s=>`<option value="${s.id}" ${s.id===t.scId?'selected':''}>${s.name}</option>`).join('')}</select></div>
      <button class="btn btn-yellow btn-sm" style="margin-bottom:16px;" onclick="assignSC('${t.id}')">${t.scId?'↺ Reassign':'Assign'} Service Center</button>`;

    // Assign / Reassign Engineer (once SC known)
    if(t.scId){
      const engs = DB.engineers.filter(e=>e.scId===t.scId);
      a += `<div class="field" style="margin-bottom:8px;"><label class="lbl">${t.engId?'Reassign':'Assign'} Engineer</label>
        <select id="act-eng">${engs.length?engs.map(e=>`<option value="${e.id}" ${e.id===t.engId?'selected':''}>${e.name} (${e.spec})</option>`).join(''):'<option value="">No engineers in this center</option>'}</select></div>
        <button class="btn btn-yellow btn-sm" style="margin-bottom:16px;" onclick="assignEngineer('${t.id}')" ${engs.length?'':'disabled'}>${t.engId?'↺ Reassign':'Assign'} Engineer</button>`;
    }

    // Admin note / feedback — always available
    a += `<div class="field" style="margin-bottom:8px;"><label class="lbl">Add Admin Note</label><textarea id="act-feedback" rows="2" placeholder="Internal note, customer call log, etc."></textarea></div>
      <button class="btn btn-outline btn-sm" style="margin-bottom:16px;" onclick="addFeedback('${t.id}')">+ Add Note</button>`;

    // Part approval
    if(t.status==='part_pending'){
      a += `<div class="alert alert-warn">🛡️ Verify warranty coverage and decide on this part replacement request.</div>
      <div class="field" style="margin-bottom:10px;"><label class="lbl">Approval Note</label><textarea id="act-approve-note" rows="2" placeholder="e.g. Warranty valid till date, approved / not covered, rejected"></textarea></div>
      <div style="display:flex;gap:8px;margin-bottom:16px;">
        <button class="btn btn-green btn-sm" onclick="companyDecision('${t.id}','approved')">✓ Approve Replacement</button>
        <button class="btn btn-red btn-sm" onclick="companyDecision('${t.id}','rejected')">✕ Reject Replacement</button>
      </div>`;
    }

    // Backup: admin can mark part replaced too
    if(t.part && t.part.needed && t.part.companyStatus==='approved' && t.status!=='part_replaced' && t.status!=='closed'){
      a += `<div class="field" style="margin-bottom:8px;"><label class="lbl">Replacement Notes</label><textarea id="act-replace-note" rows="2" placeholder="e.g. Old part removed, new part fitted & tested"></textarea></div>
      <button class="btn btn-green btn-sm" style="margin-bottom:16px;" onclick="markReplaced('${t.id}')">✓ Confirm Part Replaced</button>`;
    }

    // Old part return tracking
    if(t.part && t.part.needed && t.part.companyStatus==='approved'){
      a += `<div style="border-top:1px dashed var(--border);padding-top:14px;margin-bottom:16px;"><div class="field" style="margin-bottom:8px;"><label class="lbl">Add Old-Part Return Tracking Entry</label>
        <select id="act-track-stage"><option>Collected by Engineer</option><option>Reached Service Center</option><option>Dispatched to Company</option><option>Received by Company</option></select></div>
        <div class="field" style="margin-bottom:8px;"><textarea id="act-track-note" rows="2" placeholder="Note (optional)"></textarea></div>
        <button class="btn btn-outline btn-sm" onclick="addTracking('${t.id}')">+ Add Tracking Entry</button></div>`;
    }

    // Close / Reopen — admin can force either
    if(t.status!=='closed'){
      a += `<div style="border-top:1px dashed var(--border);padding-top:14px;"><div class="field" style="margin-bottom:8px;"><textarea id="act-close-note" rows="2" placeholder="Closing note"></textarea></div>
      <button class="btn btn-green btn-sm" onclick="closeTicket('${t.id}')">✓ Force Close Ticket</button></div>`;
    } else {
      a += `<div style="border-top:1px dashed var(--border);padding-top:14px;"><button class="btn btn-outline btn-sm" onclick="reopenTicket('${t.id}')">↺ Reopen Ticket</button></div>`;
    }
  }

  // SERVICE CENTER actions
  if(role==='sc' && t.scId===currentUser.id){
    const myEngs = DB.engineers.filter(e=>e.scId===currentUser.id);
    a += `<div class="field" style="margin-bottom:8px;"><label class="lbl">${t.engId?'Reassign':'Assign'} Engineer</label>
      <select id="act-eng">${myEngs.length?myEngs.map(e=>`<option value="${e.id}" ${e.id===t.engId?'selected':''}>${e.name} (${e.spec})</option>`).join(''):'<option value="">No engineers registered</option>'}</select></div>
      <button class="btn btn-yellow btn-sm" style="margin-bottom:16px;" onclick="assignEngineer('${t.id}')" ${myEngs.length?'':'disabled'}>${t.engId?'↺ Reassign':'Assign'} Engineer</button>`;

    if(t.part && t.part.needed && t.part.companyStatus==='approved'){
      a += `<div style="margin-top:4px;"><div class="field" style="margin-bottom:8px;"><label class="lbl">Add Old-Part Return Tracking Entry</label>
        <select id="act-track-stage"><option>Collected by Engineer</option><option>Reached Service Center</option><option>Dispatched to Company</option></select></div>
        <div class="field" style="margin-bottom:8px;"><textarea id="act-track-note" rows="2" placeholder="Note (optional)"></textarea></div>
        <button class="btn btn-outline btn-sm" onclick="addTracking('${t.id}')">+ Add Tracking Entry</button></div>`;
    }
    if(!a) a = `<div class="tbl-empty" style="padding:14px;">No pending service center actions for this ticket.</div>`;
  }

  // ENGINEER actions
  if(role==='eng' && t.engId===currentUser.id){
    if(['engineer_assigned','in_progress'].includes(t.status)){
      a += `<div class="field" style="margin-bottom:10px;"><label class="lbl">Add Feedback / Progress Note</label><textarea id="act-feedback" rows="2" placeholder="e.g. Diagnosed issue, visited site, etc."></textarea></div>
      <button class="btn btn-outline btn-sm" onclick="addFeedback('${t.id}')" style="margin-bottom:16px;">+ Add Feedback</button>`;

      a += `<div style="border-top:1px dashed var(--border);padding-top:14px;">
      <div class="field" style="margin-bottom:8px;"><label class="lbl">Part Name</label><input type="text" id="act-part-name" placeholder="e.g. Compressor, Drain Pump"></div>
      <div class="field" style="margin-bottom:8px;"><label class="lbl">Warranty Applicable?</label>
        <select id="act-part-warranty"><option value="yes">Yes</option><option value="no">No</option></select></div>
      <div class="field" style="margin-bottom:8px;"><label class="lbl">Details</label><textarea id="act-part-details" rows="2" placeholder="Reason for replacement"></textarea></div>
      <div class="field" style="margin-bottom:8px;"><label class="lbl">Part Photo</label>
        <div class="photo-upload" onclick="document.getElementById('act-part-photo-input').click()">📎 Upload part photo</div>
        <input type="file" id="act-part-photo-input" accept="image/*" style="display:none;" onchange="handlePhoto(this,'act-part-photo-preview')">
        <div class="photo-preview" id="act-part-photo-preview"></div></div>
      <button class="btn btn-purple btn-sm" onclick="requestPart('${t.id}')">🔧 Request Part Replacement</button>
      </div>
      <div style="border-top:1px dashed var(--border);padding-top:14px;margin-top:14px;">
      <div class="field" style="margin-bottom:8px;"><textarea id="act-close-note" rows="2" placeholder="Resolution note for closing (no part needed)"></textarea></div>
      <button class="btn btn-green btn-sm" onclick="closeTicket('${t.id}')">✓ Mark Resolved &amp; Close (No Part Needed)</button>
      </div>`;
    }
    else if(t.status==='part_approved'){
      a += `<div class="alert alert-success">✓ Part approved by admin. Fit the part and confirm below.</div>
      <div class="field" style="margin-bottom:8px;"><label class="lbl">Replacement Notes</label><textarea id="act-replace-note" rows="2" placeholder="e.g. Old part removed, new part fitted & tested"></textarea></div>
      <button class="btn btn-green btn-sm" onclick="markReplaced('${t.id}')">✓ Confirm Part Replaced</button>`;
    }
    else if(t.status==='part_rejected'){
      a += `<div class="alert alert-err">✕ Part replacement was rejected. ${t.part.companyNote||''}</div>
      <div class="field" style="margin-bottom:8px;"><textarea id="act-close-note" rows="2" placeholder="Closing note"></textarea></div>
      <button class="btn btn-green btn-sm" onclick="closeTicket('${t.id}')">✓ Close Ticket</button>`;
    }
    else if(t.status==='part_replaced'){
      a += `<div class="alert alert-success">✓ Part replaced. You can close the ticket from customer side now.</div>
      <div class="field" style="margin-bottom:8px;"><textarea id="act-close-note" rows="2" placeholder="Customer confirmation note"></textarea></div>
      <button class="btn btn-green btn-sm" onclick="closeTicket('${t.id}')">✓ Close Ticket (Customer Side)</button>
      <div style="border-top:1px dashed var(--border);padding-top:14px;margin-top:14px;">
      <div class="field" style="margin-bottom:8px;"><label class="lbl">Add Old-Part Return Tracking</label>
      <select id="act-track-stage"><option>Collected by Engineer</option><option>Reached Service Center</option></select></div>
      <div class="field" style="margin-bottom:8px;"><textarea id="act-track-note" rows="2" placeholder="Note (optional)"></textarea></div>
      <button class="btn btn-outline btn-sm" onclick="addTracking('${t.id}')">+ Add Tracking Entry</button></div>`;
    }
    else if(t.status==='part_pending'){
      a = `<div class="alert alert-info">⏳ Part replacement request sent — waiting for company/admin approval.</div>`;
    }
    else if(t.status==='closed'){
      a = `<div class="alert alert-success">✓ This ticket is closed.</div>`;
    }
    if(!a) a = `<div class="tbl-empty" style="padding:14px;">No pending actions.</div>`;
  }

  if(!a) a = `<div class="tbl-empty" style="padding:14px;">View only — no actions available for your role at this stage.</div>`;
  return a;
}

function refreshDetail(id){
  const t = DB.tickets.find(x=>x.id===id);
  if(!t) return;
  renderDetailHeaderStrip(t);
  document.getElementById('detail-body').innerHTML = renderTabContent(t, detailActiveTab);
}
function refreshAllViews(){
  saveDB(DB);
  updateApprovalBadge();
  const active = document.querySelector('.sb-item.active');
  if(active) renderScreen(active.dataset.nav);
}

// ── Admin: assign SC ──
function assignSC(id){
  const scId = document.getElementById('act-sc').value;
  if(!scId){ toast('Please select a service center','err'); return; }
  const t = DB.tickets.find(x=>x.id===id);
  const isReassign = !!t.scId && t.scId!==scId;
  const wasSameCenter = t.scId===scId;
  t.scId = scId; t.scAssignedOn = new Date().toISOString().slice(0,10);
  if(t.status==='new') t.status = 'sc_assigned'; // only bump status forward, never backward
  if(wasSameCenter){ toast('No change — same service center already assigned','err'); return; }
  t.timeline.push({status: isReassign?'Service Center Reassigned':'Assigned to Service Center', note:(isReassign?'Reassigned to ':'Assigned to ')+scName(scId), by:'Admin', date:t.scAssignedOn});
  refreshAllViews(); refreshDetail(id);
  toast((isReassign?'Reassigned to ':'Assigned to ')+scName(scId), 'ok');
}

// ── SC / Admin: assign engineer ──
function assignEngineer(id){
  const engId = document.getElementById('act-eng').value;
  if(!engId){ toast('Please select an engineer','err'); return; }
  const t = DB.tickets.find(x=>x.id===id);
  const isReassign = !!t.engId && t.engId!==engId;
  const wasSameEng = t.engId===engId;
  if(wasSameEng){ toast('No change — same engineer already assigned','err'); return; }
  t.engId = engId; t.engAssignedOn = new Date().toISOString().slice(0,10);
  if(t.status==='sc_assigned') t.status = 'engineer_assigned'; // only bump status forward, never backward
  t.timeline.push({status: isReassign?'Engineer Reassigned':'Assigned to Engineer', note:(isReassign?'Reassigned to ':'Assigned to ')+engName(engId), by: currentUser.role==='admin'?'Admin':scName(t.scId), date:t.engAssignedOn});
  refreshAllViews(); refreshDetail(id);
  toast((isReassign?'Reassigned to ':'Assigned to ')+engName(engId), 'ok');
}

// ── Admin: reopen a closed ticket ──
function reopenTicket(id){
  const t = DB.tickets.find(x=>x.id===id);
  const today = new Date().toISOString().slice(0,10);
  t.status = t.part && t.part.needed ? (t.part.replacedOn ? 'part_replaced' : (t.part.companyStatus==='approved' ? 'part_approved' : (t.part.companyStatus==='rejected' ? 'part_rejected' : 'part_pending'))) : (t.engId ? 'in_progress' : (t.scId ? 'sc_assigned' : 'new'));
  t.closedOn = null;
  t.timeline.push({status:'Ticket Reopened', note:'Reopened by Admin for further action', by:'Admin', date:today});
  refreshAllViews(); refreshDetail(id);
  toast('Ticket '+id+' reopened', 'ok');
}

// ── Engineer: feedback ──
function addFeedback(id){
  const note = document.getElementById('act-feedback').value.trim();
  if(!note){ toast('Please enter feedback','err'); return; }
  const t = DB.tickets.find(x=>x.id===id);
  const today = new Date().toISOString().slice(0,10);
  t.feedback.push({date:today, note, by:currentUser.name});
  if(t.status==='engineer_assigned'){ t.status='in_progress'; t.timeline.push({status:'In Progress', note:'Engineer started work', by:currentUser.name, date:today}); }
  else { t.timeline.push({status:'Progress Update', note, by:currentUser.name, date:today}); }
  refreshAllViews(); refreshDetail(id);
  toast('Feedback added', 'ok');
}

// ── Engineer: request part ──
function requestPart(id){
  const name = document.getElementById('act-part-name').value.trim();
  const warranty = document.getElementById('act-part-warranty').value;
  const details = document.getElementById('act-part-details').value.trim();
  const photo = document.getElementById('act-part-photo-input').dataset.b64 || null;
  if(!name||!details){ toast('Please fill part name and details','err'); return; }
  const t = DB.tickets.find(x=>x.id===id);
  const today = new Date().toISOString().slice(0,10);
  t.part = {needed:true, name, photo, details, warranty, companyStatus:'pending', companyNote:'', companyDecisionOn:'', requestedOn:today, requestedBy:currentUser.name, replacedOn:'', replacementNote:'', oldPartTracking:[]};
  t.status = 'part_pending';
  t.timeline.push({status:'Part Approval Pending', note:name+' replacement requested — warranty: '+(warranty==='yes'?'Yes':'No'), by:currentUser.name, date:today});
  refreshAllViews(); refreshDetail(id);
  toast('Part replacement request sent for approval', 'ok');
}

// ── Admin: approve/reject part ──
function companyDecision(id, decision){
  const note = document.getElementById('act-approve-note').value.trim();
  const t = DB.tickets.find(x=>x.id===id);
  const today = new Date().toISOString().slice(0,10);
  t.part.companyStatus = decision;
  t.part.companyNote = note;
  t.part.companyDecisionOn = today;
  t.status = decision==='approved' ? 'part_approved' : 'part_rejected';
  t.timeline.push({status: decision==='approved'?'Part Approved':'Part Rejected', note: note || (decision==='approved'?'Approved for replacement':'Rejected'), by:'Admin', date:today});
  refreshAllViews(); refreshDetail(id);
  toast('Part request '+decision, decision==='approved'?'ok':'err');
}

// ── Engineer: mark replaced ──
function markReplaced(id){
  const note = document.getElementById('act-replace-note').value.trim();
  const t = DB.tickets.find(x=>x.id===id);
  const today = new Date().toISOString().slice(0,10);
  t.part.replacedOn = today;
  t.part.replacementNote = note || 'Part replaced';
  t.status = 'part_replaced';
  t.timeline.push({status:'Part Replaced', note: t.part.replacementNote, by:currentUser.name, date:today});
  t.part.oldPartTracking.push({stage:'Collected by Engineer', date:today, note:'Old part collected from customer site'});
  syncProductOnReplacement(t);
  refreshAllViews(); refreshDetail(id);
  toast('Part replacement confirmed — Serial Record updated', 'ok');
}

// ── Engineer/SC/Admin: old part tracking ──
function addTracking(id){
  const stage = document.getElementById('act-track-stage').value;
  const note = document.getElementById('act-track-note').value.trim();
  const t = DB.tickets.find(x=>x.id===id);
  const today = new Date().toISOString().slice(0,10);
  t.part.oldPartTracking.push({stage, date:today, note});
  refreshAllViews(); refreshDetail(id);
  toast('Tracking entry added: '+stage, 'ok');
}

// ── Engineer: close ticket ──
function closeTicket(id){
  const note = (document.getElementById('act-close-note')||{}).value?.trim() || '';
  const t = DB.tickets.find(x=>x.id===id);
  const today = new Date().toISOString().slice(0,10);
  t.status = 'closed';
  t.closedOn = today;
  t.timeline.push({status:'Closed', note: note || 'Ticket closed by engineer', by:currentUser.name, date:today});
  refreshAllViews(); refreshDetail(id);
  toast('Ticket '+id+' closed successfully!', 'ok');
}

// ════════════════════════════════════════════════
// MULTI-PAGE NAVIGATION HELPERS
// ════════════════════════════════════════════════
const ROLE_HOME = { admin:'a-dashboard.html', sc:'s-dashboard.html', eng:'e-tickets.html' };
const PAGE_ROLES = {
  'a-dashboard':'admin','a-tickets':'admin','a-approvals':'admin','a-centers':'admin',
  'a-engineers':'admin','a-categories':'admin','a-catalog':'admin','a-bulkgen':'admin','a-products':'admin',
  's-dashboard':'sc','s-tickets':'sc','s-engineers':'sc',
  'e-tickets':'eng'
};

// Called on every app page (not the login page) on load.
// function initAppPage(pageName){
//   if(!currentUser){ window.location.href = 'index.html'; return; }
//   const requiredRole = PAGE_ROLES[pageName];
//   if(requiredRole && currentUser.role !== requiredRole){
//     window.location.href = ROLE_HOME[currentUser.role] || 'index.html';
//     return;
//   }
//   document.getElementById('app-screen').classList.add('active');
//   buildSidebar();
//   showScreen(pageName);
// }

// ════════════════════════════════════════════════
// BOOT
// ════════════════════════════════════════════════
if(document.getElementById('sc-user')) populateLoginSelects();

    </script>