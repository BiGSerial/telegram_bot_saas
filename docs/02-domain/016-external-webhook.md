# 016 — Webhook externo do cliente

## Definição

Endpoint do SaaS que recebe eventos de sistemas do cliente, inclusive confirmação de pagamento realizada fora da plataforma.

## Limite do produto

O SaaS não processa pagamento e não armazena dados sensíveis de cartão. Ele recebe comandos ou eventos autenticados que podem ativar, renovar, suspender ou cancelar acessos.

## Contrato mínimo

- event_id;
- event_type;
- occurred_at;
- tenant_reference;
- subject_reference;
- plan_reference;
- payload;
- signature.

## Segurança

- segredo por endpoint;
- assinatura HMAC;
- timestamp com janela de tolerância;
- prevenção de replay;
- idempotência por `event_id`;
- allowlist opcional de IP;
- rotação de segredo.

## Estados

- received
- authenticated
- processed
- rejected
- duplicated
- failed

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
