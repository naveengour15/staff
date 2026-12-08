@extends('layouts.admin')

@section('title', 'Action-Trail')
@section('page-title', 'Action-Trail')
@section('page-sub', 'All Action history maintain here')

@section('content')
 @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp

<style>

    .action-trail-filter-info{
        margin-bottom: 25px;
        border-radius: 12px;
        padding: 20px;
        background: var(--w);
        box-shadow: var(--shadow);
    }

    .action-trail-search-filter-box{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
    }

    .action-trail-filter-btn{
        display: flex;
        gap: 10px;
    }
    
    .action-trail-table-wrapper{
        overflow-x: auto;
    }

    .action-trail-table-wrapper table{
        min-width: 900px; /* apne hisab se adjust kar sakte ho */
        white-space: nowrap;
    }

    .search-input-box{
       display: flex;
        flex-direction: column;
        gap: 5px;
    }

        .search-box span{
        color:#888;
        margin-right:8px;
    }

    .search-box input[type="date"]{
        cursor:pointer;
    }

    .action-filter-inner .btn{
        height:37px;
        padding:0 18px;
        display:flex;
        align-items:center;
        justify-content:center;
    }

        .action-filter-inner{
        display:flex;
        align-items:end;
        gap:10px;
    }

    @media(max-width:1199px){
        .action-filter-inner {
           flex-wrap: wrap;
           justify-content: end;
        }
    }

    @media(max-width:991px){
        .action-trail-search-filter-box{
           grid-template-columns: repeat(3, 1fr);
         }
    }

    @media(max-width:768px){

        .action-filter-inner{
            flex-wrap:wrap;
            align-items:stretch;
            justify-content:end;
        }

        .search-box{
            width:100%;
        }
    }

    @media (max-width:767px){
        .action-trail-table-wrapper table{
            min-width: inherit;
        }
        .action-trail-table-wrapper tbody{
            display:flex !important;
            flex-direction:column;
            gap:16px;
        }

        .action-trail-table-wrapper table,
        .action-trail-table-wrapper thead,
        .action-trail-table-wrapper tbody,
        .action-trail-table-wrapper th,
        .action-trail-table-wrapper td,
        .action-trail-table-wrapper tr{
            display:block;
            width:100%;
        }

        .action-trail-table-wrapper thead{
            display:none;
        }

        .action-trail-table-wrapper tr{
            background:var(--w);
            border:1px solid #e5e7eb;
            border-radius:12px;
            padding:14px;
            box-shadow:0 2px 8px rgba(0,0,0,.05);
        }

        .action-trail-table-wrapper td{
            border:none !important;
            padding:10px 0;
            display:flex;
            justify-content:space-between;
            gap:12px;
            font-size:14px;
        }

        .action-trail-table-wrapper td::before{
            font-weight:600;
            color:#6b7280;
        }

        .action-trail-table-wrapper td:nth-child(1)::before{
            content:"Table Name";
        }

        .action-trail-table-wrapper td:nth-child(2)::before{
            content:"Action";
        }

        .action-trail-table-wrapper td:nth-child(3)::before{
            content:"ReferenceId";
        }

        .action-trail-table-wrapper td:nth-child(4){
            align-items:flex-start;
        }

        .action-trail-table-wrapper td:nth-child(4)::before{
            content:"Action By";
            margin-bottom:4px;
        }

        .action-trail-table-wrapper td:nth-child(5)::before{
            content:"Action Date";
        }

        .action-trail-table-wrapper td:nth-child(6)::before{
            content:"status";
        }

        .action-trail-table-wrapper td:nth-child(7)::before{
            content:"Details";
        }

        .card-02{
            background: transparent;
            box-shadow: none;
        }

        .action-trail-reference-id{
           text-align: right;
        }
    }

    @media(max-width:575px){
        .form-grid {
        grid-template-columns: 1fr;
        }
        .field.span2 {
            grid-column: span 1;
        }
        .action-trail-search-filter-box{
            grid-template-columns: repeat(1, 1fr);
        }

        .action-filter-inner .btn{
            width:50%;
        }

        .action-trail-filter-btn{
            width:100%;
        }

         .action-trail-filter-btn .btn{
            width:50%;
        }
    }

</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Action-Trail</h1>
  </div>
</div>

<div class="action-trail-filter-info">
    <form method="GET" action="{{ route($routePrefix.'.action-trail.index') }}" class="action-filter-box">
        <div class="action-filter-inner">
            <div class="action-trail-search-filter-box">
                <div class="search-input-box">
                    <label class="lbl">Search</label>
                    <input type="text"
                        name="table_name"
                        value="{{ request('table_name') }}"
                        placeholder="Table Name">
                </div>

                <div class="search-input-box">
                    <label class="lbl">Action</label>
                    <input type="text"
                        name="action"
                        value="{{ request('action') }}"
                        placeholder="Action">
                </div>

                <div class="search-input-box">
                    <label class="lbl">Reference Id</label>
                    <input type="text"
                        name="reference_id"
                        value="{{ request('reference_id') }}"
                        placeholder="Reference ID">
                </div>

                <div class="search-input-box">
                    <label class="lbl">Action By</label>
                    <input type="text"
                        name="updated_by"
                        value="{{ request('updated_by') }}"
                        placeholder="Action By">
                </div>

                <div class="search-input-box">
                    <label class="lbl">Date</label>
                    <input type="date" style="height: 37px"
                        name="action_date"
                        value="{{ request('action_date') }}">
                </div>
            </div>

            <div class="action-trail-filter-btn">
                <button type="submit" class="btn btn-primary">
                   Filter
                </button>

                <a href="{{ route($routePrefix.'.action-trail.index') }}"
                class="btn btn-outline">
                    Reset
                </a>
            </div>
        </div>

    </form>
