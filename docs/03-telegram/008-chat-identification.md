# 008 — Identificação de chats

## Métodos

- `getChat`
- `getChatAdministrators`
- `getChatMember`
- `getChatMemberCount`

## Identificadores

Preferir `chat_id` numérico persistido após validação. Username público é atributo mutável e pode não existir.

## Associação ao SaaS

O administrador pode informar um ID, encaminhar uma mensagem ou seguir um fluxo assistido. Independentemente da entrada, o backend deve consultar o Telegram e confirmar:

- chat existente;
- tipo permitido;
- identidade;
- bot presente;
- bot administrador;
- permissões necessárias.

## Tipos

- `channel`
- `supergroup`
- `group`

O sistema deve tratar migração de grupo para supergrupo quando o Telegram informar mudança de identificador.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
