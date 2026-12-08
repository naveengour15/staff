@extends('layouts.super_admin')
@section('title', 'Campaign Detail')
@section('page-title', 'Campaign Detail')
@section('page-sub', $campaign->name ?: '#'.$campaign->id)
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
@php $routePrefix = 'superadmin'; @endphp

<style>
/* :root {
    --y:#F5C400;
    --yd:#C49A00;
    --yl:#FFFADC;
    --k:#0A0A0A;
    --k2:#141414;
    --w:#FFFFFF;
    --g1:#F5F4F0;
    --g2:#ECEAE3;
    --text:#1A1A1A;
    --muted:#7A7672;
    --border:#E0DDD5;
    --green:#1A9E5C;
    --greenl:#E6F7EE;
    --greend:#127240;
    --red:#D93B3B;
    --redl:#FDEAEA;
    --redd:#A02020;
    --blue:#2B5CE6;
    --bluel:#EBF0FF;
    --orange:#E07A00;
    --orangel:#FFF3E0;
    --radius:12px;
    --shadow:0 2px 14px rgba(0,0,0,.06);
} */


.stat-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
    height: 100%;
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
.stat-box {
    text-align: center;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid var(--border-01);
}
.stat-primary { background: var(--blue-02); border-color: #c0d4ff; }
.stat-success { background: var(--green-02); border-color: #b8ebd2; }
.stat-danger { background: var(--red-02); border-color: #f5c0c0; }
.stat-warning { background: var(--yl); border-color: #ffe1a6; }

.stat-val { font-size: 28px; font-weight: 800; font-family: 'Syne', sans-serif; }
.stat-label { font-size: 11px; font-weight: 600; text-transform: uppercase; margin-top: 4px; color: var(--muted-01); }

.info-table { width: 100%; font-size: 13px; }
.info-table td { padding: 8px 0; border-bottom: 1px dashed var(--border-01); }
.info-table td:first-child { color: var(--muted-01); width: 35%; }
.info-table td:last-child { font-weight: 600; }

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

.progress-bar-container { background: var(--gray-02); border-radius: 99px; height: 12px; overflow: hidden; margin-bottom: 8px; }
.progress-bar { background: var(--green-03); height: 100%; }

.table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
.table th, .table td { padding: 10px; border-bottom: 1px solid var(--border-01); text-align: left; }
.table th { background: var(--gray-01); font-weight: 600; color: var(--muted-01); font-size: 10.5px; text-transform: uppercase; position: sticky; top: 0; z-index: 10; }

.btn-back { display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 6px; font-size: 12px; border: 1.5px solid var(--border-01); background: var(--white); color: var(--text-01); text-decoration: none; transition: 0.15s; }
.btn-back:hover { background: var(--gray-01); }
</style>

<!-- Stats Row -->
<div class="row" style="display: flex; flex-wrap: wrap; margin: -10px; margin-bottom: 10px;">
    <div class="col-sm-3" style="width: 25%; padding: 10px;">
        <div class="stat-box stat-primary">
            <div class="stat-val" style="color: var(--blue-01);">{{ $totalCount }}</div>
            <div class="stat-label">Total Leads</div>
        </div>
    </div>
    <div class="col-sm-3" style="width: 25%; padding: 10px;">
        <div class="stat-box stat-success">
            <div class="stat-val" style="color: var(--green-03);">{{ $sentCount }}</div>
            <div class="stat-label">Sent</div>
        </div>
    </div>
    <div class="col-sm-3" style="width: 25%; padding: 10px;">
        <div class="stat-box stat-danger">
            <div class="stat-val" style="color: var(--red-03);">{{ $failedCount }}</div>
            <div class="stat-label">Failed</div>
        </div>
    </div>
    <div class="col-sm-3" style="width: 25%; padding: 10px;">
        <div class="stat-box stat-warning">
            <div class="stat-val" style="color: var(--yellow-01);">{{ $successRate }}%</div>
            <div class="stat-label">Success Rate</div>
        </div>
    </div>
</div>

<div class="row" style="display: flex; flex-wrap: wrap; margin: -10px;">
    
    <!-- Campaign Info -->
    <div class="col-lg-4" style="width: 33.33%; padding: 10px;">
        <div class="stat-card" style="margin-bottom: 20px; height: auto;">
            <div class="section-title">ℹ️ Campaign Info</div>
            <table class="info-table">
                <tr><td>Name</td><td>{{ $campaign->name ?: '#'.$campaign->id }}</td></tr>
                <tr><td>Template</td><td>{{ $campaign->tname ?? '—' }}</td></tr>
                <tr><td>Channel</td><td>
                    @foreach(explode(',', $campaign->channel) as $ch)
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
                </td></tr>
                <tr><td>Status</td><td>
                    @php
                        $statusCls = match($campaign->status) {
                            'completed' => 'bg-completed',
                            'running' => 'bg-running',
                            default => 'bg-failed'
                        };
                    @endphp
                    <span class="badge {{ $statusCls }}">{{ $campaign->status }}</span>
                </td></tr>
                <tr><td style="border:none;">Created At</td><td style="border:none;">{{ \Carbon\Carbon::parse($campaign->created_at)->format('d M Y H:i') }}</td></tr>
            </table>
        </div>

        <!-- Progress -->
        <div class="stat-card" style="height: auto;">
            <div class="section-title" style="margin-bottom: 10px;">📈 Progress</div>
            <div class="progress-bar-container">
                <div class="progress-bar" style="width: {{ $successRate }}%;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--muted-01); font-weight: 600;">
                <span style="color: var(--green-03);">{{ $sentCount }} sent</span>
                <span>{{ $successRate }}%</span>
                <span style="color: var(--red-03);">{{ $failedCount }} failed</span>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="col-lg-8" style="width: 66.66%; padding: 10px;">
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div class="section-title" style="margin: 0;">Send Logs</div>
                <a href="{{ route('superadmin.leads.campaigns') }}" class="btn-back">⬅ Back</a>
            </div>

            <div style="max-height: 500px; overflow-y: auto; border: 1px solid var(--border-01); border-radius: 8px;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Business / Contact</th>
                            <th>Contact Info</th>
                            <th>Channel</th>
                            <th>Status</th>
                            <th>Error</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>
                                    <div style="font-weight: 600;">{{ $log->business_name ?: $log->contact_name ?: '—' }}</div>
                                    <div style="font-size: 11px; color: var(--muted-01);">{{ $log->city }}</div>
                                </td>
                                <td>
                                    <div>{{ $log->phone ?: '—' }}</div>
                                    <div style="font-size: 11px; color: var(--muted-01);">{{ $log->email }}</div>
                                </td>
                                <td>
                                    @php
                                        $chCls = match($log->channel) {
                                            'whatsapp' => 'color: var(--green-03); font-weight: 600;',
                                            'sms' => 'color: var(--orange-01); font-weight: 600;',
                                            'email' => 'color: var(--blue-01); font-weight: 600;',
                                            default => ''
                                        };
                                        $icon = match($log->channel) {
                                            'whatsapp' => '💬',
                                            'sms' => '📱',
                                            'email' => '📧',
                                            default => ''
                                        };
                                    @endphp
                                    <span style="{{ $chCls }}">{{ $icon }} {{ ucfirst($log->channel) }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusCls = match($log->status) {
                                            'sent' => 'bg-completed',
                                            'failed' => 'bg-failed',
                                            default => 'bg-running'
                                        };
                                    @endphp
                                    <span class="badge {{ $statusCls }}">{{ $log->status }}</span>
                                </td>
                                <td>
                                    @if($log->error_msg)
                                        <div style="color: var(--red-03); font-size: 11px; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $log->error_msg }}">
                                            {{ $log->error_msg }}
                                        </div>
                                    @else
                                        <span style="color: var(--muted-01);">—</span>
                                    @endif
                                </td>
                                <td style="font-size: 11.5px; color: var(--muted-01);">{{ \Carbon\Carbon::parse($log->created_at)->format('H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--muted-01); padding: 30px;">Koi logs nahi mile</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection
