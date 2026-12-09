<?php

use App\Http\Middleware\SecureWebResponse;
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
        $middleware->trustHosts(
            at: fn () => ['^'.preg_quote((string) parse_url(config('app.url'), PHP_URL_HOST), '/').'$'],
            subdomains: false,
        );
        $middleware->web(append: [SecureWebResponse::class]);
        $middleware->validateCsrfTokens(except: ['payments/midtrans/notification']);
        $middleware->alias([
            'owner' => \App\Http\Middleware\EnsureOwner::class,
            'pegawai' => \App\Http\Middleware\PegawaiOnly::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
