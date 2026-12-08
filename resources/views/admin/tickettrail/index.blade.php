@extends('layouts.admin')

@section('title', 'Ticket Trails')
@section('page-title', 'Ticket Trail Management')
@section('page-sub', 'Complete history and tracking for support tickets')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@php
    $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
@endphp
<style>
    .ticket-trails-search-box{
        grid-template-columns: repeat(5, 1fr) !important;
    }

    @media(max-width:1199px){
        .ticket-trails-search-box{
            grid-template-columns: repeat(3, 1fr) !important;
        }
    }
  @media (max-width: 991px) {
    .tbl-wrap { overflow-x: unset; }
    .tbl-wrap table { min-width: unset; width: 100%; }
    .tbl-wrap table, .tbl-wrap thead, .tbl-wrap tbody, .tbl-wrap tr { display: block; }
    .tbl-wrap thead { display: none; }
    .tbl-wrap tbody tr { border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 14px; padding: 12px 14px; background: #fff; }
    .tbl-wrap tbody td:first-child { display: flex; align-items: start; justify-content: flex-start; padding: 0px 0px 10px 0px; flex-direction: column; gap: 5px; margin-bottom: 6px; border-bottom: 1px solid #e5e7eb; }
    .tbl-wrap tbody td:first-child::before { display: none; }
    .tbl-wrap tbody td:not(:first-child) { display: flex; justify-content: space-between; align-items: start; padding: 8px 0; border-bottom: 0.5px solid #f3f4f6; font-size: 13px; gap: 8px; }
    .tbl-wrap tbody td:not(:first-child):last-child { border-bottom: none; }
    .tbl-wrap tbody td:not(:first-child)::before { content: attr(data-label); font-size: 12px; color: #6b7280; font-weight: 600; white-space: nowrap; padding-top: 3px; }
    .tbl-wrap tbody td:not(:first-child) > * { flex-wrap: wrap; justify-content: end; }
    .ticket-trails-search-box{
            grid-template-columns: repeat(2, 1fr) !important;
    }

    .table-container{
        overflow-x:hidden !important;
    }
  }

     @media(max-width:575px){
        .ticket-trails-search-box{
            grid-template-columns: repeat(1, 1fr) !important;
        }
    }

  /* Modal CSS */
  .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 200 !important; display: none; align-items: center; justify-content: center; padding: 20px; backdrop-filter: blur(2px); }
  .modal-overlay.open { display: flex; }
  .modal { background: var(--w); border-radius: 14px; width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.25); }
  .modal-hdr { background: var(--k); padding: 16px 22px; display: flex; align-items: center; justify-content: space-between; border-radius: 14px 14px 0 0; }
  .modal-hdr h3 { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; color: var(--w); margin: 0; }
  .modal-close { color: rgba(255,255,255,0.4); cursor: pointer; font-size: 18px; line-height: 1; }
  .modal-body { padding: 22px; }
  .modal-footer { padding: 14px 22px; border-top: 1px solid var(--border); display: flex; gap: 8px; justify-content: flex-end; }
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .field { display: flex; flex-direction: column; gap: 5px; }
  label.lbl { font-size: 10.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.4px; }

  .btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
  }

  /* Pagination Styling */
  .pagination-container { margin-top: 25px; display: flex; justify-content: center; align-items: center; gap: 5px; }
  .page-link { padding: 8px 14px; border-radius: 8px; background: #fff; border: 1px solid var(--border); color: var(--k); cursor: pointer; font-size: 13px; font-weight: 600; transition: all 0.2s; }
  .page-link:hover { border-color: var(--k); background: #f9fafb; }
  .page-link.active { background: var(--k); color: #fff; border-color: var(--k); }
  .page-link.disabled { opacity: 0.5; cursor: not-allowed; }

  /* Sorting Styling */
  .sortable { cursor: pointer; position: relative; transition: all 0.2s; }
  .sortable:hover { background: rgba(255,255,255,0.08) !important; }
  .sort-icon { font-size: 10px; margin-left: 5px; color: rgba(245, 196, 0, 0.5); transition: color 0.2s; }
  .sortable:hover .sort-icon { color: var(--y); }
  .sortable.active .sort-icon { color: var(--y); font-weight: 900; }
  .sortable.active { background: rgba(0, 0, 0, 0.05)important; }

  
</style>

<div class="performance-container">
  <div class="performance-header">
    <div class="header-left">
      <h1 class="title">Ticket Trails 🎫 </h1>
      <p class="subtitle">Complete history and tracking for support tickets</p>
    </div>
    <div class="header-right" style="display: flex; flex-wrap:wrap; gap: 10px; margin: 15px 0;">
      
        @if(\App\Helpers\PermissionHelper::checkPermission('tickets', 'add'))
            <button class="btn btn-yellow" onclick="addTrail()">
                <span>Add New Ticket ➕</span>
            </button>
        @endif
        @if(\App\Helpers\PermissionHelper::checkPermission('tickets', 'export'))
            <button class="btn btn-outline" onclick="exportCSV()">
                <span>Export CSV 📥</span>
            </button>
        @endif
    </div>
  </div>

  <!-- Pass Permissions to JavaScript -->
  <script>
    const userPermissions = {
      canEdit: {{ \App\Helpers\PermissionHelper::checkPermission('tickets', 'edit') ? 'true' : 'false' }},
      canDelete: {{ \App\Helpers\PermissionHelper::checkPermission('tickets', 'delete') ? 'true' : 'false' }}
    };
  </script>

  <!-- Filter Card -->
  <div class="performance-card" style="margin-bottom: 25px; padding: 20px; border-radius:12px; background: var(--w); box-shadow: var(--shadow);">
    <div class="form-grid ticket-trails-search-box" style=" gap: 15px; align-items: flex-end;">
      <div class="field">
        <label class="lbl">Search</label>
        <input type="text" id="filter-search" placeholder="Name, Mobile or Description..." oninput="debounceLoad()">
      </div>
      <div class="field">
        <label class="lbl">Status</label>
        <select id="filter-status" onchange="loadTrails(1)">
          <option value="">All Status</option>
          <option value="open">Open</option>
          <option value="close">Close</option>
        </select>
      </div>
      <div class="field">
        <label class="lbl">From Date</label>
        <input type="date" id="filter-from-date" onchange="loadTrails(1)">
      </div>
      <div class="field">
        <label class="lbl">To Date</label>
        <input type="date" id="filter-to-date" onchange="loadTrails(1)">
      </div>
      <div class="field" style="display: flex; gap: 10px;">
        <button class="btn btn-primary" style="width: 100%; height: 39px; justify-content: center;" onclick="clearFilters()">🧹 Clear</button>
      </div>
    </div>
  </div>

  <!-- Small Stats Row -->
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding: 0 5px;">
    <div style="font-size: 13px; font-weight: 600; color: var(--muted); background: #f3f4f6; padding: 6px 14px; border-radius: 8px; border: 1px solid #e5e7eb;">
        Total Results: <span id="trail-count-small" style="color: var(--k); font-weight: 800;">0</span>
    </div>
  </div>

  <div class="performance-card">
    <div class="table-container ticket-trails-table" style="overflow-x: auto;">
      <table class="performance-table trail-table">
        <thead>
          <tr>
            <th class="sortable active">Ticket NO</th>
            <th>Assign To</th>
            <th>By</th>
            <th>Shop Name</th>
            <th class="sortable" onclick="setSort('register_mobile_no')">Mobile<span id="sort-icon-register_mobile_no" class="sort-icon">↕️</span></th>
            <th>Call Category</th>
            <th>Call Type</th>
            <th class="sortable" onclick="setSort('status')">Status <span id="sort-icon-status" class="sort-icon">↕️</span></th>
            <th>Master</th>
            <th>Category</th>
            <th>Sub Cat</th>
            <th>Description</th>
            <th>Remark</th>
            <th class="sortable" onclick="setSort('created_at')">Date <span id="sort-icon-created_at" class="sort-icon">↕️</span></th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="trail-table-body">
          <tr>
            <td colspan="15" style="text-align:center;padding:40px;">
              <div class="loading-spinner"></div>
              <p style="margin-top:10px;color:var(--muted);">Loading ticket trails...</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination links -->
    <div id="pagination-links" class="pagination-container"></div>
  </div>
</div>

@include('admin.tickettrail.modal')

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.select2-container { z-index: 99999 !important; }
.select2-container .select2-selection--single { height: 38px; font-size:13px; border: 1.5px solid var(--border); border-radius: 7px; background: var(--g1); padding: 5px; width: 100%; display: flex; align-items: center; }
.select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
.select2-results__option--selectable {
    cursor: pointer;
    font-size: 13px;
}
</style>
<script>
let currentPage = 1;
let debounceTimer;
let currentSortBy = 'id';
let currentSortDir = 'desc';
let isSubmitting = false;

document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    const formatDate = (date) => {
        let d = new Date(date), month = '' + (d.getMonth() + 1), day = '' + d.getDate(), year = d.getFullYear();
        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;
        return [year, month, day].join('-');
    };

    //document.getElementById('filter-from-date').value = formatDate(firstDay);
   //document.getElementById('filter-to-date').value = formatDate(today);
    loadTrails();

    const mobileInput = document.getElementById('field-register_mobile_no');
    const shopInput = document.getElementById('field-shop_name');
    const clientInput = document.getElementById('field-client_name');
    mobileInput.addEventListener('input', function() {
        const val = this.value.trim();
        if (val.length === 10) {
            fetch(`{{ route($routePrefix . '.ticket-trails.search-client') }}?mobile=${val}`)
                .then(res => res.json())
                .then(data => {
                    if (data.exists) {
                        shopInput.value = data.shop_name;
                        shopInput.readOnly = true;
                        shopInput.style.backgroundColor = '#f9f9f9';
                        
                        clientInput.value = data.full_name;
                        clientInput.readOnly = true;
                        clientInput.style.backgroundColor = '#f9f9f9';
                    } else {
                        shopInput.value = '';
                        shopInput.readOnly = false;
                        shopInput.style.backgroundColor = '';
                        shopInput.placeholder = 'Enter Shop Name manually';
                        
                        clientInput.value = '';
                        clientInput.readOnly = false;
                        clientInput.style.backgroundColor = '';
                        clientInput.placeholder = 'Enter Client Name manually';
                    }
                });
        }
    });
});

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
    
    loadTrails(1);
}

function debounceLoad() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => { loadTrails(1); }, 500);
}

