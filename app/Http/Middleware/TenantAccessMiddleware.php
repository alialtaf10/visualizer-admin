<?php
// app/Http/Middleware/TenantAccessMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TenantAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        if (!$user || $user->isSuperAdmin()) {
            return $next($request);
        }

        // For resources that have tenant_id, ensure user can only access their tenant's data
        $resourceId = $request->route('tenant') ?? $request->route('draft') ?? 
                      $request->route('product') ?? $request->route('category') ?? $request->route('user');
        
        if ($resourceId && is_numeric($resourceId)) {
            $modelClass = match($request->route()->getName()) {
                'drafts.*' => \App\Models\Draft::class,
                'products.*' => \App\Models\Product::class,
                'categories.*' => \App\Models\Category::class,
                'tenant.users.*' => \App\Models\User::class,
                default => null
            };
            
            if ($modelClass && $model = $modelClass::withoutGlobalScope('tenant')->find($resourceId)) {
                if ($model->tenant_id != $user->tenant_id) {
                    abort(403, 'Unauthorized tenant access.');
                }
            }
        }

        return $next($request);
    }
}