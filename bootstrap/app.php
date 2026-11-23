<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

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
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $jwtException = match (true) {
                $e instanceof TokenExpiredException,
                $e instanceof TokenInvalidException,
                $e instanceof JWTException => $e,
                $e->getPrevious() instanceof TokenExpiredException,
                $e->getPrevious() instanceof TokenInvalidException,
                $e->getPrevious() instanceof JWTException => $e->getPrevious(),
                default => null,
            };

            if ($jwtException instanceof TokenExpiredException) {
                return response()->json([
                    'message' => 'Unauthenticated',
                ], 401);
            }

            if ($jwtException instanceof TokenInvalidException) {
                return response()->json([
                    'message' => 'Token invalid',
                ], 401);
            }

            if ($e instanceof AuthenticationException || $e instanceof UnauthorizedHttpException || $jwtException instanceof JWTException) {
                $authHeader = $request->header('Authorization', '');
                $hasBearer = preg_match('/^\s*Bearer\s+\S+/i', $authHeader) === 1;

                if ($hasBearer) {
                    return response()->json([
                        'message' => 'Token invalid',
                    ], 401);
                }

                return response()->json([
                    'message' => 'Unauthenticated',
                ], 401);
            }

            return null;
        });
    })->create();
