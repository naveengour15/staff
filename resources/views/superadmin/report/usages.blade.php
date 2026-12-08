    @extends('layouts.super_admin')
    @section('title', 'Usages')
    @section('page-title', 'Usages')
    @section('page-sub', 'All Usages Reports')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .btn-primary:hover{
            background-color: var(--black);
        }
        .btn-outline:hover{
            background: transparent;
            color: var(--text-01);
            border: 1.5px solid var(--border-01);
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
            padding: 9px 11px;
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

        .filter-item label{
            display:block;
            margin-bottom:6px;
            font-weight:600;
            font-size:14px;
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

        .usages-filter-buttons{
            display:flex;
            gap:10px;
        }

        .stat-val {
            font-size: 18px;
        }

        .usages-card-box{
            width: 100%;
            display: grid;
            grid-template-columns: repeat(4,1fr);
            gap: 10px;
        }

        .swal2-confirm{
              display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 9px 18px;
                border-radius: 8px;
                background: var(--black);
                color: var(--yellow);
                font-family: 'DM Sans', sans-serif;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                border: none;
                transition: all 0.15s;
                text-decoration: none;
        }
        .swal2-confirm:hover{
            background-color: var(--black);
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

            .usages-table-box{
                overflow: visible;
            }

            .usages-table-wrapper,
            .usages-table-wrapper thead,
            .usages-table-wrapper tbody,
            .usages-table-wrapper tr,
            .usages-table-wrapper th,
            .usages-table-wrapper td{
                display:block;
                width:100%;
            }

            .usages-table-wrapper thead{
                display:none;
            }

            .usages-table-wrapper tbody{
                display:flex;
                flex-direction:column;
                gap:15px;
            }

            .usages-table-wrapper tbody tr{
                background:#fff;
                border:1px solid var(--border-01);
                border-radius:12px;
                padding:15px;
                box-shadow:0 2px 10px rgba(0,0,0,.05);
                margin:0;
            }

            .usages-table-wrapper tbody td{
                display:flex;
                align-items:flex-start;
                justify-content:space-between;
                gap:15px;
                padding:10px 0;
                border:none;
                text-align:right;
                word-break:break-word;
            }

            .usages-table-wrapper tbody td:not(:last-child){
                border-bottom:1px dashed #ececec;
            }

            .usages-table-wrapper tbody td::before{
                content:attr(data-label);
                font-weight:700;
                color:var(--black);
                text-align:left;
                min-width:130px;
                max-width:130px;
                flex-shrink:0;
            }

            .usages-table-wrapper tbody td .btn{
                margin-left:auto;
            }
        }
        
      @media (max-width:767px){

    .top-stores-table,
    .top-stores-table tbody,
    .top-stores-table tr,
    .top-stores-table td{
        display:block;
        width:100%;
    }

    .top-stores-table thead{
        display:none;
    }

    .top-stores-table tbody tr{
        border:1px solid #ddd;
        border-radius:10px;
        padding:12px;
        background:#fff;
        margin-bottom:15px;
    }

    .top-stores-table tbody td{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:10px;
        padding:8px 0;
        border:none;
    }

    .top-stores-table tbody td:nth-child(1)::before{
        content:"Store";
        font-weight:600;
    }

    .top-stores-table tbody td:nth-child(2)::before{
        content:"SMS";
        font-weight:600;
    }

    .top-stores-table tbody td:nth-child(3)::before{
        content:"WhatsApp";
        font-weight:600;
    }

    .top-stores-table tbody td:nth-child(4)::before{
        content:"Email";
        font-weight:600;
    }

    .top-stores-table tbody td:nth-child(5)::before{
        content:"Total";
        font-weight:600;
    }
}

        @media(max-width:575px){
            .usages-filter-buttons{
                width: 100%;
            }
             .usages-filter-buttons .btn{
                width: 50%;
                justify-content: center;
            }
            .filter-item{
                width: 100%;
                max-width: inherit;
            }
        }
    </style>
    

    <div class="dashboard-tabs">
        <div class="dashboard-tabs-inner">

            <div class="tab-item {{ $activeTab == 'staff' ? 'active' : '' }}"
                onclick="window.location='{{ route('superadmin.report.usages',[
                    'tab' => 'staff',
                    'year' => request('year')
                ]) }}'">
                🍽 Staff
            </div>

            <div class="tab-item {{ $activeTab == 'electronic' ? 'active' : '' }}"
                onclick="window.location='{{ route('superadmin.report.usages',[
                    'tab' => 'electronic',
                    'year' => request('year')
                ]) }}'">
                🍽 Electronic
            </div>

            <div class="tab-item {{ $activeTab == 'restaurant' ? 'active' : '' }}"
                onclick="window.location='{{ route('superadmin.report.usages',[
                    'tab' => 'restaurant',
                    'year' => request('year')
                ]) }}'">
                🍽 Restaurant
            </div>

            <div class="tab-item {{ $activeTab == 'appointment' ? 'active' : '' }}"
                onclick="window.location='{{ route('superadmin.report.usages',[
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
                        <div class="stat-label">Payment gateway</div>
                        <div class="stat-val" style="color:var(--blue-01);">{{ $stats['paymentGateway'] }}</div>
                        
                    </div>
                        <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Sms</div>
                        <div class="stat-val">{{ $stats['sms'] }}</div>
                        
                    </div>
                            <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Whatsapp </div>
                        <div class="stat-val">{{ $stats['whatsapp'] }}</div>
                        
                    </div>
                    <div class="stat-card red">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
                        <div class="stat-label">Email</div>
                        <div class="stat-val" style="color:var(--red-01);">{{ $stats['email'] }}</div>
                    
                    </div>
                   
                </div>

    </div>

     <div id="screen-electronic" class="screen {{ $activeTab == 'electronic' ? 'active' : '' }}">

        <div class="stat-grid">
                    
                    <div class="stat-card blue">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🎯</div>
                        <div class="stat-label">Payment gateway</div>
                        <div class="stat-val" style="color:var(--blue-01);">{{ $stats['paymentGateway'] }}</div>
                        
                    </div>
                        <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Sms</div>
                        <div class="stat-val">{{ $stats['sms'] }}</div>
                        
                    </div>
                            <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Whatsapp </div>
                        <div class="stat-val">{{ $stats['whatsapp'] }}</div>
                        
                    </div>
                    <div class="stat-card red">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
                        <div class="stat-label">Email</div>
                        <div class="stat-val" style="color:var(--red-01);">{{ $stats['email'] }}</div>
                    
                    </div>
                   
        </div>

    </div>

    <div id="screen-restaurant" class="screen {{ $activeTab == 'restaurant' ? 'active' : '' }}">
         <div class="stat-grid">
                    <div class="stat-card blue">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🎯</div>
                        <div class="stat-label">Payment gateway</div>
                        <div class="stat-val" style="color:var(--blue-01);">{{ $stats['paymentGateway'] }}</div>
                        
                    </div>
                        <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Sms</div>
                        <div class="stat-val">{{ $stats['sms'] }}</div>
                        
                    </div>
                            <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Whatsapp </div>
                        <div class="stat-val">{{ $stats['whatsapp'] }}</div>
                        
                    </div>
                    <div class="stat-card red">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
                        <div class="stat-label">Email</div>
                        <div class="stat-val" style="color:var(--red-01);">{{ $stats['email'] }}</div>
                    
                    </div>
                   
         </div>
    </div>

    <div id="screen-appointment" class="screen {{ $activeTab == 'appointment' ? 'active' : '' }}">
            <div class="stat-grid">
                    <div class="stat-card blue">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">🎯</div>
                        <div class="stat-label">Payment gateway</div>
                        <div class="stat-val" style="color:var(--blue-01);">{{ $stats['paymentGateway'] }}</div>
                        
                    </div>
                    <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Sms</div>
                        <div class="stat-val">{{ $stats['sms'] }}</div>
                        
                    </div>
                    <div class="stat-card">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">👥</div>
                        <div class="stat-label">Whatsapp </div>
                        <div class="stat-val">{{ $stats['whatsapp'] }}</div>
                        
                    </div>
                    <div class="stat-card red">
                        <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">⚠️</div>
                        <div class="stat-label">Email</div>
                        <div class="stat-val" style="color:var(--red-01);">{{ $stats['email'] }}</div>
                    
                    </div>
                   
            </div> 
    </div>
         <div class="card mb-3">
            <div class="card-body">
               <form method="GET" action="{{ route('superadmin.report.usages') }}">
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

                        <div class="usages-filter-buttons">
                            <button type="submit" class="btn btn-primary" style="height: 37px">
                                Filter
                            </button>

                            <a href="{{ route('superadmin.report.usages', ['tab' => $activeTab]) }}"
                                class="btn btn-outline" style="height: 37px">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    {{-- Show table form data --}}
    <div class="card mt-4">
        <div class="card-hdr">
            <div class="card-hdr-title">
                Monthly Usages {{ request('year') }}
            </div>
        </div>

        <div class="card-body">
            <div class="tbl-wrap usages-table-box">
                <table class="usages-table-wrapper">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Payment gateway</th>
                            <th>Sms</th>
                            <th>Whatsapp</th>
                            <th>Email</th>
                            <th>Top 10 store</th>

                        </tr>
                    </thead>

                    <tbody>
                          @foreach($monthlyStats as $row)
                            <tr>
                                <td data-label="Month">{{ $row['month'] }}</td>
                                <td data-label="Payment Gateway">{{ $row['paymentGateway'] }}</td>
                                <td data-label="SMS">{{ $row['sms'] }}</td>
                                <td data-label="Whatsapp">{{ $row['whatsapp'] }}</td>
                                <td data-label="Email">{{ $row['email'] }}</td>
                                <td data-label="Top 10 Store">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary view-top-stores"
                                        data-month="{{ $row['month'] }}"
                                        data-stores='@json($row["topStores"])'
                                    >
                                        View
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

   
    

        
@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

   
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.view-top-stores').forEach(button => {

        button.addEventListener('click', function () {

            let month = this.dataset.month;
            let stores = JSON.parse(this.dataset.stores || '[]');

            Swal.fire({
                title: 'Top Stores - ' + month,
                width: 900,
                showCloseButton: true,
                html: `
                    <table class="top-stores-table" border="1" style="width:100%;font-size:13px;border-collapse:collapse">
                        <thead>
                        <tr>
                            <th>Store</th>
                            <th>SMS</th>
                            <th>WhatsApp</th>
                            <th>Email</th>
                            <th>Total</th>
                        </tr>
                        </thead>
                        ${stores.map(s => `
                            <tr>
                                <td>${s.tenant_name ?? '-'}</td>
                                <td>${s.sms_count ?? 0}</td>
                                <td>${s.whatsapp_count ?? 0}</td>
                                <td>${s.email_count ?? 0}</td>
                                <td>${s.total_notifications ?? 0}</td>
                            </tr>
                        `).join('')}
                    </table>
                `
            });

        });

    });

});
</script>
@endpush
