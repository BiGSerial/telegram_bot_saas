# ADR-009-observability

## Status
Aceito com adoção faseada em 2026-07-11 pela FND-002

## Contexto

A Wave 0 exige health endpoints e logging estruturado, enquanto instrumentação,
métricas, dashboards e alertas completos pertencem ao amadurecimento operacional
posterior. Instalar toda a stack antes de existirem fluxos instrumentáveis amplia
o bootstrap sem evidência de necessidade.

## Decisão
Adotar OpenTelemetry como camada de instrumentação e Prometheus para métricas operacionais, com governança de cardinalidade e retenção.

## Aplicabilidade por fase

- Wave 0: logs JSON em stdout/stderr, correlação mínima e endpoints separados de
  liveness/readiness. Logs usam allowlist de campos, minimização e redaction
  obrigatória conforme `docs/06-security-privacy/021-security-logging.md` e a
  baseline técnica. Sem SDK/exporter OpenTelemetry e sem Prometheus/Grafana.
- Waves funcionais: instrumentação acompanha fluxos críticos quando houver
  consumidor e critério de aceite.
- Production readiness: Prometheus, dashboards, alertas, retenção e tracing são
  avaliados e ativados conforme o gate operacional.

O adiamento de componentes não rejeita a decisão tecnológica; impede apenas que
ela seja implementada antes de existir escopo verificável.

## Segurança de logs na Wave 0

- proibir tokens Telegram, Authorization, cookies, sessão, CSRF, secrets,
  passwords, tickets em texto claro, webhook secrets e payloads externos
  integrais;
- não permitir identificadores de usuário, tenant, ticket ou Telegram por
  padrão;
- sanitizar exceptions, headers e payloads antes de serializar;
- provar com teste automatizado de valores sentinela que redaction ocorre antes
  da emissão do log.

## Evidência

- `docs/09-delivery-roadmap/004-wave-0-foundation.md`
- `docs/07-devops-infrastructure/027-observability-architecture.md`
- https://opentelemetry.io/docs/ (consultada em 2026-07-11)
- https://prometheus.io/docs/ (consultada em 2026-07-11)
