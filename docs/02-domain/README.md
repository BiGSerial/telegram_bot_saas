# Fase 3 — Modelo de Domínio

Esta fase define as entidades, agregados, estados, invariantes e eventos do SaaS de gerenciamento de bots do Telegram.

## Escopo

- tenants e usuários administrativos;
- bots e credenciais;
- chats administrados;
- planos e direitos de acesso;
- tickets e assinaturas;
- convites e pedidos de entrada;
- membros e remoções;
- webhooks externos e Updates do Telegram;
- auditoria, notificações e jobs.

## Regra de governança

Código, migrations e APIs não devem ser criados contrariando estes documentos. Mudanças de regra exigem atualização documental e, quando estrutural, um ADR.

## Ordem de leitura

1. `001-domain-overview.md`
2. `002-tenant.md`
3. `005-telegram-bot.md`
4. `007-telegram-chat.md`
5. `010-subscription.md`
6. `012-invite-link.md`
7. `014-membership.md`
8. `017-telegram-update.md`
9. demais documentos
