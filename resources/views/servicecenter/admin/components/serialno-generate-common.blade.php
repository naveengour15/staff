
<div id="generate-form-wrapper" style="display:none;">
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
</div>
<script>

    const categoriesData = @json($categories);
    const productsData = @json($products);
    
    // Ye flag track karega ki number auto-fill hua hai ya user ne khud type kiya
    let isAutoFetched = false; 

    function filterSubCategories() {
        const catId = document.getElementById('bg-cat').value;
        const subSelect = document.getElementById('bg-sub');
        const prodSelect = document.getElementById('bg-prod');
        
        subSelect.innerHTML = '<option value="">Select Sub-Category</option>';
        prodSelect.innerHTML = '<option value="">Select Product</option>';
        document.getElementById('bg-lastserial').value = '';
        isAutoFetched = false; // Reset flag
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
        isAutoFetched = false; // Reset flag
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
            isAutoFetched = false;
            updateHint();
            return;
        }

        lastSerialInput.value = 'Fetching...';
        
        fetch(`{{ route('service-center.admin.serialno-last') }}?product_id=${productId}`)
            .then(res => res.json())
            .then(data => {
                if (data.last_serial) {
                    lastSerialInput.value = data.last_serial;
                    isAutoFetched = true; // ✅ Mark as auto-fetched (Next se start hoga)
                } else {
                    lastSerialInput.value = 'SN' + new Date().getFullYear() + '0001';
                    isAutoFetched = false; // ✅ Mark as manual/default (Isi se start hoga)
                }
                updateHint();
            })
            .catch(() => {
                lastSerialInput.value = '';
                isAutoFetched = false;
                updateHint();
            });
    }

    // ✅ Jab bhi user manually type kare, flag ko false kar do
    document.getElementById('bg-lastserial').addEventListener('input', function() {
        isAutoFetched = false;
        updateHint();
    });

    document.getElementById('bg-count').addEventListener('input', updateHint);

    // --- LIVE HINT CALCULATOR (Updated Logic) ---
    function updateHint() {
        const lastSerial = document.getElementById('bg-lastserial').value.trim();
        const count = parseInt(document.getElementById('bg-count').value) || 0;
        const hintDiv = document.getElementById('bg-preview-hint');

        if (!lastSerial || !count || lastSerial === 'Fetching...') {
            hintDiv.style.display = 'none';
            return;
        }

        const match = lastSerial.match(/^(.*?)(\d+)$/);
        if (match) {
            const prefix = match[1];
            const numStr = match[2];
            
            // ✅ CORE LOGIC: Agar auto-fetched hai to +1 se shuru, warna entered number se hi shuru
            const offset = isAutoFetched ? 1 : 0;
            
            const startNum = parseInt(numStr, 10) + offset;
            const endNum = parseInt(numStr, 10) + count - 1 + offset; 
            
            const paddedStart = String(startNum).padStart(numStr.length, '0');
            const paddedEnd = String(endNum).padStart(numStr.length, '0');
            
            hintDiv.innerHTML = `✨ Generate hoga: <strong>${prefix}${paddedStart}</strong> → <strong>${prefix}${paddedEnd}</strong> (Total: ${count} serials)`;
            hintDiv.style.display = 'block';
        } else {
            hintDiv.textContent = `✨ Generate hoga: ${count} serials starting after "${lastSerial}"`;
            hintDiv.style.display = 'block';
        }
    }
</script>

