# Users (CRUD)

Todos os endpoints de usuários são protegidos por `auth:sanctum`.

## Listar usuários
`GET /api/v1/users`

## Criar usuário
`POST /api/v1/users`

Exemplo:
```json
{
  "name": "User Name",
  "email": "user@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

## Detalhar usuário
`GET /api/v1/users/{id}`

## Atualizar usuário
`PUT /api/v1/users/{id}`

## Atualizar senha
`PUT /api/v1/users/{id}/password`

## Remover usuário
`DELETE /api/v1/users/{id}`

## Autorização
A política de autorização (policy/gate) deve ser aplicada conforme regras do domínio do projeto (ex.: admin vs self).
