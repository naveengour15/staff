 <div class="sb-logo"><div class="sb-logo-name">CHALO ONLINE</div><div class="sb-logo-sub">Service Ticket Tracker</div></div>
    
    <div class="sb-sect">Product Management</div>
    <a class="sb-item" data-nav="a-dashboard" href="{{ route('service-center.admin.dashboard') }}"><span class="sb-icon">📊</span> Dashboard</a>
    <a class="sb-item" data-nav="a-categories" href="{{ route('service-center.admin.categories') }}"><span class="sb-icon">🗂️</span> Categories</a>
    <a class="sb-item" data-nav="a-catalog" href="{{ route('service-center.admin.product-catalog') }}"><span class="sb-icon">🧩</span> Product Catalog</a>
    {{-- <a class="sb-item" data-nav="a-bulkgen" href="{{ route('service-center.admin.serialno-generate') }}"><span class="sb-icon">🏷️</span> Bulk Serial &amp; QR</a> --}}
    <a class="sb-item" data-nav="a-products" href="{{ route('service-center.admin.serialno-records') }}"><span class="sb-icon">📦</span> Serial Records</a>

    
    <div class="sb-sect">Network</div>
    <a class="sb-item" data-nav="a-centers" href="{{ route('service-center.admin.service-center') }}"><span class="sb-icon">🏢</span> Service Centers</a>
    <a class="sb-item" data-nav="a-engineers" href="{{ route('service-center.admin.engineers') }}"><span class="sb-icon">🧑‍🔧</span> Engineers</a>
    
    <div class="sb-sect">Tickets</div>
    
    <a class="sb-item" data-nav="a-tickets" href="{{ route('service-center.admin.tickets') }}"><span class="sb-icon">🎫</span> All Tickets</a>
    <a class="sb-item" data-nav="a-approvals" href="{{ route('service-center.admin.part-approvals') }}"><span class="sb-icon">🛡️</span> Part Approvals <span class="sb-badge" id="approval-count">0</span></a>


    <div class="sb-bottom">
    {{-- <div class="sb-user"><strong>${currentUser.name}</strong>${roleLabel(currentUser.role)}</div> --}}
    {{-- <div class="sb-logout" onclick="logout()">↩ Logout</div> --}}
   <form method="POST" action="{{ route('logout') }}" style="margin:0;">
    @csrf
    <button type="submit"
            class="sb-logout"
            style="all:unset;display:block;width:100%;cursor:pointer;color:#fff;">
        ↩ Logout
    </button>
</form>
  </div>