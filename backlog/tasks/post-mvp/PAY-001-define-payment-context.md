# PAY-001 — Definir contexto de integrações de pagamento

```yaml
task:
  id: PAY-001
  title: Definir bounded context de integrações de pagamento
  objective: Permitir conectores de provedores sem transformar o SaaS em processador de cartões
  epic: EPIC-110-payment-integrations
  wave: post-mvp
  status: PLANNED
  change_type: [product, domain, architecture, security, privacy]
  skill: payment-integration-engineer
  reviewers: [product-analyst, domain-architect, solution-architect, application-security-engineer, privacy-engineer]
  dependencies:
    hard: [EPIC-060-subscriptions]
    soft: []
    review: []
  required_docs:
    - docs/10-extensibility/001-payment-integration-boundary.md
    - docs/03-telegram/022-payments-and-stars-boundary.md
  evidence:
    facts:
      - source: docs/00-foundation/001-product-vision.md
        supports: SaaS não processa pagamentos no modelo atual
    unknowns:
      - provedores prioritários
      - países e moedas suportados
      - modelo comercial e responsabilidade jurídica
  scope:
    in: [modelo canônico, adapter contract, webhook, reconciliação, eventos, segurança]
    out: [captura de PAN ou CVV, checkout próprio, implementação de provider]
  contracts_affected: [PaymentProvider@v1, PaymentEvent@v1, PaymentConfirmed@v1]
  adr_required: true
  security: [secret management, SSRF, replay, idempotency, tenant isolation]
  observability: [latência, falhas, duplicatas, reconciliação]
  rollback:
    strategy: documentação e ADR antes de implementação
  acceptance:
    - ADR aprovado
    - responsabilidades entre Payment Integration e Access explícitas
    - nenhum dado de cartão entra no SaaS
    - requisitos jurídicos e de Telegram Stars revisados
  evidence_required:
    - ADR
    - threat model
    - diagrama de fluxo
    - contratos versionados
```
