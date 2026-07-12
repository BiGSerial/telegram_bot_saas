# 009 — Outbox e eventos

## Objetivo

Evitar que a transação seja confirmada sem que o evento necessário seja publicado.

## Modelo

Tabela `outbox_messages`:

- id;
- tenant_id;
- event_name;
- aggregate_type;
- aggregate_id;
- payload;
- occurred_at;
- available_at;
- published_at;
- attempts.

## Fluxo

```mermaid
flowchart LR
    UseCase --> Transaction
    Transaction --> Data[Dados de domínio]
    Transaction --> Outbox[Mensagem outbox]
    Outbox --> Publisher
    Publisher --> Queue
    Queue --> Consumer
```

## Regras

- Escrita do agregado e outbox na mesma transação.
- Publicador idempotente.
- Consumidor idempotente.
- Payload versionado.
- Retenção definida.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
