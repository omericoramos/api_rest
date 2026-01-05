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
         * Força respostas JSON para a API.
         *
         * Mesmo que o client (Insomnia, curl, browser)
         * NÃO envie o header:
         *   Accept: application/json
         *
         * Qualquer rota que comece com /api/*
         * será tratada como API e responderá JSON.
         */
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });


        /**
         * 401 — Unauthorized
         *
         * Ocorre quando:
         * - Não há autenticação
         * - Token inválido
         * - Usuário não logado
         */
        $exceptions->render(
            function (AuthenticationException $e, Request $request) {

                if (! $request->is('api/*')) {
                    return null;
                }

                return response()->json([
                    'message' => 'Unauthenticated.',
                    'error'   => 'unauthorized',
                ], 401);
            }
        );

        /**
         * 403 — Forbidden
         *
         * Ocorre quando:
         * - Usuário autenticado
         * - Mas sem permissão (Policy/Gate)
         */
        $exceptions->render(
            function (AuthorizationException $e, Request $request) {

                if (! $request->is('api/*')) {
                    return null;
                }

                return response()->json([
                    'message' => 'Forbidden.',
                    'error'   => 'forbidden',
                ], 403);
            }
        );

        /**
         * 404 — Model não encontrado
         *
         * Esse erro ocorre quando:
         * - Route Model Binding falha
         * - findOrFail() é utilizado
         *
         * Exemplo:
         * GET /api/v1/users/999
         */
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {

            // Garantimos que só afeta rotas de API
            if ($request->is('api/*')) {

                return response()->json([
                    'message' => 'Resource not found.',
                    'error'   => 'not_found',
                ], 404);
            }

            // Se não for API, deixa o Laravel tratar
            return null;
        });

        /**
         * 404 — NotFoundHttpException
         *
         * Esse erro pode significar duas coisas:
         *
         * 1) Endpoint inexistente
         *    GET /api/v1/rota-errada
         *
         * 2) Model não encontrado convertido internamente
         *    pelo Laravel em NotFoundHttpException
         */
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {

            // Se não for API, ignora
            if (! $request->is('api/*')) {
                return null;
            }

            /**
             * Se a exceção "anterior" (previous)
             * for ModelNotFoundException,
             * então sabemos que é um ID inexistente.
             */
            if ($e->getPrevious() instanceof ModelNotFoundException) {
                return response()->json([
                    'message' => 'Resource not found.',
                    'error'   => 'not_found',
                ], 404);
            }

            // Caso contrário, é um endpoint inexistente
            return response()->json([
                'message' => 'Endpoint not found.',
                'error'   => 'endpoint_not_found',
            ], 404);
        });

        /**
         * 422 — Validation error
         *
         * Lançada automaticamente por FormRequest
         * ou $request->validate()
         */
        $exceptions->render(
            function (ValidationException $e, Request $request) {

                if (! $request->is('api/*')) {
                    return null;
                }

                return response()->json([
                    'message' => 'Validation failed.',
                    'error'   => 'validation_error',
                    'fields'  => $e->errors(), // erros por campo
                ], 422);
            }
        );

        /**
         * 500 — Erro interno
         *
         * IMPORTANTE:
         * - Nunca expor stack trace
         * - Nunca expor mensagem técnica
         */
        $exceptions->render(
            function (Throwable $e, Request $request) {

                if (! $request->is('api/*')) {
                    return null;
                }

                return response()->json([
                    'message' => 'Internal server error.',
                    'error'   => 'server_error',
                ], 500);
            }
        );
    }
}
