# Security Notes

Este projeto aplica medidas de segurança adequadas para APIs token-based, com foco em simplicidade e robustez.

## Implementado

- Refresh token **hash-only** (nunca armazenar plaintext).
- Refresh token com **expiração** (`expires_at`) e **revogação** (`revoked_at`).
- **Rotação obrigatória** de refresh token para mitigar replay.
- Endpoints de logout revogam tokens conforme escopo:
  - logout: token atual + refresh informado
  - logout-all: todos os tokens do usuário
- Erros padronizados para evitar leakage desnecessário.

## Recomendado (produção)

- **Rate limit** para:
  - `POST /auth/login`
  - `POST /auth/refresh`
- **HTTPS obrigatório**.
- Configurar CORS adequadamente.
- Monitoramento e alertas para spikes de 401/422.
- Rotina de limpeza (prune) para tokens expirados e refresh tokens antigos.
- Preferir refresh via **cookie httpOnly** (fase 2) para reduzir exposição a XSS.

## Divulgação responsável

Se você encontrar vulnerabilidade:
- Abra um report conforme `SECURITY.md`.
- Não publique detalhes antes de correção.
