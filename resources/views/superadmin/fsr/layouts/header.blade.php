<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>FSR Score — EMI Recovery</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --brand:#E8521A;--maroon:#7B1010;--sidebar:#181210;
  --bg:#f5f5f7;--card:#fff;--text:#1a1a1a;--muted:#6b7280;
  --border:#e5e7eb;--green:#16a34a;--amber:#d97706;--red:#dc2626;--blue:#2563eb;
  --green-bg:#dcfce7;--amber-bg:#fef3c7;--red-bg:#fee2e2;--blue-bg:#dbeafe;
  --font:'Plus Jakarta Sans',sans-serif;--mono:'DM Mono',monospace;
}
body{font-family:var(--font);background:var(--bg);color:var(--text);min-height:100vh;display:flex;flex-direction:column}

/* LOGIN */
#login-screen{display:flex;align-items:center;justify-content:center;min-height:100vh;background:linear-gradient(135deg,#181210 60%,#2d1a10 100%)}
.login-box{background:#1e1612;border:1px solid #3a2a1a;border-radius:16px;padding:48px 40px;width:380px;box-shadow:0 24px 64px rgba(0,0,0,.5)}
.login-logo{text-align:center;margin-bottom:32px}
.login-logo .brand{font-size:28px;font-weight:800;color:var(--brand);letter-spacing:-0.5px}
.login-logo .sub{font-size:13px;color:#888;margin-top:4px}
.login-label{font-size:12px;font-weight:600;color:#aaa;text-transform:uppercase;letter-spacing:.8px;margin-bottom:8px;display:block}
.login-input{width:100%;background:#2a1f18;border:1.5px solid #3a2a1a;border-radius:10px;padding:14px 16px;color:#fff;font-size:16px;font-family:var(--mono);outline:none;transition:.2s}
.login-input:focus{border-color:var(--brand)}
.otp-row{display:flex;gap:10px;justify-content:center;margin:8px 0}
.otp-box{width:46px;height:52px;background:#2a1f18;border:1.5px solid #3a2a1a;border-radius:10px;text-align:center;font-size:22px;color:#fff;font-family:var(--mono);outline:none;transition:.2s}
.otp-box:focus{border-color:var(--brand)}
.btn-brand{width:100%;background:var(--brand);color:#fff;border:none;border-radius:10px;padding:14px;font-size:15px;font-weight:700;cursor:pointer;margin-top:12px;font-family:var(--font);transition:.15s}
.btn-brand:hover{background:#d4481a}
.btn-brand:disabled{background:#5a3020;cursor:not-allowed;opacity:.6}
.timer-txt{font-size:12px;color:#888;text-align:center;display:block;margin-top:8px;font-family:var(--mono)}
.back-link{color:#888;font-size:13px;cursor:pointer;text-align:center;display:block;margin-top:16px}
.back-link:hover{color:#fff}
.step{display:none}.step.active{display:block}

/* APP */
#app{display:none;min-height:100vh;flex-direction:row}
#app.show{display:flex}
.pagination-wrapper{
  width:100%;
}
/* SIDEBAR */
#sidebar{width:240px;min-width:240px;background:var(--sidebar);display:flex;flex-direction:column;padding:0;position:relative;z-index:10}
.sb-header{padding:20px 20px 0;border-bottom:1px solid #2a1e18}
.sb-brand{font-size:20px;font-weight:800;color:var(--brand);letter-spacing:-.3px}
.sb-sub{font-size:10px;color:#666;text-transform:uppercase;letter-spacing:.8px;margin-top:2px;margin-bottom:16px}
.sb-user{display:flex;align-items:center;gap:10px;padding:12px 0 16px}
.sb-avatar{width:34px;height:34px;border-radius:50%;background:var(--maroon);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#fff;flex-shrink:0}
.sb-uname{font-size:13px;font-weight:600;color:#ddd}
.sb-urole{font-size:11px;color:#666}
.sb-nav{flex:1;padding:12px 12px;display:flex;flex-direction:column;gap:2px;overflow-y:auto}
.sb-section{font-size:10px;font-weight:700;color:#444;text-transform:uppercase;letter-spacing:.8px;padding:8px 8px 4px;margin-top:4px}
.sbi{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;cursor:pointer;color:#888;font-size:13px;font-weight:500;transition:.15s;border:none;background:none;width:100%;text-align:left}
.sbi svg{flex-shrink:0;opacity:.7}
.sbi:hover{background:#2a1e18;color:#ddd}
.sbi:hover svg{opacity:1}
.sbi.on{background:rgba(232,82,26,.15);color:var(--brand);font-weight:600}
.sbi.on svg{opacity:1}
.sbi .badge{margin-left:auto;background:var(--red);color:#fff;font-size:10px;font-weight:700;border-radius:99px;padding:1px 6px;font-family:var(--mono)}
.sbi .badge.green{background:var(--green)}
.sbi .badge.amber{background:var(--amber)}
.sb-footer{padding:16px 12px;border-top:1px solid #2a1e18}
.sb-logout{display:flex;align-items:center;gap:8px;color:#666;font-size:13px;cursor:pointer;padding:8px 12px;border-radius:8px;transition:.15s;border:none;background:none;width:100%}
.sb-logout:hover{color:#ff6b4a;background:#2a1e18}

/* MAIN */
#main{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:0}
.topbar{background:#fff;border-bottom:1px solid var(--border);padding:0 24px;height:58px;display:flex;align-items:center;gap:16px;flex-shrink:0}
.topbar-title{font-size:17px;font-weight:700;flex:1}
.topbar-actions{display:flex;align-items:center;gap:10px}
.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;border:none;font-family:var(--font);transition:.15s}
.btn-primary{background:var(--brand);color:#fff}
.btn-primary:hover{background:#d4481a}
.btn-outline{background:#fff;color:var(--text);border:1.5px solid var(--border)}
.btn-outline:hover{border-color:#999;background:#f9f9f9}
.btn-ghost{background:transparent;color:var(--muted);border:none}
.btn-ghost:hover{background:#f3f4f6;color:var(--text)}
.btn-green{background:var(--green);color:#fff}
.btn-green:hover{background:#15803d}
.btn-sm{padding:6px 12px;font-size:12px}
.btn-icon{width:36px;height:36px;padding:0;display:inline-flex;align-items:center;justify-content:center;border-radius:8px}
.content{flex:1;overflow-y:auto;padding:24px}

/* CARDS */
.card{background:var(--card);border-radius:12px;border:1px solid var(--border);padding:20px}
.card-title{font-size:14px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:16px}

/* STAT CARDS */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px}
.stat-card{background:var(--card);border-radius:12px;border:1px solid var(--border);padding:20px;position:relative;overflow:hidden}
.stat-card::after{content:'';position:absolute;top:0;left:0;width:3px;height:100%;border-radius:3px 0 0 3px}
.stat-card.orange::after{background:var(--brand)}
.stat-card.red::after{background:var(--red)}
.stat-card.green::after{background:var(--green)}
.stat-card.blue::after{background:var(--blue)}
.stat-card.amber::after{background:var(--amber)}
.stat-label{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px}
.stat-value{font-size:28px;font-weight:800;font-family:var(--mono);letter-spacing:-1px;margin-bottom:4px}
.stat-value.orange{color:var(--brand)}
.stat-value.red{color:var(--red)}
.stat-value.green{color:var(--green)}
.stat-value.blue{color:var(--blue)}
.stat-value.amber{color:var(--amber)}
.stat-sub{font-size:12px;color:var(--muted)}

/* TABLES */
.tbl-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:13px}
thead th{background:#f8f9fa;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;padding:10px 14px;text-align:left;border-bottom:1px solid var(--border);white-space:nowrap}
tbody tr{border-bottom:1px solid var(--border);transition:.1s}
tbody tr:hover{background:#fafafa}
tbody td{padding:12px 14px;vertical-align:middle}
tbody tr:last-child{border-bottom:none}

/* STATUS BADGES */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:99px;font-size:11px;font-weight:700;white-space:nowrap}
.badge::before{content:'';width:6px;height:6px;border-radius:50%}
.badge-green{background:var(--green-bg);color:var(--green)}.badge-green::before{background:var(--green)}
.badge-amber{background:var(--amber-bg);color:var(--amber)}.badge-amber::before{background:var(--amber)}
.badge-red{background:var(--red-bg);color:var(--red)}.badge-red::before{background:var(--red)}
.badge-blue{background:var(--blue-bg);color:var(--blue)}.badge-blue::before{background:var(--blue)}
.badge-gray{background:#f3f4f6;color:#6b7280}.badge-gray::before{background:#9ca3af}
.badge-orange{background:#fff3ed;color:var(--brand)}.badge-orange::before{background:var(--brand)}

/* PROGRESS BAR */
.prog-bar{height:6px;background:#e5e7eb;border-radius:99px;overflow:hidden;margin-top:4px}
.prog-fill{height:100%;border-radius:99px}
.prog-fill.green{background:var(--green)}
.prog-fill.amber{background:var(--amber)}
.prog-fill.red{background:var(--red)}

/* OVERDUE BUCKETS */
.bucket-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:12px;margin-bottom:20px}
.bucket-card{background:var(--card);border-radius:10px;border:1px solid var(--border);padding:16px;text-align:center;cursor:pointer;transition:.15s}
.bucket-card:hover{border-color:var(--brand);transform:translateY(-1px)}
.bucket-card.active{border-color:var(--brand);background:#fff3ed}
.bucket-label{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px}
.bucket-count{font-size:32px;font-weight:800;font-family:var(--mono);letter-spacing:-1px}
.bucket-amt{font-size:11px;color:var(--muted);font-family:var(--mono);margin-top:2px}

/* DEVICE DETAIL */
.customer-hero{background:linear-gradient(120deg,var(--maroon),#4a0808);border-radius:12px;padding:24px;color:#fff;margin-bottom:20px;display:flex;align-items:center;gap:20px}
.ch-avatar{width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:800;flex-shrink:0}
.ch-name{font-size:20px;font-weight:800}
.ch-meta{font-size:13px;opacity:.75;margin-top:3px;font-family:var(--mono)}
.ch-device{font-size:13px;opacity:.65;margin-top:2px}
.ch-stats{margin-left:auto;display:flex;gap:24px}
.ch-stat{text-align:right}
.ch-stat-val{font-size:20px;font-weight:800;font-family:var(--mono)}
.ch-stat-lbl{font-size:11px;opacity:.65;text-transform:uppercase;letter-spacing:.5px}

/* EMI SCHEDULE */
.emi-row{display:grid;grid-template-columns:50px 1fr 120px 120px 120px 140px 100px;align-items:center;gap:12px;padding:12px 16px;border-bottom:1px solid var(--border);font-size:13px}
.emi-row:last-child{border-bottom:none}
.emi-row.header{background:#f8f9fa;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-radius:8px 8px 0 0;border-bottom:1px solid var(--border)}
.emi-row.paid{background:#f0fdf4}
.emi-row.overdue{background:#fff8f8}
.emi-row.partial{background:#fffbeb}
.emi-num{font-family:var(--mono);font-weight:700;color:var(--muted)}
.mono{font-family:var(--mono)}

/* GUARANTOR */
.guarantor-card{background:#fafafa;border:1.5px solid var(--border);border-radius:10px;padding:16px;display:grid;grid-template-columns:1fr auto;gap:8px;align-items:start}
.guarantor-name{font-size:14px;font-weight:700}
.guarantor-meta{font-size:12px;color:var(--muted);font-family:var(--mono)}
.guarantor-docs{display:flex;gap:8px;margin-top:8px}
.doc-badge{display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:600;cursor:pointer;border:1.5px solid}
.doc-badge.present{border-color:#16a34a;color:#16a34a;background:#dcfce7}
.doc-badge.missing{border-color:#e5e7eb;color:#9ca3af;background:#f9f9f9}

/* WA */
.wa-template-card{border:1.5px solid var(--border);border-radius:10px;padding:16px;margin-bottom:12px;cursor:pointer;transition:.15s;position:relative}
.wa-template-card:hover{border-color:var(--brand)}
.wa-template-card.selected{border-color:#25d366;background:#f0fdf4}
.wa-trigger-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);margin-bottom:4px}
.wa-trigger-name{font-size:15px;font-weight:700;margin-bottom:6px}
.wa-template-text{font-size:12px;color:#555;background:#f5f5f5;padding:10px 12px;border-radius:6px;line-height:1.6;font-family:var(--mono)}
.wa-stats{display:flex;gap:16px;margin-top:10px}
.wa-stat{font-size:12px;color:var(--muted)}
.wa-stat b{color:var(--text);font-family:var(--mono)}
.wa-select-indicator{position:absolute;top:14px;right:14px;width:20px;height:20px;border-radius:50%;border:2px solid #25d366;display:flex;align-items:center;justify-content:center}

/* FILTERS */
.filter-bar{display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap;align-items:center}
.filter-input{padding:8px 12px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;font-family:var(--font);outline:none;transition:.15s;background:#fff}
.filter-input:focus{border-color:var(--brand)}
.filter-select{padding:8px 12px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;font-family:var(--font);outline:none;background:#fff;cursor:pointer}
.tab-row{display:flex;gap:4px;margin-bottom:16px}
.tab{padding:7px 16px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;border:1.5px solid var(--border);background:#fff;color:var(--muted);transition:.15s;font-family:var(--font)}
.tab:hover{border-color:#999}
.tab.on{background:var(--brand);color:#fff;border-color:var(--brand)}

/* MODALS */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:100;align-items:center;justify-content:center}
.modal-overlay.open{display:flex}
.modal{background:#fff;border-radius:16px;width:480px;max-width:95vw;max-height:90vh;display:flex;flex-direction:column;overflow:hidden}
.modal.wide{width:640px}
.modal-hdr{padding:20px 24px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-shrink:0}
.modal-title{font-size:17px;font-weight:700}
.modal-close{width:32px;height:32px;border-radius:8px;border:none;background:#f3f4f6;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:18px;color:#666}
.modal-close:hover{background:#e5e7eb}
.modal-body{padding:20px 24px;overflow-y:auto;flex:1}
.modal-footer{padding:16px 24px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:10px;flex-shrink:0}
.form-group{margin-bottom:16px}
.form-label{font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;display:block}
.form-input{width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:8px;font-size:14px;font-family:var(--font);outline:none;transition:.15s}
.form-input:focus{border-color:var(--brand)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.mode-btns{display:flex;gap:8px}
.mode-btn{flex:1;padding:10px;border:1.5px solid var(--border);border-radius:8px;text-align:center;cursor:pointer;font-size:13px;font-weight:600;transition:.15s}
.mode-btn.on{border-color:var(--brand);background:#fff3ed;color:var(--brand)}

/* TOAST */
#toast{position:fixed;bottom:24px;right:24px;background:#1a1a1a;color:#fff;padding:12px 20px;border-radius:10px;font-size:14px;font-weight:600;z-index:999;opacity:0;transition:.3s;pointer-events:none;display:flex;align-items:center;gap:8px}
#toast.show{opacity:1}

/* RECOVERY LOG */
.log-item{display:flex;gap:14px;padding:14px 0;border-bottom:1px solid var(--border)}
.log-item:last-child{border-bottom:none}
.log-icon{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:16px}
.log-icon.pay{background:var(--green-bg)}
.log-icon.wa{background:#e8f5e9}
.log-icon.upd{background:var(--amber-bg)}
.log-body{flex:1;min-width:0}
.log-title{font-size:13px;font-weight:600;margin-bottom:2px}
.log-meta{font-size:12px;color:var(--muted)}
.log-amount{font-family:var(--mono);font-weight:700;color:var(--green);white-space:nowrap}

/* GRID LAYOUTS */
.two-col{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.three-col{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px}

/* SECTION HEADER */
.sec-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.sec-title{font-size:15px;font-weight:700}

/* WHATSAPP SEND PANEL */
.wa-send-row{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;background:#f8f9fa;border-radius:8px;margin-bottom:8px}
.wa-send-label{font-size:13px;font-weight:600}
.wa-send-count{font-size:13px;font-family:var(--mono);color:var(--muted)}

/* VIEWS */
.view{display:none}

/* SCROLLBAR */
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:#ddd;border-radius:99px}

/* WHATSAPP GREEN */
.wa-green{color:#25d366}
.wa-btn{background:#25d366;color:#fff}
.wa-btn:hover{background:#1da851}


.sidebar-mobile-header{
    display: none;
}

.menu-toggle{
    display: none;
}

.sidebar-close{
  background: transparent;
    border: none;
    color: #fff;
    font-size: 24px;
    cursor: pointer;
    position: absolute;
    right: 10px;
}

@media(max-width:768px){
  #sidebar{display:none}
  .stats-grid{grid-template-columns:1fr 1fr}
  .bucket-grid{grid-template-columns:repeat(3,1fr)}
  .two-col,.three-col{grid-template-columns:1fr}
}

@media (max-width:767px){
    .menu-toggle{
        display: block;
    }

    #sidebar{
        position: fixed;
        top: 0;
        left: -240px;
        width: 240px;
        height: 100vh;
        z-index: 9999;
        transition: .3s ease;
        display: flex;
    }

    #sidebar.active{
        left: 0;
    }

    .sidebar-overlay{
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.4);
        display: none;
        z-index: 9998;
    }

    .sidebar-overlay.show{
        display: block;
    }

    .sidebar-mobile-header{
       display: block;
    }
}

</style>
</head>
<script>
  function openSidebar() {
    document.getElementById('sidebar').classList.add('active');
    document.querySelector('.sidebar-overlay').classList.add('show');
}

function closeSidebar() {
    document.getElementById('sidebar').classList.remove('active');
    document.querySelector('.sidebar-overlay').classList.remove('show');
}
</script>
<body>