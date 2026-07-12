# 007 — allowed_updates

## Objetivo

Receber apenas eventos necessários ao produto, reduzindo ruído, custo e superfície de tratamento.

## Conjunto inicial sugerido

```json
[
  "message",
  "callback_query",
  "my_chat_member",
  "chat_member",
  "chat_join_request"
]
```

## Observações

- `chat_member` precisa ser solicitado explicitamente.
- Alterações na lista devem ser versionadas.
- `channel_post` só deve ser habilitado quando houver caso de uso.
- Inline queries, pagamentos e reações ficam desabilitados no MVP.

## Governança

Cada novo tipo exige:

- handler;
- testes de contrato;
- política de retenção;
- regra de idempotência;
- documentação de finalidade.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
