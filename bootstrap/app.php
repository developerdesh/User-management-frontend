<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ... Any default global or web middlewares defined here ...
    
        $middleware->alias([
            // EXISTING LARAVEL ALIASES
            
            // ADDINg My CUSTOM FRONTEND MIDDLEWARE ALIASES HERE
           
            'auth_api' => \App\Http\Middleware\AuthApi::class,
            'role_check' => \App\Http\Middleware\RoleCheck::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();