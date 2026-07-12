# 007 — Chat administrado

## Definição

Canal, supergrupo ou grupo associado a um bot.

## Tipos suportados

- channel
- supergroup
- group

Chats privados não integram o mecanismo de assinatura de comunidade.

## Campos

| Campo | Tipo |
|---|---|
| id | UUID |
| tenant_id | UUID |
| bot_id | UUID |
| telegram_chat_id | bigint/string |
| type | enum |
| title | string |
| username | nullable string |
| status | pending, active, permission_error, detached |
| capabilities | json |
| last_synced_at | timestamp |

## Validação

Ao vincular:
1. executar `getChat`;
2. executar `getChatMember` para o próprio bot;
3. verificar se o bot é administrador;
4. verificar direitos necessários;
5. persistir capacidades observadas.

## Invariantes

- O chat deve pertencer ao mesmo tenant do bot.
- Um vínculo ativo requer permissões suficientes.
- Capacidades devem ser verificadas novamente periodicamente.
- Perda de permissão não remove dados, mas bloqueia operações incompatíveis.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
