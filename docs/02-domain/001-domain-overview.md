# 001 — Visão geral do domínio

## Objetivo

Organizar o sistema em contextos com responsabilidades claras, evitando regras espalhadas em controllers, jobs e listeners.

## Contextos delimitados

| Contexto | Responsabilidade |
|---|---|
| Identity & Access | autenticação, usuários, papéis e permissões |
| Tenant Management | empresas, limites e configurações |
| Telegram Management | bots, chats, permissões e Updates |
| Access Management | planos, tickets, assinaturas, convites e memberships |
| Integration | webhooks do cliente e contratos externos |
| Operations | filas, jobs, notificações e reconciliação |
| Governance | auditoria e rastreabilidade |

## Agregados principais

```mermaid
flowchart LR
    Tenant --> User
    Tenant --> Bot
    Bot --> Chat
    Tenant --> Plan
    Plan --> Subscription
    Ticket --> Subscription
    Subscription --> Invite
    Invite --> Membership
    Bot --> TelegramUpdate
    Tenant --> ExternalWebhook
    Tenant --> AuditLog
```

## Princípios

1. Toda entidade de negócio pertence a um tenant.
2. Identificadores do Telegram são dados externos, nunca chaves primárias internas.
3. Tokens de bot e segredos de webhook são credenciais, não configurações comuns.
4. Updates do Telegram devem ser processados com idempotência.
5. Expiração de acesso não depende apenas de scheduler: deve existir reconciliação.
6. Logs técnicos e auditoria de negócio são registros diferentes.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
