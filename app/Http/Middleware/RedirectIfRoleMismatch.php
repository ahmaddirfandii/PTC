<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfRoleMismatch
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Dukung pemisahan role dengan koma (admin,super_admin)
        if (count($roles) === 1 && str_contains($roles[0], ',')) {
            $roles = explode(',', $roles[0]);
        }

        if (!$user->hasAnyRole($roles)) {
            // Redirect ke dashboard yang sesuai dengan role utama user
            if ($user->hasRole('admin') || $user->hasRole('super_admin')) {
                return redirect('/admin');
            } elseif ($user->hasRole('user')) {
                return redirect('/dashboard');
            } else {
                abort(403, 'Unauthorized');
            }
        }

        return $next($request);
    }
}
