# 014 — Template de tarefa

```yaml
task:
  id: TKT-003
  title: Implementar consumo atômico de ticket
  objective: Garantir uso único sob concorrência
  epic: EPIC-TICKETS
  wave: 4
  status: PLANNED
  change_type:
    - domain
    - backend
  skill: backend-engineer
  reviewers:
    - domain-architect
    - database-engineer
    - qa-engineer
  dependencies:
    hard: [TKT-001]
    soft: [TKT-002]
    review: []
  required_docs:
    - docs/02-domain/011-ticket.md
  evidence:
    facts:
      - source: docs/02-domain/011-ticket.md
        supports: consumo único do ticket
    unknowns: []
  scope:
    in: [caso de uso e persistência do resgate]
    out: [interface administrativa]
  contracts_affected:
    - TicketRedeemed@v1
  adr_required: false
  security:
    - tenant isolation
    - authorization
  observability:
    - contador de resgates duplicados
  rollback:
    strategy: mudança aditiva; desativar consumidor
  acceptance:
    - one successful redemption
    - duplicate request is idempotent
    - concurrent request cannot double consume
    - tenant isolation tested
  evidence_required:
    - testes executados com resultado
    - arquivos alterados
    - documentação atualizada ou justificativa
```

## Regras de prontidão

Uma tarefa só muda para `READY` quando não possui `unknowns` bloqueadores, todos os IDs existem, os critérios são verificáveis e as hard dependencies estão `DONE`.

Uma tarefa só muda para `DONE` após aceite, revisão, testes e evidências. O agente não pode inferir conclusão pela existência de código.
