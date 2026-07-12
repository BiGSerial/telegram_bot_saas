# 024 — Estratégia de testes da integração

## Camadas

### Unitários

- classificação de erros;
- transições;
- montagem de payload;
- idempotência;
- validação de callback e deep link.

### Contrato

Fixtures de respostas e Updates oficiais para:

- `getMe`;
- `WebhookInfo`;
- `chat_member`;
- `my_chat_member`;
- `chat_join_request`;
- erros com parâmetros de retry.

### Integração

Servidor HTTP fake para testar:

- timeouts;
- 429;
- 5xx;
- JSON inválido;
- campos desconhecidos;
- resposta lenta.

### Ambiente sandbox

Usar bot e chats exclusivos de desenvolvimento. Nunca executar testes destrutivos em comunidades reais.

## Critério

Nenhum método novo entra em produção sem teste de sucesso, permissão ausente, rate limit e timeout.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
