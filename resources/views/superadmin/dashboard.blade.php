@extends('layouts.super_admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-sub', 'Overview')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')

    <style>
        .alert-strip {
            display: inline-block;
        }

        @media(max-width:1199px){
            .stat-text{
               font-size: 18px !important;
            }
        }

        @media(max-width:767px) {
            .admin-health-info {
                grid-template-columns: 1fr !important;
            }

            .admin-quick-action {
                grid-template-columns: 1fr !important;
            }
        }

    </style>

    <style>
        /* :root {
            --y: #F5C400;
            --yd: #C49A00;
            --yl: #FFFADC;
            --yl2: #FFF3A0;
            --k: #0A0A0A;
            --k2: #141414;
            --k3: #222222;
            --w: #FFFFFF;
            --g1: #F5F4F0;
            --g2: #ECEAE3;
            --g3: #E0DDD5;
            --text: #1A1A1A;
            --muted: #7A7672;
            --border: #E0DDD5;
            --green: #1A9E5C;
            --greenl: #E6F7EE;
            --greend: #127240;
            --red: #D93B3B;
            --redl: #FDEAEA;
            --redd: #A02020;
            --blue: #2B5CE6;
            --bluel: #EBF0FF;
            --orange: #E07A00;
            --orangel: #FFF3E0;
            --radius: 12px;
            --shadow: 0 2px 14px rgba(0, 0, 0, 0.06);
        } */

        /* Dashboard specific layout adjustments */
        .dashboard-wrap {
            position: relative;
        }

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

        .tab-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted-01);
            transition: all 0.2s;
            white-space: nowrap;
        }

        .tab-item:hover {
            background: var(--gray-01);
            color: var(--text-01);
        }

        .tab-item-02 {
            padding: 0;
            background: transparent;
        }

        .tab-item-02:hover {
            background: transparent;
        }

        .tab-item.active {
            background: var(--yellow);
            color: var(--black);
        }

        .tab-badge {
            background: var(--red-01);
            color: var(--white);
            font-size: 10px;
            padding: 1px 6px;
            border-radius: 10px;
        }

        /* ── SCREENS ── */
        .screen {
            display: none;
            animation: fadeUp 0.2s ease;
        }

        .screen.active {
            display: block;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(6px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        /* ── STATS ROW ── */
        .stat-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: var(--shadow);
            border-bottom: 3px solid var(--gray-02);
            position: relative;
            overflow: hidden;
        }

        .stat-card.y {
            border-bottom-color: var(--yellow);
        }

        .stat-card.g {
            border-bottom-color: var(--green-01);
        }

        .stat-card.r {
            border-bottom-color: var(--red-01);
        }

        .stat-card.b {
            border-bottom-color: var(--blue-01);
        }

        .stat-card.o {
            border-bottom-color: var(--orange-01);
        }

        .stat-card[onclick]:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--muted-01);
            margin-bottom: 6px;
        }

        .stat-val {
            font-family: 'Syne', sans-serif;
            font-size: 24px;
            font-weight: 800;
            line-height: 2;
        }

        .stat-sub {
            font-size: 10.5px;
            color: var(--muted-01);
            margin-top: 5px;
        }

        /* ── PAGE HEADER ── */
        .page-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .page-hdr h2 {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 800;
        }

        .page-hdr p {
            font-size: 12px;
            color: var(--muted-01);
            margin-top: 2px;
        }

        /* ── BUTTONS ── */
        .btn-yellow {
            background: var(--yellow);
            color: var(--black);
        }

        .btn-green {
            background: var(--green-02);
            color: var(--green-03);
            border: 1px solid #b8ebd2;
        }

        .btn-red {
            background: var(--red-02);
            color: var(--red-03);
            border: 1px solid #f5c0c0;
        }

        .btn-outline {
            background: transparent;
            color: var(--text-01);
            border: 1.5px solid var(--border-01);
        }

        /* .btn-sm {
            padding: 5px 11px;
            font-size: 11.5px;
        } */

        .btn-xs {
            padding: 3px 9px;
            font-size: 11px;
            border-radius: 5px;
        }

        .btn:hover {
            opacity: 0.85;
        }

        /* ── CARD ── */
        .card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .card-hdr {
            padding: 13px 18px;
            border-bottom: 1px solid var(--border-01);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-hdr-title {
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 700;
        }

        .card-body {
            padding: 18px;
        }

        /* ── TABLE ── */
        .tbl-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }

        thead th {
            background: var(--black);
            color: var(--yellow);
            font-family: 'Syne', sans-serif;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            padding: 9px 14px;
            text-align: left;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border-01);
            transition: background 0.1s;
        }

        tbody tr:hover {
            background: #fafaf7;
        }

        tbody td {
            padding: 10px 14px;
            vertical-align: middle;
        }

        .tbl-empty {
            text-align: center;
            padding: 40px;
            color: var(--muted-01);
            font-size: 13px;
        }

        /* ── BADGE ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 10.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-green {
            background: var(--green-02);
            color: var(--green-03);
        }

        .badge-red {
            background: var(--red-02);
            color: var(--red-03);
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

        /* ── AVATAR ── */
        .av {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--yellow);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 11px;
            color: var(--black);
            flex-shrink: 0;
            font-family: 'Syne', sans-serif;
        }

        /* ── LEAVE BALANCE BAR ── */
        .bal-bar {
            width: 100%;
            height: 6px;
            background: var(--gray-02);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 4px;
        }

        .bal-fill {
            height: 100%;
            border-radius: 10px;
            background: var(--green-01);
            transition: width 0.4s;
        }

        .bal-fill.warn {
            background: var(--orange-01);
        }

        .bal-fill.low {
            background: var(--red-01);
        }

        /* ── FORM ── */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .form-grid.cols3 {
            grid-template-columns: 1fr 1fr 1fr;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .field.span2 {
            grid-column: span 2;
        }

        .field.span3 {
            grid-column: span 3;
        }

        label.lbl {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--muted-01);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        input,
        select,
        textarea {
            border: 1.5px solid var(--border-01);
            border-radius: 7px;
            padding: 8px 11px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            background: var(--gray-01);
            color: var(--text-01);
            outline: none;
            transition: all 0.15s;
            width: 100%;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--yellow-01);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(245, 196, 0, 0.1);
        }

        /* ── MODAL ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 200;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            backdrop-filter: blur(2px);
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal {
            background: var(--white);
            border-radius: 14px;
            width: 100%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        .modal-hdr {
            background: var(--black);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 14px 14px 0 0;
        }

        .modal-hdr h3 {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: var(--white);
        }

        .modal-close {
            color: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
        }

        .modal-body {
            padding: 22px;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border-01);
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        /* ── ALERT ── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            margin-bottom: 14px;
        }

        .alert-warn {
            background: var(--orange-02);
            border: 1px solid #ffd0a0;
            color: var(--orange-01);
        }

        .alert-info {
            background: var(--blue-02);
            border: 1px solid #c0d4ff;
            color: var(--blue-01);
        }

        .alert-success {
            background: var(--green-02);
            border: 1px solid #b8ebd2;
            color: var(--green-03);
        }

        .alert-err {
            background: var(--red-02);
            border: 1px solid #f5c0c0;
            color: var(--red-03);
        }

        /* ── FILTERS ── */
        .filter-row {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--white);
            border: 1.5px solid var(--border-01);
            border-radius: 7px;
            padding: 0px 8px;
            flex: 1;
            min-width: 200px;
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 13px;
            width: 100%;
        }

        .filter-select {
            border: 1.5px solid var(--border-01);
            border-radius: 7px;
            padding: 7px 12px;
            font-size: 12.5px;
            background: var(--white);
            outline: none;
            cursor: pointer;
        }

        /* ── POLICY BOX ── */
        .policy-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .policy-item {
            background: var(--white);
            border-radius: 8px;
            padding: 14px;
            border-left: 3px solid var(--yellow);
            box-shadow: var(--shadow);
        }

        .policy-item-label {
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--muted-01);
            margin-bottom: 4px;
        }

        .policy-item-val {
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: var(--black);
        }

        .policy-item-note {
            font-size: 10.5px;
            color: var(--muted-01);
            margin-top: 3px;
        }

        /* ── TOAST ── */
        #toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: var(--black);
            color: var(--white);
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            z-index: 999;
            transform: translateY(80px);
            opacity: 0;
            transition: all 0.3s;
            max-width: 320px;
            border-left: 4px solid var(--yellow);
        }

        #toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        #toast.err {
            border-left-color: var(--red-01);
        }

        #toast.ok {
            border-left-color: var(--green-01);
        }

        /* ── CALENDAR VIEW ── */
        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 2px;
            margin-top: 8px;
        }

        .cal-day-hdr {
            text-align: center;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--muted-01);
            padding: 4px;
        }

        .cal-day {
            text-align: center;
            padding: 6px 4px;
            border-radius: 5px;
            font-size: 11.5px;
            cursor: default;
            position: relative;
        }

        .cal-day.today {
            background: var(--yellow);
            font-weight: 700;
            color: var(--black);
        }

        .cal-day.leave {
            background: var(--green-02);
            color: var(--green-03);
            font-weight: 600;
        }

        .cal-day.lop {
            background: var(--red-02);
            color: var(--red-03);
        }

        .cal-day.weekend {
            color: var(--muted-01);
            background: var(--gray-01);
        }

        .cal-day.other-month {
            color: var(--g3);
        }

        .cal-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .cal-nav-btn {
            background: var(--black);
            color: var(--yellow);
            border: none;
            border-radius: 5px;
            padding: 5px 12px;
            cursor: pointer;
            font-size: 13px;
        }

        .cal-title {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
        }

        /* Hide redundant component parts on dashboard */
        #dash-full-list-section .page-hdr,
        #dash-full-list-section .card:has(.leave-filter-form),
        #dash-middle-section {
            display: none !important;
        }

        .dashboard-tabs-inner {
            width: 100%;
            display: flex;
            gap: 10px;
            overflow-x: auto;
        }

        .tenant-box-staff-table {
            margin-top: 20px;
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
            height: 22px;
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
            width: 18px;
            height: 18px;
            background: var(--white);
            border-radius: 50%;
            top: 2px;
            left: 2px;
            transition: all 0.3s ease;
        }

        .form-switch .form-check-input:checked {
            background: #198754;
        }

        .form-switch .form-check-input:checked::before {
            transform: translateX(20px);
        }

        .form-check-label {
            font-size: 14px;
            font-weight: 600;
        }

        .stat-val {
            font-size: 20px;
        }

        /*  togle statue*/
        /*dropdown  liye action
            .dropdown-toggle-custom {
                border: none;
                background: transparent;
                font-size: 20px;
                font-weight: bold;
                cursor: pointer;
                padding: 0 8px;
            }

            .dropdown-menu {
                min-width: 140px;
            }

            .dropdown-item {
                font-size: 14px;
            }*/

        .tenant-box-staff-table {
            margin-top: 20px;
        }


        @media(max-width:1199px) {
            .dashboard-tabs {
                flex-wrap: wrap;
            }
            .stat-val {
                font-size: 16px !important;
            }
        }

        @media(max-width:991px) {
            .stat-grid-box{
                grid-template-columns: repeat(2,1fr);
            }
            .info-box {
                text-align: end;
            }

            .dashboard-tabs-inner {
                overflow: hidden;
                flex-wrap: wrap;
            }

            .tenant-box-staff-table-wrapper,
            .tenant-box-staff-table-wrapper thead,
            .tenant-box-staff-table-wrapper tbody,
            .tenant-box-staff-table-wrapper th,
            .tenant-box-staff-table-wrapper td,
            .tenant-box-staff-table-wrapper tr {
                display: block;
                width: 100%;
            }

            .tenant-box-staff-table-wrapper {
                min-width: 100% !important;
            }

            .tenant-box-staff-table-wrapper thead {
                display: none;
            }

            .tenant-box-staff-table-wrapper tbody tr {
                background:var(--white);
                border: 1px solid #ddd;
                border-radius: 10px;
                margin-bottom: 15px;
                padding: 15px;
            }

            .tenant-box-staff-table-wrapper td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 15px;
                padding: 10px 0;
                border: none;
                text-align: right;
            }

            .tenant-box-staff-table-wrapper td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #333;
                text-align: left;
                flex: 0 0 80px;
            }

            /* .tenant-box-staff-table-wrapper td > * {
                        max-width: calc(100% - 130px);
                    } */
        }

        @media(max-width:575px){
            .stat-text {
                font-size: 14px !important;
            }
             .stat-val {
                font-size: 12px !important;
            }
        }

        .tab-item {
            flex-wrap: wrap;
            justify-content: end;
        }
    </style>


    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>{{ getGreeting() }}, {{ auth()->user()->name }} 👋</h1>
            <p>Here's what needs your attention today · {{ now()->format('l, d F Y') }}</p>
        </div>
        <div style="display:flex;gap:8px;">
            {{-- <a href="" class="btn btn-yellow">＋ Add Employee</a> --}}
             @php
            $user = auth()->user();

            $isSuperAdmin = $user->isSuperAdmin();
            @endphp
            @if($isSuperAdmin)
            <a href="{{ route('superadmin.fsr.dashboard') }}" class="btn btn-primary" style="background:#E8521A;color:var(--white);border:none;">FSR Dashboard</a>
            @endif
        </div>
    </div>
    <div class="stat-grid stat-grid-box">
        <div class="stat-card">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
            <div class="stat-label">Total Stores</div>
            <div class="stat-val stat-text">{{ $totalStores }}</div>
            <div class="stat-sub">Total </div>
        </div>
        <div class="stat-card">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
            <div class="stat-label">Active Stores</div>
            <div class="stat-val stat-text">{{ $activeStores }}</div>
            <div class="stat-sub">Active </div>
        </div>
        <div class="stat-card blue">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🎯</div>
            <div class="stat-label">Inactive Stores</div>
            <div class="stat-val stat-text" style="color:var(--blue-01);">{{ $inactiveStores }}</div>
            <div class="stat-sub">Total</div>
        </div>
        <div class="stat-card">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
            <div class="stat-label">Free Trial Stores</div>
            <div class="stat-val stat-text">{{ $freeTrialStores }}</div>
            <div class="stat-sub">free trail</div>
        </div>
        <div class="stat-card">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
            <div class="stat-label">Total Revenue</div>
            <div class="stat-val stat-text">₹{{ number_format($totalRevenue, 2) }}</div>
            <div class="stat-sub">total </div>
        </div>
        <div class="stat-card red">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
            <div class="stat-label">Monthly Revenue</div>
            <div class="stat-val stat-text" style="color:var(--red-01);">₹{{ number_format($monthlyRevenue, 2) }}</div>
            <div class="stat-sub"> total </div>
        </div>
        <div class="stat-card green">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">✅</div>
            <div class="stat-label">Total Enquiries</div>
            <div class="stat-val stat-text" style="color:var(--green-01);">{{ $totalEnquiries }}</div>
            <div class="stat-sub">total</div>
        </div>
        <div class="stat-card">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
            <div class="stat-label">Conversion Rate</div>
            <div class="stat-val stat-text">{{ $totalConvertedEnquiries }}</div>
            <div class="stat-sub">total</div>
        </div>
    </div>
   

    <div class="dashboard-tabs">
        <div class="dashboard-tabs-inner">

            <div class="tab-item {{ $activeTab == 'staff' ? 'active' : '' }}" onclick="showScreen('staff')">
                📊 Staff
            </div>

            <div class="tab-item {{ $activeTab == 'electronic' ? 'active' : '' }}" onclick="showScreen('electronic')">
                🛒 Electronic
            </div>

            <div class="tab-item {{ $activeTab == 'restaurant' ? 'active' : '' }}" onclick="showScreen('restaurant')">
                🍽 Restaurant
            </div>

            <div class="tab-item {{ $activeTab == 'appointment' ? 'active' : '' }}" onclick="showScreen('appointment')">
                📅 Appointment
            </div>

          

        </div>
    </div>

    <div id="screen-staff" class="screen {{ $activeTab == 'staff' ? 'active' : '' }}">

        <div class="stat-grid stat-grid-box">

            <div class="stat-card">
                <div class="stat-label">Total Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['staff']['total'] }}</div>
                 
            </div>

            <div class="stat-card">
                <div class="stat-label">Active Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['staff']['active'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Inactive Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['staff']['inactive'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Free Trial Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['staff']['free_trial'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Revenue</div>
                <div class="stat-val stat-text">₹{{ number_format($dashboard['staff']['revenue']) }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Expiring This Month</div>
                <div class="stat-val stat-text">{{ $dashboard['staff']['expiring'] }}</div>
            </div>

              {{-- <div class="stat-grid stat-grid-box mt-3"> --}}

            <div class="stat-card">
                <div class="stat-label">Today's Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['staff']['today_revenue']) }}
                </div>
            
            </div>

            <div class="stat-card">
                <div class="stat-label">Weekly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['staff']['weekly_revenue']) }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Monthly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['staff']['monthly_revenue']) }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Yearly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['staff']['yearly_revenue']) }}
                </div>
            </div>

           {{-- </div> --}}

        </div>
          
     
       <div class="card mt-3">
            <div class="card-body">
                      

                <h5>Daily Revenue Trend</h5>
                <canvas id="staffDailyRevenueChart" height="100"></canvas>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5>Monthly Revenue Trend</h5>
                <canvas id="staffMonthlyRevenueChart" height="100"></canvas>
            </div>
        </div>
       
        <div class="card mt-3">
            <div class="card-hdr">
                <div class="card-hdr-title">
                    {{-- Important Alerts - Stores Expiring Within 7 Days --}} 
                    Recent Activity
                </div>
            </div>

            <div class="card-body" style="padding:14px 20px; max-height:400px; overflow-y:auto;">

                @forelse($staffExpiryAlerts as $alert)

                    @php
                        $daysLeft = now()->startOfDay()->diffInDays(
                            \Carbon\Carbon::parse($alert->plan_end_date),
                            false
                        );
                    @endphp

                    <div style="display:flex; gap:14px; padding:8px 0; border-bottom:1px solid var(--gray-02);">

                        <div style="
                            width:28px;
                            height:28px;
                            border-radius:50%;
                            background:#f5c400;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-size:10px;
                            font-weight:700;
                            flex-shrink:0;">
                            {{ strtoupper(substr($alert->tenant?->name ?? 'ST',0,2)) }}
                        </div>

                        <div style="flex:1;">
                            <div style="font-size:13px;font-weight:600;">
                                {{ $alert->tenant?->name ?? '-' }}
                            </div>

                            <div style="font-size:11px;color:#dc3545;">
                                ⚠️ Plan expires on
                                {{ \Carbon\Carbon::parse($alert->plan_end_date)->format('d M Y') }}
                                · {{ $daysLeft }} days left
                            </div>
                        </div>

                    </div>

                @empty

                    <div style="text-align:center;padding:20px;color:var(--muted-01);font-size:13px;">
                       No activity yet.
                    </div>

                @endforelse

            </div>
        </div>



    </div>

     <div id="screen-electronic" class="screen {{ $activeTab == 'electronic' ? 'active' : '' }}">

        <div class="stat-grid stat-grid-box">

            <div class="stat-card">
                <div class="stat-label">Total Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['electronic']['total'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Active Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['electronic']['active'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Inactive Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['electronic']['inactive'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Free Trial Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['electronic']['free_trial'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Revenue</div>
                <div class="stat-val stat-text">₹{{ number_format($dashboard['electronic']['revenue']) }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Expiring This Month</div>
                <div class="stat-val stat-text">{{ $dashboard['electronic']['expiring'] }}</div>
            </div>

             <div class="stat-card">
                <div class="stat-label">Today's Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['electronic']['today_revenue']) }}
                </div>
            
            </div>

            <div class="stat-card">
                <div class="stat-label">Weekly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['electronic']['weekly_revenue']) }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Monthly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['electronic']['monthly_revenue']) }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Yearly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['electronic']['yearly_revenue']) }}
                </div>
            </div>

        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5>Daily Revenue Trend</h5>
                <canvas id="electronicDailyRevenueChart" height="100"></canvas>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5>Monthly Revenue Trend</h5
                <canvas id="electronicMonthlyRevenueChart" height="100"></canvas>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-hdr">
                <div class="card-hdr-title">
                    {{-- Important Alerts - Stores Expiring Within 7 Days --}} 
                    Recent Activity
                </div>
            </div>

            <div class="card-body" style="padding:14px 20px; max-height:400px; overflow-y:auto;">

                @forelse($electronicExpiryAlerts as $alert)

                    @php
                        $daysLeft = now()->startOfDay()->diffInDays(
                            \Carbon\Carbon::parse($alert->plan_end_date),
                            false
                        );
                    @endphp

                    <div style="display:flex; gap:14px; padding:8px 0; border-bottom:1px solid var(--gray-02);">

                        <div style="
                            width:28px;
                            height:28px;
                            border-radius:50%;
                            background:#f5c400;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-size:10px;
                            font-weight:700;
                            flex-shrink:0;">
                            {{ strtoupper(substr($alert->tenant?->name ?? 'ST',0,2)) }}
                        </div>

                        <div style="flex:1;">
                            <div style="font-size:13px;font-weight:600;">
                                {{ $alert->tenant?->name ?? '-' }}
                            </div>

                            <div style="font-size:11px;color:#dc3545;">
                                ⚠️ Plan expires on
                                {{ \Carbon\Carbon::parse($alert->plan_end_date)->format('d M Y') }}
                                · {{ $daysLeft }} days left
                            </div>
                        </div>

                    </div>

                @empty

                    <div style="text-align:center;padding:20px;color:var(--muted-01);font-size:13px;">
                     No activity yet.
                    </div>

                @endforelse

            </div>
        </div>

    </div>

    <div id="screen-restaurant" class="screen {{ $activeTab == 'restaurant' ? 'active' : '' }}">

        <div class="stat-grid stat-grid-box">

            <div class="stat-card">
                <div class="stat-label">Total Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['restaurant']['total'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Active Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['restaurant']['active'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Inactive Stores</div>
                <div class="stat-val">{{ $dashboard['restaurant']['inactive'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Free Trial Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['restaurant']['free_trial'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Revenue</div>
                <div class="stat-val stat-text">₹{{ number_format($dashboard['restaurant']['revenue']) }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Expiring This Month</div>
                <div class="stat-val stat-text">{{ $dashboard['restaurant']['expiring'] }}</div>
            </div>

            
             <div class="stat-card">
                <div class="stat-label">Today's Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['restaurant']['today_revenue']) }}
                </div>
            
            </div>

            <div class="stat-card">
                <div class="stat-label">Weekly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['restaurant']['weekly_revenue']) }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Monthly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['restaurant']['monthly_revenue']) }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Yearly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['restaurant']['yearly_revenue']) }}
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5>Daily Revenue Trend</h5>
                <canvas id="restaurantDailyRevenueChart" height="100"></canvas>
            </div>
       </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5>Monthly Revenue Trend</h5>

                <canvas id="restaurantMonthlyRevenueChart" height="100"></canvas>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-hdr">
                <div class="card-hdr-title">
                    {{-- Important Alerts - Stores Expiring Within 7 Days --}} 
                    Recent Activity
                </div>
            </div>

            <div class="card-body" style="padding:14px 20px; max-height:400px; overflow-y:auto;">

                @forelse($restaurantExpiryAlerts as $alert)

                    @php
                        $daysLeft = now()->startOfDay()->diffInDays(
                            \Carbon\Carbon::parse($alert->plan_end_date),
                            false
                        );
                    @endphp

                    <div style="display:flex; gap:14px; padding:8px 0; border-bottom:1px solid var(--gray-02);">

                        <div style="
                            width:28px;
                            height:28px;
                            border-radius:50%;
                            background:#f5c400;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-size:10px;
                            font-weight:700;
                            flex-shrink:0;">
                            {{ strtoupper(substr($alert->tenant?->name ?? 'ST',0,2)) }}
                        </div>

                        <div style="flex:1;">
                            <div style="font-size:13px;font-weight:600;">
                                {{ $alert->tenant?->name ?? '-' }}
                            </div>

                            <div style="font-size:11px;color:#dc3545;">
                                ⚠️ Plan expires on
                                {{ \Carbon\Carbon::parse($alert->plan_end_date)->format('d M Y') }}
                                · {{ $daysLeft }} days left
                            </div>
                        </div>

                    </div>

                @empty

                    <div style="text-align:center;padding:20px;color:var(--muted-01);font-size:13px;">
                    No activity yet.
                    </div>

                @endforelse

            </div>
        </div>

    </div>

    <div id="screen-appointment" class="screen {{ $activeTab == 'appointment' ? 'active' : '' }}">

        <div class="stat-grid stat-grid-box">

            <div class="stat-card">
                <div class="stat-label">Total Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['appointment']['total'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Active Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['appointment']['active'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Inactive Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['appointment']['inactive'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Free Trial Stores</div>
                <div class="stat-val stat-text">{{ $dashboard['appointment']['free_trial'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Revenue</div>
                <div class="stat-val stat-text">₹{{ number_format($dashboard['appointment']['revenue']) }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Expiring This Month</div>
                <div class="stat-val stat-text">{{ $dashboard['appointment']['expiring'] }}</div>
            </div>

              
             <div class="stat-card">
                <div class="stat-label">Today's Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['appointment']['today_revenue']) }}
                </div>
            
            </div>

            <div class="stat-card">
                <div class="stat-label">Weekly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['appointment']['weekly_revenue']) }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Monthly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['appointment']['monthly_revenue']) }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Yearly Revenue</div>
                <div class="stat-val stat-text">
                    ₹{{ number_format($dashboard['appointment']['yearly_revenue']) }}
                </div>
            </div>

        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5>Daily Revenue Trend</h5>
                <canvas id="appointmentDailyRevenueChart" height="100"></canvas>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5>Monthly Revenue Trend</h5>
                <canvas id="appointmentMonthlyRevenueChart" height="100"></canvas>
            </div>
        </div>

          <div class="card mt-3">
            <div class="card-hdr">
                <div class="card-hdr-title">
                    {{-- Important Alerts - Stores Expiring Within 7 Days --}} 
                    Recent Activity
                </div>
            </div>

            <div class="card-body" style="padding:14px 20px; max-height:400px; overflow-y:auto;">

                @forelse($appointmentExpiryAlerts as $alert)

                    @php
                        $daysLeft = now()->startOfDay()->diffInDays(
                            \Carbon\Carbon::parse($alert->plan_end_date),
                            false
                        );
                    @endphp

                    <div style="display:flex; gap:14px; padding:8px 0; border-bottom:1px solid var(--gray-02);">

                        <div style="
                            width:28px;
                            height:28px;
                            border-radius:50%;
                            background:#f5c400;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-size:10px;
                            font-weight:700;
                            flex-shrink:0;">
                            {{ strtoupper(substr($alert->tenant?->name ?? 'ST',0,2)) }}
                        </div>

                        <div style="flex:1;">
                            <div style="font-size:13px;font-weight:600;">
                                {{ $alert->tenant?->name ?? '-' }}
                            </div>

                            <div style="font-size:11px;color:#dc3545;">
                                ⚠️ Plan expires on
                                {{ \Carbon\Carbon::parse($alert->plan_end_date)->format('d M Y') }}
                                · {{ $daysLeft }} days left
                            </div>
                        </div>

                    </div>

                @empty

                    <div style="text-align:center;padding:20px;color:var(--muted-01);font-size:13px;">
                      No activity yet.
                    </div>

                @endforelse

            </div>
        </div>

    </div>


      <!-- Important Alerts all store ka ek me  -->
    {{-- <div class="card mt-3">
            <div class="card-hdr">
                <div class="card-hdr-title">
                    Important Alerts - Stores Expiring Within 7 Days
                </div>
            </div>

            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>Store Name</th>
                            <th>type</th>
                            <th>Expiry Date</th>
                            <th>Days Left</th>
                        </tr>
                    </thead>
                    <tbody>
                       @forelse($allExpiryAlerts as $alert)
                            <tr>
                                <td>{{ $alert->tenant?->name ??'-' }}</td>
                                <td>{{ $alert->type }}</td>
                                <td>{{ \Carbon\Carbon::parse($alert->plan_end_date)->format('d-m-Y') }}</td>
                                <td>
                                    {{ now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($alert->plan_end_date)) }} Days
                                </td>
                            </tr>
                           
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">
                                    No stores expiring within 7 days.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
    </div>   --}}
   

@endsection
    @push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function showScreen(name) {

        document.querySelectorAll('.screen').forEach(screen => {
            screen.classList.remove('active');
            screen.style.display = 'none';
        });

        document.querySelectorAll('.tab-item').forEach(tab => {
            tab.classList.remove('active');
        });

        document.getElementById('screen-' + name).style.display = 'block';
        document.getElementById('screen-' + name).classList.add('active');

        event.currentTarget.classList.add('active');
    }
</script>

  <script>

// STAFF
new Chart(document.getElementById('staffDailyRevenueChart'), {
    type: 'line',
    data: {
        labels: @json($dailyRevenueTrend->pluck('date')),
        datasets: [{
            label: 'Revenue',
            data: @json($dailyRevenueTrend->pluck('revenue'))
        }]
    }
});



new Chart(document.getElementById('staffMonthlyRevenueChart'), {
    type: 'bar',
    data: {
        labels: @json($monthlyRevenueTrend->pluck('date')),
        datasets: [{
            label: 'Revenue',
            data: @json($monthlyRevenueTrend->pluck('revenue')),
            borderWidth: 1
        }]
    }
});

// RESTAURANT
new Chart(document.getElementById('restaurantDailyRevenueChart'), {
    type: 'line',
    data: {
        labels: @json($restaurantDailyRevenueTrend->pluck('date')),
        datasets: [{
            label: 'Revenue',
            data: @json($restaurantDailyRevenueTrend->pluck('revenue'))
        }]
    }
});

new Chart(document.getElementById('restaurantMonthlyRevenueChart'), {
    type: 'bar',
    data: {
        labels: @json($restaurantMonthlyRevenueTrend->pluck('date')),
        datasets: [{
            label: 'Revenue',
            data: @json($restaurantMonthlyRevenueTrend->pluck('revenue'))
        }]
    }
});

// APPOINTMENT
new Chart(document.getElementById('appointmentDailyRevenueChart'), {
    type: 'line',
    data: {
        labels: @json($appointmentDailyRevenueTrend->pluck('date')),
        datasets: [{
            label: 'Revenue',
            data: @json($appointmentDailyRevenueTrend->pluck('revenue'))
        }]
    }
});

new Chart(document.getElementById('appointmentMonthlyRevenueChart'), {
    type: 'bar',
    data: {
        labels: @json($appointmentMonthlyRevenueTrend->pluck('date')),
        datasets: [{
            label: 'Revenue',
            data: @json($appointmentMonthlyRevenueTrend->pluck('revenue'))
        }]
    }
});

// ELECTRONIC
new Chart(document.getElementById('electronicDailyRevenueChart'), {
    type: 'line',
    data: {
        labels: @json($electronicDailyRevenueTrend->pluck('date')),
        datasets: [{
            label: 'Revenue',
            data: @json($electronicDailyRevenueTrend->pluck('revenue'))
        }]
    }
});

new Chart(document.getElementById('electronicMonthlyRevenueChart'), {
    type: 'bar',
    data: {
        labels: @json($electronicMonthlyRevenueTrend->pluck('date')),
        datasets: [{
            label: 'Revenue',
            data: @json($electronicMonthlyRevenueTrend->pluck('revenue'))
        }]
    }
});

</script>

    @endpush