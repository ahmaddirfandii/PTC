<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class FilamentAdminRoleMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        if (!$user || !($user->hasRole('admin') || $user->hasRole('super_admin'))) {
            return redirect('/dashboard');
        }
        return $next($request);
    }
}
