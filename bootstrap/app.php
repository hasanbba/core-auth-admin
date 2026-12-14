<?php

use App\Audit\DenialAuditRecorder;
use App\Http\Middleware\RequirePrivateFrontendPreview;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Session\Middleware\StartSession;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prependToPriorityList(StartSession::class, RequirePrivateFrontendPreview::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Records refused authenticated requests (AUDIT-DENIAL scope). Returning null keeps the
        // framework's own 403 response unchanged; the recorder never alters the response.
        // The handler converts AuthorizationException to a 403 HttpException before callbacks run,
        // so the callback is typed on HttpException and acts only on status 403.
        $exceptions->render(function (HttpException $exception, Request $request): ?Response {
            if ($exception->getStatusCode() === 403) {
                app(DenialAuditRecorder::class)->record($request);
            }

            return null;
        });
    })->create();
