<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\HideFromSearchEngines;
use App\Http\Middleware\RememberLeadOrigin;
use App\Http\Middleware\SecurityHeaders;
use App\Models\Redirect;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Hostinger's network stands between visitors and the server and passes on their real address.
        // The host name is not taken from it: a made-up one could end up in links.
        $middleware->trustProxies(at: '*', headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PORT | Request::HEADER_X_FORWARDED_PROTO);
        $middleware->append([HideFromSearchEngines::class, SecurityHeaders::class]);
        $middleware->alias([
            'lead.origin' => RememberLeadOrigin::class,
            'active' => EnsureUserIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Pages that moved: look for a saved redirect before showing "not found".
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if (! $request->isMethodSafe() || $request->expectsJson()) {
                return null;
            }

            $redirect = rescue(fn () => Redirect::forPath($request->path()), report: false);

            return $redirect ? redirect($redirect->to_path, $redirect->status_code) : null;
        });
    })->create();
