# Docker Compose

Compose é a orquestração inicial. Serviços sugeridos: caddy, app, horizon, scheduler, postgres, redis e observabilidade. Usar healthcheck e service_healthy quando readiness da dependência for necessária.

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
