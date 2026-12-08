<style>
  .client-management-form{
        grid-template-columns: repeat(2, 1fr);
  }

 @media(max-width:991px){
    .card-02{
      background: transparent;
      box-shadow: none;
    }

    .card-02 .card-hdr{
      padding: 14px 0px;
      border-bottom: none;
    }

    .card-02 .card-body {
      padding: 0px;
    }
 }

  @media(max-width:575px){
     .client-management-form{
        grid-template-columns: repeat(1, 1fr);
      }
      .field.span2 {
          grid-column: span 1;
      }
  }
</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Client Management</h1>
    <p>Manage client information and relationships</p>
  </div>
  <div style="display:flex; flex-wrap:wrap; gap:10px;">
    <a href="javascript:void(0)" onclick="exportClientsCSV()" class="btn btn-outline" style="text-decoration:none; display:inline-flex; align-items:center;">📥 Export CSV</a>
    <button onclick="openModal('modal-import')" class="btn btn-outline" style="display:inline-flex; align-items:center;">📤 Import CSV</button>
    <button onclick="addClient()" class="btn btn-yellow">+ Add Client</button>
  </div>
</div>

<!-- Filter Card -->
<div class="card" style="margin-bottom: 25px; padding: 20px; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.05);">
  <div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; align-items: flex-end;">
    <div class="field">
      <label class="lbl">Search</label>
      <input type="text" id="filter-search" placeholder="Name, Shop or Mobile..." oninput="debounceLoad()">
    </div>
    <div class="field">
      <label class="lbl">Status</label>
      <select id="filter-status" onchange="loadClients(1)">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
    </div>
    <div class="field" style="display: flex; gap: 10px;">
      <button class="btn btn-outline" style="width: 100%; height: 42px; justify-content:center;" onclick="clearFilters()">🧹 Clear</button>
    </div>
  </div>
</div>

<div class="card card-02">
  <div class="card-hdr" style="display: flex; justify-content: space-between; align-items: center;">
    <span class="card-hdr-title">Clients (<span id="client-count">0</span>)</span>
    <div id="trail-count-small" style="font-size: 12px; font-weight: 600; color: var(--muted); background: #f3f4f6; padding: 4px 10px; border-radius: 6px;">
        Showing Results
    </div>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table id="clients-table">
        <thead>
          <tr>
            <th class="sortable active" onclick="setSort('id')">ID <span id="sort-icon-id" class="sort-icon" title="Sort by ID">▼</span></th>
            <th class="sortable" onclick="setSort('shop_name')">Shop Name <span id="sort-icon-shop_name" class="sort-icon" title="Sort by Shop Name">↕️</span></th>
            <th>Full Name</th>
            <!-- <th>Username</th> -->
            <th>Mobile</th>
            <th>Email</th>
            <th>Address</th>
            <!-- <th class="sortable" onclick="setSort('status')">Status <span id="sort-icon-status" class="sort-icon" title="Sort by Status">↕️</span></th> -->
            <th class="sortable" onclick="setSort('created_at')">Created <span id="sort-icon-created_at" class="sort-icon" title="Sort by Creation Date">↕️</span></th>
            <th>Actions</th>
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
    </div>

    <!-- Pagination links -->
    <div id="pagination-links" class="pagination-container" style="margin-top: 20px; display: flex; justify-content: center; gap: 5px;"></div>
  </div>
</div>

