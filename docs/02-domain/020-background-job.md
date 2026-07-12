# 020 — Jobs e reconciliação

## Filas sugeridas

- `telegram-updates`
- `telegram-commands`
- `access-lifecycle`
- `external-webhooks`
- `notifications`
- `reconciliation`
- `reports`

## Jobs essenciais

- processar Update;
- verificar bot com `getMe`;
- sincronizar chat;
- criar ou revogar convite;
- aprovar pedido de entrada;
- revogar acesso expirado;
- reconciliar membership;
- reenviar notificação;
- verificar estado do webhook.

## Regras

- Jobs carregam IDs, não entidades serializadas completas.
- Idempotência obrigatória.
- Retry exponencial com jitter.
- Dead-letter para falhas permanentes.
- Locks por bot/chat quando houver risco de corrida.
- Scheduler apenas dispara buscas; regras ficam em serviços de domínio.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
