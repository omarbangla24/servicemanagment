<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffMenuMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $menu): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Unauthorized.');
        }

        // Admin can always access
        if ($user->roles === 'admin') {
            return $next($request);
        }

        // Only limit staff users; other roles are not allowed here
        if ($user->roles !== 'staff') {
            abort(403, 'Forbidden.');
        }

        $staff = $user->staff;

        if (! $staff) {
            abort(403, 'Forbidden.');
        }

        // If no specific permissions set, allow all known menus by default
        $permissions = $staff->menu_permissions ?? [];

        if (! is_array($permissions)) {
            $permissions = [];
        }

        // When permissions list is empty, treat as "all allowed" for backwards compatibility
        if (! empty($permissions) && ! in_array($menu, $permissions, true)) {
            abort(403, 'You do not have permission to access this menu.');
        }

        return $next($request);
    }
}
