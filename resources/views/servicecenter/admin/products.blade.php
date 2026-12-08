@extends('servicecenter.admin.layouts.app')
@section('title', 'Serial Records')
@section('page-title', 'Serial Records')
@section('page-sub', 'Every generated serial number with dealer, location & status')

@section('content')
<div class="alert alert-warn">⚠️ Pehle Product Catalog me kam se kam ek product add karein. <button class="btn btn-yellow btn-xs" style="margin-left:8px;" onclick="showScreen('a-catalog')">Go to Catalog →</button></div>

  <div class="card">
    <div class="card-hdr"><div class="card-hdr-title">Generate Serial Numbers</div></div>
    <div class="card-body">
      <div class="form-grid cols3">
        <div class="field"><label class="lbl">Category *</label><select id="bg-cat" onchange="catSelectChanged('bg');bgProductChanged();">
             <option value="">Select Category</option></select></div>
        <div class="field"><label class="lbl">Sub-Category</label><select id="bg-sub" onchange="bgProductChanged()">
             <option value="">Select Sub-Category</option></select></div>
        <div class="field"><label class="lbl">Product *</label><select id="bg-prod" onchange="bgUpdateHint()">
           <option value="">Select Product</option></select></div>
        <div class="field"><label class="lbl">Bill No *</label><input type="text" id="bg-bill" placeholder="e.g. BILL-2026-101"></div>
        <div class="field"><label class="lbl">Last Serial No *</label><input type="text" id="bg-lastserial" placeholder="e.g. SN20260066" oninput="bgUpdateHint()"></div>
        <div class="field"><label class="lbl">Count (kitne generate karne hain) *</label><input type="number" id="bg-count" min="1" value="1" oninput="bgUpdateHint()"></div>
        <div class="field"><label class="lbl">City</label><input type="text" id="bg-city" placeholder="e.g. Indore"></div>
        <div class="field"><label class="lbl">State</label><input type="text" id="bg-state" placeholder="e.g. Madhya Pradesh"></div>
        <div class="field"><label class="lbl">Dealer</label><input type="text" id="bg-dealer" placeholder="e.g. Indore Service Hub"></div>
        <div class="field"><label class="lbl">Status</label><select id="bg-status"><option>In Stock</option>
            <option>Dispatched</option>
            <option>Installed</option>
            <option>In Service</option>
        </select>
    </div>
      </div>
      <div id="bg-preview-hint" style="font-size:11.5px;color:var(--muted);margin-top:6px;"></div>
      <button class="btn btn-yellow" style="margin-top:14px;" onclick="generateBulkSerials()">⚡ Generate Serial Numbers &amp; QR</button>
    </div>
  </div>
  <div id="bg-result"></div>

@endsection