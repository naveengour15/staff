<!-- SIDEBAR -->
<div id="sidebar">
     <div class="sidebar-mobile-header">
        <button class="sidebar-close" onclick="closeSidebar()">&times;</button>
    </div>
  <div class="sb-header">
    <div class="sb-brand">FSR Score</div>
    <div class="sb-sub">EMI Recovery</div>
    <div class="sb-user">
      <div class="sb-avatar">SD</div>
      <div>
        <div class="sb-uname">Sandesh Dua</div>
        <div class="sb-urole">Super admin</div>
      </div>
    </div>
  </div>
  <div class="sb-nav">
    <div class="sb-section">Recovery</div>
<!-- Dashboard -->
    <a class="sbi  {{ request()->routeIs('superadmin.fsr.dashboard') ? 'on' : '' }}" id="sbi-dashboard" href="{{ route('superadmin.fsr.dashboard') }}">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <!-- client -->
    {{-- <a class="sbi {{ request()->routeIs('superadmin.fsr.clients.*') ? 'on' : '' }}" id="sbi-clients" href="{{ route('superadmin.fsr.clients.index') }}">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0-3-3.87"/></svg>
      Clients
      <span class="badge" id="sb-overdue-badge">0</span>
    </a> --}}
 
    
   <a class="sbi {{ request()->routeIs('superadmin.fsr.clients.master-distributor') ? 'on' : '' }}" 
      href="{{ route('superadmin.fsr.clients.master-distributor') }}">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="9" cy="7" r="4"/>
            <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            <path d="M21 21v-2a4 4 0 0 0-3-3.87"/>
        </svg>
        Master Distributor
    </a>

    <a class="sbi {{ request()->routeIs('superadmin.fsr.clients.national-distributor') ? 'on' : '' }}"
      href="{{ route('superadmin.fsr.clients.national-distributor') }}">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="9" cy="7" r="4"/>
            <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            <path d="M21 21v-2a4 4 0 0 0-3-3.87"/>
        </svg>
        National Distributor
    </a>

    <a class="sbi {{ request()->routeIs('superadmin.fsr.clients.super-distributor') ? 'on' : '' }}"
      href="{{ route('superadmin.fsr.clients.super-distributor') }}">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="9" cy="7" r="4"/>
            <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            <path d="M21 21v-2a4 4 0 0 0-3-3.87"/>
        </svg>
        Super Distributor
    </a>

    <a class="sbi {{ request()->routeIs('superadmin.fsr.clients.distributor') ? 'on' : '' }}"
      href="{{ route('superadmin.fsr.clients.distributor') }}">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="9" cy="7" r="4"/>
            <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            <path d="M21 21v-2a4 4 0 0 0-3-3.87"/>
        </svg>
        Distributor
    </a>

    <a class="sbi {{ request()->routeIs('superadmin.fsr.clients.fos') ? 'on' : '' }}"
      href="{{ route('superadmin.fsr.clients.fos') }}">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="9" cy="7" r="4"/>
            <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            <path d="M21 21v-2a4 4 0 0 0-3-3.87"/>
        </svg>
        FOS
    </a>

    <a class="sbi {{ request()->routeIs('superadmin.fsr.clients.retailer') ? 'on' : '' }}"
      href="{{ route('superadmin.fsr.clients.retailer') }}">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="9" cy="7" r="4"/>
            <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            <path d="M21 21v-2a4 4 0 0 0-3-3.87"/>
        </svg>
        Retailer
    </a>

    <a class="sbi {{ request()->routeIs('superadmin.fsr.clients.mini-retailer') ? 'on' : '' }}"
      href="{{ route('superadmin.fsr.clients.mini-retailer') }}">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="9" cy="7" r="4"/>
            <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            <path d="M21 21v-2a4 4 0 0 0-3-3.87"/>
        </svg>
        Mini Retailer
    </a>


    <!-- Customers -->
    <a class="sbi {{ request()->routeIs('superadmin.fsr.customers') ? 'on' : '' }}" id="sbi-customers" href="{{ route('superadmin.fsr.customers') }}">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0-3-3.87"/></svg>
      Customers
      <span class="badge" id="sb-overdue-badge">12</span>
    </a>

    <!-- Device Detail -->
    {{-- <a class="sbi {{ request()->routeIs('superadmin.fsr.device.*') ? 'on' : '' }}" id="sbi-device" href="">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18" stroke-linecap="round" stroke-width="2.5"/></svg>
      Device Detail
    </a> --}}

    <!-- WhatsApp -->
    {{-- <a class="sbi {{ request()->routeIs('superadmin.fsr.whatsapp') ? 'on' : '' }}" id="sbi-whatsapp" href="{{ route('superadmin.fsr.whatsapp') }}">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
      WhatsApp
      <span class="badge green" id="sb-wa-badge">4</span>
    </a> --}}
    <!-- Reports -->
    <div class="sb-section">Reports</div>
    <!-- Recovery Log -->
    {{-- <a class="sbi  {{ request()->routeIs('superadmin.fsr.recoverylog') ? 'on' : '' }} " id="sbi-log" href="{{ route('superadmin.fsr.recoverylog') }}">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      Recovery Log
    </a> --}}
     <!--  Send Log -->
     <a class="sbi  {{ request()->routeIs('superadmin.fsr.sendlog') ? 'on' : '' }}" id="sbi-log" href="{{ route('superadmin.fsr.sendlog') }}">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      Send Notification history
    </a>

    <!--  Send Log -->
     <a class="sbi  {{ request()->routeIs('superadmin.fsr.sendReport') ? 'on' : '' }}" id="sbi-log" href="{{ route('superadmin.fsr.sendReport') }}">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      Send Report
    </a>
  </div>
  <div class="sb-footer">
    <button class="sb-logout" onclick="doLogout()">
      <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Sign Out
    </button>
  </div>
</div>
