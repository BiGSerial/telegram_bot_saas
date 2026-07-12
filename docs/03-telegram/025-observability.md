# 025 — Observabilidade da integração

## Métricas

- chamadas por método;
- latência;
- sucesso e erro;
- 429;
- retries;
- Updates recebidos;
- atraso da fila;
- duplicidades;
- bots inválidos;
- chats sem permissão;
- revogações pendentes.

## Logs

Campos úteis:

- tenant_id;
- bot_id interno;
- chat_id mascarado quando necessário;
- método;
- status;
- error_code;
- correlation_id;
- duration_ms.

Nunca registrar token, secret ou payload completo indiscriminadamente.

## Health checks

Separar:

- saúde da aplicação;
- acesso a filas e banco;
- capacidade de processar Updates;
- estado individual dos bots.

Um bot inválido não deve derrubar o health check global.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
