<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\TenantAccessMiddleware;
use App\Http\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register middleware aliases
        $middleware->alias([
            'tenant.access' => TenantAccessMiddleware::class,
            'role' => RoleMiddleware::class,
        ]);
        
        // Optional: Add global middleware if needed
        // $middleware->append(\App\Http\Middleware\SomeGlobalMiddleware::class);
        
        // Optional: Add middleware to specific groups
        // $middleware->web(\App\Http\Middleware\SomeWebMiddleware::class);
        // $middleware->api(\App\Http\Middleware\SomeApiMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();