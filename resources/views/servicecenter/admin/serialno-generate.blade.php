@extends('servicecenter.admin.layouts.app')

@section('title', 'Bulk Serial & QR Generator')
@section('page-title', 'Bulk Serial & QR Generator')
@section('page-sub', 'Generate serial numbers and QR codes in bulk')

@section('content')

@if($products->isEmpty())
    <div class="alert alert-warn">
        ⚠️ Pehle Product Catalog me kam se kam ek product add karein. 
        <a href="{{ route('service-center.admin.product-catalog') }}" class="btn btn-yellow btn-xs" style="margin-left:8px;">Go to Catalog →</a>
    </div>
@endif

<div class="card">
    <div class="card-hdr">
        <div class="card-hdr-title">Generate Serial Numbers</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('service-center.admin.serialno-generate.store') }}">
            @csrf
            <div class="form-grid cols3">
                
                <!-- 1. Category -->
                <div class="field">
                    <label class="lbl">Category *</label>
                    <select id="bg-cat" onchange="filterSubCategories()" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 2. Sub-Category -->
                <div class="field">
                    <label class="lbl">Sub-Category</label>
                    <select  id="bg-sub" onchange="filterProducts()">
                        <option value="">Select Sub-Category</option>
                    </select>
                </div>

                <!-- 3. Product (Triggers Auto-Fetch) -->
                <div class="field">
                    <label class="lbl">Product *</label>
                    <select name="product_id" id="bg-prod" onchange="fetchLastSerial()" required>
                        <option value="">Select Product</option>
                    </select>
                </div>

                <!-- 4. Last Serial No (Auto-fetched from DB) -->
                <div class="field">
                    <label class="lbl">Last Serial No</label>
                    <input type="text" name="last_serial" id="bg-lastserial" placeholder="Auto-fetched or e.g. SN20260001" oninput="updateHint()">
                </div>

                <!-- 5. Quantity -->
                <div class="field">
                    <label class="lbl">Count (Quantity) *</label>
                    <input type="number" name="quantity" id="bg-count" min="1" max="1000" value="10" oninput="updateHint()" required>
                </div>

                <!-- 6. Status -->
                <div class="field">
                    <label class="lbl">Status</label>
                    <select name="status" required>
                        <option value="in_stock">In Stock</option>
                        <option value="dispatched">Dispatched</option>
                        <option value="installed">Installed</option>
                        <option value="in_service">In Service</option>
                    </select>
                </div>

            </div>

            <!-- Live Preview Hint -->
            <div id="bg-preview-hint" style="font-size:11.5px; color:var(--muted); margin-top:12px; font-weight:600;"></div>

            <button class="btn btn-yellow" style="margin-top:14px;" type="submit">
                ⚡ Generate Serial Numbers
            </button>
        </form>
    </div>
</div>

@if(session('status'))
    <div class="alert alert-success" style="margin-top: 16px;">
        {{ session('status') }}
    </div>
@endif

@endsection


<script>
    const categoriesData = @json($categories);
    const productsData = @json($products);

    function filterSubCategories() {
        const catId = document.getElementById('bg-cat').value;
        const subSelect = document.getElementById('bg-sub');
        const prodSelect = document.getElementById('bg-prod');
        
        subSelect.innerHTML = '<option value="">Select Sub-Category</option>';
        prodSelect.innerHTML = '<option value="">Select Product</option>';
        document.getElementById('bg-lastserial').value = '';
        updateHint();

        if (!catId) return;

        const category = categoriesData.find(c => c.id == catId);
        if (category && category.sub_categories) {
            category.sub_categories.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.id;
                option.textContent = sub.name;
                subSelect.appendChild(option);
            });
        }
    }

    function filterProducts() {
        const catId = document.getElementById('bg-cat').value;
        const subId = document.getElementById('bg-sub').value;
        const prodSelect = document.getElementById('bg-prod');
        
        prodSelect.innerHTML = '<option value="">Select Product</option>';
        document.getElementById('bg-lastserial').value = '';
        updateHint();

        const filtered = productsData.filter(p => {
            const matchCat = catId ? p.category_id == catId : true;
            const matchSub = subId ? p.sub_category_id == subId : true;
            return matchCat && matchSub;
        });

        filtered.forEach(p => {
            const option = document.createElement('option');
            option.value = p.id;
            option.textContent = `${p.product_name}`;
            prodSelect.appendChild(option);
        });
    }

    // --- AUTO-FETCH LAST SERIAL FROM DATABASE ---
    function fetchLastSerial() {
        const productId = document.getElementById('bg-prod').value;
        const lastSerialInput = document.getElementById('bg-lastserial');
        
        if (!productId) {
            lastSerialInput.value = '';
            updateHint();
            return;
        }

        // Show loading state
        lastSerialInput.value = 'Fetching...';
        
        fetch(`{{ route('service-center.admin.serialno-last') }}?product_id=${productId}`)
            .then(res => res.json())
            .then(data => {
                if (data.last_serial) {
                    // Agar database me hai, toh wo fill kar do
                    lastSerialInput.value = data.last_serial;
                } else {
                    // Agar nahi hai, toh ek naya default suggest kar do
                    lastSerialInput.value = 'SN' + new Date().getFullYear() + '0001';
                }
                updateHint();
            })
            .catch(() => {
                lastSerialInput.value = '';
                updateHint();
            });
    }

    // --- LIVE HINT CALCULATOR ---
    function updateHint() {
        const lastSerial = document.getElementById('bg-lastserial').value.trim();
        const count = parseInt(document.getElementById('bg-count').value) || 0;
        const hintDiv = document.getElementById('bg-preview-hint');

        if (!lastSerial || !count || lastSerial === 'Fetching...') {
            hintDiv.textContent = '';
            return;
        }

        const match = lastSerial.match(/^(.*?)(\d+)$/);
        if (match) {
            const prefix = match[1];
            const numStr = match[2];
            const startNum = parseInt(numStr, 10) + 1;
            const endNum = parseInt(numStr, 10) + count;
            const paddedEnd = String(endNum).padStart(numStr.length, '0');
            
            hintDiv.textContent = `✨ Generate hoga: ${prefix}${String(startNum).padStart(numStr.length, '0')} → ${prefix}${paddedEnd} (Total: ${count} serials)`;
        } else {
            hintDiv.textContent = `✨ Generate hoga: ${count} serials starting after "${lastSerial}"`;
        }
    }
</script>
