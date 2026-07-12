# 013 — Pedido de entrada

## Definição

Registro do Update `chat_join_request` recebido quando um usuário solicita entrada.

## Fluxo

1. Receber Update.
2. Validar secret do webhook.
3. Garantir idempotência por `update_id`.
4. Relacionar chat, usuário e link.
5. Verificar assinatura ativa.
6. Executar `approveChatJoinRequest` ou `declineChatJoinRequest`.
7. Registrar resultado e auditoria.

## Estados

- received
- approved
- declined
- expired
- failed

## Invariantes

- Não aprovar apenas por conhecer o link.
- Confirmar tenant, chat, usuário e vigência.
- Reprocessamento não pode duplicar efeitos.
- Falha transitória deve ir para retry; falha de regra não.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
