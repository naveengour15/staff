<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — {{ getTenantName() }}</title>
    
    @php
    $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();
        @endphp

        @if($tenant && $tenant->favicon)
            {{-- <link rel="icon" type="image/png" href="{{ Storage::disk('s3')->url($tenant->favicon) }}"> --}}
            <link rel="icon" type="image/png"  sizes="16x16" href="{{ $tenant && $tenant->favicon ? Storage::disk('s3')->url($tenant->favicon) : asset('favicon.ico') }}">
        @endif
       
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
      @include('layouts.colour_theme')
    <style>
        /* ── All CSS from chalo_admin.html is pasted here verbatim ── */
        /* Dev team: extract to public/css/admin.css and link below  */
        /* :root {
            --y: #F5C400;
            --yd: #C49A00;
            --yl: #FFF8D6;
            --k: #0A0A0A;
            --k2: #141414;
            --k3: #1E1E1E;
            --w: #FFFFFF;
            --g1: #F5F4F0;
            --g2: #E8E6DF;
            --text: #1A1A1A;
            --muted: #7A7672;
            --border: #E0DDD5;
            --green: #1A9E5C;
            --greenl: #E6F7EE;
            --red: #D93B3B;
            --redl: #FDEAEA;
            --blue: #2B5CE6;
            --bluel: #EBF0FF;
            --orange: #E07A00;
            --orangel: #FFF3E0;
             --teal: #0D9488;
            --teall: #E6FAFA;
            --sidebar-w: 240px;
            --pink: #DB2777;
            --pinkl: #FCE7F3;
            --radius: 10px;
            --shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
        } */
          
           
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--g1);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        .modal-overlay {
            z-index: 99999 !important;
        }

        .sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            background: var(--k);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            transition: transform 0.3s;
            overflow-y: auto;
        }

        .sidebar-logo {
            padding: 20px 18px 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }

        .sidebar-logo img {
            height: 30px;
            /* filter: invert(1); */
        }

        .role-badge {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 3px 8px;
            border-radius: 20px;
            background: var(--y);
            color: var(--k);
        }

        .nav-section {
            padding: 16px 12px 4px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #ffffff8c;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            margin: 1px 8px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s;
            color: #ffffff9c;
            font-size: 13px;
            font-weight: 500;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.07);
            color: rgba(255, 255, 255, 0.85);
        }

        .nav-item.active {
            background: var(--y);
            color: var(--k);
            font-weight: 700;
        }

        .nav-badge-count {
            margin-left: auto;
            background: var(--red);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 10px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 14px 8px;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
        }

        .sidebar-contact {
            padding: 10px 14px;
            font-size: 10.5px;
            color: rgba(255, 255, 255, 0.35);
            line-height: 1.7;
        }

        .sidebar-contact a {
            color: var(--y);
            text-decoration: none;
        }

        .main-wrap {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            /* min-height: 100vh; */
        }

        .topbar {
            background: var(--w);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 58px;
            display: flex;
            align-items: center;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 700;
        }

        .content {
            padding: 24px 28px;
            flex: 1;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.15s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--k);
            color: var(--w);
        }

        .btn-primary:hover {
            background: var(--y);
            color: var(--k);
        }

        .btn-yellow {
            background: var(--y);
            color: var(--k);
        }

          .btn-yellow:hover {
            background: var(--k);
            color: var(--w);
        }

        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1.5px solid var(--border);
        }

        .btn-danger {
            background: var(--redl);
            color: var(--red);
            border: 1px solid #f5c0c0;
        }

        .btn-green {
            background: var(--greenl);
            color: var(--green);
            border: 1px solid #b8ebd2;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-xs {
            padding: 4px 9px;
            font-size: 11px;
            border-radius: 6px;
        }

        .card {
            background: var(--w);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 18px;
        }

        .card-hdr {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .card-hdr-title {
            /* font-family: 'Syne', sans-serif; */
            font-size: 14px;
            font-weight: 700;
        }
        .settings-content .form-label{
            font-size:14px;
        }

        .card-body {
            padding: 20px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: var(--w);
            border-radius: var(--radius);
            padding: 18px 20px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--y);
        }

        .stat-card.red::after {
            background: var(--red);
        }

        .stat-card.green::after {
            background: var(--green);
        }

        .stat-card.blue::after {
            background: var(--blue);
        }

        .stat-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .stat-val {
            font-family: 'Syne', sans-serif;
            font-size: 30px;
            font-weight: 800;
            line-height: 1;
        }

        .stat-sub {
            font-size: 11.5px;
            color: var(--muted);
            margin-top: 6px;
        }

        .tbl-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead th {
            background: var(--k);
            color: var(--y);
            font-family: 'Syne', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 10px 14px;
            text-align: left;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.1s;
        }

        tbody tr:hover {
            background: #FAFAF7;
        }

        tbody td {
            padding: 11px 14px;
            vertical-align: middle;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-green {
            background: var(--greenl);
            color: var(--green);
        }

        .badge-red {
            background: var(--redl);
            color: var(--red);
        }

        .badge-yellow {
            background: var(--yl);
            color: var(--yd);
        }

        .badge-blue {
            background: var(--bluel);
            color: var(--blue);
        }

        .badge-orange {
            background: var(--orangel);
            color: var(--orange);
        }

        .badge-gray {
            background: var(--g2);
            color: var(--muted);
        }

        .av {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--y);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            color: var(--k);
            flex-shrink: 0;
            font-family: 'Syne', sans-serif;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .field.span2 {
            grid-column: span 2;
        }

        label.lbl {
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input,
        select,
        textarea {
            border: 1.5px solid var(--border);
            border-radius: 7px;
            padding: 9px 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            background: var(--g1);
            transition: all 0.15s;
            outline: none;
            width: 100%;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--yd);
            background: white;
            box-shadow: 0 0 0 3px rgba(245, 196, 0, 0.12);
        }

        .alert-strip {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .alert-strip.warn {
            background: var(--orangel);
            border: 1px solid #ffd0a0;
            color: var(--orange);
        }

        .alert-strip.danger {
            background: var(--redl);
            border: 1px solid #f5c0c0;
            color: var(--red);
        }

        .alert-strip.info {
            background: var(--bluel);
            border: 1px solid #c0d4ff;
            color: var(--blue);
        }

        .alert-strip.success {
            background: var(--greenl);
            border: 1px solid #b8ebd2;
            color: var(--green);
        }

        .page-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-hdr-left h1 {
            font-family: 'Syne', sans-serif;
            font-size: 22px;
            font-weight: 800;
        }

        .page-hdr-left p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 2px;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 200;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            backdrop-filter: blur(3px);
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal {
            background: var(--w);
            border-radius: 14px;
            width: 100%;
            max-width: 680px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        .modal-hdr {
            background: var(--k);
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 14px 14px 0 0;
        }

        .modal-hdr h3 {
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--w);
        }

        .modal-close {
            color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            font-size: 20px;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .prog-bar {
            background: var(--g2);
            border-radius: 20px;
            height: 6px;
            overflow: hidden;
        }

        .prog-fill {
            height: 100%;
            border-radius: 20px;
            background: var(--green);
        }

        .prog-fill.yellow {
            background: var(--y);
        }

        .prog-fill.red {
            background: var(--red);
        }

        .mob-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 22px;
            padding: 4px;
        }

        @media(max-width:768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-wrap {
                margin-left: 0;
            }

            .mob-toggle {
                display: block;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }

            .content {
                padding: 16px;
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .fade-up {
            animation: fadeUp 0.25s ease;
        }


        /* deepak css */
        /* Sidebar default */
        .sidebar {
            width: 100%;
            max-width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--k);
            transition: 0.3s ease;
            z-index: 99;
        }

        /* Main content shift (desktop) */
        .main-wrap {
            margin-left: 260px;
            transition: 0.3s;
        }

        .closebtn {
            display: none;
        }

        /* Overlay */
        #overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            opacity: 0;
            visibility: hidden;
            transition: 0.3s;
            z-index: 99;
        }

        /* Active states */
        .sidebar.active {
            left: 0;
        }

        #overlay.active {
            opacity: 1;
            visibility: visible;
        }

        @media(max-width:768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar {
                transform: translateX(-100%);
                transition: 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-wrap {
                margin-left: 0;
            }

            .mob-toggle {
                display: block;
            }

            .closebtn {
                display: block;
                position: absolute;
                right: 10px;
                top: 10px;
                font-size: 22px;
                color: #fff;
                text-decoration: none;
            }

            .main-wrap {
                margin-left: 0;
            }

            .mob-toggle {
                display: block;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }

            .content {
                padding: 16px;
            }

            .my-profile-text {
                display: none;
            }

            .profile-date {
                display: none;
            }
        }

        @media(max-width:575px){
            .topbar {
                padding: 0 10px;
                gap: 10px;
            }
            .header-btn{
              padding: 9px 10px;
            }
        }

        /* deepak css */
    </style>
</head>
  
<body>

    {{-- ── SIDEBAR ── --}}

    <div id="overlay"></div>
    <aside class="sidebar" id="sidebar">
        <a href="javascript:void(0)" class="closebtn" id="closeBtn">×</a>

        <div class="sidebar-logo">
            <div style="display:flex;flex-direction:column;align-items:center;gap:4px; margin-bottom:20px;">

                @php
                    $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();
                 
                @endphp

                @if($tenant && $tenant?->logo)
                    {{-- <img src="{{ 'https://chaloonline.s3.ap-south-1.amazonaws.com/' . $tenant->logo }}" --}}
                    <img src="{{ Storage::disk('s3')->url($tenant->logo) }}"
                        style="height:30px;width:auto;"
                        alt="Logo">
                @endif
              {{--            
                @if(request()->tenant?->logo)

                    <img class="me-2"
                        src="{{ 'https://chaloonline.s3.ap-south-1.amazonaws.com/' . request()->tenant->logo }}"
                        style="height:30px;width:auto;"
                        alt=""> 
                @endif --}}


            </div>
            <div style="margin-top:8px;display:flex;align-items:center;gap:8px;">
                <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                <span style="font-size:12px;color:rgba(255,255,255,0.5);">{{ auth()->user()->name }}</span>
            </div>
        </div>
       
        @php
            $user = auth()->user();
            $isAdmin = $user->isAdmin();
            $isSuperAdmin = $user->isSuperAdmin();
            $manualModules = $user->manual_module_access ?? [];
            $isStaff = session('employee_id') ? true : false;
            $isStaffRoute = request()->is('staff/*') || request()->is('staff') || request()->routeIs('staff.*');
            $tenatDetail = getTenantDetails();

        @endphp

        {{-- ── STAFF ROUTE → always show staff sidebar ──────────────── --}}
        @if ($isStaffRoute)
            @include('layouts.component.staffsidebar')
            {{-- ── ADMIN SIDEBAR (admin routes only) ──────────────── --}}
        @elseif ($isAdmin || $isSuperAdmin)
            @include('layouts.component.adminsidebar')            
            {{-- ── REGULAR EMPLOYEE SIDEBAR ──────────────────────────────── --}}
        @else
            @include('layouts.component.staffsidebar')
        @endif

        <div class="sidebar-bottom">
            <div class="sidebar-contact">
                @if(!empty($tenatDetail?->phone))
                    <div>
                        <i class="fa-solid fa-phone"></i>
                        <a href="tel:+91{{ $tenatDetail->phone }}">
                            +91 {{ $tenatDetail->phone }}
                        </a>
                    </div>
                @endif

                @if(!empty($tenatDetail?->email))
                    <div>
                        <i class="fa-solid fa-envelope"></i>
                        <a href="mailto:{{ $tenatDetail->email }}">
                            {{ $tenatDetail->email }}
                        </a>
                    </div>
                @endif

                @if(!empty($tenatDetail?->address))
                    <div style="margin-top:4px;font-size:9px;">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $tenatDetail->address }}
                    </div>
                @endif

            </div>
        </div>
    </aside>

    {{-- ── MAIN ── --}}
    <div class="main-wrap">
        <div class="topbar">
            <button class="mob-toggle" id="openBtn">☰</button>
            <div>
                <span style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;">@yield('page-title', 'Dashboard')</span>
                <span style="font-size:12px;color:var(--muted);margin-left:4px;">— @yield('page-sub', 'Overview')</span>
            </div>
            <div style="margin-left:auto;display:flex;align-items:center;gap:12px;">
                <span style="font-size:11px;color:var(--muted);">{{ now()->format('D, d M Y') }}</span>
                {{-- <div
                    style="width:34px;height:34px;border-radius:50%;background:var(--y);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;font-family:'Syne',sans-serif;">
                    {{ auth()->user()->initials }}
                </div> --}}

                <a href="{{ route('admin.setting.profile.edit') }}" style="text-decoration:none;">
                    <div
                        style="width:34px;height:34px;border-radius:50%;background:var(--y);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;font-family:'Syne',sans-serif;cursor:pointer;">
                        {{ auth()->user()->initials }}
                    </div>
                </a>
                 @if($isSuperAdmin)
                <a href="{{ route('superadmin.dashboard') }}" class="btn btn-primary header-btn" style="white-space: nowrap;">
                        Super Admin
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="margin:0;
                    @csrf
                    <button type="submit" class="btn btn-outline header-btn" style="white-space: nowrap;">Sign Out</button>
                </form>
            </div>
        </div>

        <div class="content fade-up">
            {{-- Flash messages --}}
            @if (session('success'))
                <div class="alert-strip success" style="margin-bottom:16px;">✅ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-strip danger" style="margin-bottom:16px;">❌ {{ session('error') }}</div>
            @endif
            @if (session('warning'))
                <div class="alert-strip warn" style="margin-bottom:16px;">⚠️ {{ session('warning') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script>
        // CSRF for AJAX
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        };

        // Close modals on overlay click
        document.querySelectorAll('.modal-overlay').forEach(m =>
            m.addEventListener('click', e => {
                if (e.target === m) m.classList.remove('open');
            })
        );

        function openModal(id) {
            document.getElementById(id).classList.add('open');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }

        // AJAX helper
        async function apiPost(url, data = {}) {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.Laravel.csrfToken
                },
                body: JSON.stringify(data)
            });
            return res.json();
        }
    </script>

    <script>
        var closeBtn = document.getElementById("closeBtn");
        var sidebar = document.getElementById("sidebar");
        var overlay = document.getElementById("overlay");
        var mobToggle = document.querySelector(".mob-toggle");

        // OPEN (mobile toggle)
        if (mobToggle) {
            mobToggle.addEventListener("click", () => {
                sidebar.classList.add("active");
                overlay.classList.add("active");
            });
        }

        // CLOSE BUTTON
        if (closeBtn) {
            closeBtn.addEventListener("click", () => {
                sidebar.classList.remove("active");
                overlay.classList.remove("active");
            });
        }

        // CLICK OUTSIDE
        overlay.addEventListener("click", () => {
            sidebar.classList.remove("active");
            overlay.classList.remove("active");
        });
    </script>
    @stack('scripts')



</body>
@stack('scripts')

</html>
