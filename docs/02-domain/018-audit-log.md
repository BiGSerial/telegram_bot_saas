# 018 — Auditoria

## Objetivo

Registrar ações relevantes de negócio e segurança de forma pesquisável e resistente a alteração.

## Estrutura

- tenant_id;
- actor_type;
- actor_id;
- action;
- subject_type;
- subject_id;
- before;
- after;
- reason;
- correlation_id;
- ip_address;
- user_agent;
- occurred_at.

## Regras

- Append-only.
- Segredos e tokens devem ser redigidos.
- Operações automáticas usam ator `system`.
- Eventos externos preservam referência da origem.
- Auditoria não deve depender apenas de logs da aplicação.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
