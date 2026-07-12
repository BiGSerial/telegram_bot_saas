# 011 — Contrato de erros

## Estrutura

```json
{
  "error": {
    "code": "ticket_expired",
    "message": "O ticket está expirado.",
    "details": {},
    "trace_id": "01J..."
  }
}
```

## Categorias

- validation_error;
- authentication_required;
- forbidden;
- resource_not_found;
- conflict;
- rate_limited;
- external_dependency_failure;
- internal_error.

## Regras

- Código estável e legível por máquina.
- Mensagem traduzível.
- Stack trace nunca em produção.
- Erro externo é mapeado para erro interno.
- `trace_id` conecta usuário, logs e suporte.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
