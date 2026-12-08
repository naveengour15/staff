@extends('layouts.admin')

@section('title', 'My Asset')
@section('page-title', 'My Asset')
@section('page-sub', 'My Asset')

@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>

        .asset-badge {
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .asset-assign {
            background: #d1ecf1;
            color: #0c5460;
        }

        .asset-accept {
            background: #d4edda;
            color: #155724;
        }

        .asset-submit {
            background: #fff3cd;
            color: #856404;
        }

        .action-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width:991px){

            .table-responsive table,
            .table-responsive thead,
            .table-responsive tbody,
            .table-responsive tr,
            .table-responsive td{
                display:block;
                width:100%;
            }

            .table-responsive thead{
                display:none;
            }

            .table-responsive tbody tr{
                border:1px solid #ddd;
                border-radius:10px;
                padding:12px;
                margin-bottom:15px;
                background:#fff;
            }

            .table-responsive tbody td{
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:15px;
                padding:8px 0;
                border:none !important;
            }

            .table-responsive tbody td::before{
                content:attr(data-label);
                font-weight:600;
                min-width:70px;
                flex-shrink:0;
            }

            .action-wrap .btn{
                width:100%;
            }
            .assets-name{
                text-align: end;
            }
             .my-assets-table{
                  padding: 10px;
             }
        }
        
        @media(max-width:768px) {

            /* .table-responsive {
                overflow-x: auto;
            }

            table {
                min-width: 700px;
            } */

        }
    </style>

    <div class="page-hdr">
        <h1>My Assets</h1>
    </div>

    <div class="card">

        <div class="table-responsive">

            <table class="table table-bordered my-assets-table">

                <thead>

                    <tr>

                        <th>Asset</th>
                        <th>Qty</th>
                        <th>Assign Date</th>
                        <th>Accept Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($assets as $employeeAssets)

                        @php

                            $first = $employeeAssets->first();

                            $hasAssigned = $employeeAssets->contains(function ($a) {
                                return $a->status == 'assigned';
                            });

                        @endphp

                        <tr>

                            {{-- EMPLOYEE --}}
                            {{-- <td>
                            {{ $first->employee->full_name ?? '-' }}
                        </td> --}}

                            {{-- ASSETS --}}
                            <td data-label="Asset">

                                {{-- @foreach ($employeeAssets as $item)

                                <div style="margin-bottom:10px;">

                                    {{ $item->asset->name ?? '-' }}

                                    @if ($item->status == 'submitted')

                                        <i class="fa-solid fa-circle-check"
                                            style="
                                                color:green;
                                                margin-left:6px;
                                            ">
                                        </i>

                                    @endif

                                </div>

                            @endforeach --}}

                            <div class="assets-name">
                                 @foreach ($employeeAssets as $item)
                                    <div style="margin-bottom:10px;">

                                        {{ $item->asset->name ?? '-' }}

                                          @if(!empty($item->display_value))
                                                - {{ $item->display_value }} 
                                            @endif

                                        {{-- SIRF SUBMITTED PAR TICK --}}
                                        @if ($item->status == 'submitted')
                                            <i class="fa-solid fa-circle-check"
                                                style="
                                                color:green;
                                                margin-left:6px;
                                                font-size:14px;
                                            ">
                                            </i>
                                        @endif

                                    </div>
                                @endforeach
                            </div>
                            </td>

                            {{-- QTY --}}
                            <td data-label="Qty">
                                <div>
                                    @foreach ($employeeAssets as $item)
                                        <div style="margin-bottom:10px;">

                                            {{ $item->qty ?? 0 }}

                                        </div>
                                    @endforeach

                                </div>
                               
                            </td>

                            {{-- ASSIGN DATE --}}
                            <td data-label="Assign Date">

                                {{-- @foreach ($employeeAssets as $item) --}}

                                <div style="margin-bottom:10px;">

                                    {{ $item->assign_date ? \Carbon\Carbon::parse($item->assign_date)->format('d M Y') : '-' }}

                                </div>

                                {{-- @endforeach --}}

                            </td>

                            {{-- ACCEPT DATE --}}
                            <td data-label="Accept Date">

                                {{-- @foreach ($employeeAssets as $item) --}}

                                <div style="margin-bottom:10px;">

                                    {{ $item->accept_date ? \Carbon\Carbon::parse($item->accept_date)->format('d M Y') : '-' }}

                                </div>

                                {{-- @endforeach --}}

                            </td>

                            {{-- STATUS --}}
                            {{-- <td>

                            @foreach ($employeeAssets as $item)

                                <div style="margin-bottom:10px;">

                                    @if ($item->status == 'assigned')

                                        <span class="asset-badge asset-assign">
                                            Assigned
                                        </span>

                                    @elseif($item->status == 'accepted')

                                        <span class="asset-badge asset-accept">
                                            Accepted
                                        </span>

                                    @elseif($item->status == 'submitted')

                                        <span class="asset-badge asset-submit">
                                            Submitted
                                        </span>

                                    @endif

                                </div>

                            @endforeach

                        </td> --}}

                            <td data-label="Status">

                                @php
                                    $status = $first->status;
                                @endphp

                                @if ($status == 'pending')
                                    <span class="asset-badge asset-pending">
                                        Pending
                                    </span>
                                @elseif($status == 'assigned')
                                    <span class="asset-badge asset-assign">
                                        Assigned
                                    </span>
                                @elseif($status == 'accepted')
                                    <span class="asset-badge asset-accept">
                                        Accepted
                                    </span>
                                @elseif($item->status == 'submitted')
                                    <span class="badge bg-warning">
                                        Submitted
                                    </span>
                                @else
                                    -
                                @endif

                            </td>

                            {{-- ACTION --}}
                            <td data-label="Action">

                                <div class="action-wrap">
                        
                            {{-- @if(\App\Helpers\PermissionHelper::checkPermission('asset-assign', 'edit'))  --}}
                                    @if ($hasAssigned)
                                        <form action="{{ route('staff.assets.accept', $first->employee_id) }}"
                                            method="POST">

                                            @csrf

                                            <button class="btn btn-success btn-sm">

                                                Accept All

                                            </button>

                                        </form>
                                    @else
                                        {{-- <span style="color:green;font-weight:600;">
                                        Completed
                                    </span> --}}

                                        @php
                                            $hasSubmitted = $employeeAssets->contains(function ($a) {
                                                return $a->status == 'submitted';
                                            });
                                        @endphp

                                        @if ($hasSubmitted)
                                            <span class="badge bg-warning">
                                                Submitted
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                Accepted
                                            </span>
                                        @endif
                                    @endif
                                    {{-- @endif --}}

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">

                                No Assets Assigned

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
