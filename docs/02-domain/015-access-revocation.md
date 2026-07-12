# 015 — Revogação de acesso

## Gatilhos

- assinatura expirada;
- cancelamento;
- suspensão;
- remoção manual;
- fraude ou abuso;
- tenant suspenso.

## Estratégia

Para remover um usuário, o serviço deve usar as operações apropriadas da Bot API conforme o tipo e estado do chat. O fluxo normalmente envolve `banChatMember`; quando a intenção permitir retorno futuro, pode ser necessário `unbanChatMember` após a remoção, com política explícita.

## Estados do comando

- pending
- processing
- succeeded
- retryable_failure
- permanent_failure
- cancelled

## Regras

- Operação idempotente.
- Não ocultar falhas permanentes.
- Reconciliar membership após execução.
- Preservar motivo, ator e correlação.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
