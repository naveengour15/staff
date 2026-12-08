<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionToken
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            if (session('session_token') !== $user->session_token) {

                auth()->logout();

                if (in_array($user->role, ['admin', 'super_admin'])) {
                    return redirect()->route('login')
                        ->with('error', 'You have been logged out.');
                }
                return redirect()->route('login')
                    ->with('error', 'You have been logged out.');
            }
        }

        return $next($request);
    }
}
