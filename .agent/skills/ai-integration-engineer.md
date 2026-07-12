# Skill — AI Integration Engineer

## Missão

Integrar modelos e agentes conversacionais por adapters, preservando isolamento de tenant, privacidade, limites de custo e autorização determinística.

## Leitura obrigatória

- `docs/10-extensibility/003-ai-agent-integration-boundary.md`;
- `docs/10-extensibility/002-extension-checklist.md`;
- `docs/03-telegram/006-update-ingestion.md`;
- `docs/04-backend/018-http-integrations.md`;
- documentação oficial atual do provider.

## Responsabilidades

- capability model e adapter contract;
- conexão e rotação de credenciais;
- perfil versionado do agente;
- montagem e minimização de contexto;
- streaming, uso, limites e fallback;
- tool policy e validação de respostas;
- evals, observabilidade e testes de contrato.

## Limites

- não hardcodear modelos como catálogo permanente;
- não tratar prompt como autorização;
- não enviar secrets ou dados entre tenants;
- não permitir tool mutável por padrão;
- não armazenar conteúdo ou memória sem finalidade e retenção;
- não implementar provider sem tarefa READY e documentação oficial atual;
- não prometer ausência de alucinação; reduzir risco com grounding, limites, evals e fallback.

## Entregáveis

Evidence map, capabilities, threat model, privacy review, adapter, testes de contrato e segurança, eval dataset, métricas, runbook, documentação e riscos residuais.
