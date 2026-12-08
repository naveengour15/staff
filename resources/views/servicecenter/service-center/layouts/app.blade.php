<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — Chalo Online</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Syne:wght@600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

@include('servicecenter.admin.common.style')
</head>
<body>

<!-- ═══════════ APP SCREEN ═══════════ -->
<div class="app-screen active" id="app-screen">
  <aside class="sidebar" id="sidebar">
     @include('servicecenter.service-center.layouts.sidemenu')
  </aside>

  <div class="main">
    <div class="topbar">
      <div>
          <div class="topbar-title" id="topbar-title">
              @yield('title', 'Admin Dashboard')
          </div>

          <div class="topbar-sub" id="topbar-sub">
              @yield('subtitle', 'Full network overview & tracking')
          </div>
      </div>

        <div style="margin-left:auto;">
            @yield('topbar-action')
        </div>
    </div>
    <div class="content" id="content">

     @yield('content')
     
    </div>
  </div>
</div>

<!-- ═══════════ MODALS ═══════════ -->

<!-- Add Service Center -->
<div class="modal-overlay" id="modal-sc">
  <div class="modal">
    <div class="modal-hdr"><h3>🏢 Register Service Center</h3><span class="modal-close" onclick="closeModal('modal-sc')">✕</span></div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="field span2"><label class="lbl">Service Center Name *</label><input type="text" id="nsc-name" placeholder="e.g. Bhopal Care Point"></div>
        <div class="field"><label class="lbl">Owner / Manager Name *</label><input type="text" id="nsc-owner"></div>
        <div class="field"><label class="lbl">Mobile No *</label><input type="text" id="nsc-mobile" placeholder="10-digit mobile"></div>
        <div class="field"><label class="lbl">Email</label><input type="email" id="nsc-email"></div>
        <div class="field"><label class="lbl">City *</label><input type="text" id="nsc-city"></div>
        <div class="field span2"><label class="lbl">Full Address *</label><textarea id="nsc-address" rows="2"></textarea></div>
        <div class="field"><label class="lbl">Login Password *</label><input type="text" id="nsc-pass" placeholder="Set login password"></div>
        <div class="field"><label class="lbl">Status</label>
          <select id="nsc-status"><option value="active">Active</option><option value="inactive">Inactive</option></select>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-sc')">Cancel</button>
      <button class="btn btn-yellow" onclick="saveServiceCenter()">Register Service Center</button>
    </div>
  </div>
</div>

<!-- Add Engineer -->
<div class="modal-overlay" id="modal-eng">
  <div class="modal">
    <div class="modal-hdr"><h3>🧑‍🔧 Register Engineer / Staff</h3><span class="modal-close" onclick="closeModal('modal-eng')">✕</span></div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="field span2" id="neng-sc-field">
          <label class="lbl">Service Center *</label>
          <select id="neng-sc"></select>
        </div>
        <div class="field span2"><label class="lbl">Engineer Name *</label><input type="text" id="neng-name"></div>
        <div class="field"><label class="lbl">Mobile No *</label><input type="text" id="neng-mobile"></div>
        <div class="field"><label class="lbl">Email</label><input type="email" id="neng-email"></div>
        <div class="field"><label class="lbl">Specialization</label>
          <select id="neng-spec"><option>Electronics</option><option>Mechanical</option><option>Electrical</option><option>General</option></select>
        </div>
        <div class="field"><label class="lbl">Login Password *</label><input type="text" id="neng-pass" placeholder="Set login password"></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-eng')">Cancel</button>
      <button class="btn btn-yellow" onclick="saveEngineer()">Register Engineer</button>
    </div>
  </div>
</div>

<!-- (legacy comment removed) -->
<!-- Add Category -->
<div class="modal-overlay" id="modal-category">
  <div class="modal">
    <div class="modal-hdr"><h3>🗂️ Add Category</h3><span class="modal-close" onclick="closeModal('modal-category')">✕</span></div>
    <div class="modal-body">
      <div class="field"><label class="lbl">Category Name *</label><input type="text" id="ncat-name" placeholder="e.g. Air Conditioner"></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-category')">Cancel</button>
      <button class="btn btn-yellow" onclick="saveCategory()">Add Category</button>
    </div>
  </div>
</div>

<!-- Add Sub-category -->
<div class="modal-overlay" id="modal-subcategory">
  <div class="modal">
    <div class="modal-hdr"><h3>🗂️ Add Sub-Category</h3><span class="modal-close" onclick="closeModal('modal-subcategory')">✕</span></div>
    <div class="modal-body">
      <input type="hidden" id="nsub-cat-id">
      <div class="field"><label class="lbl">Category</label><div class="detail-val" id="nsub-cat-label" style="padding:8px 0;"></div></div>
      <div class="field"><label class="lbl">Sub-Category Name *</label><input type="text" id="nsub-name" placeholder="e.g. Split AC"></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-subcategory')">Cancel</button>
      <button class="btn btn-yellow" onclick="saveSubcategory()">Add Sub-Category</button>
    </div>
  </div>
