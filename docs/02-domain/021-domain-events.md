# 021 — Eventos de domínio

## Eventos principais

```text
TenantCreated
BotRegistered
BotVerified
BotCredentialRotated
BotPermissionLost
ChatAttached
PlanPublished
TicketIssued
TicketRedeemed
SubscriptionActivated
SubscriptionRenewed
SubscriptionExpired
SubscriptionCancelled
InviteLinkCreated
JoinRequestApproved
MembershipObserved
AccessRevocationRequested
AccessRevoked
ExternalWebhookProcessed
```

## Envelope padrão

- event_id;
- event_name;
- aggregate_type;
- aggregate_id;
- tenant_id;
- occurred_at;
- actor;
- correlation_id;
- causation_id;
- payload;
- schema_version.

## Regras

- Evento descreve fato passado.
- Consumidores devem ser idempotentes.
- Alterações incompatíveis exigem nova versão de schema.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
