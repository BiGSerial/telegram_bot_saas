# Redis

Redis atende filas, cache, locks, rate limit e eventualmente sessões. Definir maxmemory, eviction, persistência, volume e métricas. Redis não é a fonte definitiva do domínio.

## Cliente da Foundation

Conforme `ADR-013-redis-client.md`, a aplicação usa a extensão nativa PhpRedis.
Predis e a dependência Composer `predis/predis` ficam fora da baseline inicial.
Qualquer troca de cliente exige revisão da decisão e análise de impacto no runtime,
configuração, supply chain e testes.

Esta escolha habilita somente a conexão técnica da Foundation. Não autoriza filas
de negócio, workers, Horizon, nomes de filas ou capacidades da Wave 1.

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
- Laravel 13 Redis: https://laravel.com/docs/13.x/redis
- Caddy reverse_proxy: https://caddyserver.com/docs/caddyfile/directives/reverse_proxy
- Prometheus: https://prometheus.io/docs/
- OpenTelemetry: https://opentelemetry.io/docs/
- OpenTelemetry PHP: https://opentelemetry.io/docs/languages/php/

A documentação oficial prevalece para comportamento e sintaxe técnica.
