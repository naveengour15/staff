@extends('layouts.super_admin')
@section('title', 'Campaigns')
@section('page-title', 'Campaign Logs')
@section('page-sub', 'All Sent Campaigns')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
@php $routePrefix = 'superadmin'; @endphp

<style>
/* :root {
    --y:#F5C400;--yd:#C49A00;--yl:#FFFADC;--k:#0A0A0A;--k2:#141414;--w:#FFFFFF;
    --g1:#F5F4F0;--g2:#ECEAE3;--text:#1A1A1A;--muted:#7A7672;--border:#E0DDD5;
    --green:#1A9E5C;--greenl:#E6F7EE;--greend:#127240;--red:#D93B3B;--redl:#FDEAEA;
    --redd:#A02020;--blue:#2B5CE6;--bluel:#EBF0FF;--orange:#E07A00;--orangel:#FFF3E0;
    --radius:12px;--shadow:0 2px 14px rgba(0,0,0,.06);
} */
.stat-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
}
.section-title {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.table th, .table td {
    padding: 12px 15px;
    border-bottom: 1px solid var(--border-01);
    text-align: left;
    vertical-align: middle;
}
.table th {
    background: var(--black);
    color: var(--yellow);
    font-family: 'Syne', sans-serif;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.7px;
    text-transform: uppercase;
}
.table tbody tr { transition: background 0.15s; }
.table tbody tr:hover { background: #fafaf7; }
.badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    margin-right: 4px;
}
.bg-whatsapp { background: var(--green-02); color: var(--green-03); border: 1px solid #b8ebd2; }
.bg-sms { background: var(--orange-02); color: var(--orange-01); border: 1px solid #ffe1a6; }
.bg-email { background: var(--blue-02); color: var(--blue-01); border: 1px solid #c0d4ff; }
.bg-completed { background: var(--green-02); color: var(--green-03); }
.bg-running { background: var(--yl); color: var(--yellow-01); }
.bg-failed { background: var(--red-02); color: var(--red-03); }
/* .btn-sm {
    padding: 5px 10px;
    font-size: 11px;
    border-radius: 5px;
    text-decoration: none;
    border: 1.5px solid var(--blue-01);
    color: var(--blue-01);
    background: transparent;
    transition: all 0.15s;
} */
/* .btn-sm:hover {
    background: var(--blue-02);
} */
.alert-error {
    background: var(--red-02);
    color: var(--red-03);
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #f5c0c0;
}

.compagins-table-box{
    overflow-x:auto;
}

.compagins-table-wrapper{
    min-width:1000px;
}

@media (max-width:991px){

    .compagins-table-box{
        overflow-x:visible;
    }

    .compagins-table-wrapper{
        min-width:100%;
    }

    .compagins-table-wrapper,
    .compagins-table-wrapper tbody,
    .compagins-table-wrapper tr,
    .compagins-table-wrapper td{
        display:block;
        width:100%;
    }

    .compagins-table-wrapper thead{
        display:none;
    }

    .compagins-table-wrapper tr{
        border:1px solid #ddd;
        border-radius:10px;
        padding:15px;
        margin-bottom:15px;
        background:#fff;
    }

    .compagins-table-wrapper td{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:15px;
        padding:8px 0;
        border:none;
        text-align:right;
    }

    .compagins-table-wrapper td::before{
        content:attr(data-label);
        font-weight:600;
        min-width:90px;
        text-align:left;
    }

    .empty-campaign-row{
        display:block !important;
        text-align:center !important;
        padding:30px 15px !important;
    }

    .empty-campaign-row::before{
        display:none;
    }
}
</style>

@if(session('error'))
    <div class="alert-error">❌ {{ session('error') }}</div>
@endif

<div class="stat-card">
    <div class="section-title">All Campaigns</div>
    <div class="compagins-table-box" style="overflow-x: auto;">
        <table class="table compagins-table-wrapper">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Campaign</th>
                    <th>Template</th>
                    <th>Channel</th>
                    <th>Total</th>
                    <th>Sent</th>
                    <th>Failed</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($campaigns as $c)
                    <tr>
                        <td data-label="#">{{ $c->id }}</td>
                        <td data-label="Campaign"style="font-weight: 600;">{{ $c->name ?: 'Campaign #'.$c->id }}</td>
                        <td data-label="Template">{{ $c->tname ?? '—' }}</td>
                        <td data-label="Channel">
                            @foreach(explode(',', $c->channel) as $ch)
                                @php
                                    $cls = match(trim($ch)) {
                                        'whatsapp' => 'bg-whatsapp',
                                        'sms' => 'bg-sms',
                                        'email' => 'bg-email',
                                        default => ''
                                    };
                                @endphp
                                <span class="badge {{ $cls }}">{{ $ch }}</span>
                            @endforeach
                        </td>
                        <td data-label="Total">{{ $c->total_leads }}</td>
                        <td data-label="Sent" style="font-weight: 600; color: var(--green-03);">{{ $c->total_sent }}</td>
                        <td data-label="Failed"style="color: var(--red-03);">{{ $c->failed }}</td>
                        <td data-label="Status">
                            @php
                                $statusCls = match($c->status) {
                                    'completed' => 'bg-completed',
                                    'running' => 'bg-running',
                                    default => 'bg-failed'
                                };
                            @endphp
                            <span class="badge {{ $statusCls }}">{{ $c->status }}</span>
                        </td>
                        <td data-label="Date" style="font-size: 11.5px; color: var(--muted-01);">{{ \Carbon\Carbon::parse($c->created_at)->format('d M Y H:i') }}</td>
                        <td data-label="Action">
                            <a href="{{ route('superadmin.leads.campaign.detail', $c->id) }}" class="btn-sm">👁 View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="empty-campaign-row" style="text-align: center; color: var(--muted-01); padding: 30px;">
                            Abhi koi campaign nahi — <a href="{{ route('superadmin.leads.send') }}" style="color: var(--blue-01);">Send karo</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
