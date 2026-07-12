# 022 — Limite de pagamentos e Telegram Stars

## Decisão atual

O SaaS não atua como gateway de pagamento e não integra pagamentos do Telegram no MVP.

## Implicações

- não criar invoices;
- não processar successful payment;
- não custodiar valores;
- não calcular repasse;
- não usar Star Subscriptions como motor principal;
- receber apenas eventos autenticados do sistema de pagamento escolhido pelo tenant.

## Governança

Embora a Bot API suporte pagamentos, Stars e assinaturas nativas, qualquer adoção futura exige:

- revisão do modelo de negócio;
- análise jurídica e tributária;
- política de chargeback;
- conciliação;
- novo bounded context;
- ADR.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
