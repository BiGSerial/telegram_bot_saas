# AI-001 — Definir contexto de IA conversacional

```yaml
task:
  id: AI-001
  title: Definir bounded context de agentes de IA
  objective: Permitir respostas naturais sem acoplamento a provider ou autoridade implícita
  epic: EPIC-120-ai-agents
  wave: post-mvp
  status: PLANNED
  change_type: [product, domain, architecture, security, privacy]
  skill: ai-integration-engineer
  reviewers: [product-analyst, domain-architect, solution-architect, application-security-engineer, privacy-engineer, qa-engineer]
  dependencies:
    hard: [EPIC-020-bot-registry, EPIC-030-chats]
    soft: [EPIC-090-operations-ui]
    review: []
  required_docs:
    - docs/10-extensibility/003-ai-agent-integration-boundary.md
    - docs/10-extensibility/002-extension-checklist.md
  evidence:
    facts:
      - source: docs/10-extensibility/003-ai-agent-integration-boundary.md
        supports: adapters e perfis locais evitam acoplamento ao provider
    unknowns:
      - providers prioritários
      - chats e atores permitidos
      - retenção e transparência
      - orçamento e limites
      - ferramentas da primeira versão
  scope:
    in: [contrato canônico, provider capabilities, perfil, contexto, segurança, privacidade, evals]
    out: [adapter implementado, RAG, tools mutáveis, UI final]
  contracts_affected: [AiProvider@v1, AiAgentProfile@v1, AiTurn@v1]
  adr_required: true
  security: [prompt injection, secret management, tenant isolation, abuse, tool authorization]
  observability: [latência, uso, custo estimado, falhas, bloqueios]
  rollback:
    strategy: documentação e ADR antes de implementação
  acceptance:
    - ADR aprovado
    - dados e retenção aprovados
    - provider capability contract versionado
    - tools mutáveis fora da primeira entrega
    - eval dataset e thresholds definidos
    - fallback, handoff e kill switch definidos
  evidence_required:
    - ADR
    - threat model
    - privacy review
    - eval plan
    - contratos versionados
```
