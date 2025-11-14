<?php

namespace App\Http\Middleware;

use Closure;

class AdminOnly
{
    public function handle($request, Closure $next)
    {
        if (!session('is_admin')) {
            return redirect('/login')->with('error', 'Silakan login dulu untuk mengakses dashboard.');
        }
        return $next($request);
    }
}