</div>

<!-- Add/Edit Catalog Product -->
<div class="modal-overlay" id="modal-catalog-product">
  <div class="modal xwide">
    <div class="modal-hdr"><h3>🧩 Add Product to Catalog</h3><span class="modal-close" onclick="closeModal('modal-catalog-product')">✕</span></div>
    <div class="modal-body">
      <input type="hidden" id="cp-id">
      <div class="form-grid cols3" style="margin-bottom:10px;">
        <div class="field"><label class="lbl">Product Code *</label><input type="text" id="cp-code" placeholder="e.g. VS-AC-15T"></div>
        <div class="field span2"><label class="lbl">Product Name *</label><input type="text" id="cp-name" placeholder="e.g. Voltas 1.5T Split AC"></div>
        <div class="field"><label class="lbl">Category *</label><select id="cp-cat" onchange="catSelectChanged('cp')"></select></div>
        <div class="field"><label class="lbl">Sub-Category</label><select id="cp-sub"></select></div>
        <div class="field"><label class="lbl">Model No</label><input type="text" id="cp-model" placeholder="e.g. VS15-2026"></div>
      </div>
      <div class="field" style="margin-bottom:14px;">
        <label class="lbl">Product Photo</label>
        <input type="file" accept="image/*" id="cp-photo-input" style="display:none;" onchange="handlePhoto(this,'cp-photo-preview')">
        <div class="photo-upload" onclick="document.getElementById('cp-photo-input').click()">📎 Click to upload product photo</div>
        <div class="photo-preview" id="cp-photo-preview"></div>
      </div>
      <div class="detail-label" style="margin-bottom:8px;">Parts Used In This Product (name, S.No/code, photo, details)</div>
      <div id="cp-parts-rows"></div>
      <button type="button" class="btn btn-outline btn-sm" onclick="addCatalogPartRow()">+ Add Another Part</button>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-catalog-product')">Cancel</button>
      <button class="btn btn-yellow" onclick="saveCatalogProduct()">Save Product</button>
    </div>
  </div>
</div>

<!-- Catalog Product Detail -->
<div class="modal-overlay" id="modal-catalog-detail">
  <div class="modal wide">
    <div class="modal-hdr"><h3 id="catalog-detail-title">🧩 Product Detail</h3><span class="modal-close" onclick="closeModal('modal-catalog-detail')">✕</span></div>
    <div class="modal-body" id="catalog-detail-body"></div>
  </div>
</div>

<!-- Product Detail (view fitted parts) -->
<div class="modal-overlay" id="modal-product-detail">
  <div class="modal wide">
    <div class="modal-hdr"><h3 id="prod-detail-title">📦 Product Detail</h3><span class="modal-close" onclick="closeModal('modal-product-detail')">✕</span></div>
    <div class="modal-body" id="prod-detail-body"></div>
  </div>
</div>

<!-- Create Ticket -->
<div class="modal-overlay" id="modal-ticket">
  <div class="modal wide">
    <div class="modal-hdr"><h3>🎫 Create New Ticket</h3><span class="modal-close" onclick="closeModal('modal-ticket')">✕</span></div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="field span2">
          <label class="lbl">Customer Serial No *</label>
          <div style="display:flex;gap:8px;">
            <input type="text" id="ntk-serial" placeholder="e.g. SN2026XXXX" style="flex:1;" onblur="checkPartsInfo('ntk-serial','ntk-parts-info')">
            <button type="button" class="btn btn-outline btn-sm" onclick="checkPartsInfo('ntk-serial','ntk-parts-info')">🔍 Check Fitted Parts</button>
          </div>
          <div id="ntk-parts-info"></div>
        </div>
        <div class="field"><label class="lbl">Customer Name *</label><input type="text" id="ntk-name"></div>
        <div class="field"><label class="lbl">Mobile No *</label><input type="text" id="ntk-mobile"></div>
        <div class="field"><label class="lbl">Assign Service Center</label>
          <select id="ntk-sc"><option value="">— Assign later —</option></select>
        </div>
        <div class="field"><label class="lbl">Priority</label>
          <select id="ntk-priority"><option value="normal">Normal</option><option value="urgent">Urgent</option></select>
        </div>
        <div class="field span2"><label class="lbl">Customer Address *</label><textarea id="ntk-address" rows="2"></textarea></div>
        <div class="field span2"><label class="lbl">Issue Detail *</label><textarea id="ntk-issue" rows="3" placeholder="Describe the problem reported by the customer"></textarea></div>
        <div class="field span2">
          <label class="lbl">Bill / Purchase Photo</label>
          <div class="photo-upload" onclick="document.getElementById('ntk-bill-input').click()">📎 Click to upload bill photo</div>
          <input type="file" id="ntk-bill-input" accept="image/*" style="display:none;" onchange="handlePhoto(this,'ntk-bill-preview')">
          <div class="photo-preview" id="ntk-bill-preview"></div>
        </div>
      </div>

    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-ticket')">Cancel</button>
      <button class="btn btn-yellow" onclick="saveTicket()">Create Ticket</button>
    </div>
  </div>
