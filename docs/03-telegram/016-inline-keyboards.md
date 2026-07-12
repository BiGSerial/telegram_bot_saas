# 016 — Inline keyboards e callback queries

## Componentes

- `InlineKeyboardMarkup`
- `InlineKeyboardButton`
- Update `callback_query`
- `answerCallbackQuery`

## Modelo de callback

```text
action:opaque-id
```

Exemplo conceitual:

```text
redeem:K8F2Q
```

O ID deve referenciar um estado armazenado no backend.

## Regras

- callback curto;
- assinatura ou lookup seguro;
- expiração;
- autorização;
- idempotência;
- resposta imediata ao callback;
- edição da mensagem quando melhorar o fluxo.

## Antipadrão

Serializar JSON de regra de negócio inteiro em `callback_data`.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
