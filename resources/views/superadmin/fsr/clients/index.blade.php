@extends('superadmin.fsr.layouts.template')
@section('content')
 
 <style>
        /* Scoped form input styles for client modals */
        #modal-client input[type="text"],
        #modal-client input[type="email"],
        #modal-client input[type="password"],
        #modal-client select,
        #modal-client textarea,
        #modal-import input[type="file"] {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            font-family: var(--font);
            outline: none;
            background: #fff;
            color: var(--text);
            transition: border-color 0.15s;
            box-sizing: border-box;
        }
        #modal-client input[type="text"]:focus,
        #modal-client input[type="email"]:focus,
        #modal-client input[type="password"]:focus,
        #modal-client select:focus,
        #modal-client textarea:focus {
            border-color: var(--brand);
        }
        #modal-client textarea {
            resize: vertical;
            min-height: 70px;
        }
        #modal-client .client-management-form {
            display: grid;
            grid-template-columns: repeat( 2, 1fr);
            gap: 14px;
        }
        #modal-client .field.span2 {
            grid-column: span 2;
        }
        #modal-client .field.span3 {
            grid-column: span 3;
        }

        /* Modal CSS */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 200;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            backdrop-filter: blur(2px);
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 14px;
            width: 100%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        .modal-hdr {
            background: #000;
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 14px 14px 0 0;
        }

        .modal-hdr h3 {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: #FFFF;
            margin: 0;
        }

        .modal-close {
            background: rgba(255,255,255,0.15);
            border: none;
            color: rgba(255, 255, 255, 0.85);
            cursor: pointer;
            font-size: 16px;
            line-height: 1;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
            flex-shrink: 0;
        }

        .modal-close:hover {
            background: rgba(255,255,255,0.30);
        }

        .modal-hdr-danger .modal-close {
            background: rgba(255,255,255,0.2);
        }

        .modal-body {
            padding: 22px;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .field.span3 {
            grid-column: span 3;
        }

        label.lbl {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        /* Sorting Styling */
        .sortable {
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
        }

        .sortable:hover {
            background: rgba(0, 0, 0, 0.05) !important;
        }

        .sort-icon {
            font-size: 10px;
            margin-left: 5px;
            color: #9ca3af;
            transition: color 0.2s;
        }

        .sortable:hover .sort-icon {
            color: var(--k);
        }

        .sortable.active .sort-icon {
            color: var(--k);
            font-weight: 900;
        }

        /* Pagination Styling */
        .pagination-container {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
        }

        .page-link {
            padding: 8px 14px;
            border-radius: 8px;
            background: #fff;
            border: 1px solid var(--border);
            color: var(--k);
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .page-link:hover {
            border-color: var(--k);
            background: #f9fafb;
        }

        .page-link.active {
            background: var(--k);
            color: #fff;
            border-color: var(--k);
        }

        .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .alert-danger {
            padding: 5px 15px !important;
            font-size: 14px;
            color: white !important;
            background: red !important;
            border-radius: 5px;
            margin: 5px 0 !important;
            border: 1px solid red !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            text-align: center !important;
        }

        .alert-success {
            padding: 5px 15px !important;
            font-size: 14px;
            color: white !important;
            background: green !important;
            border-radius: 5px;
            margin: 5px 0 !important;
            border: 1px solid green !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            text-align: center !important;
        }

        .fsr-client-filter-box{
            width: 100%;
            display: flex;
            align-items: flex-end;
            gap: 10px;
            margin-bottom: 25px;
            border-radius: 12px;
            padding: 20px;
            background: #fff;
        }

        .filter-input-box{
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .fsr-client-filter-box-wrapper{
            width: 100%;
            display: grid;
            grid-template-columns: repeat(4,1fr);
            gap: 10px;
        }

       
        .filter-input,
        .filter-select {
            width: 100%;
        }

        @media(max-width:1199px){
            .fsr-client-filter-box{
                flex-direction: column;
            }
        }


        @media (max-width:991px) {
            .card-02{
                background: transparent;
                box-shadow: none;
                border: none;
            }

            .add-text-box {
                display: none;
            }

            .icon-btn-box{
               height: 30px;
               width: 30px;
               justify-content: center;
               align-items: center;
               display: flex;
               padding: 0px;
            }
            .fsr-client-filter-box-wrapper {
                grid-template-columns: repeat(2, 1fr);
            }

            .fsr-client-table-wrapper,
            .fsr-client-table-wrapper thead,
            .fsr-client-table-wrapper tbody,
            .fsr-client-table-wrapper th,
            .fsr-client-table-wrapper td,
            .fsr-client-table-wrapper tr{
                display:block;
                width:100%;
            }

            .fsr-client-table-wrapper thead{
                display:none;
            }

            .fsr-client-table-wrapper tbody{
                display:flex;
                flex-direction:column;
                gap:16px;
            }

            .fsr-client-table-wrapper tr{
                background:#fff;
                border:1px solid #e5e7eb;
                border-radius:12px;
                padding:15px;
                margin-bottom:15px;
                box-shadow:0 2px 8px rgba(0,0,0,.06);
            }

            .fsr-client-table-wrapper td{
                display:flex;
                justify-content:space-between;
                align-items:center;
                gap:15px;
                padding:10px 0;
                border:none;
                border-bottom:1px solid #f1f5f9;
                text-align:right;
            }

            .fsr-client-table-wrapper td:last-child{
                border-bottom:none;
            }

            .fsr-client-table-wrapper td::before{
                content:attr(data-label);
                font-weight:600;
                color:#374151;
                text-align:left;
            }
        }

         @media (max-width: 600px) {
            #modal-client .form-grid {
                grid-template-columns: 1fr 1fr;
            }
            #modal-client .field.span3 {
                grid-column: span 2;
            }
        }

        @media (max-width:575px) {
             #modal-client .client-management-form {
                grid-template-columns: repeat( 1, 1fr);
            }
            #modal-client .field.span2 {
                grid-column: auto;
            }
            .content {
                padding: 16px;
            }

            .export-btn {
                text-align: end;
            }

            .filter-bar {
                justify-content: end;
            }

            .fsr-client-filter-box-wrapper {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
     @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif  
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="topbar">
        <!-- Mobile Hamburger -->
        <button class="btn btn-icon menu-toggle" onclick="openSidebar()">
            ☰
        </button>
  
        <span class="topbar-title" id="topbar-title">Clients</span>
        <div class="topbar-actions">

            <button class="icon-btn-box btn wa-btn" onclick="window.location='{{ url('/superadmin') }}'">
                <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" version="1.1"
                    xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24"
                    style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                    <g>
                        <path
                            d="M22 11H4.414l5.293-5.293a1 1 0 1 0-1.414-1.414l-7 7a1 1 0 0 0 0 1.414l7 7a1 1 0 0 0 1.414-1.414L4.414 13H22a1 1 0 0 0 0-2z"
                            fill="#ffffff" opacity="1" data-original="#ffffff"></path>
                    </g>
                </svg>
                <span class="add-text-box">Back to Chaloonline</span>
            </button>
            {{-- <button class="btn icon-btn-box btn-primary" onclick="exportClientsCSV()">
                
                 <span class="add-text-box">Export CSV</span>
            </button> --}}

            <form id="exportForm" action="{{ route('superadmin.fsr.clients.export') }}" method="GET">

                <input type="hidden" name="search" id="export_search">
                <input type="hidden" name="status" id="export_status">
                <input type="hidden" name="from_date" id="export_from_date">
                <input type="hidden" name="to_date" id="export_to_date">

                <button type="submit"  id="btnExport" class="btn icon-btn-box btn-primary">
                   📥 Export
                </button>
            </form>

            {{-- <button class="btn icon-btn-box btn-primary" onclick="openClientModal('modal-import')">
                📤 
                 <span class="add-text-box">Import CSV</span>
            </button> --}}
            <button class="btn icon-btn-box btn-primary" onclick="addClient()">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span class="add-text-box"> Add Client</span>
            </button>
        </div>
    </div>

    <div class="content" id="content-area">
        <div class="view" id="view-customers" style="display: block !important;">
            <!-- Filter Bar -->
            <div class="fsr-client-filter-box">
                <div class="fsr-client-filter-box-wrapper">
                    <div class="filter-input-box">
                        <label class="lbl">Date From</label>
                        <input class="filter-input" style="padding:10px 12px;" id="filter-search"
                            oninput="debounceLoad()" placeholder="🔍 Search name or mobile...">
                    </div>
                    <div class="filter-input-box">
                        <label class="lbl">Status</label>
                        <select id="filter-status" onchange="loadClients(1)" class="filter-select" style="padding:9px 12px;">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="filter-input-box">
                        <label class="lbl">Date From</label>
                        <input type="date" id="filter-from-date" onchange="loadClients(1)" class="filter-input" style="padding:9px 12px;" placeholder="From Date">
                    </div>
                    <div class="filter-input-box">
                        <label class="lbl">Date To</label>
                        <input type="date" id="filter-to-date" onchange="loadClients(1)" class="filter-input" style="padding:9px 12px;" placeholder="To Date">
                    </div>
                </div>

                <div class="fsr-client-filter-btn">
                    <button class="btn btn-outline btn-sm" style="height:38px;" onclick="clearFilters()">Reset</button>
                </div>
            </div>

            <!-- Summary Badges -->
            <div style="display:flex;gap:10px;margin:12px 0;flex-wrap:wrap;">
                <span class="badge badge-gray">Total: <strong id="count-total">{{ $totalCount ?? 0 }}</strong></span>
                <span class="badge badge-green">Active: <strong id="count-active">{{ $activeCount ?? 0 }}</strong></span>
                <span class="badge badge-red">Inactive: <strong id="count-inactive">{{ $inactiveCount ?? 0 }}</strong></span>
            </div>

            <!-- Customers Table -->
            <div class="card card-02" style="padding:0;overflow:hidden">
                <div class="tbl-wrap fsr-client-table-box">
                    <table class="fsr-client-table-wrapper">
                        <thead>
                            <tr>
                                <th class="sortable active" onclick="setSort('id')">ID <span id="sort-icon-id"
                                        class="sort-icon" title="Sort by ID">▼</span></th>
                                <th class="sortable" onclick="setSort('shop_name')">Shop Name <span id="sort-icon-shop_name"
                                        class="sort-icon" title="Sort by Shop Name">↕️</span></th>
                                <th>Full Name</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>fl_balance</th>
                                <th>antitheft_balance</th>
                                <th>apple_balance</th>
                                <th>fl_plus_balance</th>
                                <th>View Channel Balance</th>
                                <th>Status</th>
                                <th class="sortable" onclick="setSort('created_at')">Created <span id="sort-icon-created_at"
                                        class="sort-icon" title="Sort by Creation Date">↕️</span></th>
                                <th style="padding-right:16px">Actions</th>
                            </tr>


                        </thead>
                        <tbody id="client-table-body">
                            <tr>
                                <td colspan="10" style="text-align:center;padding:40px;color:var(--muted);">
                                    <div class="loading-spinner"></div>
                                    <p style="margin-top:10px;">Loading clients...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination Bar -->
                    <div style="padding:12px 20px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                        <!-- Per Page -->
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted);">
                            <span>Rows per page:</span>
                            <select id="filter-per-page" onchange="loadClients(1)" style="padding:5px 10px;border:1.5px solid var(--border);border-radius:6px;font-size:13px;cursor:pointer;font-family:var(--font);outline:none;">
                                <option value="10">10</option>
                                <option value="20" selected>20</option>
                                <option value="30">30</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="200">200</option>
                            </select>
                        </div>
                        <!-- Page links -->
                        <div id="pagination-links" style="display:flex;gap:4px;flex-wrap:wrap;"></div>
                    </div>

                </div>
            </div>

        </div>
    </div>



    <!-- Client Modal (Add/Edit) -->
    <div class="modal-overlay" id="modal-client">
        <div class="modal" style="max-width: 800px;">
            <div class="modal-hdr">
                <h3 id="modal-title">➕ Add New Client</h3>
                <button type="button" class="modal-close" onclick="closeClientModal('modal-client')">✕</button>
            </div>
            <form id="client-form">
                @csrf
                <input type="hidden" name="id" id="client-id">
                <div class="modal-body">
                    <div id="client-alert"></div>
                    <div class="form-grid client-management-form">
                        <div class="field">
                            <label class="lbl">Shop Name *</label>
                            <input type="text" name="company_name"  id="field-company_name" placeholder="Enter shop name" required>
                        </div>
                        <div class="field">
                            <label class="lbl">Client Name *</label>
                            <input type="text" name="fullname"  id="field-fullname" placeholder="Enter owner full name" required>
                        </div>
                        <!-- Username field hidden and no longer required -->
                        {{-- <div class="field" style="display: none;">
                            <label class="lbl">Username *</label>
                            <input type="text" name="username" id="field-username" placeholder="Pick a username"
                                pattern="^\S*$" title="No spaces allowed" onkeydown="if(event.key===' ') return false;">
                        </div> --}}
                        {{-- <div class="field" id="password-field-group">
                            <label class="lbl">Password</label>
                            <input type="password" name="password" id="field-password" placeholder="Enter password">
                            <small id="password-hint" style="font-size:10px;color:var(--muted);display:none;">Leave blank
                                to keep current password</small>
                        </div> --}}
                        <div class="field">
                            <label class="lbl">Mobile *</label>
                            <input type="text" name="mobile" id="field-mobile" placeholder="10 digit mobile number"
                                required pattern="[0-9]{10}" maxlength="10" title="Must be exactly 10 digits"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                        </div>
                        <div class="field">
                            <label class="lbl">Email *</label>
                            <input type="email" name="email" id="field-email" placeholder="client@example.com" required>
                        </div>
                      
                        <!-- Country managed in background, defaults to 101 (India) -->
                        <div class="field" style="display: none;">
                            <label class="lbl">Country</label>
                            <select name="country_id" id="field-country" onchange="loadStates(this.value)">
                                <option value="101" selected>India</option>
                            </select>
                        </div>
                        <div class="field">
                            <label class="lbl">State</label>
                            <select name="state_id" id="field-state" onchange="loadCities(this.value)">
                                <option value="">Select State</option>
                            </select>
                        </div>
                        <div class="field">
                            <label class="lbl">City</label>
                            <select name="city_id" id="field-city">
                                <option value="">Select City</option>
                            </select>
                        </div>
                         <div class="field">
                            <label class="lbl">Role</label>
                           <select name="role_id" id="field-role">
                                <option value="">Select Role</option>

                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">
                                        {{ $role->role_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field" id="status-field-wrapper">
                            <label class="lbl">Status</label>
                            <select name="status" id="field-status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        
                        {{-- <div class="field span2">
                            <label class="lbl">Address</label>
                            <textarea name="address" id="field-address" rows="2" placeholder="Full business address"></textarea>
                        </div> --}}
                          <div class="field">
                        <label class="lbl">Address 1</label>
                        <textarea name="address1" id="field-address1" rows="2"></textarea>
                        </div>
                        <div class="field">
                            <label class="lbl">Address 2</label>
                           <textarea name="address2" id="field-address2" rows="2"></textarea>
                        </div>
                    </div>

                    <!-- Contact Persons Section -->
                    <div style="margin-top: 25px; border-top: 1px solid var(--border); padding-top: 20px;">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap:10px;">
                            <h4 style="font-size: 13px; font-weight: 700; color: var(--k); margin: 0;">👥 Contact Persons
                            </h4>
                            <button type="button" class="btn btn-xs btn-yellow add-more-client" onclick="addContactRow()">+ Add
                                More</button>
                        </div>
                        <div id="contact-rows-container">
                            <div class="form-grid contact-row">
                                <div class="field">
                                    <label class="lbl">Name</label>
                                    <input type="text" name="contact_name[]" placeholder="Contact person name">
                                </div>
                                <div class="field" style="position: relative;">
                                    <label class="lbl">Mobile</label>
                                    <div style="display: flex; gap: 5px;">
                                        <input type="text" name="contact_mobile[]" placeholder="10 digit mobile"
                                            maxlength="10"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                                        <button type="button" class="btn btn-danger btn-xs"
                                            onclick="removeContactRow(this)">✕</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeClientModal('modal-client')">Cancel</button>
                    <button type="submit" class="btn btn-yellow" id="modal-submit-btn">Save Client</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="modal-delete-confirm">
        <div class="modal" style="max-width: 400px;">
            <div class="modal-hdr modal-hdr-danger" style="background: var(--red);">
                <h3>🗑️ Confirm Deletion</h3>
                <button type="button" class="modal-close" onclick="closeClientModal('modal-delete-confirm')">✕</button>
            </div>
            <div class="modal-body" style="text-align: center; padding: 30px 20px;">
                <div style="font-size: 40px; margin-bottom: 15px;">⚠️</div>
                <p style="font-weight: 600; font-size: 15px; margin-bottom: 8px;">Are you sure?</p>
                <p style="color: var(--muted); font-size: 13px;">This action cannot be undone. This client will be
                    permanently removed.</p>
            </div>
            <div class="modal-footer" style="justify-content: center; padding-bottom: 25px; border:none;">
                <button class="btn btn-outline" onclick="closeClientModal('modal-delete-confirm')">Cancel</button>
                <button class="btn btn-danger" id="confirm-delete-btn">Yes, Delete</button>
            </div>
        </div>
    </div>

    <!-- Import Modal -->
    <div class="modal-overlay" id="modal-import">
        <div class="modal" style="max-width: 450px;">
            <div class="modal-hdr">
                <h3>📤 Import Clients CSV</h3>
                <button type="button" class="modal-close" onclick="closeClientModal('modal-import')">✕</button>
            </div>
            <form id="import-form" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div id="import-alert"></div>
                    <div class="field">
                        <label class="lbl">Select Excel or CSV File</label>
                        <input type="file" name="csv_file" accept=".csv, .xlsx, .xls" required>
                        <small
                            style="color:var(--muted); margin-top:8px; display:block; font-size: 11px; line-height: 1.45;">
                            <strong>Supported Excel & CSV Formats (Auto-detected):</strong><br>
                            • <strong>Retailer Format:</strong> Requires a column named <code>Retailer</code>.<br>
                            • <strong>Mini Retailer Format:</strong> Requires a column named <code>Mini Retailer</code>.<br>
                            • <strong>Distributor Format:</strong> Requires a column named <code>Distributor
                                Name</code>.<br>
                            • <strong>Super Distributor Name Format:</strong> Requires a column named <code>Super
                                Distributor Name</code>.<br>
                            <span style="display:block; margin-top:5px; color:#c2410c;">Note: The sheet must contain a
                                <code>Mobile</code> column with 10-digit numbers to identify each client. Data will be
                                imported/updated directly into <strong>FSR Clients</strong>.</span>
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeClientModal('modal-import')">Cancel</button>
                    <button type="submit" class="btn btn-yellow" id="import-submit-btn">Start Import</button>
                </div>
            </form>
        </div>
    </div>

  

    <script>
        let currentPage = 1;
        let debounceTimer;
        let currentSortBy = 'id';
        let currentSortDir = 'desc';

        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            const formatDate = (date) => {
                let d = new Date(date),
                    month = '' + (d.getMonth() + 1),
                    day = '' + d.getDate(),
                    year = d.getFullYear();
                if (month.length < 2) month = '0' + month;
                if (day.length < 2) day = '0' + day;
                return [year, month, day].join('-');
            };
            loadClients();
            loadCountries();
        });

        function debounceLoad() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                loadClients(1);
            }, 500);
        }

        function clearFilters() {
            document.getElementById('filter-search').value = '';
            document.getElementById('filter-status').value = '';
            document.getElementById('filter-from-date').value = '';
            document.getElementById('filter-to-date').value = '';
            const perPage = document.getElementById('filter-per-page');
            if (perPage) perPage.value = '20';
            loadClients(1);
        }

        function setSort(column) {
            if (currentSortBy === column) {
                currentSortDir = currentSortDir === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortBy = column;
                currentSortDir = 'desc';
            }

            // Update Icons
            document.querySelectorAll('.sortable').forEach(th => {
                th.classList.remove('active');
                const icon = th.querySelector('.sort-icon');
                if (icon) icon.textContent = '↕️';
            });

            const activeTh = document.querySelector(`th[onclick="setSort('${column}')"]`);
            activeTh.classList.add('active');
            activeTh.querySelector('.sort-icon').textContent = currentSortDir === 'asc' ? '▲' : '▼';

            loadClients(1);
        }

        // Geography Loaders
        function loadCountries(selectedId = null) {
            const el = document.getElementById('field-country');


            if (!el) {
                console.error('Element #field-country not found');
                return;
            }

            return fetch('{{ route('superadmin.fsr.get-countries') }}')
                .then(res => res.json())
                .then(data => {
                    el.innerHTML = '<option value="">Select Country</option>';

                    data.forEach(c => {
                        el.innerHTML += `
                    <option value="${c.id}" ${selectedId == c.id ? 'selected' : ''}>
                        ${c.name}
                    </option>
                `;
                    });
                })
                .catch(err => console.error(err));
        }

       
        function loadStates(countryId, selectedId = null) {

            const state = document.getElementById('field-state');

            const city = document.getElementById('field-city');

            if (!countryId) {
                state.innerHTML = '<option value="">Select State</option>';
                city.innerHTML = '<option value="">Select City</option>';
                return Promise.resolve();
            }

            return fetch(`{{ route('superadmin.fsr.get-states', ':id') }}`.replace(':id', countryId))
                .then(res => res.json())
                .then(states => {

                    state.innerHTML = '<option value="">Select State</option>';

                    states.forEach(item => {

                        state.innerHTML += `
                            <option value="${item.id}" ${item.id == selectedId ? 'selected' : ''}>
                                ${item.name}
                            </option>
                        `;
                    });

                });

        }

        function loadCities(stateId, selectedId = null) {

            const city = document.getElementById('field-city');

            if (!stateId) {

                city.innerHTML = '<option value="">Select City</option>';

                return Promise.resolve();

            }

            return fetch(`{{ route('superadmin.fsr.get-cities', ':id') }}`.replace(':id', stateId))
                .then(res => res.json())
                .then(cities => {

                    city.innerHTML = '<option value="">Select City</option>';

                    cities.forEach(item => {

                        city.innerHTML += `
                            <option value="${item.id}" ${item.id == selectedId ? 'selected' : ''}>
                                ${item.name}
                            </option>
                        `;
                    });

                });

        }

        function loadClients(page = 1) {

            currentPage = page;

            const tbody = document.getElementById('client-table-body');
            const countEl = document.getElementById('client-count');
            const paginationEl = document.getElementById('pagination-links');

            if (!tbody) {
                console.error('client-table-body not found');
                return;
            }

            const search    = document.getElementById('filter-search')?.value || '';
            const status    = document.getElementById('filter-status')?.value || '';
            const fromDate  = document.getElementById('filter-from-date')?.value || '';
            const toDate    = document.getElementById('filter-to-date')?.value || '';
            const perPage   = document.getElementById('filter-per-page')?.value || '20';

            tbody.innerHTML = `<tr><td colspan="10" style="text-align:center;padding:40px;">Loading...</td></tr>`;

            let url = new URL("{{ route('superadmin.fsr.clients.index') }}");

            url.searchParams.append('page', page);
            url.searchParams.append('search', search);
            url.searchParams.append('status', status);
            url.searchParams.append('from_date', fromDate);
            url.searchParams.append('to_date', toDate);
            url.searchParams.append('per_page', perPage);
            url.searchParams.append('sort_by', currentSortBy);
            url.searchParams.append('sort_dir', currentSortDir);

            fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {

                    const clients = data.data || [];

                    // SAFE CHECK
                    if (countEl) {
                        countEl.textContent = data.total || 0;
                    }

                    if (clients.length === 0) {

                        tbody.innerHTML = `
                <tr>
                    <td colspan="10" style="text-align:center;padding:40px;">
                        No clients found
                    </td>
                </tr>
            `;

                        if (paginationEl) {
                            paginationEl.innerHTML = '';
                        }

                        return;
                    }

                    tbody.innerHTML = clients.map((client, index) => {
                        const createdDate = client.created_at ?
                            new Date(client.created_at).toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            }) :
                            '—';

                        return `
            <tr>
                <td data-label="ID">${index + 1}</td>
                <td data-label="Shop Name">${client.company_name || '-'}</td>
               <td data-label="Full Name">${client.fullname || '-'}</td>
                <td data-label="Mobile">${client.mobile || '-'}</td>
                <td data-label="Email">${client.email || '-'}</td>
                <td data-label="Address">${client.address1 || client.city || '-'}</td>
                <td data-label="fl_balance">${client.fl_balance ?? '-'}</td>
                <td data-label="antitheft_balance">${client.antitheft_balance ?? '-'}</td>
                <td data-label="apple_balance">${client.apple_balance ?? '-'}</td>
                <td data-label="fl_plus_balance">${client.fl_plus_balance ?? '-'}</td>
               
                <td data-label="View Channel Balance">
                    <button
                        class="btn btn-info btn-sm view-channel-balance"
                        data-id="${client.channel_client_id}">
                        View Channel Balance
                    </button>
                </td>
                
                <td data-label="Status">
                    <span style="
                        display:inline-flex;align-items:center;gap:5px;
                        padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;
                        background:${client.status === 'active' ? 'var(--green-bg)' : 'var(--red-bg)'};
                        color:${client.status === 'active' ? 'var(--green)' : 'var(--red)'};
                    ">
                        <span style="width:6px;height:6px;border-radius:50%;background:${client.status === 'active' ? 'var(--green)' : 'var(--red)'};display:inline-block;"></span>
                        ${client.status === 'active' ? 'Active' : 'Inactive'}
                    </span>
                </td>
                <td data-label="Created">${createdDate || '-'}</td>
                              <td data-label="Actions">
                  <div style="display:flex; gap:6px; white-space:nowrap;">
                      <button onclick="editClient(${client.id})" class="btn btn-outline btn-xs">✏️ Edit</button>
                      <button onclick="deleteClient(${client.id})" class="btn btn-danger btn-xs">🗑️ Delete</button>
                  </div>
                </td>
            </tr>
        `
                    }).join('');

                    if (paginationEl) {
                        renderPagination(data);
                    }

                })
                .catch(error => {

                    console.error('Error loading clients:', error);

                    tbody.innerHTML = `
            <tr>
                <td colspan="10" style="text-align:center;color:red;">
                    Failed to load clients
                </td>
            </tr>
        `;
                });
        }

        function renderPagination(data) {
            const el = document.getElementById('pagination-links');
            if (!el) return;
            if (!data.last_page || data.last_page <= 1) {
                el.innerHTML = '';
                return;
            }

            const cur  = data.current_page;
            const last = data.last_page;
            const range = 1; // pages around current

            // styled page-link CSS matching admin_pagination
            const linkStyle = `style="padding:6px 12px;border:1.5px solid var(--border);border-radius:6px;color:var(--text);text-decoration:none;display:inline-flex;align-items:center;gap:4px;background:#fff;font-size:13px;cursor:pointer;transition:all 0.2s;font-family:var(--font);font-weight:500;"`;
            const activeStyle = `style="padding:6px 12px;border:1.5px solid var(--brand);border-radius:6px;background:var(--brand);color:#fff;font-size:13px;cursor:pointer;font-family:var(--font);font-weight:600;"`;
            const disabledStyle = `style="padding:6px 12px;border:1.5px solid var(--border);border-radius:6px;color:#9ca3af;background:#f9fafb;font-size:13px;cursor:not-allowed;font-family:var(--font);"`;

            let html = '';

            // Prev
            if (cur <= 1) {
                html += `<span ${disabledStyle}>&lsaquo; Prev</span>`;
            } else {
                html += `<button ${linkStyle} onclick="loadClients(${cur - 1})">&lsaquo; Prev</button>`;
            }

            // First page
            if (cur > range + 1) {
                html += `<button ${linkStyle} onclick="loadClients(1)">1</button>`;
                if (cur > range + 2) html += `<span ${disabledStyle}>...</span>`;
            }

            // Range pages
            for (let i = Math.max(1, cur - range); i <= Math.min(last, cur + range); i++) {
                if (i === cur) {
                    html += `<span ${activeStyle}>${i}</span>`;
                } else {
                    html += `<button ${linkStyle} onclick="loadClients(${i})">${i}</button>`;
                }
            }

            // Last page
            if (cur < last - range) {
                if (cur < last - range - 1) html += `<span ${disabledStyle}>...</span>`;
                html += `<button ${linkStyle} onclick="loadClients(${last})">${last}</button>`;
            }

            // Next
            if (cur >= last) {
                html += `<span ${disabledStyle}>Next &rsaquo;</span>`;
            } else {
                html += `<button ${linkStyle} onclick="loadClients(${cur + 1})">Next &rsaquo;</button>`;
            }

            el.innerHTML = html;
        }

        function addClient() {
            document.getElementById('client-form').reset();
            document.getElementById('client-id').value = '';
            document.getElementById('modal-title').textContent = '➕ Add New Client';
            // document.getElementById('password-hint').style.display = 'none';
            // document.getElementById('field-password').required = true;
             document.getElementById('status-field-wrapper').style.display = 'none';

            // Reset geography
            document.getElementById('field-country').value = '101';
            loadStates(101);
            document.getElementById('field-city').innerHTML = '<option value="">Select City</option>';

            // Reset contact rows
            const container = document.getElementById('contact-rows-container');
            container.innerHTML = `
        <div class="contact-row" style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px; border-bottom: 1px dashed #eee; padding-bottom: 10px;">
            <input type="hidden" name="contact_id[]" value="">
            <div style="flex: 2;">
                <input type="text" name="contact_name[]" placeholder="Contact Person Name">
            </div>
            <div style="flex: 2;">
                <input type="text" name="contact_mobile[]" placeholder="10 Digit Mobile" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
            </div>
            <div style="flex: 0 0 auto;">
                <button type="button" class="btn btn-danger btn-xs" onclick="removeContactRow(this)">✕</button>
            </div>
        </div>
    `;

            openClientModal('modal-client');
        }

        function addContactRow() {
            const container = document.getElementById('contact-rows-container');
            const row = document.createElement('div');
            row.className = 'contact-row';
            row.style =
                'display: flex; gap: 10px; align-items: center; margin-bottom: 10px; border-bottom: 1px dashed #eee; padding-bottom: 10px;';
            row.innerHTML = `
        <input type="hidden" name="contact_id[]" value="">
        <div style="flex: 2;">
            <input type="text" name="contact_name[]" placeholder="Contact Person Name">
        </div>
        <div style="flex: 2;">
            <input type="text" name="contact_mobile[]" placeholder="10 Digit Mobile" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
        </div>
        <div style="flex: 0 0 auto;">
            <button type="button" class="btn btn-danger btn-xs" onclick="removeContactRow(this)">✕</button>
        </div>
    `;
            container.appendChild(row);
        }

        function removeContactRow(btn) {
            btn.closest('.contact-row').remove();
        }

        function editClient(id) {
            fetch(`{{ route('superadmin.fsr.clients.edit', ':id') }}`.replace(':id', id), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const client = data.client;
                        console.log("Role:", client.role_id);
                        console.log("Country:", client.country_id);
                        console.log("State:", client.state_id);
                        console.log("City:", client.city_id);
                        document.getElementById('client-id').value = client.id;
                        document.getElementById('field-company_name').value = client.company_name || '';
                        document.getElementById('field-fullname').value = client.fullname || '';
                   
                        document.getElementById('field-mobile').value = client.mobile || '';
                        document.getElementById('field-email').value = client.email || '';
                        document.getElementById('field-address1').value = client.address1 || '';
                        document.getElementById('field-address2').value = client.address2 || '';
                        document.getElementById('field-status').value = client.status || 'active';
                        
                        document.getElementById('field-role').value = client.role_id || '';
                        // document.getElementById('field-password').value = '';
                        // document.getElementById('field-password').required = false;
                        // document.getElementById('password-hint').style.display = 'block';
                        document.getElementById('status-field-wrapper').style.display = 'block';

                        // Populate geography sequentially
                        // loadCountries(client.country_id)
                        //     .then(() => loadStates(client.country_id, client.state_id))
                        //     .then(() => loadCities(client.state_id, client.city_id));

                        const countryId = client.country_id || 101;

                        document.getElementById('field-country').value = countryId;

                        loadStates(countryId, client.state_id)
                            .then(() => {
                                return loadCities(client.state_id, client.city_id);
                            });

                        // Populate contacts
                        const container = document.getElementById('contact-rows-container');
                        container.innerHTML = '';

                        const contacts = data.contacts || [];
                        if (contacts.length === 0) {
                            addContactRow(); // Add one empty row
                        } else {
                            contacts.forEach((contact, index) => {
                                const row = document.createElement('div');
                                row.className = 'contact-row';
                                row.style =
                                    'display: flex; gap: 10px; align-items: center; margin-bottom: 10px; border-bottom: 1px dashed #eee; padding-bottom: 10px;';
                                row.innerHTML = `
                        <input type="hidden" name="contact_id[]" value="${contact.id || ''}">
                        <div style="flex: 2;">
                            <input type="text" name="contact_name[]" value="${contact.name || ''}" placeholder="Contact Person Name">
                        </div>
                        <div style="flex: 2;">
                            <input type="text" name="contact_mobile[]" value="${contact.mobile || ''}" placeholder="10 Digit Mobile" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                        </div>
                        <div style="flex: 0 0 auto;">
                            <button type="button" class="btn btn-danger btn-xs" onclick="removeContactRow(this)">✕</button>
                        </div>
                    `;
                                container.appendChild(row);
                            });
                        }

                        document.getElementById('modal-title').textContent = '✏️ Edit Client';
                        openClientModal('modal-client');
                    }
                });
        }

        let clientToDelete = null;

        function deleteClient(id) {
            clientToDelete = id;
            openClientModal('modal-delete-confirm');
        }
      

        document.addEventListener('DOMContentLoaded', function() {

            const deleteBtn = document.getElementById('confirm-delete-btn');

            if (deleteBtn) {
                deleteBtn.addEventListener('click', function() {

                    if (!clientToDelete) return;

                    const btn = this;
                    const originalText = btn.textContent;

                    btn.disabled = true;
                    btn.textContent = 'Deleting...';

                    fetch(`{{ route('superadmin.fsr.clients.destroy', ':id') }}`.replace(':id',
                            clientToDelete), {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            btn.disabled = false;
                            btn.textContent = originalText;

                            closeClientModal('modal-delete-confirm');

                            if (data.success) {
                                loadClients(currentPage);
                            } else {
                                alert(data.message);
                            }
                        });
                });
            }

        });

        function openClientModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.add('open');
                const alertBox = el.querySelector('#client-alert');
                if (alertBox) alertBox.innerHTML = '';
            }
        }

        function closeClientModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('open');
        }

        document.addEventListener('DOMContentLoaded', function() {

            const clientForm = document.getElementById('client-form');

            if (!clientForm) {
                console.error('client-form not found');
                return;
            }

            clientForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const btn = document.getElementById('modal-submit-btn');
                const alertBox = document.getElementById('client-alert');
                const id = document.getElementById('client-id').value;

                const originalText = btn.textContent;

                btn.disabled = true;
                btn.textContent = 'Saving...';

                if (alertBox) {
                    alertBox.innerHTML = '';
                }

                const formData = new FormData(this);

                const url = id ?
                    `{{ route('superadmin.fsr.clients.update', ':id') }}`.replace(':id', id) :
                    `{{ route('superadmin.fsr.clients.store') }}`;

                fetch(url, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => {
                        if (!res.ok && res.status !== 422) {
                            throw new Error('Server returned ' + res.status);
                        }
                        return res.json();
                    })
                    .then(data => {

                        btn.disabled = false;
                        btn.textContent = originalText;

                        if (data.success) {

                            if (alertBox) {
                                alertBox.innerHTML =
                                    `<div class="alert alert-success">✅ ${data.message}</div>`;
                            }

                            loadClients(id ? currentPage : 1);

                            setTimeout(() => {
                            closeClientModal('modal-client');
                            }, 1500);

                        } else {

                            let errorHtml =
                                '<div class="alert alert-danger"><ul style="margin:0;padding-left:20px;">';

                            if (data.errors) {

                                Object.values(data.errors).forEach(errors => {
                                    errors.forEach(error => {
                                        errorHtml += `<li>${error}</li>`;
                                    });
                                });

                            } else {

                                errorHtml +=
                                    `<li>${data.message || 'Error saving client'}</li>`;
                            }

                            errorHtml += '</ul></div>';

                            if (alertBox) {
                                alertBox.innerHTML = errorHtml;
                            }
                        }

                    })
                    .catch(error => {

                        btn.disabled = false;
                        btn.textContent = originalText;

                        console.error(error);

                        if (alertBox) {
                            alertBox.innerHTML =
                                '<div class="alert alert-danger">Something went wrong.</div>';
                        }
                    });
            });

        });

   

        document.addEventListener('DOMContentLoaded', function() {

            const importForm = document.getElementById('import-form');

            if (!importForm) {
                console.error('import-form not found');
                return;
            }

            importForm.addEventListener('submit', function(e) {

                e.preventDefault();

                const btn = document.getElementById('import-submit-btn');
                const alertBox = document.getElementById('import-alert');

                const originalText = btn.textContent;

                btn.disabled = true;
                btn.textContent = 'Importing...';

                if (alertBox) {
                    alertBox.innerHTML = '';
                }

                const formData = new FormData(this);

                fetch("{{ route('superadmin.fsr.clients.import') }}", {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {

                        btn.disabled = false;
                        btn.textContent = originalText;

                        if (data.success) {

                            if (alertBox) {
                                alertBox.innerHTML =
                                    `<div class="alert alert-success">✅ ${data.message}</div>`;
                            }

                            loadClients(1);

                            setTimeout(() => {
                            closeClientModal('modal-import');
                            }, 2000);

                            if (typeof toast === 'function') {
                                toast(data.message, 'ok');
                            }

                        } else {

                            if (
                                data.errors &&
                                Array.isArray(data.errors) &&
                                data.errors.length > 0
                            ) {

                                let errHtml = `
                        <div class="alert alert-danger" style="padding:12px;max-height:200px;overflow-y:auto;">
                            ❌ ${data.message}
                            <ul style="margin:8px 0 0 20px;font-size:12px;">
                    `;

                                data.errors.forEach(error => {
                                    errHtml += `<li>${error}</li>`;
                                });

                                errHtml += `
                            </ul>
                        </div>
                    `;

                                if (alertBox) {
                                    alertBox.innerHTML = errHtml;
                                }

                            } else {

                                if (alertBox) {
                                    alertBox.innerHTML =
                                        `<div class="alert alert-danger">❌ ${data.message || 'Error importing clients'}</div>`;
                                }
                            }
                        }

                    })
                    .catch(error => {

                        btn.disabled = false;
                        btn.textContent = originalText;

                        console.error('Import Error:', error);

                        if (alertBox) {
                            alertBox.innerHTML =
                                `<div class="alert alert-danger">❌ Server error occurred</div>`;
                        }
                    });

            });

        });
    </script>

    <script>
    document.getElementById('exportForm').addEventListener('submit', function () {
        document.getElementById('export_search').value = document.getElementById('filter-search').value;
        document.getElementById('export_status').value = document.getElementById('filter-status').value;
        document.getElementById('export_from_date').value = document.getElementById('filter-from-date').value;
        document.getElementById('export_to_date').value = document.getElementById('filter-to-date').value;
    });
     </script>



    <script>
    document.addEventListener('click', function (e) {

        const btn = e.target.closest('.view-channel-balance');
        if (!btn) return;

        e.preventDefault();

        //const id = btn.dataset.id;

        const id = btn.dataset.id;

        if (!id || id === 'null') {
            alert('Channel Client ID not found.');
            return;
        }
         let url = `{{ route('superadmin.fsr.clients.channel-balance', ':id') }}`
                    .replace(':id', id);

        fetch(url)
        .then(response => {

            if (!response.ok) {
                throw new Error('No Data Found.');
            }

            return response.text();
        })
        .then(html => {

             document.querySelector('.topbar').style.display = 'none';

           document.getElementById('content-area').innerHTML = html;
       

            history.pushState({}, '', `/superadmin/fsr/clients/channel-balance/${id}`);

        })
        .catch(error => {
            alert(error.message);
        });

    });
    </script>

 
@endsection
