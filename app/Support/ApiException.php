<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ApiException
{
    public static function register(Exceptions $exceptions): void
    {
        /**
         * Força JSON para rotas de API
         */
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson()
        );

        /**
         * 401 — Unauthorized (não autenticado)
         */
        $exceptions->render(function (
            AuthenticationException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'message' => 'Unauthenticated.',
                'error'   => 'unauthorized',
            ], 401);
        });

        /**
         * 403 — Forbidden (Policy / Gate)
         */
        $exceptions->render(function (
            AuthorizationException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'message' => 'Forbidden.',
                'error'   => 'forbidden',
            ], 403);
        });

        /**
         * 404 — Model não encontrado
         */
        $exceptions->render(function (
            ModelNotFoundException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'message' => 'Resource not found.',
                'error'   => 'not_found',
            ], 404);
        });

        /**
         * 404 — Endpoint não encontrado
         */
        $exceptions->render(function (
            NotFoundHttpException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            if ($e->getPrevious() instanceof ModelNotFoundException) {
                return response()->json([
                    'message' => 'Resource not found.',
                    'error'   => 'not_found',
                ], 404);
            }

            return response()->json([
                'message' => 'Endpoint not found.',
                'error'   => 'endpoint_not_found',
            ], 404);
        });

        /**
         * 422 — Validation error
         */
        $exceptions->render(function (
            ValidationException $e,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'message' => 'Validation failed.',
                'error'   => 'validation_error',
                'fields'  => $e->errors(),
            ], 422);
        });
    }
}
