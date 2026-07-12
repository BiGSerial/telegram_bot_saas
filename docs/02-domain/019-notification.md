# 019 — Notificações

## Canais iniciais

- painel;
- e-mail;
- mensagem enviada pelo bot;
- webhook de saída.

## Tipos

- bot sem permissão;
- falha de webhook;
- ticket resgatado;
- assinatura próxima do vencimento;
- assinatura vencida;
- revogação falhou;
- limite do plano atingido.

## Regras

- Preferências por tenant e usuário.
- Deduplicação por chave.
- Retry apenas para falha transitória.
- Mensagens ao usuário Telegram devem respeitar contexto, bloqueios e capacidade real de envio.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
