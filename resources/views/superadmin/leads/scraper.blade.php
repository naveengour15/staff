@extends('layouts.super_admin')
@section('title', 'Scrape Leads')
@section('page-title', 'Scrape Leads')
@section('page-sub', 'AI & Google Maps Extractor')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
@php $routePrefix = 'superadmin'; @endphp

<style>
/* :root {
    --y:#F5C400;--yd:#C49A00;--yl:#FFFADC;--k:#0A0A0A;--k2:#141414;--w:#FFFFFF;
    --g1:#F5F4F0;--g2:#ECEAE3;--text:#1A1A1A;--muted:#7A7672;--border:#E0DDD5;
    --green:#1A9E5C;--greenl:#E6F7EE;--greend:#127240;--red:#D93B3B;--redl:#FDEAEA;
    --redd:#A02020;--blue:#2B5CE6;--bluel:#EBF0FF;--orange:#E07A00;--orangel:#FFF3E0;
    --radius:12px;--shadow:0 2px 14px rgba(0,0,0,.06);
} */
.stat-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
}
.form-label {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--muted-01);
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 6px;
    display: block;
}
input, select, textarea {
    border: 1.5px solid var(--border-01);
    border-radius: 7px;
    padding: 10px 12px;
    font-size: 13px;
    background: var(--gray-01);
    color: var(--text-01);
    outline: none;
    transition: all 0.15s;
    width: 100%;
    margin-bottom: 15px;
    box-sizing: border-box;
}
input:focus, select:focus, textarea:focus {
    border-color: var(--yellow-01);
    background: var(--white);
    box-shadow: 0 0 0 3px rgba(245,196,0,.1);
}
/* .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 10px 20px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: opacity 0.15s;
    box-sizing: border-box;
} */

.btn:hover { opacity: 0.85; }
.section-title {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
}
.table th, .table td {
    padding: 10px;
    border-bottom: 1px solid var(--border-01);
    text-align: left;
}
.table th {
    background: var(--gray-01);
    font-weight: 600;
    color: var(--muted-01);
    font-size: 10.5px;
    text-transform: uppercase;
}
.form-text {
    font-size: 11px;
    color: var(--muted-01);
    margin-top: -10px;
    margin-bottom: 15px;
    display: block;
}
input[type="range"] {
    padding: 0;
    height: 6px;
    background: var(--gray-02);
    border: none;
    outline: none;
    margin-bottom: 20px;
}
.alert-error {
    background: var(--red-02);
    color: var(--red-03);
    padding: 12px 15px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid #f5c0c0;
    margin-top: 15px;
    display: none;
}

.lead-scraper-section{
    display: flex; 
    gap: 20px;
}

.lead-scraper-box{
   width: 33%;
}

.lead-scraper-view-box{
  width: 66%;
}

@media(max-width:1199px){
.lead-scraper-box{
   width: 45%;
}

.lead-scraper-view-box{
  width: 55%;
}
}
@media(max-width:767px){
    .lead-scraper-section{
  flex-wrap: wrap;
}
.lead-scraper-box{
   width: 100%;
}

.lead-scraper-view-box{
  width: 100%;
}
}

</style>

