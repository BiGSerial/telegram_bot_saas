# 012 — Atualizações de membros

## Updates

- `my_chat_member`: mudança do próprio bot;
- `chat_member`: mudança de outro membro.

## Finalidades

`my_chat_member`:

- detectar adição ou remoção do bot;
- detectar promoção ou perda de direitos;
- atualizar status do chat.

`chat_member`:

- confirmar entrada;
- detectar saída;
- detectar banimento;
- atualizar projeção de membership.

## Regras

- Solicitar explicitamente os tipos necessários em `allowed_updates`.
- Comparar estados anterior e novo.
- Não assumir que toda mudança foi iniciada pelo SaaS.
- Registrar mudanças manuais observadas.
- Reconciliar divergências entre assinatura e membership.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
