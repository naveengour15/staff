@extends('superadmin.fsr.layouts.template')

@section('content')

<style>
    .content{
        padding: 0;
    }

    .content-box{
        padding: 24px;
    }

    .view-table-box{
        width:100%;
        overflow-x:auto;
        -webkit-overflow-scrolling:touch;
    }

    .view-table-wrapper{
        width:100%;
        min-width:900px;
        border-collapse:collapse;
    }

    /* ===============================
    Mobile (991px)
    =================================*/

    @media (max-width:991px){

    .view-table-box{
        overflow:visible;
    }

    .view-table-wrapper{
        min-width:100%;
    }

    .view-table-wrapper thead{
        display:none;
    }

    .view-table-wrapper,
    .view-table-wrapper tbody,
    .view-table-wrapper tr,
    .view-table-wrapper td{
        display:block;
        width:100%;
    }

    .view-table-wrapper tr{
        margin-bottom:18px;
        border:1px solid #e5e7eb;
        border-radius:10px;
        overflow:hidden;
        background:#fff;
        box-shadow:0 2px 8px rgba(0,0,0,.05);
    }

    .view-table-wrapper td{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:15px;
        padding:12px 15px;
        text-align:right;
        border-bottom:1px solid #f1f1f1;
    }

    .view-table-wrapper td:last-child{
        border-bottom:none;
    }

    .view-table-wrapper td::before{
        content:attr(data-label);
        font-weight:600;
        color:#374151;
        text-align:left;
        white-space:nowrap;
    }

    .view-table-wrapper td strong{
        margin-left:auto;
    }
    .card-02{
        background: transparent;
        border: none;
        padding: 0;
    }
}
</style>
@php
    $flTotal = $clients->sum(function ($client) {
        return (float) ($client->fl_balance ?? 0);
    });
 
    $antiTotal = $clients->sum(function ($client) {
        return (float) ($client->antitheft_balance ?? 0);
    });
 
    $appleTotal = $clients->sum(function ($client) {
        return (float) ($client->apple_balance ?? 0);
    });
 
    $flPlusTotal = $clients->sum(function ($client) {
        return (float) ($client->fl_plus_balance ?? 0);
    });
@endphp
 
    <div class="topbar">
        <!-- Mobile Hamburger -->
        <button class="btn btn-icon menu-toggle" onclick="openSidebar()">
            ☰
        </button>
 
        <span class="topbar-title" id="topbar-title"> Channel Balance</span>
        <div class="topbar-actions">
           <button
                type="button"
                class="btn btn-outline"
                onclick="window.history.back();">
                ← Back
            </button>
         
        </div>
    </div>  
 
    {{-- ===================== CLIENT LIST ===================== --}}
    <div class="content-box">
    <div class="card card-02">
        <div class="card-body p-0">
            <div class="view-table-box">
                <table class="table table-bordered table-striped mb-0 view-table-wrapper">
                    <thead class="table-primary">
                        <tr>
                            <th>Total</th>
                            <th>FL Balance</th>
                            <th>Anti Theft Total</th>
                            <th>Apple Total</th>
                            <th>FL Plus Total</th>
                        </tr>
                    </thead>
    
                    <tbody>
                        <tr>
                            <td data-label="Total"></td>
                            <td data-label="FL Balance"><strong>{{ number_format($flTotal,2) }}</strong></td>
                            <td data-label="Anti Theft"><strong>{{ number_format($antiTotal,2) }}</strong></td>
                            <td data-label="Apple"><strong>{{ number_format($appleTotal,2) }}</strong></td>
                            <td data-label="FL Plus"><strong>{{ number_format($flPlusTotal,2) }}</strong></td>
                        </tr>
                    </tbody>
                    <thead class="table-dark">
                        <tr>
                            <th>Full Name</th>
                            <th>FL Balance</th>
                            <th>Anti Theft</th>
                            <th>Apple</th>
                            <th>FL Plus</th>
                        </tr>
                    </thead>
    
                    <tbody id="channel-balance-body">
    
                    @forelse($clients as $client)
    
                        <tr>
                            <td data-label="Full Name">{{ $client->fullname }}</td>
    
                            <td data-label="FL Balance">
                                {{ number_format((float)($client->fl_balance ?? 0),2) }}
                            </td>
    
                            <td data-label="Anti Theft">
                                {{ number_format((float)($client->antitheft_balance ?? 0),2) }}
                            </td>
    
                            <td data-label="Apple">
                                {{ number_format((float)($client->apple_balance ?? 0),2) }}
                            </td>
    
                            <td data-label="FL Plus">
                                {{ number_format((float)($client->fl_plus_balance ?? 0),2) }}
                            </td>
    
                        </tr>
    
                    @empty
    
                        <tr>
                            <td colspan="5" class="text-center">
                                No Clients Found
                            </td>
                        </tr>
    
                    @endforelse
    
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


@endsection