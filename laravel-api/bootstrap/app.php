<?php

// use Illuminate\Foundation\Application;
// use Illuminate\Foundation\Configuration\Exceptions;
// use Illuminate\Foundation\Configuration\Middleware;

// return Application::configure(basePath: dirname(__DIR__))
//     ->withRouting(
//         web: __DIR__.'/../routes/web.php',
//         api: __DIR__.'/../routes/api.php',
//         commands: __DIR__.'/../routes/console.php',
//         health: '/up',
//     )
//     ->withMiddleware(function (Middleware $middleware): void {
//         //
//     })
//     ->withExceptions(function (Exceptions $exceptions): void {
//         //
//     })->create();


// bootstrap/app.php


// use Illuminate\Foundation\Application;
// use Illuminate\Foundation\Configuration\Middleware;
// use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

// // Custom middlewares
// use App\Http\Middleware\TrustProxies;
// use Illuminate\Http\Middleware\HandleCors;
// use App\Http\Middleware\PreventRequestsDuringMaintenance;
// use Illuminate\Foundation\Http\Middleware\ValidatePostSize;
// use App\Http\Middleware\TrimStrings;
// use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;

// // Web middlewares
// use App\Http\Middleware\EncryptCookies;
// use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
// use Illuminate\Session\Middleware\StartSession;
// use Illuminate\View\Middleware\ShareErrorsFromSession;
// use App\Http\Middleware\VerifyCsrfToken;
// use Illuminate\Routing\Middleware\SubstituteBindings;

// return Application::configure(basePath: dirname(__DIR__))
//     ->withMiddleware(function (Middleware $middleware) {
//         // 🌍 Global middleware (runs on every request)
//         $middleware->append(TrustProxies::class);
//         $middleware->append(HandleCors::class);
//         $middleware->append(PreventRequestsDuringMaintenance::class);
//         $middleware->append(ValidatePostSize::class);
//         $middleware->append(TrimStrings::class);
//         $middleware->append(ConvertEmptyStringsToNull::class);

//         // 🌐 Web middleware group
//         $middleware->web(append: [
//             EncryptCookies::class,
//             AddQueuedCookiesToResponse::class,
//             StartSession::class,
//             ShareErrorsFromSession::class,
//             VerifyCsrfToken::class,
//             SubstituteBindings::class,
//         ]);

//         // 🔐 API middleware group
//         $middleware->api(prepend: [
//             EnsureFrontendRequestsAreStateful::class, // Required for Sanctum
//             SubstituteBindings::class,
//         ]);
//     })
//     ->create();




// use Illuminate\Foundation\Application;
// use Illuminate\Foundation\Configuration\Exceptions;
// use Illuminate\Foundation\Configuration\Middleware;

// return Application::configure(basePath: dirname(__DIR__))
//     ->withRouting(
//         web: __DIR__.'/../routes/web.php',
//         api: __DIR__.'/../routes/api.php',
//         commands: __DIR__.'/../routes/console.php',
//         health: '/up',
//     )
//     ->withMiddleware(function (Middleware $middleware) {
//         $middleware->append(
//             \App\Http\Middleware\TrustProxies::class,
//         );
//         $middleware->append(
//             \Illuminate\Http\Middleware\HandleCors::class,
//         );
//         $middleware->append(
//             \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
//         );
//         $middleware->append(
//             \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
//         );
//         $middleware->append(
//             \App\Http\Middleware\TrimStrings::class,
//         );
//         $middleware->append(
//             \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
//         );
//     })
//     ->withExceptions(function (Exceptions $exceptions) {
//         //
//     })
//     ->create();




use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();