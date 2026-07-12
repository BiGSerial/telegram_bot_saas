# ADR-008-container-orchestration

## Status
Aceito em 2026-07-11 pela FND-002

## Contexto

A Wave 0 exige bootstrap reproduzível com aplicação, Caddy, PostgreSQL e Redis.
O roadmap exclui Kubernetes obrigatório do MVP. Execução manual de containers
não fornece o contrato declarativo e a ordenação por health necessários ao gate.

## Decisão
Adotar Docker Compose inicialmente. Kubernetes será reavaliado quando houver necessidade comprovada de múltiplos nós, autoscaling, HA ou padronização cloud.

## Aplicabilidade

- Wave 0: Compose para ambiente local e validação do bootstrap.
- Produção: a topologia será revisada no gate de production readiness.
- Kubernetes: fora do MVP até que um dos gatilhos da decisão seja demonstrado.

## Evidência

- `docs/09-delivery-roadmap/004-wave-0-foundation.md`
- `docs/07-devops-infrastructure/004-docker-compose.md`
- https://docs.docker.com/compose/ (consultada em 2026-07-11)
