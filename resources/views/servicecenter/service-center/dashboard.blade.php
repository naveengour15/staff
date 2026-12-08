
@extends('servicecenter.service-center.layouts.app')
@section('title', 'Service Center Dashboard')
@section('page-title', 'Service Center Dashboard')
@section('page-sub', 'Overview for your service center')


@section('content')

  {{-- <div class="stat-row" id="a-stats">
    <div class="stat-card y">
      <div class="stat-label">Total Tickets</div>
      <div class="stat-val">10</div>
    </div>
    <div class="stat-card b">
      <div class="stat-label">Open Tickets</div>
      <div class="stat-val">10</div>
    </div>
    <div class="stat-card g">
      <div class="stat-label">Closed Tickets</div>
      <div class="stat-val">10</div>
    </div>
    <div class="stat-card o">
      <div class="stat-label">Awaiting Engineer</div>
      <div class="stat-val">10</div>
    </div>
    <div class="stat-card p">
      <div class="stat-label">My Engineers</div>
      <div class="stat-val">10</div>
    </div>
  </div>  --}}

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

  <div class="card">
    <div class="card-hdr">
      <div class="card-hdr-title">🎫 Recent Tickets</div>
      <a href="{{ route('service-center.sc.tickets') }}" class="btn btn-outline btn-sm">
          View All →
      </a>
    </div>
      <div class="tbl-wrap"><table>
          <thead><tr><th>Ticket</th><th>Customer</th><th>Service Center</th><th>Engineer</th><th>Status</th><th></th></tr></thead>
          <tbody>
              @forelse($tickets as $ticket)
              <tr>
                  <td>{{ $ticket->ticket_number }}</td>
                  <td>{{ $ticket->customer_name }}</td>
                  <td>{{ optional($ticket->serviceCenter)->service_center_name }}</td>
                  <td>{{ optional($ticket->engineer)->full_name ?? '-' }}</td>
                  <td>{{ $ticket->status }}</td>
                  <td>
                      <a href="{{ route('service-center.sc.tickets.show', $ticket->id) }}" class="btn btn-sm btn-primary">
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
        </table>
      </div>    
    </div>
  </div>

  @endsection