# Caddy e entrada HTTP

Caddy termina TLS, redireciona HTTP e aplica headers. Portas internas não devem
ser públicas. Rotas de webhook permanecem HTTPS e acessíveis.

## Baseline PHP da Wave 0

Conforme `ADR-014-caddy-php-fpm-topology.md`, Caddy é o servidor HTTP, serve os
arquivos estáticos de `public/` e encaminha scripts PHP por FastCGI ao PHP-FPM em
`app:9000`. A configuração usa `root`, `php_fastcgi` e `file_server`.

`reverse_proxy app:9000` é proibido porque PHP-FPM fala FastCGI, não HTTP. Nginx
não integra esta topologia.

Caddy recebe acesso somente ao conteúdo de `public/`; PHP-FPM recebe a aplicação
completa. Se cada container enxergar `public/` em um caminho diferente, a opção
`root` do transporte de `php_fastcgi` deve informar o caminho visto pelo upstream,
mantendo o filename FastCGI coerente sem compartilhar toda a aplicação com Caddy.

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
- Caddy php_fastcgi: https://caddyserver.com/docs/caddyfile/directives/php_fastcgi
- Caddy root: https://caddyserver.com/docs/caddyfile/directives/root
- Caddy file_server: https://caddyserver.com/docs/caddyfile/directives/file_server
- Prometheus: https://prometheus.io/docs/
- OpenTelemetry: https://opentelemetry.io/docs/
- OpenTelemetry PHP: https://opentelemetry.io/docs/languages/php/

A documentação oficial prevalece para comportamento e sintaxe técnica.
