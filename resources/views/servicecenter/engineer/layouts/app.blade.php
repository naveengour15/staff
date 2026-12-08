<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard — Chalo Online</title>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Syne:wght@600;700;800&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    @include('servicecenter.admin.common.style')
</head>

<body>

    <!-- ═══════════ APP SCREEN ═══════════ -->
    <div class="app-screen active" id="app-screen">
        <aside class="sidebar" id="sidebar">
            @include('servicecenter.engineer.layouts.sidemenu')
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

    <!-- Create Ticket -->
    <div class="modal-overlay" id="modal-ticket">
        <div class="modal wide">
            <div class="modal-hdr">
                <h3>🎫 Create New Ticket</h3><span class="modal-close" onclick="closeModal('modal-ticket')">✕</span>
            </div>
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field span2">
                        <label class="lbl">Customer Serial No *</label>
                        <div style="display:flex;gap:8px;">
                            <input type="text" id="ntk-serial" placeholder="e.g. SN2026XXXX" style="flex:1;"
                                onblur="checkPartsInfo('ntk-serial','ntk-parts-info')">
                            <button type="button" class="btn btn-outline btn-sm"
                                onclick="checkPartsInfo('ntk-serial','ntk-parts-info')">🔍 Check Fitted Parts</button>
                        </div>
                        <div id="ntk-parts-info"></div>
                    </div>
                    <div class="field"><label class="lbl">Customer Name *</label><input type="text"
                            id="ntk-name"></div>
                    <div class="field"><label class="lbl">Mobile No *</label><input type="text" id="ntk-mobile">
                    </div>
                    <div class="field"><label class="lbl">Assign Service Center</label>
                        <select id="ntk-sc">
                            <option value="">— Assign later —</option>
                        </select>
                    </div>
                    <div class="field"><label class="lbl">Priority</label>
                        <select id="ntk-priority">
                            <option value="normal">Normal</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="field span2"><label class="lbl">Customer Address *</label>
                        <textarea id="ntk-address" rows="2"></textarea>
                    </div>
                    <div class="field span2"><label class="lbl">Issue Detail *</label>
                        <textarea id="ntk-issue" rows="3" placeholder="Describe the problem reported by the customer"></textarea>
                    </div>
                    <div class="field span2">
                        <label class="lbl">Bill / Purchase Photo</label>
                        <div class="photo-upload" onclick="document.getElementById('ntk-bill-input').click()">📎 Click
                            to upload bill photo</div>
                        <input type="file" id="ntk-bill-input" accept="image/*" style="display:none;"
                            onchange="handlePhoto(this,'ntk-bill-preview')">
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
            <div class="modal-hdr">
                <h3>✎ Edit Ticket Details</h3><span class="modal-close"
                    onclick="closeModal('modal-edit-ticket')">✕</span>
            </div>
            <div class="modal-body">
                <div class="form-grid">
                    <div class="field"><label class="lbl">Customer Serial No *</label>
                        <div style="display:flex;gap:8px;">
                            <input type="text" id="etk-serial" style="flex:1;"
                                onblur="checkPartsInfo('etk-serial','etk-parts-info')">
                            <button type="button" class="btn btn-outline btn-sm"
                                onclick="checkPartsInfo('etk-serial','etk-parts-info')">🔍</button>
                        </div>
                        <div id="etk-parts-info"></div>
                    </div>
                    <div class="field"><label class="lbl">Customer Name *</label><input type="text"
                            id="etk-name"></div>
                    <div class="field"><label class="lbl">Mobile No *</label><input type="text"
                            id="etk-mobile"></div>
                    <div class="field"><label class="lbl">Priority</label>
                        <select id="etk-priority">
                            <option value="normal">Normal</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="field span2"><label class="lbl">Customer Address *</label>
                        <textarea id="etk-address" rows="2"></textarea>
                    </div>
                    <div class="field span2"><label class="lbl">Issue Detail *</label>
                        <textarea id="etk-issue" rows="3"></textarea>
                    </div>
                    <div class="field"><label class="lbl">Service Center</label>
                        <select id="etk-sc" onchange="onEditScChange()">
                            <option value="">— Unassigned —</option>
                        </select>
                    </div>
                    <div class="field"><label class="lbl">Engineer</label>
                        <select id="etk-eng">
                            <option value="">— Unassigned —</option>
                        </select>
                    </div>
                    <div class="field span2">
                        <label class="lbl">Bill / Purchase Photo (replace)</label>
                        <div class="photo-upload" onclick="document.getElementById('etk-bill-input').click()">📎 Click
                            to upload a new bill photo</div>
                        <input type="file" id="etk-bill-input" accept="image/*" style="display:none;"
                            onchange="handlePhoto(this,'etk-bill-preview')">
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
            <div class="modal-hdr">
                <h3 id="detail-title">🎫 Ticket Detail</h3><span class="modal-close"
                    onclick="closeModal('modal-detail')">✕</span>
            </div>
            <div class="dhdr-strip" id="detail-hdr-strip"></div>
            <div class="detail-split">
                <div class="detail-sidetabs" id="detail-sidetabs">
                    <div class="dtab active" data-dtab="overview" onclick="switchDetailTab('overview')">📋 Overview
                    </div>
                    <div class="dtab" data-dtab="parts" onclick="switchDetailTab('parts')">📦 Manufacturer Parts
                        Info</div>
                    <div class="dtab" data-dtab="timeline" onclick="switchDetailTab('timeline')">🕓 Timeline &amp;
                        Feedback</div>
                    <div class="dtab" data-dtab="actions" onclick="switchDetailTab('actions')">⚙️ Actions</div>
                </div>
                <div class="detail-content" id="detail-body"></div>
            </div>
        </div>
    </div>

    <!-- Image lightbox -->
    <div class="modal-overlay" id="modal-img">
        <div class="modal" style="max-width:600px;background:transparent;box-shadow:none;">
            <div style="text-align:right;"><span class="modal-close" style="color:#fff;font-size:22px;"
                    onclick="closeModal('modal-img')">✕</span></div>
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
