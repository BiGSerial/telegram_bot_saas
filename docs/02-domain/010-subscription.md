# 010 — Assinatura

## Definição

Direito temporário de um usuário Telegram acessar os chats de um plano.

## Estados

```mermaid
stateDiagram-v2
    [*] --> Pending
    Pending --> Active: ativação confirmada
    Active --> Grace: vencimento com tolerância
    Active --> Cancelled: cancelamento
    Active --> Suspended: ação administrativa
    Grace --> Expired: fim da tolerância
    Suspended --> Active: reativação
    Cancelled --> [*]
    Expired --> [*]
```

## Campos essenciais

- tenant_id;
- plan_id;
- telegram_user_id;
- starts_at;
- ends_at;
- grace_ends_at;
- status;
- activation_source;
- external_reference;
- cancelled_at;
- cancellation_reason.

## Invariantes

- `ends_at` deve ser posterior a `starts_at`.
- Uma ativação deve ser idempotente por chave de origem.
- O mesmo usuário pode ter assinaturas históricas, mas conflitos ativos devem seguir política explícita.
- Vencimento gera comandos de revogação para todos os entitlements.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
