<aside class="sidebar">
  <div class="sb-logo">
    <div class="sb-logo-name">CHALO ONLINE</div>
    <div class="sb-logo-sub">Admin Panel</div>
  </div>

  <div class="sb-sect">Overview</div>
  <a class="sb-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('service-center.admin.dashboard') }}">📊 Dashboard</a>

  <div class="sb-sect">Network</div>
  <a class="sb-item {{ request()->routeIs('admin.service-centers.*') ? 'active' : '' }}" href="{{ route('service-center.admin.categories') }}">🏢 Service Centers</a>
  <a class="sb-item {{ request()->routeIs('admin.engineers.*') ? 'active' : '' }}" href="{{ route('service-center.admin.engineers') }}">🧑‍🔧 Engineers</a>

  <div class="sb-sect">Product Management</div>
  <a class="sb-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('service-center.admin.categories') }}">🗂️ Categories</a>
  <a class="sb-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('service-center.admin.product-catalog') }}">🧩 Product Catalog</a>
  <a class="sb-item {{ request()->routeIs('admin.serials.*') ? 'active' : '' }}" href="{{ route('service-center.admin.serialno-records') }}">📦 Serial Records</a>

  <div class="sb-bottom">
    {{-- <div class="sb-user"><strong>{{ auth('admin')->user()->name }}</strong>Administrator</div> --}}
    <form method="POST" action="{{ route('service-center.admin.logout') }}">
      @csrf
      <button class="sb-logout" type="submit">↩ Logout</button>
    </form>
  </div>
</aside>
