    @extends('layouts.super_admin')
    @section('title', 'tenant')
    @section('page-title', 'Tenants list')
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


            .modal-dialog{
                background: var(--white);
                border-radius: 14px;
                width: 100%;
                max-width: 560px;
                max-height: 90vh;
                overflow-y: auto;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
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
                background: var(--white);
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
                background: var(--black);
            }

            .modal-title {
                margin: 0;
                font-family: 'Syne', sans-serif;
                font-size: 14px;
                font-weight: 700;
                color: var(--white);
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
                color: var(--white);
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

            .slider-02 {
                height: 20px;
                width: 40px;
            }

            .slider-02::before {
                height: 10px;
                width: 10px;
                left: 3px;
                bottom: 5px;
            }

            input:checked+.slider {
                background-color: #28a745;
            }

            input:checked+.slider:before {
                transform: translateX(24px);
            }

            .compliance-filter-wrapper {
                display: flex;
                gap: 10px;
                align-items: end;
            }

            .compliance-filter-form-box {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }

            .form-group-02{
                display: flex;
                flex-direction: column;
                gap: 6px;
            }

            /* Mobile */
            @media (max-width:991px) {

                .compliance-table,
                .compliance-table thead,
                .compliance-table tbody,
                .compliance-table tr,
                .compliance-table td,
                .compliance-table th {
                    display: block;
                    width: 100%;
                }

                .compliance-table thead {
                    display: none;
                }

                .compliance-table tbody tr {
                    background: var(--white);
                    border: 1px solid #e5e7eb;
                    border-radius: 12px;
                    padding: 14px;
                    margin-bottom: 15px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
                }

                .compliance-table tbody td {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    gap: 12px;
                    padding: 8px 0;
                    border: none;
                    text-align: right;
                    word-break: break-word;
                }

                .compliance-table tbody td::before {
                    content: attr(data-label);
                    font-weight: 600;
                    color: #555;
                    min-width: 120px;
                    text-align: left;
                }

                /* First row (#) */
                .compliance-table tbody td:first-child {
                    font-size: 16px;
                    font-weight: 700;
                    border-bottom: 1px solid #eee;
                    padding-bottom: 10px;
                    margin-bottom: 8px;
                }

                .compliance-table tbody td:first-child::before {
                    content: "Record";
                }

                /* Action button */
                .compliance-table .btn {
                    width: auto;
                    justify-content: center;
                }

                /* Toggle alignment */
                .compliance-table .switch {
                    margin-left: auto;
                }

                .compliance-filter-wrapper {
                    flex-direction: column;
                    padding: 20px;
                }
            }

            @media(max-width:575px) {
                .compliance-filter-form-box {
                    grid-template-columns: repeat(1, 1fr);
                }

                .form-grid {
                    grid-template-columns: 1fr;
                }

                .field.span2 {
                    grid-column: span 1;
                }

                .compliance-filter-btn {
                    width: 100%;
                }

                .compliance-filter-btn .btn {
                    width: 50%;
                    justify-content: center;
                }
            }
        </style>


        <div class="dashboard-wrap">
            <div class="dashboard-tabs">
                <div class="dashboard-tabs-inner">
                    <div class="tab-item {{ $type == 'staff' ? 'active' : '' }}" onclick="showScreen('staff')">
                        📊 Staff
                    </div>

                    <div class="tab-item {{ $type == 'electronic' ? 'active' : '' }}" onclick="showScreen('electronic')">
                        ⏳ Electronic Store
                    </div>

                    <div class="tab-item {{ $type == 'resturant' ? 'active' : '' }}" onclick="showScreen('resturant')">
                        💰 Restaurant
                    </div>

                    <div class="tab-item {{ $type == 'appointment' ? 'active' : '' }}" onclick="showScreen('appointment')">
                        📋 Appointment
                    </div>



                </div>
            </div>

            <div id="screen-staff" class="screen active">
                <div class="card card-02">
                    <div class="card-body">
                        <div class="tbl-wrap">

                            <div class="page-hdr">
                                <div class="page-hdr-left">
                                    <h1>WhatsApp Templates</h1>
                                    <p>Track whatsapp template documentation</p>
                                </div>
                                <div style="display:flex;gap:10px; flex-wrap:wrap;">
                                    <a href="{{ route('superadmin.whatsapp-template-settings.export') }}"
                                        class="btn btn-yellow">Export</a>
                                    <a href="javascript:void(0);" onclick="openModal('importTemplateModal')"
                                        class="btn btn-secondary"
                                        style="background:#6c757d;color:#fff;padding:8px 15px;border-radius:5px;text-decoration:none;">Import</a>
                                    <a href="javascript:void(0);" onclick="addTemplate()" class="btn btn-yellow">+ Create
                                        Template</a>
                                </div>
                            </div>

                            {{-- Filter Card --}}
                            <div class="card" style="margin-bottom:20px; border:1px solid var(--border-01)">

                                <div class="card-body">
                                    <form method="GET" action="{{ route('superadmin.whatsapp-template-settings.index') }}"
                                        id="filterForm">
                                        <input type="hidden" name="type" value="{{ $type }}">
                                        <div class="compliance-filter-wrapper">
                                            <div class="compliance-filter-form-box">

                                                <div class="field">
                                                    <label class="lbl">Search</label>
                                                    <input type="text" name="search" value="{{ request('search') }}"
                                                        placeholder="Search Template Name,Code ...">
                                                </div>

                                                <div class="field">
                                                    <label class="lbl">Select Template</label>
                                                    <select name="template_id" id="template_id">
                                                        <option value="">All Template</option>
                                                        @foreach ($records as $temp)
                                                            <option value="{{ $temp->id }}"
                                                                {{ request('template_id') == $temp->id ? 'selected' : '' }}>
                                                                {{ $temp->template_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="field">
                                                    <label class="lbl">Template Status</label>
                                                    <select name="status" id="filter_status">
                                                        <option value="">All Status</option>
                                                        <option value="active"
                                                            {{ request('status') == 'active' ? 'selected' : '' }}>Active
                                                        </option>
                                                        <option value="inactive"
                                                            {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                                            Inactive
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="compliance-filter-btn"
                                                style="display:flex;gap:10px; margin-top: 20px;">
                                                <button type="submit" class="btn btn-primary"
                                                    style="white-space: nowrap">Apply Filters</button>
                                                <a href="{{ route('superadmin.whatsapp-template-settings.index', ['type' => $type]) }}"
                                                    class="btn btn-outline" style="white-space: nowrap">Clear Filters</a>
                                                {{-- <a href="{{ route('superadmin.whatsapp-template-settings.index') }}" style="white-space: nowrap" class="btn btn-outline">Clear Filters</a> --}}
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="whatsaap-template-total-box">
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <h5 class="mb-2">Total Templates: <b>{{ $templateCount }}</b></h5>
                                    </div>
                                </div>
                                <div class="whatapp-template-table-box" style="margin-top: 20px;">
                                    <div class="tbl-wrap">
                                        <table class="compliance-table">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Template Code </th>
                                                    <th>Message Format</th>
                                                    <th>Phone No</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($records as $template)
                                                    <tr>
                                                        <td data-label="#">{{ $records->firstItem() + $loop->index }}</td>
                                                        <td data-label="Template Code">{{ $template->template_code }}
                                                            <br>
                                                            {{ $template->language_code }} ( {{ $template->type }} -
                                                            {{ $template->average_cost }} )
                                                        </td>
                                                        <td data-label="Message Format">
                                                            <div>
                                                                <b>{{ $template->template_name }}</b>
                                                                <br>
                                                                {{ $template->description }}
                                                            </div>
                                                        </td>
                                                        <td data-label="Phone No">
                                                            {{ $template->phone_no }}
                                                        </td>
                                                        <td data-label="Status">

                                                            <label class="switch">

                                                                <input type="checkbox"
                                                                    onchange="changeStatus({{ $template->id }}, this.checked)"
                                                                    {{ $template->status == 'active' ? 'checked' : '' }}>

                                                                <span class="slider slider-02 round"></span>

                                                            </label>

                                                        </td>
                                                        <td data-label="Actions">
                                                            <button class="btn btn-warning"
                                                                onclick="openEditModal({{ $template }})">
                                                                <i class="fas fa-edit"></i>edit</button>
                                                            {{-- <button class="btn btn-outline btn-xs" onclick="deleteTemplate({{ $template->id }})">
                                                                <i class="fas fa-trash"></i>delete</button> --}}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <div style="margin-top:18px;">
                                        {{ $records->withQueryString()->links() }}
                                    </div>
                                </div>
                            </div>


                            {{-- Add Template Modal --}}
                            <!-- IMPORT TEMPLATE MODAL -->
                            <div class="modal-overlay" id="importTemplateModal">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Import WhatsApp Templates</h5>
                                            <span class="modal-close"
                                                onclick="closeModal('importTemplateModal')">&times;</span>
                                        </div>
                                        <form action="{{ route('superadmin.whatsapp-template-settings.import') }}"
                                            method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="form-group form-group-02 mb-3">
                                                    <label class="lbl" for="target_tenant_id">Target Tenant ID</label>
                                                    <input type="number" name="target_tenant_id" id="target_tenant_id"
                                                        class="form-control" required
                                                        placeholder="Enter Target Tenant ID">
                                                </div>
                                                <div class="form-group form-group-02 mb-3">
                                                    <label class="lbl" for="excel_file">Excel/CSV File</label>
                                                    <input type="file" name="excel_file" id="excel_file"
                                                        class="form-control" required
                                                        accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                                                </div>
                                            </div>
                                            <div class="modal-footer"
                                                style="display:flex; justify-content:flex-end; gap:10px;">
                                                <button type="button" class="btn btn-outline"
                                                    onclick="closeModal('importTemplateModal')">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Import
                                                    Templates</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-overlay" id="addTemplateModal">
                                <div class="modal">

                                    <form method="POST" id="templateAddForm">
                                        @csrf
                                        <input type="hidden" name="type" id="template_type">
                                        <div class="modal-hdr">
                                            <h3>Add Template</h3>
                                            <span class="modal-close"
                                                onclick="closeModal('addTemplateModal')">&times;</span>
                                        </div>

                                        <div class="modal-body">

                                            <div class="form-grid">
                                                <div class="field">
                                                    <label class="lbl">Template Name</label>

                                                    <input type="text" name="template_name" id="template_name">
                                                </div>

                                                <div class="field">
                                                    <label class="lbl">Language Code</label>

                                                    <select name="language_code" id="language_code">
                                                        <option value="en">en (English)</option>
                                                        <option value="en_US">en_US (English US)</option>
                                                    </select>
                                                </div>
                                                <div class="field">
                                                    <label class="lbl">Type</label>
                                                    <select name="type_template">
                                                        <option value="utility">Utility</option>
                                                        <option value="marketing">Marketing</option>
                                                        <option value="authentication">Authentication</option>
                                                    </select>
                                                </div>

                                                <div class="field">
                                                    <label class="lbl">Average Cost</label>
                                                    <input type="number" step="0.01" min="0"
                                                        name="average_cost">
                                                </div>

                                                <div class="field span2">
                                                    <label class="lbl">Phone No</label>

                                                    <input type="tel" placeholder="Enter 10 digit mobile number"
                                                        required pattern="[6-9]{1}[0-9]{9}" inputmode="numeric"
                                                        maxlength="10" name="phone_no" id="phone_no">
                                                </div>
                                                <div class="field span2">
                                                    <label class="lbl">Discription</label>
                                                    <textarea name="description" id="description" rows="4"></textarea>
                                                </div>
                                            </div>

                                            <hr style="margin:20px 0;">

                                            <div class="field">
                                                <label class="lbl" style="margin-bottom: 5px;
">Parameters</label>
                                            </div>

                                            <div id="parameter_fields">

                                                <div class="parameter-row"
                                                    style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                                    <input type="text" name="parameter_name[]"
                                                        placeholder="Parameter Name" class="form-control"
                                                        style="width:50%;">

                                                    <input type="text" name="parameter_value[]"
                                                        placeholder="Parameter Value" class="form-control"
                                                        style="width:50%;">

                                                    <button type="button" class="btn btn-danger remove-parameter">
                                                        Remove
                                                    </button>

                                                </div>

                                            </div>

                                            <button class="btn btn-primary" id="add_more_parameter" type="button">
                                                Add More Parameters
                                            </button>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline"
                                                onclick="closeModal('addTemplateModal')">
                                                Cancel
                                            </button>

                                            <button type="button" onclick="submitTemplate()" class="btn btn-primary">
                                                Save Template
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>



                            {{-- Edit Template Modal --}}
                            <div class="modal-overlay" id="editTemplateModal">
                                <div class="modal">

                                    <form method="POST" id="templateUpdateForm">
                                        @csrf
                                        <input type="hidden" name="type" id="edit_template_type">
                                        <div class="modal-hdr">
                                            <h3>Edit Template</h3>
                                            <span class="modal-close"
                                                onclick="closeModal('editTemplateModal')">&times;</span>
                                        </div>

                                        <div class="modal-body">
                                            <div class="form-grid">
                                                <div class="field">
                                                    <label class="lbl">Template Name</label>
                                                    <input type="hidden" name="template_id" id="edit_template_id">
                                                    <input type="text" name="template_name" id="template_name">
                                                </div>

                                                <div class="field">
                                                    <label class="lbl">Language Code</label>

                                                    <select name="language_code" id="edit_language_code">
                                                        <option value="en">en (English)</option>
                                                        <option value="en_US">en_US (English US)</option>
                                                    </select>
                                                </div>

                                                <div class="field">
                                                    <label class="lbl">Type</label>
                                                    <select name="type_template" id="edit_type_template">
                                                        <option value="utility">Utility</option>
                                                        <option value="marketing">Marketing</option>
                                                        <option value="authentication">Authentication</option>
                                                    </select>
                                                </div>

                                                <div class="field">
                                                    <label class="lbl">Average Cost</label>
                                                    <input type="number" step="0.01" min="0"
                                                        name="average_cost" id="edit_average_cost">
                                                </div>
                                                <div class="field span2">
                                                    <label class="lbl">Phone No</label>

                                                    <input type="tel" placeholder="Enter 10 digit mobile number"
                                                        required pattern="[6-9]{1}[0-9]{9}" inputmode="numeric"
                                                        maxlength="10" name="phone_no" id="phone_no">
                                                </div>

                                                <div class="field span2">
                                                    <label class="lbl">Discription</label>

                                                    <textarea name="description" id="edit_description" rows="4"></textarea>
                                                </div>
                                            </div>

                                            <hr style="margin:20px 0;">

                                            <div class="field">
                                                <label class="lbl">Parameters</label>
                                            </div>

                                            <div id="edit_parameter_fields">

                                                <div class="parameter-row"
                                                    style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                                    <input type="text" name="parameter_name[]"
                                                        placeholder="Parameter Name" class="form-control"
                                                        style="width:50%;">

                                                    <input type="text" name="parameter_value[]"
                                                        placeholder="Parameter Value" class="form-control"
                                                        style="width:50%;">

                                                    <button type="button" class="btn btn-danger remove-parameter">
                                                        Remove
                                                    </button>

                                                </div>

                                            </div>

                                            <button class="btn btn-primary" id="edit_add_more_parameter" type="button">
                                                Add More Parameters
                                            </button>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline"
                                                onclick="closeModal('editTemplateModal')">
                                                Cancel
                                            </button>

                                            <button type="button" onclick="submitEditTemplate()"
                                                class="btn btn-primary">
                                                Update Template
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
        </div>

    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @push('scripts')
        <script>
            var SCREEN_TITLES = {
                staff: ['Staff', 'Staff Inquiries'],
                resturant: ['Restaurant', 'Restaurant Inquiries'],
                electronic: ['Electronic Shop', 'Electronic Shop Inquiries'],
                appointment: ['Appointment', 'Appointment Inquiries']
            };

            var currentType = "{{ $type }}";

            function showScreen(screenName) {

                window.location.href =
                    "{{ route('superadmin.whatsapp-template-settings.index') }}?type=" +
                    screenName;
            }

            document.addEventListener('DOMContentLoaded', function() {

                const form = document.getElementById('filterForm');

                let hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'type';
                hidden.value = "{{ $type }}";

                form.appendChild(hidden);
            });


            //THIS is staff template 

            document.addEventListener('click', function(e) {

                if (e.target.classList.contains('remove-parameter')) {
                    e.target.closest('.parameter-row').remove();
                }

            });

            //Add Template Function
            function addTemplate() {
                parameterCounter = 1;
                document.getElementById('template_type').value = currentType;
                console.log(currentType);
                // Show modal
                openModal('addTemplateModal');
            }


            function openModal(id) {

                document
                    .getElementById(id)
                    .classList
                    .add('active');
            }

            // CLOSE MODAL
            function closeModal(id) {

                document
                    .getElementById(id)
                    .classList
                    .remove('active');
            }

            // CLOSE ON OUTSIDE CLICK
            document.addEventListener('click', function(e) {

                if (e.target.classList.contains('modal-overlay')) {

                    e.target.classList.remove('active');
                }

            });

            // ESC KEY CLOSE
            document.addEventListener('keydown', function(e) {

                if (e.key === "Escape") {

                    document
                        .querySelectorAll('.modal-overlay.active')
                        .forEach(modal => {

                            modal.classList.remove('active');

                        });
                }

            });


            document.getElementById('phone_no').addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
            });


            $(document).ready(function() {

                // CSRF Token Setup
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // ADD MORE PARAMETERS
                $('#add_more_parameter').click(function() {

                    let html = `
                            <div class="parameter-row" style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                <input type="text" name="parameter_name[]" 
                                    placeholder="Parameter Name" 
                                    class="form-control" 
                                    style="width:50%;">

                                <input type="text" name="parameter_value[]" 
                                    placeholder="Parameter Value"
                                    class="form-control" 
                                    style="width:50%;">

                                <button type="button" class="btn btn-danger remove-parameter">
                                    Remove
                                </button>

                            </div>
                        `;

                    $('#parameter_fields').append(html);
                });

                // REMOVE PARAMETER
                $(document).on('click', '.remove-parameter', function() {
                    $(this).closest('.parameter-row').remove();
                });


                $('#edit_add_more_parameter').click(function() {

                    let html = `
                            <div class="parameter-row" style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                <input type="text" name="parameter_name[]" 
                                    placeholder="Parameter Name" 
                                    class="form-control" 
                                    style="width:50%;">

                                <input type="text" name="parameter_value[]" 
                                    placeholder="Parameter Value"
                                    class="form-control" 
                                    style="width:50%;">

                                <button type="button" class="btn btn-danger edit-remove-parameter">
                                    Remove
                                </button>

                            </div>
                        `;

                    $('#edit_parameter_fields').append(html);
                });

                // REMOVE PARAMETER
                $(document).on('click', '.edit-remove-parameter', function() {
                    $(this).closest('.parameter-row').remove();
                });


                // FORM SUBMIT AJAX


            });





            async function submitTemplate() {

                const form = document.getElementById('templateAddForm');

                const formData = new FormData(form);
                formData.set('type', currentType);
                console.log(currentType);

                const submitBtn = document.querySelector(
                    'button[onclick="submitTemplate()"]'
                );

                submitBtn.disabled = true;
                submitBtn.innerText = 'Saving...';

                try {

                    const response = await fetch(
                        "{{ route('admin.whatsapp-template-settings.store') }}", {
                            method: "POST",
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).getAttribute('content')
                            },
                            body: formData
                        }
                    );

                    const result = await response.json();

                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Save Template';

                    // VALIDATION ERROR
                    if (!response.ok) {

                        if (response.status === 422) {

                            let errorMsg = '';

                            Object.keys(result.errors).forEach(key => {
                                errorMsg += result.errors[key][0] + '\n';
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: errorMsg
                            });

                            return;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong'
                        });

                        return;
                    }

                    // SUCCESS
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: result.message || 'Template Saved Successfully',
                        confirmButtonColor: '#3085d6'
                    });

                    // RESET FORM
                    setTimeout(() => {
                        form.reset();
                    }, 3000);

                    // RESET PARAMETERS
                    document.getElementById('parameter_fields').innerHTML = `
                            <div class="parameter-row"
                                style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                <input type="text"
                                    name="parameter_name[]"
                                    placeholder="Parameter Name"
                                    class="form-control"
                                    style="width:50%;">

                                <input type="text"
                                    name="parameter_value[]"
                                    placeholder="Parameter Value"
                                    class="form-control"
                                    style="width:50%;">

                                <button type="button"
                                    class="btn btn-danger remove-parameter">
                                    Remove
                                </button>

                            </div>
                        `;

                    // CLOSE MODAL
                    closeModal('addTemplateModal');

                    // OPTIONAL RELOAD
                    location.reload();

                } catch (error) {

                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Save Template';

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message || 'Something went wrong'
                    });

                    console.error(error);
                }
            }

            //Edit Template Function
            function openEditModal(template) {
                // Populate template_name input
                document.getElementById('edit_template_type').value = currentType;
                $('#editTemplateModal input[name="template_name"]').val(template.template_name);
                $('#editTemplateModal input[name="template_id"]').val(template.id);

                // Clear other fields
                $('#edit_language_code').val(template.language_code).change();
                $('#editTemplateModal input[name="phone_no"]').val(template.phone_no);
                $('#editTemplateModal #edit_parameter_fields').empty();
                $('#edit_description').val(template.description);
                $('#edit_type_template').val(template.type);
                $('#edit_average_cost').val(template.average_cost);



                //Add data fields
                if (template.data) {
                    let data = typeof template.data === 'string' ? JSON.parse(template.data) : template.data;
                    if (Array.isArray(data)) {
                        data.forEach(function(item) {
                            $('#editTemplateModal #edit_parameter_fields').append(`
                                    <div class="parameter-row"
                                        style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                    <input type="text"
                                        name="parameter_name[]"
                                        placeholder="Parameter Name"
                                        class="form-control"
                                        style="width:50%;"
                                        value="${item.name}">
                            
                                    <input type="text"
                                        name="parameter_value[]"
                                        placeholder="Parameter Value"
                                        class="form-control"
                                        style="width:50%;"
                                        value="${item.value}">

                                    <button type="button"
                                        class="btn btn-danger remove-parameter">
                                        Remove
                                    </button>

                                </div>
                            `);
                        });
                    }
                }
                parameterCounter = 1;

                // Show modal
                openModal('editTemplateModal');
            }

            async function submitEditTemplate() {

                    const form = document.getElementById('templateUpdateForm');

                    const formData = new FormData(form);
                    formData.set('type', currentType);

                    const templateId = document.getElementById('edit_template_id').value;

                    formData.append('_method', 'PUT');

                    const submitBtn = document.querySelector(
                        'button[onclick="submitEditTemplate()"]'
                    );

                    submitBtn.disabled = true;
                    submitBtn.innerText = 'Updating...';

                    try {

                        const url = `{{ route('admin.whatsapp-template-settings.update', ':id') }}`
                            .replace(':id', templateId);

                        const response = await fetch(url, {

                            method: "POST",

                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).getAttribute('content'),

                                'Accept': 'application/json'
                            },

                            body: formData
                        });

                        const result = await response.json();

                        submitBtn.disabled = false;
                        submitBtn.innerText = 'Update Template';


                        if (response.ok) {

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: result.message || 'Template Updated Successfully'
                            });

                            closeModal('editTemplateModal');

                            setTimeout(() => {
                                location.reload();
                            }, 1500);

                        } else {

                            // Validation Errors
                            if (response.status === 422) {

                                let errorMsg = '';

                                Object.keys(result.errors).forEach(key => {
                                    errorMsg += result.errors[key][0] + '\n';
                                });

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    text: errorMsg
                                });

                            } else {

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: result.message || 'Something went wrong'
                                });
                            }
                        }


                        closeModal('editTemplateModal');

                        setTimeout(() => {
                            location.reload();
                        }, 3000);

                    } catch (error) {

                        submitBtn.disabled = false;
                        submitBtn.innerText = 'Update Template';

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: error.message
                        });

                        console.error(error);
                    }
                }

                async function changeStatus(id, checked, type) {

                    const status = checked ? 'active' : 'inactive';

                    try {
                        const url = `{{ route('superadmin.whatsapp-template-settings.status', ':id') }}`
                            .replace(':id', id);

                        const response = await fetch(url, {
                            method: "POST",

                            headers: {
                                'Content-Type': 'application/json',

                                'X-CSRF-TOKEN': document
                                    .querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content')
                            },

                            body: JSON.stringify({
                                status: status,
                                type: currentType
                            })
                        });

                        const result = await response.json();

                        if (!response.ok) {

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: result.message || 'Status update failed'
                            });

                            return;
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: result.message || 'Status updated successfully',
                            timer: 1200,
                            showConfirmButton: false
                        });

                    } catch (error) {

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: error.message
                        });

                        console.error(error);
                    }
                }

                async function deleteTemplate(id) {

                    const confirmDelete = await Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!'
                    });

                    if (!confirmDelete.isConfirmed) {
                        return;
                    }

                    try {

                        const url = `{{ route('admin.whatsapp-template-settings.destroy', ':id') }}`
                            .replace(':id', id);

                        const response = await fetch(url, {
                            method: 'DELETE',

                            headers: {
                                'X-CSRF-TOKEN': document
                                    .querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content'),

                                'Accept': 'application/json'
                            }
                        });

                        const result = await response.json();

                        if (!response.ok) {

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: result.message || 'Delete failed'
                            });

                            return;
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: result.message || 'Template deleted successfully',
                            timer: 1500,
                            showConfirmButton: false
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 1500);

                    } catch (error) {

                        console.error(error);

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong'
                        });
                    }
                }
        </script>
    @endpush
