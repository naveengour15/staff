@extends('servicecenter.engineer.layouts.app')
@section('title', 'Engineer Dashboard')
@section('page-title', 'Engineer Dashboard')
@section('page-sub', 'Overview for your engineering work')


@section('content')

    <div class="stat-row" id="a-stats">
        <div class="stat-card y">
            <div class="stat-label">Total Tickets</div>
            <div class="stat-val">{{ $totalTicket }}</div>
        </div>
        <div class="stat-card b">
            <div class="stat-label">Open Tickets</div>
            <div class="stat-val">{{ $pendingTicket }}</div>
        </div>
        <div class="stat-card g">
            <div class="stat-label">Closed Tickets</div>
            <div class="stat-val">{{ $closeTicket }}</div>
        </div>
        <div class="stat-card o">
            <div class="stat-label">Awaiting Engineer</div>
            <div class="stat-val">{{ $totalTicket }}</div>
        </div>

    </div>

    <div class="card">
        <div class="card-hdr">
            <div class="card-hdr-title">🎫 Recent Tickets</div>
            <a href="{{ route('service-center.engineer.tickets') }}" class="btn btn-outline btn-sm">
                View All →
            </a>
        </div>
        
        <div class="tbl-wrap">
            <table style="width:100%; border-collapse: collapse;">
                <thead>
                    <tr style="background:#f9fafb; text-align:left;">
                        <th style="padding:12px;">Ticket</th>
                        <th style="padding:12px;">Customer</th>
                        <th style="padding:12px;">Mobile</th>
                        <th style="padding:12px;">Service Center</th>
                        <th style="padding:12px;">Engineer</th>
                        <th style="padding:12px;">Priority</th>
                        <th style="padding:12px;">Status</th>
                        <th style="padding:12px;">Created</th>
                        <th style="padding:12px;" width="100">Actions</th>
                    </tr>
                </thead>
                <tbody id="tl-body">
                    @forelse($tickets as $ticket)
                        <tr style="border-bottom:1px solid var(--border, #e5e7eb);">
                            <td style="padding:12px;">
                                <strong>{{ $ticket->ticket_number }}</strong><br>
                                <small
                                    style="font-size:11px; color:var(--muted, #6b7280);">{{ $ticket->serial_no }}</small>
                            </td>
                            <td style="padding:12px;">{{ $ticket->customer_name }}</td>
                            <td style="padding:12px;">{{ $ticket->mobile_no }}</td>
                            <td style="padding:12px;">
                                @if ($ticket->serviceCenter)
                                    <span
                                        style="font-size:12px;">{{ Str::limit($ticket->serviceCenter->service_center_name, 25) }}</span>
                                @else
                                    <span style="color:var(--muted, #6b7280); font-size:12px;">— Unassigned —</span>
                                @endif
                            </td>
                            <td style="padding:12px;">
                                @if ($ticket->engineer)
                                    <span style="font-size:12px;">{{ $ticket->engineer->full_name ?? 'N/A' }}</span>
                                @else
                                    <span style="color:var(--muted, #6b7280); font-size:12px;">—</span>
                                @endif
                            </td>
                            <td style="padding:12px;">
                                @php
                                    $priority = $ticket->priority;
                                    $priorityConfig = [
                                        'Urgent' => ['bg' => '#fee2e2', 'color' => '#dc2626', 'label' => '⚡ Urgent'],
                                        'High' => ['bg' => '#ffedd5', 'color' => '#ea580c', 'label' => 'High'],
                                        'Medium' => ['bg' => '#fef3c7', 'color' => '#d97706', 'label' => 'Medium'],
                                        'Low' => ['bg' => '#f3f4f6', 'color' => '#6b7280', 'label' => 'Low'],
                                    ];
                                    $currentPriority = $priorityConfig[$priority] ?? [
                                        'bg' => '#f3f4f6',
                                        'color' => '#6b7280',
                                        'label' => $priority ?? 'N/A',
                                    ];
                                @endphp
                                <span
                                    style="background:{{ $currentPriority['bg'] }}; color:{{ $currentPriority['color'] }}; padding:3px 8px; border-radius:4px; font-size:11px; font-weight:600;">
                                    {{ $currentPriority['label'] }}
                                </span>
                            </td>
                            <td style="padding:12px;">
                                @php
                                    $status = strtolower($ticket->status);
                                    $statusConfig = [
                                        'open' => ['bg' => '#dbeafe', 'color' => '#2563eb', 'label' => 'Open'],
                                        'in_progress' => [
                                            'bg' => '#ffedd5',
                                            'color' => '#ea580c',
                                            'label' => 'In Progress',
                                        ],
                                        'resolved' => ['bg' => '#dcfce7', 'color' => '#16a34a', 'label' => 'Resolved'],
                                        'closed' => ['bg' => '#f3f4f6', 'color' => '#6b7280', 'label' => 'Closed'],
                                    ];
                                    $currentStatus = $statusConfig[$status] ?? [
                                        'bg' => '#f3f4f6',
                                        'color' => '#6b7280',
                                        'label' => ucfirst($status),
                                    ];
                                @endphp
                                <span
                                    style="background:{{ $currentStatus['bg'] }}; color:{{ $currentStatus['color'] }}; padding:3px 8px; border-radius:4px; font-size:11px; font-weight:600;">
                                    {{ $currentStatus['label'] }}
                                </span>
                            </td>
                            <td style="padding:12px; font-size:12px;">{{ $ticket->created_at->format('d M Y') }}</td>
                            <td style="padding:12px;">
                                <a href="{{ route('service-center.engineer.tickets.show', $ticket->id) }}"
                                    class="btn btn-outline btn-xs" title="View Details"
                                    style="padding:4px 8px; font-size:12px; text-decoration:none; display:inline-block; text-align:center; width: 100%;">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center; padding:40px; color:var(--muted, #6b7280);">
                                No tickets found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tickets->hasPages())
            <div class="card-footer" style="padding:15px;">
                {{ $tickets->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
    </div>

@endsection
