# Referencias oficiais do Telegram

Use estas fontes como base para validar comportamento da integracao:

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Telegram API: https://core.telegram.org/api
- Mini Apps: https://core.telegram.org/bots/webapps

## Principios locais

- validar e autenticar webhooks;
- nunca persistir tokens em texto puro;
- aplicar retry exponencial e limites de taxa;
- tratar updates com idempotencia;
- confirmar capacidades e direitos administrativos antes de operar chats.
