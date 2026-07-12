# 022 — Observabilidade do backend

## Logs estruturados

Campos:

- timestamp;
- level;
- environment;
- tenant_id;
- actor_id;
- trace_id;
- correlation_id;
- module;
- operation;
- duration_ms;
- result.

## Métricas

- requests;
- latência;
- erros;
- filas;
- retries;
- jobs mortos;
- conexões;
- locks;
- cache hit;
- chamadas Telegram.

## Tracing

Propagar correlação por request, job, evento e integração externa.

## Regra

Auditoria de negócio não deve ser inferida apenas por logs técnicos.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
