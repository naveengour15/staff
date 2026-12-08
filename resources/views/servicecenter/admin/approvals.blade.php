@extends('servicecenter.admin.layouts.app')

@section('title', 'Part Approvals')
@section('page-title', 'Part Approvals')
@section('page-sub', 'Warranty checks & replacement approvals')

@section('content')

<div class="alert alert-info">
    🛡️ Review warranty status and approve or reject part replacement requests raised by engineers.
</div>

<div class="card">
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>Ticket</th>
                    <th>Customer</th>
                    <th>Service Center</th>
                    <th>Engineer</th>
                    <th>Part Requested</th>
                    <th>Serial No.</th>
                    <th>Warranty</th>
                    <th>Requested On</th>
                    {{-- <th>Action</th> --}}
                </tr>
            </thead>

            <tbody>

                @forelse($data as $row)

                <tr>

                    <td>
                        {{ $row->ticket->ticket_number ?? '-' }}
                    </td>

                    <td>
                        {{ $row->ticket->customer_name ?? '-' }}
                    </td>

                    <td>
                        {{ $row->serviceCenter->service_center_name ?? '-' }}
                    </td>

                    <td>
                        {{ $row->engineer->full_name ?? '-' }}
                    </td>

                    <td>
                        {{ $row->part_name }}
                    </td>

                    <td>
                        {{ $row->serial_no }}
                    </td>

                    <td>
                        @if(strtolower($row->warranty) == 'yes')
                            <span class="badge bg-success">Yes</span>
                        @else
                            <span class="badge bg-danger">No</span>
                        @endif
                    </td>

                    <td>
                        {{ $row->created_at?->format('d M Y h:i A') }}
                    </td>

                    {{-- <td>
                        <a href="#" class="btn btn-sm btn-success">
                            Approve
                        </a>

                        <a href="#" class="btn btn-sm btn-danger">
                            Reject
                        </a>
                    </td> --}}

                </tr>

                @empty

                <tr>
                    <td colspan="9" class="text-center">
                        No Approval Requests Found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $data->links() }}
    </div>

</div>

@endsection