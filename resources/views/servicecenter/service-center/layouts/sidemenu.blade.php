 <div class="sb-logo">
     <div class="sb-logo-name">CHALO ONLINE</div>
     <div class="sb-logo-sub">Service Ticket Tracker</div>
 </div>

 <a class="sb-item" data-nav="a-dashboard" href="{{ route('service-center.sc.dashboard') }}"><span class="sb-icon">📊</span>
     Dashboard</a>


 <a class="sb-item" data-nav="a-tickets" href="{{ route('service-center.sc.tickets') }}"><span class="sb-icon">🎫</span> My
     Tickets</a>
 <a class="sb-item" data-nav="a-engineers" href="{{ route('service-center.sc.engineers') }}"><span class="sb-icon">🧑‍🔧</span>My Engineers</a>
    

 <div class="sb-bottom">
     <form method="POST" action="{{ route('service-center.logout') }}" style="margin:0;">
         @csrf
         <button type="submit" class="sb-logout" style="all:unset;display:block;width:100%;cursor:pointer;color:#fff;">
             ↩ Logout
         </button>
     </form>
 </div>
