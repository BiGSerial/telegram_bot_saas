# Fase 4 — Integração com o Telegram

Esta fase especifica como o SaaS deve utilizar a Telegram Bot API.

## Objetivos

- padronizar o cliente HTTP;
- registrar e validar bots;
- receber Updates por webhook;
- gerenciar chats, convites e membros;
- definir permissões mínimas;
- tratar erros, limites, retries e idempotência;
- separar recursos necessários ao MVP de recursos futuros.

## Escopo do MVP

1. `getMe`
2. `setWebhook`, `getWebhookInfo` e `deleteWebhook`
3. `getChat`, `getChatMember` e `getChatAdministrators`
4. `createChatInviteLink`, `editChatInviteLink` e `revokeChatInviteLink`
5. `approveChatJoinRequest` e `declineChatJoinRequest`
6. `banChatMember`, `unbanChatMember` e, quando aplicável, `restrictChatMember`
7. `sendMessage` e `editMessageText`
8. comandos, botões inline e deep links
9. Updates de mensagens, membros e pedidos de entrada

## Fora do MVP

- pagamentos e Telegram Stars;
- Mini Apps completas;
- inline mode;
- Telegram Business;
- mídia paga, gifts e stories;
- Bot API Server local.

Esses recursos poderão ser adicionados mediante ADR e atualização da visão do produto.
