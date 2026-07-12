# 025 — Sequência de implementação

## Etapa 1 — Esqueleto

- projeto;
- módulos;
- PostgreSQL;
- Redis;
- Docker;
- CI;
- autenticação básica;
- tenant context.

## Etapa 2 — Telegram básico

- registro do bot;
- credenciais;
- webhook;
- ingestão de Updates;
- chat e permissões.

## Etapa 3 — Acesso

- planos;
- tickets;
- assinaturas;
- convites;
- join requests;
- memberships.

## Etapa 4 — Operação

- expiração;
- revogação;
- reconciliação;
- notificações;
- auditoria.

## Etapa 5 — Robustez

- outbox;
- idempotência completa;
- métricas;
- alertas;
- testes end-to-end;
- hardening.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
