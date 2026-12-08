<?php
use Illuminate\Support\Facades\Auth;
use App\Models\CommunicationConfig;
use App\Models\TenantWhatsappSetting;
use App\Models\WhatsAppTemplateSetting;
use App\Models\Tenant;

// use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;

if (!function_exists('getTenantId')) {

    function getTenantId()
    {
        // First, try to get the tenant bound in the container (set by middleware or controller)
        $tenant = app()->has('tenant') ? app('tenant') : null;

        if ($tenant && !empty($tenant->id)) {
            return $tenant->id;
        }

        // Fallback: if a user is authenticated, use their tenant_id
        if (app()->has('auth')) {
            $user = auth()->user();
            if ($user && !empty($user->tenant_id)) {
                return $user->tenant_id;
            }
        }

        // Default tenant id
        return 1;
    }

}


if (!function_exists('getTenantSlug')) {
    function getTenantSlug()
    {
        $tenant = app()->has('tenant') ? app('tenant') : null;
        if ($tenant && !empty($tenant->slug)) {
            return $tenant->slug;
        }
        if (app()->has('auth')) {
            $user = auth()->user();
            if ($user && !empty($user->tenant_id)) {
                $tenant = Tenant::where('id', $user->tenant_id)->first();
                return $tenant->slug;
            }
        }
        
        return 'chalo_online';
    }
}


if (!function_exists('getTenantIdApi')) {

    function getTenantIdApi()
    {
        // First, try to get the tenant bound in the container (set by middleware or controller)
        $tenant = app()->has('tenant') ? app('tenant') : null;

        if ($tenant && !empty($tenant->id)) {
            return $tenant->id;
        }

        // Fallback: if a user is authenticated, use their tenant_id
        if (app()->has('auth')) {
            $user = auth()->user();
            if ($user && !empty($user->tenant_id)) {
                return $user->tenant_id;
            }
        }

        // Default tenant id
        return 1;
    }

}


if (!function_exists('getTenantDetails')) {

    function getTenantDetails()
    {
        // First, try tenant from container
        $tenant = app()->has('tenant') ? app('tenant') : null;

        if ($tenant) {
            return $tenant;
        }

        // Fallback: get tenant from authenticated user
        if (auth()->check()) {
            $user = auth()->user();

            if (!empty($user->tenant_id)) {
                return \App\Models\Tenant::find($user->tenant_id);
            }
        }

        // Default tenant
        return \App\Models\Tenant::find(1);
    }
}

if (!function_exists('getCommunicationConfigs')) {
    function getCommunicationConfigs($type = null)
    {
        $tenantIds = [getTenantId(), 1];

        foreach ($tenantIds as $tenantId) {
            $query = CommunicationConfig::where('tenant_id', $tenantId);

            if ($type) {
                $query->where('type', $type);
            }

            $result = $type ? $query->first() : $query->get();

            if (($type && $result) || (!$type && $result->isNotEmpty())) {
                return $result;
            }
        }

        return $type ? null : collect();
    }
}

if (!function_exists('imageUrl')) {
    function imageUrl($url=null , $type="no_image")
    {
        if($url==null)
        {
            if($type=='upload_image'){
                return  asset('upload-image.png');
            }elseif($type=='qrcode'){
                return  asset('qr-code.png');
            }
            elseif($type=='logo'){
                return  asset('logo.jpg');
            }else{
                return  asset('no-image.png');
            }

            
        }
       return  env('AWS_URL')."/".$url;
    }
}


if (!function_exists('getTenantName')) {

    function getTenantName()
    {
        // First, try to get the tenant bound in the container (set by middleware or controller)
        $tenant = app()->has('tenant') ? app('tenant') : null;

        if ($tenant && !empty($tenant->name)) {
            return $tenant->name;
        }

        // Fallback: if a user is authenticated, use their tenant's name
        if (app()->has('auth')) {
            $user = auth()->user();
            if ($user && !empty($user->tenant_id)) {
                $tenantModel = \App\Models\Tenant::find($user->tenant_id);
                if ($tenantModel && !empty($tenantModel->name)) {
                    return $tenantModel->name;
                }
            }
        }

        // Default tenant name
        return 'Chalo Online';
    }

}

if (!function_exists('getTenantPaidLeave')) {

    function getTenantPaidLeave()
    {
        $tenant = app()->has('tenant') ? app('tenant') : null;

        if ($tenant && $tenant->paid !== null) {
            return $tenant->paid;
        }

        if (auth()->check()) {
            $user = auth()->user();

            if (!empty($user->tenant_id)) {
                $tenant = \App\Models\Tenant::find($user->tenant_id);

                if ($tenant && $tenant->paid !== null) {
                    return $tenant->paid;
                }
            }
        }

        // Default Paid Leave
        return 1.50;
    }
}


if (!function_exists('get_working_hours')) {

    function get_working_hours()
    {
        $tenant = app()->has('tenant') ? app('tenant') : null;

        if (!$tenant && auth()->check()) {
            $user = auth()->user();
            if (!empty($user->tenant_id)) {
                $tenant = \App\Models\Tenant::find($user->tenant_id);
            }
        }

        // Default values
        $fullDayTime = '7:30';
        $halfDayTime = '4:30';

        // Tenant se fetch karein
        if ($tenant) {
            if (isset($tenant->full_day_time) && $tenant->full_day_time !== null) {
                $fullDayTime = $tenant->full_day_time;
            }
            if (isset($tenant->half_day_time) && $tenant->half_day_time !== null) {
                $halfDayTime = $tenant->half_day_time;
            }
        }

        // Full day calculate karein
        $fullParts = explode(':', $fullDayTime);
        $fullTotalMinutes = ((int)$fullParts[0] * 60) + (int)$fullParts[1];

        // Half day calculate karein
        $halfParts = explode(':', $halfDayTime);
        $halfTotalMinutes = ((int)$halfParts[0] * 60) + (int)$halfParts[1];

        return [
            'full_day_hours' => $fullDayTime,
            'full_day_minutes' => $fullTotalMinutes,
            'half_day_hours' => $halfDayTime,
            'half_day_minutes' => $halfTotalMinutes,
        ];

        // $working_hours = get_working_hours();
        // echo $working_hours['full_day_hours'];   
        // echo $working_hours['full_day_minutes']; 
        // echo $working_hours['half_day_hours'];   
        // echo $working_hours['half_day_minutes'];
    }
}

if (!function_exists('getGreeting')) {
    function getGreeting()
    {
        $hour = now()->hour;

        // if ($hour < 12) {
        //     $greeting = 'Good Morning';
        // } elseif ($hour < 15) {
        //     $greeting = 'Good Afternoon';
        // } elseif ($hour < 21) {
        //     $greeting = 'Good Evening';
        // } else {
        //     $greeting = 'Good Morning'; // Good Night nahi dikhana
        // }

        if ($hour < 12) {
            $greeting = 'Good Morning';
        } elseif ($hour < 17) { // 12 PM se 4:59 PM tak
            $greeting = 'Good Afternoon';
        } else { // 5 PM se aage
            $greeting = 'Good Evening';
        }

        return $greeting;
    }
}
   




    