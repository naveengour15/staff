<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — Chalo Online HR</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link rel="apple-touch-icon" sizes="180x180" href="https://chaloonline.in/websiteteheme/public/themes/frontend/chaloonline/fav.png">
<link rel="icon" type="image/png" sizes="32x32" href="https://chaloonline.in/websiteteheme/public/themes/frontend/chaloonline/fav.png">
<link rel="icon" type="image/png" sizes="16x16" href="https://chaloonline.in/websiteteheme/public/themes/frontend/chaloonline/fav.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        /* ── All CSS from chalo_admin.html is pasted here verbatim ── */
        /* Dev team: extract to public/css/admin.css and link below  */
        :root {
             --yellow: #F5C400;
            --yellow-01: #C49A00;
            --yellow-02: #FFF8D6;
            --black: #0A0A0A;
            --black-01: #141414;
            --black-02: #1E1E1E;
             --white: #FFFFFF;
            --gray-01: #F5F4F0;
            --gray-02: #E8E6DF;
            --text-01: #1A1A1A;
            --muted-01: #7A7672;
            --border-01: #E0DDD5;
            --green-01: #1A9E5C;
            --green-02: #E6F7EE;
            --green-03:#127240;
            --red-01: #D93B3B;
            --red-02: #FDEAEA;
            --red-03:#A02020;
            --blue-01: #2B5CE6;
            --blue-02: #EBF0FF;
            --orange-01: #E07A00;
            --orange-02: #FFF3E0;
            --sidebar-w: 240px;
            --radius: 10px;
            --shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--gray-01);
            color: var(--text-01);
            min-height: 100vh;
            display: flex;
        }

        .modal-overlay {
            z-index: 99999 !important;
        }

        .sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            background: var(--black);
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
            background: var(--yellow);
            color: var(--black);
        }

        .nav-section {
            padding: 16px 12px 4px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.25);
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
            color: rgba(255, 255, 255, 0.55);
            font-size: 13px;
            font-weight: 500;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.07);
            color: rgba(255, 255, 255, 0.85);
        }

        .nav-item.active {
            background: var(--yellow);
            color: var(--black);
            font-weight: 700;
        }

        .nav-badge-count {
            margin-left: auto;
            background: var(--red-01);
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
            color: rgba(245, 196, 0, 0.7);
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
            background: var(--white);
            border-bottom: 1px solid var(--border-01);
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
            background: var(--black);
            color: var(--white);
        }

        .btn-yellow {
            background: var(--yellow);
            color: var(--black);
        }

        .btn-outline {
            background: transparent;
            color: var(--text-01);
            border: 1.5px solid var(--border-01);
        }

        .btn-danger {
            background: var(--red-02);
            color: var(--red-01);
            border: 1px solid #f5c0c0;
        }

        .btn-green {
            background: var(--green-02);
            color: var(--green-01);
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
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 18px;
        }

        .card-hdr {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-01);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .card-hdr-title {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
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
            background: var(--white);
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
            background: var(--yellow);
        }

        .stat-card.red::after {
            background: var(--red-01);
        }

        .stat-card.green::after {
            background: var(--green-01);
        }

        .stat-card.blue::after {
            background: var(--blue-01);
        }

        .stat-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted-01);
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
            color: var(--muted-01);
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
            background: var(--black);
            color: var(--yellow);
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
            border-bottom: 1px solid var(--border-01);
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
            background: var(--green-02);
            color: var(--green-01);
        }

        .badge-red {
            background: var(--red-02);
            color: var(--red-01);
        }

        .badge-yellow {
            background: var(--yl);
            color: var(--yellow-01);
        }

        .badge-blue {
            background: var(--blue-02);
            color: var(--blue-01);
        }

        .badge-orange {
            background: var(--orange-02);
            color: var(--orange-01);
        }

        .badge-gray {
            background: var(--gray-02);
            color: var(--muted-01);
        }

        .av {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--yellow);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            color: var(--black);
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
            color: var(--muted-01);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input,
        select,
        textarea {
            border: 1.5px solid var(--border-01);
            border-radius: 7px;
            padding: 9px 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            background: var(--gray-01);
            transition: all 0.15s;
            outline: none;
            width: 100%;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--yellow-01);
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
            background: var(--orange-02);
            border: 1px solid #ffd0a0;
            color: var(--orange-01);
        }

        .alert-strip.danger {
            background: var(--red-02);
            border: 1px solid #f5c0c0;
            color: var(--red-01);
        }

        .alert-strip.info {
            background: var(--blue-02);
            border: 1px solid #c0d4ff;
            color: var(--blue-01);
        }

        .alert-strip.success {
            background: var(--green-02);
            border: 1px solid #b8ebd2;
            color: var(--green-01);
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
            color: var(--muted-01);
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
            background: var(--white);
            border-radius: 14px;
            width: 100%;
            max-width: 680px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        .modal-hdr {
            background: var(--black);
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
            color: var(--white);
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
            border-top: 1px solid var(--border-01);
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .prog-bar {
            background: var(--gray-02);
            border-radius: 20px;
            height: 6px;
            overflow: hidden;
        }

        .prog-fill {
            height: 100%;
            border-radius: 20px;
            background: var(--green-01);
        }

        .prog-fill.yellow {
            background: var(--yellow);
        }

        .prog-fill.red {
            background: var(--red-01);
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
            background: #111;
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
                color: var(--white);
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
                <img src="{{ asset('assets/images/logo.png') }}" alt="Chalo Online">
            </div>
            <div style="margin-top:8px;display:flex;align-items:center;gap:8px;">
                <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                <span style="font-size:12px;color:rgba(255,255,255,0.5);">{{ auth()->user()->name }}</span>
            </div>
        </div>
        {{--  @php  $user = auth()->user();
            $isSuperAdmin = $user->isSuperAdmin();
            $manualModules = $user->manual_module_access ?? [];
            $isStaff = session('employee_id') ? true : false;
        @endphp
        @if ($isSuperAdmin)
            @include('layouts.component.superadminsidebar');
        @else
            @include('layouts.component.staffsidebar');
        @endif
        @endphp  --}}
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
            {{-- ── SUPER ADMIN SIDEBAR (admin routes only) ──────────────── --}}
        @elseif ($isAdmin)
            @include('layouts.component.adminsidebar')
            {{-- ── REGULAR EMPLOYEE SIDEBAR ──────────────────────────────── --}}
        @elseif ($isSuperAdmin)
            @include('layouts.component.superadminsidebar')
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
                <span style="font-size:12px;color:var(--muted-01);margin-left:4px;">— @yield('page-sub', 'Overview')</span>
            </div>
            <div style="margin-left:auto;display:flex;align-items:center;gap:12px;">
               
                <span style="font-size:11px;color:var(--muted-01);">{{ now()->format('D, d M Y') }}</span>
                <div
                    style="width:34px;height:34px;border-radius:50%;background:var(--yellow);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;font-family:'Syne',sans-serif;">
                    {{ auth()->user()->initials }}
                </div>
                  <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                    Admin
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="white-space: nowrap;">Sign Out</button>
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
