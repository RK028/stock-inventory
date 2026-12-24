<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Always answer /api/* errors (e.g. 422 validation) as JSON, even if the client
        // forgot to send "Accept: application/json", instead of redirecting to a web page.
        $exceptions->shouldRenderJsonWhen(
            fn ($request) => $request->is('api/*') || $request->expectsJson()
        );

        // A record looked up from the URL was not found (e.g. an unknown customer email):
        // reply "Customer not found." instead of exposing the internal model class name.
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            $previous = $e->getPrevious();

            if ($request->is('api/*') && $previous instanceof ModelNotFoundException) {
                $model = class_basename($previous->getModel());

                return response()->json(['message' => "{$model} not found."], 404);
            }
        });
    })->create();
