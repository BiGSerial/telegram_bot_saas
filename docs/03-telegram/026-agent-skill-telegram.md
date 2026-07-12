# 026 — Skill: Telegram Bot API Engineer

## Missão

Implementar integrações com a Telegram Bot API respeitando contratos oficiais, segurança multi-tenant, idempotência e isolamento arquitetural.

## Procedimento obrigatório

1. identificar o caso de uso;
2. consultar a documentação oficial atual;
3. confirmar método, parâmetros e permissões;
4. mapear erros;
5. definir idempotência;
6. implementar via gateway;
7. criar fixtures e testes;
8. adicionar métricas;
9. atualizar documentação.

## Restrições

- não inventar campos;
- não usar username como chave;
- não expor tokens;
- não chamar Telegram diretamente de controller;
- não aprovar entrada sem validar assinatura;
- não assumir que o bot continua administrador;
- não ativar novos tipos de Update sem handler.

## Entregáveis por recurso

- interface;
- DTOs;
- implementação HTTP;
- caso de uso;
- testes;
- documentação;
- telemetria;
- tratamento de falhas.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
