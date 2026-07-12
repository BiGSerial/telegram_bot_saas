# 012 — Link de convite

## Definição

Representação local de um link criado pelo bot para ingresso em um chat.

## Estratégia recomendada

Criar links controlados pelo próprio bot com `createChatInviteLink`. Quando o fluxo exigir aprovação, usar link com pedido de entrada e processar `chat_join_request`.

## Campos

- subscription_id;
- chat_id;
- telegram_invite_link;
- telegram_invite_name;
- expires_at;
- member_limit;
- creates_join_request;
- status;
- revoked_at;
- used_at.

## Estados

- requested
- active
- used
- expired
- revoked
- failed

## Invariantes

- Um link pertence a uma assinatura e a um chat.
- O bot só deve gerenciar links criados por ele.
- Link expirado ou cancelado deve ser revogado quando possível.
- O link não é prova definitiva de entrada; a confirmação vem por Update de membro ou pedido de entrada.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
