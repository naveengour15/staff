@include('superadmin.fsr.layouts.header')

<style>
       .fsr-right-box{
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

        #app{
        display: flex;
        min-height: 100vh;
        width: 100%;
    }

   @media(max-width:575px){
     .topbar {
        padding: 0px 16px;
        gap: 10px;
    }
   }

</style>
<!-- APP -->
<div id="app" class="show">
   <div class="sidebar-overlay" onclick="closeSidebar()"></div>
   @include('superadmin.fsr.layouts.sidebar')

    <div class="fsr-right-box">
 
         @yield('content')

   </div>
</div>
@include('superadmin.fsr.layouts.footer')
