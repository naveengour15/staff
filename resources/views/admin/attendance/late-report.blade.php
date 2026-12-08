@extends('layouts.admin')

@section('title', 'Late Report')
@section('page-title', 'Late Employees Report')
@section('page-sub', 'Track employee late records')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')

<style>
    .tracker-apply-btn{
        display: flex;
        gap: 10px;
        justify-content: end;
        align-items: end;
    }

    .track-filter-info-box{
        display:flex;
        gap:10px;
    }
       .late-tracker-filter{
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .tracker-apply-btn .apply-btn{
           padding: 11px 18px;
        }

    @media(max-width:575px){
        .late-tracker-filter{
            grid-template-columns: repeat(1, 1fr)
        }
        .late-tracker-filter .field{
            width:100%;
        }
        .track-filter-info-box{
          flex-wrap: wrap;
          display: block;
        }
        .tracker-apply-btn{
            margin-top: 10px;
        }
    }
</style>
     @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
<div class="page-hdr">
    <div class="page-hdr-left">
        <h1>Late Tracker</h1>
        <p>Top 10 Regular Late Employees ({{ $year }})</p>
    </div>

    <div>
         <a href="{{ route($routePrefix . '.reports.index') }}" class="btn btn-outline">← Back to Reports</a>
    </div>
</div>
  
{{-- FILTER --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-hdr">
        <span class="card-hdr-title">🔍 Filter</span>
    </div>

    <div class="card-body">
        <form method="GET">
            <div class="track-filter-info-box">
            <div class="late-tracker-filter">
                <div class="field">
                    <label class="lbl">Year</label>
                    <input type="number" name="year" value="{{ $year }}">
                </div>

                <div class="field">
                    <label class="lbl">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or Code">
                </div>
            </div>
                <div class="tracker-apply-btn">
                    <button class="btn btn-primary apply-btn">Apply</button>
                    <a href="{{ route("$routePrefix.attendance.late-report") }}" class="btn btn-outline">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

@php
    $firstHalf = ['January','February','March','April','May','June'];
    $secondHalf = ['July','August','September','October','November','December'];

    function getLate($months, $month) {
        return $months[$month]['late'] ?? 0;
    }
@endphp


<div class="card card-02">
    <div class="card-hdr">
        <span class="card-hdr-title">Records  ({{ $year }})</span>
    </div>

    <div class="card-body card-body-02">
        <div class="tbl-wrap late-tracker-table-box">
            <table class="late-tracker-table-wrapper">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Months (Jan - Jun)</th>
                        <th>Months (Jul - Dec)</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($records as $row)

                        @php
                            $emp = $row['employee'];
                            $months = $row['months'] ?? [];
                          
                             $overtimeCount = $row['overtime_count'] ?? 0;
                           
                               
                        @endphp

                        <tr>
                            {{-- EMPLOYEE --}}
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span class="av">{{ $emp->initials }}</span>
                                    <div>
                                        <div style="font-weight:600;">{{ $emp->full_name }}</div>
                                        <small style="color:#666;">{{ $emp->employee_code }}</small>
                                    </div>
                                </div>

                                {{-- TOTAL LATE --}}
                                <div style="margin-top:10px;">
                                    <span class="badge badge-red">
                                        Total Late: {{ $row['late_count'] }}
                                    </span>
                                </div>

                                {{--  TOTAL OVERTIME (NEW) --}}
                                <div style="margin-top:6px;">
                                    <span class="badge badge-blue">
                                        Overtime Hours: {{ $overtimeCount }}
                                    </span>
                                </div>
                            </td>

                            {{-- JAN - JUNE --}}
                            <td>
                                <table>
                                    @foreach ($firstHalf as $m)
                                        <tr>
                                            <td>{{ $m }}:</td>
                                            <td style="text-align:right;">
                                                @php $val = getLate($months, $m); 
                                                $ot = $months[$m]['overtime_count'] ?? 0;
                                                @endphp
                                                {{ $val }}<br>
                                                  Overtime : {{ $ot }} Hours
                                               
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </td>

                            {{-- JULY - DEC --}}
                            <td>
                                <table>
                                    @foreach ($secondHalf as $m)
                                        <tr>
                                            <td>{{ $m }}:</td>
                                            <td style="text-align:right;">
                                                @php $val = getLate($months, $m);
                                                 $ot = $months[$m]['overtime_count'] ?? 0;
                                                @endphp
                                                {{ $val }}<br>
                                                 Overtime : {{ $ot }} Hours
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </td>

                        </tr>

                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $records->appends(request()->query())->links() }}
        </div>
    </div>
</div>

@endsection