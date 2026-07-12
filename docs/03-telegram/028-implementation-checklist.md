# 028 — Checklist de implementação Telegram

## Bot

- [ ] token validado com `getMe`;
- [ ] token criptografado;
- [ ] fingerprint salvo;
- [ ] duplicidade impedida.

## Webhook

- [ ] HTTPS;
- [ ] rota opaca;
- [ ] `secret_token`;
- [ ] cabeçalho validado;
- [ ] `allowed_updates` explícito;
- [ ] Update persistido antes da fila;
- [ ] resposta rápida.

## Chat

- [ ] `getChat`;
- [ ] bot presente;
- [ ] administrador;
- [ ] direitos granulares;
- [ ] perda de permissão tratada.

## Acesso

- [ ] convite criado pelo bot;
- [ ] expiração;
- [ ] join request validado;
- [ ] membership reconciliado;
- [ ] revogação idempotente.

## Operação

- [ ] timeout;
- [ ] retry;
- [ ] 429;
- [ ] dead-letter;
- [ ] métricas;
- [ ] logs sem segredos;
- [ ] testes de contrato;
- [ ] changelog oficial revisado.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
