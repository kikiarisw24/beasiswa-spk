<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureMahasiswa
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role->name !== 'mahasiswa') {
            abort(403);
        }

        return $next($request);
    }
}
