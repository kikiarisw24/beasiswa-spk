<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureAdmin
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role->name !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}
