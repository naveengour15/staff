@extends('servicecenter.admin.layouts.app')

@section('title', 'Serial Records')
@section('subtitle', 'Every generated serial number with product & status')

@section('topbar-action')
 <button class="btn btn-yellow" onclick="toggleGenerateForm()">
        <i class="ti ti-plus"></i> <span id="toggle-btn-text">Generate New Serial Numbers</span>
    </button>
<a class="btn btn-outline btn-sm" href="{{ route('service-center.admin.serials.export') }}">
    <i class="ti ti-download"></i> Export CSV
</a>
@endsection

@section('page-title', 'Serial Records')
@section('page-sub', 'Manage and track all generated serial numbers')

@section('content')

<style>
    .serialno-catalog-filter {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    padding: 15px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
}

    .serialno-catalog-filter-wrapper{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    .serialno-catalog-filter-btn{
        display: flex;
        gap: 10px;
    }

    .qr-img-box{
        display: flex; 
        flex-direction: column;
        align-items: center; 
        gap: 10px; 
        padding: 5px 0;
    }

    @media(max-width:991px){
            .serialno-catalog-filter {
               flex-direction: column;
               align-items: flex-end;
            }

            .serialno-list-table-box thead{
                display:none;
            }

            .serialno-list-table-box,
            .serialno-list-table-box tbody,
            .serialno-list-table-box tr,
            .serialno-list-table-box td{
                display:block;
                width:100%;
            }

            .serialno-list-table-box tr{
                margin-bottom:15px;
                border:1px solid #e5e5e5;
                border-radius:10px;
                padding:12px;
                background: #fff;
            }

            .serialno-list-table-box td{
                position:relative;
                padding:8px 0 8px 42%;
                text-align:right;
                border:none;
            }

            .serialno-list-table-box td::before{
                content:attr(data-label);
                position:absolute;
                left:0;
                width:38%;
                font-weight:600;
                text-align:left;
            }
            .card-02{
            background: none;
            border-radius:none;
            box-shadow:none;
            }
            .serial-no-status{
                width: 100px;
            }
            .qr-img-box {
                align-items: end;
            }
        }

    @media(max-width:575px){
        .serialno-catalog-filter-wrapper {
            grid-template-columns: repeat(1, 1fr);
        }
    }

</style>

{{-- *********genrate serail number*************** --}}
@include('servicecenter.admin.components.serialno-generate-common')
{{-- *********genrate serail number*************** --}}

<!-- Filter Form -->
<form method="GET" action="{{ route('service-center.admin.serialno-records') }}" class="catalog-filter" style="margin-bottom: 20px;">
    <div class="serialno-catalog-filter">
        <div class="serialno-catalog-filter-wrapper">
            <div class="filter-search">
                <i class="ti ti-search"></i>
                <input type="text" name="q" placeholder="Search by Serial No or Bill No..." value="{{ request('q') }}">
            </div>
            <select name="status" style="min-width: 180px;">
                <option value="">All Statuses</option>
                <option value="in_stock" @selected(request('status') == 'in_stock')>In Stock</option>
                <option value="dispatched" @selected(request('status') == 'dispatched')>Dispatched</option>
                <option value="installed" @selected(request('status') == 'installed')>Installed</option>
                <option value="in_service" @selected(request('status') == 'in_service')>In Service</option>
            </select>
        </div>
        <div class="serialno-catalog-filter-btn">
            <button type="submit" class="btn btn-yellow" style="padding: 10px 16px">
                <i class="ti ti-search"></i> Search
            </button>
            @if(request()->filled('q') || request()->filled('status'))
                <a href="{{ route('service-center.admin.serialno-records') }}" class="btn btn-outline">
                    <i class="ti ti-refresh"></i> Clear
                </a>
            @endif
        </div>
    </div>
</form>

<!-- Records Table -->
<div class="card card-02">
    <div class="tbl-wrap serialno-list-table-box">
        <table class="serialno-list-table-box">
            <thead>
                <tr>
                    <th class="text-center" width="150">QR Code & Barcode</th>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Model No</th>
                    <th>Serial No</th>
                    <th>Status</th>
                    <th class="text-center" width="100">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($serials as $s)
                @php
                // ==========================================
                // 1. QR CODE URL (S3 Disk se)
                // ==========================================
                $qrUrl = null;
                if (!empty($s->qr_code)) {
                    if (str_starts_with($s->qr_code, 'http') || str_starts_with($s->qr_code, 'data:')) {
                        $qrUrl = $s->qr_code;
                    } else {
                        try {
                            // ✅ S3 disk se URL banayein (Relative path ke liye)
                            $qrUrl = \Illuminate\Support\Facades\Storage::disk('s3')->url($s->qr_code);
                        } catch (\Exception $e) {
                            $qrUrl = asset('storage/' . ltrim($s->qr_code, '/')); // Fallback
                        }
                    }
                }

                // ==========================================
                // 2. BARCODE URL (S3 Disk se)
                // ==========================================
                $barcodeUrl = null;
                if (!empty($s->barcode)) {
                    if (str_starts_with($s->barcode, 'http') || str_starts_with($s->barcode, 'data:')) {
                        $barcodeUrl = $s->barcode;
                    } else {
                        try {
                            // ✅ S3 disk se URL banayein (Relative path ke liye)
                            $barcodeUrl = \Illuminate\Support\Facades\Storage::disk('s3')->url($s->barcode);
                        } catch (\Exception $e) {
                            $barcodeUrl = asset('storage/' . ltrim($s->barcode, '/')); // Fallback
                        }
                    }
                }
            @endphp

        <tr>
            <!-- ✅ QR & Barcode Column -->
            <td data-label="QR & Barcode" class="text-center">
                <div class="qr-img-box">
                    
                    <!-- QR Code -->
                    @if($qrUrl)
                        <img src="{{ $qrUrl }}" 
                             alt="QR: {{ $s->serial_no }}" 
                             title="Click to Zoom QR"
                             loading="lazy"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                             style="width: 60px; height: 60px; cursor: zoom-in; border-radius: 6px; border: 1px solid #e5e7eb; transition: transform 0.2s ease; background: white; padding: 2px;" 
                             onmouseover="this.style.transform='scale(1.15)'" 
                             onmouseout="this.style.transform='scale(1)'"
                             onclick="openQRZoomModal({{ json_encode($qrUrl) }}, {{ json_encode($s->serial_no) }}, 'qr')">
                        <span style="display: none; color: #ef4444; font-size: 10px; font-weight: 500;">QR Error</span>
                    @else
                        <span style="color: #94a3b8; font-size: 11px;">No QR</span>
                    @endif

                    <!-- Barcode -->
                    @if($barcodeUrl)
                        <img src="{{ $barcodeUrl }}" 
                             alt="Barcode: {{ $s->serial_no }}" 
                             title="Click to Zoom Barcode"
                             loading="lazy"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                             style="width: 120px; height: 45px; cursor: zoom-in; border-radius: 4px; border: 1px solid #e5e7eb; transition: transform 0.2s ease; background: white; object-fit: contain; padding: 2px;" 
                             onmouseover="this.style.transform='scale(1.1)'" 
                             onmouseout="this.style.transform='scale(1)'"
                             onclick="openQRZoomModal({{ json_encode($barcodeUrl) }}, {{ json_encode($s->serial_no) }}, 'barcode')">
                        <span style="display: none; color: #ef4444; font-size: 10px; font-weight: 500;">Barcode Error</span>
                    @else
                        <span style="color: #94a3b8; font-size: 11px;">No Barcode</span>
                    @endif

                </div>
            </td>

            <!-- ✅ Product Details Columns (With Null Safety) -->
            <td data-label="Product Code">
                <strong>{{ $s->product->code ?? $s->product->sku ?? $s->product->serial_no ?? '—' }}</strong>
            </td>
            
            <td data-label="Product Name">
                {{ $s->product->product_name ?? $s->product->name ?? '—' }}
            </td>
            
            <td data-label="Category">
                <span style="background: #dbeafe; color: #1e40af; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; display: inline-block; white-space:nowrap;">
                    {{ $s->category->name ?? $s->product->category->name ?? '—' }}
                </span>
            </td>
            
            <td data-label="Model No">
                {{ $s->product->model_no ?? $s->product->model_name ?? '—' }}
            </td>
            
            <td data-label="Serial No">
                <strong style="color: #0f172a; font-family: monospace; font-size: 14px; letter-spacing: 0.5px;">
                    {{ $s->serial_no }}
                </strong>
            </td>
            
            <!-- ✅ Status Dropdown -->
            <td data-label="Status">
                <form method="POST" action="{{ route('service-center.admin.serials.update-status', $s->id) }}" style="display:inline;">
                    @csrf 
                    @method('PATCH')
                    <select class="serial-no-status" name="status" onchange="this.form.submit()" 
                            style="padding: 5px 8px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px; cursor: pointer; background: white;">
                        <option value="in_stock" @selected($s->status == 'in_stock')>In Stock</option>
                        <option value="dispatched" @selected($s->status == 'dispatched')>Dispatched</option>
                        <option value="installed" @selected($s->status == 'installed')>Installed</option>
                        <option value="in_service" @selected($s->status == 'in_service')>In Service</option>
                    </select>
                </form>
            </td>
            
            <!-- ✅ Action Button -->
            <td data-label="Action" class="text-center">
                <button type="button"
                        style="padding: 5px 12px; border: 1px solid #3b82f6; color: #3b82f6; background: white; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 500; transition: all 0.2s; white-space:nowrap;"
                        onmouseover="this.style.background='#3b82f6'; this.style.color='white'"
                        onmouseout="this.style.background='white'; this.style.color='#3b82f6'"
                        onclick='viewSerialDetailsProduct(@json($s))'>
                    View →
                </button>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="tbl-empty" style="text-align: center; padding: 30px; color: #64748b; font-size: 14px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 8px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                No serial records found.
            </td>
        </tr>
    @endforelse
</tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if ($serials->hasPages())
    <div style="margin-top:20px">
        {{ $serials->links() }}
    </div>
@endif


<!-- ═══════════ PRODUCT DETAIL MODAL ═══════════ -->
<div class="modal-overlay" id="modal-product-detail">
    <div class="modal wide">
        <div class="modal-hdr">
            <h3 id="prod-detail-title">📦 Product Detail</h3>
            <span class="modal-close" onclick="closeModal('modal-product-detail')">✕</span>
        </div>
        <div class="modal-body" id="prod-detail-body">
            <!-- Content will be injected by JavaScript -->
        </div>
    </div>
</div>

<!-- Image Lightbox Modal (Required for part photos) -->
<div class="modal-overlay" id="modal-img" style="display:none;">
    <div class="modal" style="max-width:600px;background:transparent;box-shadow:none;">
        <div style="text-align:right;">
            <span class="modal-close" style="color:#fff;font-size:22px;cursor:pointer;" onclick="closeModal('modal-img')">✕</span>
        </div>
        <img id="modal-img-tag" style="width:100%;border-radius:10px;">
    </div>
</div>

@endsection

@section('styles')
<style>
    .catalog-filter {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 15px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.05);
    }
    .filter-search {
        flex: 1;
        min-width: 280px;
        display: flex;
        align-items: center;
        border: 1px solid #dcdcdc;
        border-radius: 8px;
        background: #fff;
        padding: 0 12px;
    }
    .filter-search i { color: #888; font-size: 18px; }
    .filter-search input {
        width: 100%; border: none; outline: none;
        padding: 11px 10px; background: transparent;
    }
    
    /* Modal Detail Styles */
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .detail-item {
        background: #f9fafb;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }
    .detail-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        margin-bottom: 4px;
        font-weight: 600;
    }
    .detail-val {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
    }
    .section-title {
        font-size: 15px;
        font-weight: 700;
        margin: 24px 0 12px 0;
        padding-bottom: 8px;
        border-bottom: 2px solid #e5e7eb;
        color: #374151;
    }
    .qr-box {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        display: inline-block;
        margin-bottom: 24px;
    }
    .qr-cap {
        margin: 10px 0;
        font-family: 'DM Mono', monospace;
        font-size: 14px;
        font-weight: 600;
        color: #111827;
    }
    .part-view-card {
        display: flex;
        gap: 16px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .part-view-card img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        border: 1px solid #d1d5db;
    }
    .pv-empty {
        width: 80px;
        height: 80px;
        background: #e5e7eb;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        color: #6b7280;
    }
    .pv-name {
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 6px;
        color: #111827;
    }
    .pv-meta {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 6px;
    }
    .pv-details {
        font-size: 13px;
        color: #374151;
        background: #fff;
        padding: 8px;
        border-radius: 6px;
        border-left: 3px solid #fbbf24;
    }
</style>
@endsection


{{-- Ensure QRCode library is loaded (add to layouts.app head if not present) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
// Open/Close Modal Helpers
function openModal(id) {
    document.getElementById(id).classList.add('active');
    document.getElementById(id).style.display = 'flex';
}

function closeModal(id) {
    document.getElementById(id).classList.remove('active');
    document.getElementById(id).style.display = 'none';
}

// Close modal when clicking outside
document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal(this.id);
        }
    });
});

