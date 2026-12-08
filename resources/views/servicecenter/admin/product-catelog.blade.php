@extends('servicecenter.admin.layouts.app')

@section('title', 'Product Catalog')
@section('subtitle', 'Master products with parts (BOM) used in manufacturing')

@section('topbar-action')
<button type="button" class="btn btn-yellow" onclick="openAddCatalogProduct()">
    + Add Product
</button>
@endsection

@section('page-title', 'Product Catalog')
@section('page-sub', 'Manage product catalog & BOM')

@section('content')

<style>
    .catalog-filter-box{
        width: 100%;
        display: flex;
        gap: 10px;
        align-items: end;
    }
    .catalog-filter-wrapper{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .input-field {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .parts-box{
        text-align: center;
    }

    .action-box{
        display: flex;
        gap: 6px;
    }

    .edit-product-form{
        width: 100%;
        display:grid;
        grid-template-columns:250px 1fr 1fr 70px auto;
        gap: 10px;
        align-items: end;
    }

    .edit-item-delete-btn .btn{
        white-space:nowrap;
        padding:9px 9px;
    }

    .catalog-filter-btn{
        display: flex;
        gap: 10px;
    }

    @media(max-width:991px){
        .catalog-filter-box {
          flex-direction: column;
        }

        .product-catalog-table-wrapper thead{
            display:none;
        }

        .product-catalog-table-wrapper,
        .product-catalog-table-wrapper tbody,
        .product-catalog-table-wrapper tr,
        .product-catalog-table-wrapper td{
            display:block;
            width:100%;
        }

        .product-catalog-table-wrapper tr{
            margin-bottom:15px;
            border:1px solid #e5e5e5;
            border-radius:12px;
            background: var(--w);
            padding:12px;
        }

        .product-catalog-table-wrapper td{
            position:relative;
            padding:8px 0 8px 42%;
            border:none;
            text-align:right;
        }

        .product-catalog-table-wrapper td::before{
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
    }

    @media(max-width:767px){
        .edit-product-form{
            display:grid;grid-template-columns:130px 1fr 1fr 70px auto;
        }
    }

    @media(max-width:575px){
        .catalog-filter-wrapper {
            grid-template-columns: repeat(1, 1fr);
        }
        .edit-product-form {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
        }
         .edit-item-delete-btn .btn{
           width: 100%;
           max-width: 100px;
           display: flex;
           justify-content: center;
        }
       }
</style>

<!-- Filter Form -->
<form method="GET" action="{{ route('service-center.admin.product-catalog') }}" class="catalog-filter">
    <div class="catalog-filter-box">
        <div class="catalog-filter-wrapper">
            <div class="filter-search">
                <i class="ti ti-search"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search product code or product name...">
            </div>
            <div class="catalog-filter-btn">
                <select name="category" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="catalog-filter-btn">
                <select name="sub_category" onchange="this.form.submit()">
                    <option value="">All Sub Categories</option>
                    @foreach($sub_categories as $subCategory)
                        <option value="{{ $subCategory->id }}"
                            {{ request('sub_category') == $subCategory->id ? 'selected' : '' }}>
                            {{ $subCategory->name }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>
        <div class="catalog-filter-btn">
           <button type="submit" class="btn btn-yellow"><i class="ti ti-search"></i> Search</button>
            @if(request()->filled('q') || request()->filled('category'))
                <a href="{{ route('service-center.admin.product-catalog') }}" class="btn btn-outline">
                    <i class="ti ti-refresh"></i> Clear
                </a>
            @endif
        </div>
     </div>
</form>

<style>
.catalog-filter { display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px; padding:15px; background:#fff; border:1px solid #e5e7eb; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.05); }
.filter-search { flex:1; display:flex; align-items:center; border:1px solid #dcdcdc; border-radius:8px; background:#fff; padding:0 12px; }
.filter-search i { color:#888; font-size:18px; }
.filter-search input { width:100%; border:none; outline:none; padding:11px 10px; background:transparent; }
.catalog-filter select { padding:11px 12px; border:1px solid #dcdcdc; border-radius:8px; outline:none; background:#fff; }
.catalog-filter .btn { padding:12px 18px; border-radius:8px; display:flex; align-items:center; gap:6px; }
.catalog-filter .btn-outline { border:1px solid #dcdcdc; background:#fff; }
.catalog-filter .btn-outline:hover { background:#f5f5f5; }

@media(max-width:768px) {
    .catalog-filter {
         flex-direction:column; 
         align-items:stretch; 
    }
    .catalog-filter select, .filter-search {
        width:100%; 
        min-width:100%; 
    }
    .catalog-filter .btn { 
        justify-content:center; 
    }
}
</style>

<!-- Products Table -->
<div class="card card-02">
    <div class="tbl-wrap product-catalog-table-box">
        <table class="product-catalog-table-wrapper">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Sub Category</th>
                    <th>Model No</th>
                    <th>Parts</th>
                    <th width="170">Action</th>
                </tr>
            </thead>
            <tbody>
           @forelse($products as $product)
                @php
                    // ==========================================
                    // 1. MAIN PRODUCT PHOTO (Safe URL Generator)
                    // ==========================================
                    $imageUrl = null;
                    $dbPhoto = $product->photo  ?? null;
                    
                    if (!empty($dbPhoto)) {
                        try {
                            $imageUrl = config('filesystems.disks.s3.bucket')
                                ? \Illuminate\Support\Facades\Storage::disk('s3')->url($dbPhoto)
                                : \Illuminate\Support\Facades\Storage::url($dbPhoto);
                        } catch (\Exception $e) {
                            $imageUrl = null;
                        }
                    }

                    // ==========================================
                    // 2. COMPONENTS PHOTOS (JSON Decode + Safe URL)
                    // ==========================================
                    $rawComponents = $product->components;
                    
                    // Agar JSON string hai toh usko array mein convert karo
                    if (is_string($rawComponents)) {
                        $rawComponents = json_decode($rawComponents, true) ?? [];
                    } elseif (is_array($rawComponents) || is_object($rawComponents)) {
                        $rawComponents = (array) $rawComponents;
                    } else {
                        $rawComponents = [];
                    }

                    $componentsForJs = collect($rawComponents)->map(function ($part) {
                        $partPhoto = $part['photo'] ?? null;
                        $safePhoto = null;

                        if (!empty($partPhoto)) {
                            try {
                                $safePhoto = config('filesystems.disks.s3.bucket')
                                    ? \Illuminate\Support\Facades\Storage::disk('s3')->url($partPhoto)
                                    : \Illuminate\Support\Facades\Storage::url($partPhoto);
                            } catch (\Exception $e) {
                                $safePhoto = null;
                            }
                        }

                        return [
                            'qty'     => $part['qty'] ?? 1,
                            'name'    => $part['name'] ?? 'Unknown',
                            'part_no' => $part['part_no'] ?? '',
                            'details' => $part['details'] ?? '',
                            'photo'   => $safePhoto, // ✅ Ab ye safe URL hoga (S3 ya Local)
                        ];
                    })->toArray();
                @endphp

                <tr>
                    <td data-label="Image">
                        @if($imageUrl)
                            <img src="{{ $imageUrl }}" class="thumb" style="width:45px;height:45px;object-fit:cover;border-radius:6px;cursor:pointer;" onclick="showImg('{{ $imageUrl }}')">
                        @else
                            <span style="color:var(--muted);">—</span>
                        @endif
                    </td>
                    <td data-label="Product Code"><strong>{{ $product->serial_no }}</strong></td>
                    <td data-label="Product Name">{{ $product->product_name }}</td>
                    <td data-label="Category"><span class="badge badge-blue">{{ $product->category->name ?? '-' }}</span></td>
                    <td data-label="Sub Category">{{ $product->subCategory->name ?? '-' }}</td>
                    <td data-label="Model No">{{ $product->model_name }}</td>
                    <td data-label="Parts" class="parts-box">{{ count($componentsForJs) }}</td>
                    <td data-label="Action" class="action-box">
                        <button type="button" style="white-space: nowrap;" class="btn btn-outline btn-xs" onclick="viewCatalogProduct(this)"
                            data-name="{{ $product->product_name }}"
                            data-code="{{ $product->serial_no }}"
                            data-category="{{ $product->category->name ?? '-' }}"
                            data-subcategory="{{ $product->subCategory->name ?? '-' }}"
                            data-model="{{ $product->model_name }}"
                            data-photo="{{ $imageUrl }}"
                            data-components='@json($componentsForJs)'>
                            👁 View
                        </button>
                        <button type="button" style="white-space: nowrap;" class="btn btn-yellow btn-xs" onclick="editCatalogProduct({{ $product->id }})">✏️ Edit</button>
                        <form action="{{ route('service-center.admin.products.destroy', $product->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete Product?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-red btn-xs">✕</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="tbl-empty">No Products Found</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:20px">{{ $products->links() }}</div>

<!-- ═══════════ MODALS ═══════════ -->

<!-- Add/Edit Catalog Product Modal -->
<div class="modal-overlay" id="modal-catalog-product">
  <div class="modal xwide">
    <div class="modal-hdr">
        <h3 id="modal-catalog-title">🧩 Add Product to Catalog</h3>
        <span class="modal-close" onclick="closeModal('modal-catalog-product')">✕</span>
    </div>
    <form id="product-form" method="POST" action="{{ route('service-center.admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST">
        <div class="modal-body">
          <div class="form-grid cols3" style="margin-bottom:14px;">
            <div class="field">
                <label class="lbl">Product Code *</label>
                <input type="text" name="serial_no" id="cp-code" placeholder="e.g. VS-AC-15T" required>
            </div>
            <div class="field span2">
                <label class="lbl">Product Name *</label>
                <input type="text" name="product_name" id="cp-name" placeholder="e.g. Voltas 1.5T Split AC" required>
            </div>
            <div class="field">
                <label class="lbl">Category *</label>
                <select name="category_id" id="cp-cat" required onchange="fetchSubCategories(this.value)">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label class="lbl">Sub-Category *</label>
                <select name="sub_category_id" id="cp-sub" required>
                    <option value="">Select Sub-Category</option>
                </select>
            </div>
            <div class="field">
                <label class="lbl">Model No</label>
                <input type="text" name="model_name" id="cp-model" placeholder="e.g. VS15-2026">
            </div>
          </div>
          
          <div class="field" style="margin-bottom:16px;">
            <label class="lbl">Product Photo</label>
            <input type="file" name="photo" id="cp-photo-input" accept="image/*" style="display:none;" onchange="handleMainPhoto(this, 'cp-photo-preview')">
            <div class="photo-upload" onclick="document.getElementById('cp-photo-input').click()">📎 Click to upload product photo</div>
            <div class="photo-preview" id="cp-photo-preview"></div>
          </div>

          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px; gap:10px; flex-wrap:wrap;">
            <label class="lbl" style="margin:0;">Parts Used In This Product (BOM)</label>
            <button type="button" class="btn btn-outline btn-sm" onclick="addCatalogPartRow()">+ Add Part</button>
          </div>
          <div id="cp-parts-rows"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeModal('modal-catalog-product')">Cancel</button>
          <button type="submit" class="btn btn-yellow">Save Product</button>
        </div>
    </form>
  </div>
</div>

<!-- View Catalog Product Detail Modal -->
<div class="modal-overlay" id="modal-catalog-detail">
  <div class="modal wide">
    <div class="modal-hdr">
        <h3 id="catalog-detail-title">🧩 Product Detail</h3>
        <span class="modal-close" onclick="closeModal('modal-catalog-detail')">✕</span>
    </div>
    <div class="modal-body" id="catalog-detail-body"></div>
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
@endsection

<style>
/* Modal & Component Styles (Clean & Consolidated) */
.modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(3px); }
.modal-overlay.open { display: flex; }
.modal { background: #fff; border-radius: 12px; width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: modalSlideIn 0.3s ease; }
.modal.wide { max-width: 760px; }
.modal.xwide { max-width: 940px; }
.modal-hdr { background: #0A0A0A; padding: 16px 22px; display: flex; align-items: center; justify-content: space-between; border-radius: 12px 12px 0 0; position: sticky; top: 0; z-index: 2; }
.modal-hdr h3 { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; color: #fff; margin: 0; }
.modal-close { color: rgba(255,255,255,0.6); cursor: pointer; font-size: 22px; line-height: 1; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 6px; transition: all 0.2s; }
.modal-close:hover { background: rgba(255,255,255,0.1); color: #fff; }
.modal-body { padding: 22px; }
.modal-footer { padding: 14px 22px; border-top: 1px solid #E0DDD5; display: flex; gap: 8px; justify-content: flex-end; background: #F9F9F9; border-radius: 0 0 12px 12px; }
.detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
.detail-item { background: #F5F4F0; border-radius: 8px; padding: 12px 14px; }
.detail-label { font-size: 10px; font-weight: 700; text-transform: uppercase; color: #7A7672; letter-spacing: 0.5px; margin-bottom: 4px; }
.detail-val { font-size: 14px; font-weight: 600; color: #1A1A1A; }
.section-title { font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700; margin: 24px 0 14px; padding-top: 16px; border-top: 1px solid #E0DDD5; display: flex; align-items: center; gap: 6px; color: #1A1A1A; }
.section-title:first-child { border-top: none; padding-top: 0; margin-top: 0; }
.part-view-card { display: flex; gap: 16px; padding: 16px; border: 1px solid #E0DDD5; border-radius: 10px; margin-bottom: 12px; background: #fff; transition: all 0.2s; }
.part-view-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-color: #F5C400; }
.part-view-card img { width: 90px; height: 90px; border-radius: 8px; object-fit: cover; flex-shrink: 0; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.pv-empty { width: 90px; height: 90px; border-radius: 8px; background: #F5F4F0; border: 2px dashed #E0DDD5; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #7A7672; text-align: center; padding: 8px; }
.pv-name { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; color: #1A1A1A; margin-bottom: 4px; }
.pv-meta { font-size: 11.5px; color: #7A7672; margin-bottom: 6px; line-height: 1.4; }
.pv-details { font-size: 12.5px; color: #1A1A1A; line-height: 1.5; background: #F9F9F9; padding: 8px 10px; border-radius: 6px; }
.part-row-card { display:flex; flex-direction: column;  gap: 12px; align-items: start; padding: 14px; border: 1px solid #E0DDD5; border-radius: 10px; margin-bottom: 12px; background: #F9F9F9; }
.part-row-card .prc-photo { width: 80px; height: 80px; border-radius: 8px; object-fit: cover; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.part-row-card .prc-photo-empty { width: 80px; height: 80px; border-radius: 8px; border: 2px dashed #E0DDD5; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #7A7672; text-align: center; cursor: pointer; background: #fff; transition: all 0.2s; }
.part-row-card .prc-photo-empty:hover { border-color: #F5C400; background: #FFFADC; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.form-grid.cols3 { grid-template-columns: 1fr 1fr 1fr; }
.field { display: flex; flex-direction: column; gap: 5px; }
.field.span2 { grid-column: span 2; }
.lbl { font-size: 10.5px; font-weight: 700; color: #7A7672; text-transform: uppercase; letter-spacing: 0.4px; }
input, select, textarea { border: 1.5px solid #E0DDD5; border-radius: 7px; padding: 9px 12px; font-family: 'DM Sans', sans-serif; font-size: 13px; background: #F5F4F0; color: #1A1A1A; outline: none; transition: all 0.15s; width: 100%; }
input:focus, select:focus, textarea:focus { border-color: #C49A00; background: #fff; box-shadow: 0 0 0 3px rgba(245,196,0,0.1); }
.photo-upload { border: 2px dashed #E0DDD5; border-radius: 8px; padding: 16px; text-align: center; cursor: pointer; font-size: 12.5px; color: #7A7672; background: #F5F4F0; transition: all 0.2s; }
.photo-upload:hover { border-color: #F5C400; background: #FFFADC; color: #1A1A1A; }
.photo-preview { margin-top: 10px; }
.photo-preview img { max-width: 100%; max-height: 160px; border-radius: 8px; display: block; box-shadow: 0 2px 12px rgba(0,0,0,0.1); }
.btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 7px; font-family: 'DM Sans', sans-serif; font-size: 12.5px; font-weight: 600; cursor: pointer; border: none; transition: all 0.15s; }
.btn-yellow { background: #F5C400; color: #0A0A0A; }
.btn-yellow:hover { background: #C49A00; }
.btn-outline { background: transparent; color: #1A1A1A; border: 1.5px solid #E0DDD5; }
.btn-outline:hover { background: #F5F4F0; border-color: #C49A00; }
.btn-red { background: #FDEAEA; color: #A02020; border: 1px solid #f5c0c0; }
.btn-red:hover { background: #fecaca; }
.btn-sm { padding: 6px 12px; font-size: 11.5px; }
.btn-xs { padding: 4px 10px; font-size: 11px; border-radius: 5px; }
.badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 10.5px; font-weight: 700; white-space: nowrap; }
.badge-blue { background: #EBF0FF; color: #2B5CE6; }
.badge-gray { background: #ECEAE3; color: #7A7672; }
.tbl-empty { text-align: center; padding: 40px; color: #7A7672; font-size: 13px; }
@keyframes modalSlideIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
@media (max-width: 768px) {
    .detail-grid, .part-row-card, .form-grid.cols3 { grid-template-columns: 1fr; gap: 10px; }
    .field.span2 { grid-column: span 1; }
}
</style>


<script>
let componentIndex = 0;

// 1. OPEN ADD MODAL
function openAddCatalogProduct() {
    document.getElementById('product-form').reset();
    document.getElementById('cp-photo-preview').innerHTML = '';
    document.getElementById('cp-parts-rows').innerHTML = '';
    document.getElementById('cp-cat').value = '';
    document.getElementById('cp-sub').innerHTML = '<option value="">Select Sub-Category</option>';
    componentIndex = 0;
    
    const form = document.getElementById('product-form');
    form.action = "{{ route('service-center.admin.products.store') }}";
    document.getElementById('form-method').value = 'POST';
    document.getElementById('modal-catalog-title').textContent = '🧩 Add Product to Catalog';
    
    addCatalogPartRow();
    document.getElementById('modal-catalog-product').classList.add('open');
}

// 2. OPEN VIEW MODAL
function viewCatalogProduct(btn) {
    const name = btn.dataset.name;
    const code = btn.dataset.code;
    const category = btn.dataset.category;
    const subcategory = btn.dataset.subcategory;
    const model = btn.dataset.model;
    const photo = btn.dataset.photo;
    const components = JSON.parse(btn.dataset.components || '[]');
    const row = btn.closest('tr');
    const deleteForm = row.querySelector('form');
    const productId = deleteForm ? deleteForm.action.split('/').pop() : '';
console.log(components);
    document.getElementById('catalog-detail-title').textContent = '🧩 ' + code + ' — ' + name;
    
    let partsHtml = '';
    if (components.length > 0) {
        partsHtml = components.map(pt => `
            <div class="part-view-card">
                ${pt.photo ? `<img src="${pt.photo}" onclick="showImg('${pt.photo}')">` : `<div class="pv-empty">No Photo</div>`}
                <div style="flex:1;">
                    <div class="pv-name">${pt.name} ${pt.qty > 1 ? `<span class="badge badge-gray">×${pt.qty}</span>` : ''}</div>
                    <div class="pv-meta">S.No / Code: ${pt.part_no || '—'} ${pt.manufacturer ? '· ' + pt.manufacturer : ''}</div>
                    ${pt.details ? `<div class="pv-details">${pt.details}</div>` : ''}
                </div>
            </div>
        `).join('');
    } else {
        partsHtml = '<div class="tbl-empty" style="padding:20px;">No parts defined.</div>';
    }

    document.getElementById('catalog-detail-body').innerHTML = `
        <div class="detail-grid">
            <div class="detail-item"><div class="detail-label">Category</div><div class="detail-val">${category}</div></div>
            <div class="detail-item"><div class="detail-label">Sub-Category</div><div class="detail-val">${subcategory}</div></div>
            <div class="detail-item"><div class="detail-label">Model No</div><div class="detail-val">${model || '—'}</div></div>
            <div class="detail-item"><div class="detail-label">Total Parts</div><div class="detail-val">${components.length}</div></div>
        </div>
        ${photo ? `<div style="margin-bottom:20px;"><div class="detail-label" style="margin-bottom:8px;">Product Photo</div><img src="${photo}" style="max-height:150px;border-radius:8px;cursor:pointer;" onclick="showImg('${photo}')"></div>` : ''}
        <div class="section-title">🧩 Parts Used In This Product</div>
        ${partsHtml}
        <div style="margin-top:24px;padding-top:16px;border-top:1px solid #E0DDD5;">
            <button class="btn btn-yellow btn-sm" onclick="editCatalogProduct('${productId}')">✏️ Edit Product</button>
        </div>
    `;
    document.getElementById('modal-catalog-detail').classList.add('open');
}

// 3. EDIT CATALOG PRODUCT
function editCatalogProduct(productId) {
    closeModal('modal-catalog-detail');
    const row = Array.from(document.querySelectorAll('tbody tr')).find(tr => {
        const form = tr.querySelector('form');
        return form && form.action.includes(productId);
    });
    if (!row) { alert('Product not found'); return; }
    
    const code = row.cells[1].textContent.trim();
    const name = row.cells[2].textContent.trim();
    const categoryText = row.cells[3].textContent.trim();
    const subcategoryText = row.cells[4].textContent.trim();
    const model = row.cells[5].textContent.trim();
    const img = row.cells[0].querySelector('img');
    const photo = img ? img.src : '';
    const viewBtn = row.querySelector('button[onclick*="viewCatalogProduct"]');
    const components = viewBtn ? JSON.parse(viewBtn.dataset.components || '[]') : [];
    
    document.getElementById('cp-code').value = code;
    document.getElementById('cp-name').value = name;
    document.getElementById('cp-model').value = model;
    
    const catSelect = document.getElementById('cp-cat');
    const categoryOption = Array.from(catSelect.options).find(opt => opt.text === categoryText);
    if (categoryOption) {
        catSelect.value = categoryOption.value;
        fetchSubCategories(categoryOption.value, subcategoryText);
    }
    
    document.getElementById('cp-photo-preview').innerHTML = photo && !photo.includes('placeholder') ? `<img src="${photo}" style="max-height:80px;border-radius:6px;">` : '';
    
    document.getElementById('cp-parts-rows').innerHTML = '';
    componentIndex = 0;
    components.forEach(part => addCatalogPartRow(part));
    if (components.length === 0) addCatalogPartRow();
    
    const form = document.getElementById('product-form');
    form.action = "{{ route('service-center.admin.products.update', ':id') }}".replace(':id', productId);
    document.getElementById('form-method').value = 'PUT';
    document.getElementById('modal-catalog-title').textContent = '✏️ Edit Product — ' + name;
    
    document.getElementById('modal-catalog-product').classList.add('open');
}

// 4. ADD DYNAMIC PART ROW (Clean Base64 Approach)
function addCatalogPartRow(existingPart = null) {
    const idx = componentIndex++;
    const container = document.getElementById('cp-parts-rows');
    const row = document.createElement('div');
    row.className = 'part-row-card';

    const photoId = 'cpp-photo-' + Math.random().toString(36).slice(2,8);
    const hasPhoto = existingPart && existingPart.photo;
    const photoHtml = hasPhoto 
        ? `<img src="${existingPart.photo}" class="prc-photo" onclick="showImg('${existingPart.photo}')">` 
        : `<div class="prc-photo-empty" onclick="document.getElementById('${photoId}').click()">📷<br>Upload</div>`;

    row.innerHTML = `
        <div>
            <input type="file" accept="image/*" id="${photoId}" style="display:none;" onchange="handleComponentPhoto(this, '${photoId}-prev', '${photoId}-hidden')">
            <div id="${photoId}-prev" style="cursor:pointer;">${photoHtml}</div>
            <input type="hidden" name="components[${idx}][photo]" id="${photoId}-hidden" value="${hasPhoto ? existingPart.photo : ''}">
        </div>
        <div class="edit-product-form">
        <div class="field" style="margin:0;">
            <label class="lbl">Part Name *</label>
            <input type="text" name="components[${idx}][name]" value="${existingPart ? existingPart.name : ''}" required>
        </div>
        <div class="field" style="margin:0;">
            <label class="lbl">Part S.No / Code</label>
            <input type="text" name="components[${idx}][part_no]" value="${existingPart ? (existingPart.part_no || '') : ''}">
        </div>
        <div class="field" style="margin:0;">
            <label class="lbl">Qty</label>
            <input type="number" name="components[${idx}][qty]" value="${existingPart ? (existingPart.qty || 1) : 1}" min="1">
        </div>
        <div class="edit-item-delete-btn" style="display:flex;flex-direction:column;gap:8px;">
            <button type="button" class="btn btn-red btn-xs"; onclick="this.closest('.part-row-card').remove()">✕ Remove</button>
        </div>
         </div>
        <div class="input-field">
            <label class="lbl">Details / Manufacturer</label>
            <textarea name="components[${idx}][details]" rows="2" placeholder="Specs or manufacturer name">${existingPart ? (existingPart.details || '') : ''}</textarea>
        </div>
       
    `;
    container.appendChild(row);
}

// 5. HELPER: Component Photo to Base64
function handleComponentPhoto(input, previewId, hiddenId) {
    if (!input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById(previewId).innerHTML = `<img src="${e.target.result}" style="max-height:80px;border-radius:6px;cursor:pointer;" onclick="showImg('${e.target.result}')">`;
        document.getElementById(hiddenId).value = e.target.result;
    };
    reader.readAsDataURL(input.files[0]);
}

// 6. HELPER: Main Product Photo Preview (Standard File)
function handleMainPhoto(input, previewId) {
    if (!input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById(previewId).innerHTML = `<img src="${e.target.result}" style="max-height:80px;border-radius:6px;">`;
    };
    reader.readAsDataURL(input.files[0]);
}

// 7. HELPER: Fetch Subcategories
function fetchSubCategories(categoryId, preselectName = null) {
    const subSel = document.getElementById('cp-sub');
    subSel.innerHTML = '<option value="">Loading...</option>';
    if (!categoryId) {
        subSel.innerHTML = '<option value="">Select Sub-Category</option>';
        return;
    }
    fetch("{{ route('service-center.admin.products.subcategories', ':id') }}".replace(':id', categoryId))
        .then(res => res.json())
        .then(data => {
            subSel.innerHTML = '<option value="">Select Sub-Category</option>';
            data.forEach(sub => {
                const isSelected = preselectName && sub.name === preselectName ? 'selected' : '';
                subSel.innerHTML += `<option value="${sub.id}" ${isSelected}>${sub.name}</option>`;
            });
        })
        .catch(() => { subSel.innerHTML = '<option value="">Error loading</option>'; });
}

// 8. HELPER: Show Image & Close Modal
function showImg(src) {
    if(!src) return;
    document.getElementById('modal-img-tag').src = src;
    document.getElementById('modal-img').classList.add('open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

document.querySelectorAll('.modal-overlay').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
});
</script>
