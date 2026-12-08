    @extends('layouts.super_admin')
    @section('title', 'Store')
    @section('page-title', 'Reports')
    @section('page-sub', 'All Stores Reports')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    @section('content')
      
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
            color: #fff;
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

        .btn-sm {
            padding: 5px 11px;
            font-size: 11.5px;
        }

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
            background: #fff;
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
                background: #fff;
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


            .store-table-box{
                 verflow: visible;
                }

                .store-table-wrapper,
                .store-table-wrapper thead,
                .store-table-wrapper tbody,
                .store-table-wrapper th,
                .store-table-wrapper td,
                .store-table-wrapper tr{
                    display:block;
                    width:100%;
                }

                .store-table-wrapper thead{
                    display:none;
                }

                .store-table-wrapper tbody{
                    display:grid;
                    gap:15px;
                }

                .store-table-wrapper tr{
                    background:#fff;
                    border:1px solid #e5e7eb;
                    border-radius:12px;
                    padding:12px;
                    box-shadow:0 2px 8px rgba(0,0,0,.05);
                }

                .store-table-wrapper td{
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    gap:15px;
                    padding:8px 0;
                    border-bottom:1px solid #f1f1f1;
                    text-align:right;
                    word-break:break-word;
                }

                .store-table-wrapper td:last-child{
                    border-bottom:none;
                }

                .store-table-wrapper td::before{
                    content:attr(data-label);
                    font-weight:600;
                    text-align:left;
                    color:#374151;
                    flex-shrink:0;
                }
            }

            @media(max-width:575px){
                .filter-item {
                    max-width: inherit !important;
                }

                .store-filter-buttons{
                    width: 100%;
                }

                .store-filter-buttons .btn{
                    width: 50%;
                    justify-content: center;
                }
            }

            .tab-item {
                flex-wrap: wrap;
                justify-content: end;
            }
  
            .filter-row{
                display:flex;
                gap:15px;
                align-items:flex-end;
                flex-wrap:wrap;
            }

            .filter-item{
            width: 100%;
            max-width:300px;
            }

            .filter-item label{
                display:block;
                margin-bottom:6px;
                font-weight:600;
                font-size:14px;
            }

            .filter-item .form-control{
                width:100%;
            }

            .store-filter-buttons{
                display:flex;
                gap:10px;
            }

    </style>
    <div class="container">
         <div class="add-new-plan-top-box">
            <h2></h2>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
        </div>
        @endif

    </div>

    <div class="dashboard-tabs">
        <div class="dashboard-tabs-inner">

            <div class="tab-item {{ $activeTab == 'staff' ? 'active' : '' }}"
                onclick="window.location='{{ route('superadmin.report.store',[
                    'tab' => 'staff',
                    'year' => request('year')
                ]) }}'">
                🍽 Staff
            </div>

            <div class="tab-item {{ $activeTab == 'electronic' ? 'active' : '' }}"
                onclick="window.location='{{ route('superadmin.report.store',[
                    'tab' => 'electronic',
                    'year' => request('year')
                ]) }}'">
                🍽 Electronic
            </div>

            <div class="tab-item {{ $activeTab == 'restaurant' ? 'active' : '' }}"
                onclick="window.location='{{ route('superadmin.report.store',[
                    'tab' => 'restaurant',
                    'year' => request('year')
                ]) }}'">
                🍽 Restaurant
            </div>

            <div class="tab-item {{ $activeTab == 'appointment' ? 'active' : '' }}"
                onclick="window.location='{{ route('superadmin.report.store',[
                    'tab' => 'appointment',
                    'year' => request('year')
                ]) }}'">
                🍽 Appointment
            </div>

        </div>
    </div>

    <div id="screen-staff" class="screen {{ $activeTab == 'staff' ? 'active' : '' }}">

                <div class="stat-grid">
                    
                    <div class="stat-card blue">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🎯</div>
                        <div class="stat-label">Total Stores</div>
                        <div class="stat-val" style="color:var(--blue-01);">{{ $stats['totalStores'] }}</div>
                        
                    </div>
                        <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Active Stores</div>
                        <div class="stat-val">{{ $stats['activeStores'] }}</div>
                        
                    </div>
                            <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">InActive Stores</div>
                        <div class="stat-val">{{ $stats['inactiveStores'] }}</div>
                        
                    </div>
                    <div class="stat-card red">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
                        <div class="stat-label">Free Trail Stores</div>
                        <div class="stat-val" style="color:var(--red-01);">{{ $stats['freeTrialStores'] }}</div>
                    
                    </div>
                    <div class="stat-card green">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">✅</div>
                        <div class="stat-label">Total Expired Stores</div>
                        <div class="stat-val" style="color:var(--green-01);">{{ $stats['expiredStores'] }}</div>
                    
                    </div>
                    <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Cancelled Suscription</div>
                        <div class="stat-val">{{ $stats['cancelledSubscriptions'] }}</div>
                    
                    </div>
                   
                </div>

    </div>

     <div id="screen-electronic" class="screen {{ $activeTab == 'electronic' ? 'active' : '' }}">

        <div class="stat-grid">
                    
                    <div class="stat-card blue">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🎯</div>
                        <div class="stat-label">Total Stores</div>
                        <div class="stat-val" style="color:var(--blue-01);">{{ $stats['totalStores'] }}</div>
                        
                    </div>
                        <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Active Stores</div>
                        <div class="stat-val">{{ $stats['activeStores'] }}</div>
                        
                    </div>
                            <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">InActive Stores</div>
                        <div class="stat-val">{{ $stats['inactiveStores'] }}</div>
                        
                    </div>
                    <div class="stat-card red">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
                        <div class="stat-label">Free Trail Stores</div>
                        <div class="stat-val" style="color:var(--red-01);">{{ $stats['freeTrialStores'] }}</div>
                    
                    </div>
                    <div class="stat-card green">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">✅</div>
                        <div class="stat-label">Total Expired Stores</div>
                        <div class="stat-val" style="color:var(--green-01);">{{ $stats['expiredStores'] }}</div>
                    
                    </div>
                    <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Cancelled Suscription</div>
                        <div class="stat-val">{{ $stats['cancelledSubscriptions'] }}</div>
                    
                    </div>
                   
        </div>

    </div>

    <div id="screen-restaurant" class="screen {{ $activeTab == 'restaurant' ? 'active' : '' }}">

        <div class="stat-grid">
                    
                    <div class="stat-card blue">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🎯</div>
                        <div class="stat-label">Total Stores</div>
                        <div class="stat-val" style="color:var(--blue-01);">{{ $stats['totalStores'] }}</div>
                        
                    </div>
                    <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Active Stores</div>
                        <div class="stat-val">{{ $stats['activeStores'] }}</div>
                        
                    </div>
                    <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">InActive Stores</div>
                        <div class="stat-val">{{ $stats['inactiveStores'] }}</div>
                        
                    </div>
                    <div class="stat-card red">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
                        <div class="stat-label">Free Trail Stores</div>
                        <div class="stat-val" style="color:var(--red-01);">{{ $stats['freeTrialStores'] }}</div>
                    
                    </div>
                    <div class="stat-card green">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">✅</div>
                        <div class="stat-label">Total Expired Stores</div>
                        <div class="stat-val" style="color:var(--green-01);">{{ $stats['expiredStores'] }}</div>
                    
                    </div>
                    <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Cancelled Suscription</div>
                        <div class="stat-val">{{ $stats['cancelledSubscriptions'] }}</div>
                    
                    </div>
                
        </div>

    </div>

    <div id="screen-appointment" class="screen {{ $activeTab == 'appointment' ? 'active' : '' }}">

         <div class="stat-grid">
                    
                    <div class="stat-card blue">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🎯</div>
                        <div class="stat-label">Total Stores</div>
                        <div class="stat-val" style="color:var(--blue-01);">{{ $stats['totalStores'] }}</div>
                        
                    </div>
                   <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Active Stores</div>
                        <div class="stat-val">{{ $stats['activeStores'] }}</div>
                        
                    </div>
                    <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">InActive Stores</div>
                        <div class="stat-val">{{ $stats['inactiveStores'] }}</div>
                        
                    </div>
                    <div class="stat-card red">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
                        <div class="stat-label">Free Trail Stores</div>
                        <div class="stat-val" style="color:var(--red-01);">{{ $stats['freeTrialStores'] }}</div>
                    
                    </div>
                    <div class="stat-card green">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">✅</div>
                        <div class="stat-label">Total Expired Stores</div>
                        <div class="stat-val" style="color:var(--green-01);">{{ $stats['expiredStores'] }}</div>
                    
                    </div>
                    <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Cancelled Suscription</div>
                        <div class="stat-val">{{ $stats['cancelledSubscriptions'] }}</div>
                    </div>
        </div>

    </div>
         <div class="card mb-3">
            <div class="card-body">
               <form method="GET" action="{{ route('superadmin.report.store') }}">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">

                    <div class="filter-row">
                        <div class="filter-item">
                            <label>Select Year</label>
                            <select name="year" class="form-control">
                                <option value="">Current Year</option>

                                @for($year = 2025; $year <= date('Y'); $year++)
                                    <option value="{{ $year }}"
                                        {{ request('year') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="store-filter-buttons">
                            <button type="submit" class="btn btn-primary">
                                Filter
                            </button>

                            <a href="{{ route('superadmin.report.store', ['tab' => $activeTab]) }}"
                                class="btn btn-outline">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    {{-- Show table form data --}}
    <div class="card mt-4 card-02">
        <div class="card-hdr">
            <div class="card-hdr-title">
                Monthly Report {{ request('year') }}
            </div>
        </div>

        <div class="card-body">
            <div class="tbl-wrap store-table-box">
                <table class="store-table-wrapper">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>New Registered Stores</th>
                            <th>Active Stores</th>
                            <th>Inactive Stores</th>
                            <th>Free Trial</th>
                            <th>Expired Stores</th>
                            <th>Cancelled Subs.</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($monthlyStats as $row)
                            <tr>
                                <td data-label="Month">{{ $row['month'] }}</td>
                                <td data-label="New Registered Stores">{{ $row['totalStores'] }}</td>
                                <td data-label="Active Stores">{{ $row['activeStores'] }}</td>
                                <td data-label="Inactive Stores">{{ $row['inactiveStores'] }}</td>
                                <td data-label="Free Trial">{{ $row['freeTrialStores'] }}</td>
                                <td data-label="Expired Stores">{{ $row['expiredStores'] }}</td>
                                <td data-label="Cancelled Subs.">{{ $row['cancelledSubscriptions'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

     
    

        
@endsection


@push('scripts')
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

    document.getElementById('filterType').addEventListener('change', function () {

    let filter = this.value;
    let today = new Date();

    let fromDate = document.getElementById('from_date');
    let toDate = document.getElementById('to_date');

    function formatDate(date) {
    let year = date.getFullYear();
    let month = String(date.getMonth() + 1).padStart(2, '0');
    let day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
    }

    if (filter === 'today') {

        let currentDate = formatDate(today);

        fromDate.value = currentDate;
        toDate.value = currentDate;

    } else if (filter === 'weekly') {

        let firstDay = new Date(today);
        firstDay.setDate(today.getDate() - today.getDay() + 1);

        let lastDay = new Date(firstDay);
        lastDay.setDate(firstDay.getDate() + 6);

        fromDate.value = formatDate(firstDay);
        toDate.value = formatDate(lastDay);

    }else if (filter === 'monthly') {

        let firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        let lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        console.log(firstDay);
        console.log(lastDay);

        fromDate.value = formatDate(firstDay);
        toDate.value = formatDate(lastDay);
    }else {

        fromDate.value = '';
        toDate.value = '';

    }
});

    </script>
@endpush
