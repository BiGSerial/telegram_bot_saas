# 010 — Links de convite

## Métodos principais

- `createChatInviteLink`
- `editChatInviteLink`
- `revokeChatInviteLink`

## Regra central

O bot deve criar e controlar os próprios links. Links criados por outro administrador não devem ser tratados como plenamente gerenciáveis pelo SaaS.

## Parâmetros de negócio

- nome interno do link;
- expiração;
- limite de membros;
- criação de pedido de entrada.

## Estratégia por assinatura

Para maior rastreabilidade, criar links associados à assinatura, ao chat e ao usuário esperado. Evitar links permanentes e compartilháveis sem controle.

## Segurança

- não registrar o link completo em logs comuns;
- revogar ao cancelar ou expirar;
- não considerar abertura do link como entrada confirmada;
- reconciliar com Updates de membership ou join request.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
