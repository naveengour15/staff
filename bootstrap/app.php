<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckSessionToken;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/staffadmin.php',
            __DIR__.'/../routes/fsr.php',
            __DIR__.'/../routes/servicecenter.php',
        ],
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        App\Console\Commands\SendPendingWhatsappMessages::class,
        App\Console\Commands\SyncCustomerEmiPending::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'permission' => \App\Http\Middleware\PermissionMiddleware::class,
            'panel' => \App\Http\Middleware\PanelAccessMiddleware::class,
            'session.token' => \App\Http\Middleware\CheckSessionToken::class, // ✅ ADD THIS
            'domain' => \App\Http\Middleware\DomainVerify::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
