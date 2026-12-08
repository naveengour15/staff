@extends('layouts.admin')

@section('title', 'Billing')
@section('page-title', 'Billing')
@section('page-sub', 'Billing')

@section('content')
 <style>
        .btnboxall .btnboxall_innerbx_edit a{
           display: flex;
           gap: 5px;
           white-space: nowrap;
        }
        .main-wrap{
            overflow-y:auto;
        }
            /* DataTable Top Controls Responsive */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 12px;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            color: #344054;
            margin: 0;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 14px;
            background: #fff;
            outline: none;
            transition: 0.2s ease;
        }

        .dataTables_wrapper .dataTables_filter input {
            min-width: 240px;
        }

        .dataTables_wrapper .dataTables_length select:focus,
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #0d6efd;
            box-shadow: none;
        }

        /* Top Section Layout */
        .dataTables_wrapper .dt-top-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .pricing-section .card.popular {
            background: var(--k) !important;
            border-color: var(--y) !important;
        }
 
        .website_pricing .price{
            color: var(--k);
        }
        
        .pricing-section .card.popular .btn-primary {
            background:var(--k) !important;
            color: #000000 !important;
        }

        .billing-history-search-wrapper{
            width: 100%;
            /* max-width: 400px; */
            display: flex;
            margin-bottom: 20px;
            position: relative;
        }

        .search-icon-box {
         position: absolute;
        right: 0;
        width: 37px;
        height: 37px;
        border-radius: 8px;
        border-left: 1px solid var(--border);
        border-right: 0px;
        border-top: 0px;
        border-bottom: 0px;
        background: transparent;
        }

        .billing-history-search-bar{
             width: 50%;
        }

        .billing-history-search-box{
           width: 100%;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 10px;

        }

        .topbar{
             padding: 20px 28px;
        }

  
        @media (min-width:992px){
            .table-responsive{
                overflow-x:auto;
            }

            #productTable{
                min-width:1400px;
            }

            #productTable th,
            #productTable td{
                white-space:nowrap;
            }

                
            .pricing-section .card {
                padding: 20px;
            }

            #productTable,
            #productTable thead,
            #productTable tbody,
            #productTable th,
            #productTable td,
            #productTable tr{
                display:block;
                width:100%;
            }

            #productTable thead{
                display:none;
            }

            #productTable tbody{
                display:flex;
                flex-direction:column;
                gap:16px;
            }

            #productTable tbody tr{
                background:#fff;
                border:1px solid #e5e7eb;
                border-radius:14px;
                padding:14px;
                box-shadow:0 2px 10px rgba(0,0,0,0.05);
            }

            #productTable tbody td{
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:12px;
                padding:10px 0;
                border:none !important;
                border-bottom:1px dashed #e9ecef !important;
                text-align:right;
                white-space:normal !important;
            }

            #productTable tbody td:last-child{
                border-bottom:none !important;
            }

            #productTable tbody td::before{
                font-weight:700;
                color:#344054;
                text-align:left;
            }

            /* Labels */

            #productTable tbody td:nth-child(1)::before{
                content:"S.No";
            }

            #productTable tbody td:nth-child(2)::before{
                content:"Plan Name";
            }

            #productTable tbody td:nth-child(3)::before{
                content:"Plan Type";
            }

            #productTable tbody td:nth-child(4)::before{
                content:"Plan For";
            }

            #productTable tbody td:nth-child(5)::before{
                content:"Plan Amount";
            }

            #productTable tbody td:nth-child(6)::before{
                content:"Offer Amount";
            }

            #productTable tbody td:nth-child(7)::before{
                content:"Payable Amount";
            }

            #productTable tbody td:nth-child(8)::before{
                content:"Plan Start Date";
            }

            #productTable tbody td:nth-child(9)::before{
                content:"Plan End Date";
            }

            #productTable tbody td:nth-child(10)::before{
                content:"Action";
            }

            /* Action Button */

            #productTable tbody td:last-child{
                align-items:stretch;
            }

            #productTable tbody td:last-child a{
                width:100%;
                justify-content:center;
            }
        }

        @media(max-width:991px){
            .table-responsive table,
            .table-responsive thead,
            .table-responsive tbody,
            .table-responsive th,
            .table-responsive td,
            .table-responsive tr{
                display:block;
                width:100%;
            }

            .table-responsive thead{
                display:none;
            }

            .table-responsive tbody tr{
                background:#fff;
                border:1px solid #ddd;
                border-radius:10px;
                margin-bottom:15px;
                padding:12px;
            }

            .table-responsive tbody td{
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:10px;
                text-align:right;
                padding:8px 10px;
                border:none !important;
                border-bottom:1px solid #eee !important;
                font-size:13px;
                word-break:break-word;
            }

            .table-responsive tbody td:last-child{
                border-bottom:none !important;
            }

            .table-responsive tbody td::before{
                content:attr(data-label);
                font-weight:600;
                color:#000;
                text-align:left;
                white-space:nowrap;
            }

            .btnboxall{
                justify-content:flex-end;
            }
        }

        
        @media (max-width: 767px) {
            .pagination-wrapper{
                flex-direction: row;
                align-items: start;
            }
            .pricing-section .card.popular {
                transform: scale(1);
            }
        }

        @media (max-width: 575px) {
             .pricing-section .popular-badge {
                top: 10px !important;
                right: 10px !important;
                font-size: 8px !important;
            }
            .dataTables_wrapper .dt-top-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                width: 100%;
            }

            .dataTables_wrapper .dataTables_length label,
            .dataTables_wrapper .dataTables_filter label {
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .dataTables_wrapper .dataTables_length select,
            .dataTables_wrapper .dataTables_filter input {
                width: 100%;
                min-width: 100%;
            }

            .pricingsele {
                flex-wrap: wrap;
            }
            .pricingselesms {
                flex-wrap: wrap !important;
                 margin: 0 auto 30px auto !important;
             }
             .pricing-section .card h3 {
               font-size: 16px !important;
             }

             .billing-history-search-bar{
                width: 100%;
             }

             .billing-history-search-wrapper {
                width: 100%;
                max-width: inherit;
                margin-bottom: 0px;
            } 
        }

    </style>

  

    <div class="plans">

          @include('admin.common.pricingwebsite')

    </div>

    <!-- START: BILLING HISTORY SECTION -->
    <div class="tableview">
        <div class="card-header">
            <div class="row flex-between-center">
                <div class="page-hdr">
                    <div class="page-hdr-left">
                        <h1>Billing History</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="billing-history-box">
            <div id="tableExample3" data-list='{"valueNames":["plan","amount","type"]}'>
                <div class="card">
                    <div class="card-body">
                        <div class="billing-history-search-box onmobilefull">
                            <div class="billing-history-search-bar">
                                <form method="GET" style="width:100%;">
                                    <div class="billing-history-search-wrapper input-group">
                                        <input
                                            name="search"
                                            value="{{ request('search') }}"
                                            class="form-control form-control-sm"
                                            type="search"
                                            placeholder="Search..."
                                        >

                                        <button type="submit" class="input-group-text search-icon-box bg-transparent">
                                            <span class="fa fa-search fs-10 text-600"></span>
                                        </button>
                                        
                                    </div>
                                    
                                </form> 
                            </div>
                            <div class="billing-history-reset-btn">
                                  <a href="{{ route('admin.billing.index') }}" class="btn btn-outline">Reset</a>
                            </div>
                        </div>
                        
                        <div class="table-responsive scrollbar" style="margin-bottom: 20px;">
                            <table class="table table-bordered table-striped fs-10 mb-0"  id="">
                                <thead class="bg-200">
                                    <tr>
                                        <th>S.No</th>
                                        <th>Plan Name</th>
                                    
                                        <th>Plan Type</th>
                                        <th>Plan For</th>
                                        <th>Plan Amount</th>
                                        <th>Offer Amount</th>
                                        <th>Payable Amount</th>
                                        <th>Plan Start Date</th>
                                        <th>Plan End Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="list">
                                    @forelse($billings as $index => $billing)
                                        <tr>
                                            <td data-label="S.No">{{$loop->iteration  }}</td>
                                            <td data-label="Plan Name" class="plan">{{ $billing->plan_name ?? '-'}}</td>
                                        
                                            <td data-label="Plan Type" class="type">{{ $billing->plan_duration ?? '-'}}</td>
                                            <td data-label="Plan For" class="for">{{ $billing->plan_for ?? '-'}}</td>
                                            <td data-label="Plan Amount" class="prise">₹{{ number_format($billing->plan_amount, 2) }}</td>
                                            <td data-label="Offer Amount" class="discount">₹{{ number_format($billing->offer_amount, 2) }}</td>
                                            <td data-label="Payable Amount" class="payable">₹{{ number_format($billing->payable_amount, 2) }}</td>
                                            <td data-label="Plan Start Date">{{ $billing->plan_start_date ?? '-' }}</td>
                                            <td data-label="Plan End Date">{{ $billing->plan_end_date ?? '-' }}</td>
                                            <td data-label="Action" class="text-end">
                                            
                                                <div class="btnboxall">
                                                    <div class="btnboxall_innerbx_edit">
                                                        <a  class="btn btn-primary header-btn" style="white-space: nowrap;" href="{{ route('admin.billing.download',$billing->id) }}" >
                                                        <i class="fas fa-download fs-10"></i>
                                                        <div>Download Invoice</div>
                                                        </a>
                                                    </div>
                                                    </div>
                                                {{-- Action buttons if needed --}}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No Billing Records Found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- ****common pagination start********** --}}
                        <div class="pagination-section">
                            @include('common.pagination.admin_pagination', ['pageData' => $billings])
                        </div>
                        {{-- ****common pagination end*********** --}}
                     </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
$('.search').on('keyup', function () {
    let value = $(this).val().toLowerCase();
    $('tbody tr').filter(function () {
        $(this).toggle(
            $(this).text().toLowerCase().indexOf(value) > -1
        );

    });

});

</script>


