@extends('layouts.super_admin')
@section('title', 'tenant')
@section('page-title', 'Tenants list')
@section('page-sub', 'All Records')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@section('content')
    @php
        $routePrefix = 'superadmin';
    @endphp
    <style>
        /* :root {
            --yellow: #F5C400;
            --yd: #C49A00;
            --yl: #FFFADC;
            --yl2: #FFF3A0;
            --black: #0A0A0A;
            --k2: #141414;
            --k3: #222222;
            --white: #FFFFFF;
            --gray-01: #F5F4F0;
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
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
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
            background: var(--black) !important;
            color: var(--white) !important;
            opacity: 0.85;
        }

        /* .btn:active{
                background: var(--yellow) !important;
                color: var(--black) !important;
        } */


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

        .form-check-input:focus {
            box-shadow: none !important;
        }

        .form-check-label {
            font-size: 14px;
            font-weight: 600;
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

        .search-info-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-filter-input-box {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .search-filter-input-box .input-field .form-control {
            font-size: 13px;
            padding: 9px 18px;
            box-shadow: none;
            border-radius: 12px;
        }

        .search-info-box #staffSearchForm {
            width: 100%;
        }

        .search-info-box input:focus {
            box-shadow: none !important;
        }

        @media(max-width:1199px) {
            .dashboard-tabs {
                flex-wrap: wrap;
            }
        }

        @media(max-width:991px) {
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
                background: var(--white);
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


            .card-02 {
                background: transparent;
                box-shadow: none;
                border: none;
            }
        }

        @media(max-width:767px) {
            .search-info-box {
                flex-direction: column;
                justify-content: end;
                align-items: flex-end;
            }
        }

        @media(max-width:575px) {
            .search-filter-input-box {
                grid-template-columns: repeat(1, 1fr);
            }
        }


        .tab-item {
            flex-wrap: wrap;
            justify-content: end;
        }
    </style>


    <div class="dashboard-wrap">
        <div class="dashboard-tabs">
            <div class="dashboard-tabs-inner">


                <div class="tab-item {{ $activeTab == 'staff' ? 'active' : '' }}" onclick="showScreen('staff')">
                    📊 Staff
                </div>

                <div class="tab-item {{ $activeTab == 'electronic' ? 'active' : '' }}" onclick="showScreen('electronic')">
                    ⏳ Electronic Shop
                </div>

                <div class="tab-item {{ $activeTab == 'restaurant' ? 'active' : '' }}" onclick="showScreen('restaurant')">
                    💰 Restaurant
                </div>

                <div class="tab-item {{ $activeTab == 'appointment' ? 'active' : '' }}" onclick="showScreen('appointment')">
                    📋 Appointment
                </div>
            </div>
        </div>



        <div id="screen-staff" class="screen {{ $activeTab == 'staff' ? 'active' : '' }}">
            <div class="card card-02">
                <div class="card-body">
                    <div class="search-info-box">
                        <div class="search-filter-input-box">
                            <div class="input-field">
                                <form method="GET" id="staffSearchForm">
                                    <input type="hidden" name="tab" value="staff">

                                    <input type="text" name="staff_search" class="form-control"
                                        value="{{ request('staff_search') }}" placeholder="Search"
                                        oninput="clearTimeout(window.staffTimer);
                                                    window.staffTimer=setTimeout(() => {
                                                        document.getElementById('staffSearchForm').submit();
                                                    }, 500);">
                                </form>
                            </div>

                            <div class="input-field">

                                <select class="form-control" name="staff_type" id="staff_type"
                                    onchange="this.form.submit();">
                                    <option value="">All Type</option>
                                    <option value="Bug Report"
                                        {{ request('staff_type') == 'Bug Report' ? 'selected' : '' }}>
                                        Bug Report</option>
                                    <option value="Feature Request"
                                        {{ request('staff_type') == 'Feature Request' ? 'selected' : '' }}>
                                        Feature Request</option>
                                    <option value="Incident" {{ request('staff_type') == 'Incident' ? 'selected' : '' }}>
                                        Incident</option>
                                    <option value="Maintenance"
                                        {{ request('staff_type') == 'Maintenance' ? 'selected' : '' }}>
                                        Maintenance</option>
                                    <option value="Question" {{ request('staff_type') == 'Question' ? 'selected' : '' }}>
                                        Question</option>
                                    <option value="Service Request"
                                        {{ request('staff_type') == 'Service Request' ? 'selected' : '' }}>
                                        Service Request</option>
                                </select>

                            </div>

                            <div class="input-field">
                                <select class="form-control" id="staff_bussiness_impact" name="staff_bussiness_impact"
                                    onchange="this.form.submit()">
                                    <option value="">All Priority</option>

                                    <option value="low"
                                        {{ request('staff_bussiness_impact') == 'low' ? 'selected' : '' }}>
                                        Low – Minor inconvenience
                                    </option>

                                    <option value="medium"
                                        {{ request('staff_bussiness_impact') == 'medium' ? 'selected' : '' }}>
                                        Medium – Affects productivity
                                    </option>

                                    <option value="high"
                                        {{ request('staff_bussiness_impact') == 'high' ? 'selected' : '' }}>
                                        High – Significant impact on work
                                    </option>

                                    <option value="critical"
                                        {{ request('staff_bussiness_impact') == 'critical' ? 'selected' : '' }}>
                                        Critical – Business operations stopped
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="search-filter-btn d-flex gap-2">
                            <a href="{{ route('superadmin.tickets.index') }}" class="btn btn-primary"
                                style="white-space:nowrap;">
                                Reset Filter
                            </a>
                            <a href="{{ route('superadmin.tickets.create') }}" class="btn btn-primary"
                                style="white-space:nowrap;">
                                + Add Ticket
                            </a>
                        </div>
                    </div>


                    <div class="tbl-wrap">
                        Staff List
                        <div class="tenant-box-staff-table">
                            <table class="performance-table tenant-box-staff-table-wrapper" style="min-width: 1400px;">
                                <thead>
                                    <tr>
                                        <th> Sr. No.</th>
                                        <th>Subject</th>
                                        <th>Type</th>
                                        <th>Priority</th>
                                        <th>Resolution Time</th>
                                        <th>Status</th>
                                        <th>Assigned To</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($staffTickets as $row)
                                        <tr>
                                            <td>{{ $staffTickets->firstItem() + $loop->index }}</td>
                                            <td data-label="Info">
                                                <div style="line-break: anywhere;">
                                                    <strong>
                                                        <span>{{ $row->subject }}</span>
                                                        <br></strong>
                                                </div>
                                            </td>

                                            <td data-label="Contact Number">
                                                <div class="phone-number-box">
                                                    {{ ucfirst($row->type) }}
                                                </div>
                                            </td>

                                            <td data-label="Contact Number">
                                                <div class="phone-number-box">
                                                    {{ ucFirst($row->business_impact) ?? '-' }}
                                                </div>
                                            </td>
                                            <td data-label="Contact Number">
                                                <div class="phone-number-box">
                                                    {{ ucFirst($row->expected_resolution_time) ?? '-' }}
                                                </div>
                                            </td>

                                            <td data-label="Contact Number">
                                                <div class="phone-number-box">
                                                    {{ ucFirst($row->status) ?? '-' }}
                                                </div>
                                            </td>


                                            <td data-label="Payment Option">
                                                {{ $row->assignedEmployee->full_name ?? 'Unassigned' }}
                                            </td>

                                            <td data-label="Store Status">

                                                {{ $row->created_at->format('d M Y') }}

                                            </td>

                                            <td data-label="Actions">
                                                <div class="tab-item tab-item-02">
                                                    <a class="btn btn-sm btn-primary"
                                                        href="{{ route('superadmin.tickets.show', [
                                                            'type' => 'staff',
                                                            'id' => $row->id,
                                                            'staff_page' => request('staff_page', 1),
                                                        ]) }}">
                                                        View
                                                    </a>


                                                    <form method="POST" class="btn btn-sm btn-primary delete-form"
                                                        action="{{ route('superadmin.tickets.destroy', ['type' => 'staff', 'id' => $row->id]) }}">
                                                        @csrf
                                                        @method('DELETE')

                                                        <input type="hidden" name="current_page"
                                                            value="{{ request('staff_page', 1) }}">
                                                        <button type="submit" class="dropdown-item text-white">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">
                                                No Tenant Found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div style="margin-top:18px;">

                        {{ $staffTickets->appends([
                                'tab' => 'staff',
                                'staff_search' => request('staff_search'),
                                'staff_plan_filter' => request('staff_plan_filter'),
                                'staff_status_filter' => request('staff_status_filter'),
                            ])->links() }}
                        {{-- {{ $tenant->appends(request()->query())->links() }} --}}
                    </div>
                </div>
            </div>
        </div>

        <div id="screen-electronic" class="screen {{ $activeTab == 'electronic' ? 'active' : '' }}">
            <div class="card card-02">
                <div class="card-body">
                    <div class="search-info-box">
                        <div class="search-filter-input-box">
                            <div class="input-field">
                                <form method="GET" id="electronicSearchForm">
                                    <input type="hidden" name="tab" value="electronic">

                                    <input type="text" name="electronic_search" class="form-control"
                                        value="{{ request('electronic_search') }}" placeholder="Search"
                                        oninput="clearTimeout(window.electronicTimer);
                                                    window.electronicTimer=setTimeout(() => {
                                                        document.getElementById('electronicSearchForm').submit();
                                                    }, 500);">
                                </form>
                            </div>

                            <div class="input-field">

                                <select class="form-control" name="electronic_type" id="electronic_type"
                                    onchange="this.form.submit();">
                                    <option value="">All Type</option>
                                    <option value="Bug Report"
                                        {{ request('electronic_type') == 'Bug Report' ? 'selected' : '' }}>
                                        Bug Report</option>
                                    <option value="Feature Request"
                                        {{ request('electronic_type') == 'Feature Request' ? 'selected' : '' }}>
                                        Feature Request</option>
                                    <option value="Incident"
                                        {{ request('electronic_type') == 'Incident' ? 'selected' : '' }}>
                                        Incident</option>
                                    <option value="Maintenance"
                                        {{ request('electronic_type') == 'Maintenance' ? 'selected' : '' }}>
                                        Maintenance</option>
                                    <option value="Question"
                                        {{ request('electronic_type') == 'Question' ? 'selected' : '' }}>
                                        Question</option>
                                    <option value="Service Request"
                                        {{ request('electronic_type') == 'Service Request' ? 'selected' : '' }}>
                                        Service Request</option>
                                </select>

                            </div>

                            <div class="input-field">
                                <select class="form-control" id="electronic_bussiness_impact"
                                    name="electronic_bussiness_impact" onchange="this.form.submit()">
                                    <option value="">All Priority</option>

                                    <option value="low"
                                        {{ request('electronic_bussiness_impact') == 'low' ? 'selected' : '' }}>
                                        Low – Minor inconvenience
                                    </option>

                                    <option value="medium"
                                        {{ request('electronic_bussiness_impact') == 'medium' ? 'selected' : '' }}>
                                        Medium – Affects productivity
                                    </option>

                                    <option value="high"
                                        {{ request('electronic_bussiness_impact') == 'high' ? 'selected' : '' }}>
                                        High – Significant impact on work
                                    </option>

                                    <option value="critical"
                                        {{ request('electronic_bussiness_impact') == 'critical' ? 'selected' : '' }}>
                                        Critical – Business operations stopped
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="search-filter-btn d-flex gap-2">
                            <a href="{{ route('superadmin.tickets.index') }}" class="btn btn-primary"
                                style="white-space:nowrap;">
                                Reset Filter
                            </a>
                            <a href="{{ route('superadmin.tickets.create') }}" class="btn btn-primary"
                                style="white-space:nowrap;">
                                + Add Ticket
                            </a>
                        </div>
                    </div>


                    <div class="tbl-wrap">
                        Electronic Shop List
                        <div class="tenant-box-staff-table">
                            <table class="performance-table tenant-box-staff-table-wrapper" style="min-width:1400px;">

                                <thead>
                                    <tr>
                                        <th> Sr. No.</th>
                                        <th>Subject</th>
                                        <th>Type</th>
                                        <th>Priority</th>
                                        <th>Resolution Time</th>
                                        <th>Status</th>
                                        <th>Assigned To</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @forelse ($electronicTickets as $row)
                                        <tr>
                                            <td>{{ $electronicTickets->firstItem() + $loop->index }}</td>
                                            <td data-label="subject">
                                                <div style="line-break: anywhere;">
                                                    <strong>
                                                        <span>{{ $row->subject }}</span>
                                                        <br></strong>
                                                </div>
                                            </td>

                                            <td data-label="Type">
                                                <div class="phone-number-box">
                                                    {{ ucfirst($row->type) }}
                                                </div>
                                            </td>

                                            <td data-label="Priority">
                                                <div class="phone-number-box">
                                                    {{ ucFirst($row->business_impact) ?? '-' }}
                                                </div>
                                            </td>
                                            <td data-label="Resolution Time">
                                                <div class="phone-number-box">
                                                    {{ ucFirst($row->expected_resolution_time) ?? '-' }}
                                                </div>
                                            </td>

                                            <td data-label="Status">
                                                <div class="phone-number-box">
                                                    {{ ucFirst($row->status) ?? '-' }}
                                                </div>
                                            </td>

                                            <td data-label="Assigned To">
                                                {{ $row->assignedEmployee->full_name ?? 'Unassigned' }}
                                            </td>

                                            <td data-label="Date">

                                                {{ $row->created_at->format('d M Y') }}

                                            </td>

                                            <td data-label="Actions">
                                                <div class="tab-item tab-item-02">
                                                    <a class="btn btn-sm btn-primary"
                                                        href="{{ route('superadmin.tickets.show', [
                                                            'type' => 'electronic',
                                                            'id' => $row->id,
                                                            'electronic_page' => request('electronic_page', 1),
                                                        ]) }}">
                                                        View
                                                    </a>


                                                    <form method="POST" class="btn btn-sm btn-primary delete-form"
                                                        action="{{ route('superadmin.tickets.destroy', ['type' => 'electronic', 'id' => $row->id]) }}">
                                                        @csrf
                                                        @method('DELETE')

                                                        <input type="hidden" name="current_page"
                                                            value="{{ request('staff_page', 1) }}">
                                                        <button type="submit" class="dropdown-item text-white">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">
                                                No Electronic Tickets Found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div style="margin-top:18px;">

                        {{ $electronicTickets->appends([
                                'tab' => 'electronic',
                                'electronic_search' => request('electronic_search'),
                                'electronic_plan_filter' => request('electronic_plan_filter'),
                                'electronic_status_filter' => request('electronic_status_filter'),
                            ])->links() }}
                        {{-- {{ $electronicTenants->appends(request()->query())->links() }} --}}
                    </div>
                </div>
            </div>
        </div>


        <div id="screen-restaurant" class="screen {{ $activeTab == 'restaurant' ? 'active' : '' }}">
        </div>


        <div id="screen-appointment" class="screen {{ $activeTab == 'appointment' ? 'active' : '' }}">

        </div>


    @endsection

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                document.querySelectorAll('.delete-form').forEach(form => {

                    form.addEventListener('submit', function(e) {

                        e.preventDefault();

                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'Do you really want to delete this tenant?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, Delete',
                            cancelButtonText: 'No, Cancel',
                            reverseButtons: true
                        }).then((result) => {

                            if (result.isConfirmed) {
                                form.submit();
                            }

                        });

                    });

                });

            });
        </script>
        <script>
            var SCREEN_TITLES = {
                staff: ['Staff', 'Staff Inquiries'],
                restaurant: ['Restaurant', 'Restaurant Inquiries'],
                electronic: ['Electronic Shop', 'Electronic Shop Inquiries'],
                appointment: ['Appointment', 'Appointment Inquiries']
            };

            function showScreen(name, save = true) {

                if (save) {
                    localStorage.setItem('activeTenantTab', name);
                }

                document.querySelectorAll('.screen').forEach(screen => {
                    screen.classList.remove('active');
                    screen.style.display = 'none';
                });

                document.querySelectorAll('.tab-item').forEach(tab => {
                    tab.classList.remove('active');
                });

                const selectedScreen = document.getElementById('screen-' + name);

                if (selectedScreen) {
                    selectedScreen.style.display = 'block';
                    selectedScreen.classList.add('active');
                }

                document.querySelectorAll('.tab-item').forEach(tab => {
                    const onclick = tab.getAttribute('onclick');

                    if (onclick && onclick.includes("'" + name + "'")) {
                        tab.classList.add('active');
                    }
                });

                refreshScreen(name);
            }

            function refreshScreen(name) {

                switch (name) {

                    case 'staff':
                        if (typeof renderStaff === 'function') renderStaff();
                        break;

                    case 'restaurant':
                        if (typeof renderRestaurant === 'function') renderRestaurant();
                        break;

                    case 'electronic':
                        if (typeof renderElectronic === 'function') renderElectronic();
                        break;

                    case 'appointment':
                        if (typeof renderAppointment === 'function') renderAppointment();
                        break;
                }
            }

            document.addEventListener('DOMContentLoaded', function() {

                const urlParams = new URLSearchParams(window.location.search);
                const tabFromUrl = urlParams.get('tab');

                const savedTab = localStorage.getItem('activeTenantTab');

                const activeTab = tabFromUrl || savedTab || 'staff';

                showScreen(activeTab, false);
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                document.getElementById('electronic_plan_filter')
                    ?.addEventListener('change', applyElectronicFilter);

                document.getElementById('electronic_status_filter')
                    ?.addEventListener('change', applyElectronicFilter);

                function applyElectronicFilter() {

                    let planFilter =
                        document.getElementById('electronic_plan_filter').value;

                    let statusFilter =
                        document.getElementById('electronic_status_filter').value;

                    let url = new URL(window.location.href);

                    url.searchParams.set('tab', 'electronic');

                    if (planFilter) {
                        url.searchParams.set('electronic_plan_filter', planFilter);
                    } else {
                        url.searchParams.delete('electronic_plan_filter');
                    }

                    if (statusFilter) {
                        url.searchParams.set('electronic_status_filter', statusFilter);
                    } else {
                        url.searchParams.delete('electronic_status_filter');
                    }

                    console.log(url.toString());

                    window.location.href = url.toString();
                }

            });

            document.addEventListener('DOMContentLoaded', function() {

                document.getElementById('staff_plan_filter')
                    ?.addEventListener('change', applyStaffFilter);

                document.getElementById('staff_status_filter')
                    ?.addEventListener('change', applyStaffFilter);

                function applyStaffFilter() {

                    let planFilter =
                        document.getElementById('staff_plan_filter').value;

                    let statusFilter =
                        document.getElementById('staff_status_filter').value;

                    let url = new URL(window.location.href);

                    url.searchParams.set('tab', 'staff');

                    if (planFilter) {
                        url.searchParams.set('staff_plan_filter', planFilter);
                    } else {
                        url.searchParams.delete('staff_plan_filter');
                    }

                    if (statusFilter) {
                        url.searchParams.set('staff_status_filter', statusFilter);
                    } else {
                        url.searchParams.delete('staff_status_filter');
                    }

                    window.location.href = url.toString();
                }

            });

            document.getElementById('restaurant_plan_filter')
                ?.addEventListener('change', applyRestaurantFilter);

            document.getElementById('restaurant_status_filter')
                ?.addEventListener('change', applyRestaurantFilter);

            function applyRestaurantFilter() {

                let planFilter =
                    document.getElementById('restaurant_plan_filter').value;

                let statusFilter =
                    document.getElementById('restaurant_status_filter').value;

                let url = new URL(window.location.href);

                url.searchParams.set('tab', 'restaurant');

                if (planFilter) {
                    url.searchParams.set('restaurant_plan_filter', planFilter);
                } else {
                    url.searchParams.delete('restaurant_plan_filter');
                }

                if (statusFilter) {
                    url.searchParams.set('restaurant_status_filter', statusFilter);
                } else {
                    url.searchParams.delete('restaurant_status_filter');
                }

                window.location.href = url.toString();
            }

            document.getElementById('appointment_plan_filter')
                ?.addEventListener('change', applyAppointmentFilter);

            document.getElementById('appointment_status_filter')
                ?.addEventListener('change', applyAppointmentFilter);

            function applyAppointmentFilter() {

                let planFilter =
                    document.getElementById('appointment_plan_filter').value;

                let statusFilter =
                    document.getElementById('appointment_status_filter').value;

                let url = new URL(window.location.href);

                url.searchParams.set('tab', 'appointment');

                if (planFilter) {
                    url.searchParams.set('appointment_plan_filter', planFilter);
                } else {
                    url.searchParams.delete('appointment_plan_filter');
                }

                if (statusFilter) {
                    url.searchParams.set('appointment_status_filter', statusFilter);
                } else {
                    url.searchParams.delete('appointment_status_filter');
                }

                window.location.href = url.toString();
            }
        </script>
        <script>
            $(document).on('change', '.payment-toggle', function() {

                let checkbox = $(this);

                $.ajax({
                    url: checkbox.data('url'),
                    type: 'PUT',
                    data: {
                        _token: "{{ csrf_token() }}",
                        payment_option: checkbox.data('status')
                    },

                    success: function(response) {

                        checkbox.data(
                            'status',
                            response.status === 'active' ?
                            'inactive' :
                            'active'
                        );

                        let label = checkbox.closest('.form-switch')
                            .find('.form-check-label');

                        if (response.status === 'active') {
                            label.removeClass('text-danger')
                                .addClass('text-success')
                                .text('Active');
                        } else {
                            label.removeClass('text-success')
                                .addClass('text-danger')
                                .text('Inactive');
                        }
                    },

                    error: function() {

                        checkbox.prop(
                            'checked',
                            !checkbox.prop('checked')
                        );

                        alert('Something went wrong');
                    }
                });
            });


            $(document).on('change', '.store-toggle', function() {

                let checkbox = $(this);

                $.ajax({
                    url: checkbox.data('url'),
                    type: 'PUT',
                    data: {
                        _token: "{{ csrf_token() }}",
                        store_status: checkbox.data('status')
                    },

                    success: function(response) {

                        checkbox.data(
                            'status',
                            response.status === 'active' ?
                            'inactive' :
                            'active'
                        );

                        let label = checkbox.closest('.form-switch')
                            .find('.form-check-label');

                        if (response.status === 'active') {
                            label.removeClass('text-danger')
                                .addClass('text-success')
                                .text('Active');
                        } else {
                            label.removeClass('text-success')
                                .addClass('text-danger')
                                .text('Inactive');
                        }
                    },

                    error: function() {

                        checkbox.prop(
                            'checked',
                            !checkbox.prop('checked')
                        );

                        alert('Something went wrong');
                    }
                });
            });
        </script>
    @endpush
