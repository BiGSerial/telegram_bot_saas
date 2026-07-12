# 008 — Capacidades e permissões no chat

## Objetivo

Representar o que o bot realmente pode fazer, em vez de assumir que ser administrador basta.

## Capacidades relevantes

- criar e editar links de convite;
- aprovar ou recusar pedidos de entrada;
- restringir, banir e desbanir membros;
- consultar membros;
- gerenciar mensagens, quando necessário;
- receber alterações de membros.

## Regras

- Capacidades são derivadas do estado real no Telegram.
- Antes de uma ação crítica, validar a capacidade conhecida e tratar erro da API.
- `getChatMember` para outros usuários só é garantido quando o bot é administrador.
- Falha por permissão altera o chat para `permission_error` e gera alerta.

## Antipadrão

Não guardar apenas `is_admin = true`; permissões administrativas são granulares.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
