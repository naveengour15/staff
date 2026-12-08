@extends('layouts.admin')

@section('title', 'Setting')
@section('page-title', 'Setting')
@section('page-sub', 'Setting')

@section('content')

    <style>
        .settings-wrap {
            display: flex;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            min-height: 500px;
        }

        .settings-sidebar {
            width: 250px;
            border-right: 1px solid #e5e7eb;
            background: #fafafa;
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .settings-tab {
            width: 100%;
            padding: 15px 20px;
            border: none;
            text-align: left;
            cursor: pointer;
            border-radius: 8px;
            border: 1px solid var(--border);
            font-weight: 600;
            transition: .3s;
            background: var(--g1);
        }

        .card-body-02{
            padding: 10px 20px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sticky-sidebar.setting-edit-img-upload {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .input-field{
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .settings-tab:hover {
            background: #f3f4f6;
        }

        .settings-tab.active {
            background: var(--k2);
            color: var(--w);
        }

        .settings-content {
            flex: 1;
            padding: 10px;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        .profile-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 25px;
        }

        .profile-section-title {
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--k);
        }

        .info-item {
            display: flex;
            margin-bottom: 12px;
        }

        .info-label {
            width: 180px;
            font-weight: 600;
            /* color: var(--k); */
            font-size: 14px;
        }

        .info-value {
            flex: 1;
            /* color: var(--k); */
            font-size: 14px;
        }

        .info-value a {
            text-decoration: none;
        }

        .settings-content {
            background: #fff;
        }

        .modal-input-form-box {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .modal-input-form-box .modal-input-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .modal {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: none;
        }


        .card-box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .setting-policy-input-box {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .setting-policy-input-box .input-field-box {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .ck-editor,
        .ck-editor__main,
        .ck-content {
            width: 100% !important;
            max-width: 100%;
        }

        .ck-editor__editable {
            overflow-wrap: break-word;
            word-break: break-word;
        }

        .card,
        .card-box {
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }

        .settings-content {
            flex: 1;
            min-width: 0;
        }

        .policy-form-box {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .policy-form-box .input-field-box {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .card-box-2 {
            margin-top: 20px;
        }

        .policy-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .policy-tab {
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            background: #f1f1f1;
        }

        .policy-tab.active {
            background: var(--g1);
            color: #e5c11f;
        }

        .policy-tab-pane {
            display: none;
        }

        .policy-tab-pane.active {
            display: block;
        }

        .ck-editor__editable {
            min-height: 150px !important;
        }

        .panel-form-grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:20px;
        }

        .panel-form-grid .full-width{
            grid-column:1 / -1;
        }

        .panel-form-grid .input-field-box{
            display:flex;
            flex-direction:column;
            gap:8px;
        }
        
        .basic-info-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }


        @media(max-width:991px) {
            .settings-wrap {
                flex-direction: column;
            }

            .settings-sidebar {
                width: 100%;
                flex-direction: row;
            }

            .settings-tab {
                width: 50%;
                justify-content: center;
                display: flex;
            }

             .settings-sidebar{
                width: 100%;
                flex-direction: row;
                flex-wrap: wrap;
                gap: 10px;
            }

            .settings-tab{
                width: calc(50% - 5px);
                display: flex;
                justify-content: center;
                align-items: center;
                text-align: center;
            }

            .settings-content{
                width: 100%;
            }
            .profile-section-title {
                font-size: 16px;
            }
        }

        @media(max-width:768px){
            .panel-form-grid{
                grid-template-columns:1fr;
                gap: 6px;
            }

            .panel-form-grid .full-width{
                grid-column:auto;
            }
        }

        @media (max-width: 575px) {
            .sticky-sidebar.setting-edit-img-upload {
                grid-template-columns: repeat(1, 1fr);
                gap: 0px;
            }
            .card-box-02{
                border: none;
                background: none;
                border: none;
            }

            .modal-02{
                border: none;
                background: none;
                border: none;
            }

            .modal-02 .modal-body{
                padding: 0px;
            }

            .modal-content-02 .card-hdr-title{
                margin-bottom: 16px;
            }

            .modal-footer {
                padding: 10px 0px;
                border-top: none;
            }

            .modal-content-02{
                border: none;
                background: none;
                border: none;
            }

            .modal-content-02 .card-hdr{
                padding: 0px;
                border-bottom: none;
            }


            .card-box-02 .card-hdr{
                padding: 0px;
                border-bottom: none;
            }

            .card-box-02 .card-hdr-title{
                margin-bottom: 20px;
            }

            .card-box-02 .card-body{
                padding: 0px;
            }

            .basic-info-form {
                grid-template-columns: repeat(1, 1fr) !important;
            }

            .settings-sidebar {
                flex-direction: column;
            }

            .settings-tab {
                width: 100%;
                font-size: 12px;
            }

            .info-label {
                width: 140px;
                font-size: 14px;
            }

            .info-value {
                font-size: 14px;
            }

            .profile-card {
                padding: 0px;
                border: none;

            }

            .settings-content {
                padding: 10px;
            }
        }

    </style>

    

    <div class="settings-wrap">

        <!-- Left Side Tabs -->
        <div class="settings-sidebar">

            <button class="settings-tab {{ session('active_tab','panel') == 'panel' ? 'active' :'' }}" onclick="openTab(event,'panel')"> Panel Setting</button>
        
            <button class="settings-tab {{ session('active_tab') == 'general' ? 'active' : '' }}" onclick="openTab(event,'general')">Profile Update </button>

            <button class="settings-tab {{ session('active_tab') == 'company' ? 'active' : '' }}" onclick="openTab(event,'company')">Change Password</button>

            <button class="settings-tab {{ session('active_tab') == 'terms' ? 'active' : '' }}"onclick="openTab(event,'terms')">Terms & Conditions </button>

            <button class="settings-tab {{ session('active_tab') == 'rulebook' ? 'active' : '' }}"onclick="openTab(event,'rulebook')">Official Rule Book & Code of Conduct </button>

            <button class="settings-tab {{ session('active_tab') == 'posh' ? 'active' : '' }}"onclick="openTab(event,'posh')"> Posh Policy </button>

            <button class="settings-tab {{ session('active_tab') == 'travel' ? 'active' : '' }}"onclick="openTab(event,'travel')"> Travel Allowance Policy </button>
                
            <button class="settings-tab {{ session('active_tab') == 'offer-letter' ? 'active' : '' }}" onclick="openTab(event,'offer-letter')"> Offer Letter</button>

            <button class="settings-tab {{ session('active_tab') == 'salary-slip' ? 'active' : '' }}" onclick="openTab(event,'salary-slip')"> Salary Slip</button>

        </div>

        {{-- password --}}

        <div class="card-header">
            <div class="row align-items-center">
            </div>
        </div>
        <!-- Right Side Content -->
        <div class="settings-content">


              {{-- Panel Setting  --}}
         
            <div id="panel" class="tab-pane {{ session('active_tab','panel') == 'panel' ? 'active' : '' }}">
                <div class="card-box card-box-02">

                    <div class="card-hdr">
                        <span class="card-hdr-title">Panel Setting</span>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('admin.setting.panel.update') }}" method="POST">
                            @csrf

                            {{-- <div class="policy-form-box">

                                {{-- Paid Leave --}
                                <div class="input-field-box">
                                    <label class="form-label">
                                        Paid Leave <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="form-control"
                                        name="paid"
                                        value="{{ old('paid',$tenant->paid) }}">

                                    @error('paid')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror

                                   
                                </div>
                             

                                {{-- Prefix --}
                                <div class="input-field-box">
                                    <label class="form-label">
                                        Business Prefix
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="prefix"
                                        value="{{ old('prefix',$tenant->prefix) }}">

                                    @error('prefix')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Half Day --}
                                <div class="input-field-box">
                                    <label class="form-label">
                                        Half Day Time
                                    </label>

                                     <input
                                        type="text"
                                        class="form-control"
                                        name="half_day_time"
                                        value="{{ old('half_day_time',$tenant->half_day_time) }}"> 

                                            
                                    @error('half_day_time')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Full Day --}
                                <div class="input-field-box">
                                    <label class="form-label">
                                        Full Day Time
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="full_day_time"
                                        value="{{ old('full_day_time',$tenant->full_day_time) }}">

                                    @error('full_day_time')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Max Paid Leave --}
                                <div class="input-field-box">
                                     <label class="form-label">
                                        Max Paid Leave Apply
                                    </label>

                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="form-control"
                                        name="max_paid_leave_apply"
                                        value="{{ old('max_paid_leave_apply',$tenant->max_paid_leave_apply) }}">

                                    @error('max_paid_leave_apply')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="text-end">
                                    <button class="btn btn-primary">
                                        Update
                                    </button>
                                </div>

                            </div> --}}

                            <div class="panel-form-grid">

                                {{-- Business Prefix (Full Width) --}}
                                <div class="input-field-box full-width">
                                    <label class="form-label">Business Prefix</label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="prefix"
                                        value="{{ old('prefix',$tenant->prefix) }}">

                                    @error('prefix')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Paid Leave --}}
                                <div class="input-field-box">
                                    <label class="form-label">
                                        Paid Leave <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        name="paid"
                                        value="{{ old('paid',$tenant->paid) }}">
                                </div>

                                {{-- Max Paid Leave Apply --}}
                                <div class="input-field-box">
                                    <label class="form-label">Max Paid Leave Apply</label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        name="max_paid_leave_apply"
                                        value="{{ old('max_paid_leave_apply',$tenant->max_paid_leave_apply) }}">
                                </div>

                                {{-- Half Day --}}
                                <div class="input-field-box">
                                    <label class="form-label">Half Day Time</label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="half_day_time"
                                        value="{{ old('half_day_time',$tenant->half_day_time) }}">
                                </div>

                                {{-- Full Day --}}
                                <div class="input-field-box">
                                    <label class="form-label">Full Day Time</label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="full_day_time"
                                        value="{{ old('full_day_time',$tenant->full_day_time) }}">
                                </div>

                            </div>

                           <br>

                            <div class="text-end mt-3">
                                <button class="btn btn-primary">Update</button>
                            </div>

                        </form>

                    </div>

                </div>

            </div>

        
    
            <div id="general"class="tab-pane {{ session('active_tab') == 'general' ? 'active' : '' }}">
             <div class="profile-card">
                <div id="profileView">
                    <div class="row">
       
                        <!-- Left -->
                        <div class="col-md-6">
                            <div class="page-hdr">
                                <div class="profile-section-title">
                                    Account Information
                                </div>
                                <div>
                                 {{-- <a class="btn btn-primary BlueBtn" href="{{ route('admin.setting.profile.edit') }}">
                                        <span class="fas fa-pencil-alt fs-11 me-1"></span>Update details</a> --}}
                                        <button type="button" class="btn btn-primary BlueBtn" onclick="showProfileEdit()"><span class="fas fa-pencil-alt fs-11 me-1"></span> Update Details</button> 
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Business Name</div>
                                <div class="info-value">{{ $tenant->name }}</div>
                            </div>

                            {{-- <div class="info-item">
                                <div class="info-label">Prefix</div>
                                <div class="info-value">{{ $tenant->prefix }}</div>
                            </div> --}}

                            <div class="info-item">
                                <div class="info-label">Contact Email</div>
                                <div class="info-value">{{ $tenant->email }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Contact Number</div>
                                <div class="info-value">+91 {{ $tenant->phone }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Pan Number</div>
                                <div class="info-value">{{ $tenant->pan_number ?: '-' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">GST Number</div>
                                <div class="info-value">{{ $tenant->gstin ?: '-' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Domain</div>
                                <div class="info-value">{{ $tenant->domain }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Sub Domain</div>
                                <div class="info-value">{{ $tenant->sub_domain }}</div>
                            </div>

                        </div>

                        <!-- Right -->
                        <div class="col-md-6" style="margin-top: 30px;">

                            <div class="profile-section-title" style="margin-bottom:16px;">
                                Billing Information
                            </div>

                            <div class="info-item">
                                <div class="info-label">Address</div>
                                <div class="info-value">{{ $tenant->address ?: '-' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Landmark</div>
                                <div class="info-value">{{ $tenant->landmark ?: '-' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">City</div>
                                <div class="info-value">{{ $tenant->city ?: '-' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Pincode</div>
                                <div class="info-value">{{ $tenant->pincode ?: '-' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">State</div>
                                <div class="info-value">{{ $tenant->state ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="profileEdit" style="display:none;">

                    <form action="{{ route('admin.setting.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                          <div class="mobHed_one  mb-3 mt-3">
                            <div class="card">
                                <div class="card-hdr" style="flex-wrap: wrap; gap:10px;">
                                    <span class="card-hdr-title">Edit  Profile</span>
                                </div>
                            </div>
                        </div> 

                        <div class="setting-edit-info-box">
                            <div class="setting-edit-inner-box">
                                <div class="card mb-3">
                                    <div class="card-header bg-body-tertiary">
                                        <div class="card-hdr">
                                            <span class="card-hdr-title">Basic information</span>
                                        </div>
                                    </div>
                                    <div class="card-body card-body-02">
                                        <div class="basic-info-form">
                                            <div class="input-field">
                                                <label class="form-label" for="name">Business Name</label>
                                                <input class="form-control" name="name" value="{{ old('name', $tenant->name) }}" id="name" type="text" disabled/>
                                                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                        
                                            <div class="input-field">
                                                <label class="form-label" for="email">Contact Email</label>
                                                <input class="form-control" name="email" value="{{ old('email', $tenant->email) }}" id="email" type="text" disabled/>
                                                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="input-field">
                                                <label class="form-label" for="phone">Contact Number</label>
                                                <input class="form-control" name="phone" value="{{ old('phone', $tenant->phone) }}" id="phone" type="text" disabled/>
                                                @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="card mb-3">
                                    <div class="card-header bg-body-tertiary">
                                        <div class="card-hdr">
                                            <span class="card-hdr-title">Tax Information</span>
                                        </div>
                                    </div>
                                    <div class="card-body card-body-02">
                                        <div class="basic-info-form">
                                            <div class="input-field">
                                                <label class="form-label" for="gstin">GST Number</label>
                                                <input class="form-control" name="gstin" value="{{ old('name', $tenant->gstin) }}" id="gstin" type="text" />
                                                @error('gstin') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="input-field">
                                                <label class="form-label" for="pan_number">Pan Number</label>
                                                <input class="form-control" name="pan_number" value="{{ old('pan_number', $tenant->pan_number) }}" id="pan_number" type="text" />
                                                @error('pan_number') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="card mb-3">
                                    <div class="card-header bg-body-tertiary">
                                        <div class="card-hdr">
                                            <span class="card-hdr-title">Address</span>
                                        </div>
                                    </div>
                                    <div class="card-body card-body-02">
                                        <div class="input-field">
                                                <label class="form-label" for="title">Address</label>
                                                <textarea class="form-control" name="address" rows="3">{{ old('address', $tenant->address) }}</textarea>
                                                @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                        <div class="basic-info-form">
                                            <div class="input-field">
                                                <label class="form-label" for="landmark">Landmark</label>
                                                <input class="form-control" name="landmark" value="{{ old('landmark', $tenant->landmark) }}" id="landmark" type="text" />
                                                @error('landmark') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="input-field">
                                                <label class="form-label" for="title">Pin Code</label>
                                                <input class="form-control" name="pincode" value="{{ old('pincode', $tenant->pincode) }}" id="pincode" type="text" />
                                                @error('pincode') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="input-field">
                                                <label class="form-label" for="title">City</label>
                                                <input class="form-control" name="city" value="{{ old('city', $tenant->city) }}" id="city" type="text" />
                                                @error('city') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="input-field">
                                                <label class="form-label" for="title">State</label>
                                                <input class="form-control" name="state" value="{{ old('state', $tenant->state) }}" id="state" type="text" />
                                                @error('state') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="setting-edit-inner-box">
                                <div class="sticky-sidebar setting-edit-img-upload">
                                    <div class="card image-upload-box">
                                        <div class="card-header bg-body-tertiary">
                                            <div class="card-hdr">
                                                <span class="card-hdr-title">Business Logo White</span>
                                            </div>
                                        </div>
                                        <div class="card-body card-body-02">
                                            <label class="form-label upload-label" style="margin-bottom: 6px;" for="images">Logo Uploads</label>
                                        
                                            <label for="choose-file" id="img-preview" style="cursor:pointer;display:block;">
                                                    <img
                                                        src="{{ $tenant->logo ? Storage::disk('s3')->url($tenant->logo) : asset('assets/images/no-image.png') }}"
                                                        id="myimage"
                                                        style="max-width:200px;border:1px solid #ddd;padding:5px;">
                                                </label>

                                                <input type="file" name="images" id="choose-file" class="d-none" accept="image/*">

                                        </div>
                                    </div> 
                                    <div class="card image-upload-box">
                                        <div class="card-header bg-body-tertiary">
                                            <div class="card-hdr">
                                                <span class="card-hdr-title">Business Logo Dark</span>
                                            </div>
                                        </div>
                                        <div class="card-body card-body-02">
                                            <label class="form-label upload-label" for="images">Logo Uploads</label>
                                            <label for="darklogo-choose-file" id="darklogo-img-preview" style="cursor:pointer;display:block;">
                                                    <img src="{{ $tenant->dark_logo ? Storage::disk('s3')->url($tenant->dark_logo) : asset('assets/images/no-image.png') }}" id="darklogo" style="max-width:200px;border:1px solid #ddd;padding:5px;">
                                            </label>
                                            <input type="file" name="dark_logo" id="darklogo-choose-file" class="d-none" accept="image/*">
                                        </div>
                                    </div>

                                    <div class="card image-upload-box">
                                        <div class="card-header bg-body-tertiary">
                                          <div class="card-hdr">
                                                <span class="card-hdr-title">Favicon Upload</span>
                                            </div>
                                        </div>
                                        <div class="card-body card-body-02">
                                            <label class="form-label upload-label" for="faviconimage">Favicon Upload</label>
                                            <label for="favicon-choose-file" id="favicon-img-preview" style="cursor:pointer;display:block;">
                                                <img  src="{{ $tenant->favicon ? Storage::disk('s3')->url($tenant->favicon) : asset('assets/images/no-image.png') }}" id="favicon" style="max-width:200px;border:1px solid #ddd;padding:5px;">
                                            </label>

                                            <input type="file" name="favicon" id="favicon-choose-file" class="d-none" accept="image/*">

                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <button class="btn btn-primary">
                                Save
                            </button>

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="hideProfileEdit()">
                                Cancel
                            </button>
                        </div>

                    </form>

                </div>
             </div>
            </div>

           
             <div id="company" class="tab-pane {{ session('active_tab') == 'company' ? 'active' : '' }}">
                <!-- Change Password Modal -->
                <div class="modal modal-02 fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('admin.setting.change-password') }}" method="POST">
                            @csrf
                            <div class="modal-content modal-content-02">
                                <div class="modal-header">
                                    <div class="card-hdr">
                                        <span class="card-hdr-title" id="changePasswordModalLabel">Change Password</span>
                                    </div>
                                    {{-- <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5> --}}
                                    {{-- <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button> --}}
                                </div>
                                <div class="modal-body">
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <div class="modal-input-form-box">
                                        <div class="modal-input-field">
                                            <label for="old_password" class="form-label">Old Password</label>
                                            <input type="password" class="form-control" id="old_password"
                                                name="old_password" required>
                                        </div>
                                        <div class="modal-input-field">
                                            <label for="new_password" class="form-label">New Password</label>
                                            <input type="password" class="form-control" id="new_password"
                                                name="new_password" required>
                                        </div>
                                        <div class="modal-input-field">
                                            <label for="new_password_confirmation" class="form-label">Confirm New
                                                Password</label>
                                            <input type="password" class="form-control" id="new_password_confirmation"
                                                name="new_password_confirmation" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="{{ route('admin.setting.index') }}" class="btn btn-outline">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update Password</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

           {{-- term condition --}}
            <div id="terms" class="tab-pane {{ session('active_tab') == 'terms' ? 'active' : '' }}">

                <div class="card-box card-box-02">

                    <div class="card-hdr">
                        <span class="card-hdr-title">Terms & Conditions</span>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('admin.setting.policy.save') }}" method="POST">
                            @csrf

                            <input type="hidden" name="slug" value="terms-conditions">

                            <div class="policy-form-box">

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Title <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                        name="title"
                                        class="form-control"
                                        value="{{ old('title', $termsPolicy->title ?? '') }}"
                                        required>
                                </div>

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Slug
                                    </label>

                                    <input type="text"
                                        class="form-control"
                                        value="terms-conditions"
                                        disabled>
                                </div>

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Description <span class="text-danger">*</span>
                                    </label>

                                    <textarea name="description"
                                            id="editor_terms"
                                            class="form-control"
                                            rows="10">{{ old('description', $termsPolicy->description ?? '') }}</textarea>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        Update Policy
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

           {{--  Official Rule Book & Code of Conduct --}}
             <div id="rulebook" class="tab-pane {{ session('active_tab') == 'rulebook' ? 'active' : '' }}">

                <div class="card-box card-box-02">

                    <div class="card-hdr">
                           <span class="card-hdr-title">Official Rule Book & Code of Conduct</span>
                        </div>

                    <div class="card-body">

                        <form action="{{ route('admin.setting.policy.save') }}" method="POST">
                            @csrf

                           <input type="hidden" name="slug" value="official-rule-book-code-of-conduct">
                            <div class="policy-form-box">

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Title <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                        name="title"
                                        class="form-control"
                                       value="{{ old('title', $ruleBookPolicy->title ?? '') }}"
                                        required>
                                </div>

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Slug
                                    </label>

                                    <input type="text"
                                        class="form-control"
                                       value="official-rule-book-code-of-conduct"
                                        disabled>
                                </div>

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Description <span class="text-danger">*</span>
                                    </label>

                                   <textarea
                                        id="editor_rule"
                                        name="description">{{ old('description', $ruleBookPolicy->description ?? '') }}</textarea>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        Update Policy
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

           {{-- POSH Policy --}}
             <div id="posh" class="tab-pane {{ session('active_tab') == 'posh' ? 'active' : '' }}">

                <div class="card-box card-box-02">

                    <div class="card-hdr">
                        <span class="card-hdr-title">POSH Policy</span>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('admin.setting.policy.save') }}" method="POST">
                            @csrf

                            <input type="hidden" name="slug" value="posh-policy">

                            <div class="policy-form-box">

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Title <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                        name="title"
                                        class="form-control"
                                        value="{{ old('title', $poshPolicy->title ?? '') }}"
                                        required>
                                </div>

                                <div class="input-field-box">
                                    <label class="form-label">Slug</label>

                                    <input type="text"
                                        class="form-control"
                                        value="posh-policy"
                                        disabled>
                                </div>

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Description <span class="text-danger">*</span>
                                    </label>

                                    <textarea name="description"
                                        id="editor_posh"
                                        class="form-control"
                                        rows="10">{{ old('description', $poshPolicy->description ?? '') }}</textarea>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        Update Policy
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>

                </div>
             </div>

            {{-- Travel Allowance Policy  --}}
            <div id="travel" class="tab-pane {{ session('active_tab') == 'travel' ? 'active' : '' }}">

                <div class="card-box card-box-02">

                    <div class="card-hdr">
                        <span class="card-hdr-title">Travel Allowance Policy</span>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('admin.setting.policy.save') }}" method="POST">
                            @csrf

                            <input type="hidden" name="slug" value="travel-allowance-policy">

                            <div class="policy-form-box">

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Title <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                        name="title"
                                        class="form-control"
                                        value="{{ old('title', $travelPolicy->title ?? '') }}"
                                        required>
                                </div>

                                <div class="input-field-box">
                                    <label class="form-label">Slug</label>

                                    <input type="text"
                                        class="form-control"
                                        value="travel-allowance-policy"
                                        disabled>
                                </div>

                                <div class="input-field-box">
                                    <label class="form-label">
                                        Description <span class="text-danger">*</span>
                                    </label>

                                    <textarea name="description"
                                        id="editor_travel"
                                        class="form-control"
                                        rows="10">{{ old('description', $travelPolicy->description ?? '') }}</textarea>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        Update Policy
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

             <!-- Offer Letter Form -->
            <div id="offer-letter" class="tab-pane {{ session('active_tab') == 'offer-letter' ? 'active' : '' }}">
                <div class="card-box card-box-02">
                    <div class="card-hdr">
                        <span class="card-hdr-title">Offer Letter</span>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.setting.offer-letter.save') }}" method="POST">
                            @csrf
                            <div class="policy-form-box">
                                <div class="input-field-box">
                                    <label class="form-label">Offer Letter HTML</label>
                                     <div class=" card alert alert-info" style="padding:10px;">
                                        
                                        <strong>Available Variables</strong>

                                        <div class="row mt-3">
                                            <div class="col-md-6" >
                                            
                                                <code  class="badge badge-blue">&lt;&lt;TENANT_NAME&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;EMPLOYEE_NAME&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;PHONE&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;DESIGNATION&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;DEPARTMENT&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;JOINING_DATE&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;GROSS_SALARY&gt;&gt;</code>
                                                 <code  class="badge badge-blue">&lt;&lt;ANNUAL_GROSS_SALARY&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;PRINT_BUTTON&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;CURRENT_ADDRESS&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;CURRENT_CITY&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;PINCODE&gt;&gt;</code>
                                                
                                                <code  class="badge badge-blue">&lt;&lt;OWNER_NAME&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;HR_NAME&gt;&gt;</code>

                                                <code class="badge badge-blue">&lt;&lt;TARGET&gt;&gt;</code>
                                                <code class="badge badge-blue">&lt;&lt;TARGET_FOR&gt;&gt;</code>
                                                <code class="badge badge-blue">&lt;&lt;TARGET_VALUE&gt;&gt;</code>
                                                <code class="badge badge-blue">&lt;&lt;SALE_LOCATION&gt;&gt;</code>

                                                <code  class="badge badge-blue">&lt;&lt;REPORTING_MANAGER&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;OFFER_DEADLINE&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;COMPANY_ADDRESS&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;COMPANY_EMAIL&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;COMPANY_PHONE&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;COMPANY_LOGO&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;COMPANY_CITY&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;COMPANY_STATE&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;COMPANY_PINCODE&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;GST&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;SAVE_DEADLINE_URL&gt;&gt;</code>
                                                <code  class="badge badge-blue">&lt;&lt;CSRF_TOKEN&gt;&gt;</code>
                                               
                                            </div>
                                        </div>
                                      </div>
                                    <textarea class="form-control" name="offer_letter" rows="12" placeholder="Enter HTML or plain text...">{{ old('offer_letter', $tenantSetting->offer_letter ?? '') }}</textarea>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary"> Update </button>
                                </div>
                            </div>
                        </form>
                    </div>
                   
                </div>

            </div>

            
            <!-- Salary Slip Form -->
            <div id="salary-slip" class="tab-pane {{ session('active_tab') == 'salary-slip' ? 'active' : '' }}">

                    <div class="card-box card-box-02">
                        <div class="card-hdr">
                            <span class="card-hdr-title">Salary Slip</span>
                        </div>

                        <div class="card alert alert-info" style="padding:10px;">
                            <strong>Available Variables</strong>

                            <div class="row mt-3">
                                <div class="col-md-6">

                                    <code class="badge badge-blue">&lt;&lt;TENANT_NAME&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;COMPANY_LOGO&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;COMPANY_LOGO_DARK&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;COMPANY_ADDRESS&gt;&gt;</code>
                                    <code  class="badge badge-blue">&lt;&lt;COMPANY_CITY&gt;&gt;</code>
                                    <code  class="badge badge-blue">&lt;&lt;COMPANY_STATE&gt;&gt;</code>
                                    <code  class="badge badge-blue">&lt;&lt;COMPANY_PINCODE&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;COMPANY_EMAIL&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;SALARY_MONTH&gt;&gt;</code>
                                  

                                       <code class="badge badge-blue">&lt;&lt;PF_NUMBER&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;UAN_NUMBER&gt;&gt;</code>
                                     <code class="badge badge-blue">&lt;&lt;ESIC_NUMBER&gt;&gt;</code>
                                
                                    <code class="badge badge-blue">&lt;&lt;EMPLOYEE_NAME&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;EMPLOYEE_CODE&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;DESIGNATION&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;DEPARTMENT&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;JOINING_DATE&gt;&gt;</code>

                                    <code class="badge badge-blue">&lt;&lt;LOCATION&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;BANK_NAME&gt;&gt;</code>
                                      <code class="badge badge-blue">&lt;&lt;IFSC_CODE&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;ACCOUNT_NUMBER&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;PAN_NUMBER&gt;&gt;</code>
                                    <!-- Attendance -->
                                    <code class="badge badge-blue">&lt;&lt;MONTH_DAYS&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;WORKING_DAYS&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;PRESENT_DAYS&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;ABSENT_DAYS&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;HALF_DAYS&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;PAID_LEAVE&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;LEAVE_DAYS&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;DAILY_RATE&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;HOLIDAY_DAYS&gt;&gt;</code>



                                    <!-- Earnings -->
                                    <code class="badge badge-blue">&lt;&lt;BASIC_SALARY&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;HRA&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;CONVEYANCE&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;MEDICAL_ALLOWANCE&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;SPECIAL_ALLOWANCE&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;ARREAR&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;GROSS_EARNING&gt;&gt;</code>

                                    <!-- Deduction -->
                                    <code class="badge badge-blue">&lt;&lt;LOP_DAYS&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;LOP_AMOUNT&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;TOTAL_DEDUCTION&gt;&gt;</code>

                                    <!-- Final -->
                                    <code class="badge badge-blue">&lt;&lt;NET_PAY&gt;&gt;</code>
                                    <code class="badge badge-blue">&lt;&lt;PRINT_BUTTON&gt;&gt;</code>

                                </div>
                            </div>
                        </div>

                        <div class="card-body">

                            <form action="{{ route('admin.setting.salary-slip.save') }}" method="POST">
                                @csrf

                                <div class="policy-form-box">

                                    <div class="input-field-box">
                                        <label class="form-label">Salary Slip HTML</label>

                                        <textarea
                                            class="form-control"
                                            name="salary_slip"
                                            rows="12"
                                            placeholder="Enter HTML or plain text...">{{ old('salary_slip', $tenantSetting->salary_slip ?? '') }}</textarea>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            Update
                                        </button>
                                    </div>

                                </div>

                            </form>

                        </div>
                    </div>
            </div>


        </div>
    </div>

    <script>
        function openTab(evt, tabId) {

            document.querySelectorAll('.tab-pane').forEach(tab => {
                tab.classList.remove('active');
            });

            document.querySelectorAll('.settings-tab').forEach(btn => {
                btn.classList.remove('active');
            });

            document.getElementById(tabId).classList.add('active');
            evt.currentTarget.classList.add('active');
        }
    </script>
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                document.querySelectorAll('.tab-pane').forEach(tab => {
                    tab.classList.remove('active');
                });

                document.querySelectorAll('.settings-tab').forEach(btn => {
                    btn.classList.remove('active');
                });

                document.getElementById('company').classList.add('active');
                // document.querySelectorAll('.settings-tab')[1].classList.add('active');
                document.querySelectorAll('.settings-tab')[2].classList.add('active');

                let modal = new bootstrap.Modal(
                    document.getElementById('changePasswordModal')
                );

                modal.show();
            });
        </script>
    @endif

    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    <script>
        // Add Form Editor
    ClassicEditor.create(document.querySelector('#editor_terms'))
    .catch(error => console.error(error));

        ClassicEditor.create(document.querySelector('#editor_rule'))
            .catch(error => console.error(error));

        ClassicEditor.create(document.querySelector('#editor_posh'))
            .catch(error => console.error(error));

        ClassicEditor.create(document.querySelector('#editor_travel'))
            .catch(error => console.error(error));
     
    </script>

    <script>
        function showProfileEdit() {
            document.getElementById('profileView').style.display = 'none';
            document.getElementById('profileEdit').style.display = 'block';
        }

        function hideProfileEdit() {
            document.getElementById('profileEdit').style.display = 'none';
            document.getElementById('profileView').style.display = 'block';
        }
    </script>

    <script>
   function imagePreview(inputId, previewId, imageId) {

    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    const image = document.getElementById(imageId);

    if (!input || !preview || !image) return;

    preview.addEventListener("click", () => input.click());

    input.addEventListener("change", function () {

        const file = this.files[0];

        if (!file) return;

        const reader = new FileReader();

        reader.onload = function(e){
            image.src = e.target.result;
        }

        reader.readAsDataURL(file);

    });

}

imagePreview("choose-file","img-preview","myimage");
imagePreview("darklogo-choose-file","darklogo-img-preview","darklogo");
imagePreview("favicon-choose-file","favicon-img-preview","favicon");
imagePreview("qrcode-choose-file","qrcode-img-preview","qrcodeimage");
</script>

@endsection
