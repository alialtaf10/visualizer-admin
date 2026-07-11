<?php
// app/Http/Middleware/RoleMiddleware.php
namespace App\Http\Middleware;

use Closure;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            abort(401);
        }

        $userRole = auth()->user()->role->name;
        if (!in_array($userRole, $roles)) {
            abort(403, 'Insufficient permissions.');
        }

        return $next($request);
    }
}