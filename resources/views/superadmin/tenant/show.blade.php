@extends('layouts.super_admin')
@section('title', 'tenant')
@section('page-title', 'Tenants')
@section('page-sub', 'All Records')
@section('content')
<style>
    .info-card{
        border: 1px solid #e5e9f2;
        border-radius: 12px;
        padding: 18px;
        background: var(--white);
        height: 100%;
        transition: all .3s;
    }

    .info-card:hover{
        box-shadow: 0 4px 20px rgba(0,0,0,.08);
    }

    .section-title{
        border-left: 4px solid #6576ff;
        padding-left: 12px;
        margin-bottom: 20px;
    }

    .profile-ud-list{
        display: grid;
        grid-template-columns: repeat(3,1fr);
        gap: 15px;
    }

    .profile-ud-item{
        margin-bottom: 0 !important;
    }

    .profile-ud{
        height: 100%;
        border: 1px solid #edf2f9;
        border-radius: 10px;
        padding: 12px 15px;
         background: var(--gray-01);
    }

    .profile-ud-label{
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #8094ae;
        margin-bottom: 6px;
        text-transform: uppercase;
    }

    .profile-ud-value{
        font-size: 14px;
        font-weight: 600;
        color: #364a63;
        word-break: break-word;
    }

    .doc-card{
        border: 1px solid #e5e9f2;
        border-radius: 12px;
        padding: 15px;
        text-align: center;
        background: var(--white);
    }

    .doc-card img{
        width: 100%;
        height: 140px;
        object-fit: contain;
        border-radius: 8px;
    }

    .badge-custom{
        background: #e9efff;
        color: #6576ff;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 12px;
    }

    .tenant-header{
        background: linear-gradient(135deg,#6576ff,#854fff);
        color: var(--white);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .tenant-header h3,
    .tenant-header p{
        color: var(--white);
        margin-bottom: 0;
    }

    .member-admin-box{
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .card-inner{
        padding: 20px 20px 20px 20px;
    }

    .member-admin-card-box .nk-block-head h5{
        margin-bottom: 10px;
         font-size: 18px;v
    }

/* responsive css start  */

@media(max-width:991px){
        .profile-ud-list{
        grid-template-columns: repeat(2,1fr);
    }
}

@media(max-width:575px){
        .profile-ud-list{
        grid-template-columns: repeat(1,1fr);
    }
}


</style>
    </style>
    <div class="nk-block-head nk-block-head-sm">
        <div class="nk-block-between member-admin-box g-3">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Member / <strong
                        class="text-primary small">{{ $user?->name . ' ' . $user?->surname }}</strong></h3>
            </div>
            <div class="nk-block-head-content">
              
                        @php
                            $page = request('staff_page')
                                ?? request('electronic_page')
                                ?? request('restaurant_page')
                                ?? request('appointment_page')
                                ?? request('quiz_page')
                                ?? 1;
                        @endphp
                        <a class="btn btn-sm btn-outline  bg-white d-none d-sm-inline-flex" href="{{ route('superadmin.tenant.index', [ 'tab' => $type, $type.'_page' => $page ]) }}">
                             <em class="icon ni ni-arrow-left"></em> <span>Back</span>
                        </a>
                       <a href="" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
            </div>
        </div>
    </div>
    <!-- .nk-block-head -->
    <div class="nk-block">
        <div class="card">
            <div class="card-aside-wrap">
                <div class="card-content">
                    {{-- <ul class="nav nav-tabs nav-tabs-mb-icon nav-tabs-card">
                        <li class="nav-item">
                            <a class="nav-link " href=""><em
                                    class="icon ni ni-user-circle"></em><span style="color: var(--black)">Retailer</span></a>
                        </li>

                    </ul> --}}
                    <!-- .nav-tabs -->
                    <div class="card-inner">
                        <div class="nk-block member-admin-card-box">
                            <div class="nk-block-head">
                                <h5 class="title">Retailer Information</h5>
                                <p style="margin-bottom: 10px; font-size:14px;">Complete details submitted by the retailer.</p>
                            </div>
                            <!-- .nk-block-head -->
                            <div class="profile-ud-list" style="margin-bottom: 20px;">

                                  @php
                                    $user = in_array($type, ['electronic', 'restaurant', 'appointment','quiz'])
                                        ? $tenant->user
                                        : $tenant->users;
                                @endphp
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Full Name</span>
                                        <span class="profile-ud-value">{{ $user?->name . ' ' . $user?->surname  ?? 'N/A'}}</span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Mobile</span>
                                        <span class="profile-ud-value">
                                            {{ $user->mobile_number ?? $user->mobile ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Email</span>
                                        <span class="profile-ud-value">{{ $user->email ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Business Name</span>
                                        <span class="profile-ud-value">{{ $tenant->name ?? 'N/A' }}</span>
                                    </div>
                                </div>


                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">GST Number</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->gstin ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">PAN Number</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->pan_number ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                @php
                                    $address = collect([
                                        $tenant->address ?? null,
                                        $tenant->city ?? null,
                                        $tenant->landmark ?? null,
                                        $tenant->state ?? null,
                                        $tenant->pincode ?? null,
                                    ])
                                        ->filter()
                                        ->implode(', ');
                                @endphp
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Address</span>
                                        <span class="profile-ud-value">

                                            {{-- {{ $user->tenant->address }}
                                            {{ $user->tenant->city }} {{ $user->tenant->landmark }}
                                            {{ $user->tenant->state }} {{ $user->tenant->pincode }} --}}
                                            {{ $address ?: 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Website </span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->website ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Website Theme Name</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->theme ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Domain</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->domain ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label"> Status</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->status ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Payment Status</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->payment_option ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Store Status</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->store_status ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <!-- .profile-ud-list -->
                        </div>

                        <!-- ================= BILLING ================= -->
                        <div class="nk-block member-admin-card-box">
                            <div class="nk-block-head">
                                <h5 class="title">Plan / Billing Details</h5>
                            </div>

                            <div class="profile-ud-list" style="margin-bottom: 20px;">

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Plan Name</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->latestBilling->plan_name ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Plan For</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->latestBilling->plan_for ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>


                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Plan Duration</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->latestBilling->plan_duration ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>


                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Paln Amount</span>
                                        <span class="profile-ud-value">
                                            ₹{{ $tenant->latestBilling->plan_amount ?? '0' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Offer Amount</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->latestBilling->offer_amount ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Payable Amount</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->latestBilling->payable_amount ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Payment Status</span>
                                        <span class="profile-ud-value">
                                            {{ $tenant->latestBilling->payment_status ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                {{-- @php
                                    $billing = optional($user->tenant)->latestBilling;
                                @endphp --}}

                                @php
                                    $tenantData = $tenant ?? ($user->tenant ?? null);
                                    $billing = optional($tenantData)->latestBilling;
                                @endphp

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">Start Date</span>
                                        <span class="profile-ud-value">

                                            

                                            {{ $billing && $billing->plan_start_date
                                                ? \Carbon\Carbon::parse($billing->plan_start_date)->format('d-m-Y')
                                                : 'N/A' }}

                                        </span>
                                    </div>
                                </div>

                                <div class="profile-ud-item">
                                    <div class="profile-ud wider">
                                        <span class="profile-ud-label">End Date</span>
                                        <span class="profile-ud-value">

                                          

                                            {{ $billing && $billing->plan_end_date
                                                ? \Carbon\Carbon::parse($billing->plan_end_date)->format('d-m-Y')
                                                : 'N/A' }}
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ================= CATEGORY & BRANDS ================= -->
                        {{-- <div class="nk-block">
                            <div class="nk-block-head">
                                <h5 class="title">Categories & Brands</h5>
                            </div>

                            <div class="profile-ud-list">

                                @forelse($categories as $category)
                                    @php
                                        $brands = $category->products->pluck('brand.name')->filter()->unique();
                                    @endphp

                                    @if ($brands->count())
                                        <div class="profile-ud-item">
                                            <div class="profile-ud wider">

                                                <!-- Category -->
                                                <span class="profile-ud-label fw-bold">
                                                    {{ $category->name }}
                                                </span>

                                                <!-- Brands -->
                                                <span class="profile-ud-value d-block mt-1">
                                                    @foreach ($brands as $brand)
                                                        <div>• {{ $brand }}</div>
                                                    @endforeach
                                                </span>

                                            </div>
                                        </div>
                                    @endif

                                @empty
                                    <span class="profile-ud-value">No Data Found</span>
                                @endforelse

                            </div>
                        </div> --}}

                           @if($type == 'electronic')

                            <div class="nk-block member-admin-card-box">
                                <div class="nk-block-head">
                                    <h5 class="title">Categories & Brands</h5>
                                </div>

                                <div class="profile-ud-list" style="margin-bottom: 20px;">

                                    @forelse($categories as $category)

                                        @php
                                            $brands = $category->products
                                                ->pluck('brand.name')
                                                ->filter()
                                                ->unique();
                                        @endphp

                                        @if($brands->count())
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">
                                                        {{ $category->name }}
                                                    </span>

                                                    <span class="profile-ud-value">
                                                        @foreach($brands as $brand)
                                                            <div>• {{ $brand }}</div>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>
                                        @endif

                                    @empty
                                        <span class="profile-ud-value">No Data Found</span>
                                    @endforelse

                                </div>
                            </div>

                            @endif

                            @if($type == 'restaurant')

                                    <div class="nk-block member-admin-card-box">
                                        <div class="nk-block-head">
                                            <h5 class="title">Categories & Menu Items</h5>
                                        </div>

                                        <div class="profile-ud-list" style="margin-bottom: 20px;">

                                            @forelse($categories as $category)

                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">

                                                        <span class="profile-ud-label">
                                                            {{ $category->name }}
                                                        </span>

                                                        <span class="profile-ud-value">
                                                            @foreach($category->items as $item)
                                                                <div>• {{ $item->name }}</div>
                                                            @endforeach
                                                        </span>

                                                    </div>
                                                </div>

                                            @empty
                                                <span class="profile-ud-value">No Data Found</span>
                                            @endforelse

                                        </div>
                                    </div>

                            @endif

                            @if($type == 'appointment')

                                <div class="nk-block member-admin-card-box">
                                    <div class="nk-block-head">
                                        <h5 class="title">Categories</h5>
                                    </div>

                                    <div class="profile-ud-list">

                                        @forelse($categories as $category)

                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">

                                                    <span class="profile-ud-label">
                                                        {{ $category->category_name }}
                                                    </span>

                                                    <span class="profile-ud-value">
                                                        Status : {{ $category->status ?? 'N/A' }}
                                                    </span>

                                                </div>
                                            </div>

                                        @empty
                                            <span class="profile-ud-value">No Category Found</span>
                                        @endforelse

                                    </div>
                                </div>

                            @endif


                        <!-- ================= DOCUMENTS ================= -->
                        <div class="nk-block member-admin-card-box">
                            <div class="nk-block-head">
                                <h5 class="title">Uploaded Documents</h5>
                            </div>

                            <div class="row g-3">

                                @php
                                    $docs = [
                                        'qr_code' => 'QR Code',
                                        'logo' => 'Business Logo (White)',
                                        'dark_logo' => 'Business Logo (Dark)',
                                        'favicon' => 'Favicon',
                                    ];
                                @endphp

                                @foreach ($docs as $field => $label)
                                    @if (!empty($tenant->$field))
                                        <div class="col-md-3 text-center">

                                            <span class="d-block mb-2 fw-bold text-muted">
                                                {{ $label }}
                                            </span>

                                            {{-- <a href="{{ imageUrl($tenant->$field) }}" target="_blank">
                                                <img src="{{ imageUrl($tenant->$field) }}" class="img-thumbnail"
                                                    style="height:120px; object-fit:contain;">
                                            </a> --}}
                                            <a href="{{ Storage::disk('s3')->url($tenant->$field) }}" target="_blank">
                                                <img src="{{ Storage::disk('s3')->url($tenant->$field) }}"
                                                    class="img-thumbnail"
                                                    style="height:120px; object-fit:contain;">
                                            </a>

                                        </div>
                                    @endif
                                @endforeach

                            </div>
                        </div>


                        <!-- .nk-block -->
                    </div>
                    <!-- .card-inner -->
                </div>

                <!-- .card-aside -->
            </div>
            <!-- .card-aside-wrap -->
        </div>
        <!-- .card -->
    </div>
    <!-- .nk-block -->
@endsection
