<?php

use App\Http\Middleware\IdleLogout;
use App\Http\Middleware\OperatorOnly;
use App\Http\Middleware\ScalarQuery;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['operator' => OperatorOnly::class, 'idle' => IdleLogout::class]);
        $middleware->prependToGroup('web', ScalarQuery::class);
        $middleware->appendToGroup('web', SecurityHeaders::class);
        $middleware->redirectGuestsTo(fn () => route('operator.login'));
        $middleware->redirectUsersTo(fn () => route('operator.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($e->getStatusCode() === 419 && $request->is('operator*')) {
                return redirect()->route('operator.login')->with('status', 'Sesi Anda berakhir. Silakan masuk kembali.');
            }
        });
    })->create();
