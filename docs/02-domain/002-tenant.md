# 002 — Tenant

## Definição

Representa o cliente isolado dentro do SaaS. Pode ser uma empresa, criador, agência ou administrador de comunidade.

## Campos mínimos

| Campo | Tipo | Regra |
|---|---|---|
| id | UUID | chave interna |
| name | string | obrigatório |
| slug | string | único globalmente |
| status | enum | trial, active, suspended, cancelled |
| timezone | string | padrão IANA |
| locale | string | idioma padrão |
| settings | json | configurações não sensíveis |
| created_at | timestamp | obrigatório |

## Invariantes

- Nenhum registro operacional pode existir sem `tenant_id`.
- Usuários do tenant não acessam recursos de outro tenant.
- Suspensão bloqueia novas ativações, mas preserva auditoria e dados.
- Cancelamento não apaga imediatamente registros regulatórios ou de auditoria.

## Eventos

- `TenantCreated`
- `TenantActivated`
- `TenantSuspended`
- `TenantCancelled`

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
