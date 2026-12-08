@extends('layouts.super_admin')
@section('title', 'Lead Settings')
@section('page-title', 'Lead Settings')
@section('page-sub', 'Configuration')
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
    height: 100%;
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
input, select {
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
input:focus, select:focus {
    border-color: var(--yellow-01);
    background: var(--white);
    box-shadow: 0 0 0 3px rgba(245,196,0,.1);
}
/* .btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 10px 20px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: opacity 0.15s;
} */
/* .btn-primary {
    background: var(--yellow);
    color: var(--black);
} */
.btn:hover {
    opacity: 0.85;
}
.section-title {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.alert-success {
    background: var(--green-02);
    color: var(--green-03);
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #b8ebd2;
}

.whatsapp-api-box{
    width: 100%;
    display: flex;
    gap: 20px;
    margin: 10px;
}
.whatsapp-api-left-box{
    width: 50%;
}

.whatsapp-api-right-box{
    width: 50%;
}

.open-router-ai-box{
   width: 100%;
      margin: 10px;
}


.open-router-info-box{
   display: grid;
   grid-template-columns: repeat(3, 1fr);
   gap: 10px;
}

.email-smtp-box{
    width: 100%;
    margin: 10px;
}

.email-smtp-info-box{
   display: grid;
   grid-template-columns: repeat(4, 1fr);
   gap: 10px;
}

@media(max-width:1199px){
    .email-smtp-info-box{
    grid-template-columns: repeat(3, 1fr);
    }
}

@media(max-width:991px){
    .open-router-info-box{
        grid-template-columns: repeat(2, 1fr);
    }
    .email-smtp-info-box{
       grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:575px){
    .whatsapp-api-box {
   flex-direction: column;
    }

    .whatsapp-api-left-box{
        width: 100%;
    }

    .whatsapp-api-right-box{
        width: 100%;
    }
    .open-router-info-box{
        grid-template-columns: repeat(1, 1fr);
    }
      .email-smtp-info-box{
       grid-template-columns: repeat(1, 1fr);
    }
}
</style>

@if(session('success'))
    <div class="alert-success">
        ✅ {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('superadmin.leads.settings.store') }}">
    @csrf
    <div class="row" style="display: flex; flex-wrap: wrap; margin: -10px;">
        
        <!-- OpenRouter AI -->
        <div class="open-router-ai-box">
            <div class="stat-card">
                <div class="section-title">🤖 OpenRouter AI (Lead Scraping)</div>
                <div class="open-router-info-box">
                    <div class="api-input-field">
                        <label class="form-label">API Key <a href="https://openrouter.ai/keys" target="_blank" style="color: var(--blue-01); text-decoration: none; font-size: 11px;">↗ Get Key</a></label>
                        <input type="password" name="openrouter_api_key" value="{{ $settings->openrouter_api_key ?? '' }}" placeholder="sk-or-v1-...">
                    </div>
                    <div class="api-input-field">
                        <label class="form-label">Model (Free ones recommended)</label>
                        <input type="text" name="openrouter_model" value="{{ $settings->openrouter_model ?? 'mistralai/mistral-7b-instruct:free' }}" placeholder="e.g. mistralai/mistral-7b-instruct:free">
                    </div>
                    <div class="api-input-field">
                        <label class="form-label">Leads per Scrape</label>
                        <input type="number" name="leads_per_scrape" value="{{ $settings->leads_per_scrape ?? 20 }}" min="5" max="50">
                    </div>
                </div>
            </div>
        </div>

        <!-- WhatsApp API -->
        <div class="whatsapp-api-box">
            <div class="whatsapp-api-left-box">
                <div class="stat-card">
                    <div class="section-title"><span style="color: var(--green-01);">💬</span> WhatsApp API Configuration</div>
                    <label class="form-label">API Type</label>
                    <select name="wa_api_type" id="wa_api_type" onchange="toggleWaFields(this.value)">
                        <option value="meta" {{ ($settings->wa_api_type ?? 'meta') === 'meta' ? 'selected' : '' }}>Meta Cloud API (Official)</option>
                        <option value="3rd_party" {{ ($settings->wa_api_type ?? '') === '3rd_party' ? 'selected' : '' }}>3rd Party Unofficial API</option>
                    </select>

                    <div id="wa_meta_fields" style="display: {{ ($settings->wa_api_type ?? 'meta') === '3rd_party' ? 'none' : 'block' }};">
                        <a href="https://developers.facebook.com/docs/whatsapp/cloud-api" target="_blank" style="color: var(--green-01); text-decoration: none; font-size: 12px; margin-bottom: 10px; display: inline-block;">↗ Setup Guide</a>
                        <label class="form-label">Phone Number ID</label>
                        <input type="text" name="wa_phone_number_id" value="{{ $settings->wa_phone_number_id ?? '' }}" placeholder="From Meta Developer Console">
                        
                        <label class="form-label">Access Token</label>
                        <input type="password" name="wa_access_token" value="{{ $settings->wa_access_token ?? '' }}" placeholder="Temporary or permanent token">
                    </div>

                    <div id="wa_3rd_party_fields" style="display: {{ ($settings->wa_api_type ?? 'meta') === 'meta' ? 'none' : 'block' }};">
                        <label class="form-label">API Endpoint URL</label>
                        <input type="text" name="wa_api_url" value="{{ $settings->wa_api_url ?? '' }}" placeholder="e.g. https://api.yourprovider.com/send">
                        
                        <label class="form-label">API Key / Token</label>
                        <input type="password" name="wa_api_key" value="{{ $settings->wa_api_key ?? '' }}" placeholder="Your 3rd party API key">
                    </div>
                </div>
            </div>
            <div class="whatsapp-api-right-box">
                <div class="stat-card">
                    <div class="section-title"><span style="color: var(--orange-01);">📱</span> SMS (Twilio)</div>
                    <a href="https://console.twilio.com" target="_blank" style="color: var(--orange-01); text-decoration: none; font-size: 12px; margin-bottom: 10px; display: inline-block;">↗ Twilio Console</a>
                    
                    <label class="form-label">Account SID</label>
                    <input type="text" name="twilio_sid" value="{{ $settings->twilio_sid ?? '' }}" placeholder="ACxxxxxxxxxxxxxxx">
                    
                    <label class="form-label">Auth Token</label>
                    <input type="password" name="twilio_token" value="{{ $settings->twilio_token ?? '' }}" placeholder="Auth Token">
                    
                    <label class="form-label">From Number</label>
                    <input type="text" name="twilio_from" value="{{ $settings->twilio_from ?? '' }}" placeholder="+1415XXXXXXX">
                </div>
            </div>
        </div>

        <!-- Email SMTP -->
        <div class="email-smtp-box">
            <div class="stat-card">
                <div class="section-title">📧 Email (SMTP)</div>
                <div class="email-smtp-info-box">
                    <div>
                        <label class="form-label">SMTP Host</label>
                        <input type="text" name="smtp_host" value="{{ $settings->smtp_host ?? '' }}" placeholder="smtp.gmail.com">
                    </div>
                    <div>
                        <label class="form-label">Port</label>
                        <input type="number" name="smtp_port" value="{{ $settings->smtp_port ?? 587 }}">
                    </div>
                    <div>
                        <label class="form-label">Username</label>
                        <input type="text" name="smtp_user" value="{{ $settings->smtp_user ?? '' }}" placeholder="you@gmail.com">
                    </div>
                    <div>
                        <label class="form-label">Password / App Password</label>
                        <input type="password" name="smtp_pass" value="{{ $settings->smtp_pass ?? '' }}">
                    </div>
                    
                    <div>
                        <label class="form-label">From Name</label>
                        <input type="text" name="smtp_from_name" value="{{ $settings->smtp_from_name ?? '' }}" placeholder="Your Business">
                    </div>
                    <div>
                        <label class="form-label">From Email</label>
                        <input type="email" name="smtp_from_email" value="{{ $settings->smtp_from_email ?? '' }}" placeholder="noreply@yourdomain.com">
                    </div>
                    <div>
                        <label class="form-label">Encryption</label>
                        <select name="smtp_encryption">
                            <option value="tls" {{ ($settings->smtp_encryption ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ ($settings->smtp_encryption ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value="none" {{ ($settings->smtp_encryption ?? '') === 'none' ? 'selected' : '' }}>None</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="col-12" style="width: 100%; padding: 10px;">
            <button type="submit" class="btn btn-primary">
                💾 Save All Settings
            </button>
        </div>

    </div>
</form>

<script>
function toggleWaFields(type) {
    if (type === 'meta') {
        document.getElementById('wa_meta_fields').style.display = 'block';
        document.getElementById('wa_3rd_party_fields').style.display = 'none';
    } else {
        document.getElementById('wa_meta_fields').style.display = 'none';
        document.getElementById('wa_3rd_party_fields').style.display = 'block';
    }
}
</script>
@endsection
