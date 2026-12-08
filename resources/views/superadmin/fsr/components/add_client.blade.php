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
                        <input type="hidden" name="role_id" value="{{ $roleId }}">
                         <div class="field">
                            <label class="lbl">Role</label>
                           <input type="text" class="form-control" value="{{ $roleName }}" readonly>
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
