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

        .billing-modal-box{
            background: transparent !important;
            box-shadow: none !important;
            max-width: inherit !important;
            max-height: inherit !important;
        }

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

        .tab-item-02{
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

        .modal-body-02 {
            padding: 14px;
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
 
        .form-check-input:focus{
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

        .tenant-box-staff-table{
            margin-top: 20px;
        }

        .search-info-box{
            display: flex;
            gap: 10px; 
            margin-bottom: 20px;
        }

        .search-filter-input-box{
            width: 100%;
           display: grid;
           grid-template-columns: repeat(3,1fr);
           gap: 10px;
        }

        .search-filter-input-box .input-field .form-control{
            font-size: 13px;
            padding: 9px 18px;
            box-shadow: none;
            border-radius: 8px;
        }

        .search-info-box #staffSearchForm{
            width: 100%;
        }

        .search-info-box input:focus {
          box-shadow: none !important;
        }

        .billing-modal-box .modal-hdr{
            border-radius: 7px 7px 0 0;
        }

      


        @media(max-width:1199px) {
            .dashboard-tabs {
                flex-wrap: wrap;
            }
        }

        @media(max-width:991px) {
            .phone-number-box {
                display: flex;
                flex-wrap: wrap;
            }
            .info-btn-box{
               display: flex;
               flex-wrap: wrap;
            }
            /* .billing-history-table-wrapper{
                width:100%;
                border:0;
            } */

            /* .billing-history-table-wrapper thead{
                display:none;
            } */

            /* .billing-history-table-wrapper,
            .billing-history-table-wrapper tbody,
            .billing-history-table-wrapper tr,
            .billing-history-table-wrapper td{
                display:block;
                width:100%;
            } */
            /* 
                        .billing-history-table-wrapper tr{
                            background:#fff;
                            border:1px solid #ddd;
                            border-radius:10px;
                            margin-bottom:15px;
                            padding:10px;
                            box-shadow:0 2px 8px rgba(0,0,0,.08);
                        } */
            /* 
            .billing-history-table-wrapper td{
                border:none;
                border-bottom:1px solid #eee;
                padding:10px 10px 10px 45%;
                position:relative;
                text-align:right;
                min-height:45px;
                word-break:break-word;
            } */

            /* .billing-history-table-wrapper td:last-child{
                border-bottom:none;
            } */

            /* .billing-history-table-wrapper td::before{
                content:attr(data-label);
                position:absolute;
                left:12px;
                top:10px;
                width:40%;
                text-align:left;
                font-weight:600;
                color:#444;
            } */

            /* .billing-history-table-wrapper td:last-child{
                padding-left:10px;
                text-align:center;
                justify-content: end;
                display: flex;
            } */

            /* .billing-history-table-wrapper td:last-child::before{
                display:none;
            } */

            /* .billing-history-table-wrapper td:last-child .btn{
                width:100%;
            } */


            /*==============================
                   Billing History Responsive Card
            ===============================*/
            @media (max-width:991px){

                .billing-history-table-box{
                    overflow: visible !important;
                }

                .billing-history-table-wrapper{
                    width:100% !important;
                    min-width:100% !important;
                    border:0 !important;
                }

                .billing-history-table-wrapper thead{
                    display:none;
                }

                .billing-history-table-wrapper,
                .billing-history-table-wrapper tbody,
                .billing-history-table-wrapper tr,
                .billing-history-table-wrapper td{
                    display:block;
                    width:100%;
                }

                .billing-history-table-wrapper tr{
                    background:#fff;
                    border:1px solid #e5e7eb;
                    border-radius:14px;
                    margin-bottom:18px;
                    padding:14px;
                    box-shadow:0 3px 10px rgba(0,0,0,.06);
                }

                .billing-history-table-wrapper td{
                    display:flex;
                    flex-direction: column;
                    align-items:flex-start;
                    gap:5px;
                    padding:10px 0;
                    border:none !important;
                    border-bottom:1px dashed #ececec !important;
                    text-align:left !important;
                }

                .billing-history-table-wrapper td:last-child{
                    border-bottom:none !important;
                    padding-bottom:0;
                }

                .billing-history-table-wrapper td::before{
                        content: attr(data-label);
                        min-width: 120px;
                        width: 120px;
                        font-weight: 600;
                        color: #000;
                        font-size: 14px;
                        flex-shrink: 0;
                }

                .billing-history-table-wrapper td>*{
                    flex:1;
                    text-align:left !important;
                }

                .billing-history-table-wrapper .badge{
                    margin:4px 4px 0 0;
                }

                .billing-history-table-wrapper .btn{
                    width:auto;
                    white-space:normal;
                }

                .billing-history-table-wrapper del{
                    color:#999;
                }

                .billing-history-table-wrapper strong{
                    display:block;
                    margin-top:4px;
                    color:#111827;
                }
            }

            .info-box{
                text-align: start;
            }
            .dashboard-tabs-inner {
                overflow: hidden;
                flex-wrap: wrap;
            }

            .card-02{
                background: transparent;
                box-shadow: none;
                border: none;
            }

        .tenant-box-staff-table{
            overflow: visible !important;
        }

        .tenant-box-staff-table-wrapper{
            min-width:100% !important;
            border:0;
        }

        .tenant-box-staff-table-wrapper thead{
            display:none;
        }

        .tenant-box-staff-table-wrapper,
        .tenant-box-staff-table-wrapper tbody,
        .tenant-box-staff-table-wrapper tr,
        .tenant-box-staff-table-wrapper td{
            display:block;
            width:100%;
        }

        .tenant-box-staff-table-wrapper tr{
            background:#fff;
            border:1px solid #e7e7e7;
            border-radius:14px;
            margin-bottom:18px;
            padding:14px;
            box-shadow:0 2px 10px rgba(0,0,0,.05);
        }

        .tenant-box-staff-table-wrapper td{
            display:flex;
            align-items:flex-start;
            flex-direction: column;
            justify-content:flex-start;
            gap:12px;
            padding:10px 0;
            border:none;
            border-bottom:1px dashed #ececec;
            text-align:left !important;
        }

        .tenant-box-staff-table-wrapper td:last-child{
            border-bottom:0;
            padding-bottom:0;
        }

        .tenant-box-staff-table-wrapper td::before{
            content:attr(data-label);
            font-weight:700;
            color:#222;
            font-size: 16px;
            text-align:left;
        }

        .tenant-box-staff-table-wrapper td>*{
            flex:1;
            text-align:left !important;
        }

        /* content */
        .info-box,
        .contact-info,
        .app-detail-box,
        .phone-number-box,
        .pos-status-modal-box,
        .tab-item{
            text-align:left !important;
            align-items:flex-start !important;
            justify-content:flex-start !important;
        }

        .contact-info{
            display:flex;
            flex-direction:column;
        }

        .tab-item{
            display:flex;
            flex-wrap:wrap;
            gap:8px;
        }

        .tab-item .btn,
        .contact-info .btn{
            width:auto;
        }

        .badge{
            margin:4px 4px 4px 0 !important;
        }

        .form-check{
            display:flex;
            align-items:center;
            gap:10px;
            margin:0;
            padding-left: 0;
        }

        .form-check-input{
            margin-left:0 !important;
        }

        .form-check-label{
            margin:0;
        }

        }

         @media(max-width:768px){
            .billing-search-box{
                max-width:100%;
                width:100%;
            }
        }


        @media(max-width:767px){
            .search-info-box{
                flex-direction: column;
                justify-content: end;
                align-items: flex-end;
            }
        }

        @media(max-width:575px){
            .search-filter-input-box {
                grid-template-columns: repeat(1, 1fr);
            }
        }

        .tab-item {
            flex-wrap: wrap;
            justify-content: end;
        }

        .billing-top-bar{
            display:flex;
            justify-content:start;
            align-items:center;
            gap:15px;
            margin-bottom:20px;
        }

        .billing-search-box{
            display:flex;
            flex:1;
            max-width:520px;
        }

        .billing-search-box input{
            border-radius:8px 0 0 8px;
            border:1px solid #ddd;
            border-right:0;
            height:42px;
            box-shadow: none !important;
        }

        .billing-search-box .search-btn{
            width:55px;
            border:1px solid #ddd;
            border-left:0;
            background:#fff;
            border-radius:0 8px 8px 0;
        }

        .billing-table{
            min-width:1150px;
        }

        .billing-table thead th{
            background:#000 !important;
            color:#ffc107 !important;
            font-size:13px;
            font-weight:700;
            text-transform:uppercase;
            border:none;
            white-space:nowrap;
        }

        .billing-table tbody td{
            vertical-align:middle;
            white-space:nowrap;
        }

        .billing-table tbody tr:hover{
            background:#fafafa;
        }

        .billing-pagination-wrapper{
            margin-top:20px;
            display:flex;
            justify-content:flex-end;
            align-items:center;
        }

        #billingHistoryPagination .page-link{
            color:#666;
            border-radius:6px;
            margin:0 3px;
            border:1px solid #ddd;
        }

        #billingHistoryPagination .page-item.active .page-link{
            background:#ffc107;
            border-color:#ffc107;
            color:#000;
            font-weight:700;
        }

        #billingHistoryPagination .page-link:hover{
            background:#ffc107;
            color:#000;
        }

    </style>


    <div class="dashboard-wrap">
        <div class="dashboard-tabs">
            <div class="dashboard-tabs-inner">
             

                <div class="tab-item {{ $activeTab == 'staff' ? 'active' : '' }}"
                    onclick="showScreen('staff')">
                    📊 Staff
                </div>

                <div class="tab-item {{ $activeTab == 'electronic' ? 'active' : '' }}"
                    onclick="showScreen('electronic')">
                    ⏳ Electronic Shop
                </div>

                <div class="tab-item {{ $activeTab == 'restaurant' ? 'active' : '' }}"
                    onclick="showScreen('restaurant')">
                    💰 Restaurant
                </div>

                <div class="tab-item {{ $activeTab == 'appointment' ? 'active' : '' }}"
                    onclick="showScreen('appointment')">
                    📋 Appointment
                </div>

                <div class="tab-item {{ $activeTab == 'quiz' ? 'active' : '' }}"
                    onclick="showScreen('quiz')">
                    📋 Quiz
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

                                    <input type="text" name="staff_search" class="form-control" value="{{ request('staff_search') }}" placeholder="Search " oninput="clearTimeout(window.staffSearchTimer);
                                            window.staffSearchTimer=setTimeout(() => {
                                            document.getElementById('staffSearchForm').submit();
                                        }, 500);"
                                    >
                                </form>
                            </div>

                            <div class="input-field">
                                <select
                                    class="form-control"
                                    id="staff_plan_filter"
                                    name="staff_plan_filter">

                                    <option value="">All Plans</option>
                                    
                                    @foreach($plans as $plan)
                                            <option value="{{ $plan->id }}"
                                                {{ request('staff_plan_filter') == $plan->id ? 'selected' : '' }}>
                                                {{ $plan->plan_name }}
                                            </option>
                                    @endforeach

                                    <option value="month_expire"
                                        {{ request('staff_plan_filter') == 'month_expire' ? 'selected' : '' }}>
                                        This Month Expiring
                                    </option>

                                </select>
                            </div>

                            <div class="input-field">
                                <select
                                    class="form-control"
                                    id="staff_status_filter"
                                    name="staff_status_filter">

                                    <option value="">All Status</option>
                                        <option value="store_active"
                                            {{ request('staff_status_filter') == 'store_active' ? 'selected' : '' }}>
                                            Store  Active
                                        </option>

                                        <option value="store_inactive"
                                            {{ request('staff_status_filter') == 'store_inactive' ? 'selected' : '' }}>
                                            Store Inactive
                                        </option>
                                    
                                        <option value="payment_active"
                                            {{ request('staff_status_filter') == 'payment_active' ? 'selected' : '' }}>
                                            Payment  Active
                                        </option>

                                        <option value="payment_inactive"
                                            {{ request('staff_status_filter') == 'payment_inactive' ? 'selected' : '' }}>
                                            Payment Inactive
                                        </option>
                                </select>
                            </div>
                        </div>

                        <div class="search-filter-btn">
                            <a href="{{ route('superadmin.tenant.index', ['tab' => 'staff']) }}"
                            class="btn btn-primary" style="white-space:nowrap;">
                                Reset Filter
                            </a>
                        </div>
                    </div>
                  
                                    
                    <div class="tbl-wrap">
                        Staff List
                        <div class="tenant-box-staff-table">
                            <table class="performance-table tenant-box-staff-table-wrapper" style="min-width: 1400px;">
                                <thead>
                                    <tr>
                                        <th>Info</th>
                                        <th>Contact Number</th>
                                        <th>App Detail</th>
                                        <th>Payment Option</th>
                                        <th>Store Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tenant as $row)
                                        <tr>
                                            <td data-label="Info">
                                                <div style="line-break: anywhere;">
                                                    <strong>
                                                        <span>{{ $row->users->name ?? '—' }}</span>
                                                        <br></strong>
                                                    <span style="display:inline-flex; margin-bottom: 5px;">{{ $row->users->email  ?? '—'  }}</span>
                                               
                                                    {{-- ***********plan purchase start********* --}}
                                                    {{-- @if($row->id!=1) --}}
                                                      @if($row)
                                                        @php
                                                            $billing = $row->latestBilling;
                                                        @endphp
                                                        @php
                                                            $isExpired = optional($row->tenant)->id ||
                                                                        ($billing && now()->greaterThan($billing->plan_end_date));
                                                        @endphp
                                                        <br>
                                                        @if ($billing && now()->lessThanOrEqualTo($billing->plan_end_date))
                                                            <p class="badge text-bg-primary rounded-pill mb-1 mt-1">
                                                                Plan: {{ $billing->plan_name }}
                                                            </p>
                                                            <p class="mb-0">
                                                                {{ \Carbon\Carbon::parse($billing->plan_start_date)->format('d/m/Y') }}
                                                                To
                                                                {{ \Carbon\Carbon::parse($billing->plan_end_date)->format('d/m/Y') }}
                                                            </p>
                                                            
                                                        @else
                                                        
                                                            {{-- ***********modal open *********** --}}



                                                            <button type="button" 
                                                                    class="badge {{ $isExpired ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-all-tenant-btn" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#renewPlanModalAllTenant"
                                                                    data-type-tenant="staff"
                                                                    data-tenant-id="{{ $row->id }}"
                                                                    data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                                    data-shop-name="{{ $row->name }}"
                                                                    data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone  }}"
                                                                    data-billing-id="{{ optional($billing)->id }}">
                                                                {{ $isExpired ? 'Plan Expired' : 'No Active Plan' }}
                                                            </button>

                                                            {{-- ***********modal open *********** --}}



                                                        @endif
                                                    @endif    
                                                    {{-- ***********plan purchase end*********** --}}


                                                    {{-- Billing History  --}}

                                                    <a href="javascript:void(0)"class="badge-blue badge billing-history-btn" data-id="{{ $row->id }}"data-type="staff"> Billing History</a>
                                                </div>
                                            </td>

                                            {{-- <td>{{ $row->sub_domain ?? '—' }}</td> --}}

                                            <td data-label="Contact Number">
                                                <div class="phone-number-box">
                                                {{ $row->phone ?? '—' }}
                                                <br>
                                                <a class="badge-blue badge" style="margin-top: 10px;"
                                                    href="{{ route('superadmin.tenant.setting', ['type' => 'staff', 'id' => $row->id]) }}">
                                                     Setting
                                                </a>

                                                {{-- <a class="badge-blue badge badge btn-outline-info mt-2" style="margin-top: 10px;"
                                                    href="{{ route('superadmin.marketing-template.index', ['type' => 'staff', 'id' => $row->id]) }}">
                                                    Marketing Template
                                                </a> --}}
                                                <a class="badge-blue badge btn-outline-info mt-2"
                                                href="{{ route('superadmin.marketing-template.index', ['module' => 'staff', 'id' => $row->id,'return' => url()->full()]) }}">
                                                    Marketing Template
                                                </a>
                                                
                                                <div>
                                                    <a href="{{ route('superadmin.panel.login-as-tenant', [
                                                        'tenantId' => $row->id,
                                                        'type' => 'staff'
                                                        ]) }}" 
                                                        class="btn badge-green badge btn-outline-info mt-2"
                                                        target="_blank">
                                                        <em class="icon ni ni-signin"></em> Login
                                                    </a>
                                                    </div>
                                                </div>
                                            </td>

                                            <td data-label="App Detail">
                                                <div class="app-detail-box" style="line-break: anywhere;">
                                                    <span>Business Name :
                                                        {{ $row->inquiries->business_name ?? '—' }}</span></br>
                                                    <span>Business Type :
                                                        {{ $row->inquiries->business_type ?? '—' }}</span></br>
                                                    <span>Tenant ID : {{ $row->inquiries->tenant_id ?? '—' }}</span></br>
                                                    <span>Contact Phone : {{ $row->inquiries->phone ?? '—' }}</span></br>
                                                    <span>Contact Email : {{ $row->inquiries->email ?? '—' }}</span></br>
                                                    <span>Sub Domain : {{ $row->sub_domain ?? '—' }}</span></br>
                                                    <span>Domain : {{ $row->domain ?? '—' }}</span></br>
                                                    {{-- <span>Theme : {{ $row->theme ?? '—' }}</span></br> --}}
                                                </div>
                                            </td>

                                            <td data-label="Payment Option">
                                            @if ($row->id)

                                            <div class="form-check form-switch">

                                                <input
                                                    class="form-check-input payment-toggle"
                                                    type="checkbox"
                                                    {{ $row->payment_option == 'active' ? 'checked' : '' }}

                                                    data-url="{{ route('superadmin.tenant.payment_option.update',[
                                                        'type'=>'staff',
                                                        'id'=>$row->id
                                                    ]) }}"

                                                    data-status="{{ $row->payment_option == 'active' ? 'inactive' : 'active' }}"
                                                >

                                                <label class="form-check-label {{ $row->payment_option == 'active' ? 'text-success' : 'text-danger' }}">
                                                    {{ $row->payment_option == 'active' ? 'Active' : 'Inactive' }}
                                                </label>

                                            </div>

                                            @endif
                                            </td>

                                            <td data-label="Store Status">

                                            <div class="form-check form-switch">

                                                <input
                                                    class="form-check-input store-toggle"
                                                    type="checkbox"
                                                    {{ $row->store_status == 'active' ? 'checked' : '' }}

                                                    data-url="{{ route('superadmin.tenant.store_status.update',[
                                                        'type'=>'staff',
                                                        'id'=>$row->id
                                                    ]) }}"

                                                    data-status="{{ $row->store_status == 'active' ? 'inactive' : 'active' }}"
                                                >

                                                <label class="form-check-label {{ $row->store_status == 'active' ? 'text-success' : 'text-danger' }}">
                                                    {{ $row->store_status == 'active' ? 'Active' : 'Inactive' }}
                                                </label>

                                            </div>

                                            </td>

                                            <td data-label="Actions">
                                                <div class="tab-item tab-item-02">
                                                  <a  class="btn btn-sm btn-primary" href="{{ route('superadmin.tenant.show', [
                                                        'type' => 'staff',
                                                          'id' => $row->id,
                                                            'staff_page' => request('staff_page', 1),
                                                    ]) }}">
                                                        View
                                                    </a>

                                                    <a  class="btn btn-sm btn-primary"
                                                        href="{{ route('superadmin.tenant.edit', ['type' => 'staff', 'id' => $row->id ,'staff_page' => request('staff_page', 1),]) }}">
                                                        Edit
                                                    </a>

                                                    {{-- <form method="POST"  class="btn btn-sm btn-primary"
                                                        action="{{ route('superadmin.tenant.destroy', ['type' =>  'staff','id' => $row->id ]) }}"
                                                        onsubmit="return confirm('Are you sure?')">
                                                        @csrf
                                                        @method('DELETE') --}}
                                                       <form method="POST"
                                                            class="btn btn-sm btn-primary delete-form"
                                                            action="{{ route('superadmin.tenant.destroy', ['type' => 'staff','id' => $row->id ]) }}">
                                                             @csrf
                                                              @method('DELETE')

                                                            <input type="hidden" name="current_page" value="{{ request('staff_page', 1) }}">
                                                            <button type="submit"
                                                                class="dropdown-item text-white">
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
                        
                     {{ $tenant->appends(['tab' => 'staff','staff_search' => request('staff_search'), 'staff_plan_filter' => request('staff_plan_filter'),
                            'staff_status_filter' => request('staff_status_filter')])->links() }} 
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

                                    <input type="text"
                                        name="electronic_search"
                                        class="form-control"
                                        value="{{ request('electronic_search') }}"
                                        placeholder="Search"
                                        oninput="clearTimeout(window.electronicTimer);
                                                    window.electronicTimer=setTimeout(() => {
                                                        document.getElementById('electronicSearchForm').submit();
                                                    }, 500);">
                                </form>
                            </div>

                            <div class="input-field">
                                <select
                                    class="form-control"
                                    id="electronic_plan_filter"
                                    name="electronic_plan_filter">

                                    <option value="">All Plans</option>
                                            @foreach($ecomPlans as $plan)
                                                <option value="{{ $plan->id }}"
                                                    {{ request('electronic_plan_filter') == $plan->id ? 'selected' : '' }}>
                                                    {{ $plan->plan_name }}
                                                </option>
                                            @endforeach
                                        <option value="month_expire"
                                                {{ request('electronic_plan_filter') == 'month_expire' ? 'selected' : '' }}>
                                                This Month Expiring
                                        </option>

                                </select>
                            </div>

                            <div class="input-field">
                                <select
                                    class="form-control"
                                    id="electronic_status_filter"
                                    name="electronic_status_filter">

                                    <option value="">All Status</option>

                                        <option value="store_active"
                                            {{ request('electronic_status_filter') == 'store_active' ? 'selected' : '' }}>
                                        Store  Active
                                        </option>

                                        <option value="store_inactive"
                                            {{ request('electronic_status_filter') == 'store_inactive' ? 'selected' : '' }}>
                                        Store   Inactive
                                        </option>
                                
                                        <option value="payment_active"
                                            {{ request('electronic_status_filter') == 'payment_active' ? 'selected' : '' }}>
                                        Payment  Active
                                        </option>

                                        <option value="payment_inactive"
                                            {{ request('electronic_status_filter') == 'payment_inactive' ? 'selected' : '' }}>
                                        Payment   Inactive
                                        </option>
                                </select>
                            </div>
                        </div>

                        <div class="search-filter-btn">
                            <a href="{{ route('superadmin.tenant.index', ['tab' => 'electronic']) }}"
                             class="btn btn-primary" style="white-space:nowrap;">
                                Reset Filter
                              </a>
                        </div>
                     </div>
              
        
                    <div class="tbl-wrap">
                        Electronic Shop List
                        <div class="tenant-box-staff-table">
                        <table class="tenant-box-staff-table-wrapper" style="min-width:1400px;">
                            <thead>
                                <tr>
                                    <th>Info</th>
                                    <th>Contact Number</th>
                                    <th>App Detail</th>
                                    <th>Payment Option</th>
                                    <th>Store Status</th>
                                    <th>POS Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($electronicTenants  as $row)

                                    <tr>
                                        <td data-label="Info">
                                            <div class="info-box" style="line-break: anywhere;">
                                            <strong>{{ $row->user->name ?? '—' }}</strong><br>
                                            {{ $row->user->email ?? '-' }}
                                            @php
                                                $billing = $row->latestBilling;
                                            @endphp
                                            @php
                                                $isExpired = optional($row->tenant)->id ||
                                                            ($billing && now()->greaterThan($billing->plan_end_date));
                                            @endphp
                                           <br>
                                           
                                                @if ($billing && now()->lessThanOrEqualTo($billing->plan_end_date))
                                                    <p class="badge text-bg-primary rounded-pill mb-1 mt-1">
                                                        Plan: {{ $billing->plan_name }}
                                                    </p>
                                                    <p class="mb-0">
                                                        {{ \Carbon\Carbon::parse($billing->plan_start_date)->format('d/m/Y') }}
                                                        To
                                                        {{ \Carbon\Carbon::parse($billing->plan_end_date)->format('d/m/Y') }}
                                                    </p>
                                                    
                                                @else
                                            
                                                {{-- ***********modal open *********** --}}


                                                {{-- <button type="button"
                                                        class="badge {{ $isExpired ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-electronic-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#renewPlanModalElectronic"
                                                        data-tenant-id="{{ $row->id }}"
                                                        data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                        data-shop-name="{{ $row->name }}"
                                                        data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone }}"
                                                        data-billing-id="{{ optional($billing)->id }}">
                                                    {{ $isExpired ? 'Plan Expired' : 'No Active Plan' }}
                                                </button> --}}

                                                 <button type="button" 
                                                        class="badge {{ $isExpired ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-all-tenant-btn" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#renewPlanModalAllTenant"
                                                        data-type-tenant="electronic"
                                                        data-tenant-id="{{ $row->id }}"
                                                        data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                        data-shop-name="{{ $row->name }}"
                                                        data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone  }}"
                                                        data-billing-id="{{ optional($billing)->id }}">
                                                    {{ $isExpired ? 'Plan Expired' : 'No Active Plan' }}
                                                </button>

                                                {{-- ***********modal open *********** --}}



                                            @endif
                                        <div class="info-btn-box">
                                            @if ($row->remaining_email > 0)
                                                <span class="badge bg-warning text-dark" style="margin: 5px 0px;">
                                                    Email: {{ $row->remaining_email }}
                                                </span>
                                            @endif

                                          <br>

                                            @if ($row->remaining_sms > 0)
                                                <span class="badge bg-info text-dark" style="margin: 5px 0px;">
                                                    SMS: {{ $row->remaining_sms }}
                                                </span>
                                            @endif

                                            @if ($row->remaining_whatsapp > 0)
                                                <span class="badge bg-success" style="margin: 5px 0px;">
                                                    WhatsApp: {{ $row->remaining_whatsapp }}
                                                </span>
                                            @endif

                                             <a href="javascript:void(0)"
                                                class="badge-blue badge billing-history-btn"
                                                data-id="{{ $row->id }}"
                                                data-type="electronic">
                                                    Billing History
                                                </a>
                                            </div>

                                           </div>
                                        </td>

                                        <td data-label="Contact Number">
                                            <div class="contact-info">
                                                <div>
                                                      {{ $row->user->mobile_number ?? '-' }}
                                                    <br>
                                                </div>
                                                <div class="phone-number-box">
                                                    <a href="{{ route('superadmin.tenant.setting', [
                                                    'type' => 'electronic',
                                                    'id' => $row->id,
                                                    ]) }}"
                                                        class="btn badge-blue badge btn-outline-info mt-2">
                                                        <em class="icon ni ni-mail"></em> Setting
                                                    </a>
                                              
                                                <div>
                                                    <a href="{{ route('superadmin.panel.login-as-tenant', [
                                                        'tenantId' => $row->id,
                                                        'type' => 'electronic'
                                                        ]) }}" 
                                                        class="btn badge-green badge btn-outline-info mt-2"
                                                        target="_blank">
                                                        <em class="icon ni ni-signin"></em> Login
                                                    </a>
                                                </div>
                                                <div>
                                                    <a href="{{ route('superadmin.panel.login-as-tenant', [
                                                        'tenantId' => $row->id,
                                                        'type' => 'retailersadmin'
                                                        ]) }}" 
                                                        class="btn badge-red badge btn-outline-info mt-2"
                                                        target="_blank">
                                                        <em class="icon ni ni-signin"></em>Pos Login
                                                    </a>
                                                </div>
                                                <div>
                                                    {{-- <a class="badge-blue badge btn-outline-info mt-2" style="margin-top: 10px;"
                                                        href="{{ route('superadmin.marketing-template.index', ['type' => 'electronic', 'id' => $row->id]) }}">
                                                        Marketing Template
                                                    </a> --}}
                                                    <a class="badge-blue badge btn-outline-info mt-2"
                                                    href="{{ route('superadmin.marketing-template.index', ['module' => 'electronic', 'id' => $row->id,'return' => url()->full(),]) }}">
                                                        Marketing Template
                                                    </a>
                                                </div>
                                              </div>
                                                </div>
                                        </td>

                                        <td data-label="App Detail">
                                           <div class="app-detail-box" style="line-break: anywhere;">
                                            <span>Store Name : {{ $row->name ?? '—' }}</span><br>
                                            <span>Tenant ID : {{ $row->id ?? '—' }}</span><br>
                                            <span>Contact Phone : {{ $row->phone ?? '—' }}</span><br>
                                            <span>Contact Email : {{ $row->email ?? '—' }}</span><br>
                                            <span>Sub Domain : {{ $row->sub_domain ?? '—' }}</span><br>
                                            <span>Domain : {{ $row->domain ?? '—' }}</span><br>
                                            <span>Theme : {{ $row->theme ?? '—' }}</span><br>
                                            </div>
                                        </td>

                                        

                                        <td data-label="Payment Option">
                                            @if ($row->id)

                                            <div class="form-check form-switch">

                                                <input
                                                    class="form-check-input payment-toggle"
                                                    type="checkbox"
                                                    {{ $row->payment_option == 'active' ? 'checked' : '' }}

                                                    data-url="{{ route('superadmin.tenant.payment_option.update',[
                                                        'type'=>'electronic',
                                                        'id'=>$row->id
                                                    ]) }}"

                                                    data-status="{{ $row->payment_option == 'active' ? 'inactive' : 'active' }}"
                                                >

                                                <label class="form-check-label {{ $row->payment_option == 'active' ? 'text-success' : 'text-danger' }}">
                                                    {{ $row->payment_option == 'active' ? 'Active' : 'Inactive' }}
                                                </label>

                                            </div>

                                            @endif
                                        </td>

                                        <td data-label="Store Status">

                                        <div class="form-check form-switch">

                                            <input
                                                class="form-check-input store-toggle"
                                                type="checkbox"
                                                {{ $row->store_status == 'active' ? 'checked' : '' }}

                                                data-url="{{ route('superadmin.tenant.store_status.update',[
                                                    'type'=>'electronic',
                                                    'id'=>$row->id
                                                ]) }}"

                                                data-status="{{ $row->store_status == 'active' ? 'inactive' : 'active' }}"
                                            >

                                            <label class="form-check-label {{ $row->store_status == 'active' ? 'text-success' : 'text-danger' }}">
                                                {{ $row->store_status == 'active' ? 'Active' : 'Inactive' }}
                                            </label>

                                        </div>

                                        </td>

                                        <td data-label="POS Status">
                                            <div class="pos-status-modal-box">
                                                <div class="form-check form-switch">

                                                    <input
                                                        class="form-check-input pos-toggle"
                                                        type="checkbox"
                                                        {{ $row->pos_status == 'active' ? 'checked' : '' }}

                                                        data-url="{{ route('superadmin.tenant.pos_status.update',[
                                                            'type'=>'electronic',
                                                            'id'=>$row->id
                                                        ]) }}"

                                                        data-status="{{ $row->pos_status == 'active' ? 'inactive' : 'active' }}"
                                                    >

                                                    <label class="form-check-label {{ $row->pos_status == 'active' ? 'text-success' : 'text-danger' }}">
                                                        {{ $row->pos_status == 'active' ? 'Active' : 'Inactive' }}
                                                    </label>

                                                </div>

                                                {{-- ***********modal open *********** --}}
                                                <div>
                                                    @php
                                                    $isExpiredPos='';
                                                    @endphp
                                                    <button type="button" 
                                                            class="badge {{ $isExpiredPos ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-all-tenant-btn" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#posRenewPlanModalAllTenantPos"
                                                            data-type-tenant-pos="electronic-pos"
                                                            data-tenant-id="{{ $row->id }}"
                                                            data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                            data-shop-name="{{ $row->name }}"
                                                            data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone }}"
                                                            data-billing-id="{{ optional($billing)->id }}">
                                                        {{ $isExpiredPos ? 'Pos Plan Expired' : 'Pos Plan' }}
                                                    </button>
                                                </div>
                                                {{-- ***********modal open *********** --}}
                                            </div>
                                        </td>
                                       

                                        <td data-label="Actions">
                                            <div class="tab-item tab-item-02">
                                            <a  class="btn btn-sm btn-primary" href="{{ route('superadmin.tenant.show', [
                                                    'type' => 'electronic',
                                                       'id' => $row->id,
                                                        'electronic_page' => request('electronic_page', 1),
                                                ]) }}">
                                                    View
                                                </a>

                                            <a class="btn btn-sm btn-primary"
                                                href="{{ route('superadmin.tenant.edit', [
                                                    'type' => 'electronic',
                                                    'id' => $row->id,
                                                    'electronic_page' => request('electronic_page', 1),
                                                ]) }}">
                                                Edit
                                            </a>

                                             {{-- <form method="POST"   class="btn btn-sm btn-primary"
                                                action="{{ route('superadmin.tenant.destroy', ['type' => 'electronic','id' => $row->id ]) }}"
                                                 onsubmit="return confirm('Are you sure?')">
                                                 @csrf
                                                 @method('DELETE') --}}

                                                 
                                            <form method="POST"
                                                        class="btn btn-sm btn-primary delete-form"
                                                        action="{{ route('superadmin.tenant.destroy', ['type' => 'electronic','id' => $row->id ]) }}">
                                                 @csrf
                                                 @method('DELETE')


                                                  <input type="hidden" name="current_page" value="{{ request('electronic_page', 1) }}">
                                                    <button type="submit"
                                                        class="dropdown-item text-white">
                                                        Delete
                                                    </button>
                                                </form>
                                                </div>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="text-center">
                                            No Electronic Tenant Found
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>
                     </div>
                    </div>

                    <div style="margin-top:18px;">
                        
                        {{ $electronicTenants->appends(['tab' => 'electronic','electronic_search' => request('electronic_search'), 'electronic_plan_filter' => request('electronic_plan_filter'),
                          'electronic_status_filter' => request('electronic_status_filter')])->links() }} 
                        {{-- {{ $electronicTenants->appends(request()->query())->links() }} --}}
                    </div>
                </div>
            </div>
        </div>

     
        <div id="screen-restaurant" class="screen {{ $activeTab == 'restaurant' ? 'active' : '' }}">
            <div class="card card-02">
                <div class="card-body">
                     <div class="search-info-box">
                        <div class="search-filter-input-box">
                            <div class="input-field">
                                <form method="GET" id="restaurantSearchForm">
                                    <input type="hidden" name="tab" value="restaurant">

                                    <input type="text"
                                        name="restaurant_search"
                                        class="form-control"
                                        value="{{ request('restaurant_search') }}"
                                        placeholder="Search "
                                        oninput="clearTimeout(window.restaurantTimer);
                                                    window.restaurantTimer=setTimeout(() => {
                                                        document.getElementById('restaurantSearchForm').submit();
                                                    }, 500);">
                                </form>
                           </div>

                   
                            <div class="input-field">
                                <select class="form-control"
                                    id="restaurant_plan_filter"
                                    name="restaurant_plan_filter">

                                <option value="">All Plans</option>

                                    @foreach($restaurantPlans as $plan)
                                        <option value="{{ $plan->id }}"
                                            {{ request('restaurant_plan_filter') == $plan->id ? 'selected' : '' }}>
                                            {{ $plan->plan_name }}
                                        </option>
                                    @endforeach

                                    <option value="month_expire"
                                        {{ request('restaurant_plan_filter') == 'month_expire' ? 'selected' : '' }}>
                                        This Month Expiring
                                    </option>

                                </select>
                            </div>

                            <div class="input-field">
                                <select class="form-control"
                                    id="restaurant_status_filter"
                                    name="restaurant_status_filter">

                                    <option value="">All Status</option>
                                        <option value="store_active"
                                            {{ request('restaurant_status_filter') == 'store_active' ? 'selected' : '' }}>
                                        Store  Active
                                        </option>

                                        <option value="store_inactive"
                                            {{ request('restaurant_status_filter') == 'store_inactive' ? 'selected' : '' }}>
                                        Store  Inactive
                                        </option>
                                    

                                        <option value="payment_active"
                                            {{ request('restaurant_status_filter') == 'payment_active' ? 'selected' : '' }}>
                                        Payment  Active
                                        </option>

                                        <option value="payment_inactive"
                                            {{ request('restaurant_status_filter') == 'payment_inactive' ? 'selected' : '' }}>
                                        Payment   Inactive
                                        </option>
                                
                                </select>
                            </div>
                        </div>

                        <div class="search-filter-btn">
                            <a href="{{ route('superadmin.tenant.index', ['tab' => 'restaurant']) }}"
                              class="btn btn-primary" style="white-space:nowrap;">
                                Reset Filter
                            </a>
                        </div>
                       
                    </div>
                    <div class="tbl-wrap">
                        Restaurant List
                         <div class="tenant-box-staff-table">
                        <table class="performance-table tenant-box-staff-table-wrapper" style="min-width: 1400px;">
                            <thead>
                                <tr>
                                    <th>Info</th>
                                    <th>Contact Number</th>
                                    <th>App Detail</th>
                                    <th>Payment Option</th>
                                    <th>Store Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($restaurantTenants as $row)
                                    <tr>
                                         <td data-label="Info">
                                        <div class="info-box" style="line-break: anywhere;">
                                            <strong>{{ $row->user->name ?? '—' }}</strong><br>

                                            {{ $row->user->email ?? '-' }}
                                             <br>
                                            @php
                                                $billing = $row->latestBilling;
                                            @endphp
                                            @php
                                                $isExpired = optional($row->tenant)->id ||
                                                            ($billing && now()->greaterThan($billing->plan_end_date));
                                            @endphp

                                            @if ($billing && now()->lessThanOrEqualTo($billing->plan_end_date))
                                                <p class="badge text-bg-primary rounded-pill mb-1 mt-2">
                                                    Plan: {{ $billing->plan_name }}
                                                </p>
                                                <p class="mb-0">
                                                    {{ \Carbon\Carbon::parse($billing->plan_start_date)->format('d/m/Y') }}
                                                    To
                                                    {{ \Carbon\Carbon::parse($billing->plan_end_date)->format('d/m/Y') }}
                                                </p>
                                            @else
                                                {{-- @if (optional($row->tenant)->id || ($billing && now()->greaterThan($billing->plan_end_date)))
                                                    <a href="" class="badge text-bg-danger rounded-pill mb-1">Plan
                                                        Expired</a>
                                                @endif --}}

                                                 
                                                {{-- <button type="button"
                                                        class="badge {{ $isExpired ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-electronic-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#renewPlanModalElectronic"
                                                        data-tenant-id="{{ $row->id }}"
                                                        data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                        data-shop-name="{{ $row->name }}"
                                                        data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone }}"
                                                        data-billing-id="{{ optional($billing)->id }}">
                                                    {{ $isExpired ? 'Plan Expired' : 'No Active Plan' }}
                                                </button>  --}}

                                                <button type="button" 
                                                            class="badge {{ $isExpired ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-all-tenant-btn" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#renewPlanModalAllTenant"
                                                            data-type-tenant="restaurant"
                                                            data-tenant-id="{{ $row->id }}"
                                                            data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                            data-shop-name="{{ $row->name }}"
                                                            data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone  }}"
                                                            data-billing-id="{{ optional($billing)->id }}">
                                                        {{ $isExpired ? 'Plan Expired' : 'No Active Plan' }}
                                                </button>


                                                @endif
                                            
                                                @if ($row->remaining_email > 0)
                                                    <span class="badge bg-warning text-dark" style="margin: 5px 0px;">
                                                        Email: {{ $row->remaining_email }}
                                                    </span>
                                                @endif

                                                @if ($row->remaining_sms > 0)
                                                    <span class="badge bg-info text-dark" style="margin: 5px 0px">
                                                        SMS: {{ $row->remaining_sms }}
                                                    </span>
                                                @endif

                                                @if ($row->remaining_whatsapp > 0)
                                                    <span class="badge bg-success" style="margin: 5px 0px">
                                                        WhatsApp: {{ $row->remaining_whatsapp }}
                                                    </span>
                                                @endif
                                                    {{-- <a href="{{ route('superadmin.tenant.setting', [
                                                    'type' => 'restaurant',
                                                    'id' => $row->id
                                                        ]) }}"
                                                            class="btn btn-sm btn-outline-info mt-2">
                                                            <em class="icon ni ni-mail"></em> Setting
                                                        </a>  --}}

                                                    
                                                <a href="javascript:void(0)"
                                                    class="badge-blue badge billing-history-btn"
                                                    data-id="{{ $row->id }}"
                                                    data-type="restaurant">
                                                        Billing History
                                                </a>
                                            </div>

                                        </td>

                                        <td data-label="Contact Number">
                                            <div class="contact-info">
                                                <div>
                                                     {{ $row->user->mobile_number ?? '-' }}
                                                    <br>
                                                </div>
                                            <div class="phone-number-box">
                                               <a class="badge-blue badge mt-2" href="{{ route('superadmin.tenant.setting', ['type' => 'resturant', 'id' => $row->id]) }}">
                                                        Setting
                                                </a>
                                                <div>
                                                    <a href="{{ route('superadmin.panel.login-as-tenant', [
                                                        'tenantId' => $row->id,
                                                        'type' => 'restaurant'
                                                        ]) }}" 
                                                        class="btn badge-green badge btn-outline-info mt-2"
                                                        target="_blank">
                                                        <em class="icon ni ni-signin"></em> Login
                                                    </a>
                                                </div>
                                                <div>
                                                    {{-- <a class="badge-blue badge badge btn-outline-info mt-2" style="margin-top: 10px;"
                                                        href="{{ route('superadmin.marketing-template.index', ['type' => 'electronic', 'id' => $row->id]) }}">
                                                        Marketing Template
                                                    </a> --}}

                                                    <a class="badge-blue badge btn-outline-info mt-2"
                                                    href="{{ route('superadmin.marketing-template.index', ['module' => 'restaurant', 'id' => $row->id ,'return' => url()->full(),]) }}">
                                                        Marketing Template
                                                    </a>
                                                </div>
                                                </div>
                                            </div>
                                        </td>

                                         <td data-label="App Detail">
                                            <div class="app-detail-box" style="line-break: anywhere;">
                                            <span>Store Name : {{ $row->name }}</span><br>
                                            <span>Tenant ID : {{ $row->id }}</span><br>
                                            <span>Contact Phone : {{ $row->phone }}</span><br>
                                            <span>Contact Email : {{ $row->email }}</span><br>
                                            <span>Sub Domain : {{ $row->sub_domain }}</span><br>
                                            <span>Domain : {{ $row->domain }}</span><br>
                                            <span>Theme : {{ $row->theme }}</span><br>
                                            </div>
                                        </td>


                                      
                                        <td data-label="Payment Option">
                                            @if ($row->id)

                                            <div class="form-check form-switch">

                                                <input
                                                    class="form-check-input payment-toggle"
                                                    type="checkbox"
                                                    {{ $row->payment_option == 'active' ? 'checked' : '' }}

                                                    data-url="{{ route('superadmin.tenant.payment_option.update',[
                                                        'type'=>'restaurant',
                                                        'id'=>$row->id
                                                    ]) }}"

                                                    data-status="{{ $row->payment_option == 'active' ? 'inactive' : 'active' }}"
                                                >

                                                <label class="form-check-label {{ $row->payment_option == 'active' ? 'text-success' : 'text-danger' }}">
                                                    {{ $row->payment_option == 'active' ? 'Active' : 'Inactive' }}
                                                </label>

                                            </div>

                                            @endif
                                        </td>

                                     

                                        <td data-label="Store Status">

                                        <div class="form-check form-switch">

                                            <input
                                                class="form-check-input store-toggle"
                                                type="checkbox"
                                                {{ $row->store_status == 'active' ? 'checked' : '' }}

                                                data-url="{{ route('superadmin.tenant.store_status.update',[
                                                    'type'=>'restaurant',
                                                    'id'=>$row->id
                                                ]) }}"

                                                data-status="{{ $row->store_status == 'active' ? 'inactive' : 'active' }}"
                                            >

                                            <label class="form-check-label {{ $row->store_status == 'active' ? 'text-success' : 'text-danger' }}">
                                                {{ $row->store_status == 'active' ? 'Active' : 'Inactive' }}
                                            </label>

                                        </div>

                                        </td>

                                        <td data-label="Actions">
                                             <div class="tab-item tab-item-02">
                                            <a  class="btn btn-sm btn-primary" href="{{ route('superadmin.tenant.show', [
                                                'type' => 'restaurant',
                                                   'id' => $row->id,
                                                    'restaurant_page' => request('restaurant_page', 1),
                                            ]) }}">
                                                View
                                            </a>
                                            <a  class="btn btn-sm btn-primary"
                                                href="{{ route('superadmin.tenant.edit', [
                                                    'type' => 'restaurant',
                                                    'id' => $row->id,
                                                    'restaurant_page' => request('restaurant_page', 1),
                                                ]) }}">
                                                Edit
                                            </a>
                                            
                                          {{--                                            
                                             <form method="POST"  class="btn btn-sm btn-primary"
                                                action="{{ route('superadmin.tenant.destroy', ['type' => 'restaurant','id' => $row->id ]) }}"
                                                 onsubmit="return confirm('Are you sure?')"> --}}
                                                  <form method="POST"
                                                    class="btn btn-sm btn-primary delete-form"
                                                    action="{{ route('superadmin.tenant.destroy', ['type' => 'restaurant','id' => $row->id ]) }}">
                                                 @csrf
                                                 @method('DELETE')
                                                  <input type="hidden"
                                                        name="current_page"
                                                        value="{{ request('restaurant_page', 1) }}">

                                                    <button type="submit"
                                                        class="dropdown-item text-white">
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
                      
                        {{ $restaurantTenants->appends(['tab' => 'restaurant','restaurant_search' => request('restaurant_search'),  'restaurant_plan_filter' => request('restaurant_plan_filter'),
                     'restaurant_status_filter' => request('restaurant_status_filter')])->links() }}
    
                        {{-- {{ $restaurantTenants->appends(request()->query())->links() }} --}}
                        
                    </div>
                </div>
            </div>
        </div>

       
        <div id="screen-appointment" class="screen {{ $activeTab == 'appointment' ? 'active' : '' }}">
            <div class="card card-02">
                <div class="card-body">
                     <div class="search-info-box">
                           <div class="search-filter-input-box">
                         <div class="input-field">
                            <form method="GET" id="appointmentSearchForm">
                                <input type="hidden" name="tab" value="appointment">

                                <input type="text"
                                    name="appointment_search"
                                    class="form-control"
                                    value="{{ request('appointment_search') }}"
                                    placeholder="Search"
                                    oninput="clearTimeout(window.appointmentTimer);
                                                window.appointmentTimer=setTimeout(() => {
                                                    document.getElementById('appointmentSearchForm').submit();
                                                }, 500);">
                            </form>
                        </div>
                  

                            <div class="input-field">
                                <select class="form-control"
                                    id="appointment_plan_filter"
                                    name="appointment_plan_filter">

                                    <option value="">All Plans</option>

                                    @foreach($appointmentPlans as $plan)
                                        <option value="{{ $plan->id }}"
                                            {{ request('appointment_plan_filter') == $plan->id ? 'selected' : '' }}>
                                            {{ $plan->plan_name }}
                                        </option>
                                    @endforeach

                                    <option value="month_expire"
                                        {{ request('appointment_plan_filter') == 'month_expire' ? 'selected' : '' }}>
                                        This Month Expiring
                                    </option>

                                </select>
                            </div>

                            <div class="input-field">
                                <select class="form-control"
                                    id="appointment_status_filter"
                                    name="appointment_status_filter">

                                    <option value="">All Status</option>

                                 
                                        <option value="store_active"
                                            {{ request('appointment_status_filter') == 'store_active' ? 'selected' : '' }}>
                                        Store  Active
                                        </option>

                                        <option value="store_inactive"
                                            {{ request('appointment_status_filter') == 'store_inactive' ? 'selected' : '' }}>
                                            Store   Inactive
                                        </option>
                                   

                            
                                        <option value="payment_active"
                                            {{ request('appointment_status_filter') == 'payment_active' ? 'selected' : '' }}>
                                           Payment  Active
                                        </option>

                                        <option value="payment_inactive"
                                            {{ request('appointment_status_filter') == 'payment_inactive' ? 'selected' : '' }}>
                                           Payment  Inactive
                                        </option>
                                

                                </select>
                            </div>
                     </div>

                            <div class="search-filter-btn">
                                <a href="{{ route('superadmin.tenant.index', ['tab' => 'appointment']) }}"
                                  class="btn btn-primary" style="white-space:nowrap;">
                                    Reset Filter
                                </a>
                            </div>

                     </div>
                    <div class="tbl-wrap">
                        Appointment List

                        <div class="tenant-box-staff-table">
                        <table class="performance-table tenant-box-staff-table-wrapper" style="min-width:1400px;">
                            <thead>
                                <tr>
                                    <th>Info</th>
                                    <th>Contact Number</th>
                                    <th>Tenant Detail</th>
                                    <th>Payment Option</th>
                                    <th>Store Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($appointmentUsers as $row)

                                    <tr>

                                        {{-- INFO --}}
                                        <td data-label="Info">
                                          <div class="info-box" style="line-break: anywhere;">
                                            <strong>{{ $row->user->name ?? '—' }}</strong><br>
                                            {{ $row->user->email ?? '-' }}

                                            @php
                                                $billing = $row->latestBilling;
                                            @endphp
                                               @php
                                                $isExpired = optional($row->tenant)->id ||
                                                            ($billing && now()->greaterThan($billing->plan_end_date));
                                            @endphp
                                            <br>

                                            @if ($billing && now()->lessThanOrEqualTo($billing->plan_end_date))
                                                <p class="badge text-bg-primary rounded-pill mb-1">
                                                    Plan: {{ $billing->plan_name }}
                                                </p>

                                                <p class="mb-0">
                                                    {{ \Carbon\Carbon::parse($billing->plan_start_date)->format('d/m/Y') }}
                                                    To
                                                    {{ \Carbon\Carbon::parse($billing->plan_end_date)->format('d/m/Y') }}
                                                </p>
                                            @else
                                                {{-- @if ($billing)
                                                    <span class="badge text-bg-danger rounded-pill">
                                                        Plan Expired
                                                    </span>
                                                @endif --}}

                                                  {{-- <button type="button"
                                                        class="badge {{ $isExpired ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-electronic-btn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#renewPlanModalElectronic"
                                                        data-tenant-id="{{ $row->id }}"
                                                        data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                        data-shop-name="{{ $row->name }}"
                                                        data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone }}"
                                                        data-billing-id="{{ optional($billing)->id }}">
                                                    {{ $isExpired ? 'Plan Expired' : 'No Active Plan' }}
                                                </button>  --}}

                                                <button type="button" 
                                                            class="badge {{ $isExpired ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-all-tenant-btn" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#renewPlanModalAllTenant"
                                                            data-type-tenant="appointment"
                                                            data-tenant-id="{{ $row->id }}"
                                                            data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                            data-shop-name="{{ $row->name }}"
                                                            data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone  }}"
                                                            data-billing-id="{{ optional($billing)->id }}">
                                                        {{ $isExpired ? 'Plan Expired' : 'No Active Plan' }}
                                                </button>
                                            @endif

                                                
                                            @if ($row->remaining_email > 0)
                                                <span class="badge bg-warning text-dark" style="margin: 5px 0px;">
                                                    Email: {{ $row->remaining_email }}
                                                </span>
                                            @endif

                                            @if ($row->remaining_sms > 0)
                                                <span class="badge bg-info text-dark" style="margin: 5px 0px;">
                                                    SMS: {{ $row->remaining_sms }}
                                                </span>
                                            @endif

                                            @if ($row->remaining_whatsapp > 0)
                                                <span class="badge bg-success" style="margin: 5px 0px;">
                                                    WhatsApp: {{ $row->remaining_whatsapp }}
                                                </span>
                                            @endif

                                            {{-- <a href="{{ route('superadmin.tenant.setting', [
                                                'type' => 'appointment',
                                                'id' => $row->id
                                            ]) }}"
                                                class="btn btn-sm btn-outline-info mt-2">
                                                <em class="icon ni ni-mail"></em>
                                                Setting
                                            </a> --}}

                                                <a href="javascript:void(0)"
                                                    class="badge-blue badge billing-history-btn"
                                                    data-id="{{ $row->id }}"
                                                    data-type="appointment">
                                                        Billing History
                                                </a>
                                            </div>
                                        </td>

                                        {{-- CONTACT --}}
                                        <td data-label="Contact Number">
                                            <div class="contact-info">
                                                <div>
                                                     {{ $row->user->mobile_number ?? '-' }}
                                                     <br>
                                                </div>
                                                <div class="phone-number-box">
                                                <a class="badge-blue badge mt-2" href="{{ route('superadmin.tenant.setting', ['type' => 'appointment', 'id' => $row->id]) }}">
                                                                    Setting
                                                </a>
                                                
                                                {{-- <a href="{{ route('superadmin.panel.login-as-tenant', [
                                                    'tenantId' => $row->id,
                                                    'type' => 'appointment'
                                                    ]) }}" 
                                                    class="btn badge-green badge btn-outline-info mt-2"
                                                    target="_blank">
                                                    <em class="icon ni ni-signin"></em> Login
                                                </a> --}}

                                                {{-- <a class="badge-blue badge badge btn-outline-info mt-2" style="margin-top: 10px;"
                                                        href="{{ route('superadmin.marketing-template.index', ['type' => 'appointment', 'id' => $row->id]) }}">
                                                        Marketing Template
                                                    </a> --}}
                                                    <a class="badge-blue badge btn-outline-info mt-2"
                                                    href="{{ route('superadmin.marketing-template.index', ['module' => 'appointment', 'id' => $row->id ,'return' => url()->full(),]) }}">
                                                        Marketing Template
                                                    </a>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- TENANT DETAILS --}}
                                          <td data-label="App Detail">
                                            <div class="app-detail-box" style="line-break: anywhere;">
                                            <span>Store Name : {{ $row->name }}</span><br>
                                            <span>Tenant ID : {{ $row->id }}</span><br>
                                            <span>Contact Phone : {{ $row->phone }}</span><br>
                                            <span>Contact Email : {{ $row->email }}</span><br>
                                            <span>Sub Domain : {{ $row->sub_domain }}</span><br>
                                            <span>Domain : {{ $row->domain }}</span><br>
                                            <span>Theme : {{ $row->theme }}</span><br>
                                            </div>
                                        </td>


                                     

                                        <td data-label="Payment Option">
                                            @if ($row->id)

                                            <div class="form-check form-switch">

                                                <input
                                                    class="form-check-input payment-toggle"
                                                    type="checkbox"
                                                    {{ $row->payment_option == 'active' ? 'checked' : '' }}

                                                    data-url="{{ route('superadmin.tenant.payment_option.update',[
                                                        'type'=>'appointment',
                                                        'id'=>$row->id
                                                    ]) }}"

                                                    data-status="{{ $row->payment_option == 'active' ? 'inactive' : 'active' }}"
                                                >

                                                <label class="form-check-label {{ $row->payment_option == 'active' ? 'text-success' : 'text-danger' }}">
                                                    {{ $row->payment_option == 'active' ? 'Active' : 'Inactive' }}
                                                </label>

                                            </div>

                                            @endif
                                        </td>

                                       
                                      

                                        <td data-label="Store Status">
                                            <div class="form-check form-switch">
                                                        <input
                                                            class="form-check-input store-toggle"
                                                            type="checkbox"
                                                            {{ $row->store_status == 'active' ? 'checked' : '' }}

                                                            data-url="{{ route('superadmin.tenant.store_status.update',[
                                                                'type'=>'appointment',
                                                                'id'=>$row->id
                                                            ]) }}"

                                                            data-status="{{ $row->store_status == 'active' ? 'inactive' : 'active' }}"
                                                        >

                                                        <label class="form-check-label {{ $row->store_status == 'active' ? 'text-success' : 'text-danger' }}">
                                                            {{ $row->store_status == 'active' ? 'Active' : 'Inactive' }}
                                                        </label>
                                            </div>
                                        </td>


                                        {{-- ACTION --}}
                                        <td data-label="Actions">
                                             <div class="tab-item tab-item-02">
                                            <a class="btn btn-sm btn-primary" href="{{ route('superadmin.tenant.show', [
                                                'type' => 'appointment',
                                                    'id' => $row->id,
                                                     'appointment_page' => request('appointment_page', 1),
                                            ]) }}">
                                                View
                                            </a>
                                       
                                            <a  class="btn btn-sm btn-primary"
                                                href="{{ route('superadmin.tenant.edit', [
                                                    'type' => 'appointment',
                                                    'id' => $row->id,
                                                    'appointment_page' => request('appointment_page', 1),
                                                ]) }}">
                                                Edit
                                            </a>

                                       
                                             {{-- <form method="POST"  class="btn btn-sm btn-primary"
                                                action="{{ route('superadmin.tenant.destroy', ['type' => 'appointment','id' => $row->id ]) }}"
                                                 onsubmit="return confirm('Are you sure?')"> --}}
                                                 
                                             <form method="POST"
                                                    class="btn btn-sm btn-primary delete-form"
                                                    action="{{ route('superadmin.tenant.destroy', ['type' => 'appointment','id' => $row->id ]) }}">
                                                 @csrf
                                                 @method('DELETE')
                                                  <input type="hidden"
                                                        name="current_page"
                                                        value="{{ request('appointment_page', 1) }}">

                                                    <button type="submit"
                                                        class="dropdown-item text-white">
                                                        Delete
                                                    </button>
                                                </form>
                                             </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            No Appointment Found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                    <div style="margin-top:18px;">
                
                        {{-- {{ $appointmentUsers->appends(request()->query())->links() }} --}}
                        {{ $appointmentUsers->appends(['tab' => 'appointment',  'appointment_search' => request('appointment_search') , 'appointment_plan_filter' => request('appointment_plan_filter'),
                           'appointment_status_filter' => request('appointment_status_filter')])->links() }}
                    </div>
                </div>
            </div>
        </div>


        <div id="screen-quiz" class="screen {{ $activeTab == 'quiz' ? 'active' : '' }}">
            <div class="card card-02">
                <div class="card-body">
                     <div class="search-info-box">
                           <div class="search-filter-input-box">
                                <div class="input-field">
                                    <form method="GET" id="quizSearchForm">
                                        <input type="hidden" name="tab" value="quiz">
                                        <input type="text" name="quiz_search" class="form-control" value="{{ request('quiz_search') }}" placeholder="Search" oninput="clearTimeout(window.quizTimer); window.quizTimerr=setTimeout(() => { document.getElementById('quizSearchForm').submit(); }, 500);">
                                    </form>
                                </div>
                           
                               <div class="input-field">
                                    <select class="form-control" id="quiz_plan_filter" name="quiz_plan_filter">
                                        <option value="">All Plans</option>
                                
                                        @foreach($quizPlans as $plan)
                                            <option value="{{ $plan->id }}" {{ request('quiz_plan_filter') == $plan->id ? 'selected' : '' }}>  {{ $plan->plan_name }} </option>
                                        @endforeach
                                        <option value="month_expire" {{ request('quiz_plan_filter') == 'month_expire' ? 'selected' : '' }}> This Month Expiring </option>
                                    </select>
                                </div>

                    
                                    <div class="input-field">
                                        <select class="form-control" id="quiz_status_filter"  name="quiz_status_filter">
                                            <option value="">All Status</option>
                                                <option value="active" {{ request('quiz_status_filter')=='active'?'selected':'' }}> Active </option>
                                                <option value="inactive" {{ request('quiz_status_filter')=='inactive'?'selected':'' }}> Inactive </option>
                                                <option value="payment_active" {{ request('quiz_status_filter')=='payment_active'?'selected':'' }}> Payment Active </option>
                                                <option value="payment_inactive" {{ request('quiz_status_filter')=='payment_inactive'?'selected':'' }}> Payment Inactive </option>
                                                <option value="store_active" {{ request('quiz_status_filter')=='store_active'?'selected':'' }}> Store Active </option>
                                                <option value="store_inactive" {{ request('quiz_status_filter')=='store_inactive'?'selected':'' }}> Store Inactive </option>
                                        </select>
                                    </div>
                            </div>

                            <div class="search-filter-btn">
                                <a href="{{ route('superadmin.tenant.index', ['tab' => 'quiz']) }}" class="btn btn-primary" style="white-space:nowrap;"> Reset Filter </a>
                            </div>
                      </div>
                    <div class="tbl-wrap">
                        Quiz List

                        <div class="tenant-box-staff-table">
                        <table class="performance-table tenant-box-staff-table-wrapper" style="min-width:1400px;">
                            <thead>
                                <tr>
                                    <th>Info</th>
                                    <th>Contact Number</th>
                                    <th>Tenant Detail</th>
                                    <th>Status</th>
                                    <th>Payment Option</th>
                                    <th>Store Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                               @forelse($quizTenants as $row)

                                    <tr>

                                        {{-- INFO --}}
                                        <td data-label="Info">
                                          <div class="info-box" style="line-break: anywhere;">
                                            <strong>{{ $row->user->name ?? '—' }}</strong><br> {{ $row->user->email ?? '-' }}
                                      

                                            @php
                                                $billing = $row->latestBilling;
                                            @endphp
                                               @php
                                                $isExpired = optional($row->tenant)->id ||
                                                            ($billing && now()->greaterThan($billing->plan_end_date));
                                            @endphp
                                            <br>

                                            @if ($billing && now()->lessThanOrEqualTo($billing->plan_end_date))
                                                <p class="badge text-bg-primary rounded-pill mb-1">
                                                    Plan: {{ $billing->plan_name }}
                                                </p>

                                                <p class="mb-0">
                                                    {{ \Carbon\Carbon::parse($billing->plan_start_date)->format('d/m/Y') }}
                                                    To
                                                    {{ \Carbon\Carbon::parse($billing->plan_end_date)->format('d/m/Y') }}
                                                </p>
                                            {{-- @else --}}
                                              

                                                {{-- <button type="button"  class="badge {{ $isExpired ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-all-tenant-btn" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#renewPlanModalAllTenant"
                                                            data-type-tenant="quiz"
                                                            data-tenant-id="{{ $row->id }}"
                                                            data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                            data-shop-name="{{ $row->name }}"
                                                            data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone  }}"
                                                            data-billing-id="{{ optional($billing)->id }}">
                                                        {{ $isExpired ? 'Plan Expired' : 'No Active Plan' }}
                                                </button> --}}
                                            @endif

                                                
                                            @if ($row->remaining_email > 0)
                                                <span class="badge bg-warning text-dark" style="margin: 5px 0px;">
                                                    Email: {{ $row->remaining_email }}
                                                </span>
                                            @endif

                                            @if ($row->remaining_sms > 0)
                                                <span class="badge bg-info text-dark" style="margin: 5px 0px;">
                                                    SMS: {{ $row->remaining_sms }}
                                                </span>
                                            @endif

                                            @if ($row->remaining_whatsapp > 0)
                                                <span class="badge bg-success" style="margin: 5px 0px;">
                                                    WhatsApp: {{ $row->remaining_whatsapp }}
                                                </span>
                                            @endif

                                                <a href="javascript:void(0)"  class="badge-blue badge billing-history-btn" data-id="{{ $row->id }}" data-type="quiz"> Billing History </a>
                                            </div>
                                        </td>

                                        {{-- CONTACT --}}
                                        <td data-label="Contact Number">
                                            <div class="contact-info">
                                                <div>
                                                     {{ $row->user->mobile ?? '-' }}
                                                     <br>
                                                </div>
                                                <div class="phone-number-box">
                                                    {{-- <a class="badge-blue badge mt-2" href="{{ route('superadmin.tenant.setting', ['type' => 'appointment', 'id' => $row->id]) }}"> Setting </a>
                                                    <a class="badge-blue badge btn-outline-info mt-2" href="{{ route('superadmin.marketing-template.index', ['module' => 'appointment', 'id' => $row->id ,'return' => url()->full(),]) }}"> Marketing Template </a> --}}
                                               
                                                    {{-- <div>
                                                        <a href="{{ route('superadmin.panel.login-as-tenant', [ 'tenantId' => $row->id,'type' => 'quiz' ]) }}"  class="btn badge-green badge btn-outline-info mt-2" target="_blank"> <em class="icon ni ni-signin"></em> Login </a>
                                                    </div> --}}
                                               
                                                </div>
                                            </div>
                                        </td>

                                        {{-- TENANT DETAILS --}}
                                          <td data-label="App Detail">
                                            <div class="app-detail-box" style="line-break: anywhere;">
                                            <span>Store Name : {{ $row->name }}</span><br>
                                            <span>Tenant ID : {{ $row->id }}</span><br>
                                            <span>Contact Phone : {{ $row->phone }}</span><br>
                                            <span>Contact Email : {{ $row->email }}</span><br>
                                            <span>Sub Domain : {{ $row->sub_domain }}</span><br>
                                            <span>Domain : {{ $row->domain }}</span><br>
                                            <span>Theme : {{ $row->theme }}</span><br>
                                            </div>
                                        </td>

                                        <td data-label="Status">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input tenant-status-toggle" type="checkbox"  {{ $row->status == 'active' ? 'checked' : '' }}
                                                    data-url="{{ route('superadmin.tenant.status.update',[
                                                        'type' => 'quiz',
                                                        'id'   => $row->id
                                                    ]) }}"
                                                  data-status="{{ $row->status == 'active' ? 'inactive' : 'active' }}" >

                                                <label class="form-check-label {{ $row->status == 'active' ? 'text-success' : 'text-danger' }}">
                                                    {{ ucfirst($row->status) }}
                                                </label>
                                            </div>

                                            {{-- ***********modal open *********** --}}
                                                <div>
                                                    @php
                                                    $isExpiredPos='';
                                                    @endphp
                                                    <button type="button" 
                                                            class="badge {{ $isExpiredPos ? 'text-bg-danger' : 'text-bg-warning' }} rounded-pill mt-2 border-0 renew-plan-all-tenant-btn" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#posRenewPlanModalAllTenantPos"
                                                            data-type-tenant-pos="quiz-pos"
                                                            data-tenant-id="{{ $row->id }}"
                                                            data-retailer-name="{{ optional($row->user)->name ?? $row->name }}"
                                                            data-shop-name="{{ $row->name }}"
                                                            data-contact-number="{{ optional($row->user)->mobile_number ?? $row->phone }}"
                                                            data-billing-id="{{ optional($billing)->id }}">
                                                        {{ $isExpiredPos ? 'Pos Plan Expired' : 'Pos Plan' }}
                                                    </button>
                                                </div>
                                                {{-- ***********modal open *********** --}}
                                        </td>

                                        <td data-label="Payment Option">
                                            @if ($row->id)

                                            <div class="form-check form-switch">
                                                <input class="form-check-input payment-toggle" type="checkbox" {{ $row->payment_option == 'active' ? 'checked' : '' }}
                                                    data-url="{{ route('superadmin.tenant.payment_option.update',[
                                                        'type'=>'quiz',
                                                        'id'=>$row->id
                                                    ]) }}"
                                                  data-status="{{ $row->payment_option == 'active' ? 'inactive' : 'active' }}" >
                                                <label class="form-check-label {{ $row->payment_option == 'active' ? 'text-success' : 'text-danger' }}">
                                                    {{ $row->payment_option == 'active' ? 'Active' : 'Inactive' }}
                                                </label>
                                            </div>
                                            @endif
                                        </td>

                                        <td data-label="Store Status">
                                            <div class="form-check form-switch">
                                                        <input class="form-check-input store-toggle" type="checkbox" {{ $row->store_status == 'active' ? 'checked' : '' }}
                                                            data-url="{{ route('superadmin.tenant.store_status.update',[
                                                                'type'=>'quiz',
                                                                'id'=>$row->id
                                                            ]) }}"
                                                            data-status="{{ $row->store_status == 'active' ? 'inactive' : 'active' }}" >
                                                        <label class="form-check-label {{ $row->store_status == 'active' ? 'text-success' : 'text-danger' }}">
                                                            {{ $row->store_status == 'active' ? 'Active' : 'Inactive' }}
                                                        </label>
                                            </div>
                                        </td>


                                        {{-- ACTION --}}
                                        <td data-label="Actions">
                                             <div class="tab-item tab-item-02">
                                              <a class="btn btn-sm btn-primary" href="{{ route('superadmin.tenant.show', ['type' => 'quiz','id' => $row->id, 'quiz_page' => request('quiz_page', 1), ]) }}"> View </a>
                                              <a class="btn btn-sm btn-primary" href="{{ route('superadmin.tenant.edit', ['type' => 'quiz','id' => $row->id,'quiz_page' => request('quiz_page', 1),]) }}"> Edit </a>

                                       
                                             <form method="POST" class="btn btn-sm btn-primary delete-form" action="{{ route('superadmin.tenant.destroy', ['type' => 'quiz','id' => $row->id ]) }}">
                                                 @csrf
                                                 @method('DELETE')
                                                  <input type="hidden" name="current_page" value="{{ request('quiz_page', 1) }}">
                                                 <button type="submit" class="dropdown-item text-white"> Delete </button>
                                                </form>
                                             </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            No Quiz Found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        </div>
                    </div>
                    <div style="margin-top:18px;">
                        {{ $quizTenants->appends(['tab' => 'quiz',  'quiz_search' => request('quiz_search') , 'quiz_plan_filter' => request('quiz_plan_filter'),
                           'quiz_status_filter' => request('quiz_status_filter')])->links() }}
                    </div>
                </div>
            </div>
        </div>


    @include('superadmin.tenant.common.all.renew-plan-modal')
    @include('superadmin.tenant.common.all.pos-renew-plan-modal')

    <!-- ==================== BILLING HISTORY MODAL ==================== -->
    <div class="modal fade billing-modal-box" id="billingHistoryModal" tabindex="-1" aria-labelledby="billingHistoryModalLabel" aria-hidden="true">
  
      
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow"> 
                <div class="modal-hdr">
                    <h5 class="modal-title" style="color:white">Billing History</h5>
                  
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"> </button>
                </div>
                    
                <div class="modal-body modal-body-02">
                    <!-- Search Box -->
    
                    <div class="billing-top-bar mb-3">
                        <div class="billing-search-box">
                            <input type="text"
                                id="billingSearchInput"
                                class="form-control"
                                placeholder="Search...">

                            <button class="search-btn">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>

                        <button type="button"
                                class="btn btn-outline"
                                id="billingResetBtn">
                            Reset
                        </button>
                    </div>

                    <!-- Billing Table -->
                    <div class="table-responsive billing-history-table-box">
                        
                         <table class="top-stores-table billing-history-table-wrapper" border="1" style="width:100%;font-size:13px;border-collapse:collapse">
                                
                            <thead class="table-light">
                                <tr>
                                    <th>S.No</th>
                                    <th>Plan Name</th>
                                    {{-- <th>Plan Type</th> --}}
                                    <th>Plan For</th>
                                    <th>Plan Amount	</th>
                                    {{-- <th>Offer Amount</th> --}}
                                    <th>Payable Amount</th>
                                    {{-- <th>Plan Start Date</th>
                                    <th>Plan End Date</th> --}}
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="billingHistoryTableBody">
                                <tr>
                                    <td colspan="8" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ==================== END BILLING MODAL ==================== -->

    @endsection
   
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('.delete-form').forEach(form => {

                form.addEventListener('submit', function (e) {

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
            appointment: ['Appointment', 'Appointment Inquiries'],
             quiz: ['Quiz', 'Quiz']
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

                case 'quiz':
                    if (typeof renderQuiz === 'function') renderQuiz();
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
        document.addEventListener('DOMContentLoaded', function () {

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

        document.addEventListener('DOMContentLoaded', function () {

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

        //Quiz Filter

        document.getElementById('quiz_status_filter')
        ?.addEventListener('change', applyQuizFilter);

        function applyQuizFilter(){

            let status = document.getElementById('quiz_status_filter').value;

            let url = new URL(window.location.href);

            url.searchParams.set('tab','quiz');

            if(status){
                url.searchParams.set('quiz_status_filter',status);
            }else{
                url.searchParams.delete('quiz_status_filter');
            }

            window.location.href = url.toString();
        }

    </script>
    <script>
        $(document).on('change', '.payment-toggle', function () {

            let checkbox = $(this);

            $.ajax({
                url: checkbox.data('url'),
                type: 'PUT',
                data: {
                    _token: "{{ csrf_token() }}",
                    payment_option: checkbox.data('status')
                },

                success: function (response) {

                    checkbox.data(
                        'status',
                        response.status === 'active'
                            ? 'inactive'
                            : 'active'
                    );

                    let label = checkbox.closest('.form-switch')
                        .find('.form-check-label');

                    if(response.status === 'active'){
                        label.removeClass('text-danger')
                            .addClass('text-success')
                            .text('Active');
                    }else{
                        label.removeClass('text-success')
                            .addClass('text-danger')
                            .text('Inactive');
                    }
                },

                error: function () {

                    checkbox.prop(
                        'checked',
                        !checkbox.prop('checked')
                    );

                    alert('Something went wrong');
                }
            });
        });


        $(document).on('change', '.store-toggle', function () {

            let checkbox = $(this);

            $.ajax({
                url: checkbox.data('url'),
                type: 'PUT',
                data: {
                    _token: "{{ csrf_token() }}",
                    store_status: checkbox.data('status')
                },

                success: function (response) {

                    checkbox.data(
                        'status',
                        response.status === 'active'
                            ? 'inactive'
                            : 'active'
                    );

                    let label = checkbox.closest('.form-switch')
                        .find('.form-check-label');

                    if(response.status === 'active'){
                        label.removeClass('text-danger')
                            .addClass('text-success')
                            .text('Active');
                    }else{
                        label.removeClass('text-success')
                            .addClass('text-danger')
                            .text('Inactive');
                    }
                },

                error: function () {

                    checkbox.prop(
                        'checked',
                        !checkbox.prop('checked')
                    );

                    alert('Something went wrong');
                }
            });
        });

        $(document).on('change', '.pos-toggle', function () {

            let checkbox = $(this);
            let url = checkbox.data('url');

            $.ajax({
                url: url,
                type: "PUT",
                data: {
                    _token: "{{ csrf_token() }}",
                    status: checkbox.is(':checked') ? 'active' : 'inactive'
                },
                success: function (res) {

                    let label = checkbox.closest('.form-switch')
                                        .find('.form-check-label');

                    if (checkbox.is(':checked')) {
                        label.text('Active')
                            .removeClass('text-danger')
                            .addClass('text-success');
                    } else {
                        label.text('Inactive')
                            .removeClass('text-success')
                            .addClass('text-danger');
                    }
                }
            });
        });
        
        $(document).on('change', '.tenant-status-toggle', function () {
                let checkbox = $(this);

                $.ajax({
                    url: checkbox.data('url'),
                    type: 'PUT',
                    data: {
                        _token: "{{ csrf_token() }}",
                        status: checkbox.data('status')
                    },

                    success: function (response) {

                        checkbox.data(
                            'status',
                            response.status === 'active'
                                ? 'inactive'
                                : 'active'
                        );

                        let label = checkbox.closest('.form-switch')
                            .find('.form-check-label');

                        if(response.status === 'active'){
                            label.removeClass('text-danger')
                                .addClass('text-success')
                                .text('Active');
                        }else{
                            label.removeClass('text-success')
                                .addClass('text-danger')
                                .text('Inactive');
                        }
                    },

                    error: function () {

                        checkbox.prop(
                            'checked',
                            !checkbox.prop('checked')
                        );

                        alert('Something went wrong');
                    }
                });
        });

        // ================== BILLING HISTORY MODAL ==================

        // Open Modal and Load Billing History
        $(document).on('click', '.billing-history-btn', function () {
            let tenantId = $(this).data('id');
            let tenantType = $(this).data('type');
            
            //console.log('=== BILLING HISTORY CLICKED ===');
            //console.log('Tenant ID:', tenantId);
           // console.log('Tenant Type:', tenantType);
           // console.log('Data attributes:', $(this).data());
            
            // Store in modal for pagination and search
            $('#billingHistoryModal').data('tenant-id', tenantId);
            $('#billingHistoryModal').data('tenant-type', tenantType);
            
            $('#billingHistoryModal').modal('show');
            $('#billingHistoryModalLabel').text(tenantType.toUpperCase() + ' - Billing History');
            $('#billingSearchInput').val(''); // Clear search
            
            loadBillingHistory(tenantId, tenantType, 1);
        });

        // Load Billing History via AJAX
        function loadBillingHistory(tenantId, tenantType, page = 1, search = '') {
        
             let ajaxUrl = "{{ url('superadmin/tenant/billing-history') }}/" +
                  tenantType + "/" + tenantId;            
            $.ajax({
                url: ajaxUrl,
                type: 'GET',
                data: {
                    page: page,
                    search: search
                },
                success: function (response) {
                
                    if (response.success) {
                        renderBillingTable(response.data, tenantType);
                        //renderPagination(response.pagination, tenantId, tenantType, search);
                    } else {
                        $('#billingHistoryTableBody').html('<tr><td colspan="10" class="text-center text-danger"><strong>Error: ' + response.message + '</strong></td></tr>');
                    }
                },
                error: function (xhr, status, error) {
                 
                    
                    if (xhr.responseJSON) {
                        console.error('JSON Response:', xhr.responseJSON);
                    }
                    
                    let errorMsg = 'Failed to load billing history';
                    if (xhr.status === 404) {
                        errorMsg = 'Billing records not found';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    $('#billingHistoryTableBody').html('<tr><td colspan="10" class="text-center text-danger"><strong>Error: ' + errorMsg + '</strong></td></tr>');
                }
            });
        }

        // Render Billing Table
        function renderBillingTable(billings, tenantType) {
            let html = '';
            
            if (billings.length === 0) {
                html = '<tr><td colspan="10" class="text-center">No billing records found</td></tr>';
            } else {
                billings.forEach(function (billing, index) {
                    let startDate = billing.plan_start_date ? formatDate(billing.plan_start_date) : '-';
                    let endDate = billing.plan_end_date ? formatDate(billing.plan_end_date) : '-';
                    
                    html += `
                        <tr>
                            <td data-label="S.No">${index + 1}</td>
                            <td data-label="Plan Name">
                                <div style="font-weight:700; font-size:11px; color:#212529;">
                                     ${billing.plan_name || '-'}
                                </div>
                                <div style="margin-top:5px;">
                                      ${startDate} - ${endDate}
                                </div>

                                ${
                                    tenantType === 'electronic' && billing.plan_for === 'pos'
                                    ? `
                                        <div style="margin-top:5px;">
                                            <span class="badge bg-primary">
                                                Validity: ${billing.validity_days ?? 0} Days
                                            </span>

                                            <span class="badge bg-secondary">
                                                Extra: ${billing.extra_days ?? 0} Days
                                            </span>
                                        </div>
                                    `
                                    : ''
                                }

                                 <div class="plan-btn-box" style="margin-top:5px;">
                                    <span class="badge bg-warning text-dark" style="margin-top:5px;">
                                        Email: ${billing.email ?? 0}
                                    </span>

                                    <span class="badge bg-info text-dark" style="margin-top:5px;">
                                        SMS: ${billing.sms ?? 0}
                                    </span>

                                    <span class="badge bg-success" style="margin-top:5px;">
                                        WhatsApp: ${billing.whatsapp ?? 0}
                                    </span>
                                </div>
                            </td>
                           
                            <td data-label="Plan For">${billing.plan_for || '-'}</td>
                          
                             <td data-label="Plan Amount">
                                <del>
                                    ₹${parseFloat(billing.plan_amount).toFixed(2)}
                                </del>
                               
                                <strong >
                                    ₹${parseFloat(billing.offer_amount).toFixed(2)}
                                </strong>
                            </td>
                          
                             <td data-label="Payable Amount">₹${parseFloat(billing.payable_amount).toFixed(2)}</td> 
                         

                               
                           
                            <td data-label="Action">
                                <a href="{{ url('superadmin/tenant/download-billing') }}/${tenantType}/${billing.id}" 
                                   class="btn btn-sm btn-primary" style="white-space:nowrap;" title="Download Invoice">
                                    <i class="fa fa-download"></i> Download Invoice
                                </a>
                            </td>
                        </tr>
                    `;
                });
            }
            
            $('#billingHistoryTableBody').html(html);
        }
        
        // Format Date function
        function formatDate(dateString) {
            if (!dateString) return '-';
            let date = new Date(dateString);
            return date.toLocaleDateString('en-GB', { day: '2-digit', month: '2-digit', year: 'numeric' });
        }

        // Render Pagination
      
        // function renderPagination(pagination, tenantId, tenantType, search)
        // {
        //     let html='';

        //     html+=`
        //     <li class="page-item ${pagination.current_page==1?'disabled':''}">
        //         <a href="javascript:void(0)"
        //         class="page-link billing-page-link"
        //         data-page="${pagination.current_page-1}"
        //         data-tenant="${tenantId}"
        //         data-type="${tenantType}"
        //         data-search="${search}">
        //             Prev
        //         </a>
        //     </li>
        //     `;

        //     for(let i=1;i<=pagination.last_page;i++){

        //         html+=`
        //         <li class="page-item ${i==pagination.current_page?'active':''}">
        //             <a href="javascript:void(0)"
        //             class="page-link billing-page-link"
        //             data-page="${i}"
        //             data-tenant="${tenantId}"
        //             data-type="${tenantType}"
        //             data-search="${search}">
        //                 ${i}
        //             </a>
        //         </li>
        //         `;
        //     }

        //     html+=`
        //     <li class="page-item ${pagination.current_page==pagination.last_page?'disabled':''}">
        //         <a href="javascript:void(0)"
        //         class="page-link billing-page-link"
        //         data-page="${pagination.current_page+1}"
        //         data-tenant="${tenantId}"
        //         data-type="${tenantType}"
        //         data-search="${search}">
        //             Next
        //         </a>
        //     </li>
        //     `;

        //     $('#billingHistoryPagination').html(html);
        // }

        // Pagination Click Handler
        $(document).on('click', '.billing-page-link', function (e) {
            e.preventDefault();
            let page = $(this).data('page');
            let tenantId = $(this).data('tenant');
            let tenantType = $(this).data('type');
            let search = $(this).data('search');
            
            loadBillingHistory(tenantId, tenantType, page, search);
        });

        // Search Filter
        $('#billingSearchInput').on('keyup', function () {
            clearTimeout(window.billingSearchTimer);
            let tenantId = $('#billingHistoryModal').data('tenant-id');
            let tenantType = $('#billingHistoryModal').data('tenant-type');
            let search = $(this).val();
            
            window.billingSearchTimer = setTimeout(function () {
                loadBillingHistory(tenantId, tenantType, 1, search);
            }, 500);
        });

        $('#billingResetBtn').click(function () {

            $('#billingSearchInput').val('');

            let tenantId = $('#billingHistoryModal').data('tenant-id');
            let tenantType = $('#billingHistoryModal').data('tenant-type');

            loadBillingHistory(tenantId, tenantType, 1, '');

        });
        // ================== END BILLING HISTORY ==================
    </script>


    @endpush