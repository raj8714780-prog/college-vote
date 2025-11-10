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
    ->withMiddleware(function (Middleware $middleware): void {
        // Route middleware aliases (Laravel 11+ / 12 style)
        $middleware->alias([
            'ensure.election.open' => \App\Http\Middleware\EnsureElectionOpen::class,
        ]);

        // You can also append global middleware or edit groups here later
        // $middleware->append(\App\Http\Middleware\SomeGlobal::class);
        // $middleware->group('web', [...]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
