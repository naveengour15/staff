@extends('layouts.admin')

@section('title', 'Clients')
@section('page-title', 'Clients')
@section('page-sub', 'View and track your clients requests')

@section('content')

    <style>
        @media (max-width: 767px) {

            .tbl-wrap table thead {
                display: none;
            }

            .tbl-wrap table,
            .tbl-wrap table tbody,
            .tbl-wrap table tr,
            .tbl-wrap table td {
                display: block;
                width: 100%;
            }

            .tbl-wrap table tr {
                background: #fff;
                border-radius: 10px;
                padding: 12px;
                margin-bottom: 15px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }

            .tbl-wrap table td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                padding: 8px 0;
                font-size: 13px;
                border-bottom: 1px solid #eee;
                gap: 10px;
            }

            .tbl-wrap table td:last-child {
                border-bottom: none;
            }

            .tbl-wrap table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #666;
                min-width: 110px;
            }

            .tbl-wrap table td>* {
                text-align: right;
            }

            /* special handling */
            .tbl-wrap table td[data-label="Actions"] {
                /* flex-direction: column; */
                align-items: flex-start;
            }

            .tbl-wrap table td[data-label="Actions"]>* {
                text-align: left;
            }


            .form-grid {
                display: grid;
                grid-template-columns: 1fr;
                gap: 14px;
            }
        }

        @media(max-width:575px) {
            .modal-body {
                padding: 14px;
            }

            .modal-footer {
                padding: 16px 14px;
            }

            .btn {
                padding: 9px 14px;
            }
        }
    </style>


    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Clients</h1>
            <p>Apply for Clients and track your Clients requests</p>
        </div>
        <button class="btn btn-yellow" onclick="openModal('addClientModal')">+ Add Client</button>
    </div>


    <div class="card">
        <div class="card-hdr">
            <span class="card-hdr-title">My Clients ()</span>
        </div>
        <div class="card-body">
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Mobile.No</th>
                            <th>Business Type</th>
                            <th>Plan</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    {{-- <tbody>
         
          <tr>
            <td colspan="7" style="text-align:center;padding:30px;color:var(--muted);">
             No clients found. Click "Add Client" to create a new client.
            </td>
          </tr>
         
        </tbody> --}}

                    <tbody>
                        @forelse($clients as $client)
                            <tr>
                                <td data-label="Name">{{ $client->name ?? '-' }}</td>
                                <td data-label="Mobile No">{{ $client->phone ?? '-' }}</td>
                                <td data-label="Business Type">{{ $client->business_type ?? '-' }}</td>
                                <td data-label="Plan">{{ $client->latestBilling->plan_name ?? 'No Plan' }}</td>
                                <td data-label="Status">
                                    @if ($client->status == 'active')
                                        <span class="badge badge-green">Approved</span>
                                    @else
                                        <span class="badge badge-yellow">Pending</span>
                                    @endif
                                </td>


                                <td data-label="Actions">
                                    <a href="{{ route('staff.clients.view-client', 1) }}" class="btn btn-outline btn-xs">
                                        View
                                    </a>
                                    {{-- <a href="{{ route('staff.clients.view-client', $client->id) }}"
                                            class="btn btn-outline btn-xs">
                                            View
                                        </a> --}}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;">No Clients Found</td>
                            </tr>
                        @endforelse


                    </tbody>
                </table>
            </div>


            <div class="modal-overlay" id="addClientModal">
                <div class="modal">
                    <div class="modal-hdr">
                        <h3>Add Client</h3>
                        <span class="modal-close" onclick="closeModal('addClientModal')">×</span>
                    </div>
                    <form method="POST" action="http://localhost/staff/public/admin/attendance/leaves/apply">
                        <input type="hidden" name="_token" value="sgIXdficsB6vX6dEJHYoKmbMw9dsaAPVsEbjTjCR"
                            autocomplete="off">
                        <div class="modal-body">
                            <div class="form-grid">
                                <div class="field">
                                    <label class="lbl">Name</label>
                                    <input type="text" placeholder="Name">
                                </div>
                                <div class="field">
                                    <label class="lbl">Mobile No</label>
                                    <input type="tel" placeholder="Number">
                                </div>
                                <div class="field">
                                    <label class="lbl">Business Type</label>
                                    <select name="type" required="">
                                        <option value="casual">Casual</option>
                                        <option value="sick">Sick</option>
                                        <option value="privilege">Privilege</option>
                                        <option value="medical">Medical</option>
                                        <option value="unpaid">Unpaid</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label class="lbl">Plan</label>
                                    <select name="type" required="">
                                        <option value="casual">Casual</option>
                                        <option value="sick">Sick</option>
                                        <option value="privilege">Privilege</option>
                                        <option value="medical">Medical</option>
                                        <option value="unpaid">Unpaid</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline"
                                onclick="closeModal('addClientModal')">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Client</button>
                        </div>
                    </form>
                </div>
            </div>


        @endsection
