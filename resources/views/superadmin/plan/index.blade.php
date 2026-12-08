    @extends('layouts.super_admin')
    @section('title', 'Plan')
    @section('page-title', 'Plans list')
    @section('page-sub', 'All Records')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    @section('content')
        @php
            $routePrefix = 'superadmin';
        @endphp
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
            }  */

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

            @media(max-width:1199px) {
                .dashboard-tabs {
                    flex-wrap: wrap;
                }
            }

            @media(max-width:991px) {
                .dashboard-tabs-inner {
                    overflow: hidden;
                    flex-wrap: wrap;
                }
            }

                    .modal-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.6);
                display: none;
                justify-content: center;
                align-items: center;
                z-index: 9999;
                padding: 15px;
            }

            .modal-overlay.active {
                display: flex;
            }

            .custom-modal {
                background: #fff;
                width: 700px;
                max-width: 100%;
                border-radius: 12px;
                overflow: hidden;
                animation: modalFade .25s ease;
            }

            @keyframes modalFade {
                from {
                    opacity: 0;
                    transform: translateY(-20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .modal-header {
                padding: 16px 20px;
                border-bottom: 1px solid #ddd;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .modal-title {
                margin: 0;
                font-size: 18px;
                font-weight: 600;
            }

            .modal-close {
                cursor: pointer;
                font-size: 22px;
                font-weight: bold;
            }

            .modal-body {
                padding: 20px;
            }

            .modal-footer {
                padding: 16px 20px;
                border-top: 1px solid #ddd;
                display: flex;
                justify-content: end;
                gap: 10px;
            }

            .form-group {
                margin-bottom: 15px;
            }

            .form-label {
                display: block;
                margin-bottom: 6px;
                font-weight: 600;
            }

            .form-control {
                width: 100%;
                padding: 10px;
                border: 1px solid #ccc;
                border-radius: 6px;
            }


            .btn-secondary {
                background: #6c757d;
                color: #fff;
            }

            .switch {
                position: relative;
                display: inline-block;
                width: 52px;
                height: 28px;
            }

            .switch input {
                opacity: 0;
                width: 0;
                height: 0;
            }

            .slider {
                position: absolute;
                cursor: pointer;
                inset: 0;
                background-color: #dc3545;
                transition: .4s;
                border-radius: 34px;
            }

            .slider:before {
                content: "";
                position: absolute;
                height: 22px;
                width: 22px;
                left: 3px;
                bottom: 3px;
                background-color: white;
                transition: .4s;
                border-radius: 50%;
            }

            input:checked+.slider {
                background-color: #28a745;
            }

            input:checked+.slider:before {
                transform: translateX(24px);
            }

            .compliance-filter-wrapper{
                display: flex;
                gap: 10px;
                align-items: end;
            }

            .compliance-filter-form-box{
                width: 100%;
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            /* Mobile */
            @media (max-width:991px){
                .compliance-table,
                .compliance-table thead,
                .compliance-table tbody,
                .compliance-table tr,
                .compliance-table td,
                .compliance-table th{
                    display:block;
                    width:100%;
                }

                .compliance-table thead{
                    display:none;
                }

                .compliance-table tbody tr{
                    background:#fff;
                    border:1px solid #e5e7eb;
                    border-radius:12px;
                    padding:14px;
                    margin-bottom:15px;
                    box-shadow:0 2px 8px rgba(0,0,0,.05);
                }

                .compliance-table tbody td{
                    display:flex;
                    justify-content:space-between;
                    align-items:flex-start;
                    gap:12px;
                    padding:8px 0;
                    border:none;
                    text-align:right;
                    word-break:break-word;
                }

                .compliance-table tbody td::before{
                    content:attr(data-label);
                    font-weight:600;
                    color:#555;
                    min-width:120px;
                    text-align:left;
                }

                /* First row (#) */
                .compliance-table tbody td:first-child{
                    font-size:16px;
                    font-weight:700;
                    border-bottom:1px solid #eee;
                    padding-bottom:10px;
                    margin-bottom:8px;
                }

                .compliance-table tbody td:first-child::before{
                    content:"Record";
                }

                /* Action button */
                .compliance-table .btn{
                    width:auto;
                    justify-content:center;
                }

                /* Toggle alignment */
                .compliance-table .switch{
                    margin-left:auto;
                }

                .compliance-filter-wrapper {
                flex-direction: column;
                }
            }

            .plan-header{
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:20px;
                width:100%;
            }

            .search-form{
                display:flex;
                align-items:center;
                gap:10px;
            }

            .search-input{
                width:250px;
                height:38px;
                padding:0 12px;
                border:1px solid #ddd;
                border-radius:5px;
            }

            .search-btn,
            .reset-btn,
            .add-btn{
                height:38px;
                padding:0 15px;
                border:none;
                border-radius:8px;
                font-size: 13px;
                text-decoration:none;
                display:flex;
                align-items:center;
                justify-content:center;
                cursor:pointer;
            }

            .search-btn{
                background:#000;
                color:#fff;
            }

            .reset-btn{
                background:#6c757d;
                color:#fff;
            }

            .add-btn{
                background:#000;
                color:#fff;
            }

            @media(max-width:575px){
                .compliance-filter-form-box {
                        grid-template-columns: repeat(1, 1fr);
                    }

                .form-grid {
                    grid-template-columns: 1fr;
                }
                .field.span2 {
                        grid-column: span 1;
                    }
                }
               


        /*status*/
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
 
        .form-check-input:focus{
            box-shadow: none !important;
        }

        .form-check-label {
            font-size: 14px;
            font-weight: 600;
        }
    </style>


        <div class="dashboard-wrap">
            <div class="dashboard-tabs">
                <div class="dashboard-tabs-inner">
                    <div class="tab-item {{ $type == 'staff' ? 'active' : '' }}"
                        onclick="showScreen('staff')">
                        📊 Staff
                    </div>

                    <div class="tab-item {{ $type == 'electronic' ? 'active' : '' }}"
                        onclick="showScreen('electronic')">
                        ⏳ Electronic Store
                    </div>

                    <div class="tab-item {{ $type == 'resturant' ? 'active' : '' }}"
                        onclick="showScreen('resturant')">
                        💰 Restaurant
                    </div>

                    <div class="tab-item {{ $type == 'appointment' ? 'active' : '' }}"
                        onclick="showScreen('appointment')">
                        📋 Appointment
                    </div>

                     <div class="tab-item {{ $type == 'quiz' ? 'active' : '' }}"
                        onclick="showScreen('quiz')">
                        📋 Quiz
                    </div>
                </div>
            </div>

            <div id="screen-staff" class="screen active">
            @if($type != 'quiz')
                <div class="card">
                    <div class="card-body">
                        <div class="tbl-wrap">
                           <h2>Plans</h2>
                            <div class="plan-header">
                                <form method="GET"
                                    action="{{ route('superadmin.plan.index') }}"
                                    class="search-form">

                                    <input type="hidden" name="type" value="{{ $type }}">

                                    <input type="text"
                                        name="search"
                                        class="search-input"
                                        placeholder="Search Plan Name..."
                                        value="{{ request('search') }}">

                                    <button type="submit" class="search-btn">
                                        Search
                                    </button>

                                    @if(request('search'))
                                        <a href="{{ route('superadmin.plan.index', ['type' => $type]) }}"
                                        class="reset-btn">
                                            Reset
                                        </a>
                                    @endif

                                </form>
                                
                                @if($PlanCount < 4 && !request()->filled('search'))
                                    <a href="{{ route('superadmin.plan.create', ['type' => $type]) }}"
                                    class="add-btn">
                                        Add Plan
                                    </a>
                                @endif
                            </div>
                            <div class="staff-plan-table-box">
                                <table class="table table-bordered staff-plan-table-wrapper">
                                    <thead>
                                        <tr>
                                            <th>Plan Name</th>
                                            <th>Monthly</th>
                                            <th>Quarterly</th>
                                            <th>Annually</th>
                                            <th>Services</th>
                                            @if($type != 'staff' && $type != 'appointment')
                                                <th>For</th>
                                            @endif
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($plans as $plan)
                                            <tr>
                                                <td data-label="Plan Name">
                                                    <div class="plan-text-end">
                                                    {{ $plan->plan_name }}
                                                    </div>
                                                </td>
                                                <td data-label="Monthly"> 
                                                    <div class="plan-text-end">
                                                    Monthly - {{ $plan->monthly_plan_price }}
                                                    <br>
                                                    Monthly Offer Price - {{ $plan->monthly_offer_price }}
                                                    </div>
                                                </td>
                                                <td data-label="Quarterly">
                                                     <div class="plan-text-end">
                                                    Quarterly - {{ $plan->quarterly_plan_price }}
                                                    <br>
                                                    Quarterly Offer Price - {{ $plan->quarterly_offer_price }}
                                                     </div>
                                                </td>
                                                <td data-label="Annually">
                                                    <div class="plan-text-end">
                                                    Annually - {{ $plan->annually_plan_price }}
                                                    <br>
                                                    Annually Offer Price - {{ $plan->annually_offer_price }}
                                                    </div>
                                                </td>
                                                <td data-label="Services">
                                                    <div class="plan-text-end">
                                                    SMS - {{ $plan->sms }}
                                                    <br>
                                                    Email - {{ $plan->email }}
                                                    <br>
                                                    Whatsapp - {{ $plan->whatsapp }}
                                                    </div>
                                                </td>
                                                @if($type != 'staff' && $type != 'appointment')
                                                    <td data-label="For">{{ $plan->plan_for }}</td>
                                                @endif
                                                {{-- <td>{{ $plan->plan_for }}</td> --}}

                                                <td data-label="Status">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input plan-status-toggle" type="checkbox"

                                                            {{ $plan->status == 'active' ? 'checked' : '' }}

                                                            data-url="{{ route('superadmin.plan.status.update',[
                                                                'type'=>$type,
                                                                'id'=>$plan->id
                                                            ]) }}"

                                                            data-status="{{ $plan->status == 'active' ? 'inactive' : 'active' }}"
                                                        >

                                                        <label class="form-check-label 
                                                            {{ $plan->status == 'active' ? 'text-success' : 'text-danger' }}">

                                                            {{ $plan->status == 'active' ? 'Active' : 'Inactive' }}

                                                        </label>

                                                    </div>
                                                </td>
                                                <td data-label="Action">

                                                    <div>
                                                    <a href="{{ route('superadmin.plan.edit', ['id' => $plan->id, 'type' => $type]) }}" class="btn btn-sm btn-primary"> Edit </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div style="margin-top:18px;">
                            {{ $plans->withQueryString()->links() }}
                        </div>
                    </div>
                </div>
            @endif
                {{-- POS PLAN --}}
                @if($type == 'electronic') 
                <div class="card">
                    <div class="card-body">
                        <div class="tbl-wrap">
                           <h2>Pos Plans</h2>
                            <div class="plan-header">
                                <form method="GET"
                                    action="{{ route('superadmin.plan.index') }}"
                                    class="search-form">

                                    <input type="hidden" name="type" value="{{ $type }}">

                                    <input type="text"
                                        name="search"
                                        class="search-input"
                                        placeholder="Search Plan Name..."
                                        value="{{ request('search') }}">

                                    <button type="submit" class="search-btn">
                                        Search
                                    </button>

                                    @if(request('search'))
                                        <a href="{{ route('superadmin.plan.index', ['type' => $type]) }}"
                                        class="reset-btn">
                                            Reset
                                        </a>
                                    @endif

                                </form>
                                
                                @if($PlanCount < 4 && !request()->filled('search'))
                                    {{-- <a href="{{ route('superadmin.plan.create-pos', ['type' => 'pos']) }}"
                                    class="add-btn"> --}}
                                     <a href="{{  route('superadmin.plan.create-pos', ['type' => 'electronic']) }}" class="add-btn">
                                        Add Plan
                                    </a>
                                @endif
                            </div>
                            <div class="staff-plan-table-box">
                                <table class="table table-bordered staff-plan-table-wrapper">
                                    <thead>
                                        <tr>
                                            <th>Plan Name</th>
                                            <th>Validity
                                            <th>Price</th>
                                            <th>Offer Price</th>
                                            <th>Services</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($posPlans as $plan)
                                            <tr>
                                                <td data-label="Plan Name">
                                                    <div class="plan-text-end">
                                                    {{ $plan->plan_name }}
                                                    </div>
                                                </td>
                                                <td data-label="Monthly"> 
                                                    <div class="plan-text-end">
                                                    Validity - {{ $plan->validity_days }}
                                                    <br>
                                                    Extra Validity - {{ $plan->extra_days }}
                                                    </div>
                                                </td>

                                                 <td data-label="Plan Name">
                                                    <div class="plan-text-end">
                                                    {{ $plan->price }}
                                                    </div>
                                                </td>
                                                  <td data-label="Plan Name">
                                                    <div class="plan-text-end">
                                                    {{ $plan->offer_price }}
                                                    </div>
                                                </td>
                                             
                                                <td data-label="Services">
                                                    <div class="plan-text-end">
                                                    SMS - {{ $plan->sms }}
                                                    <br>
                                                    Email - {{ $plan->email }}
                                                    <br>
                                                    Whatsapp - {{ $plan->whatsapp }}
                                                    </div>
                                                </td>
                                              
                                                <td data-label="Status">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input plan-status-toggle" type="checkbox"

                                                            {{ $plan->status == 'active' ? 'checked' : '' }}

                                                            data-url="{{ route('superadmin.plan.status-pos.update',[
                                                                // 'type'=>'pos',
                                                                'type' => 'electronic',
                                                                'id'=>$plan->id
                                                            ]) }}"

                                                            data-status="{{ $plan->status == 'active' ? 'inactive' : 'active' }}"
                                                        >

                                                        <label class="form-check-label 
                                                            {{ $plan->status == 'active' ? 'text-success' : 'text-danger' }}">

                                                            {{ $plan->status == 'active' ? 'Active' : 'Inactive' }}

                                                        </label>

                                                    </div>
                                                </td>
                                                <td data-label="Action">
                                                    <div>
                                                    <a href="{{ route('superadmin.plan.edit-pos', ['id' => $plan->id,
                                                    //  'type' => 'pos'
                                                        'type' => 'electronic'
                                                    ]) }}" class="btn btn-sm btn-primary"> Edit </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div style="margin-top:18px;">
                            {{ $posPlans->withQueryString()->links() }}
                        </div>
                    </div>
                </div>

                @endif

                 @if($type == 'quiz') 
                <div class="card">
                    <div class="card-body">
                        <div class="tbl-wrap">
                           <h2>Quiz Plans</h2>
                            <div class="plan-header">
                                <form method="GET"
                                    action="{{ route('superadmin.plan.index') }}"
                                    class="search-form">

                                    <input type="hidden" name="type" value="{{ $type }}">

                                    <input type="text"
                                        name="search"
                                        class="search-input"
                                        placeholder="Search Plan Name..."
                                        value="{{ request('search') }}">

                                    <button type="submit" class="search-btn">
                                        Search
                                    </button>

                                    @if(request('search'))
                                        <a href="{{ route('superadmin.plan.index', ['type' => $type]) }}"
                                        class="reset-btn">
                                            Reset
                                        </a>
                                    @endif

                                </form>
                                
                                @if($quizPosPlanCount  < 4 && !request()->filled('search'))
                                    <a href="{{ route('superadmin.plan.create-pos', ['type' => 'quiz']) }}"
                                    class="add-btn">
                                        Add Plan
                                    </a>
                                @endif
                            </div>
                            <div class="staff-plan-table-box">
                                <table class="table table-bordered staff-plan-table-wrapper">
                                    <thead>
                                        <tr>
                                            <th>Plan Name</th>
                                            <th>Validity
                                            <th>Price</th>
                                            <th>Offer Price</th>
                                            <th>Services</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($quizPosPlans as $plan)
                                            <tr>
                                                <td data-label="Plan Name">
                                                    <div class="plan-text-end">
                                                    {{ $plan->plan_name }}
                                                    </div>
                                                </td>
                                                <td data-label="Monthly"> 
                                                    <div class="plan-text-end">
                                                    Validity - {{ $plan->validity_days }}
                                                    <br>
                                                    Extra Validity - {{ $plan->extra_days }}
                                                    </div>
                                                </td>

                                                 <td data-label="Plan Name">
                                                    <div class="plan-text-end">
                                                    {{ $plan->price }}
                                                    </div>
                                                </td>
                                                  <td data-label="Plan Name">
                                                    <div class="plan-text-end">
                                                    {{ $plan->offer_price }}
                                                    </div>
                                                </td>
                                             
                                                <td data-label="Services">
                                                    <div class="plan-text-end">
                                                    SMS - {{ $plan->sms }}
                                                    <br>
                                                    Email - {{ $plan->email }}
                                                    <br>
                                                    Whatsapp - {{ $plan->whatsapp }}
                                                    </div>
                                                </td>
                                              
                                                <td data-label="Status">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input plan-status-toggle" type="checkbox"

                                                            {{ $plan->status == 'active' ? 'checked' : '' }}

                                                            data-url="{{ route('superadmin.plan.status-pos.update',[
                                                                'type'=>'quiz',
                                                                'id'=>$plan->id
                                                            ]) }}"

                                                            data-status="{{ $plan->status == 'active' ? 'inactive' : 'active' }}"
                                                        >

                                                        <label class="form-check-label 
                                                            {{ $plan->status == 'active' ? 'text-success' : 'text-danger' }}">

                                                            {{ $plan->status == 'active' ? 'Active' : 'Inactive' }}

                                                        </label>

                                                    </div>
                                                </td>
                                                <td data-label="Action">
                                                    <div>
                                                    <a href="{{ route('superadmin.plan.edit-pos', ['id' => $plan->id, 'type' => 'quiz']) }}" class="btn btn-sm btn-primary"> Edit </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div style="margin-top:18px;">
                            {{ $quizPosPlans->withQueryString()->links() }}
                        </div>
                    </div>
                </div>
                @endif

            </div>
        

            <div id="screen-electronic" class="screen">
            
            </div>

            <div id="screen-resturant" class="screen"> 
        
                <div class="card">
                    <div class="card-body">
                       
                        
                    </div>
                </div>
            </div>

            <div id="screen-appointment" class="screen">
           
                <div class="card">
                    <div class="card-body">
                       
            
                    </div>
                </div>
            </div>

            <div id="screen-quiz" class="screen">
            
            </div>
        </div>


    @endsection
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @push('scripts')
        <script>
            var SCREEN_TITLES = {
                staff: ['Staff', 'Staff'],
                resturant: ['Restaurant', 'Restaurant'],
                electronic: ['Electronic Shop', 'Electronic Shop'],
                appointment: ['Appointment', 'Appointment'],
                quiz: ['Quiz', 'Quiz']
            };

       var currentType = "{{ $type }}";
       function showScreen(screenName) {

            window.location.href =
                "{{ route('superadmin.plan.index') }}?type=" +
                screenName;
        }

            document.addEventListener('DOMContentLoaded', function () {

                const form = document.getElementById('filterForm');

                let hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'type';
                hidden.value = "{{ $type }}";

                form.appendChild(hidden);
            });

                
 
        // changes status plan 
        $(document).on('change','.plan-status-toggle',function(){
            let checkbox = $(this);

            $.ajax({
                url: checkbox.data('url'),
                type:'PUT',
                data:{
                    _token:"{{ csrf_token() }}",
                    status: checkbox.data('status')
                },

                success:function(response){

                    checkbox.data(
                        'status',
                        response.status == 'active'
                        ? 'inactive'
                        : 'active'
                    );

                    let label = checkbox.closest('.form-switch')
                        .find('.form-check-label');

                    if(response.status == 'active'){

                        label
                        .removeClass('text-danger')
                        .addClass('text-success')
                        .text('Active');

                    }else{

                        label
                        .removeClass('text-success')
                        .addClass('text-danger')
                        .text('Inactive');

                    }
                },

                error:function(){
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