function clearFilters() {
    document.getElementById('filter-search').value = '';
    document.getElementById('filter-status').value = '';
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    const formatDate = (date) => {
        let d = new Date(date), month = '' + (d.getMonth() + 1), day = '' + d.getDate(), year = d.getFullYear();
        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;
        return [year, month, day].join('-');
    };
    document.getElementById('filter-from-date').value = "";
    document.getElementById('filter-to-date').value = "";
    loadTrails(1);
}

const callCategories = {!! json_encode($call_categories) !!};

function loadTrails(page = 1) {
    currentPage = page;
    const tbody = document.getElementById('trail-table-body');
    const countEl = document.getElementById('trail-count-small');
    const paginationEl = document.getElementById('pagination-links');
    const search = document.getElementById('filter-search').value;
    const status = document.getElementById('filter-status').value;
    const fromDate = document.getElementById('filter-from-date').value;
    const toDate = document.getElementById('filter-to-date').value;

    tbody.innerHTML = `<tr><td colspan="15" style="text-align:center;padding:40px;"><div class="loading-spinner"></div></td></tr>`;
    let url = new URL("{{ route('admin.ticket-trails.index') }}");
    url.searchParams.append('page', page);
    url.searchParams.append('search', search);
    url.searchParams.append('status', status);
    url.searchParams.append('from_date', fromDate);
    url.searchParams.append('to_date', toDate);
    url.searchParams.append('sort_by', currentSortBy);
    url.searchParams.append('sort_dir', currentSortDir);

    fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        const trails = data.data || [];
        countEl.textContent = data.total || 0;
        if (trails.length === 0) {
            tbody.innerHTML = `<tr><td colspan="15" style="text-align:center;padding:40px;color:var(--muted);">No ticket trails found matching the criteria.</td></tr>`;
            paginationEl.innerHTML = '';
            return;
        }
        tbody.innerHTML = trails.map((ticket) => {
            const latest = ticket.latest_trail;
            let statusClass = ticket.status === 'close' ? 'badge-red' : 'badge-green';
            const createdDate = ticket.created_at ? new Date(ticket.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';
            const createdByName = ticket.created_by ? ticket.created_by.name : '—';
            const updatedByName = ticket.updated_by ? ticket.updated_by.name : '—';
            const shopName = ticket.client ? ticket.client.shop_name : (latest ? (latest.shop_name || '—') : '—');
            const callingMobile = latest ? (latest.calling_mobile_no || '—') : '—';
            const callCat = latest && latest.call_category_relation ? latest.call_category_relation.name : (latest && callCategories[latest.call_category] ? callCategories[latest.call_category] : '—');
            const masterCat = latest && latest.master_category ? latest.master_category.name : '—';
            const cat = latest && latest.category ? latest.category.name : '—';
            const subCat = latest && latest.sub_category ? latest.sub_category.name : '—';
            const desc = latest && latest.ticket_description ? latest.ticket_description.description : (latest ? (latest.description || '—') : '—');
            const remark = latest ? (latest.remark || '—') : '—';
            const reassign = latest && latest.assigned_employee ? latest.assigned_employee.full_name : (latest ? (latest.reassign || '—') : '—');

            let editBtnHtml = '';
            if (latest && userPermissions.canEdit) {
                editBtnHtml = `<button onclick="editTrail(${latest.id})" class="btn btn-outline btn-xs">✏️ Edit</button>`;
                // if (ticket.status === 'close' && ticket.has_open_ticket) {
                //     editBtnHtml = `<button class="btn btn-outline btn-xs" style="opacity:0.5; cursor:not-allowed;" title="Cannot edit a closed ticket while an active open ticket exists for this mobile number." onclick="Swal.fire('Not Allowed', 'Cannot edit a closed ticket while an open ticket exists for this mobile number.', 'warning')">✏️ Edit</button>`;
                // } else {
                //     editBtnHtml = `<button onclick="editTrail(${latest.id})" class="btn btn-outline btn-xs">✏️ Edit</button>`;
                // }
            }

            const remarkText = latest ? String(latest.remark || '—') : '—';
            let remarkHtml = remarkText;
            if (remarkText.length > 30) {
                const truncated = remarkText.substring(0, 30) + '...';
                const safeRemark = encodeURIComponent(remarkText).replace(/'/g, "%27");
                remarkHtml = `<span>${truncated}</span> <a href="javascript:void(0)" onclick="openRemarkModal('${safeRemark}')" style="color:#2563eb; text-decoration:underline; font-weight:600; font-size:11px; margin-left:4px;">View More</a>`;
            }

            return `
                <tr>
                    <td data-label="Ticket No">${ticket.ticket_no || '—'}</td>
                    <td data-label="Assign To">${reassign}</td>
                    <td data-label="By">Created: ${createdByName} Updated: ${updatedByName}</td>
                    <td data-label="Shop Name"><strong>${shopName}</strong></td>
                    <td data-label="Mobile">
                        Reg: ${ticket.register_mobile_no || '—'}<br>
                        Call: ${callingMobile || '—'}
                    </td>
                   
                    <td data-label="Call Category">${callCat}</td>
                    <td data-label="Call Type">${latest ? (latest.call_type || '—') : '—'}</td>
                    <td data-label="Status"><span class="badge ${statusClass}">${ticket.status.toUpperCase()}</span></td>
                    <td data-label="Master">${masterCat}</td>
                    <td data-label="Category">${cat}</td>
                    <td data-label="Sub Cat">${subCat}</td>
                    <td data-label="Description"><div style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="${desc}">${desc}</div></td>
                    <td data-label="Remark"><div>${remarkHtml}</div></td>
                    <td data-label="Date">${createdDate}</td>
                    <td data-label="Actions">
                        <div class="trail-table-action-btn">
                            <button onclick="viewHistory(${ticket.id})" class="btn btn-outline btn-xs">👁️ View</button>
                            ${editBtnHtml}
                            ${latest && userPermissions.canDelete ? `<button onclick="deleteTrail(${ticket.id})" class="btn btn-danger btn-xs">🗑️ Delete</button>` : ''}
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
        renderPagination(data);
    })
    .catch(error => {
        console.error('Error:', error);
        tbody.innerHTML = `<tr><td colspan="15" style="text-align:center;padding:40px;color:var(--red);">Failed to load trails.</td></tr>`;
    });
}

function renderPagination(data) {
    const el = document.getElementById('pagination-links');
    if (!data.links || data.last_page <= 1) { el.innerHTML = ''; return; }
    let html = `<button class="page-link ${data.current_page === 1 ? 'disabled' : ''}" onclick="loadTrails(${data.current_page - 1})" ${data.current_page === 1 ? 'disabled' : ''}>&laquo;</button>`;
    let startPage = Math.max(1, data.current_page - 2), endPage = Math.min(data.last_page, startPage + 4);
    if (endPage - startPage < 4) startPage = Math.max(1, endPage - 4);
    for (let i = startPage; i <= endPage; i++) { html += `<button class="page-link ${i === data.current_page ? 'active' : ''}" onclick="loadTrails(${i})">${i}</button>`; }
    html += `<button class="page-link ${data.current_page === data.last_page ? 'disabled' : ''}" onclick="loadTrails(${data.current_page + 1})" ${data.current_page === data.last_page ? 'disabled' : ''}>&raquo;</button>`;
    el.innerHTML = html;
}

function exportCSV() {
    const search = document.getElementById('filter-search').value;
    const status = document.getElementById('filter-status').value;
    const fromDate = document.getElementById('filter-from-date').value;
    const toDate = document.getElementById('filter-to-date').value;

    let url = new URL("{{ route('admin.ticket-trails.export') }}");
    url.searchParams.append('search', search);
    url.searchParams.append('status', status);
    url.searchParams.append('from_date', fromDate);
    url.searchParams.append('to_date', toDate);
    url.searchParams.append('sort_by', currentSortBy);
    url.searchParams.append('sort_dir', currentSortDir);

    window.location.href = url.href;
}

document.getElementById('field-master_category_id').addEventListener('change', function() {
    const masterId = this.value;
    const categorySelect = document.getElementById('field-category_id');
    const subCategorySelect = document.getElementById('field-sub_category_id');
    categorySelect.innerHTML = '<option value="">Loading...</option>';
    subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
    if (!masterId) { categorySelect.innerHTML = '<option value="">Select Category</option>'; return; }
    fetch(`{{ route('admin.ticket-trails.get-categories', ':id') }}`.replace(':id', masterId)).then(res => res.json()).then(data => {
        let html = '<option value="">Select Category</option>';
        for (const [id, name] of Object.entries(data)) { html += `<option value="${id}">${name}</option>`; }
        categorySelect.innerHTML = html;
    });
});

document.getElementById('field-category_id').addEventListener('change', function() {
    const categoryId = this.value;
    const subCategorySelect = document.getElementById('field-sub_category_id');
    const descriptionSelect = document.getElementById('field-description');
    subCategorySelect.innerHTML = '<option value="">Loading...</option>';
    descriptionSelect.innerHTML = '<option value="">Select Description</option>';
    if (!categoryId) { subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>'; return; }
    fetch(`{{ route('admin.ticket-trails.get-subcategories', ':id') }}`.replace(':id', categoryId)).then(res => res.json()).then(data => {
        let html = '<option value="">Select Sub Category</option>';
        for (const [id, name] of Object.entries(data)) { html += `<option value="${id}">${name}</option>`; }
        subCategorySelect.innerHTML = html;
    });
});

document.getElementById('field-sub_category_id').addEventListener('change', function() {
    const subCategoryId = this.value;
    const masterId = document.getElementById('field-master_category_id').value;
    const categoryId = document.getElementById('field-category_id').value;
    const descriptionSelect = document.getElementById('field-description');
    descriptionSelect.innerHTML = '<option value="">Loading...</option>';
    if (!subCategoryId) { descriptionSelect.innerHTML = '<option value="">Select Description</option>'; return; }
    fetch(`{{ route('admin.ticket-trails.get-descriptions') }}?master_id=${masterId}&category_id=${categoryId}&subcategory_id=${subCategoryId}`).then(res => res.json()).then(data => {
        let html = '<option value="">Select Description</option>';
        for (const [id, name] of Object.entries(data)) { html += `<option value="${id}">${name}</option>`; }
        descriptionSelect.innerHTML = html;
    });
});

function addTrail() {
    document.getElementById('tickettrail-form').reset();
    document.getElementById('trail-id').value = '';
    document.getElementById('trail-modal-title').textContent = '➕ Add New Ticket Trail';
    
    // Reset readOnly and background styles for shop name and client name
    const shopInput = document.getElementById('field-shop_name');
    if (shopInput) {
        shopInput.readOnly = false;
        shopInput.style.backgroundColor = '';
        shopInput.placeholder = 'Shop Name';
    }
    
    const clientInput = document.getElementById('field-client_name');
    if (clientInput) {
        clientInput.readOnly = false;
        clientInput.style.backgroundColor = '';
        clientInput.placeholder = 'Client Name';
    }
    
    // Reset dynamic category dropdowns
    const categorySelect = document.getElementById('field-category_id');
    if (categorySelect) {
        categorySelect.innerHTML = '<option value="">Select Category</option>';
    }
    const subCategorySelect = document.getElementById('field-sub_category_id');
    if (subCategorySelect) {
        subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
    }
    const descriptionSelect = document.getElementById('field-description');
    if (descriptionSelect) {
        descriptionSelect.innerHTML = '<option value="">Select Description</option>';
    }
    
    // Reset submit button state
    const btn = document.getElementById('trail-submit-btn');
    if (btn) {
        btn.disabled = false;
        btn.textContent = 'Save Changes';
    }
    
    $('#field-reassign').trigger('change');
    openModal('modal-tickettrail');
}

function editTrail(id) {
    fetch(`{{ route('admin.ticket-trails.edit', ':id') }}`.replace(':id', id), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const trail = data.trail;
            document.getElementById('trail-id').value = trail.id;
            document.getElementById('field-register_mobile_no').value = trail.register_mobile_no || '';
            document.getElementById('field-calling_mobile_no').value = trail.calling_mobile_no || '';
            document.getElementById('field-call_category').value = trail.call_category || '';
            document.getElementById('field-call_type').value = trail.call_type || '';
            document.getElementById('field-trail-status').value = trail.status;
            document.getElementById('field-master_category_id').value = trail.master_category_id || '';
            if (trail.master_category_id) {
                fetch(`{{ route('admin.ticket-trails.get-categories', ':id') }}`.replace(':id', trail.master_category_id)).then(res => res.json()).then(data => {
                    const catSelect = document.getElementById('field-category_id');
                    let html = '<option value="">Select Category</option>';
                    for (const [id, name] of Object.entries(data)) { html += `<option value="${id}">${name}</option>`; }
                    catSelect.innerHTML = html;
                    catSelect.value = trail.category_id || '';
                    if (trail.category_id) {
                        fetch(`{{ route('admin.ticket-trails.get-subcategories', ':id') }}`.replace(':id', trail.category_id)).then(res => res.json()).then(data => {
                            const subSelect = document.getElementById('field-sub_category_id');
                            let sHtml = '<option value="">Select Sub Category</option>';
                            for (const [id, name] of Object.entries(data)) { sHtml += `<option value="${id}">${name}</option>`; }
                            subSelect.innerHTML = sHtml;
                            subSelect.value = trail.sub_category_id || '';
                            if (trail.sub_category_id) {
                                fetch(`{{ route('admin.ticket-trails.get-descriptions') }}?master_id=${trail.master_category_id}&category_id=${trail.category_id}&subcategory_id=${trail.sub_category_id}`).then(res => res.json()).then(data => {
                                    const descSelect = document.getElementById('field-description');
                                    let dHtml = '<option value="">Select Description</option>';
                                    for (const [id, name] of Object.entries(data)) { dHtml += `<option value="${id}">${name}</option>`; }
                                    descSelect.innerHTML = dHtml;
                                    descSelect.value = trail.description || '';
                                });
                            }
                        });
                    }
                });
            } else {
                document.getElementById('field-category_id').innerHTML = '<option value="">Select Category</option>';
                document.getElementById('field-sub_category_id').innerHTML = '<option value="">Select Sub Category</option>';
                document.getElementById('field-description').innerHTML = '<option value="">Select Description</option>';
            }
            document.getElementById('field-remark').value = trail.remark || '';
            document.getElementById('field-reassign').value = trail.reassign || '';
            $('#field-reassign').trigger('change');
            document.getElementById('field-shop_name').value = (trail.client ? trail.client.shop_name : '') || '';
            if (document.getElementById('field-shop_name').value) {
                document.getElementById('field-shop_name').readOnly = true;
                document.getElementById('field-shop_name').style.backgroundColor = '#f9f9f9';
            } else {
                document.getElementById('field-shop_name').readOnly = false;
                document.getElementById('field-shop_name').style.backgroundColor = '';
            }

            document.getElementById('field-client_name').value = (trail.client ? trail.client.retailer : '') || '';
            if (document.getElementById('field-client_name').value) {
                document.getElementById('field-client_name').readOnly = true;
                document.getElementById('field-client_name').style.backgroundColor = '#f9f9f9';
            } else {
                document.getElementById('field-client_name').readOnly = false;
                document.getElementById('field-client_name').style.backgroundColor = '';
            }
            document.getElementById('trail-modal-title').textContent = '✏️ Edit Ticket Trail';
            openModal('modal-tickettrail');
        }
    });
}

function viewHistory(id) {
    const tbody = document.getElementById('history-table-body');
    tbody.innerHTML = '<tr><td colspan="10" style="text-align:center;padding:20px;">Loading history...</td></tr>';
    openModal('modal-history');

    fetch(`{{ route('admin.ticket-trails.history', ':id') }}`.replace(':id', id), {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const history = data.history || [];
            if (history.length === 0) {
                tbody.innerHTML = '<tr><td colspan="11" style="text-align:center;padding:20px;">No history found.</td></tr>';
                return;
            }
            tbody.innerHTML = history.map(h => {
                const date = h.created_at ? new Date(h.created_at).toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—';
                const statusClass = h.status === 'close' ? 'badge-red' : 'badge-green';
                const callCatName = h.call_category_relation ? h.call_category_relation.name : (callCategories[h.call_category] || '—');
                        const historyRemarkText = h.remark ? String(h.remark) : '—';
                        let historyRemarkHtml = historyRemarkText;
                        if (historyRemarkText.length > 30) {
                            const trunc = historyRemarkText.substring(0, 30) + '...';
                            const encRemark = encodeURIComponent(historyRemarkText).replace(/'/g, "%27");
                            historyRemarkHtml = `<span>${trunc}</span> <a href="javascript:void(0)" onclick="openRemarkModal('${encRemark}')" style="color:#2563eb; text-decoration:underline; font-weight:600; font-size:11px; margin-left:4px;">View More</a>`;
                        }

                return `
                    <tr>
                        <td data-label="ID">${h.id}</td>
                        <td data-label="Date" style="font-size:11px;">${date}</td>
                        <td data-label="Status"><span class="badge ${statusClass}">${h.status.toUpperCase()}</span></td>
                        <td data-label="Call Type">${h.call_type || '—'}</td>
                        <td data-label="Call Category">${callCatName}</td>
                        <td data-label="Master Category">${h.master_category ? h.master_category.name : '—'}</td>
                        <td data-label="Sub Category">${h.sub_category ? h.sub_category.name : '—'}</td>
                        <td data-label="Description"><div style="max-width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="${h.ticket_description ? h.ticket_description.description : (h.description || '')}">${h.ticket_description ? h.ticket_description.description : (h.description || '—')}</div></td>
                        <td data-label="Remark"><div>${historyRemarkHtml}</div></td>
                        <td data-label="Assigned To">${h.assigned_employee ? h.assigned_employee.full_name : (h.reassign || '—')}</td>
                        <td data-label="Updated By" style="font-size:11px;">${h.user ? h.user.name : 'System'}</td>
                    </tr>
                `;
            }).join('');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        tbody.innerHTML = '<tr><td colspan="11" style="text-align:center;padding:20px;color:var(--red);">Failed to load history.</td></tr>';
    });
}

let trailToDelete = null;
function deleteTrail(id) { trailToDelete = id; openModal('modal-trail-delete-confirm'); }
document.getElementById('confirm-trail-delete-btn').addEventListener('click', function() {
    if (!trailToDelete) return;
    const btn = this; const originalText = btn.textContent; btn.disabled = true; btn.textContent = 'Deleting...';
    fetch(`{{ route('admin.ticket-trails.destroy', ':id') }}`.replace(':id', trailToDelete), {
        method: 'DELETE', headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}", 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    }).then(response => response.json()).then(data => {
        btn.disabled = false; btn.textContent = originalText; closeModal('modal-trail-delete-confirm');
        if (data.success) { loadTrails(currentPage); if (typeof toast === 'function') toast(data.message, 'ok'); } else { alert(data.message || 'Error deleting trail'); }
        trailToDelete = null;
    }).catch(error => { btn.disabled = false; btn.textContent = originalText; alert('Server error occurred'); trailToDelete = null; });
});

document.getElementById('tickettrail-form').addEventListener('submit', function(e) {
    e.preventDefault();
    if (isSubmitting) return;
    isSubmitting = true;
    const btn = document.getElementById('trail-submit-btn');
    const alertBox = document.getElementById('trail-alert');
    const id = document.getElementById('trail-id').value;
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Saving Changes...';
    alertBox.innerHTML = '<div style="text-align: center; color: var(--muted); font-weight: 600; margin-bottom: 15px;">⏳ Saving changes, please wait...</div>';
    const formData = new FormData(this);
    const url = id ? `{{ route('admin.ticket-trails.update', ':id') }}`.replace(':id', id) : "{{ route('admin.ticket-trails.store') }}";
    if(id) formData.append('_method', 'PUT');
    fetch(url, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } }).then(res => res.json()).then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            isSubmitting = false;
            btn.disabled = false;
            btn.textContent = originalText;
            let errorHtml = '<div class="alert alert-err" style="padding:12px 15px;">';
            if (data.errors) {
                errorHtml += '<div style="font-weight:700; margin-bottom:5px;">⚠️ Please fix the following:</div>';
                errorHtml += '<ul style="margin:0; padding-left:20px; font-size:12px;">';
                Object.values(data.errors).forEach(errGroup => { errGroup.forEach(error => { errorHtml += `<li>${error}</li>`; }); });
                errorHtml += '</ul>';
            } else { errorHtml += `❌ ${data.message || 'Error saving trail'}`; }
            errorHtml += '</div>'; alertBox.innerHTML = errorHtml;
        }
    }).catch(err => {
        isSubmitting = false;
        btn.disabled = false;
        btn.textContent = originalText;
        alert('Something went wrong');
    });
});

function openModal(id) {
    const el = document.getElementById(id);
    if (el) { el.classList.add('open'); const alertBox = el.querySelector('#trail-alert'); if (alertBox) alertBox.innerHTML = ''; }
    
    // Initialize select2
    if(id === 'modal-tickettrail') {
        isSubmitting = false;
        setTimeout(() => {
            if (!$('#field-reassign').hasClass("select2-hidden-accessible")) {
                $('#field-reassign').select2({
                    dropdownParent: $('#modal-tickettrail'),
                    placeholder: "Search employee...",
                    width: '100%'
                });
            }
        }, 100);
    }
}

function closeModal(id) { const el = document.getElementById(id); if (el) el.classList.remove('open'); }

function openRemarkModal(encodedRemark) {
    const remark = decodeURIComponent(encodedRemark);
    document.getElementById('fullRemarkText').textContent = remark;
    document.getElementById('remarkModal').style.display = 'flex';
}

function closeRemarkModal() {
    document.getElementById('remarkModal').style.display = 'none';
}
</script>

{{-- Remark View More Modal --}}
<div id="remarkModal" style="display:none;position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;">
    <div style="background:#fff;border-radius:12px;width:90%;max-width:500px;max-height:80vh;display:flex;flex-direction:column;box-shadow:0 10px 25px rgba(0,0,0,0.2);">
        <div style="padding:16px 20px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;">
            <h4 style="margin:0;font-size:16px;color:#1e293b;">Ticket Remark</h4>
            <button onclick="closeRemarkModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#64748b;">&times;</button>
        </div>
        <div style="padding:20px;overflow-y:auto;flex:1;">
            <p id="fullRemarkText" style="white-space: pre-wrap; word-wrap: break-word; font-size: 14px; color: #334155; margin: 0;"></p>
        </div>
    </div>
</div>

@endpush
@endsection
