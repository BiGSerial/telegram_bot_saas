# 005 — Bot do Telegram

## Definição

Representa um bot criado pelo cliente no BotFather e registrado no SaaS.

## Campos mínimos

| Campo | Tipo | Regra |
|---|---|---|
| id | UUID | interno |
| tenant_id | UUID | obrigatório |
| telegram_user_id | bigint/string | retornado por `getMe` |
| username | string | informativo |
| display_name | string | informativo |
| token_ciphertext | encrypted | nunca em texto puro |
| token_fingerprint | string | para identificação sem exposição |
| webhook_secret_ciphertext | encrypted | opcional, recomendado |
| status | enum | pending, active, invalid, suspended, revoked |
| last_verified_at | timestamp | resultado de `getMe` |
| webhook_status | enum | unknown, configured, error |

## Fluxo de registro

1. Usuário informa o token.
2. Backend chama `getMe`.
3. Sistema valida identidade e ausência de duplicidade.
4. Token é criptografado.
5. Sistema gera secret do webhook.
6. Sistema chama `setWebhook`.
7. Bot passa a `active` somente após verificação.

## Invariantes

- Um bot pertence a exatamente um tenant.
- O mesmo `telegram_user_id` não pode ser registrado em tenants diferentes.
- Token jamais aparece integralmente em logs, respostas ou auditoria.
- Rotação do token invalida integrações e exige nova verificação.
- Exclusão lógica do bot não elimina histórico operacional.

## Referência funcional

A identidade deve ser validada com `getMe`; o webhook deve ser configurado com `setWebhook`, preferencialmente usando `secret_token`.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
