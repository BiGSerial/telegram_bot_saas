# 003 — Usuário administrativo

## Definição

Pessoa que utiliza o painel SaaS. Não deve ser confundida com o usuário final do Telegram.

## Papéis iniciais

- Owner
- Administrator
- Operator
- Auditor
- Support

## Invariantes

- Um tenant deve possuir ao menos um Owner ativo.
- O último Owner não pode ser removido sem transferência de titularidade.
- Operadores não podem visualizar tokens de bot.
- Auditores possuem acesso somente leitura a registros autorizados.
- A autorização deve combinar papel e permissão explícita.

## Eventos

- `AdministrativeUserInvited`
- `AdministrativeUserActivated`
- `AdministrativeUserRoleChanged`
- `AdministrativeUserDisabled`

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
