# Auth (Sanctum + Refresh Tokens)

## Visão geral

- **Access token**: emitido via Laravel Sanctum, usado no header `Authorization: Bearer <token>`.
- **Refresh token**: gerenciado em tabela própria (`refresh_tokens`), armazenado **apenas como hash**, com expiração longa e **rotação obrigatória**.

O endpoint de refresh é **público** (não usa `auth:sanctum`), pois seu objetivo é renovar o access token quando ele expira.

## Fluxo

1. `POST /api/v1/auth/login` → retorna access + refresh
2. Cliente usa access token em requests protegidas
3. Se receber `401`, chama `POST /api/v1/auth/refresh`
4. Se refresh OK → recebe novo access + novo refresh (o anterior é revogado)
5. Se refresh falhar → limpar credenciais e redirecionar para login

## Endpoints

### Login
`POST /api/v1/auth/login`

Request:
```json
{
  "email": "user@example.com",
  "password": "password123",
  "device_name": "web"
}
```

Response 200:
```json
{
  "data": {
    "user": { "id": 1, "name": "User", "email": "user@example.com" },
    "auth": {
      "access_token": "...",
      "token_type": "Bearer",
      "expires_in": 3600,
      "refresh_token": "...",
      "refresh_expires_in": 1209600
    }
  },
  "meta": { "api_version": "v1" }
}
```

Erros:
- 422 `validation_error` (credenciais inválidas / validação)

### Refresh
`POST /api/v1/auth/refresh`

Request:
```json
{
  "refresh_token": "...",
  "device_name": "web"
}
```

Response 200:
```json
{
  "data": {
    "auth": {
      "access_token": "...",
      "token_type": "Bearer",
      "expires_in": 3600,
      "refresh_token": "...",
      "refresh_expires_in": 1209600
    }
  }
}
```

Erros:
- 401 `unauthorized` (inválido/expirado/revogado/device mismatch)
- 422 `validation_error` (campos obrigatórios)

### Logout
`POST /api/v1/auth/logout` *(auth:sanctum)*

Header:
`Authorization: Bearer <access_token>`

Body (opcional):
```json
{ "refresh_token": "..." }
```

Response:
- 204 No Content

### Logout-all
`POST /api/v1/auth/logout-all` *(auth:sanctum)*

Response:
- 204 No Content

## Regras de Refresh Token

Um refresh token é válido se:
- `revoked_at` é `null`
- `expires_at > now()`
- `device_name` bate com o informado no request

Ao usar refresh com sucesso:
- o refresh atual é marcado como revogado (`revoked_at` preenchido)
- um novo refresh token é criado e retornado (**rotação**)
