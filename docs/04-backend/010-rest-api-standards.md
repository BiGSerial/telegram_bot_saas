# 010 — Padrões da API REST

## Base

```text
/api/v1
```

## Recursos

```text
/tenants
/bots
/chats
/plans
/tickets
/subscriptions
/memberships
/webhook-endpoints
/audit-logs
```

## Convenções

- JSON UTF-8;
- nomes em `snake_case`;
- timestamps ISO 8601 com timezone;
- UUIDs como identificadores públicos;
- paginação por cursor quando conveniente;
- filtros por query string;
- status HTTP semântico;
- idempotency key em comandos externos relevantes.

## Resposta de recurso

Usar API Resources ou mapeadores equivalentes. Nunca serializar Model automaticamente sem contrato explícito.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
