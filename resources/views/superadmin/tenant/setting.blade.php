 @extends('layouts.super_admin')
 @section('title', 'setting')
 @section('page-title', 'Setting')
 @section('page-sub', 'Setting')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 @section('content')

   <style>
        ═══════════════════════════════════ */
    /* :root {
    --y:#F5C400; --yd:#C49A00; --yl:#FFFADC; --yl2:#FFF3A0;
    --k:#0A0A0A; --k2:#141414; --k3:#222222;
    --w:#FFFFFF; --g1:#F5F4F0; --g2:#ECEAE3; --g3:#E0DDD5;
    --text:#1A1A1A; --muted:#7A7672; --border:#E0DDD5;
    --green:#1A9E5C; --greenl:#E6F7EE; --greend:#127240;
    --red:#D93B3B; --redl:#FDEAEA; --redd:#A02020;
    --blue:#2B5CE6; --bluel:#EBF0FF;
    --orange:#E07A00; --orangel:#FFF3E0;
    --radius:12px;
    --shadow:0 2px 14px rgba(0,0,0,0.06);
    } */

    
    

    /* Dashboard specific layout adjustments */
    .dashboard-wrap { position: relative; }
    .dashboard-tabs { 
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px; 
        margin-bottom: 20px;
        padding: 10px 14px;
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow); 
    }
    .tab-item { display: flex; align-items: center; justify-content: center;  gap: 8px; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; color: var(--muted-01); transition: all 0.2s; white-space: nowrap; }
    .tab-item:hover { background: var(--gray-01); color: var(--text-01); }
    .tab-item.active { background: var(--yellow); color: var(--black); }
    .tab-badge { background: var(--red-01); color: #fff; font-size: 10px; padding: 1px 6px; border-radius: 10px; }

    /* ── SCREENS ── */
    .screen{display:none;animation:fadeUp 0.2s ease;}
    .screen.active{display:block;}
    @keyframes fadeUp{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}

    /* ── STATS ROW ── */
    .stat-row{display:grid;grid-template-columns:repeat(5,1fr);gap:12px;margin-bottom:20px;}
    .stat-card{background:var(--white);border-radius:var(--radius);padding:16px 18px;box-shadow:var(--shadow);border-bottom:3px solid var(--gray-02);position:relative;overflow:hidden;}
    .stat-card.y{border-bottom-color:var(--yellow);}
    .stat-card.g{border-bottom-color:var(--green-01);}
    .stat-card.r{border-bottom-color:var(--red-01);}
    .stat-card.b{border-bottom-color:var(--blue-01);}
    .stat-card.o{border-bottom-color:var(--orange-01);}
    .stat-card[onclick]:hover{transform:translateY(-2px);box-shadow:0 4px 20px rgba(0,0,0,0.1);}
    .stat-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.7px;color:var(--muted-01);margin-bottom:6px;}
    .stat-val{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;line-height:1;}
    .stat-sub{font-size:10.5px;color:var(--muted-01);margin-top:5px;}

    /* ── PAGE HEADER ── */
    .page-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:10px;}
    .page-hdr h2{font-family:'Syne',sans-serif;font-size:18px;font-weight:800;}
    .page-hdr p{font-size:12px;color:var(--muted-01);margin-top:2px;}

    /* ── BUTTONS ── */
    .btn-yellow{background:var(--yellow);color:var(--black);}
    .btn-green{background:var(--green-02);color:var(--green-03);border:1px solid #b8ebd2;}
    .btn-red{background:var(--red-02);color:var(--red-03);border:1px solid #f5c0c0;}
    .btn-outline{background:transparent;color:var(--text-01);border:1.5px solid var(--border-01);}
    .btn-sm{padding:5px 11px;font-size:11.5px;}
    .btn-xs{padding:3px 9px;font-size:11px;border-radius:5px;}
    .btn:hover{opacity:0.85;}

    /* ── CARD ── */
    .card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:16px;}
    .card-hdr{padding:13px 18px;border-bottom:1px solid var(--border-01);display:flex;align-items:center;justify-content:space-between;}
    .card-hdr-title{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;}
    .card-body{padding:18px;}

    /* ── TABLE ── */
    .tbl-wrap{overflow-x:auto;}
    table{width:100%;border-collapse:collapse;font-size:12.5px;}
    thead th{background:var(--black)!important;color:var(--yellow)!important;font-family:'Syne',sans-serif;font-size:9.5px;font-weight:700;letter-spacing:0.7px;text-transform:uppercase;padding:9px 14px;text-align:left;white-space:nowrap;}
    tbody tr{border-bottom:1px solid var(--border-01);transition:background 0.1s;}
    tbody tr:hover{background:#fafaf7;}
    tbody td{padding:10px 14px;vertical-align:middle;}
    .tbl-empty{text-align:center;padding:40px;color:var(--muted-01);font-size:13px;}

    /* ── BADGE ── */
    .badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:20px;font-size:10.5px;font-weight:700;white-space:nowrap;}
    .badge-green{background:var(--green-02);color:var(--green-03);}
    .badge-red{background:var(--red-02);color:var(--red-03);}
    .badge-yellow{background:var(--yl);color:var(--yellow-01);}
    .badge-blue{background:var(--blue-02);color:var(--blue-01);}
    .badge-orange{background:var(--orange-02);color:var(--orange-01);}
    .badge-gray{background:var(--gray-02);color:var(--muted-01);}

    /* ── AVATAR ── */
    .av{width:30px;height:30px;border-radius:50%;background:var(--yellow);display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:11px;color:var(--black);flex-shrink:0;font-family:'Syne',sans-serif;}

    /* ── LEAVE BALANCE BAR ── */
    .bal-bar{width:100%;height:6px;background:var(--gray-02);border-radius:10px;overflow:hidden;margin-top:4px;}
    .bal-fill{height:100%;border-radius:10px;background:var(--green-01);transition:width 0.4s;}
    .bal-fill.warn{background:var(--orange-01);}
    .bal-fill.low{background:var(--red-01);}

    /* ── FORM ── */
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
    .form-grid.cols3{grid-template-columns:1fr 1fr 1fr;}
    .field{display:flex;flex-direction:column;gap:5px;}
    .field.span2{grid-column:span 2;}
    .field.span3{grid-column:span 3;}
    label.lbl{font-size:10.5px;font-weight:700;color:var(--muted-01);text-transform:uppercase;letter-spacing:0.4px;}
    input:not([type="checkbox"]),
    input:not([type="radio"]),
    select,
    textarea{
        border:1.5px solid var(--border-01);
        border-radius:7px;
        padding:8px 11px;
        width:100%;
    }
    /* input,select,textarea{border:1.5px solid var(--border-01);border-radius:7px;padding:8px 11px;font-family:'DM Sans',sans-serif;font-size:13px;background:var(--gray-01);color:var(--text-01);outline:none;transition:all 0.15s;width:100%;} */
    input:focus,select:focus,textarea:focus{border-color:var(--yellow-01);background:var(--white);box-shadow:0 0 0 3px rgba(245,196,0,0.1);}

    /* ── MODAL ── */
    .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:200;display:none;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(2px);}
    .modal-overlay.open{display:flex;}
    .modal{background:var(--white);border-radius:14px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,0.25);}
    .modal-hdr{background:var(--black);padding:16px 22px;display:flex;align-items:center;justify-content:space-between;border-radius:14px 14px 0 0;}
    .modal-hdr h3{font-family:'Syne',sans-serif;font-size:14px;font-weight:700;color:var(--white);}
    .modal-close{color:rgba(255,255,255,0.4);cursor:pointer;font-size:18px;line-height:1;}
    .modal-body{padding:22px;}
    .modal-footer{padding:14px 22px;border-top:1px solid var(--border-01);display:flex;gap:8px;justify-content:flex-end;}

    /* ── ALERT ── */
    .alert{display:flex;align-items:flex-start;gap:10px;padding:11px 14px;border-radius:8px;font-size:12.5px;margin-bottom:14px;}
    .alert-warn{background:var(--orange-02);border:1px solid #ffd0a0;color:var(--orange-01);}
    .alert-info{background:var(--blue-02);border:1px solid #c0d4ff;color:var(--blue-01);}
    .alert-success{background:var(--green-02);border:1px solid #b8ebd2;color:var(--green-03);}
    .alert-err{background:var(--red-02);border:1px solid #f5c0c0;color:var(--red-03);}

    /* ── FILTERS ── */
    .filter-row{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:14px;}
    .search-box{display:flex;align-items:center;gap:8px;background:var(--white);border:1.5px solid var(--border-01); border-radius:7px;padding:0px 8px;flex:1;min-width:200px;}
    .search-box input{border:none;background:transparent;outline:none;font-size:13px;width:100%;}
    .filter-select{border:1.5px solid var(--border-01);border-radius:7px;padding:7px 12px;font-size:12.5px;background:var(--white);outline:none;cursor:pointer;}

    /* ── POLICY BOX ── */
    .policy-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px;}
    .policy-item{background:var(--white);border-radius:8px;padding:14px;border-left:3px solid var(--yellow);box-shadow:var(--shadow);}
    .policy-item-label{font-size:9.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:var(--muted-01);margin-bottom:4px;}
    .policy-item-val{font-family:'Syne',sans-serif;font-size:16px;font-weight:800;color:var(--black);}
    .policy-item-note{font-size:10.5px;color:var(--muted-01);margin-top:3px;}

    /* ── TOAST ── */
    #toast{position:fixed;bottom:24px;right:24px;background:var(--black);color:var(--white);padding:12px 18px;border-radius:10px;font-size:13px;font-weight:500;z-index:999;transform:translateY(80px);opacity:0;transition:all 0.3s;max-width:320px;border-left:4px solid var(--yellow);}
    #toast.show{transform:translateY(0);opacity:1;}
    #toast.err{border-left-color:var(--red-01);}
    #toast.ok{border-left-color:var(--green-01);}

    /* ── CALENDAR VIEW ── */
    .cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:2px;margin-top:8px;}
    .cal-day-hdr{text-align:center;font-size:9px;font-weight:700;text-transform:uppercase;color:var(--muted-01);padding:4px;}
    .cal-day{text-align:center;padding:6px 4px;border-radius:5px;font-size:11.5px;cursor:default;position:relative;}
    .cal-day.today{background:var(--yellow);font-weight:700;color:var(--black);}
    .cal-day.leave{background:var(--green-02);color:var(--green-03);font-weight:600;}
    .cal-day.lop{background:var(--red-02);color:var(--red-03);}
    .cal-day.weekend{color:var(--muted-01);background:var(--gray-01);}
    .cal-day.other-month{color:var(--g3);}
    .cal-nav{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
    .cal-nav-btn{background:var(--black);color:var(--yellow);border:none;border-radius:5px;padding:5px 12px;cursor:pointer;font-size:13px;}
    .cal-title{font-family:'Syne',sans-serif;font-size:14px;font-weight:700;}

    /* Hide redundant component parts on dashboard */
    #dash-full-list-section .page-hdr,
    #dash-full-list-section .card:has(.leave-filter-form),
    #dash-middle-section {
        display: none !important;
    }
    
    /* .card-inner{
        padding: 20px;
    } */

    .btn:hover{
        background: var(--yellow);
        color: var(--black);
    }

    .dashboard-tabs-inner{
        width: 100%;
        display: flex;
        gap: 10px;
        overflow-x: auto;
    }

    .card-inner{
        padding: 20px;
    }

    .card-info-box{
        border: 1px solid var(--border-01) !important;
    }

    .input-box-01{
        border: 1.5px solid var(--border-01);
        border-radius: 7px;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        background: var(--gray-01);
        transition: all 0.15s;
        outline: none;
        width: 100%;
   }

    .whatsapp-setting-form{
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap:10px;
        margin-top: 10px;
    }


        .form-switch {
            display: flex;
            gap: 10px;
        }

        .form-switch input {
            width: auto;
        }

        /* //togle statue*/
        .form-switch {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .form-switch .form-check-input {
            appearance: none;
            -webkit-appearance: none;
            width: 42px;
            height: 18px;
            background: #dc3545;
            border-radius: 30px;
            position: relative;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
        }

        .form-switch .form-check-input::before {
            content: "";
            position: absolute;
            width: 15px;
            height: 14px;
            background: #fff;
            border-radius: 50%;
            top: 2px;
            left: 4px;
            transition: all 0.3s ease;
        }

        .form-switch .form-check-input:checked {
            background: #198754;
        }

        .form-switch .form-check-input:checked::before {
            transform: translateX(20px);
        }
 
        .form-check-input:focus{
            box-shadow: none !important;
        }

        .form-check-label {
            font-size: 14px;
            font-weight: 600;
        }

        /* ----- */

        .dashboard-tabs{
            width:100%;
            display:flex;
            align-items:center;
            gap:10px;
            margin-bottom:20px;
            padding:10px 14px;
            background:#fff;
            border-radius:12px;
            box-shadow:0 2px 14px rgba(0,0,0,.06);
        }

        .dashboard-tabs-inner{
            width:100%;
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .tab-item{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            padding:10px 18px;
            border-radius:8px;
            cursor:pointer;
            font-size:13px;
            font-weight:600;
            color:#777;
            text-decoration:none;
            transition:.2s;
        }

        .tab-item:hover{
            background:#f5f5f5;
            color:#111;
        }

        .tab-item.active{
            background:var(--yellow);
            color:var(--black) !important;
        }

        .tab-content .card{
            border:none;
            box-shadow:0 2px 14px rgba(0,0,0,.06);
            border-radius:12px;
        }

        .tab-content > .tab-pane{
            display:none !important;
        }

        .tab-content > .tab-pane.active{
            display:block !important;
        }

        .whatsapp-template-text-box{
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 20px 0px 20px;
        }

        .payment-getway-box{
            padding: 0px 20px 20px 20px;
        }

        /* responsive css start  */

        @media(max-width:1199px){
            .dashboard-tabs{
                flex-wrap: wrap;
            }
        }

        @media(max-width:991px){
            .tab-item{
                white-space:nowrap;
            }

            .card-02{
                background: transparent;
                box-shadow: none;
                border: none;
            }

            .dashboard-tabs-inner{
                overflow: hidden;
                flex-wrap: wrap;
            }

            .template-table-wrapper,
            .template-table-wrapper thead,
            .template-table-wrapper tbody,
            .template-table-wrapper th,
            .template-table-wrapper td,
            .template-table-wrapper tr{
                display:block;
                width:100%;
            }

            .template-table-wrapper thead{
                display:none;
            }

            .template-table-wrapper tr{
                background:#fff;
                border:1px solid #ddd;
                border-radius:10px;
                /* margin-bottom:15px; */
                padding:15px;
            }

            .template-table-wrapper td{
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:15px;
                padding:10px 0;
                border:none !important;
                text-align:right;
                word-break:break-word;
            }

            .template-table-wrapper td::before{
                content:attr(data-label);
                font-weight:600;
                color:#333;
                text-align:left;
                flex:0 0 100px;
            }

            .template-table-wrapper .form-check{
                margin-top:8px;
                justify-content:flex-end;
            }

            .template-code-box, .description-box{
                text-align: end;
                line-break: anywhere;
            }

            .form-switch-02 {
                display: flex;
                gap: 10px;
                align-items: center;
            }

            .whatsapp-template-text-box {
                padding: 20px 0px 20px 0px;
                flex-wrap: wrap;
                gap: 10px;
            }
        }

        @media(max-width:575px){
            .whatsapp-setting-form{
                grid-template-columns: repeat(1, 1fr);
            }
        }
    
</style>
 
     <div class="nk-block">
             <div class="card-inner-group">
                 <div class="col-12 mb-4">
                    <div class="dashboard-tabs">
                        <div class="dashboard-tabs-inner dashboard-tabs-inner-02">
                            <a href="{{ route('superadmin.tenant.index', ['type' => $type]) }}" class="btn btn-outline btn-sm"> ← Back </a>
                            <a class="tab-item active"
                                data-bs-toggle="tab"
                                href="#emailTab"
                                role="tab">
                                {{-- 📧 Email --}}
                                Social Media
                            </a>

                            {{-- <a class="tab-item "
                                data-bs-toggle="tab"
                                href="#whatsappTab"
                                role="tab">
                                💬 WhatsApp
                            </a> --}}

                            <a class="tab-item"
                                data-bs-toggle="tab"
                                href="#whatsappTemplateTab"
                                role="tab">
                                📝 Templates
                            </a>

                            {{-- <a class="tab-item"
                                data-bs-toggle="tab"
                                href="#activateTab"
                                role="tab">
                                ⚙️ SMS
                            </a> --}}

                            <a class="tab-item"
                                data-bs-toggle="tab"
                                href="#paymentTab"
                                role="tab">
                                💳 Payment
                            </a>

                            <a class="tab-item"
                                data-bs-toggle="tab"
                                href="#checkoutTab"
                                role="tab">
                                🛒 Checkout
                            </a>

                        </div>
                    </div>
                </div>
             </div>
                
                 {{-- BODY --}}
                 
                <div class="card-innegsr">
                    <div class="row m-0">
                        {{-- TAB CONTENT --}}
                        <div class="col-12 p-0">
                            <div class="tab-content">

                                {{-- EMAIL TAB --}}
                                <div class="tab-pane fade show active" id="emailTab" role="tabpanel">
                                    
                                    <div class="card card-info-box">
                                        <div class="card-inner card-info-wrapper">

                                            <h5 class="mb-2">Email (SMTP) Settings</h5>
                                                            <div class="toggle-btn">
                                                                <form
                                                                    action="{{ route('superadmin.tenant.updateStatus', $tenant->id) }}#emailTab"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    
                                                                   @php
                                                                    $status = ($setting && $setting->is_active) ? 'active' : 'inactive';
                                                                    $next = $status == 'active' ? 'inactive' : 'active';
                                                                   @endphp
                                                                    <input type="hidden" name="type" value="mail">
                                                                    <input type="hidden" name="status" value="{{ $next }}">
                                                                    <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                                    <input type="hidden" name="store_type" value="{{ $type }}">
                                                                    <div class="form-check form-switch" style="padding-left: 32px;">
                                                                     {{-- <input class="form-check-input form-toggle"
                                                                        type="checkbox"
                                                                        onchange="this.form.submit()"
                                                                        {{ ($setting && $setting->is_active) ? 'checked' : '' }}> --}}

                                                                        <input class="form-check-input  setting-toggle"
                                                                            type="checkbox"
                                                                            data-type="mail"
                                                                            {{ ($setting && $setting->is_active) ? 'checked' : '' }}>
                                                                            <label
                                                                                class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                                {{ ucfirst($status) }}
                                                                            </label>
                                                                    </div>
                                                                </form> 
                                                                
                                                                
                                                            </div>

                                            <span class="alt-mail-msg"></span>
                                            
                                            <form id="mailSettingsForm"
                                                action="{{ route('superadmin.tenant.mail') }}"
                                                method="POST">
                                                @csrf
                                            <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                            <input type="hidden" name="type" value="{{ $type }}">
                                                <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">

                                                <div class="whatsapp-setting-form">

                                                    <div class="input-field">
                                                        <label class="form-label">SMTP Host</label>
                                                        <input type="text"
                                                            class="form-control input-box-01"
                                                            name="mail_host"
                                                            value="{{ $setting->config['mail_host'] ?? '' }}"
                                                            required>
                                                    </div>

                                                    <div class="input-field">
                                                        <label class="form-label">SMTP Port</label>
                                                        <input type="number"
                                                            class="form-control input-box-01" 
                                                            name="mail_port"
                                                            value="{{ $setting->config['mail_port'] ?? '' }}"
                                                            required>
                                                    </div>

                                                    <div class="input-field">
                                                        <label class="form-label">SMTP Username</label>
                                                        <input type="email"
                                                            class="form-control input-box-01"
                                                            name="mail_user_name"
                                                            value="{{ $setting->config['mail_user_name'] ?? '' }}"
                                                            required>
                                                    </div>

                                                    <div class="input-field">
                                                        <label class="form-label">SMTP Password</label>
                                                        <input type="password"
                                                            class="form-control input-box-01"
                                                            name="mail_password"
                                                            value="{{ $setting->config['mail_password'] ?? '' }}"
                                                            required>
                                                    </div>

                                                    <div class="input-field">
                                                        <label class="form-label">Encryption Type</label>

                                                        <select class="form-select"
                                                            name="mail_encription_type"
                                                            required>

                                                            <option value="">Select</option>

                                                            <option value="none"
                                                                {{ ($setting->config['mail_encription_type'] ?? '') == 'none' ? 'selected' : '' }}>
                                                                None
                                                            </option>

                                                            <option value="ssl"
                                                                {{ ($setting->config['mail_encription_type'] ?? '') == 'ssl' ? 'selected' : '' }}>
                                                                SSL
                                                            </option>

                                                            <option value="tls"
                                                                {{ ($setting->config['mail_encription_type'] ?? '') == 'tls' ? 'selected' : '' }}>
                                                                TLS
                                                            </option>

                                                        </select>
                                                    </div>

                                                    <div class="input-field">
                                                        <label class="form-label">Mail From</label>
                                                        <input type="text"
                                                            class="form-control input-box-01"
                                                            name="mail_from_name"
                                                            value="{{ $setting->config['mail_from_name'] ?? '' }}"
                                                            required>
                                                    </div>

                                                    <div class="input-field">
                                                        <label class="form-label">Email Limit</label>
                                                        <input type="number"
                                                            class="form-control input-box-01"
                                                            name="mail_limit"
                                                           value="{{ $setting->config['mail_limit'] ?? '' }}">
                                                    </div>

                                                </div>

                                                <div class="mt-4 text-end">
                                                    <button type="submit" class="btn btn-primary">
                                                        Save Settings
                                                    </button>
                                                </div>

                                            </form>

                                        </div>
                                    </div>

                                    {{-- WHATSAPP TAB --}}
                                    {{-- <div class="tab-pane fade" id="whatsappTab"  role="tabpanel"> --}}
                                        <div class="card card-info-box"  id="whatsappTab">
                                                <div class="card-inner">
                                                    <div class="toggle-btn">

                                                        <h5 class="mb-2">WhatsApp Settings</h5>
                                                                @php
                                                                    $status = ($whatsappSetting && $whatsappSetting->is_active)
                                                                        ? 'active'
                                                                        : 'inactive';

                                                                    $next = $status == 'active' ? 'inactive' : 'active';
                                                                    @endphp

                                                                <form
                                                                    action="{{ route('superadmin.tenant.updateStatus', $tenant->id) }}#whatsappTab"
                                                                    method="POST">
                                                                    @csrf @method('PUT')
                                                                    <input type="hidden" name="type" value="whatsapp">
                                                                    <input type="hidden" name="status" value="{{ $next }}">
                                                                    <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                                    <input type="hidden" name="store_type" value="{{ $type }}">
                                                                    <div class="form-check form-switch" style="padding-left: 32px;">

                                                                        {{-- <input class="form-check-input" type="checkbox"
                                                                            onchange="this.form.submit()"
                                                                            {{ ($whatsappSetting && $whatsappSetting->is_active) ? 'checked' : '' }}> --}}

                                                                            <input class="form-check-input setting-toggle"
                                                                                type="checkbox"
                                                                                data-type="whatsapp"
                                                                                {{ ($whatsappSetting && $whatsappSetting->is_active) ? 'checked' : '' }}>
                                                                        <label
                                                                            class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                            {{ ucfirst($status) }}
                                                                        </label>
                                                                    </div>
                                                                </form>
                                                    </div>
                                                    <span class="alt-whatsapp-msg"></span>
                                                    <form id="whatsappSettingsForm"
                                                        action="{{ route('superadmin.tenant.whatsapp') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                        <input type="hidden" name="type" value="{{ $type }}">
                                            
                                                        <div class="whatsapp-setting-form">
                                                            <div class="input-field">
                                                                <label class="form-label">WhatsApp API URL</label>
                                                                <input type="text" class="form-control input-box-01"
                                                                    name="whatsapp_api_url"
                                                                    value="{{ $whatsappSetting->config['whatsapp_api_url'] ?? '' }}" required>
                                                            </div>

                                                            <div class="input-field">
                                                                <label class="form-label">API Key / Token</label>
                                                                <input type="text" class="form-control input-box-01"
                                                                    name="token"
                                                                    value="{{ $whatsappSetting->config['token'] ?? '' }}" required>
                                                            </div>

                                                            <div class="input-field">
                                                                <label class="form-label">Business Number</label>
                                                                <input type="text" class="form-control input-box-01"
                                                                    name="whatsapp_bussiness_number"
                                                                    placeholder="Enter phone number" pattern="[0-9]{10}"
                                                                    maxlength="10" required
                                                                    value="{{ $whatsappSetting->config['whatsapp_bussiness_number'] ?? '' }}">
                                                            </div>

                                                            <div class="input-field">
                                                                <label class="form-label">Sender ID / Phone Number ID</label>
                                                                <input type="text" class="form-control input-box-01"
                                                                    name="sender_id"
                                                                    value="{{ $whatsappSetting->config['sender_id'] ?? '' }}">
                                                            </div>

                                                            <div class="input-field">
                                                                <label class="form-label">WhatsApp Limit</label>
                                                                <input type="number" class="form-control input-box-01"
                                                                    name="whatsapp_limit" 
                                                                    value="{{ $whatsappSetting->config['whatsapp_limit'] ?? 20 }}">
                                                            </div>
                                                        </div>

                                                        <div class="mt-4 text-end">
                                                            <button class="btn btn-primary" id="saveWhatsappBtn">
                                                                <em class="icon ni ni-save"></em> Save Settings
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                        </div>

                                    {{-- </div> --}}


                                    {{-- SMS TAB --}}
                                    {{-- <div class="tab-pane fade" id="activateTab" role="tabpanel"> --}}
                                        <div class="card card-info-box" id="activateTab">
                                                <div class="card-inner">
                                                    <h5 class="mb-2">SMS Settings</h5>
                                                    <span class="alt-sms-msg"></span>
                                                            <div class="toggle-btn">
                                                                    @php
                                                                    $status = ($smsSetting && $smsSetting->is_active)
                                                                        ? 'active'
                                                                        : 'inactive';

                                                                    $next = $status == 'active' ? 'inactive' : 'active';
                                                                    @endphp

                                                                <form
                                                                    action="{{ route('superadmin.tenant.updateStatus', $tenant->id) }}#activateTab"
                                                                    method="POST">
                                                                    @csrf @method('PUT')
                                                                    <input type="hidden" name="type" value="sms">
                                                                    <input type="hidden" name="status" value="{{ $next }}">
                                                                    <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                                    <input type="hidden" name="store_type" value="{{ $type }}">
                                                                    <div class="form-check form-switch ">
                                                                       

                                                                            <input class="form-check-input  setting-toggle"
                                                                                    type="checkbox"
                                                                                    data-type="sms"
                                                                                    {{ ($smsSetting && $smsSetting->is_active) ? 'checked' : '' }}>
                                                                        <label
                                                                            class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                            {{ ucfirst($status) }}
                                                                        </label>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                    <span class="alt-smd-msg"></span>
                                                    <form id="smsSettingsForm"
                                                        action="{{ route('superadmin.tenant.sms') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                        <input type="hidden" name="type" value="{{ $type }}">
                                            
                                                        <div class="whatsapp-setting-form">
                                                                <div class="input-field">
                                                                    <label class="form-label">SMS Provider</label>
                                                                    <input type="text"
                                                                        class="form-control input-box-01"
                                                                        name="sms_provider"
                                                                        value="{{ $smsSetting->config['sms_provider'] ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="input-field">
                                                                    <label class="form-label">SMS API URL</label>
                                                                    <input type="text"
                                                                        class="form-control input-box-01"
                                                                        name="base_url"
                                                                        value="{{ $smsSetting->config['base_url'] ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="input-field">
                                                                    <label class="form-label">SMS API Key</label>
                                                                    <input type="text"
                                                                        class="form-control input-box-01"
                                                                        name="api_key"
                                                                        value="{{ $smsSetting->config['api_key'] ?? '' }}"
                                                                        required>
                                                                </div>

                                                                <div class="input-field">
                                                                    <label class="form-label">Sender ID</label>
                                                                    <input type="text"
                                                                        class="form-control input-box-01"
                                                                        name="sender_id"
                                                                        value="{{ $smsSetting->config['sender_id'] ?? '' }}"
                                                                        required>
                                                                </div>
                                                                <div class="input-field">
                                                                    <label class="form-label">Encryption Type</label>

                                                                    <select class="form-select"
                                                                        name="sms_encription_type"
                                                                        required>

                                                                        <option value="">Select</option>
                                                                        <option value="ssl"
                                                                            {{ ($smsSetting->config['sms_encription_type'] ?? '') == 'ssl' ? 'selected' : '' }}>
                                                                            SSL
                                                                        </option>

                                                                        <option value="tls"
                                                                            {{ ($smsSetting->config['sms_encription_type'] ?? '') == 'tls' ? 'selected' : '' }}>
                                                                            TLS
                                                                        </option>

                                                                    </select>
                                                                </div>

                                                                <div class="input-field">
                                                                    <label class="form-label">SMS Route</label>
                                                                    <input type="text"
                                                                        class="form-control input-box-01"
                                                                        name="sms_route"
                                                                        value="{{ $smsSetting->config['sms_route'] ?? '' }}">
                                                                </div>

                                                                <div class="input-field">
                                                                    <label class="form-label">Entity ID</label>
                                                                    <input type="text"
                                                                        class="form-control input-box-01"
                                                                        name="sms_entity_id"
                                                                        value="{{ $smsSetting->config['sms_entity_id'] ?? '' }}">
                                                                </div>
                                                                <div class="input-field">
                                                                    <label class="form-label">SMS Limit</label>
                                                                    <input type="number"
                                                                        class="form-control input-box-01"
                                                                        name="sms_limit"
                                                                        value="{{ $smsSetting->config['sms_limit'] ?? 0 }}">
                                                                </div>

                                                            </div>
                                                        <div class="mt-4 text-end">
                                                            <button class="btn btn-primary" id="saveSMSBtn">
                                                                <em class="icon ni ni-save"></em> Save Settings
                                                            </button>
                                                        </div>
                                                    </form>

                                                </div>
                                            </div>
                                    {{-- </div> --}}
                                </div>

                

                                {{-- TEMPLATE TAB --}}
                                <div class="tab-pane fade" id="whatsappTemplateTab" role="tabpanel">
  
                                    <div class="table-responsive">
                                                    <div class="card card-02">
                                                        <div class="whatsapp-template-text-box">
                                                             <h5>WhatsApp Template</h5>
                                                            <div class="template-active-btn">
                                                                <button class="btn btn-primary btn-sm" id="activateAllBtn">
                                                                    Activate All
                                                                </button>

                                                                <button class="btn btn-danger btn-sm" id="deactivateAllBtn">
                                                                    Deactivate All
                                                                </button>
                                                            </div>
                                                        </div>
                                                       
                                                        <div class="card-body">
                                                        <div class="table-responsive template-table-box">
                                                            <table class="table table-bordered template-table-wrapper mb-0">
                                                                <thead>
                                                                    <tr>
                                                                        <th>#</th>
                                                                         <th>Tenant </th>
                                                                        <th>Template Code</th>
                                                                        <th>Description</th>
                                                                    </tr>
                                                                </thead>

                                                                <tbody>

                                                                    @forelse($whatsappTemplates as $key => $template)

                                                                        @php
                                                                            $checked = in_array($template->id, $activeTemplates);
                                                                        @endphp

                                                                        <tr>

                                                                            <td data-label="#">
                                                                                {{ $key + 1 }}
                                                                            </td>

                                                                            <td data-label="#">
                                                                               {{ $template->tenant?->name ?? 'Chalo Online' }}
                                                                            </td>

                                                                            <td data-label="Template Code">
                                                                                <div style="display:flex; flex-direction:column; gap:5px;">
                                                                                {{ $template->template_code }}

                                                                                <div class="form-check form-switch form-switch-02">

                                                                                    <input
                                                                                        class="form-check-input templateToggle"
                                                                                        type="checkbox"
                                                                                        data-tenant="{{ $template->tenant_id }}"
                                                                                        data-template="{{ $template->id }}"
                                                                                        {{ $checked ? 'checked' : '' }}
                                                                                    >

                                                                                    <label class="form-check-label">
                                                                                        {{ $checked ? 'Active' : 'Inactive' }}
                                                                                    </label>

                                                                                </div>
                                                                                </div>
                                                                            </td>

                                                                        

                                                                            <td data-label="Description">
                                                                                <div class="description-box">
                                                                                <b> {{ $template->template_name }} </b><br>
                                                                                {{ $template->description }}
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @empty

                                                                        <tr>
                                                                            <td colspan="7" class="text-center">
                                                                                No Templates Found
                                                                            </td>
                                                                        </tr>

                                                                    @endforelse

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        </div>
                                                    </div>
                                                                                                        
                                                </div>
                                    </div>

                                
                            
                              
                              

                                {{-- PAYMENT TAB --}}
                               
                               <div class="tab-pane fade" id="paymentTab" role="tabpanel">
                                    <div class="card">
                                        <div class="card-inner">
                                            <h5>Payment</h5>
                                            @php
                                            $status = $tenant->gateway_charges_status ?? 'inactive';
                                            @endphp

                                                <form action="{{ route('superadmin.tenant.update_gateway_status', $tenant->id) }}#paymentTab"
                                                    method="POST">

                                                    @csrf
                                                    @method('PUT')

                                                    <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                    <input type="hidden" name="store_type" value="{{ $type }}">

                                                    <input type="hidden"
                                                        id="gateway_status"
                                                        name="status"
                                                        value="{{ $status == 'active' ? 1 : 0 }}">

                                                    <div class="form-check form-switch" style="padding-left: 30px;">

                                                        <input class="form-check-input gateway-toggle"
                                                            type="checkbox"
                                                            {{ $status == 'active' ? 'checked' : '' }}>

                                                        <label class="form-check-label">
                                                            {{ ucfirst($status) }}
                                                        </label>

                                                    </div>
                                                </form>
                                            </div>

                                            {{-- Gateway Charges Form --}}
                                            <form action="{{ route('superadmin.tenant.update_default_setting', [
                                                    'id' => $tenant->id,
                                                    'type' => $type
                                                ]) }}#paymentTab"
                                                method="POST">

                                                @csrf
                                                @method('PUT')

                                                <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                <input type="hidden" name="type" value="{{ $type }}">

                                                <div class="payment-getway-box">
                                                    <div class="payment-getway-inner-box" style="margin-bottom:10px;">
                                                        <label class="form-label">
                                                            Payment Gateway Charges (%)
                                                        </label>

                                                        <input type="number"
                                                            name="payment_gateway_charge"
                                                            value="{{ $tenant->gateway_charges ?? 0 }}">
                                                    </div>

                                                     <div class="payment-getway-inner-box">
                                                        <button type="submit" class="btn btn-primary">
                                                            <em class="icon ni ni-save"></em>
                                                            Save
                                                        </button>
                                                    </div>

                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>






                                {{-- CHECKOUT TAB --}}
                                {{-- <div class="tab-pane fade" id="checkoutTab" role="tabpanel">
                                
                                        <div class="card">
                                             <div class="card-inner">
                                                 <h5 class="mb-3">Checkout Payment Options</h5>

                                                 @php
                                                     $checkout = $checkoutSetting;
                                                 @endphp

                                                 <table class="table">
                                                     @foreach ([
                                                                'store_purchase' => 'In Store Purchase',
                                                                'cash' => 'Cash',
                                                                'cod' => 'Cash on Delivery',
                                                                'book_now' => 'Book for Now',
                                                                'emi' => 'EMI',
                                                            ] as $key => $label)
                                                        @php
                                                             $status = $checkout->$key ?? 'active';
                                                             $next = $status === 'active' ? 'inactive' : 'active';
                                                         @endphp

                                                         <tr>
                                                             <td>{{ $label }}</td>
                                                             <td>
                                                                 <form method="POST"
                                                                     action="{{ route('superadmin.checkout.setting.update', $tenant->id) }}#checkoutTab">
                                                                     @csrf
                                                                     @method('PUT')

                                                                     <input type="hidden" name="field" value="{{ $key }}">
                                                                     <input type="hidden" name="status" value="{{ $next }}">

                                                                          <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                                         <input type="hidden" name="type" value="{{ $type }}">

                                                                     <div class="form-check form-switch">
                                                                         <input class="form-check-input" type="checkbox"
                                                                             onchange="this.form.submit()"
                                                                             {{ $status == 'active' ? 'checked' : '' }}>

                                                                         <label
                                                                             class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                             {{ ucfirst($status) }}
                                                                         </label>
                                                                     </div>
                                                                 </form>
                                                             </td>
                                                         </tr>
                                                     @endforeach
                                                 </table>
                                             </div>
                                        </div>
                                </div> --}}

                                {{-- CHECKOUT TAB --}}
                                <div class="tab-pane fade" id="checkoutTab" role="tabpanel">
                                    <div class="card">
                                        <div class="card-inner">
                                            <h5 class="mb-3">Checkout Payment Options</h5>

                                            @php
                                                $checkout = $checkoutSetting;
                                            @endphp

                                            <table class="table">
                                                @foreach ([
                                                    'store_purchase' => 'In Store Purchase',
                                                    'cash' => 'Cash',
                                                    'cod' => 'Cash on Delivery',
                                                    'book_now' => 'Book for Now',
                                                    'emi' => 'EMI',
                                                ] as $key => $label)

                                                    @php
                                                        $status = $checkout->$key ?? 'active';
                                                        $next = $status === 'active' ? 'inactive' : 'active';
                                                    @endphp

                                                    <tr>
                                                        <td>{{ $label }}</td>
                                                        <td>
                                                    
                                                            <form class="checkoutToggleForm"
                                                                method="POST"
                                                                action="{{ route('superadmin.checkout.setting.update', $tenant->id) }}#checkoutTab">

                                                                @csrf
                                                                @method('PUT')

                                                                <input type="hidden" name="field" value="{{ $key }}">
                                                                <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">
                                                                <input type="hidden" name="type" value="{{ $type }}">

                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input checkout-toggle"
                                                                        type="checkbox"
                                                                        {{ $status == 'active' ? 'checked' : '' }}>

                                                                    <label class="form-check-label {{ $status == 'active' ? 'text-success' : 'text-danger' }}">
                                                                        {{ ucfirst($status) }}
                                                                    </label>
                                                                </div>

                                                            </form>
                                                        </td>
                                                    </tr>

                                                @endforeach
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
    </div>
    


     
     <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>  

    
    <script>
        document.addEventListener("DOMContentLoaded", function () {

        function activateTab(hash){

            if(!hash) hash = "#emailTab";

            document.querySelectorAll('.tab-item').forEach(tab=>{
                tab.classList.remove('active');
            });

            document.querySelectorAll('.tab-pane').forEach(pane=>{
                pane.classList.remove('show','active');
            });

            let activeLink = document.querySelector('.tab-item[href="'+hash+'"]');
            let activePane = document.querySelector(hash);

            if(activeLink) activeLink.classList.add('active');
            if(activePane) activePane.classList.add('show','active');
        }

        activateTab(window.location.hash);

        document.querySelectorAll('.tab-item').forEach(tab=>{

            tab.addEventListener('click',function(e){

                e.preventDefault();

                let hash = this.getAttribute('href');

                history.replaceState(null,null,hash);

                activateTab(hash);
            });

        });

     });
    </script>
     <script>
         $(document).ready(function() {

             $('#mailSettingsForm').on('submit', function(e) {
                 e.preventDefault();

                 let form = $(this);
                 let url = form.attr('action');
                 let formData = form.serialize();
                 console.log(formData);
                 // Clear old errors
                 $('.text-danger').text('');
                 $('#saveBtn').prop('disabled', true).text('Saving...');

                 $.ajax({
                     url: url,
                     type: "POST",
                     data: formData,
                     success: function(response) {

                         $('#saveBtn').prop('disabled', false).text('Save Settings');

                         if (response.status === true) {
                             $('.alt-mail-msg').html('<span class="text-success">' + response
                                 .message + '</span>');
                             toastr.success(response.message);
                         } else {
                             $('.alt-mail-msg').html('<span class="text-danger">' + response
                                 .message + '</span>');
                             toastr.error(response.message);
                         }
                         setTimeout(() => {
                             $('.alt-mail-msg').html('');
                         }, 3000);
                     },
                     error: function(xhr) {

                         $('#saveBtn').prop('disabled', false).text('Save Settings');

                         if (xhr.status === 422) {
                             let errors = xhr.responseJSON.errors;
                             $.each(errors, function(key, value) {
                                 $('.error-' + key).text(value[0]);
                             });
                         } else {
                             $('.alt-mail-msg').html(
                                 '<span class="text-danger">Something went wrong. Please try again</span>'
                             );
                             toastr.error('Something went wrong. Please try again.');
                             setTimeout(() => {
                                 $('.alt-mail-msg').html('');
                             }, 3000);
                         }
                     }
                 });
             });



             $('#whatsappSettingsForm').on('submit', function(e) {
                 e.preventDefault();

                 let form = $(this);
                 let url = form.attr('action');
                 let formData = form.serialize();
                 console.log(formData);
                 // Clear old errors
                 $('.text-danger').text('');
                 $('#saveWhatsappBtn').prop('disabled', true).text('Saving...');

                 $.ajax({
                     url: url,
                     type: "POST",
                     data: formData,
                     success: function(response) {

                         $('#saveWhatsappBtn').prop('disabled', false).text('Save Settings');

                         if (response.status === true) {
                             $('.alt-whatsapp-msg').html('<span class="text-success">' + response
                                 .message + '</span>');
                             toastr.success(response.message);
                         } else {
                             $('.alt-whatsapp-msg').html('<span class="text-danger">' + response
                                 .message + '</span>');
                             toastr.error(response.message);
                         }
                         setTimeout(() => {
                             $('.alt-whatsapp-msg').html('');
                         }, 3000);
                     },
                     error: function(xhr) {

                         $('#saveWhatsappBtn').prop('disabled', false).text('Save Settings');

                         if (xhr.status === 422) {
                             let errors = xhr.responseJSON.errors;
                             $.each(errors, function(key, value) {
                                 $('.error-' + key).text(value[0]);
                             });
                         } else {
                             $('.alt-whatsapp-msg').html(
                                 '<span class="text-danger">Something went wrong. Please try again</span>'
                             );
                             toastr.error('Something went wrong. Please try again.');
                             setTimeout(() => {
                                 $('.alt-whatsapp-msg').html('');
                             }, 3000);
                         }
                     }
                 });
             });


             $('#smsSettingsForm').on('submit', function(e) {
                 e.preventDefault();

                 let form = $(this);
                 let url = form.attr('action');
                 let formData = form.serialize();
                 console.log(formData);
                 // Clear old errors
                 $('.text-danger').text('');
                 $('#saveSMSBtn').prop('disabled', true).text('Saving...');

                 $.ajax({
                     url: url,
                     type: "POST",
                     data: formData,
                     success: function(response) {

                         $('#saveSMSBtn').prop('disabled', false).text('Save Settings');

                         if (response.status === true) {
                             $('.alt-sms-msg').html('<span class="text-success">' + response
                                 .message + '</span>');
                             toastr.success(response.message);
                         } else {
                             $('.alt-sms-msg').html('<span class="text-danger">' + response
                                 .message + '</span>');
                             toastr.error(response.message);
                         }
                         setTimeout(() => {
                             $('.alt-sms-msg').html('');
                         }, 3000);
                     },
                     error: function(xhr) {

                         $('#saveSMSBtn').prop('disabled', false).text('Save Settings');

                         if (xhr.status === 422) {
                             let errors = xhr.responseJSON.errors;
                             $.each(errors, function(key, value) {
                                 $('.error-' + key).text(value[0]);
                             });
                         } else {
                             $('.alt-sms-msg').html(
                                 '<span class="text-danger">Something went wrong. Please try again</span>'
                             );
                             toastr.error('Something went wrong. Please try again.');
                             setTimeout(() => {
                                 $('.alt-sms-msg').html('');
                             }, 3000);
                         }
                     }
                 });
             });



             $('#paymentgatewaySettingsForm').on('submit', function(e) {
                 e.preventDefault();

                 let form = $(this);
                 let url = form.attr('action');
                 let formData = form.serialize();
                 console.log(formData);
                 // Clear old errors
                 $('.text-danger').text('');
                 $('#saveGatewayBtn').prop('disabled', true).text('Saving...');

                 $.ajax({
                     url: url,
                     type: "POST",
                     data: formData,
                     success: function(response) {

                         $('#saveGatewayBtn').prop('disabled', false).text('Save Settings');

                         if (response.status === true) {
                             $('.alt-payment-msg').html('<span class="text-success">' + response
                                 .message + '</span>');
                             toastr.success(response.message);
                         } else {
                             $('.alt-payment-msg').html('<span class="text-danger">' + response
                                 .message + '</span>');
                             toastr.error(response.message);
                         }
                         setTimeout(() => {
                             $('.alt-payment-msg').html('');
                         }, 3000);
                     },
                     error: function(xhr) {

                         $('#saveGatewayBtn').prop('disabled', false).text('Save Settings');

                         if (xhr.status === 422) {
                             let errors = xhr.responseJSON.errors;
                             $.each(errors, function(key, value) {
                                 $('.error-' + key).text(value[0]);
                             });
                         } else {
                             $('.alt-payment-msg').html(
                                 '<span class="text-danger">Something went wrong. Please try again</span>'
                             );
                             toastr.error('Something went wrong. Please try again.');
                             setTimeout(() => {
                                 $('.alt-payment-msg').html('');
                             }, 3000);
                         }
                     }
                 });
             });

         });
     </script>
   
     <script>

    $(document).ready(function () {

        $('.templateToggle').change(function () {

            let toggle = $(this);

            let templateId = toggle.data('template');

            let status = toggle.is(':checked')
                ? 'active'
                : 'inactive';
            let newTenantId   = toggle.data('tenant');

            $.ajax({

                url: "{{ route('superadmin.tenant.whatsapp.template.status') }}",

                type: "POST",

                data: {
                    _token: "{{ csrf_token() }}",
                    new_tenant_id: newTenantId,
                    template_id: templateId,
                    tenant_id: "{{ $tenant->id }}",
                    status: status,
                     type: "{{ $type }}" 
                },

                success: function (response) {

                    // LABEL CHANGE
                    toggle.closest('.form-check')
                        .find('.form-check-label')
                        .text(status === 'active' ? 'Active' : 'Inactive');

                    toastr.success(response.message);
                }
            });

        });

        // ACTIVATE ALL
        $('#activateAllBtn').click(function () {

            updateAllTemplates('active');
        });

        // DEACTIVATE ALL
        $('#deactivateAllBtn').click(function () {

            updateAllTemplates('inactive');
        });

        function updateAllTemplates(status)
        {
            $.ajax({

                url: "{{ route('superadmin.tenant.whatsapp.template.all') }}",

                type: "POST",

                data: {
                    _token: "{{ csrf_token() }}",
                    tenant_id: "{{ $tenant->id }}",
                    status: status,
                      type: "{{ $type }}" 
                },

                success: function (response) {

                    $('.templateToggle').each(function () {

                        $(this).prop(
                            'checked',
                            status == 'active'
                        );

                        // LABEL UPDATE
                        $(this).closest('.form-check')
                            .find('.form-check-label')
                            .text(status === 'active'
                                ? 'Active'
                                : 'Inactive');
                    });

                    toastr.success(response.message);
                }
            });
        }

    });
    </script>

    {{-- ajax check status active inactive  --}}
    <script>
    $(document).ready(function () {

        $('.checkout-toggle').on('change', function () {

            let checkbox = $(this);
            let form = checkbox.closest('form');

            let status = checkbox.is(':checked') ? 'active' : 'inactive';

            let url = form.attr('action');

            let field = form.find('input[name="field"]').val();
            let tenant_id = form.find('input[name="tenant_id"]').val();
            let type = form.find('input[name="type"]').val();

            let label = form.find('.form-check-label');

            $.ajax({
                url: url,
                type: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),

                    // 🔥 IMPORTANT FIX FOR 405 ERROR
                    _method: "PUT",

                    field: field,
                    tenant_id: tenant_id,
                    type: type,
                    status: status
                },

                success: function (response) {

                    // UI UPDATE
                    label.text(status.charAt(0).toUpperCase() + status.slice(1));

                    label.removeClass('text-success text-danger');
                    label.addClass(status === 'active' ? 'text-success' : 'text-danger');

                    if (typeof toastr !== "undefined") {
                        toastr.success(response.message);
                    }
                },

                error: function () {

                    // rollback toggle
                    checkbox.prop('checked', !checkbox.is(':checked'));

                    if (typeof toastr !== "undefined") {
                        toastr.error('Update failed');
                    } else {
                        alert('Update failed');
                    }
                }
            });

        });

    });
    </script>

   <script>
  $(document).ready(function () {

    $('.setting-toggle').on('change', function () {

        let checkbox = $(this);
        let form = checkbox.closest('form');

        let status = checkbox.is(':checked') ? 'active' : 'inactive';

        let label = form.find('.form-check-label');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _method: 'PUT',

                type: form.find('[name="type"]').val(),
                tenant_id: form.find('[name="tenant_id"]').val(),
                store_type: form.find('[name="store_type"]').val(),
                status: status
            },

            success: function (response) {

                label.text(
                    status.charAt(0).toUpperCase() + status.slice(1)
                );

                label.removeClass('text-success text-danger');
                label.addClass(
                    status === 'active'
                        ? 'text-success'
                        : 'text-danger'
                );

                toastr.success(response.message);
            },

            error: function () {

                checkbox.prop(
                    'checked',
                    !checkbox.is(':checked')
                );

                toastr.error('Update failed');
            }
        });

    });

});
 </script>

<script>
$(document).on('change', '.gateway-toggle', function () {

    let form = $(this).closest('form');

    form.find('#gateway_status').val(
        $(this).is(':checked') ? 1 : 0
    );

    form.submit();
});
</script>
 @endsection
