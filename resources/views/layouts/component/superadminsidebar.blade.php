<style>
    .custom-dropdwon-toggle {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .custom-dropdwon-menu {
        display: none;
        /* padding:10px 0 10px 45px; */
    }

    .custom-dropdwon-menu.show {
        display: block;
    }


    .arrow {
        transition: .3s;
    }

    .arrow.rotate {
        transform: rotate(180deg);
    }

    .submenu-item {
        display: block;
        padding: 7px 15px;
        margin: 5px 10px;
        color: rgba(255, 255, 255, 0.55);
        font-size: 13px;
        text-decoration: none;
        border-radius: 8px;
        transition: all .3s ease;
    }

    .submenu-item:hover {
        background: #facc15;
        color: #000;
    }

    .submenu-item.active {
        background: #facc15;
        color: #000 !important;
        font-weight: 400;
        border-radius: 12px;
    }
</style>

<div class="nav-section">Core</div>
{{-- <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
     <span>📊</span>  Dashboard
 </a> --}}

@php
    $isSuperAdmin = $user->isSuperAdmin();
@endphp
@if ($isSuperAdmin)
    <a href="{{ route('superadmin.dashboard') }}"
        class="nav-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
        <span>📊</span> SuperAdmin Dashboard
    </a>

    <a href="{{ route('superadmin.web-inquries.index') }}"
        class="nav-item {{ request()->routeIs('superadmin.web-inquries') ? 'active' : '' }}">
        <span>📊</span> Web Inquries
    </a>

    <a href="{{ route('superadmin.tenant.index') }}"
        class="nav-item {{ request()->routeIs('superadmin.tenant.index') ? 'active' : '' }}">
        <span>🏢</span> Tenant
    </a>

    <a href="{{ route('superadmin.whatsapp-template-settings.index') }}"
        class="nav-item {{ request()->routeIs('superadmin.whatsapp-template-settings.index') ? 'active' : '' }}">
            <span>🏢</span> Whatsaap Template Setting 
    </a>

    {{-- <a href="{{ route('superadmin.marketing-template.index') }}"
     class="nav-item {{ request()->routeIs('superadmin.marketing-template.*') ? 'active' : '' }}">
    <span>🏢</span> Marketing Template
    </a> --}}

    <a href="{{ route('superadmin.tickets.index') }}"
        class="nav-item {{ request()->routeIs('superadmin.tickets.index') ? 'active' : '' }}">
        <span>🏢</span> Tickets
    </a>
{{-- 
    <a href="{{ route('superadmin.whatsapp-template-settings.index') }}"
        class="nav-item {{ request()->routeIs('superadmin.whatsapp-template-settings.index') ? 'active' : '' }}">
        <span>🏢</span> Whatsaap Template Setting
    </a> --}}

    <a href="{{ route('superadmin.plan.index') }}"
        class="nav-item {{ request()->routeIs('superadmin.plan.index') ? 'active' : '' }}">
        <span>🏢</span> Plan
    </a>



    <div class="nav-item custom-dropdwon-toggle">
        <span style="display: inline-flex; align-items:center; gap:10px;"><i class="fas fa-wallet me-2"></i>
            Report</span>
        <i class="fas fa-chevron-down arrow"></i>
    </div>

    <div class="dropdwon-submenu custom-dropdwon-menu">
        <a href="{{ route('superadmin.report.store') }}"
            class="submenu-item {{ request()->routeIs('superadmin.report.store') ? 'active' : '' }}">
            Store
        </a>

        <a href="{{ route('superadmin.report.revenue') }}"
            class="submenu-item {{ request()->routeIs('superadmin.report.revenue') ? 'active' : '' }}">
            Revenue
        </a>

        <a href="{{ route('superadmin.report.transaction') }}"
            class="submenu-item {{ request()->routeIs('superadmin.report.transaction') ? 'active' : '' }}">
            Transaction
        </a>

        <a href="{{ route('superadmin.report.activation') }}"
            class="submenu-item {{ request()->routeIs('superadmin.report.activation') ? 'active' : '' }}">
            Activation
        </a>

        <a href="{{ route('superadmin.report.usages') }}"
            class="submenu-item {{ request()->routeIs('superadmin.report.usages') ? 'active' : '' }}">
            Usages
        </a>
    </div>

    <a href="{{ route('superadmin.leads.scraper') }}"
        class="nav-item {{ request()->routeIs('superadmin.leads.scraper') ? 'active' : '' }}">
        <span>🤖</span> Lead Scraper
    </a>

    <a href="{{ route('superadmin.leads.index') }}"
        class="nav-item {{ request()->routeIs('superadmin.leads.index') ? 'active' : '' }}">
        <span>📋</span> Leads
    </a>



    <a href="{{ route('superadmin.leads.templates') }}"
        class="nav-item {{ request()->routeIs('superadmin.leads.templates') ? 'active' : '' }}">
        <span>📄</span> Lead Templates
    </a>

    <a href="{{ route('superadmin.leads.send') }}"
        class="nav-item {{ request()->routeIs('superadmin.leads.send') ? 'active' : '' }}">
        <span>🚀</span> Send Campaign
    </a>

    <a href="{{ route('superadmin.leads.campaigns') }}"
        class="nav-item {{ request()->routeIs('superadmin.leads.campaigns') || request()->routeIs('superadmin.leads.campaign.detail') ? 'active' : '' }}">
        <span>📊</span> Campaigns
    </a>

    <a href="{{ route('superadmin.leads.settings') }}"
        class="nav-item {{ request()->routeIs('superadmin.leads.settings') ? 'active' : '' }}">
        <span>⚙️</span> Lead Settings
    </a>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const toggle = document.querySelector('.custom-dropdwon-toggle');
        const menu = document.querySelector('.custom-dropdwon-menu');
        const arrow = document.querySelector('.arrow');

        if (document.querySelector('.submenu-item.active')) {
            menu.classList.add('show');
            arrow.classList.add('rotate');
        }

        toggle.addEventListener('click', function() {
            menu.classList.toggle('show');
            arrow.classList.toggle('rotate');
        });

    });
</script>
