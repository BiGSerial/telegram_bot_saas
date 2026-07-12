# 014 — Membership

## Definição

Relação observada entre usuário Telegram e chat administrado.

## Estados normalizados

- pending
- member
- administrator
- restricted
- left
- banned
- unknown

## Origem da verdade

O estado local é uma projeção de eventos e consultas ao Telegram. O Telegram permanece como fonte de verdade sobre presença real.

## Eventos consumidos

- `chat_member`
- `my_chat_member`
- `chat_join_request`

## Invariantes

- Membership não substitui assinatura.
- Uma assinatura ativa autoriza acesso; membership indica presença observada.
- Divergências devem ser reconciliadas.
- Mudanças manuais feitas por administradores do chat devem ser registradas quando detectadas.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
