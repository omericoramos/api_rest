# Errors (API Contract)

A API padroniza erros para rotas `api/*`.

## 401 Unauthorized
```json
{
  "message": "Unauthenticated.",
  "error": "unauthorized"
}
```

## 403 Forbidden
```json
{
  "message": "Forbidden.",
  "error": "forbidden"
}
```

## 404 Not Found (resource)
```json
{
  "message": "Resource not found.",
  "error": "not_found"
}
```

## 404 Not Found (endpoint)
```json
{
  "message": "Endpoint not found.",
  "error": "endpoint_not_found"
}
```

## 422 Validation Error
```json
{
  "message": "Validation failed.",
  "error": "validation_error",
  "fields": {
    "field_name": ["Mensagem de validação..."]
  }
}
```
