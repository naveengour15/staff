 @php
    $tenant = \App\Models\Tenant::where('user_id', auth()->id())->first();
        @endphp

        @if($tenant && $tenant->favicon)
            {{-- <link rel="icon" type="image/png" href="{{ Storage::disk('s3')->url($tenant->favicon) }}"> --}}
            <link rel="icon" type="image/png"  sizes="16x16" href="{{ $tenant && $tenant->favicon ? Storage::disk('s3')->url($tenant->favicon) : asset('favicon.ico') }}">
        @endif
@php
    $tenantId = getTenantId();
    $tenant   = getTenantDetails();
    $theme    = ($tenant && $tenant->css_theme) ? $tenant->css_theme : [];


    // Yellow Theme
    $y  = $theme['y'] ?? '#F5C400';
    $yd = $theme['yd'] ?? '#C49A00';
    $yl = $theme['yl'] ?? '#FFF8D6';

    // Black Theme
    $k  = $theme['k'] ?? '#0A0A0A';
    $k2 = $theme['k2'] ?? '#141414';
    $k3 = $theme['k3'] ?? '#1E1E1E';

    // White & Gray
    $w      = $theme['w'] ?? '#FFFFFF';
    $g1     = $theme['g1'] ?? '#F5F4F0';
    $g2     = $theme['g2'] ?? '#E8E6DF';

    // Text
    $text   = $theme['text'] ?? '#1A1A1A';
    $muted  = $theme['muted'] ?? '#7A7672';
    $border = $theme['border'] ?? '#E0DDD5';

    // Status Colors
    $green   = $theme['green'] ?? '#1A9E5C';
    $greenl  = $theme['greenl'] ?? '#E6F7EE';

    $red     = $theme['red'] ?? '#D93B3B';
    $redl    = $theme['redl'] ?? '#FDEAEA';

    $blue    = $theme['blue'] ?? '#2B5CE6';
    $bluel   = $theme['bluel'] ?? '#EBF0FF';

    $orange  = $theme['orange'] ?? '#E07A00';
    $orangel = $theme['orangel'] ?? '#FFF3E0';

    // Layout
    $sidebarW = $theme['sidebar_w'] ?? '240px';
    $radius   = $theme['radius'] ?? '10px';
    $shadow   = $theme['shadow'] ?? '0 2px 16px rgba(0,0,0,.07)';
@endphp

<style>
:root{

    /* Brand Colors */
    --y: {{ $y }};
    --yd: {{ $yd }};
    --yl: {{ $yl }};

    /* Dark Colors */
    --k: {{ $k }};
    --k2: {{ $k2 }};
    --k3: {{ $k3 }};

    /* Light Colors */
    --w: {{ $w }};
    --g1: {{ $g1 }};
    --g2: {{ $g2 }};

    /* Typography */
    --text: {{ $text }};
    --muted: {{ $muted }};
    --border: {{ $border }};

    /* Success */
    --green: {{ $green }};
    --greenl: {{ $greenl }};

    /* Danger */
    --red: {{ $red }};
    --redl: {{ $redl }};

    /* Info */
    --blue: {{ $blue }};
    --bluel: {{ $bluel }};

    /* Warning */
    --orange: {{ $orange }};
    --orangel: {{ $orangel }};

    /* Layout */
    --sidebar-w: {{ $sidebarW }};
    --radius: {{ $radius }};
    --shadow: {{ $shadow }};

    --tenant-id:            {{ $tenantId }};
}
</style>