</div>

<div class="card card-02">
    <div class="action-trail-table-wrapper">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Table Name</th>
                    <th>Action</th>
                    <th>ReferenceId</th>
                    <th>Action By</th>
                    <th>Action Date</th>
                    <th>status</th>
                    <th>Details</th>
                
                </tr>
            </thead>
            <tbody>
                @foreach($action_trails as $action)
                <tr>
                    <td>{{ $action->table_name }}</td>
                    <td>{{ $action->action }}</td>
                    {{-- <td>{{ $action->reference_id }}</td> --}}
                    <td>
                        <div class="action-trail-reference-id">
                        <strong>{{ $action->reference_id }}</strong>
                        @if($action->employee_name)
                            <br>
                            <small style="color: var(--muted); font-size: 11px;">
                                👤 {{ $action->employee_name }}
                            </small>
                        @endif
                        </div>
                    </td>
                    <td>{{ $action->user?->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($action->created_at)->format('d M Y , h:i A') }}</td>
                    <td>{{ $action->status }}</td>    
                    <td>
                        <button
                            class="btn btn-warning btn-sm"
                            onclick='OpenDetailsModal(
                                @json($action->old_details),
                                @json($action->details),
                                "{{ $action->table_name }}",
                                "{{ $action->action }}",
                                "{{ $action->reference_id }}"
                            )'>
                            Details
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
{{-- <div style="margin-top:18px;">

<div style="margin-top:18px;">
        {{ $action_trails->links() }}
    </div> --}}

{{-- ****common pagination start********** --}}
    <div class="pagination-section">
        @include('common.pagination.admin_pagination', ['pageData' => $action_trails])
    </div>
{{-- ****common pagination end*********** --}}    
   

{{-- ************** Action Details Modal ***************** --}}

<div id="detailsModal" class="custom-modal-overlay">

    <div class="custom-modal-box">

        <div class="modal-header-custom">
            <div>
                <h4 id="modalTitle" style="margin:0"></h4>
                <small id="modalReference"></small>
            </div>

            <button type="button" class="close-btn" onclick="closeDetailsModal()">
                ×
            </button>
        </div>

        <div class="modal-body-custom">

            <div class="details-column">
                <h5 class="details-heading old-heading">
                    Old Details
                </h5>

                <div id="oldDetails" style="padding:15px;"></div>
            </div>

            <div class="details-column">
                <h5 class="details-heading new-heading">
                    New Details
                </h5>

                <div id="newDetails" style="padding:15px;"></div>
            </div>

        </div>

    </div>

</div>

<style>

.custom-modal-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.55);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:99999;
    padding:20px;
}

.custom-modal-box{
    width:100%;
    max-width:1200px;
    max-height:90vh;
    background:#fff;
    border-radius:12px;
    overflow:hidden;
}

.modal-header-custom{
    padding:15px 20px;
    border-bottom:1px solid #e5e7eb;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.close-btn{
    border:none;
    background:none;
    font-size:28px;
    cursor:pointer;
}

.modal-body-custom{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    padding:20px;
    max-height:75vh;
    overflow:auto;
}

.details-column{
    border:1px solid #e5e7eb;
    border-radius:10px;
    overflow:hidden;
}

.details-heading{
    margin:0;
    padding:12px;
    color:#fff;
}

.old-heading{
    background:#dc3545;
}

.new-heading{
    background:#198754;
}

.audit-table{
    width:100%;
    border-collapse:collapse;
}

.audit-table td{
    border:1px solid #eee;
    padding:8px;
    vertical-align:top;
    word-break:break-word;
}

.audit-table td:first-child{
    width:40%;
    font-weight:600;
    background:#f8f9fa;
}

pre{
    margin:0;
    white-space:pre-wrap;
    word-break:break-word;
}

@media(max-width:768px){

    .modal-body-custom{
        grid-template-columns:1fr;
    }

}
</style>

<script>

function OpenDetailsModal(oldDetails, newDetails, tableName, action, referenceId)
{
    document.getElementById('modalTitle').innerHTML =
        tableName + ' (' + action + ')';

    document.getElementById('modalReference').innerHTML =
        'Reference ID : ' + referenceId;

    document.getElementById('oldDetails').innerHTML =
        buildTable(oldDetails);

    document.getElementById('newDetails').innerHTML =
        buildTable(newDetails);

    document.getElementById('detailsModal').style.display = 'flex';
}

function closeDetailsModal()
{
    document.getElementById('detailsModal').style.display = 'none';
}

window.addEventListener('click', function(e){

    const modal = document.getElementById('detailsModal');

    if(e.target === modal){
        closeDetailsModal();
    }

});

function buildTable(data)
{
    if(!data){
        return '<p>No Data Available</p>';
    }

    let html = '<table class="audit-table">';

    Object.keys(data).forEach(function(key){

        let value = data[key];

        if(
            key === 'created_at' ||
            key === 'updated_at' ||
            key === 'deleted_at'
        ){
            return;
        }

        if(typeof value === 'object' && value !== null){
            value = '<pre>' + JSON.stringify(value, null, 2) + '</pre>';
        }

        html += `
            <tr>
                <td>${formatKey(key)}</td>
                <td>${value ?? '-'}</td>
            </tr>
        `;
    });

    html += '</table>';

    return html;
}

function formatKey(key)
{
    return key
        .replace(/_/g,' ')
        .replace(/\b\w/g,function(l){
            return l.toUpperCase();
        });
}

</script>

{{-- ************** Action Details Modal End ***************** --}}


@endsection