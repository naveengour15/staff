@extends('layouts.admin')

@section('title', 'Audit Trail')
@section('page-title', 'Audit Trail')
@section('page-sub', 'Track all administrative actions and changes')

@section('content')
<style>
  @media (max-width:991px){
     .card-02{
        box-shadow: none;
        background: transparent;
     }

     .card-02 .card-hdr {
        padding: 0px;
        border-bottom:none;
     }

     .card-02 .card-hdr .card-hdr-title{
      margin-bottom: 20px;
     }

      .card-02 .card-body{
      padding: 0;
     }

    .audit-trail-table-wrapper,
    .audit-trail-table-wrapper tbody,
    .audit-trail-table-wrapper tr,
    .audit-trail-table-wrapper td{
        display:block;
        width:100%;
    }

    .audit-trail-table-wrapper thead{
        display:none;
    }

    .audit-trail-table-wrapper tr{
        margin-bottom:15px;
        padding:14px;
        border:1px solid #e5e7eb;
        border-radius:12px;
        background:#fff;
        box-shadow:0 2px 8px rgba(0,0,0,.05);
    }

    .audit-trail-table-wrapper td{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:15px;
        padding:8px 0;
        border:none;
        text-align:right;
        max-width:100% !important;
    }

    .audit-trail-table-wrapper td::before{
        content:attr(data-label);
        font-weight:600;
        color:#374151;
        text-align:left;
        flex-shrink:0;
    }

    .audit-trail-table-wrapper td[data-label="Details"]{
        align-items:flex-start;
        text-align:left;
    }

    .audit-trail-table-wrapper td[data-label="Details"]::before{
        margin-bottom:4px;
    }

    .audit-trail-table-wrapper td[data-label="User"]{
        align-items:flex-start;
    }

    .audit-trail-table-wrapper code{
        word-break:break-word;
    }
}
</style>
   @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Audit Trail</h1>
    <p>Complete history of administrative actions and system changes</p>
  </div>
  <a href="{{ route("$routePrefix.compliance.index") }}" class="btn btn-outline">← Back to Compliance</a>
</div>

<div class="card card-02">
  <div class="card-hdr">
    <span class="card-hdr-title">Audit Logs ({{ $logs->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap audit-trail-table-box">
      <table class="audit-trail-table-wrapper">
        <thead>
          <tr>
            <th>Timestamp</th>
            <th>User</th>
            <th>Action</th>
            <th>Model</th>
            <th>Model ID</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody>
          @foreach($logs as $log)
          <tr>
            <td data-label="Timestamp">{{ $log->performed_at?->format('d M Y, h:i A') ?? 'N/A' }}</td>
            <td data-label="User">
              <div>
              <div style="font-weight:600;">{{ $log->user_name ?? 'System' }}</div>
              <div style="font-size:11px;color:var(--muted);">ID: {{ $log->user_id ?? 'N/A' }}</div>
              </div>
            </td>
            <td data-label="Action"><span class="badge badge-blue">{{ $log->action ?? 'N/A' }}</span></td>
            <td data-label="Model"><code style="font-size:11px;">{{ $log->model ?? 'N/A' }}</code></td>
            <td data-label="Model ID"><code style="font-size:11px;">{{ $log->model_id ?? 'N/A' }}</code></td>
            <td data-label="Details" style="max-width:300px;word-wrap:break-word;">{{ $log->details ?? 'No details' }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $logs->links() }}
    </div>
  </div>
</div>
@endsection