// Show Image Lightbox
function showImgProduct(src) {
    document.getElementById('modal-img-tag').src = src;
    openModal('modal-img');
}

// Format Date Helper
function fmtDateProduct(dateStr) {
    if (!dateStr) return '—';
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
}

// Build QR Payload (Customize this based on your actual QR requirements)
// function buildQRPayloadProduct(p) {
//     return `SN:${p.serialNo}|MODEL:${p.modelNo}|CAT:${p.category}`;
// }
// 1. Sabse upar (function ke bahar) ye route URL define kar lein ek placeholder ke sath
const trackSerialRoute = "{{ route('service-center.admin.public.serial.details', ['serial_no' => ':serial_no']) }}";

// 2. Function mein us placeholder ko actual serial number se replace kar dein
function buildQRPayloadProduct(p) {
    return trackSerialRoute.replace(':serial_no', p.serialNo);
}

// Download QR Helper
function downloadQRProduct(serialNo) {
    const canvas = document.querySelector('#qr-render-target canvas');
    if (canvas) {
        const link = document.createElement('a');
        link.download = `QR_${serialNo}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
}

// Main View Function
function viewSerialDetailsProduct(data) {
    // Map Laravel model to the expected JS object structure
    const p = {
        serialNo: data.serial_no,
        model: data.product?.model_name || data.product?.model_no || 'Unknown Model',
        billNo: data.bill_no || '—',
        productName: data.product?.product_name || '—',
        productCode: data.product?.serial_no || '—',
        category: data.category?.name || '—',
        subCategory: data.sub_category?.name || '—',
        modelNo: data.product?.model_name || '—',
        status: data.status?.replace('_', ' ').toUpperCase() || '—',
        city: data.city || '—',
        state: data.state || '',
        dealer: data.dealer_name || '—',
        parts: data.product?.components || [] // Ensure 'parts' is eager loaded in controller: ->with('parts')
    };
    console.log(p);

    // 1. Update Title
    document.getElementById('prod-detail-title').textContent = `📦 ${p.serialNo} — ${p.model}`;

    // 2. Build Detail Grid HTML
    let html = `
        <div class="detail-grid">
            <div class="detail-item"><div class="detail-label">Product Name</div><div class="detail-val">${p.productName}</div></div>
            <div class="detail-item"><div class="detail-label">Product Code</div><div class="detail-val">${p.productCode}</div></div>
            <div class="detail-item"><div class="detail-label">Category</div><div class="detail-val">${p.category}</div></div>
            <div class="detail-item"><div class="detail-label">Sub-Category</div><div class="detail-val">${p.subCategory}</div></div>
            <div class="detail-item"><div class="detail-label">Model No</div><div class="detail-val">${p.modelNo}</div></div>
            <div class="detail-item"><div class="detail-label">Status</div><div class="detail-val"><span class="badge badge-blue">${p.status}</span></div></div>

        </div>
        
        <div class="section-title">🔳 QR Code</div>
        <div class="qr-box">
            <div class="qr-canvas-wrap" id="qr-render-target"></div>
            <div class="qr-cap">${p.serialNo}</div>
            <button class="btn btn-outline btn-xs" onclick="downloadQRProduct('${p.serialNo}')" style="margin-top:8px;">⬇ Download QR</button>
        </div>
        
        <div class="section-title">🧩 Parts Used In This Product</div>
    `;

    // 3. Build Parts List HTML
    if (p.parts && p.parts.length > 0) {
        html += p.parts.map(pt => `
            <div class="part-view-card">
                ${pt.photo ? `<img src="${pt.photo}" onclick="showImgProduct('${pt.photo}')" alt="Part Photo">` : `<div class="pv-empty">No Photo</div>`}
                <div style="flex:1;">
                    <div class="pv-name">
                        ${pt.name || 'Unknown Part'} 
                        ${pt.qty > 1 ? `<span class="badge badge-gray">×${pt.qty}</span>` : ''} 
                        ${pt.status === 'replaced' ? '<span class="badge badge-red">Replaced</span>' : pt.status === 'current' ? '<span class="badge badge-green">Current</span>' : '<span class="badge badge-gray">Original</span>'}
                    </div>
                    <div class="pv-meta">
                        S.No / Code: ${pt.part_no || pt.code || '—'} 
                        ${pt.manufacturer ? ' · ' + pt.manufacturer : ''} 
                        · Fitted: ${fmtDateProduct(pt.fitted_on || pt.created_at)}
                    </div>
                    ${pt.details ? `<div class="pv-details">${pt.details}</div>` : ''}
                </div>
            </div>
        `).join('');
    } else {
        html += `<div style="color:#6b7280; font-style:italic; padding:12px;">No parts recorded for this serial number.</div>`;
    }

    // 4. Inject HTML and Open Modal
    document.getElementById('prod-detail-body').innerHTML = html;
    openModal('modal-product-detail');

    // 5. Render QR Code (Delayed to ensure DOM is ready)
    setTimeout(() => {
        const target = document.getElementById('qr-render-target');
        if (target && typeof QRCode !== 'undefined') {
            target.innerHTML = ''; // Clear previous
            new QRCode(target, {
                text: buildQRPayloadProduct(p),
                width: 150,
                height: 150,
                colorDark: '#0A0A0A',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    }, 50);
}

 function toggleGenerateForm() {
        const wrapper = document.getElementById('generate-form-wrapper');
        const btnText = document.getElementById('toggle-btn-text');
        
        if (wrapper.style.display === 'none') {
            wrapper.style.display = 'block';
            btnText.textContent = 'Hide Generate Form';
        } else {
            wrapper.style.display = 'none';
            btnText.textContent = 'Generate New Serial Numbers';
        }
    }
</script>
