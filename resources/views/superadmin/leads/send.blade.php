@extends('layouts.super_admin')
@section('title', 'Send Campaign')
@section('page-title', 'Send Campaign')
@section('page-sub', 'Broadcast Messages')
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
input:not([type="radio"]):not([type="checkbox"]), select, textarea {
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
}
input:not([type="radio"]):not([type="checkbox"]):focus, select:focus, textarea:focus {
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
}  */
/* .btn-primary { background: var(--yellow); color: var(--black); } */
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
.badge-count {
    background: var(--black);
    color: var(--yellow);
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
}
.form-check {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
}
.form-check-input {
    width: 16px !important;
    height: 16px !important;
    min-width: 16px;
    padding: 0 !important;
    margin: 0;
    cursor: pointer;
}
.table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
.table th, .table td {
    padding: 8px;
    border-bottom: 1px solid var(--border-01);
    text-align: left;
}
.table th {
    background: var(--gray-01);
    font-weight: 600;
    color: var(--muted-01);
    text-transform: uppercase;
    font-size: 10px;
}
.result-box {
    text-align: center;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid var(--border-01);
}
.result-sent { background: var(--green-02); color: var(--green-03); border-color: #b8ebd2; }
.result-failed { background: var(--red-02); color: var(--red-03); border-color: #f5c0c0; }
.result-total { background: var(--blue-02); color: var(--blue-01); border-color: #c0d4ff; }
.result-val { font-size: 24px; font-weight: 800; font-family: 'Syne', sans-serif; }

.send-campagin-box{
  display: flex; 
  gap: 20px;
}

.send-campagin-left-box{
    width: 40%;
}

.send-campagin-right-box{
    width: 60%;
}

@media(max-width:991px){
    .send-campagin-box{
  flex-direction: column;
}

.send-campagin-left-box{
    width: 100%;
}

.send-campagin-right-box{
    width: 100%;
}
}

</style>

<div class="send-campagin-box">
    
    <!-- Campaign Builder -->
    <div class="send-campagin-left-box">
        <div class="stat-card">
            <div class="section-title" style="display:flex; justify-content:space-between; align-items:center;">
                <div><span style="color: var(--blue-01);">🚀</span> Campaign Builder</div>
                <span id="builderLeadCount" class="badge-count">0 Leads</span>
            </div>

            <label class="form-label">Campaign Name</label>
            <input type="text" id="campName" placeholder="e.g. June WhatsApp Blast" value="Campaign {{ date('d M Y') }}">

            <label class="form-label">Lead Type</label>
            <select id="leadTypeFilter" onchange="loadLeads()">
                <option value="all">All Types ({{ $totalLeads }})</option>
                <option value="customer">Customer ({{ $typeStats['customer'] ?? 0 }})</option>
                <option value="retailer">Retailer ({{ $typeStats['retailer'] ?? 0 }})</option>
                <option value="other">Other ({{ $typeStats['other'] ?? 0 }})</option>
            </select>

            <label class="form-label">Category</label>
            <select id="categoryFilter" onchange="loadLeads()">
                <option value="all">All Categories ({{ $totalLeads }})</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }} ({{ $categoryStats[$cat] ?? 0 }})</option>
                @endforeach
            </select>

            <label class="form-label">Send To</label>
            <select id="leadFilter" onchange="loadLeads()">
                <option value="all">All Leads ({{ $totalLeads }})</option>
                <option value="new">New Leads ({{ $leadStats['new'] ?? 0 }})</option>
                <option value="interested">Interested ({{ $leadStats['interested'] ?? 0 }})</option>
                <option value="custom">Custom Selection</option>
            </select>

            <label class="form-label">Send Via</label>
            <div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap:wrap;">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="sendVia" id="chWhatsapp" value="whatsapp" onchange="filterTemplates()" checked>
                    <label for="chWhatsapp" style="font-size: 13px; font-weight: 600; cursor: pointer;">💬 WhatsApp</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="sendVia" id="chSms" value="sms" onchange="filterTemplates()">
                    <label for="chSms" style="font-size: 13px; font-weight: 600; cursor: pointer;">📱 SMS</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="sendVia" id="chEmail" value="email" onchange="filterTemplates()">
                    <label for="chEmail" style="font-size: 13px; font-weight: 600; cursor: pointer;">📧 Email</label>
                </div>
            </div>

            <label class="form-label">Template</label>
            <select id="templateId" onchange="previewTemplate()">
                <option value="">-- Select Template --</option>
                @foreach($templates as $t)
                    <option value="{{ $t->id }}" data-channel="{{ $t->channel }}" data-body="{{ $t->body }}" data-subject="{{ $t->subject }}">
                        [{{ strtoupper($t->channel) }}] {{ $t->name }}
                    </option>
                @endforeach
            </select>

            <!-- Template Preview -->
            <div id="templatePreview" style="display: none; background: var(--gray-01); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid var(--border-01);">
                <div style="font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--muted-01); margin-bottom: 8px;">Preview:</div>
                <div id="previewBody" style="font-size: 12px; white-space: pre-wrap; color: var(--text-01);"></div>
            </div>

            <button class="btn btn-primary" id="sendBtn" onclick="sendCampaign()" style="width: 100%; justify-content:center;">
                🚀 Send Campaign
            </button>
        </div>
    </div>

    <!-- Lead Selection + Results -->
    <div class="send-campagin-right-box">
        
        <div class="stat-card" id="leadsPanel">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div class="section-title" style="margin: 0;">Selected Leads</div>
                <span id="selectedCount" class="badge-count">0 selected</span>
            </div>
            <div id="leadsList" style="color: var(--muted-01); font-size: 12px; text-align: left; padding: 20px; max-height: 400px; overflow-y: auto; border: 1px solid var(--border-01); border-radius: 8px; margin-top: 10px;">
                Filter select karo leads dekhne ke liye
            </div>
        </div>

        <!-- Send Results -->
        <div class="stat-card" id="resultsPanel" style="display: none;">
            <div class="section-title">Campaign Results</div>
            
            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                <div class="result-box result-sent" style="flex: 1;">
                    <div class="result-val" id="resSent">0</div>
                    <div style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Sent</div>
                </div>
                <div class="result-box result-failed" style="flex: 1;">
                    <div class="result-val" id="resFailed">0</div>
                    <div style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Failed</div>
                </div>
                <div class="result-box result-total" style="flex: 1;">
                    <div class="result-val" id="resTotal">0</div>
                    <div style="font-size: 11px; font-weight: 600; text-transform: uppercase;">Total</div>
                </div>
            </div>
            
            <div style="max-height: 300px; overflow-y: auto;">
                <table class="table" id="resDetailsTable">
                    <thead>
                        <tr>
                            <th>Lead</th>
                            <th>Channel</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="resDetailsBody"></tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>

<script>
let allLeadIds = [];
let allTemplateOptions = [];

function updateSelectOptions(id, mapping) {
    const sel = document.getElementById(id);
    for (let i=0; i<sel.options.length; i++) {
        const val = sel.options[i].value;
        if (mapping[val] !== undefined) {
            sel.options[i].text = mapping[val];
        } else if (id === 'categoryFilter' && val !== 'all') {
            // For categories that might not have leads in this combination
            sel.options[i].text = `${val} (0)`;
        }
    }
}

async function loadLeads() {
    const filter = document.getElementById('leadFilter').value;
    const leadtype = document.getElementById('leadTypeFilter').value;
    const category = document.getElementById('categoryFilter').value;

    if (filter === 'custom') {
        document.getElementById('leadsList').innerHTML = '<a href="{{ route('superadmin.leads.index') }}" style="color:var(--blue-01);">Leads page pe jake filter/select karo</a>';
        return;
    }
    
    document.getElementById('leadsList').innerHTML = 'Loading...';
    
    try {
        const r = await fetch(`{{ route('superadmin.leads.api') }}?filter=${filter}&leadtype=${leadtype}&category=${category}`);
        const data = await r.json();
        
        allLeadIds = data.ids || [];
        document.getElementById('selectedCount').textContent = allLeadIds.length + ' selected';
        document.getElementById('builderLeadCount').textContent = allLeadIds.length + ' Leads';

        if (data.stats) {
            const ts = data.stats.type;
            const cs = data.stats.category;
            const ss = data.stats.status;
            
            updateSelectOptions('leadTypeFilter', {
                'all': `All Types (${data.stats.total_type})`,
                'customer': `Customer (${ts.customer || 0})`,
                'retailer': `Retailer (${ts.retailer || 0})`,
                'other': `Other (${ts.other || 0})`
            });

            const catMap = { 'all': `All Categories (${data.stats.total_cat})` };
            for (const cat in cs) catMap[cat] = `${cat} (${cs[cat]})`;
            updateSelectOptions('categoryFilter', catMap);

            updateSelectOptions('leadFilter', {
                'all': `All Leads (${data.stats.total_status})`,
                'new': `New Leads (${ss.new || 0})`,
                'interested': `Interested (${ss.interested || 0})`,
                'custom': `Custom Selection`
            });
        }

        if (data.leads && data.leads.length > 0) {
            let html = '<table class="table"><thead><tr><th>Business / Contact</th><th>Phone</th><th>Email</th></tr></thead><tbody>';
            data.leads.forEach(l => {
                html += `<tr>
                    <td><strong>${l.business_name || l.contact_name || '-'}</strong></td>
                    <td>${l.phone || '-'}</td>
                    <td>${l.email || '-'}</td>
                </tr>`;
            });
            html += '</tbody></table>';
            document.getElementById('leadsList').innerHTML = html;
        } else {
            document.getElementById('leadsList').innerHTML = 'Is filter mein koi lead nahi';
        }
    } catch(e) {
        document.getElementById('leadsList').innerHTML = 'Error loading leads: ' + e.message;
    }
}

function previewTemplate() {
    const sel = document.getElementById('templateId');
    const opt = sel.options[sel.selectedIndex];
    if (!opt.value) { 
        document.getElementById('templatePreview').style.display = 'none'; 
        return; 
    }
    document.getElementById('previewBody').textContent = opt.dataset.body;
    document.getElementById('templatePreview').style.display = 'block';
    
    // Auto-check the respective channel if none selected
    const ch = opt.dataset.channel;
    const anyChecked = ['chWhatsapp','chSms','chEmail'].some(id => document.getElementById(id).checked);
    if (!anyChecked) {
        if (ch === 'whatsapp') document.getElementById('chWhatsapp').checked = true;
        if (ch === 'sms') document.getElementById('chSms').checked = true;
        if (ch === 'email') document.getElementById('chEmail').checked = true;
    }
}

function filterTemplates() {
    const selectedChannels = ['chWhatsapp','chSms','chEmail']
        .filter(id => document.getElementById(id).checked)
        .map(id => document.getElementById(id).value);
        
    const sel = document.getElementById('templateId');
    const currentValue = sel.value;
    
    // Clear and rebuild options to prevent UI fluctuating
    sel.innerHTML = '<option value="">-- Select Template --</option>';
    let isValueValid = false;
    
    window.allTemplateOptions.forEach(opt => {
        if (selectedChannels.length === 0 || selectedChannels.includes(opt.dataset.channel)) {
            sel.appendChild(opt.cloneNode(true));
            if (opt.value === currentValue) {
                isValueValid = true;
            }
        }
    });
    
    if (isValueValid) {
        sel.value = currentValue;
    } else {
        sel.value = "";
        previewTemplate();
    }
}

async function sendCampaign() {
    const templateId = document.getElementById('templateId').value;
    const channels = ['chWhatsapp','chSms','chEmail']
        .filter(id => document.getElementById(id).checked)
        .map(id => document.getElementById(id).value);
    const campName = document.getElementById('campName').value;

    if (!allLeadIds.length) return alert('Pehle leads select karo');
    if (!templateId) return alert('Template select karo');
    if (!channels.length) return alert('Kam se kam ek channel select karo');
    if (!confirm(`${allLeadIds.length} leads ko ${channels.join(' + ')} pe bhejein?`)) return;

    const btn = document.getElementById('sendBtn');
    btn.disabled = true; 
    btn.textContent = '⏳ Sending...';

    const fd = new FormData();
    fd.append('_token', '{{ csrf_token() }}');
    fd.append('lead_ids', JSON.stringify(allLeadIds));
    fd.append('template_id', templateId);
    fd.append('channels', JSON.stringify(channels));
    fd.append('campaign_name', campName);

    try {
        const r = await fetch('{{ route("superadmin.leads.send.process") }}', {method:'POST', body:fd});
        const data = await r.json();

        if (data.error) { 
            alert(data.error); 
        } else {
            document.getElementById('resSent').textContent = data.sent;
            document.getElementById('resFailed').textContent = data.failed;
            document.getElementById('resTotal').textContent = data.sent + data.failed;
            document.getElementById('resultsPanel').style.display = 'block';

            if (data.results) {
                let html = '';
                data.results.forEach(r => {
                    const badgeCol = r.status === 'sent' ? 'var(--green-03)' : 'var(--red-03)';
                    const badgeBg = r.status === 'sent' ? 'var(--green-02)' : 'var(--red-02)';
                    html += `<tr>
                        <td><strong>${r.lead}</strong></td>
                        <td style="text-transform:uppercase; font-size:10px;">${r.channel}</td>
                        <td>
                            <span style="background:${badgeBg}; color:${badgeCol}; padding:2px 6px; border-radius:4px; font-size:10px; font-weight:700; text-transform:uppercase;">${r.status}</span>
                            ${r.error ? `<div style="font-size:10px; color:var(--muted-01); margin-top:4px;">${r.error}</div>` : ''}
                        </td>
                    </tr>`;
                });
                document.getElementById('resDetailsBody').innerHTML = html;
            }
        }
    } catch(e) {
        alert('Error sending campaign: ' + e.message);
    } finally {
        btn.disabled = false; 
        btn.textContent = '🚀 Send Campaign';
    }
}

// Initial load
loadLeads();

// Cache original template options for stable filtering
window.allTemplateOptions = Array.from(document.getElementById('templateId').querySelectorAll('option:not([value=""])')).map(opt => opt.cloneNode(true));
</script>
@endsection
