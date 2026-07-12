# 009 — Plano de acesso

## Definição

Oferta configurada pelo tenant que concede direitos por determinado período.

## Campos

- name;
- description;
- duration_value;
- duration_unit: hour, day, week, month, year;
- grace_period_minutes;
- renewable;
- max_activations;
- status;
- entitlements.

## Entitlements

Cada plano pode liberar um ou vários chats.

```mermaid
erDiagram
    ACCESS_PLAN ||--o{ PLAN_ENTITLEMENT : contains
    TELEGRAM_CHAT ||--o{ PLAN_ENTITLEMENT : grants
```

## Invariantes

- Alterar duração não modifica assinaturas já ativadas, salvo operação explícita.
- Plano arquivado não aceita novos tickets.
- A vigência da assinatura deve ser materializada em datas absolutas.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
