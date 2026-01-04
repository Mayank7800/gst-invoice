<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckGuestSession
{
    public function handle(Request $request, Closure $next)
    {
        if(session()->has('guest_token')) {
            $expiresAt = session('guest_expires_at', 0);
            if(time() > $expiresAt) {
                session()->forget(['guest_token', 'guest_name', 'guest_email', 'guest_expires_at']);
                return redirect()->route('dashboard')->with('warning', 'Guest session expired.');
            }
        }
        return $next($request);
    }
}
