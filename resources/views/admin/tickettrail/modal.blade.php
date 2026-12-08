<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
<style>
  .grid-column-box{
     grid-template-columns: repeat(2, 1fr);
  }


  @media(max-width:575px){
     .grid-column-box{
        grid-template-columns: repeat(1, 1fr);
      }
  }
</style>

<!-- Ticket Trail Modal -->
<div class="modal-overlay" id="modal-tickettrail">
  <div class="modal" style="max-width: 850px;">
    <div class="modal-hdr">
      <h3 id="trail-modal-title">➕ Add New Ticket Trail</h3>
      <span class="modal-close" onclick="closeModal('modal-tickettrail')">✕</span>
    </div>
    <form id="tickettrail-form">
      @csrf
      <input type="hidden" name="id" id="trail-id">
      <div class="modal-body">
        <div id="trail-alert"></div>
        
        <div class="form-grid grid-column-box">
          <div class="field">
            <label class="lbl">Register Mobile <span style="color: red;">*</span></label>
            <input type="text" name="register_mobile_no" id="field-register_mobile_no" placeholder="Register Mobile" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
          </div>
          <div class="field">
            <label class="lbl">Calling Mobile</label>
            <input type="text" name="calling_mobile_no" id="field-calling_mobile_no" placeholder="Calling Mobile" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
          </div>
          <div class="field" id="shop-name-wrapper">
            <label class="lbl">Shop Name</label>
            <input type="text" name="shop_name" id="field-shop_name" placeholder="Shop Name">
          </div>
          <div class="field" id="client-name-wrapper">
            <label class="lbl">Client Name <span style="color: red;">*</span></label>
            <input type="text" name="client_name" id="field-client_name" placeholder="Client Name" required>
          </div>
          <div class="field">
            <label class="lbl">Call Category <span style="color: red;">*</span></label>
            <select name="call_category" id="field-call_category" required>
              <option value="">Select Category</option>
              @foreach($call_categories as $id => $name)
                <option value="{{ $id }}">{{ $name }}</option>
              @endforeach
            </select>
          </div>
          <div class="field">
           <label class="lbl">Call Type <span style="color: red;">*</span></label>
            <select name="call_type" id="field-call_type" required>
              <option value="">Select Type</option>
              <option value="Inbound">Inbound</option>
              <option value="Outbound">Outbound</option>
            </select>
          </div>
        {{-- </div> --}}

        {{-- <div class="form-grid grid-column-box" style="margin-top: 15px;"> --}}
          <div class="field">
            <label class="lbl">Status</label>
            <select name="status" id="field-trail-status" required>
              <option value="open">Open</option>
              <option value="close">Close</option>
            </select>
          </div>
          <div class="field">
            <label class="lbl">Master Category <span style="color: red;">*</span></label>
            <select name="master_category_id" id="field-master_category_id" required>
              <option value="">Select Master Category</option>
              @foreach($master_categories as $id => $name)
                <option value="{{ $id }}">{{ $name }}</option>
              @endforeach
            </select>
          </div>
          <div class="field">
            <label class="lbl">Category <span style="color: red;">*</span></label>
            <select name="category_id" id="field-category_id" required>
              <option value="">Select Category</option>
            </select>
          </div>
        {{-- </div> --}}

        {{-- <div class="form-grid grid-column-box" style="margin-top: 15px;"> --}}
          <div class="field">
            <label class="lbl">Sub Category <span style="color: red;">*</span></label>
            <select name="sub_category_id" id="field-sub_category_id" required>
              <option value="">Select Sub Category</option>
            </select>
          </div>
          <div class="field">
            <label class="lbl">Description</label>
            <select name="description" id="field-description">
              <option value="">Select Description</option>
            </select>
          </div>
          <div class="field">
            <label class="lbl">Assign To</label>
            <select name="reassign" id="field-reassign">
              <option value="">Select Employee</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" @selected($emp->phone == auth()->user()->mobile)>
                          {{ $emp->full_name }}
                      </option>
                @endforeach
            </select>
          </div>
        </div>

        <div class="field" style="margin-top: 15px;">
          <label class="lbl">Remark</label>
          <textarea name="remark" id="field-remark" rows="2" placeholder="Internal remarks..."></textarea>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modal-tickettrail')">Cancel</button>
        <button type="submit" class="btn btn-yellow" id="trail-submit-btn">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="modal-trail-delete-confirm">
  <div class="modal" style="max-width: 400px; text-align: center;">
    <div class="modal-hdr" style="justify-content: center;">
      <h3 style="margin:0;">⚠️ Confirm Deletion</h3>
    </div>
    <div class="modal-body" style="padding: 30px;">
      <div style="font-size: 50px; margin-bottom: 15px;">🗑️</div>
      <h3 style="margin-bottom: 10px;">Are you sure?</h3>
      <p style="color: var(--muted); margin-bottom: 25px;">This action cannot be undone. This trail record will be permanently deleted.</p>
      <div style="display: flex; gap: 10px; justify-content: center;">
        <button type="button" class="btn btn-outline" onclick="closeModal('modal-trail-delete-confirm')">No, Cancel</button>
        <button type="button" class="btn btn-danger" id="confirm-trail-delete-btn">Yes, Delete It</button>
      </div>
    </div>
  </div>
</div>

<!-- History Modal -->
<div class="modal-overlay" id="modal-history">
  <div class="modal" style="max-width: 1000px;">
    <div class="modal-hdr">
      <h3 id="history-modal-title">📜 Ticket Trail History</h3>
      <span class="modal-close" onclick="closeModal('modal-history')">✕</span>
    </div>
    <div class="modal-body" style="padding: 0;">
      <div id="history-content" style="max-height: 500px; overflow-y: auto; padding:10px;">
        <table class="performance-table history-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Date</th>
              <th>Status</th>
              <th>Call Type</th>
              <th>Call Category</th>
              <th>Category</th>
              <th>Sub Category</th>
              <th>Description</th>
              <th>Remark</th>
              <th>Assigned To</th>
              <th>By</th>
            </tr>
          </thead>
          <tbody id="history-table-body">
            <!-- Dynamic history content -->
          </tbody>
        </table>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modal-history')">Close</button>
    </div>
  </div>
</div>
