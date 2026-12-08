
<style>
/* ═══════════════════════════════════
   DESIGN: Chalo Online Brand System
   Black base · Yellow accent · Clean
═══════════════════════════════════ */
:root {
  --y:#F5C400; --yd:#C49A00; --yl:#FFFADC; --yl2:#FFF3A0;
  --k:#0A0A0A; --k2:#141414; --k3:#222222;
  --w:#FFFFFF; --g1:#F5F4F0; --g2:#ECEAE3; --g3:#E0DDD5;
  --text:#1A1A1A; --muted:#7A7672; --border:#E0DDD5;
  --green:#1A9E5C; --greenl:#E6F7EE; --greend:#127240;
  --red:#D93B3B; --redl:#FDEAEA; --redd:#A02020;
  --blue:#2B5CE6; --bluel:#EBF0FF;
  --orange:#E07A00; --orangel:#FFF3E0;
  --purple:#7A3FE0; --purplel:#F0E9FF;
  --radius:10px; --shadow:0 2px 16px rgba(0,0,0,0.07);
  --sidebar:230px;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{font-size:14px;}
body{font-family:'DM Sans',sans-serif;background:var(--g1);color:var(--text);height:100vh;overflow:hidden;}

/* ── LOGIN ── */
.login-screen{position:fixed;inset:0;background:var(--k);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:500;padding:20px;}
.login-screen.hidden{display:none;}
.login-bg-pattern{position:absolute;inset:0;background-image:radial-gradient(rgba(245,196,0,0.06) 1px, transparent 1px);background-size:22px 22px;pointer-events:none;}
.login-box{background:var(--w);border-radius:16px;width:100%;max-width:420px;box-shadow:0 20px 70px rgba(0,0,0,0.5);position:relative;overflow:hidden;}
.login-hdr{background:var(--k);padding:26px 28px 20px;text-align:center;}
.login-logo{font-family:'Syne',sans-serif;font-size:19px;font-weight:800;color:var(--y);letter-spacing:0.5px;}
.login-sub{font-size:11px;color:rgba(255,255,255,0.4);margin-top:4px;letter-spacing:0.4px;}
.role-tabs{display:flex;background:var(--k2);padding:4px;margin:0 22px;border-radius:9px;position:relative;top:16px;}
.role-tab{flex:1;text-align:center;padding:9px 4px;font-size:11px;font-weight:700;border-radius:7px;cursor:pointer;color:rgba(255,255,255,0.45);transition:all 0.15s;}
.role-tab.active{background:var(--y);color:var(--k);}
.login-body{padding:34px 28px 26px;}
.login-body .field{margin-bottom:14px;}
.login-demo{background:var(--g1);border-radius:8px;padding:10px 12px;font-size:10.5px;color:var(--muted);line-height:1.8;margin-top:14px;border:1px dashed var(--border);}
.login-demo strong{color:var(--text);}
.login-err{background:var(--redl);color:var(--redd);border:1px solid #f5c0c0;border-radius:7px;padding:8px 12px;font-size:11.5px;margin-bottom:12px;display:none;}
.login-track-link{text-align:center;margin-top:16px;font-size:11.5px;color:rgba(255,255,255,0.55);cursor:pointer;}
.login-track-link:hover{color:var(--y);}
.track-screen{position:fixed;inset:0;background:var(--k);display:none;align-items:flex-start;justify-content:center;z-index:600;padding:40px 20px;overflow-y:auto;}
.track-screen.open{display:flex;}
.track-box{background:var(--w);border-radius:16px;width:100%;max-width:560px;box-shadow:0 20px 70px rgba(0,0,0,0.5);}
.track-back{color:rgba(255,255,255,0.5);font-size:12px;cursor:pointer;position:absolute;top:20px;left:24px;}
.track-back:hover{color:var(--y);}

/* ── SIDEBAR ── */
.app-screen{display:none;height:100vh;}
.app-screen.active{display:flex;}
.sidebar{width:var(--sidebar);background:var(--k);flex-shrink:0;display:flex;flex-direction:column;overflow-y:auto;z-index:50;}
.sb-logo{padding:18px 16px 14px;border-bottom:1px solid rgba(255,255,255,0.07);}
.sb-logo-name{font-family:'Syne',sans-serif;font-size:15px;font-weight:800;color:var(--y);}
.sb-logo-sub{font-size:10px;color:rgba(255,255,255,0.3);margin-top:2px;letter-spacing:0.3px;}
.sb-sect{padding:14px 14px 4px;font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,0.22);}
.sb-item{display:flex;align-items:center;gap:9px;padding:9px 14px;margin:1px 8px;border-radius:7px;cursor:pointer;color:rgba(255,255,255,0.5);font-size:12.5px;font-weight:500;transition:all 0.15s;user-select:none;text-decoration:none;}
.sb-item:hover{background:rgba(255,255,255,0.06);color:rgba(255,255,255,0.8);}
.sb-item.active{background:var(--y);color:var(--k);font-weight:700;}
.sb-item .sb-icon{font-size:14px;width:16px;text-align:center;}
.sb-badge{margin-left:auto;background:var(--red);color:#fff;font-size:9px;font-weight:700;padding:1px 6px;border-radius:10px;min-width:18px;text-align:center;}
.sb-bottom{margin-top:auto;padding:12px;border-top:1px solid rgba(255,255,255,0.07);}
.sb-user{padding:10px 12px;background:rgba(245,196,0,0.08);border:1px solid rgba(245,196,0,0.2);border-radius:8px;font-size:11px;color:rgba(255,255,255,0.6);margin-bottom:8px;}
.sb-user strong{display:block;color:var(--y);font-size:12px;margin-bottom:2px;}
.sb-logout{display:flex;align-items:center;gap:8px;justify-content:center;padding:8px;border-radius:7px;background:rgba(255,255,255,0.06);color:rgba(255,255,255,0.6);font-size:12px;font-weight:600;cursor:pointer;}
.sb-logout:hover{background:rgba(217,59,59,0.2);color:#ff9d9d;}

/* ── MAIN ── */
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;}
.topbar{background:var(--w);border-bottom:1px solid var(--border);padding:0 24px;height:54px;display:flex;align-items:center;gap:14px;flex-shrink:0;}
.topbar-title{font-family:'Syne',sans-serif;font-size:15px;font-weight:700;}
.topbar-sub{font-size:11.5px;color:var(--muted);}
.content{flex:1;overflow-y:auto;padding:22px 24px;}

/* ── SCREENS ── */
.screen{display:none;animation:fadeUp 0.2s ease;}
.screen.active{display:block;}
@keyframes fadeUp{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}

/* ── STATS ROW ── */
.stat-row{display:grid;grid-template-columns:repeat(5,1fr);gap:12px;margin-bottom:20px;}
.stat-card{background:var(--w);border-radius:var(--radius);padding:16px 18px;box-shadow:var(--shadow);border-bottom:3px solid var(--g2);position:relative;overflow:hidden;cursor:pointer;}
.stat-card.y{border-bottom-color:var(--y);}
.stat-card.g{border-bottom-color:var(--green);}
.stat-card.r{border-bottom-color:var(--red);}
.stat-card.b{border-bottom-color:var(--blue);}
.stat-card.o{border-bottom-color:var(--orange);}
.stat-card.p{border-bottom-color:var(--purple);}
.stat-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.7px;color:var(--muted);margin-bottom:6px;}
.stat-val{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;line-height:1;}
.stat-sub{font-size:10.5px;color:var(--muted);margin-top:5px;}

/* ── PAGE HEADER ── */
.page-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:10px;}
.page-hdr h2{font-family:'Syne',sans-serif;font-size:18px;font-weight:800;}
.page-hdr p{font-size:12px;color:var(--muted);margin-top:2px;}

