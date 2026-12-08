{{-- 
@php
// $visitShow = false;
$visitShow = true;

$emp_department_id = $employee->department_id ?? 0;

if($department){
    if($department->id == $emp_department_id){
        $visitShow = true;
    }
}
@endphp --}}


{{-- Today Visit Card --}}
{{-- @if ($visitShow) --}}
<div class="card" style="margin-bottom:20px;">

    <div class="card-body" style="padding:0;">
        @if (\App\Helpers\PermissionHelper::checkPermission('visits', 'add'))
            <div
                style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; justify-content:space-between; width:100%; margin-top:10px;">
                <button type="button" class="btn btn-primary" onclick="openVisitModal()">
                    ➕ Add Today Visit
                </button>
            </div>
        @endif

        <form method="POST" action="{{ route('staff.today-visit') }}" id="todayVisitForm" style="display:none;">
            @csrf
            <input type="hidden" name="shopname" id="visitShopname">
            <input type="hidden" name="mobile_number" id="visitMobileNumber">
            <input type="hidden" name="short_note" id="visitShortNote">
            <input type="hidden" name="selfie_data" id="visitSelfieData">
            <input type="hidden" name="location" id="visitLocation">
            <input type="hidden" name="latitude" id="visitLatitude">
            <input type="hidden" name="longitude" id="visitLongitude">
            {{-- <input type="hidden" name="employee_id" id="employeeId"> --}}
        </form>



        {{-- Visit Modal --}}
        <div id="visitModal"
            style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.75);backdrop-filter:blur(4px);justify-content:center;align-items:center;">
            <div
                style="background:#fff;border-radius:16px;padding:24px;width:min(420px,95vw);box-shadow:0 20px 60px rgba(0,0,0,.4);display:flex;flex-direction:column;gap:14px;">
                <div id="visitFormStep">
                    <h2 style="margin:0 0 15px 0;font-size:18px;font-weight:700;color:#1a1a2e;text-align:start;">🏢 Add
                        Visit Details</h2>
                    <div style="margin-bottom:10px;">
                        <label
                            style="font-size:12px;display:block;margin-bottom:6px;color:var(--muted);font-weight:600;">Shop/Client
                            Name <span style="color:red;">*</span></label>
                        <div id="visitClientComboboxWrapper" style="position:relative;width:100%;">
                            <div style="position:relative;display:flex;align-items:center;">
                                <input type="text" id="visitShopnameInput" class="form-control"
                                    style="width:100%;padding:10px 48px 10px 12px;border:1px solid #ddd;border-radius:8px;font-size:13px;background:#fff;"
                                    placeholder="🔍 Search or Select Client (Name, City or Mobile)..."
                                    autocomplete="off"
                                    onfocus="openVisitClientDropdown()"
                                    onclick="openVisitClientDropdown()"
                                    oninput="handleVisitClientSearch(this.value)">
                                
                                <button type="button" id="visitClientClearBtn" onclick="clearVisitClientSelection(event)"
                                    style="display:none;position:absolute;right:26px;top:50%;transform:translateY(-50%);border:none;background:none;color:#999;font-size:15px;cursor:pointer;padding:2px 4px;line-height:1;"
                                    title="Clear">✕</button>

                                <span id="visitDropdownArrow" onclick="toggleVisitClientDropdown(event)"
                                    style="position:absolute;right:8px;top:50%;transform:translateY(-50%);cursor:pointer;color:#777;font-size:11px;padding:4px 6px;user-select:none;transition:transform 0.2s ease;">▼</span>
                            </div>

                            <!-- Dropdown options list popover -->
                            <div id="visitClientDropdownList"
                                style="display:none;position:absolute;top:calc(100% + 4px);left:0;right:0;max-height:220px;overflow-y:auto;background:#fff;border:1px solid #ddd;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,0.18);z-index:99999;padding:4px 0;">
                            </div>
                        </div>
                    </div>
                    <div style="margin-bottom:10px;">
                        <label
                            style="font-size:12px;display:block;margin-bottom:6px;color:var(--muted);font-weight:600;">Mobile
                            Number <span style="color:red;">*</span></label>
                        <input type="text" id="visitMobileNumberInput" class="form-control"
                            style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;" maxlength="10"
                            pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                            required placeholder="10 digit mobile number">
                    </div>
                    <div style="margin-bottom:15px;">
                        <label
                            style="font-size:12px;display:block;margin-bottom:6px;color:var(--muted);font-weight:600;">Short
                            Note</label>
                        <textarea id="visitShortNoteInput" class="form-control"
                            style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;" rows="2"
                            placeholder="Optional notes about the visit"></textarea>
                    </div>
                    <div style="display:flex;gap:10px;justify-content:end;">
                        <button type="button" onclick="closeVisitModal()" class="btn btn-outline"
                            style="padding:10px 22px;">Cancel</button>
                        <button type="button" onclick="goToVisitCamera()" class="btn btn-primary"
                            style="padding:10px 22px;">Next ➡</button>
                    </div>
                </div>

                <div id="visitCameraStep" style="display:none;flex-direction:column;align-items:center;gap:14px;">
                    <h2 style="margin:0;font-size:18px;font-weight:700;color:#1a1a2e;">📷 Capture Visit Photo</h2>
                    <p style="margin:0;font-size:13px;color:#888;text-align:center;">Take a photo at the location to
                        verify your visit.</p>

                    <video id="visitVideo" autoplay playsinline muted webkit-playsinline
                        style="width:100%;border-radius:12px;background:#000;max-height:260px;object-fit:cover;"></video>
                    <canvas id="visitCanvas" style="display:none;"></canvas>
                    <img id="visitPreview"
                        style="display:none;width:100%;border-radius:12px;border:3px solid var(--blue);max-height:260px;object-fit:cover;">

                    <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
                        <button type="button" id="switchVisitCameraBtn" onclick="switchVisitCamera()"
                            style="padding:10px 22px;background:#f5f5f5;color:#333;border:1px solid #ddd;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">🔄
                            Switch Camera</button>
                        <button type="button" id="snapVisitBtn" onclick="snapVisitSelfie()"
                            style="padding:10px 22px;background:var(--blue);color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">📸
                            Take Photo</button>
                        <button type="button" id="retakeVisitBtn" onclick="retakeVisitSelfie()"
                            style="display:none;padding:10px 22px;background:#f5f5f5;color:#333;border:1px solid #ddd;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">🔄
                            Retake</button>
                        <button type="button" id="confirmVisitBtn" onclick="confirmVisit()"
                            style="display:none;padding:10px 22px;background:var(--green);color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">🚀
                            Submit Visit</button>
                    </div>
                    <button type="button" onclick="backToVisitForm()"
                        style="background:none;border:none;color:#888;text-decoration:underline;cursor:pointer;margin-top:10px;">⬅
                        Back to details</button>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- @endif --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // ── Today Visit Logic ──────────────────────────────────────────
        let visitStream = null;
        let currentVisitFacingMode = "environment";

        async function switchVisitCamera() {
            if (visitStream) {
                visitStream.getTracks().forEach(t => t.stop());
                visitStream = null;
            }
            currentVisitFacingMode = currentVisitFacingMode === "environment" ? "user" : "environment";
            try {
                visitStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: currentVisitFacingMode
                    },
                    audio: false
                });
                document.getElementById('visitVideo').srcObject = visitStream;
            } catch (err) {
                console.error("Camera switch error:", err);
                alert("Failed to switch camera. It might not be available.");
            }
        }

        // ── Today Visit Combobox & Clients Data ────────────────────────
        const visitClientsList = [
            @foreach ($clients ?? [] as $clientItem)
                {
                    shop_name: @json($clientItem->shop_name ?: ($clientItem->full_name ?? '')),
                    full_name: @json($clientItem->full_name ?? ''),
                    city: @json($clientItem->city?->name ?? ''),
                    mobile: @json($clientItem->mobile ?? '')
                },
            @endforeach
        ];

        function renderVisitClientOptions(keyword = '') {
            const listEl = document.getElementById('visitClientDropdownList');
            if (!listEl) return;

            const trimmed = (keyword || '').toLowerCase().trim();
            let matches = [];

            if (!trimmed) {
                matches = visitClientsList;
            } else {
                matches = visitClientsList.filter(c => {
                    const combined = `${c.shop_name} ${c.full_name} ${c.city} ${c.mobile}`.toLowerCase();
                    return combined.includes(trimmed);
                });
            }

            let html = '';

            if (matches.length > 0) {
                matches.forEach(client => {
                    const safeShop = (client.shop_name || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '&quot;');
                    const safeMobile = (client.mobile || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '&quot;');
                    const displayName = client.shop_name || client.full_name;
                    const subtitleParts = [];
                    if (client.full_name && client.full_name !== client.shop_name) subtitleParts.push(client.full_name);
                    if (client.city) subtitleParts.push('📍 ' + client.city);
                    if (client.mobile) subtitleParts.push('📱 ' + client.mobile);

                    html += `
                        <div class="visit-client-opt-item" 
                             onclick="selectVisitClient('${safeShop}', '${safeMobile}')"
                             style="padding:8px 12px;cursor:pointer;border-bottom:1px solid #f0f0f0;transition:background 0.15s ease;"
                             onmouseover="this.style.background='#f0f7ff'"
                             onmouseout="this.style.background='#fff'">
                            <div style="font-weight:600;font-size:13px;color:#1a1a2e;">${displayName}</div>
                            ${subtitleParts.length ? `<div style="font-size:11px;color:#666;margin-top:2px;">${subtitleParts.join(' • ')}</div>` : ''}
                        </div>
                    `;
                });
            }

            const isNumeric = /^[0-9+\s\-]+$/.test(trimmed);
            const safeKeyword = trimmed.replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '&quot;');

            if (trimmed.length > 0 && matches.length === 0) {
                html += `
                    <div class="visit-client-opt-item"
                         onclick="selectOtherVisitClient('${safeKeyword}')"
                         style="padding:10px 12px;cursor:pointer;background:#fff8e6;border-top:1px solid #ffeeba;color:#856404;font-size:12px;font-weight:600;"
                         onmouseover="this.style.background='#fff3cd'"
                         onmouseout="this.style.background='#fff8e6'">
                        ➕ No client found. Click to use "<strong>${keyword}</strong>" as ${isNumeric ? 'Mobile Number' : 'Shop/Client Name'}
                    </div>
                `;

                // Automatically populate field on no match
                const mobileInput = document.getElementById('visitMobileNumberInput');
                if (isNumeric && mobileInput) {
                    mobileInput.value = trimmed.replace(/[^0-9]/g, '').slice(0, 10);
                }
            } else {
                html += `
                    <div class="visit-client-opt-item"
                         onclick="selectOtherVisitClient()"
                         style="padding:9px 12px;cursor:pointer;background:#fafafa;border-top:1px solid #eee;color:#0d6efd;font-size:12px;font-weight:600;"
                         onmouseover="this.style.background='#e7f1ff'"
                         onmouseout="this.style.background='#fafafa'">
                        ➕ Other / Enter Custom Name
                    </div>
                `;
            }

            listEl.innerHTML = html;
        }

        function openVisitClientDropdown() {
            const listEl = document.getElementById('visitClientDropdownList');
            const inputEl = document.getElementById('visitShopnameInput');
            const arrowEl = document.getElementById('visitDropdownArrow');
            if (!listEl) return;
            
            renderVisitClientOptions(inputEl ? inputEl.value : '');
            listEl.style.display = 'block';
            if (arrowEl) arrowEl.style.transform = 'translateY(-50%) rotate(180deg)';
            updateVisitClearBtn();
        }

        function closeVisitClientDropdown() {
            const listEl = document.getElementById('visitClientDropdownList');
            const arrowEl = document.getElementById('visitDropdownArrow');
            if (listEl) listEl.style.display = 'none';
            if (arrowEl) arrowEl.style.transform = 'translateY(-50%) rotate(0deg)';
        }

        function toggleVisitClientDropdown(e) {
            if (e) e.stopPropagation();
            const listEl = document.getElementById('visitClientDropdownList');
            if (listEl && listEl.style.display === 'block') {
                closeVisitClientDropdown();
            } else {
                const inputEl = document.getElementById('visitShopnameInput');
                if (inputEl) inputEl.focus();
                openVisitClientDropdown();
            }
        }

        function handleVisitClientSearch(keyword) {
            openVisitClientDropdown();
            updateVisitClearBtn();
        }

        function selectVisitClient(shopName, mobile) {
            const inputEl = document.getElementById('visitShopnameInput');
            const mobileEl = document.getElementById('visitMobileNumberInput');
            if (inputEl) inputEl.value = shopName;
            if (mobileEl) mobileEl.value = mobile || '';
            closeVisitClientDropdown();
            updateVisitClearBtn();
        }

        function selectOtherVisitClient(customValue = '') {
            const inputEl = document.getElementById('visitShopnameInput');
            const mobileEl = document.getElementById('visitMobileNumberInput');
            
            if (customValue) {
                const isNumeric = /^[0-9+\s\-]+$/.test(customValue);
                if (isNumeric) {
                    const digits = customValue.replace(/[^0-9]/g, '').slice(0, 10);
                    if (mobileEl) mobileEl.value = digits;
                    if (inputEl) {
                        inputEl.value = '';
                        inputEl.focus();
                    }
                } else {
                    if (inputEl) inputEl.value = customValue;
                    if (mobileEl && !mobileEl.value) mobileEl.focus();
                }
            } else {
                if (inputEl) {
                    inputEl.value = '';
                    inputEl.focus();
                }
            }
            closeVisitClientDropdown();
            updateVisitClearBtn();
        }

        function clearVisitClientSelection(e) {
            if (e) e.stopPropagation();
            const inputEl = document.getElementById('visitShopnameInput');
            const mobileEl = document.getElementById('visitMobileNumberInput');
            if (inputEl) {
                inputEl.value = '';
                inputEl.focus();
            }
            if (mobileEl) mobileEl.value = '';
            renderVisitClientOptions('');
            openVisitClientDropdown();
            updateVisitClearBtn();
        }

        function updateVisitClearBtn() {
            const inputEl = document.getElementById('visitShopnameInput');
            const clearBtn = document.getElementById('visitClientClearBtn');
            if (clearBtn && inputEl) {
                clearBtn.style.display = inputEl.value.trim().length > 0 ? 'block' : 'none';
            }
        }

        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('visitClientComboboxWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                closeVisitClientDropdown();
            }
        });

        function getSelectedVisitShopName() {
            const inputEl = document.getElementById('visitShopnameInput');
            return inputEl ? inputEl.value.trim() : '';
        }

        function openVisitModal() {
            const inputEl = document.getElementById('visitShopnameInput');
            if (inputEl) inputEl.value = '';
            const mobileEl = document.getElementById('visitMobileNumberInput');
            if (mobileEl) mobileEl.value = '';
            const noteEl = document.getElementById('visitShortNoteInput');
            if (noteEl) noteEl.value = '';
            
            closeVisitClientDropdown();
            updateVisitClearBtn();

            document.getElementById('visitFormStep').style.display = 'block';
            document.getElementById('visitCameraStep').style.display = 'none';
            document.getElementById('visitModal').style.display = 'flex';
        }

        function closeVisitModal() {
            document.getElementById('visitModal').style.display = 'none';
            if (visitStream) {
                visitStream.getTracks().forEach(t => t.stop());
                visitStream = null;
            }
        }

        function backToVisitForm() {
            if (visitStream) {
                visitStream.getTracks().forEach(t => t.stop());
                visitStream = null;
            }
            document.getElementById('visitFormStep').style.display = 'block';
            document.getElementById('visitCameraStep').style.display = 'none';
        }

        async function goToVisitCamera() {
            const shopname = getSelectedVisitShopName();
            const mobile = document.getElementById('visitMobileNumberInput').value.trim();

            if (!shopname || !mobile) {
                alert("Shop/Client Name and Mobile Number are required!");
                return;
            }

            const btn = document.querySelector('button[onclick="goToVisitCamera()"]');
            try {
                btn.disabled = true;
                btn.innerHTML = '⌛ Accessing Camera & Location...';

                // Check permissions
                if (!navigator.geolocation) throw new Error("Geolocation not supported");

                await new Promise((resolve, reject) => {
                    navigator.geolocation.getCurrentPosition(resolve, reject, {
                        enableHighAccuracy: true,
                        timeout: 10000
                    });
                });

                currentVisitFacingMode = "environment";
                visitStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: currentVisitFacingMode
                    }, // prefer rear camera for visits if possible
                    audio: false
                });

                document.getElementById('visitVideo').srcObject = visitStream;
                document.getElementById('visitVideo').style.display = 'block';
                document.getElementById('visitPreview').style.display = 'none';
                document.getElementById('snapVisitBtn').style.display = 'inline-block';
                document.getElementById('switchVisitCameraBtn').style.display = 'inline-block';
                document.getElementById('retakeVisitBtn').style.display = 'none';
                document.getElementById('confirmVisitBtn').style.display = 'none';

                document.getElementById('visitFormStep').style.display = 'none';
                document.getElementById('visitCameraStep').style.display = 'flex';
                btn.disabled = false;
                btn.innerHTML = 'Next ➡';

            } catch (err) {
                console.error("Permission error:", err);
                btn.disabled = false;
                btn.innerHTML = 'Next ➡';
                alert("❌ Camera and Location access are STRICTLY required for submitting a visit.");
                if (visitStream) {
                    visitStream.getTracks().forEach(t => t.stop());
                    visitStream = null;
                }
            }
        }

        function snapVisitSelfie() {
            const video = document.getElementById('visitVideo');
            const canvas = document.getElementById('visitCanvas');
            const preview = document.getElementById('visitPreview');

            const width = video.videoWidth || video.clientWidth;
            const height = video.videoHeight || video.clientHeight;
            canvas.width = width;
            canvas.height = height;

            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, width, height);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
            preview.src = dataUrl;

            video.style.display = 'none';
            preview.style.display = 'block';

            document.getElementById('snapVisitBtn').style.display = 'none';
            document.getElementById('switchVisitCameraBtn').style.display = 'none';
            document.getElementById('retakeVisitBtn').style.display = 'inline-block';
            document.getElementById('confirmVisitBtn').style.display = 'inline-block';
        }

        function retakeVisitSelfie() {
            document.getElementById('visitVideo').style.display = 'block';
            document.getElementById('visitPreview').style.display = 'none';
            document.getElementById('snapVisitBtn').style.display = 'inline-block';
            document.getElementById('switchVisitCameraBtn').style.display = 'inline-block';
            document.getElementById('retakeVisitBtn').style.display = 'none';
            document.getElementById('confirmVisitBtn').style.display = 'none';
        }

        function confirmVisit() {
            const form = document.getElementById('todayVisitForm');
            const canvas = document.getElementById('visitCanvas');
            const photoData = canvas.toDataURL('image/jpeg', 0.85);

            document.getElementById('visitShopname').value = getSelectedVisitShopName();
            document.getElementById('visitMobileNumber').value = document.getElementById('visitMobileNumberInput').value;
            document.getElementById('visitShortNote').value = document.getElementById('visitShortNoteInput').value;
            document.getElementById('visitSelfieData').value = photoData;

            Swal.fire({
                title: 'Verifying Location...',
                text: 'Fetching exact address',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            navigator.geolocation.getCurrentPosition(
                    async (pos) => {
                            try {
                                const lat = pos.coords.latitude;
                                const lng = pos.coords.longitude;
                                document.getElementById('visitLatitude').value = lat;
                                document.getElementById('visitLongitude').value = lng;

                                const address = await getAddressFromCoords(lat, lng);
                                document.getElementById('visitLocation').value = address || (lat + ',' + lng);

                                closeVisitModal();
                                form.submit();
                            } catch (err) {
                                document.getElementById('visitLocation').value = pos.coords.latitude + ',' + pos.coords
                                    .longitude;
                                closeVisitModal();
                                form.submit();
                            }
                        },
                        (err) => {
                            Swal.close();
                            alert("❌ Location access lost. Cannot submit visit.");
                        }, {
                            enableHighAccuracy: true,
                            timeout: 10000
                        }
            );
        }
    </script>

    {{-- ── Visit Photo Zoom Modal ──────────────────────────────── --}}
    <div id="visitPhotoZoomModal" onclick="closeVisitPhotoZoom()"
        style="display:none;position:fixed;inset:0;z-index:10000;
         background:rgba(0,0,0,0.88);backdrop-filter:blur(6px);
         justify-content:center;align-items:center;flex-direction:column;gap:14px;cursor:zoom-out;">

        <div style="   text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;"
            onclick="event.stopPropagation()">
            <img id="visitPhotoZoomImg"
                style="max-width:min(480px,90vw);max-height:70vh;border-radius:16px;
             box-shadow:0 20px 60px rgba(0,0,0,.6);object-fit:contain;
             animation:visitPhotoZoomIn .25s ease;">
            <button onclick="closeVisitPhotoZoom()"
                style="margin-top:14px;padding:8px 22px;background:#fff;color:#333;
             border:none;border-radius:8px;cursor:pointer;font-size:13px;font-weight:600;">
                ✕ Close
            </button>
        </div>
    </div>

    <style>
        @keyframes visitPhotoZoomIn {
            from {
                transform: scale(.7);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>

    <script>
        function openVisitPhotoZoom(url) {
            document.getElementById('visitPhotoZoomImg').src = url;
            const modal = document.getElementById('visitPhotoZoomModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeVisitPhotoZoom() {
            document.getElementById('visitPhotoZoomModal').style.display = 'none';
            document.getElementById('visitPhotoZoomImg').src = '';
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeVisitPhotoZoom();
        });
    </script>
@endpush
