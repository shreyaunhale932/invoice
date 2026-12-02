<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Middleware\Authenticate; 
use App\Http\Middleware\CheckUserRole; // ✅ Import your middleware

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
         api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth.check' => Authenticate::class,
            'checkUserRole' => CheckUserRole::class, // ✅ Register custom middleware
            'tenant' => \App\Http\Middleware\TenantMiddleware::class, // ✅ Register Tenant Middleware
            'firm' => \App\Http\Middleware\FirmMiddleware::class, // ✅ Register Firm Middleware
            'profile.completed' => \App\Http\Middleware\EnsureAdminProfileCompleted::class,
        ]);
         $middleware->validateCsrfTokens(except: [
             'admin/subscription/return',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
