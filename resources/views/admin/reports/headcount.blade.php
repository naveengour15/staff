@extends('layouts.admin')

@section('title', 'Headcount Report')
@section('page-title', 'Headcount Report')
@section('page-sub', 'Department-wise employee distribution')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

<style>
    .head-count-search-filter-box{
        width: 100%;
        display: flex;
        align-items: flex-end;
        gap: 10px;
    }

    .head-count-search-filter-wrapper{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .head-count-filter-btn{
        display: flex;
        gap: 10px;
    }
    

    @media(max-width:575px){
        .head-count-search-filter-box {
           flex-direction: column;
        }
        .head-count-search-filter-wrapper {
            grid-template-columns: repeat(1, 1fr);
        }
        .head-count-filter-btn {
          width:100%;
        }
        .head-count-filter-btn .btn{
          width:50%;
        }
    }

</style>

@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Headcount Report</h1>
            <p>Employee distribution by department and status</p>
        </div>
        <a href="{{ route($routePrefix . '.reports.index') }}" class="btn btn-outline">← Back to Reports</a>
    </div>

      {{-- ── Filter Card ──────────────────────────────── --}}
    <div class="performance-card" style="margin-bottom: 25px; border-radius:12px; padding: 20px; background: var(--w); border-radius: var(--radius);
    box-shadow: var(--shadow);">
        <form method="GET" action="{{ route('admin.reports.headcount') }}">
            <div class="head-count-search-filter-box">
                <div class="head-count-search-filter-wrapper" style="align-items: flex-end;">
                    <div class="field">
                        <label class="lbl">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search Department Name....">
                    </div>

                    <div class="field">
                      <label class="lbl">Status</label>
                      <select name="status">
                            <option value="">All Status</option>

                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="probation" {{ request('status') == 'probation' ? 'selected' : '' }}>
                                Probation
                            </option>

                            <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>
                                Upcoming
                            </option>

                            <option value="notice_period" {{ request('status') == 'notice_period' ? 'selected' : '' }}>
                                Notice Period
                            </option>

                            <option value="exited" {{ request('status') == 'exited' ? 'selected' : '' }}>
                                Exited
                            </option>
                        </select>
                    </div>
                </div>
                <div class="head-count-filter-btn">
                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 39px; white-space:nowrap; justify-content: center;">
                        Filter
                    </button>
                    <a href="{{ route('admin.reports.headcount') }}" class="btn btn-outline"
                        style="width: 100%; height: 39px;  white-space:nowrap; justify-content: center;">
                        🧹 Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <div class="card card-02">
        <div class="card-hdr">
            <span class="card-hdr-title">Department-wise Headcount</span>
        </div>
        <div class="card-body">
            <div class="tbl-wrap headcount-report-table-box">
                <table class="headcount-report-table-wrapper">
                    <thead>                        
                        <tr>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Employee Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($headcount as $hc)
                            <tr>
                                <td><span class="badge badge-blue">{{ $hc->department }}</span></td>
                                <td>{{ ucfirst($hc->status) }}</td>
                                <td>{{ $hc->count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
