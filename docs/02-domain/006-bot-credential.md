# 006 — Credenciais do bot

## Classificação

Dados secretos:
- token do Bot API;
- secret do webhook;
- credenciais de integrações externas.

## Regras de armazenamento

- Criptografia em repouso com chave fora do banco.
- Nunca usar hash irreversível no token que precisa ser enviado ao Telegram.
- Armazenar fingerprint separado para suporte e detecção de duplicidade.
- Restringir descriptografia ao serviço de integração Telegram.
- Mascarar em UI: `123456:ABC…XYZ`.

## Rotação

```mermaid
stateDiagram-v2
    [*] --> Active
    Active --> RotationPending
    RotationPending --> Active: validado e webhook reconfigurado
    RotationPending --> Invalid: falha em getMe
    Active --> Revoked
```

## Auditoria

Registrar quem iniciou a rotação e o resultado, nunca o segredo.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