</div>

<!-- Edit Ticket (admin — full access) -->
<div class="modal-overlay" id="modal-edit-ticket">
  <div class="modal wide">
    <div class="modal-hdr"><h3>✎ Edit Ticket Details</h3><span class="modal-close" onclick="closeModal('modal-edit-ticket')">✕</span></div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="field"><label class="lbl">Customer Serial No *</label>
          <div style="display:flex;gap:8px;">
            <input type="text" id="etk-serial" style="flex:1;" onblur="checkPartsInfo('etk-serial','etk-parts-info')">
            <button type="button" class="btn btn-outline btn-sm" onclick="checkPartsInfo('etk-serial','etk-parts-info')">🔍</button>
          </div>
          <div id="etk-parts-info"></div>
        </div>
        <div class="field"><label class="lbl">Customer Name *</label><input type="text" id="etk-name"></div>
        <div class="field"><label class="lbl">Mobile No *</label><input type="text" id="etk-mobile"></div>
        <div class="field"><label class="lbl">Priority</label>
          <select id="etk-priority"><option value="normal">Normal</option><option value="urgent">Urgent</option></select>
        </div>
        <div class="field span2"><label class="lbl">Customer Address *</label><textarea id="etk-address" rows="2"></textarea></div>
        <div class="field span2"><label class="lbl">Issue Detail *</label><textarea id="etk-issue" rows="3"></textarea></div>
        <div class="field"><label class="lbl">Service Center</label>
          <select id="etk-sc" onchange="onEditScChange()"><option value="">— Unassigned —</option></select>
        </div>
        <div class="field"><label class="lbl">Engineer</label>
          <select id="etk-eng"><option value="">— Unassigned —</option></select>
        </div>
        <div class="field span2">
          <label class="lbl">Bill / Purchase Photo (replace)</label>
          <div class="photo-upload" onclick="document.getElementById('etk-bill-input').click()">📎 Click to upload a new bill photo</div>
          <input type="file" id="etk-bill-input" accept="image/*" style="display:none;" onchange="handlePhoto(this,'etk-bill-preview')">
          <div class="photo-preview" id="etk-bill-preview"></div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-edit-ticket')">Cancel</button>
      <button class="btn btn-yellow" onclick="saveEditTicket()">Save Changes</button>
    </div>
  </div>
</div>
<div class="modal-overlay" id="modal-detail">
  <div class="modal xwide">
    <div class="modal-hdr"><h3 id="detail-title">🎫 Ticket Detail</h3><span class="modal-close" onclick="closeModal('modal-detail')">✕</span></div>
    <div class="dhdr-strip" id="detail-hdr-strip"></div>
    <div class="detail-split">
      <div class="detail-sidetabs" id="detail-sidetabs">
        <div class="dtab active" data-dtab="overview" onclick="switchDetailTab('overview')">📋 Overview</div>
        <div class="dtab" data-dtab="parts" onclick="switchDetailTab('parts')">📦 Manufacturer Parts Info</div>
        <div class="dtab" data-dtab="timeline" onclick="switchDetailTab('timeline')">🕓 Timeline &amp; Feedback</div>
        <div class="dtab" data-dtab="actions" onclick="switchDetailTab('actions')">⚙️ Actions</div>
      </div>
      <div class="detail-content" id="detail-body"></div>
    </div>
  </div>
</div>

<!-- Image lightbox -->
<div class="modal-overlay" id="modal-img">
  <div class="modal" style="max-width:600px;background:transparent;box-shadow:none;">
    <div style="text-align:right;"><span class="modal-close" style="color:#fff;font-size:22px;" onclick="closeModal('modal-img')">✕</span></div>
    <img id="modal-img-tag" style="width:100%;border-radius:10px;">
  </div>
</div>

<div id="toast"></div>

@include('servicecenter.admin.common.appjs')
<script>
initAppPage('a-dashboard');
</script>
</body>
</html>
