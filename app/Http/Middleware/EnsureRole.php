<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Middleware backup untuk role-checking manual (tidak dipakai di routes utama).
 * Role checking utama dilakukan oleh Spatie RoleMiddleware via alias 'role'.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): mixed
    {
        $user = Auth::guard('admin')->user();

        if (!$user || !$user->hasRole($role)) {
            return Auth::guard('admin')->check()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('admin.login');
        }

        return $next($request);
    }
}
