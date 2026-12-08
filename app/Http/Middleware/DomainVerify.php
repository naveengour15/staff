<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Symfony\Component\HttpFoundation\Response;

class DomainVerify
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        
        if($host == 'localhost' || $host == 'localhost:8000'){ 
           $host = 'staff';
        }
        $tenant = Tenant::where('domain', $host)
            ->orWhere('sub_domain', $host)
            ->where('status', 1)
            ->first();
       
        if (! $tenant) {
            abort(404, 'Tenant not found.');
        }

        // Available via request()
        $request->attributes->set('tenant', $tenant);

        // Available globally via app('tenant')
        app()->instance('tenant', $tenant);

        return $next($request);
    }
}