<!-- Client Modal (Add/Edit) -->
<div class="modal-overlay" id="modal-client">
  <div class="modal" style="max-width: 800px;">
    <div class="modal-hdr">
      <h3 id="modal-title">➕ Add New Client</h3>
      <span class="modal-close" onclick="closeModal('modal-client')">✕</span>
    </div>
    <form id="client-form">
      @csrf
      <input type="hidden" name="id" id="client-id">
      <div class="modal-body">
        <div id="client-alert"></div>
        <div class="form-grid client-management-form">
          <div class="field">
            <label class="lbl">Shop Name *</label>
            <input type="text" name="shop_name" id="field-shop_name" placeholder="Enter shop name" required>
          </div>
          <div class="field">
            <label class="lbl">Client Name *</label>
            <input type="text" name="full_name" id="field-full_name" placeholder="Enter owner full name" required>
          </div>
          <!-- Username field hidden and no longer required -->
          <div class="field" style="display: none;">
            <label class="lbl">Username *</label>
            <input type="text" name="username" id="field-username" placeholder="Pick a username" 
                   pattern="^\S*$" title="No spaces allowed"
                   onkeydown="if(event.key===' ') return false;">
          </div>
          <div class="field" id="password-field-group">
            <label class="lbl">Password</label>
            <input type="password" name="password" id="field-password" placeholder="Enter password">
            <small id="password-hint" style="font-size:10px;color:var(--muted);display:none;">Leave blank to keep current password</small>
          </div>
          <div class="field">
            <label class="lbl">Mobile *</label>
            <input type="text" name="mobile" id="field-mobile" placeholder="10 digit mobile number" required 
                   pattern="[0-9]{10}" maxlength="10" title="Must be exactly 10 digits"
                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
          </div>
          <div class="field">
            <label class="lbl">Email</label>
            <input type="email" name="email" id="field-email" placeholder="client@example.com">
          </div>
          <div class="field span2">
            <label class="lbl">Address</label>
            <textarea name="address" id="field-address" rows="2" placeholder="Full business address"></textarea>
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
          <div class="field" id="status-field-wrapper">
            <label class="lbl">Status</label>
            <select name="status" id="field-status">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>

        <!-- Contact Persons Section -->
        <div style="margin-top: 25px; border-top: 1px solid var(--border); padding-top: 20px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h4 style="font-size: 13px; font-weight: 700; color: var(--k); margin: 0;">👥 Contact Persons</h4>
            <button type="button" class="btn btn-xs btn-yellow" onclick="addContactRow()">+ Add More</button>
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
                  <input type="text" name="contact_mobile[]" placeholder="10 digit mobile" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                  <button type="button" class="btn btn-danger btn-xs" onclick="removeContactRow(this)">✕</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modal-client')">Cancel</button>
        <button type="submit" class="btn btn-yellow" id="modal-submit-btn">Save Client</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="modal-delete-confirm">
  <div class="modal" style="max-width: 400px;">
    <div class="modal-hdr" style="background: var(--red);">
      <h3>🗑️ Confirm Deletion</h3>
      <span class="modal-close" onclick="closeModal('modal-delete-confirm')">✕</span>
    </div>
    <div class="modal-body" style="text-align: center; padding: 30px 20px;">
      <div style="font-size: 40px; margin-bottom: 15px;">⚠️</div>
      <p style="font-weight: 600; font-size: 15px; margin-bottom: 8px;">Are you sure?</p>
      <p style="color: var(--muted); font-size: 13px;">This action cannot be undone. This client will be permanently removed.</p>
    </div>
    <div class="modal-footer" style="justify-content: center; padding-bottom: 25px; border:none;">
      <button class="btn btn-outline" onclick="closeModal('modal-delete-confirm')">Cancel</button>
      <button class="btn btn-danger" id="confirm-delete-btn">Yes, Delete</button>
    </div>
  </div>
</div>

<!-- Import Modal -->
<div class="modal-overlay" id="modal-import">
  <div class="modal" style="max-width: 450px;">
    <div class="modal-hdr">
      <h3>📤 Import Clients CSV</h3>
      <span class="modal-close" onclick="closeModal('modal-import')">✕</span>
    </div>
    <form id="import-form" enctype="multipart/form-data">
      @csrf
      <div class="modal-body">
        <div id="import-alert"></div>
        <div class="field">
          <label class="lbl">Select Excel or CSV File</label>
          <input type="file" name="csv_file" accept=".csv, .xlsx, .xls" required>
          <small style="color:var(--muted); margin-top:8px; display:block; font-size: 11px; line-height: 1.45;">
            <strong>Supported Excel & CSV Formats (Auto-detected):</strong><br>
            • <strong>Retailer Format:</strong> Requires a column named <code>Retailer</code>.<br>
            • <strong>Mini Retailer Format:</strong> Requires a column named <code>Mini Retailer</code>.<br>
            • <strong>Distributor Format:</strong> Requires a column named <code>Distributor Name</code>.<br>
            • <strong>Super Distributor Name Format:</strong> Requires a column named <code>Super Distributor Name</code>.<br>
            <span style="display:block; margin-top:5px; color:#c2410c;">Note: The sheet must contain a <code>Mobile</code> column with 10-digit numbers to identify each client. Data will be imported/updated directly into <strong>FSR Clients</strong>.</span>
          </small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modal-import')">Cancel</button>
        <button type="submit" class="btn btn-yellow" id="import-submit-btn">Start Import</button>
      </div>
    </form>
  </div>
</div>
