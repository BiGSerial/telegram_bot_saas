# FND-004 — Criar runtime PHP e infraestrutura local reproduzível

```yaml
task:
  id: FND-004
  title: Criar runtime PHP e infraestrutura local reproduzível
  objective: >-
    Implementar e provar um runtime PHP-FPM containerizado, non-root e
    reproduzível, além da composição local mínima com Caddy, PostgreSQL e Redis,
    materializando ADR-008, ADR-012 e a baseline técnica da Wave 0 sem antecipar
    CI, produção ou capacidades da Wave 1.
  epic: EPIC-000-foundation
  wave: 0
  status: READY
  change_type: [infrastructure, build, backend, security, documentation]
  skill: docker-platform-engineer
  reviewers:
    - devops-architect
    - application-security-engineer
    - backend-reviewer
    - database-operations-engineer
    - qa-engineer
    - documentation-engineer
  dependencies:
    hard: [FND-001, FND-002, FND-003]
    soft: []
    review: []
  context:
    facts:
      - source: backlog/tasks/wave-00/FND-001-validate-project-baseline.md
        supports: baseline original foi inventariada e está DONE
      - source: backlog/tasks/wave-00/FND-002-fix-foundation-decisions-and-versions.md
        supports: versões, Compose, runtime PHP, serviços e observabilidade foram aprovados e a tarefa está DONE
      - source: backlog/tasks/wave-00/FND-003-create-minimal-reproducible-laravel-bootstrap.md
        supports: Laravel 13, lockfile, comandos, health e logging seguro existem e a tarefa está DONE
      - source: docs/decisions-recommended/ADR-008-container-orchestration.md
        supports: Docker Compose é a orquestração inicial aceita
      - source: docs/decisions-recommended/ADR-012-php-runtime-image.md
        supports: imagem própria PHP-FPM Bookworm multi-stage e non-root é obrigatória
      - source: docs/07-devops-infrastructure/045-wave-0-technical-baseline.md
        supports: imagens e digests exatos, serviços, comandos e limites da Wave 0
      - source: config/database.php
        supports: skeleton usa REDIS_CLIENT=phpredis como default, sem constituir aprovação arquitetural
    inferences:
      - statement: cliente Redis e topologia HTTP precisam ser decididos antes de editar Dockerfile, Composer e Caddyfile
        based_on:
          - config/database.php
          - docs/07-devops-infrastructure/006-caddy-reverse-proxy.md
          - docs/07-devops-infrastructure/045-wave-0-technical-baseline.md
    assumptions: []
    unknowns: []
  required_docs:
    - backlog/inventory.md
    - backlog/tasks/wave-00/FND-001-validate-project-baseline.md
    - backlog/tasks/wave-00/FND-002-fix-foundation-decisions-and-versions.md
    - backlog/tasks/wave-00/FND-003-create-minimal-reproducible-laravel-bootstrap.md
    - docs/04-backend/001-backend-stack.md
    - docs/04-backend/019-security-secrets.md
    - docs/04-backend/021-migrations-and-seeding.md
    - docs/04-backend/022-observability.md
    - docs/06-security-privacy/021-security-logging.md
    - docs/07-devops-infrastructure/001-operational-architecture.md
    - docs/07-devops-infrastructure/002-environments.md
    - docs/07-devops-infrastructure/003-docker-images.md
    - docs/07-devops-infrastructure/004-docker-compose.md
    - docs/07-devops-infrastructure/005-container-healthchecks.md
    - docs/07-devops-infrastructure/006-caddy-reverse-proxy.md
    - docs/07-devops-infrastructure/007-php-runtime.md
    - docs/07-devops-infrastructure/008-laravel-production.md
    - docs/07-devops-infrastructure/009-postgresql-topology.md
    - docs/07-devops-infrastructure/012-redis-architecture.md
    - docs/07-devops-infrastructure/013-redis-persistence.md
    - docs/07-devops-infrastructure/027-observability-architecture.md
    - docs/07-devops-infrastructure/032-health-readiness-liveness.md
    - docs/07-devops-infrastructure/045-wave-0-technical-baseline.md
    - docs/decisions-recommended/ADR-008-container-orchestration.md
    - docs/decisions-recommended/ADR-009-observability.md
    - docs/decisions-recommended/ADR-011-initial-ci-platform.md
    - docs/decisions-recommended/ADR-012-php-runtime-image.md
    - docs/09-delivery-roadmap/004-wave-0-foundation.md
    - README.md
  evidence:
    facts:
      - source: docs/07-devops-infrastructure/045-wave-0-technical-baseline.md
        supports: versões, digests, serviços, runtime non-root e comandos foram aprovados
      - source: docs/decisions-recommended/ADR-008-container-orchestration.md
        supports: Compose é a orquestração inicial aceita
      - source: docs/decisions-recommended/ADR-012-php-runtime-image.md
        supports: runtime PHP próprio, multi-stage, Bookworm e non-root é obrigatório
      - source: backlog/tasks/wave-00/FND-003-create-minimal-reproducible-laravel-bootstrap.md
        supports: bootstrap Laravel e logging seguro estão DONE e devem ser preservados
    unknowns: []
  decisions_inherited:
    application: Laravel 13 com PHP 8.4 e instalação por composer.lock
    php_image: php:8.4.22-fpm-bookworm@sha256:d39ec536545f1f698dc971cd2a0a77424867a27a992dd43b8e82d5cf112b02cb
    image_strategy: imagem própria multi-stage; build separado do runtime; final non-root
    postgres_image: postgres:18.4-bookworm@sha256:d9c83446333daec3f0588cc709adb80c26090b7f9f0f7ec8d43c243385d79818
    redis_image: redis:8.4.4-trixie@sha256:ac5c39529eb8b3e41318154581dad015b1f414e63d532f9318d25409a47f8451
    caddy_image: caddy:2.11.4-alpine@sha256:5f5c8640aae01df9654968d946d8f1a56c497f1dd5c5cda4cf95ab7c14d58648
    orchestration: Docker Compose conforme ADR-008
    commands: Makefile como fachada; Composer scripts como fonte dos comandos PHP
    node: ausente; nenhum estágio frontend, npm ou Vite na Wave 0
    observability: logs seguros e health/readiness; sem OTel, Prometheus ou stack externa
    ci: GitHub Actions aprovado, porém implementação explicitamente fora desta tarefa
    redis_client: PhpRedis conforme ADR-013; Predis fora da baseline inicial
    http_topology: Caddy serve public/ e encaminha FastCGI para PHP-FPM conforme ADR-014
    public_directory: Caddy acessa somente public/; PHP-FPM acessa a aplicação completa
  open_decisions:
    - id: OPEN-FND004-REDIS-CLIENT
      status: RESOLVED
      question: Selecionar phpredis ou Predis como cliente Redis da Foundation.
      prior_evidence: >-
        config/database.php possui default phpredis do skeleton, composer.lock apenas
        referencia Predis como integração opcional, e nenhuma decisão canônica
        seleciona um cliente. A escolha altera extensão compilada, Composer e imagem.
      alternatives: [phpredis, predis]
      decision_required_before: implementação do estágio de extensões e smoke test Redis
      decision: >-
        Usar a extensão nativa PhpRedis. Predis permanece fora da baseline inicial;
        qualquer troca futura exige revisão do ADR-013 e análise de impacto.
      decided_by: owner em 2026-07-12
      evidence: >-
        A documentação oficial do Laravel 13 recomenda instalar e usar PhpRedis,
        registra Predis como alternativa quando a extensão não pode ser instalada e
        usa phpredis como cliente padrão. O runtime próprio aprovado em ADR-012
        permite instalar a extensão sem adicionar predis/predis ao Composer.
      adr_required: true
      adr: docs/decisions-recommended/ADR-013-redis-client.md
    - id: OPEN-FND004-HTTP-TOPOLOGY
      status: RESOLVED
      question: >-
        Definir se Caddy serve public/ e encaminha FastCGI diretamente ao PHP-FPM,
        ou qual outra camada HTTP aprovada assume essas responsabilidades.
      prior_evidence: >-
        docs/07-devops-infrastructure/006-caddy-reverse-proxy.md registra somente
        reverse proxy e headers; a baseline diz HTTP/FastCGI conforme desenho futuro.
        Não há definição inequívoca de public/index.php, FastCGI ou servidor HTTP.
      alternatives:
        - Caddy serve public/ e usa php_fastcgi para PHP-FPM
        - camada HTTP distinta formalmente aprovada
      forbidden_implicit_choice: adicionar nginx ou usar reverse_proxy HTTP contra PHP-FPM
      decision_required_before: Caddyfile, mounts, portas, healthcheck e Compose
      decision: >-
        Usar Caddy com root, php_fastcgi e file_server, encaminhando FastCGI para
        PHP-FPM app:9000. Não usar reverse_proxy HTTP contra PHP-FPM e não adicionar
        Nginx. Caddy recebe somente public/; PHP-FPM recebe a aplicação completa.
        Se os roots diferirem, o root do upstream deve ser declarado no transporte
        php_fastcgi para manter SCRIPT_FILENAME coerente.
      decided_by: owner em 2026-07-12
      evidence: >-
        A documentação oficial do Caddy define php_fastcgi para aplicações PHP e
        recomenda seu uso com root e file_server; a opção root do transporte cobre
        o caso em que o upstream FastCGI enxerga outro caminho de filesystem.
      adr_required: true
      adr: docs/decisions-recommended/ADR-014-caddy-php-fpm-topology.md
  php_extensions_audit:
    runtime_required:
      - core/extensões exigidas pelo Laravel 13 verificadas contra composer check-platform-reqs
      - pdo_pgsql para PostgreSQL
      - opcache para runtime não-development
      - extensão nativa PhpRedis conforme ADR-013
    build_only:
      - compiladores, headers e bibliotecas -dev necessários às extensões selecionadas
    development_test_only:
      - extensões exigidas por PHPUnit/PHPStan/Pint e dependências dev, comprovadas por Composer
    rule: nenhuma extensão entra por hábito; cada uma deve possuir consumidor e probe
  scope:
    in:
      - Dockerfile multi-stage e contexto de build mínimo
      - configuração PHP-FPM/PHP necessária ao runtime non-root
      - Compose mínimo para caddy, app, postgres e redis
      - configuração Caddy somente após decisão de topologia
      - ambiente local seguro e .env.example sem valores reais
      - Make targets build, up, down, restart, logs, ps, shell, migrate, test e validate
      - documentação de bootstrap local reproduzível
      - probes operacionais de permissões, UID/GID, health, logs e SIGTERM
    out:
      - GitHub Actions, deploy, registry, publicação de imagem, Kubernetes ou cloud
      - TLS público, certificado público, domínio real ou infraestrutura de produção
      - OpenTelemetry, Prometheus, Grafana ou stack externa de logs
      - Horizon, workers, scheduler operacional, filas ou jobs de negócio
      - autenticação, tenancy, users, bots, chats, plans, tickets, subscriptions, memberships ou Telegram Gateway
  expected_areas:
    - Dockerfile
    - .dockerignore
    - compose.yaml
    - docker/php/
    - docker/caddy/
    - .env.example
    - Makefile
    - README.md
    - config/database.php
    - config/cache.php
    - config/queue.php
    - tests/ ou scripts de probes estritamente técnicos
  deliverables:
    - imagem PHP 8.4.22 FPM Bookworm multi-stage, reproduzível e non-root
    - imagem final sem Composer, toolchain, caches, .env ou secrets desnecessários
    - Compose local mínimo com imagens fixadas por versão completa e digest
    - PostgreSQL saudável com volume e credencial exclusivamente local
    - Redis saudável sem workers, Horizon ou convenção de fila
    - Caddy local operacional conforme topologia previamente decidida
    - health/readiness e graceful shutdown comprovados
    - Makefile e README atualizados sem duplicar comandos PHP
  service_boundaries:
    app:
      responsibility: executar PHP-FPM e comandos Laravel
      ports: nenhuma publicada diretamente por padrão
      writable_paths: [storage/, bootstrap/cache/, caminho de PID aprovado]
      health: processo PHP-FPM responsivo, separado do GET /up
    postgres:
      responsibility: banco transacional local da aplicação
      exposure: rede Compose apenas por padrão
      volume: persistente e nomeado
      health: pg_isready com usuário e database locais
      schema: somente tabela técnica migrations; nenhum schema Wave 1
    redis:
      responsibility: conexão técnica Foundation para cache/locks quando habilitada
      exposure: rede Compose apenas por padrão
      persistence: decidir configuração operacional conforme docs/013 sem inventar uso de domínio
      health: redis-cli ping sem expor credencial em logs
    caddy:
      responsibility: única entrada HTTP publicada no host local
      exposure: bind local documentado; PostgreSQL, Redis e FPM permanecem internos
      tls: sem domínio real ou certificado público
      health: verificar processo/proxy e GET /up sem aprofundar dependências
  security:
    - nenhum secret real em Dockerfile, Compose, layers, history, build args ou arquivos versionados
    - APP_KEY gerada localmente; credenciais locais claramente não-produtivas
    - imagem e composição inspecionadas com sentinelas sintéticas
    - runtime non-root, sem chmod 777, privileged, host network ou fallback para root
    - somente Caddy publica porta por padrão; banco, Redis e FPM internos
    - logs preservam allowlist, minimização e redaction da FND-003
  observability:
    - aplicação, PHP-FPM e Caddy escrevem em stdout/stderr sem diretório root-only
    - /up permanece liveness rasa da aplicação
    - health de FPM, PostgreSQL, Redis e Caddy é separado
    - readiness Compose usa service_healthy somente onde dependência real exigir
    - nenhum payload integral, header Authorization, cookie ou secret em logs padrão
  rollback:
    strategy: >-
      Remover somente artefatos de runtime/composição e reverter em conjunto
      configurações de ambiente, Makefile e documentação; não alterar o bootstrap
      Laravel aprovado nem apagar volumes automaticamente.
  tests_expected:
    - docker build --no-cache conclui usando pins aprovados
    - docker compose config resolve sem warning de variável ou secret materializado
    - docker compose up -d aguarda serviços saudáveis
    - inspeção de RepoDigests/base labels comprova pins aprovados
    - composer install usa composer.lock no build e composer check-platform-reqs passa no runtime
    - Composer, compiladores, headers e caches de build estão ausentes da imagem final
    - id -u e id -g do processo/app são não-zero e documentados
    - nenhum processo PHP-FPM runtime executa como root
    - storage/ e bootstrap/cache/ são graváveis pelo app e não world-writable
    - PID do FPM fica em caminho gravável aprovado
    - logs de app/FPM/Caddy chegam a docker logs sem root e sem sentinelas
    - health do FPM falha quando FPM para e recupera quando retorna
    - pg_isready e redis-cli ping comprovam health dos serviços
    - somente porta HTTP local aprovada aparece publicada
    - GET /up pelo Caddy retorna sucesso sem diagnosticar PostgreSQL/Redis
    - php artisan migrate --force em PostgreSQL cria somente migrations
    - conexão Redis definida após decisão é comprovada sem Horizon, worker ou job
    - docker stop envia SIGTERM e FPM encerra graciosamente dentro do timeout documentado
    - rebuild limpo mantém versões/digests e comportamento comprovado
    - make build/up/down/restart/logs/ps/shell/migrate/test/validate delegam corretamente
    - php artisan test, Pint, PHPStan/Larastan e validador agêntico continuam passando
  acceptance:
    - todas as OPEN DECISIONS bloqueadoras foram formalmente resolvidas antes da implementação
    - imagem PHP materializa ADR-012 e referências imutáveis da baseline
    - separação build/runtime e ausência de ferramentas exclusivas de build são comprovadas
    - runtime PHP-FPM inteiro é non-root com UID/GID, paths, PID, logs, health e SIGTERM verificados
    - Compose materializa ADR-008 com app, Caddy, PostgreSQL e Redis mínimos
    - serviços usam rede, volumes, environment, health e dependências documentados
    - PostgreSQL e Redis não publicam portas por padrão
    - PostgreSQL executa migrations Foundation sem schema Wave 1
    - Redis conecta pelo cliente aprovado sem filas de negócio
    - Caddy serve a aplicação pela topologia aprovada e /up responde
    - logs seguros da FND-003 permanecem ativos em container
    - Makefile permanece fachada e Composer scripts permanecem fonte PHP
    - cópia limpa reproduz build, setup, up, health, migrate, validate e shutdown
    - nenhum artefato ou capacidade fora do escopo foi criado
    - revisão independente multidisciplinar registrada
  evidence_required:
    - comandos, exit codes e outputs dos probes operacionais
    - imagens, tags, digests, layers, UID/GID e processos inspecionados
    - permissões e writable paths inspecionados
    - health, readiness, logs e SIGTERM reproduzidos
    - tabelas PostgreSQL listadas após migration
    - portas/redes/volumes e Compose efetivo inspecionados
    - varredura de sentinelas em arquivos, history, inspect e logs
    - arquivos alterados e documentação atualizada
  risks:
    - topologia HTTP ambígua pode produzir proxy HTTP inválido contra FastCGI
    - cliente Redis não aprovado pode alterar supply chain e estratégia de extensões
    - ownership incorreto pode induzir root ou permissões amplas
    - bind mounts podem mascarar ownership e artefatos da imagem
    - depends_on não substitui readiness real da aplicação
    - healthcheck privilegiado ou profundo pode acoplar liveness a PostgreSQL/Redis
    - pins por digest exigem atualização ativa para receber patches
    - logs de Caddy/FPM podem contornar a política da aplicação se não forem minimizados
```

## Refinement evidence

- refined_at: `2026-07-11`
- orchestrator: `Orchestrator`
- dependency_status: `FND-001 DONE; FND-002 DONE; FND-003 DONE`
- additional_hard_dependencies: `none`
- readiness_result: `BLOCKED_BY_OPEN_DECISIONS`
- implementation_performed: `false`
