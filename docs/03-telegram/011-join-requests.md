# 011 — Pedidos de entrada

## Métodos e Update

- Update `chat_join_request`
- `approveChatJoinRequest`
- `declineChatJoinRequest`

## Uso recomendado

O pedido de entrada é o fluxo mais controlável para relacionar:

- usuário Telegram;
- assinatura;
- chat;
- convite;
- decisão de acesso.

## Validação

Antes de aprovar:

1. confirmar bot e tenant;
2. confirmar chat;
3. localizar assinatura;
4. verificar vigência;
5. verificar bloqueios;
6. garantir idempotência.

## Falhas

Pedido ausente, expirado ou já processado deve ser tratado como conflito de estado, não como motivo para criar nova assinatura.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
