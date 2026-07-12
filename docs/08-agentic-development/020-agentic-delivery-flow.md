# 020 — Fluxo de entrega agêntica

```mermaid
flowchart TD
    Backlog --> Analyze
    Analyze --> TaskContract
    TaskContract --> SelectSkills
    SelectSkills --> DomainReview
    DomainReview --> Implement
    Implement --> Tests
    Tests --> SpecialistReview
    SpecialistReview --> Integrate
    Integrate --> Docs
    Docs --> Done
```

## Gate

O fluxo pode retornar para qualquer etapa.

## Mudança arquitetural

Interromper implementação e criar ADR antes de consolidar a nova estrutura.

## Regra

O agente deve otimizar para uma mudança correta e revisável, não para uma demonstração impressionante.
