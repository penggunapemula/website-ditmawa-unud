<?php

use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\FrameProtection;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // Private channel (chat real-time). Route /broadcasting/auth terdaftar di sini.
    ->withBroadcasting(
        __DIR__.'/../routes/channels.php',
        ['middleware' => ['web', 'auth']],
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => EnsureUserRole::class]);
        $middleware->appendToGroup('web', FrameProtection::class);
        $middleware->redirectGuestsTo(fn () => url('/operator/masuk'));
        $middleware->redirectUsersTo(fn () => url('/operator/dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (HttpExceptionInterface $exception, Request $request) {
            if ($exception->getStatusCode() === 419 && $request->routeIs('operator.login.attempt')) {
                return redirect()->route('operator.login')
                    ->with('status', 'Sesi Anda berakhir. Silakan masuk kembali.');
            }
        });
    })->create();
