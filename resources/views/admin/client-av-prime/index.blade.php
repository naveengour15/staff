@extends('layouts.admin')

@section('title', 'Clients (AV-Prime)')
@section('page-title', 'Client Management')
@section('page-sub', 'Manage client information and relationships')

@section('content')
<style>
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
  }

  /* Alert styles */
  .alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 15px; }
  .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
  .alert-err { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
  .alert ul { margin: 0; padding-left: 20px; }
  .alert li { margin: 3px 0; }

  /* Modal CSS */
  .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 200; display: none; align-items: center; justify-content: center; padding: 20px; backdrop-filter: blur(2px); }
  .modal-overlay.open { display: flex; }
  .modal { background: var(--w); border-radius: 14px; width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.25); }
  .modal-hdr { background: var(--k); padding: 16px 22px; display: flex; align-items: center; justify-content: space-between; border-radius: 14px 14px 0 0; }
  .modal-hdr h3 { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; color: var(--w); margin: 0; }
  .modal-close { color: rgba(255,255,255,0.4); cursor: pointer; font-size: 18px; line-height: 1; }
  .modal-body { padding: 22px; }
  .modal-footer { padding: 14px 22px; border-top: 1px solid var(--border); display: flex; gap: 8px; justify-content: flex-end; }
  .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
  .field { display: flex; flex-direction: column; gap: 5px; }
  .field.span3 { grid-column: span 3; }
  label.lbl { font-size: 10.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.4px; }

  /* Sorting Styling */
  .sortable { cursor: pointer; position: relative; transition: all 0.2s; }
  .sortable:hover { background: rgba(0,0,0,0.05) !important; }
  .sort-icon { font-size: 10px; margin-left: 5px; color: #9ca3af; transition: color 0.2s; }
  .sortable:hover .sort-icon { color: var(--k); }
  .sortable.active .sort-icon { color: var(--k); font-weight: 900; }

  /* Pagination Styling */
  .pagination-container { margin-top: 20px; display: flex; justify-content: center; align-items: center; gap: 5px; }
  .page-link { padding: 8px 14px; border-radius: 8px; background: #fff; border: 1px solid var(--border); color: var(--k); cursor: pointer; font-size: 13px; font-weight: 600; transition: all 0.2s; }
  .page-link:hover { border-color: var(--k); background: #f9fafb; }
  .page-link.active { background: var(--k); color: #fff; border-color: var(--k); }
  .page-link.disabled { opacity: 0.5; cursor: not-allowed; }
</style>

@include('admin.client-av-prime.modals')

@push('scripts')
<script>
let currentPage = 1;
let debounceTimer;
let currentSortBy = 'id';
let currentSortDir = 'desc';

document.addEventListener('DOMContentLoaded', function() {
    loadClients();
    loadCountries();
});

function debounceLoad() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => { loadClients(1); }, 500);
}

function clearFilters() {
    document.getElementById('filter-search').value = '';
    document.getElementById('filter-status').value = '';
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
    if (activeTh) {
        activeTh.classList.add('active');
        const icon = activeTh.querySelector('.sort-icon');
        if (icon) icon.textContent = currentSortDir === 'asc' ? '▲' : '▼';
    }
    
    loadClients(1);
}

// Geography Loaders
function loadCountries(selectedId = null) {
    const el = document.getElementById('field-country');
    return fetch('{{ route("admin.get-countries") }}')
        .then(res => res.json())
        .then(data => {
            el.innerHTML = '<option value="">Select Country</option>';
            data.forEach(c => {
                el.innerHTML += `<option value="${c.id}" ${selectedId == c.id ? 'selected' : (c.id == 101 ? 'selected' : '')}>${c.name}</option>`;
            });
        }).catch(err => console.error(err));
}

function loadStates(countryId, selectedId = null) {
    const el = document.getElementById('field-state');
    const cityEl = document.getElementById('field-city');
    
    if (!countryId) {
        el.innerHTML = '<option value="">Select State</option>';
        cityEl.innerHTML = '<option value="">Select City</option>';
        return Promise.resolve();
    }

    return fetch(`{{ route("admin.get-states", ":id") }}`.replace(':id', countryId))
        .then(res => res.json())
        .then(data => {
            el.innerHTML = '<option value="">Select State</option>';
            data.forEach(s => {
                el.innerHTML += `<option value="${s.id}" ${selectedId == s.id ? 'selected' : ''}>${s.name}</option>`;
            });
        }).catch(err => console.error(err));
}

function loadCities(stateId, selectedId = null) {
    const el = document.getElementById('field-city');
    if (!stateId) {
        el.innerHTML = '<option value="">Select City</option>';
        return Promise.resolve();
    }

    return fetch(`{{ route("admin.get-cities", ":id") }}`.replace(':id', stateId))
        .then(res => res.json())
        .then(data => {
            el.innerHTML = '<option value="">Select City</option>';
            data.forEach(c => {
                el.innerHTML += `<option value="${c.id}" ${selectedId == c.id ? 'selected' : ''}>${c.name}</option>`;
            });
        }).catch(err => console.error(err));
}

function loadClients(page = 1) {
    currentPage = page;
    const tbody = document.getElementById('client-table-body');
    const countEl = document.getElementById('client-count');
    const paginationEl = document.getElementById('pagination-links');
    
    const search = document.getElementById('filter-search').value;
    const status = document.getElementById('filter-status').value;

    tbody.innerHTML = `<tr><td colspan="10" style="text-align:center;padding:40px;"><div class="loading-spinner"></div></td></tr>`;
    
    let url = new URL("{{ route('admin.clients.av-prime') }}");
    url.searchParams.append('page', page);
    url.searchParams.append('search', search);
    url.searchParams.append('status', status);
    url.searchParams.append('sort_by', currentSortBy);
    url.searchParams.append('sort_dir', currentSortDir);

    fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => { throw err; });
        }
        return response.json();
    })
    .then(data => {
        const clients = data.data || [];
        countEl.textContent = data.total || 0;

        if (clients.length === 0) {
            tbody.innerHTML = `<tr><td colspan="10" style="text-align:center;padding:40px;color:var(--muted);">No clients found matching the criteria.</td></tr>`;
            paginationEl.innerHTML = '';
            return;
        }

        tbody.innerHTML = clients.map((client, index) => {
            const statusBadge = client.status === 'active' 
                ? '<span class="badge badge-green">✅ Active</span>' 
                : '<span class="badge badge-gray">❌ Inactive</span>';
            
            const createdDate = client.created_at ? new Date(client.created_at).toLocaleDateString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric'
            }) : '—';

            return `
                <tr>
                    <td data-label="ID">${client.id}</td>
                    <td data-label="Shop Name"><strong>${client.shop_name || '—'}</strong></td>
                    <td data-label="Client Name">${client.full_name || '—'}</td>
                    <td data-label="Mobile">${client.mobile || '—'}</td>
                    <td data-label="Email">${client.email || '—'}</td>
                    <td data-label="Address"><div style="max-width:220px;">${client.address || '—'}</div></td>
                    <td data-label="Status">${statusBadge}</td>
                    <td data-label="Created">${createdDate}</td>
                    <td data-label="Actions">
                        <div style="display:flex; gap:6px; white-space:nowrap;">
                            <button onclick="editClient(${client.id})" class="btn btn-outline btn-xs">✏️ Edit</button>
                            <button onclick="deleteClient(${client.id})" class="btn btn-danger btn-xs">🗑️ Delete</button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
        
        renderPagination(data);
    })
    .catch(error => {
        console.error('Error loading clients:', error);
        tbody.innerHTML = `<tr><td colspan="10" style="text-align:center;padding:40px;color:var(--red);">Failed to load clients.</td></tr>`;
    });
}

function renderPagination(data) {
    const el = document.getElementById('pagination-links');
    if (!data.links || data.last_page <= 1) { el.innerHTML = ''; return; }
    
    let html = `<button class="page-link ${data.current_page === 1 ? 'disabled' : ''}" onclick="loadClients(${data.current_page - 1})" ${data.current_page === 1 ? 'disabled' : ''}>&laquo;</button>`;
    
    let startPage = Math.max(1, data.current_page - 2);
    let endPage = Math.min(data.last_page, startPage + 4);
    if (endPage - startPage < 4) startPage = Math.max(1, endPage - 4);
    
    for (let i = startPage; i <= endPage; i++) {
        html += `<button class="page-link ${i === data.current_page ? 'active' : ''}" onclick="loadClients(${i})">${i}</button>`;
    }
    
    html += `<button class="page-link ${data.current_page === data.last_page ? 'disabled' : ''}" onclick="loadClients(${data.current_page + 1})" ${data.current_page === data.last_page ? 'disabled' : ''}>&raquo;</button>`;
    el.innerHTML = html;
}

function exportClientsCSV() {
    const search = document.getElementById('filter-search').value;
    const status = document.getElementById('filter-status').value;

    let url = new URL("{{ route('admin.clients.av-prime.export') }}");
    url.searchParams.append('search', search);
    url.searchParams.append('status', status);
    url.searchParams.append('sort_by', currentSortBy);
    url.searchParams.append('sort_dir', currentSortDir);

    window.location.href = url.href;
}

function addClient() {
    document.getElementById('client-form').reset();
    document.getElementById('client-id').value = '';
    document.getElementById('modal-title').textContent = '➕ Add New Client';
    document.getElementById('password-hint').style.display = 'none';
    document.getElementById('field-password').required = false;
    document.getElementById('status-field-wrapper').style.display = 'none';
    const alertBox = document.getElementById('client-alert');
    if (alertBox) alertBox.innerHTML = '';
    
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
    
    openModal('modal-client');
}

function addContactRow() {
    const container = document.getElementById('contact-rows-container');
    const row = document.createElement('div');
    row.className = 'contact-row';
    row.style = 'display: flex; gap: 10px; align-items: center; margin-bottom: 10px; border-bottom: 1px dashed #eee; padding-bottom: 10px;';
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
    const alertBox = document.getElementById('client-alert');
    if (alertBox) alertBox.innerHTML = '';
    
    fetch(`{{ route("admin.clients.av-prime.edit", ":id") }}`.replace(':id', id), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const client = data.client;
            document.getElementById('client-id').value = client.id;
            document.getElementById('field-shop_name').value = client.shop_name || '';
            document.getElementById('field-full_name').value = client.full_name || '';
            document.getElementById('field-username').value = client.username || '';
            document.getElementById('field-mobile').value = client.mobile || '';
            document.getElementById('field-email').value = client.email || '';
            document.getElementById('field-address').value = client.address || '';
            document.getElementById('field-pincode').value = client.pincode || '';
            document.getElementById('field-status').value = client.status || 'active';
            
            document.getElementById('field-password').value = '';
            document.getElementById('field-password').required = false;
            document.getElementById('password-hint').style.display = 'block';
            document.getElementById('status-field-wrapper').style.display = 'block';
            
            // Populate geography sequentially
            loadCountries(client.country_id || 101)
                .then(() => loadStates(client.country_id || 101, client.state_id))
                .then(() => loadCities(client.state_id, client.city_id));
            
            // Populate contacts
            const container = document.getElementById('contact-rows-container');
            container.innerHTML = '';
            
            const contacts = data.contacts || [];
            if (contacts.length === 0) {
                addContactRow();
            } else {
                contacts.forEach((contact) => {
                    const row = document.createElement('div');
                    row.className = 'contact-row';
                    row.style = 'display: flex; gap: 10px; align-items: center; margin-bottom: 10px; border-bottom: 1px dashed #eee; padding-bottom: 10px;';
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
            openModal('modal-client');
        } else {
            alert(data.message || 'Error fetching client details.');
        }
    }).catch(err => {
        console.error(err);
        alert('Failed to load client details.');
    });
}

let clientToDelete = null;
function deleteClient(id) { clientToDelete = id; openModal('modal-delete-confirm'); }
document.getElementById('confirm-delete-btn').addEventListener('click', function() {
    if (!clientToDelete) return;
    const btn = this; const originalText = btn.textContent; btn.disabled = true; btn.textContent = 'Deleting...';
    fetch(`{{ route("admin.clients.av-prime.destroy", ":id") }}`.replace(':id', clientToDelete), {
        method: 'DELETE', headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}", 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    }).then(async res => {
        let data = {};
        try { data = await res.json(); } catch(e) { data = { success: false, message: 'Delete failed' }; }
        return data;
    }).then(data => {
        btn.disabled = false; btn.textContent = originalText; closeModal('modal-delete-confirm');
        if (data.success) { 
            loadClients(currentPage); 
            if (typeof toast === 'function') toast(data.message, 'ok'); 
        } else { 
            alert(data.message || 'Error deleting client'); 
        }
        clientToDelete = null;
    }).catch(error => { 
        btn.disabled = false; btn.textContent = originalText; 
        console.error('Error:', error); 
        alert('Server error occurred'); 
        clientToDelete = null; 
    });
});

function openModal(id) {
    const el = document.getElementById(id);
    if (el) { 
        el.classList.add('open'); 
        const alertBox = el.querySelector('#client-alert') || el.querySelector('#import-alert'); 
        if (alertBox) alertBox.innerHTML = ''; 
    }
}
function closeModal(id) { const el = document.getElementById(id); if (el) el.classList.remove('open'); }

document.getElementById('client-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('modal-submit-btn');
    const alertBox = document.getElementById('client-alert');
    const id = document.getElementById('client-id').value;
    const originalText = btn.textContent;
    btn.disabled = true; 
    btn.textContent = 'Saving...'; 
    alertBox.innerHTML = '';
    
    const formData = new FormData(this);
    const url = id ? `{{ route("admin.clients.av-prime.update", ":id") }}`.replace(':id', id) : "{{ route('admin.clients.av-prime.store') }}";
    
    fetch(url, { 
        method: 'POST', 
        body: formData, 
        headers: { 
            'X-Requested-With': 'XMLHttpRequest', 
            'Accept': 'application/json' 
        } 
    })
    .then(async res => {
        let data = {};
        try {
            data = await res.json();
        } catch (err) {
            data = { success: false, message: 'HTTP ' + res.status + ': ' + res.statusText };
        }
        return { ok: res.ok, status: res.status, data: data };
    })
    .then(({ ok, status, data }) => {
        btn.disabled = false; 
        btn.textContent = originalText;
        
        if (ok && data.success) {
            alertBox.innerHTML = `<div class="alert alert-success">✅ ${data.message}</div>`;
            loadClients(id ? currentPage : 1); 
            setTimeout(() => closeModal('modal-client'), 1200);
            if (typeof toast === 'function') toast(data.message, 'ok');
        } else {
            let errorHtml = '<div class="alert alert-err"><ul style="margin:0; padding-left:20px; font-size:12px;">';
            if (data.errors && typeof data.errors === 'object') { 
                Object.values(data.errors).forEach(errGroup => { 
                    if (Array.isArray(errGroup)) {
                        errGroup.forEach(error => { errorHtml += `<li>${error}</li>`; }); 
                    } else if (typeof errGroup === 'string') {
                        errorHtml += `<li>${errGroup}</li>`;
                    }
                }); 
            } else if (data.message) { 
                errorHtml += `<li>${data.message}</li>`; 
            } else {
                errorHtml += `<li>Error saving client. Please check the entered details.</li>`;
            }
            errorHtml += '</ul></div>'; 
            alertBox.innerHTML = errorHtml;
            
            // Scroll modal to top so error is visible
            const modalEl = document.getElementById('modal-client').querySelector('.modal');
            if (modalEl) modalEl.scrollTop = 0;
        }
    })
    .catch(err => { 
        btn.disabled = false; 
        btn.textContent = originalText; 
        alertBox.innerHTML = `<div class="alert alert-err"><ul style="margin:0; padding-left:20px; font-size:12px;"><li>${err.message || 'Network error occurred.'}</li></ul></div>`; 
        const modalEl = document.getElementById('modal-client').querySelector('.modal');
        if (modalEl) modalEl.scrollTop = 0;
    });
});

document.getElementById('import-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('import-submit-btn');
    const alertBox = document.getElementById('import-alert');
    const originalText = btn.textContent;
    btn.disabled = true; 
    btn.textContent = 'Importing...'; 
    alertBox.innerHTML = '';
    
    const formData = new FormData(this);
    fetch("{{ route('admin.clients.av-prime.import') }}", { 
        method: 'POST', 
        body: formData, 
        headers: { 
            'X-Requested-With': 'XMLHttpRequest', 
            'Accept': 'application/json' 
        } 
    })
    .then(async res => {
        let data = {};
        try { data = await res.json(); } catch(e) { data = { success: false, message: 'Server response error' }; }
        return { ok: res.ok, data: data };
    })
    .then(({ ok, data }) => {
        btn.disabled = false; 
        btn.textContent = originalText;
        if (ok && data.success) { 
            alertBox.innerHTML = `<div class="alert alert-success">✅ ${data.message}</div>`; 
            loadClients(1); 
            setTimeout(() => closeModal('modal-import'), 2000); 
            if (typeof toast === 'function') toast(data.message, 'ok'); 
        } else { 
            if (data.errors && Array.isArray(data.errors) && data.errors.length > 0) {
                let errHtml = `<div class="alert alert-err" style="max-height:200px; overflow-y:auto;">❌ ${data.message || 'Import failed'}<br><ul style="margin:8px 0 0 20px; font-size:12px;">`;
                data.errors.forEach(e => { errHtml += `<li>${e}</li>`; });
                errHtml += '</ul></div>';
                alertBox.innerHTML = errHtml;
            } else { 
                alertBox.innerHTML = `<div class="alert alert-err">❌ ${data.message || 'Error importing clients'}</div>`; 
            }
        }
    })
    .catch(err => { 
        btn.disabled = false; 
        btn.textContent = originalText; 
        alertBox.innerHTML = `<div class="alert alert-err">❌ ${err.message || 'Server error occurred'}</div>`; 
    });
});
</script>
@endpush
@endsection
