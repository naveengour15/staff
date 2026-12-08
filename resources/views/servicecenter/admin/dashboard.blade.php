@extends('servicecenter.admin.layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-sub', 'Full network overview & tracking')

@section('topbar-action')
 
<a class="btn btn-yellow btn-sm" href="{{ route('admin.dashboard') }}">
    <i class="ti ti-download"></i> Admin Staff
</a>
@endsection
@section('content')

<style>
  .recent-ticket-card-box{
      display:grid;
      grid-template-columns:1.3fr 1fr;
      gap:16px;
  }

  @media(max-width:991px){
    .recent-ticket-card-box {
        grid-template-columns: 1fr;
    }
    .ticket-card{
      margin-bottom: 0px;
    }
    .service-center-table-wrapper{
        width:100%;
        border-collapse:collapse;
        padding: 10px;
    }

    .service-center-table-wrapper thead{
        display:none;
    }

    .service-center-table-wrapper,
    .service-center-table-wrapper tbody,
    .service-center-table-wrapper tr,
    .service-center-table-wrapper td{
        display:block;
        width:100%;
    }

    .service-center-table-wrapper tr{
        background:#fff;
        border:1px solid #e5e7eb;
        border-radius:12px;
        margin-bottom:18px;
        overflow:hidden;
        box-shadow:0 3px 10px rgba(0,0,0,.08);
    }

    .service-center-table-wrapper td{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:12px 15px;
        border-bottom:1px solid #f1f1f1;
        text-align:right;
        font-size:14px;
    }

    .service-center-table-wrapper td:last-child{
        border-bottom:none;
    }

    .service-center-table-wrapper td::before{
        content:attr(data-label);
        font-weight:600;
        color:#222;
        text-align:left;
    }

    .recent-ticket-table-wrapper{
        width:100%;
        border-collapse:collapse;
        padding: 10px;
    }

    .recent-ticket-table-wrapper thead{
        display:none;
    }

    .recent-ticket-table-wrapper,
    .recent-ticket-table-wrapper tbody,
    .recent-ticket-table-wrapper tr,
    .recent-ticket-table-wrapper td{
        display:block;
        width:100%;
    }

    .recent-ticket-table-wrapper tr{
        background:#fff;
        border:1px solid #e5e7eb;
        border-radius:12px;
        margin-bottom:18px;
        overflow:hidden;
        box-shadow:0 3px 10px rgba(0,0,0,.08);
    }

    .recent-ticket-table-wrapper td{
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:15px;
        padding:12px 15px;
        border-bottom:1px solid #f1f1f1;
        text-align:right;
        font-size:14px;
    }

    .recent-ticket-table-wrapper td:last-child{
        border-bottom:none;
    }

    .recent-ticket-table-wrapper td::before{
        content:attr(data-label);
        font-weight:600;
        color:#222;
        text-align:left;
    }

    .recent-ticket-table-wrapper td:last-child .btn{
        margin-left:auto;
    }

    .recent-ticket-table-wrapper .text-center{
        display:block;
        text-align:center !important;
    }

  }
</style>



  <div class="stat-row" id="a-stats">
    <div class="stat-card y">
      <div class="stat-label">Total Tickets</div>
      <div class="stat-val">{{ $totalTickets }}</div>
    </div>
    <div class="stat-card b">
      <div class="stat-label">Open Tickets</div>
      <div class="stat-val">{{ $openTickets }}</div>
    </div>
    <div class="stat-card g">
      <div class="stat-label">Closed Tickets</div>
      <div class="stat-val">{{ $closedTickets }}</div>
    </div>
    <div class="stat-card o">
      <div class="stat-label">Awaiting Engineer</div>
      <div class="stat-val">{{ $awaitingEngineer }}</div>
    </div>
    <div class="stat-card p">
      <div class="stat-label">My Engineers</div>
      <div class="stat-val">{{ $engineersCount }}</div>
    </div>
  </div>

  <div class="recent-ticket-card-box">
    <div class="card ticket-card">
      <div class="card-hdr"><div class="card-hdr-title">🎫 Recent Tickets</div>
        <a href="{{ route('service-center.admin.tickets') }}" class="btn btn-outline btn-sm">
            View All →
        </a>
      </div>
      <div class="tbl-wrap recent-ticket-table-box">
        <table class="recent-ticket-table-wrapper">
        <thead>
          <tr>
            <th>Ticket</th>
            <th>Customer</th>
            <th>Service Center</th>
            <th>Engineer</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
            <tr>
                <td data-label="Ticket">{{ $ticket->ticket_number }}</td>
                <td data-label="Customer">{{ $ticket->customer_name ?? '-' }}</td>
                <td data-label="Service Center">{{ $ticket->serviceCenter->service_center_name ?? '-' }}</td>
                <td data-label="Engineer">{{ $ticket->engineer->full_name ?? '-' }}</td>
                <td data-label="Status">{{ $ticket->status }}</td>
                <td data-label="Action">
                    <a href="{{ route('service-center.admin.tickets.show',$ticket->id) }}"
                      class="btn btn-sm btn-outline-primary">
                        View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No tickets found.</td>
            </tr>
            @endforelse
            </tbody>
      </table></div>
    </div>
    <div class="card">
      <div class="card-hdr"><div class="card-hdr-title">🛡️ Awaiting Part Approval</div><button class="btn btn-outline btn-sm" onclick="showScreen('a-approvals')">View All →</button></div>
      <div class="card-body" id="a-pending-approvals" style="padding:0;"></div>
    </div>
  </div>
  <div class="card">
    <div class="card-hdr"><div class="card-hdr-title">🏢 Service Center Performance</div></div>
    <div class="tbl-wrap service-center-table-box">
      <table class="service-center-table-wrapper">
      <thead>
        <tr>
          <th>Service Center</th>
          <th>City</th>
          <th>Engineers</th>
          <th>Open Tickets</th>
          <th>Closed Tickets</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
          @forelse($serviceCenters as $center)
          <tr>
              <td data-label="Service Center">{{ $center->service_center_name }}</td>
              <td data-label="City">{{ $center->cityData->name }}</td>
              <td data-label="Engineers">{{ $center->engineers_count }}</td>
              <td data-label="Open Tickets">{{ $center->open_tickets }}</td>
              <td data-label="Closed Tickets">{{ $center->closed_tickets }}</td>
              <td data-label="Total">{{ $center->total_tickets }}</td>
          </tr>
          @empty
          <tr>
              <td colspan="6" class="text-center">No records found.</td>
          </tr>
          @endforelse
          </tbody>
    </table></div>
  </div>

  @endsection