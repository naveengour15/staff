@php
    $currentRouteName = request()->route()->getName() ?? '';
    $isBankDetails = str_contains($currentRouteName, 'bank-details');
    $isEmployees = (!$isBankDetails && str_contains($currentRouteName, 'employees'));
@endphp

{{-- Tabs Wrapper with Bottom Gap --}}
<div style="margin-bottom: 20px; display: flex; gap: 8px; align-items: center;">
    
    <a href="{{ route($routePrefix . '.employees.index') }}" 
       class="btn btn-outline btn-sm"
       style="{{ $isEmployees ? 'background:var(--k);color:var(--y);border-color:var(--yd);font-weight:600;' : '' }}">
        👥 Employees
    </a>
@if(auth()->user()->isAdmin() || auth()->user()->role_id == 1)
    <a href="{{ route($routePrefix . '.employees.bank-details') }}" 
       class="btn btn-outline btn-sm"
       style="{{ $isBankDetails ? 'background:var(--k);color:var(--y);border-color:var(--yd);font-weight:600;' : '' }}">
        🏦 Bank Details
    </a>
 @endif
 @if( $isBankDetails )
    <a href="{{ route($routePrefix.'.employees.bank-details.export', request()->query()) }}"  class="btn btn-outline btn-sm">
        Export Bank Details
    </a>
@endif

</div>