# 015 — Filas e jobs

## Filas

- `telegram_updates`
- `telegram_commands`
- `access_lifecycle`
- `external_webhooks`
- `notifications`
- `reconciliation`
- `reports`

## Regras de jobs

- payload pequeno, preferencialmente IDs;
- timeout explícito;
- tentativas explícitas;
- backoff;
- tags;
- idempotência;
- método `failed` para telemetria;
- evitar serialização de Models com estado antigo.

## Prioridade

Revogação de acesso e segurança têm prioridade maior que relatórios e notificações promocionais.

## Transações

Jobs dependentes de dados recém-criados devem ser despachados depois do commit.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
