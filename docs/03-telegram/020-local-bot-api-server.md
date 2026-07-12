# 020 — Bot API Server local

## Status

Fora do MVP.

## Contexto

O Telegram oferece a possibilidade de executar um servidor local da Bot API para necessidades específicas. Isso aumenta responsabilidade operacional.

## Critérios para adoção futura

- necessidade comprovada;
- análise de volume;
- requisitos de arquivos;
- capacidade de atualização rápida;
- monitoramento;
- alta disponibilidade;
- segurança de rede;
- plano de rollback.

## Regra

Não adotar apenas por parecer mais performático. O endpoint oficial reduz carga operacional e é suficiente para o estágio inicial.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