/* ── BUTTONS ── */
.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:7px;font-family:'DM Sans',sans-serif;font-size:12.5px;font-weight:600;cursor:pointer;border:none;transition:all 0.15s;text-decoration:none;}
.btn-primary{background:var(--k);color:var(--w);}
.btn-yellow{background:var(--y);color:var(--k);}
.btn-green{background:var(--greenl);color:var(--greend);border:1px solid #b8ebd2;}
.btn-red{background:var(--redl);color:var(--redd);border:1px solid #f5c0c0;}
.btn-purple{background:var(--purplel);color:var(--purple);border:1px solid #d8c4fb;}
.btn-outline{background:transparent;color:var(--text);border:1.5px solid var(--border);}
.btn-sm{padding:5px 11px;font-size:11.5px;}
.btn-xs{padding:3px 9px;font-size:11px;border-radius:5px;}
.btn:hover{opacity:0.85;}
.btn:disabled{opacity:0.4;cursor:not-allowed;}
.btn-block{width:100%;justify-content:center;}

/* ── CARD ── */
.card{background:var(--w);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:16px;}
.card-hdr{padding:13px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-hdr-title{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;}
.card-body{padding:18px;}

/* ── TABLE ── */
.tbl-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:12.5px;}
thead th{background:var(--k);color:var(--y);font-family:'Syne',sans-serif;font-size:9.5px;font-weight:700;letter-spacing:0.7px;text-transform:uppercase;padding:9px 14px;text-align:left;white-space:nowrap;}
tbody tr{border-bottom:1px solid var(--border);transition:background 0.1s;}
tbody tr:hover{background:#fafaf7;}
tbody td{padding:10px 14px;vertical-align:middle;}
.tbl-empty{text-align:center;padding:40px;color:var(--muted);font-size:13px;}

/* ── BADGE ── */
.badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:20px;font-size:10.5px;font-weight:700;white-space:nowrap;}
.badge-green{background:var(--greenl);color:var(--greend);}
.badge-red{background:var(--redl);color:var(--redd);}
.badge-yellow{background:var(--yl);color:var(--yd);}
.badge-blue{background:var(--bluel);color:var(--blue);}
.badge-orange{background:var(--orangel);color:var(--orange);}
.badge-purple{background:var(--purplel);color:var(--purple);}
.badge-gray{background:var(--g2);color:var(--muted);}
.badge-urgent{background:var(--redl);color:var(--redd);border:1px solid #f5c0c0;}

/* ── TOGGLE SWITCH (active/inactive) ── */
.toggle-wrap{display:inline-flex;align-items:center;gap:8px;}
.toggle-switch{position:relative;display:inline-block;width:38px;height:21px;flex-shrink:0;cursor:pointer;}
.toggle-switch input{opacity:0;width:0;height:0;position:absolute;}
.toggle-slider{position:absolute;inset:0;background:var(--g3);border-radius:20px;transition:background 0.2s;}
.toggle-slider:before{content:'';position:absolute;width:15px;height:15px;left:3px;top:3px;background:#fff;border-radius:50%;transition:transform 0.2s;box-shadow:0 1px 3px rgba(0,0,0,0.25);}
.toggle-switch input:checked + .toggle-slider{background:var(--green);}
.toggle-switch input:checked + .toggle-slider:before{transform:translateX(17px);}
.toggle-switch input:disabled + .toggle-slider{opacity:0.5;cursor:not-allowed;}

/* ── AVATAR ── */
.av{width:30px;height:30px;border-radius:50%;background:var(--y);display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:11px;color:var(--k);flex-shrink:0;font-family:'Syne',sans-serif;}

/* ── FORM ── */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.form-grid.cols3{grid-template-columns:1fr 1fr 1fr;}
.field{display:flex;flex-direction:column;gap:5px;}
.field.span2{grid-column:span 2;}
.field.span3{grid-column:span 3;}
label.lbl{font-size:10.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.4px;}
input,select,textarea{border:1.5px solid var(--border);border-radius:7px;padding:8px 11px;font-family:'DM Sans',sans-serif;font-size:13px;background:var(--g1);color:var(--text);outline:none;transition:all 0.15s;width:100%;}
input:focus,select:focus,textarea:focus{border-color:var(--yd);background:var(--w);box-shadow:0 0 0 3px rgba(245,196,0,0.1);}

/* ── MODAL ── */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:200;display:none;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(2px);}
#modal-product-detail{z-index:250;}
#modal-img{z-index:260;}
.modal-overlay.open{display:flex;}
.modal{background:var(--w);border-radius:14px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,0.25);}
.modal.wide{max-width:760px;}
.modal.xwide{max-width:940px;}
.modal-hdr{background:var(--k);padding:16px 22px;display:flex;align-items:center;justify-content:space-between;border-radius:14px 14px 0 0;position:sticky;top:0;z-index:2;}
.modal-hdr h3{font-family:'Syne',sans-serif;font-size:14px;font-weight:700;color:var(--w);}
.modal-close{color:rgba(255,255,255,0.4);cursor:pointer;font-size:18px;line-height:1;}
.modal-body{padding:22px;}
.modal-footer{padding:14px 22px;border-top:1px solid var(--border);display:flex;gap:8px;justify-content:flex-end;}

/* ── ALERT ── */
.alert{display:flex;align-items:flex-start;gap:10px;padding:11px 14px;border-radius:8px;font-size:12.5px;margin-bottom:14px;}
.alert-warn{background:var(--orangel);border:1px solid #ffd0a0;color:var(--orange);}
.alert-info{background:var(--bluel);border:1px solid #c0d4ff;color:var(--blue);}
.alert-success{background:var(--greenl);border:1px solid #b8ebd2;color:var(--greend);}
.alert-err{background:var(--redl);border:1px solid #f5c0c0;color:var(--redd);}

/* ── FILTERS ── */
.filter-row{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:14px;}
.search-box{display:flex;align-items:center;gap:8px;background:var(--w);border:1.5px solid var(--border);border-radius:7px;padding:7px 12px;flex:1;min-width:200px;}
.search-box input{border:none;background:transparent;outline:none;font-size:13px;width:100%;}
.filter-select{border:1.5px solid var(--border);border-radius:7px;padding:7px 12px;font-size:12.5px;background:var(--w);outline:none;cursor:pointer;}

/* ── TOAST ── */
#toast{position:fixed;bottom:24px;right:24px;background:var(--k);color:var(--w);padding:12px 18px;border-radius:10px;font-size:13px;font-weight:500;z-index:999;transform:translateY(80px);opacity:0;transition:all 0.3s;max-width:320px;border-left:4px solid var(--y);}
#toast.show{transform:translateY(0);opacity:1;}
#toast.err{border-left-color:var(--red);}
#toast.ok{border-left-color:var(--green);}

/* ── TIMELINE ── */
.timeline{padding:4px 2px;}
.tl-item{display:flex;gap:12px;position:relative;padding-bottom:18px;}
.tl-item:last-child .tl-line{display:none;}
.tl-dotwrap{display:flex;flex-direction:column;align-items:center;}
.tl-dot{width:11px;height:11px;border-radius:50%;background:var(--y);border:2px solid var(--w);box-shadow:0 0 0 2px var(--y);flex-shrink:0;z-index:1;}
.tl-line{flex:1;width:2px;background:var(--border);margin-top:2px;min-height:20px;}
.tl-content{flex:1;padding-top:-2px;}
.tl-title{font-size:12.5px;font-weight:700;}
.tl-date{font-size:10px;color:var(--muted);margin-top:1px;}
.tl-note{font-size:12px;color:var(--text);margin-top:4px;background:var(--g1);padding:8px 10px;border-radius:6px;}

/* ── PHOTO UPLOAD ── */
.photo-upload{border:2px dashed var(--border);border-radius:8px;padding:14px;text-align:center;cursor:pointer;font-size:12px;color:var(--muted);background:var(--g1);transition:all 0.15s;}
.photo-upload:hover{border-color:var(--yd);background:var(--yl);}
.photo-preview{margin-top:8px;}
.photo-preview img{max-width:100%;max-height:160px;border-radius:8px;display:block;box-shadow:var(--shadow);}
.thumb{width:90px;height:90px;border-radius:8px;object-fit:cover;cursor:pointer;box-shadow:var(--shadow);border:1px solid var(--border);}
.photo-missing{display:inline-flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;width:150px;height:90px;border-radius:8px;background:var(--g1);border:1.5px dashed var(--border);color:var(--muted);font-size:10.5px;text-align:center;padding:6px;}

/* ── CATEGORY CHIP LIST ── */
.chip-list{display:flex;flex-wrap:wrap;gap:8px;}
.cat-chip{display:flex;align-items:center;gap:8px;background:var(--w);border:1.5px solid var(--border);border-radius:20px;padding:6px 8px 6px 14px;font-size:12.5px;font-weight:600;}
.cat-chip .cnt{background:var(--g1);color:var(--muted);font-size:10px;font-weight:700;padding:1px 7px;border-radius:10px;}
.cat-chip .del{cursor:pointer;color:var(--muted);width:20px;height:20px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:12px;}
.cat-chip .del:hover{background:var(--redl);color:var(--redd);}
.subcat-block{border:1px solid var(--border);border-radius:10px;padding:12px 14px;margin-bottom:10px;background:var(--w);}
.subcat-block-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;}
.subcat-block-hdr strong{font-family:'Syne',sans-serif;font-size:13px;}

/* ── BOM / PART ROW CARD (catalog + view detail) ── */
.part-row-card{display:flex;flex-direction: column;gap:12px;align-items:start;padding:12px;border:1px solid var(--border);border-radius:10px;margin-bottom:10px;background:var(--g1);}
.part-row-card .prc-photo{width:80px;height:80px;border-radius:8px;object-fit:cover;cursor:pointer;box-shadow:var(--shadow);}
.part-row-card .prc-photo-empty{width:80px;height:80px;border-radius:8px;border:1.5px dashed var(--border);display:flex;align-items:center;justify-content:center;font-size:10px;color:var(--muted);text-align:center;cursor:pointer;background:var(--w);}
.part-view-card{display:flex;gap:14px;padding:14px;border:1px solid var(--border);border-radius:10px;margin-bottom:10px;background:var(--w);}
.part-view-card img{width:84px;height:84px;border-radius:8px;object-fit:cover;flex-shrink:0;cursor:pointer;box-shadow:var(--shadow);}
.part-view-card .pv-empty{width:84px;height:84px;border-radius:8px;background:var(--g1);border:1.5px dashed var(--border);flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:9.5px;color:var(--muted);text-align:center;}
.pv-name{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;}
.pv-meta{font-size:11px;color:var(--muted);margin-top:2px;}
.pv-details{font-size:12px;margin-top:6px;color:var(--text);}

/* ── QR ── */
.qr-box{display:flex;flex-direction:column;align-items:center;gap:8px;padding:16px;background:var(--w);border:1px solid var(--border);border-radius:10px;}
.qr-box .qr-canvas-wrap{background:#fff;padding:8px;border-radius:6px;}
.qr-box .qr-cap{font-family:'DM Mono',monospace;font-size:11px;text-align:center;color:var(--text);}
.status-select{border:1.5px solid var(--border);border-radius:6px;padding:4px 8px;font-size:11.5px;font-weight:700;cursor:pointer;background:var(--w);}
.wizard-steps{display:flex;gap:6px;margin-bottom:16px;flex-wrap:wrap;}
.wizard-step{background:var(--g1);border:1px solid var(--border);border-radius:20px;padding:5px 14px;font-size:11px;font-weight:700;color:var(--muted);}
.wizard-step.done{background:var(--greenl);color:var(--greend);border-color:#b8ebd2;}
.gen-preview-table th, .gen-preview-table td{white-space:nowrap;}

/* ── ENGINEER APP CARD VIEW ── */
.eng-shell{max-width:460px;margin:0 auto;}
.tkt-card{background:var(--w);border-radius:12px;box-shadow:var(--shadow);padding:14px 16px;margin-bottom:12px;cursor:pointer;border-left:4px solid var(--y);transition:transform 0.1s;}
.tkt-card:hover{transform:translateY(-1px);}
.tkt-card-top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px;}
.tkt-card-id{font-family:'DM Mono',monospace;font-size:11px;color:var(--muted);}
.tkt-card-name{font-family:'Syne',sans-serif;font-size:14px;font-weight:700;margin-top:2px;}
.tkt-card-meta{font-size:11.5px;color:var(--muted);margin-top:4px;line-height:1.6;}
.tkt-card-issue{font-size:12px;margin-top:8px;background:var(--g1);padding:8px 10px;border-radius:7px;color:var(--text);}

/* ── DETAIL SECTION ── */
.detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px;}
.detail-item{background:var(--g1);border-radius:8px;padding:10px 12px;}
.detail-label{font-size:9.5px;font-weight:700;text-transform:uppercase;color:var(--muted);letter-spacing:0.5px;margin-bottom:3px;}
.detail-val{font-size:13px;font-weight:600;}
.section-title{font-family:'Syne',sans-serif;font-size:12.5px;font-weight:700;margin:18px 0 10px;padding-top:14px;border-top:1px solid var(--border);display:flex;align-items:center;gap:6px;}
.section-title:first-of-type{border-top:none;padding-top:0;margin-top:0;}

/* ── TICKET DETAIL: HEADER STRIP + SPLIT LAYOUT (left tabs / right content) ── */
.dhdr-strip{background:var(--g1);padding:14px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;flex-wrap:wrap;gap:8px;}
.dhdr-meta{font-size:11px;color:var(--muted);}
.detail-split{display:flex;min-height:420px;max-height:72vh;}
.detail-sidetabs{width:190px;flex-shrink:0;background:var(--g1);border-right:1px solid var(--border);padding:10px;overflow-y:auto;}
.dtab{padding:11px 14px;font-size:12.5px;font-weight:700;color:var(--muted);cursor:pointer;border-left:3px solid transparent;border-radius:0 7px 7px 0;transition:all 0.15s;user-select:none;display:flex;align-items:center;gap:8px;margin-bottom:2px;}
.dtab:hover{color:var(--text);background:rgba(0,0,0,0.03);}
.dtab.active{color:var(--k);border-left-color:var(--y);background:var(--w);box-shadow:var(--shadow);}
.detail-content{flex:1;padding:20px 22px;overflow-y:auto;}

/* ── CLEAN KEY-VALUE LIST (replaces boxy grids for readability) ── */
.kv-list{margin-bottom:4px;}
.kv-row{display:flex;padding:9px 0;border-bottom:1px solid var(--g2);gap:14px;}
.kv-row:last-child{border-bottom:none;}
.kv-key{flex:0 0 130px;font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.4px;padding-top:1px;}
.kv-val{flex:1;font-size:13.5px;font-weight:500;color:var(--text);}

@media (max-width:900px){
  .stat-row{grid-template-columns:repeat(2,1fr);}
  .form-grid, .detail-grid{grid-template-columns:1fr!important;}
  .field.span2, .field.span3{grid-column:span 1!important;}
  .kv-row{flex-direction:column;gap:2px;}
  .kv-key{flex:none;}
  .dhdr-strip{padding:12px 14px;}
  .detail-split{flex-direction:column;max-height:none;}
  .detail-sidetabs{width:100%;display:flex;overflow-x:auto;border-right:none;border-bottom:1px solid var(--border);padding:8px;}
  .dtab{border-left:none;border-bottom:3px solid transparent;border-radius:7px 7px 0 0;flex-shrink:0;white-space:nowrap;margin-bottom:0;}
  .dtab.active{border-left-color:transparent;border-bottom-color:var(--y);box-shadow:none;}
  .detail-content{padding:16px;max-height:60vh;}
}
@media (max-width:768px){
  .app-screen.active{flex-direction:column;}
  .sidebar{width:100%;flex-direction:row;overflow-x:auto;overflow-y:hidden;align-items:center;padding:4px 8px;}
  .sb-logo{display:none;}
  .sb-sect{display:none;}
  .sb-item{flex-shrink:0;margin:0 3px;padding:8px 12px;}
  .sb-bottom{margin-top:0;margin-left:auto;padding:4px;border-top:none;display:flex;align-items:center;}
  .sb-user{display:none;}
  .sb-logout{padding:8px 12px;white-space:nowrap;}
  .content{padding:16px;}
  .stat-row{grid-template-columns:repeat(2,1fr);gap:8px;}
}
</style>