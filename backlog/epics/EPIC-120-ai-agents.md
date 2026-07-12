# EPIC-120-ai-agents

## Objective

Permitir que tenants conectem provedores de IA e configurem agentes para respostas naturais e controladas em bots do Telegram.

## Status

Post-MVP

## Dependencies

- EPIC-020-bot-registry
- EPIC-030-chats
- EPIC-090-operations-ui
- EPIC-100-production-readiness

## Owner skill

`ai-integration-engineer`

## Required reviewers

- `product-analyst`
- `domain-architect`
- `solution-architect`
- `application-security-engineer`
- `privacy-engineer`
- `qa-engineer`

## Exit criteria

- ADR, threat model e privacy review aprovados;
- pelo menos um provider adapter com contract tests;
- credenciais isoladas por tenant e nunca reexibidas;
- perfil versionado, limites de contexto e fallback;
- tools mutáveis desabilitadas na primeira entrega;
- dataset de eval e thresholds aprovados;
- orçamento, kill switch, métricas e runbook;
- retenção e transparência documentadas.
