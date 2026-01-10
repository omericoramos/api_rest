# Laravel API REST – Sanctum Auth + Refresh Tokens + Users CRUD

API REST em Laravel com:

-   Autenticação via **Sanctum** (access tokens de curta duração)
-   **Refresh tokens** em tabela própria (hash-only) com **rotação obrigatória**
-   CRUD completo de usuários (endpoints v1)

## Quickstart

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan test
# (opcional) php artisan test --parallel
```

## Documentação

-   Auth: `docs/auth.md`
-   Users: `docs/users.md`
-   Errors: `docs/errors.md`
-   Security: `docs/security.md`

## Endpoints (v1)

### Auth

-   `POST /api/v1/auth/login`
-   `POST /api/v1/auth/refresh`
-   `POST /api/v1/auth/logout` _(auth:sanctum)_
-   `POST /api/v1/auth/logout-all` _(auth:sanctum)_

### Users (CRUD)

-   `GET /api/v1/users`
-   `POST /api/v1/users`
-   `GET /api/v1/users/{id}`
-   `PUT /api/v1/users/{id}`
-   `PUT /api/v1/users/{id}/password `(auht:sanctum)
-   `DELETE /api/v1/users/{id}` (auht:sanctum)

## Status

-   Contrato de API padronizado
-   Testes automatizados (Pest)
-   Refresh token seguro (hash-only + rotação)
