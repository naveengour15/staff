@extends('layouts.admin')

@section('title', 'Leave Tracker')
@section('page-title', 'Leave Tracker')
@section('page-sub', 'Tracker')

@section('content')

    <style>
        .select2-selection__rendered {
            background: var(--g1);
            border-radius: 7px;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1.5px solid var(--border) !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            display: flex;
            justify-content: start;
            align-items: center;
            padding: 4px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 6px !important;
        }

        /* Desktop */
        @media (min-width:992px){
            .tbl-wrap{
                overflow-x:auto;
            }

            .tbl-wrap table{
                min-width:1200px;
                width:100%;
            }
        }

        /* Mobile Card Layout */
        @media (max-width:991px){

            .tbl-wrap{
                overflow:hidden;
            }

            .tbl-wrap table,
            .tbl-wrap thead,
            .tbl-wrap tbody,
            .tbl-wrap tr,
            .tbl-wrap th,
            .tbl-wrap td{
                display:block;
                width:100%;
            }

            .tbl-wrap thead{
                display:none;
            }

            .tbl-wrap tbody tr{
                background:#fff;
                border:1px solid #e5e7eb;
                border-radius:12px;
                margin-bottom:15px;
                padding:12px;
                box-shadow:0 2px 8px rgba(0,0,0,.05);
            }

            .tbl-wrap tbody td{
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:12px;
                padding:8px 0;
                border:none;
                text-align:right;
                word-break:break-word;
            }

            .tbl-wrap tbody td::before{
                content:attr(data-label);
                font-weight:600;
                color:#555;
                min-width:80px;
                text-align:left;
            }

            /* Employee Section */
            .tbl-wrap tbody td:first-child{
                display:block;
                text-align:left;
                border-bottom:1px solid #eee;
                padding-bottom:10px;
                margin-bottom:8px;
            }

            .tbl-wrap tbody td:first-child::before{
                display:none;
            }

            /* Progress bar */
            .tbl-wrap tbody td:last-child{
                align-items:center;
            }

            .tbl-wrap tbody td:last-child > div{
                width:120px !important;
            }
        }

        @media(max-width:575px) {
            .attendance-record-box>div {
                width: 100%
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.span2 {
                grid-column: span 1;
            }

            .modal-footer {
                padding: 16px 12px;
            }
        }
    </style>


    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Leave Tracker</h1>
            <p>Manage employee leave tracker</p>
        </div>

    </div>

    <div class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.attendance.leave-tracker') }}"
                style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
                <div class="field" style="flex: 1; min-width: 200px;">
                    <label class="lbl">Search Name</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Employee name..."
                        class="form-control" style="width: 100%;.">
                </div>
               

                <div class="field" style="flex: 1; min-width: 150px;">
                    <label class="lbl">Departments</label>
                    <select name="department" class="form-control">
                        <option value="">All Departments</option>
                        @foreach ($departments as $id => $name)
                            <option value="{{ $id }}" {{ request('department') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field" style="flex: 1; min-width: 150px;">
                    <label class="lbl">Status</label>
                    <select name="status" class="form-control"
                        style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                       <option value="probation"
                        {{ request('status') == 'probation' ? 'selected' : '' }}>
                        Probation
                    </option>

                    <option value="notice_period"
                        {{ request('status') == 'notice_period' ? 'selected' : '' }}>
                        Notice Period
                    </option>

                    <option value="exited"
                        {{ request('status') == 'exited' ? 'selected' : '' }}>
                        Exited
                    </option>
                    </select>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.attendance.leave-tracker') }}" class="btn btn-outline"
                    >Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-hdr">
            {{-- <span class="card-hdr-title">Leave Requests ({{ $leaves->total() }})</span> --}}
        </div>
        <div class="card-body">
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>ID</th>
                            <th>Dept</th>
                            <th>Status</th>
                            <th>Joining Date</th>
                            <th>Carried Fwd</th>
                            <th>Total Entitled</th>
                            <th>Used</th>
                            <th>Pending</th>
                            <th>Balance</th>
                            <th>Bar</th>
                            {{-- <th>Actions</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                      @foreach($trackers as $tracker)
                            <tr>
                                <td data-label="Employee">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <span class="av">{{ $tracker->initials ?? 'U' }}</span>
                                        <div>
                                            <div style="font-weight:600;">  {{ $tracker->full_name ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                               
                                <td data-label="ID">{{ $tracker->employee_code ?? '-' }}</td>
                                <td data-label="Dept">{{ $tracker->department ?? '-' }}</td>
                                <td data-label="Status">{{$tracker->status ?? '-'}}</td>
                                <td data-label="Joining Date">{{ $tracker->date_of_joining?->format('d M Y') ?? '-' }}</td>

                                  <td data-label="Carried Fwd">{{ $tracker->carried_fwd }}</td>
                                  <td data-label="Total Entitled">{{ $tracker->total_entitled }}</td>
                                  <td data-label="Used"> {{ $tracker->used }}</td>
                                  <td data-label="Pending"> {{ $tracker->pending }}</td>

                                   {{-- Balance --}}
                                  {{-- <td>
                                      {{ ($tracker->total_entitled + $tracker->carried_fwd) - ($tracker->used + $tracker->pending) }}
                                  </td> --}}

                                   {{-- Balance --}}
                                    <td data-label="Balance">
                                        {{ $tracker->balance }}
                                    </td>

                                     {{-- <td>{{ ($tracker->total_entitled + $tracker->carried_fwd) - $tracker->used }} </td> --}}
                              
                                 

                                  {{-- Progress Bar --}}
                                    <td data-label="Bar">

                                        <div style="width:100px; background:#eee; border-radius:5px;">

                                            <div style="
                                                width:{{ $tracker->percent }}%;
                                                background:green;
                                                height:8px;
                                                border-radius:5px;
                                            "></div>

                                        </div>

                                        <small>
                                            {{ round($tracker->percent) }}% used
                                        </small>

                                    </td>

                             
                                 {{-- <td>
                                  <button class="btn btn-yellow btn-xs">Apply</button>
                              </td> --}}
                               
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:18px;">
                {{ $trackers ->links() }}
            </div>
        </div>
    </div>
@endsection