<div class="lead-scraper-section">
    <!-- Scraper Form -->
    <div class="lead-scraper-box">
        <div class="stat-card">
            <div class="section-title"><span style="color: var(--blue-01);">🤖</span> Lead Scraper</div>
            <form id="scrapeForm">
                
                <label class="form-label">Scrape Source</label>
                <select id="source" required onchange="toggleSourceFields()">
                    <option value="AI Scraper">🤖 AI Scraper (Smart)</option>
                    <option value="Google Maps">📍 Google Maps Extractor</option>
                </select>
                <div class="form-text">Choose the engine to extract leads from</div>

                <!-- Google Maps URL Field (Hidden by default) -->
                <div id="mapsUrlGroup" style="display: none;">
                    <label class="form-label">Google Maps Search URL</label>
                    <input type="url" id="maps_url" placeholder="https://www.google.com/maps/search/...">
                    <div class="form-text">Paste the full Google Maps search URL here</div>
                </div>

                <!-- Keyword & City Fields -->
                <div id="keywordCityGroup">
                    <label class="form-label">Business Type / Keyword</label>
                    <input type="text" id="keyword" placeholder="e.g. Digital Marketing Agency">
                    <div class="form-text">Kaunsa business dhundna hai?</div>

                    <label class="form-label">City (Optional)</label>
                    <input type="text" id="city" placeholder="e.g. Delhi, Mumbai, Bhopal" list="cityList" autocomplete="off">
                    <datalist id="cityList">
                        <option value="Delhi">
                        <option value="Mumbai">
                        <option value="Bangalore">
                        <option value="Hyderabad">
                        <option value="Chennai">
                        <option value="Kolkata">
                        <option value="Pune">
                        <option value="Ahmedabad">
                        <option value="Jaipur">
                        <option value="Bhopal">
                        <option value="Indore">
                        <option value="Surat">
                        <option value="Lucknow">
                        <option value="Kanpur">
                    </datalist>
                    <div class="form-text">Type karo ya list se select karo</div>
                </div>

                <label class="form-label">Kitne Leads? <span id="countVal" style="color:var(--yellow-01);">10</span></label>
                <input type="range" id="count" min="5" max="30" value="10" oninput="document.getElementById('countVal').textContent=this.value">

                <button type="submit" class="btn btn-primary" id="scrapeBtn">
                    🔍 Extract Leads
                </button>
            </form>

            <div id="scrapeStatus" style="display: none; margin-top: 15px; color: var(--blue-01); font-size: 12px; font-weight: 600; text-align: center;">
                ⏳ Extracting data, please wait...
            </div>
            <div id="scrapeError" class="alert-error"></div>
        </div>
    </div>

    <!-- Results Area -->
    <div class="lead-scraper-view-box">
        <div class="stat-card" style="height: 100%;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div class="section-title" style="margin: 0;"><span style="color: var(--green-03);">📋</span> Scraped Leads Preview</div>
                <div id="saveInfo" style="display: none; align-items: center; gap: 10px;">
                    <span style="background: var(--green-02); color: var(--green-03); padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;" id="savedCount"></span>
                    <a href="{{ route('superadmin.leads.index') }}" style="font-size: 11px; color: var(--blue-01); font-weight: 600; text-decoration: none;">Leads Dekhein ➔</a>
                </div>
            </div>
            
            <div id="resultsArea">
                <div style="text-align: center; color: var(--muted-01); padding: 50px 20px; font-size: 13px;">
                    <div style="font-size: 40px; margin-bottom: 10px; opacity: 0.3;">🕵️‍♂️</div>
                    Left side form fill karo aur "Extract Leads" dabao
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleSourceFields() {
    const source = document.getElementById('source').value;
    if (source === 'Google Maps') {
        document.getElementById('mapsUrlGroup').style.display = 'block';
        document.getElementById('keywordCityGroup').style.display = 'none';
        document.getElementById('maps_url').required = true;
        document.getElementById('keyword').required = false;
    } else {
        document.getElementById('mapsUrlGroup').style.display = 'none';
        document.getElementById('keywordCityGroup').style.display = 'block';
        document.getElementById('maps_url').required = false;
        document.getElementById('keyword').required = true;
    }
}

// Initial call to set correct state
toggleSourceFields();

document.getElementById('scrapeForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('scrapeBtn');
    const status = document.getElementById('scrapeStatus');
    const errDiv = document.getElementById('scrapeError');
    const resultsArea = document.getElementById('resultsArea');
    const saveInfo = document.getElementById('saveInfo');

    btn.disabled = true;
    btn.style.opacity = '0.5';
    status.style.display = 'block';
    errDiv.style.display = 'none';
    saveInfo.style.display = 'none';
    resultsArea.innerHTML = '';

    const fd = new FormData();
    fd.append('_token', '{{ csrf_token() }}');
    fd.append('source', document.getElementById('source').value);
    fd.append('maps_url', document.getElementById('maps_url').value);
    fd.append('keyword', document.getElementById('keyword').value);
    fd.append('city', document.getElementById('city').value);
    fd.append('count', document.getElementById('count').value);

    try {
        const r = await fetch('{{ route("superadmin.leads.scraper.process") }}', { method: 'POST', body: fd });
        const data = await r.json();

        if (data.error) {
            errDiv.textContent = data.error;
            errDiv.style.display = 'block';
        } else {
            document.getElementById('savedCount').textContent = data.saved + ' leads saved';
            saveInfo.style.display = 'flex';

            let html = '<div style="overflow-x:auto;"><table class="table"><thead><tr><th>Business</th><th>Contact / Category</th><th>Phone</th><th>Email / City</th></tr></thead><tbody>';
            data.leads.forEach(l => {
                html += `<tr>
                    <td><strong>${esc(l.business_name)}</strong></td>
                    <td>
                        <div>${esc(l.contact_name)}</div>
                        <div style="font-size: 10.5px; color: var(--muted-01);">${esc(l.category)}</div>
                    </td>
                    <td style="font-weight: 600;">${esc(l.phone)}</td>
                    <td>
                        <div>${esc(l.email)}</div>
                        <div style="font-size: 10.5px; color: var(--muted-01);">${esc(l.city)}</div>
                    </td>
                </tr>`;
            });
            html += '</tbody></table></div>';
            resultsArea.innerHTML = html;
        }
    } catch(ex) {
        errDiv.textContent = 'Network error: ' + ex.message;
        errDiv.style.display = 'block';
    } finally {
        btn.disabled = false;
        btn.style.opacity = '1';
        status.style.display = 'none';
    }
});

function esc(s) {
    if (!s) return '—';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}
</script>
@endsection
