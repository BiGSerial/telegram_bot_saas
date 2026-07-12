# 022 — Relacionamentos de dados

```mermaid
erDiagram
    TENANT ||--o{ ADMIN_USER : has
    TENANT ||--o{ TELEGRAM_BOT : owns
    TELEGRAM_BOT ||--o{ TELEGRAM_CHAT : manages
    TENANT ||--o{ ACCESS_PLAN : defines
    ACCESS_PLAN ||--o{ PLAN_ENTITLEMENT : contains
    TELEGRAM_CHAT ||--o{ PLAN_ENTITLEMENT : grants
    ACCESS_PLAN ||--o{ TICKET : issues
    ACCESS_PLAN ||--o{ SUBSCRIPTION : governs
    TICKET o|--o| SUBSCRIPTION : activates
    SUBSCRIPTION ||--o{ INVITE_LINK : creates
    TELEGRAM_CHAT ||--o{ MEMBERSHIP : observes
    SUBSCRIPTION ||--o{ MEMBERSHIP : authorizes
    TELEGRAM_BOT ||--o{ TELEGRAM_UPDATE : receives
    TENANT ||--o{ EXTERNAL_WEBHOOK_ENDPOINT : configures
    TENANT ||--o{ AUDIT_LOG : records
```

## Convenções

- PK interna em UUID.
- IDs externos armazenados em campos próprios.
- `tenant_id` em todas as tabelas de negócio.
- Unicidades compostas devem incluir tenant ou bot conforme contexto.
- Exclusão lógica somente quando necessária; auditoria nunca é apagada por cascata comum.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
