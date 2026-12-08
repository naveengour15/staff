@extends('layouts.super_admin')
@section('title', 'Lead Templates')
@section('page-title', 'Lead Templates')
@section('page-sub', 'Message Templates')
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
} */
/* .btn-primary { background: var(--yellow); color: var(--black); } */
.btn-outline { background: transparent; color: var(--text-01); border: 1.5px solid var(--border-01); }
/* .btn-sm { padding: 5px 10px; font-size: 11.5px; } */
.btn-outline-primary { border: 1.5px solid var(--blue-01); color: var(--blue-01); background: transparent; }
.btn-outline-danger { border: 1.5px solid var(--red-01); color: var(--red-01); background: transparent; }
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
.alert-info-box {
    background: var(--blue-02);
    border: 1px solid #c0d4ff;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 12.5px;
    color: var(--blue-01);
    margin-bottom: 15px;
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
.template-item {
    border: 1px solid var(--border-01);
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}
.template-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    margin-left: 8px;
}
.bg-whatsapp { background: var(--green-02); color: var(--green-03); }
.bg-sms { background: var(--orange-02); color: var(--orange-01); }
.bg-email { background: var(--blue-02); color: var(--blue-01); }
.form-text {
    font-size: 11px;
    color: var(--muted-01);
    margin-top: -10px;
    margin-bottom: 15px;
    display: block;
}

.lead-template-table-box{
    display: flex;
    gap: 20px;
}

.lead-template-left-box{
   width: 33%;
}

.lead-template-right-box{
   width: 66%;
}

@media(max-width:1199px){
    
    .lead-template-left-box{
    width: 45%;
    }

    .lead-template-right-box{
    width: 55%;
    }
}

@media(max-width:991px){
    .lead-template-table-box {
   flex-direction: column;
}
   .lead-template-left-box{
    width: 100%;
    }

    .lead-template-right-box{
    width: 100%;
    }
}


</style>

@if(session('success'))
    <div class="alert-success">
        ✅ {{ session('success') }}
    </div>
@endif

<div class="lead-template-table-box">
    <!-- Form -->
    <div class="lead-template-left-box">
        <div class="stat-card">
            <div class="section-title ">
                <span style="color: var(--blue-01);">📄</span>
                {{ $editTemplate ? 'Edit Template' : 'New Template' }}
            </div>

            <form method="POST" action="{{ route('superadmin.leads.templates.store') }}">
                @csrf
                <input type="hidden" name="tid" value="{{ $editTemplate->id ?? '' }}">

                <label class="form-label">Template Name</label>
                <input type="text" name="name" placeholder="e.g. WhatsApp Intro" value="{{ $editTemplate->name ?? '' }}" required>

                <label class="form-label">Channel</label>
                <select name="channel" id="channelSelect" onchange="toggleSubject()">
                    @foreach(['whatsapp', 'sms', 'email'] as $ch)
                        <option value="{{ $ch }}" {{ ($editTemplate->channel ?? 'whatsapp') === $ch ? 'selected' : '' }}>
                            {{ strtoupper($ch) }}
                        </option>
                    @endforeach
                </select>

                <!-- WhatsApp Meta Fields -->
                <div id="waMetaFields" style="display: {{ ($editTemplate->channel ?? 'whatsapp') === 'whatsapp' ? 'block' : 'none' }};">
                    <div class="alert-info-box">
                        ℹ️ <strong>Meta API use kar rahe ho?</strong> Neeche approved template name daalo.<br>
                        3rd Party API ke liye sirf Body fill karo.
                    </div>
                    
                    <div style="display: flex; gap: 10px; flex-wrap:wrap;">
                        <div style="flex: 1;">
                            <label class="form-label">Meta Template Name</label>
                            <input type="text" name="wa_template_name" value="{{ $editTemplate->wa_template_name ?? '' }}" placeholder="e.g. lead_intro">
                            <span class="form-text">Approved template ka exact name</span>
                        </div>
                        <div style="width: 70px;">
                            <label class="form-label">Language</label>
                            <input type="text" name="wa_language" value="{{ $editTemplate->wa_language ?? 'en' }}" placeholder="en">
                        </div>
                    </div>
                </div>

                <!-- Subject (Email) -->
                <div id="subjectRow" style="display: {{ ($editTemplate->channel ?? '') === 'email' ? 'block' : 'none' }};">
                    <label class="form-label">Subject (Email only)</label>
                    <input type="text" name="subject" value="{{ $editTemplate->subject ?? '' }}">
                </div>

                <label class="form-label">Message Body</label>
                <textarea name="body" rows="6" placeholder="Hi {name}, aapka business {business_name}..." required>{{ $editTemplate->body ?? '' }}</textarea>
                <span class="form-text">
                    <strong>3rd Party API:</strong> Yahi body bhejega.<br>
                    <strong>Meta API:</strong> Variables: <code>{name}</code> <code>{business_name}</code> <code>{phone}</code> <code>{city}</code>
                </span>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content:center;">
                        💾 {{ $editTemplate ? 'Update' : 'Save Template' }}
                    </button>
                    @if($editTemplate)
                        <a href="{{ route('superadmin.leads.templates') }}" class="btn btn-outline">Cancel</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Templates List -->
    <div class="lead-template-right-box">
        <div class="stat-card">
            <div class="section-title">All Templates</div>
            
            @forelse($templates as $t)
                @php
                    $bgClass = match($t->channel) {
                        'whatsapp' => 'bg-whatsapp',
                        'sms' => 'bg-sms',
                        'email' => 'bg-email',
                        default => 'bg-sms'
                    };
                    $icon = match($t->channel) {
                        'whatsapp' => '💬',
                        'sms' => '📱',
                        'email' => '📧',
                        default => '📄'
                    };
                @endphp
                <div class="template-item">
                    <div style="flex: 1;">
                        <div style="margin-bottom: 5px;">
                            <span style="font-size: 14px;">{{ $icon }}</span>
                            <span style="font-weight: 600; font-size: 14px; margin-left: 5px;">{{ $t->name }}</span>
                            <span class="template-badge {{ $bgClass }}">{{ $t->channel }}</span>
                            
                            @if($t->channel === 'whatsapp' && !empty($t->wa_template_name))
                                <span class="template-badge" style="background: var(--gray-02); color: var(--muted-01);"><> {{ $t->wa_template_name }}</span>
                            @endif
                        </div>
                        <div style="font-size: 12px; color: var(--muted-01); max-width: 500px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ Str::limit($t->body, 120) }}
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 5px; margin-left: 15px;">
                        <a href="{{ route('superadmin.leads.templates', ['edit' => $t->id]) }}" class="btn btn-sm btn-outline-primary">✏️</a>
                        <form method="POST" action="{{ route('superadmin.leads.templates.destroy', $t->id) }}" onsubmit="return confirm('Delete karna chahte ho?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">🗑</button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="text-align: center; color: var(--muted-01); padding: 40px;">
                    <div style="font-size: 30px; opacity: 0.3; margin-bottom: 10px;">📄</div>
                    Koi template nahi — left form se banao
                </div>
            @endforelse
            
        </div>
    </div>

</div>

<script>
function toggleSubject() {
    const ch = document.getElementById('channelSelect').value;
    document.getElementById('subjectRow').style.display = ch === 'email' ? 'block' : 'none';
    document.getElementById('waMetaFields').style.display = ch === 'whatsapp' ? 'block' : 'none';
}
</script>
@endsection
