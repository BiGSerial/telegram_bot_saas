# 004 — Papéis e permissões

## Estratégia

Usar RBAC com permissões granulares.

## Permissões sugeridas

```text
tenant.view
tenant.manage
users.view
users.manage
bots.view
bots.create
bots.update
bots.rotate-token
bots.delete
chats.view
chats.manage
plans.manage
tickets.issue
tickets.revoke
subscriptions.view
subscriptions.manage
memberships.manage
webhooks.manage
audit.view
reports.view
```

## Regras

- Papéis são coleções de permissões.
- Permissões críticas exigem reautenticação.
- O backend sempre valida autorização; ocultar botão não é controle de segurança.
- Toda alteração de papel ou permissão gera auditoria.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
