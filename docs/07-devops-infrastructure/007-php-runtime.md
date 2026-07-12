# Runtime PHP

Produção usa versão suportada, OPcache, limites explícitos, logs em stdout/stderr e display_errors desativado. Octane só entra após revisão de estado em memória e contexto multi-tenant.

## Baseline da Wave 0

`ADR-012-php-runtime-image.md` define imagem PHP 8.4 FPM Bookworm multi-stage e
execução non-root. A implementação deve testar writable paths, PID, stdout/stderr,
healthcheck e graceful shutdown sem `chmod 777` ou retorno a root no runtime.

## Referências oficiais
- Docker: https://docs.docker.com/
- Docker Compose: https://docs.docker.com/compose/
- Kubernetes Deployments: https://kubernetes.io/docs/concepts/workloads/controllers/deployment/
- Kubernetes Probes: https://kubernetes.io/docs/concepts/workloads/pods/probes/
- Laravel 13 Deployment: https://laravel.com/docs/13.x/deployment
- Laravel 13 Queues: https://laravel.com/docs/13.x/queues
- Laravel 13 Horizon: https://laravel.com/docs/13.x/horizon
- Laravel 13 Scheduler: https://laravel.com/docs/13.x/scheduling
- PostgreSQL Backup: https://www.postgresql.org/docs/current/backup.html
- PostgreSQL pg_dump: https://www.postgresql.org/docs/current/app-pgdump.html
- PostgreSQL PITR: https://www.postgresql.org/docs/current/continuous-archiving.html
- Redis Persistence: https://redis.io/docs/latest/operate/oss_and_stack/management/persistence/
- Caddy reverse_proxy: https://caddyserver.com/docs/caddyfile/directives/reverse_proxy
- Prometheus: https://prometheus.io/docs/
- OpenTelemetry: https://opentelemetry.io/docs/
- OpenTelemetry PHP: https://opentelemetry.io/docs/languages/php/

A documentação oficial prevalece para comportamento e sintaxe técnica.
