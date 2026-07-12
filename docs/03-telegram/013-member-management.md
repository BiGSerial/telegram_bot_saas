# 013 — Gerenciamento de membros

## Métodos relevantes

- `banChatMember`
- `unbanChatMember`
- `restrictChatMember`
- `getChatMember`

## Remoção com possibilidade de retorno

A política deve distinguir:

- banimento permanente;
- remoção por fim de assinatura;
- restrição temporária;
- desbloqueio administrativo.

A combinação entre banir e desbanir pode ser necessária para remover sem impedir retorno futuro, conforme comportamento documentado para o tipo de chat. Essa sequência deve ficar encapsulada em um caso de uso testado.

## Regras

- verificar permissão;
- registrar motivo;
- usar comando idempotente;
- confirmar ou reconciliar estado;
- não remover outros administradores automaticamente;
- tratar dono do chat e administradores como casos protegidos.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
