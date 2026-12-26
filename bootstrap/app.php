<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\HideFromSearchEngines;
use App\Http\Middleware\RememberLeadOrigin;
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
        $middleware->trustProxies(at: '*');
        $middleware->append(HideFromSearchEngines::class);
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
