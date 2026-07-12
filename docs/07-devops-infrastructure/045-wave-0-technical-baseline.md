# Baseline técnica da Wave 0

## Estado

Baseline de decisões da `FND-002`, consultada em 2026-07-11. As onze decisões
estão fechadas. O owner decidiu explicitamente que o repositório oficial será
hospedado no GitHub e que a plataforma inicial de CI será GitHub Actions.

Este documento decide o bootstrap; ele não declara que os artefatos foram
implementados.

## Política comum de versões

- Imagens devem usar nome legível com versão completa e digest do índice OCI
  multi-arquitetura: `image:version@sha256:digest`.
- O digest deste documento é a baseline inicial, não uma política de
  congelamento. Correções de segurança devem atualizar tag, digest, evidência e
  lock files em mudança revisada.
- `latest`, tags somente de major e tags sem variante de distribuição não são
  aceitas no bootstrap reproduzível.
- As imagens abaixo são Docker Official Images. Nenhuma imagem foi baixada ou
  executada durante esta decisão; os manifests foram consultados com
  `docker buildx imagetools inspect`.

## Matriz executiva

| ID | Decisão | Baseline |
| --- | --- | --- |
| OD-FND-TEST-001 | Framework de testes | PHPUnit; execução canônica por `php artisan test` |
| OD-FND-POSTGRES-001 | PostgreSQL | `postgres:18.4-bookworm@sha256:d9c83446333daec3f0588cc709adb80c26090b7f9f0f7ec8d43c243385d79818` |
| OD-FND-REDIS-001 | Redis | `redis:8.4.4-trixie@sha256:ac5c39529eb8b3e41318154581dad015b1f414e63d532f9318d25409a47f8451` |
| OD-FND-CADDY-001 | Caddy | `caddy:2.11.4-alpine@sha256:5f5c8640aae01df9654968d946d8f1a56c497f1dd5c5cda4cf95ab7c14d58648` |
| OD-FND-PHP-001 | PHP | imagem própria multi-stage baseada em `php:8.4.22-fpm-bookworm@sha256:d39ec536545f1f698dc971cd2a0a77424867a27a992dd43b8e82d5cf112b02cb` |
| OD-FND-NODE-001 | Node.js | ausente da Wave 0; adiado até existir consumidor de assets/UI |
| OD-FND-CI-001 | Plataforma de CI | GitHub Actions; gate de validação da Wave 0, sem deploy |
| OD-FND-ADR008-001 | Orquestração | ADR-008 aceito; Docker Compose inicial |
| OD-FND-OBS-001 | Observabilidade | Wave 0: logs estruturados + liveness/readiness; OTel/Prometheus adiados |
| OD-FND-MIGRATIONS-001 | Migrations padrão | remover schema funcional padrão; manter somente migrations técnicas justificadas |
| OD-FND-COMMANDS-001 | Comandos locais | Makefile como fachada; Composer scripts como fonte dos comandos PHP |

## Decisões detalhadas

### OD-FND-TEST-001 — PHPUnit

- **Necessidade:** fixar um runner para o gate de testes da Wave 0.
- **Decisão:** PHPUnit, executado normalmente por `php artisan test`; o constraint
  exato será materializado e travado pelo bootstrap compatível com Laravel 13.
- **Alternativas:** Pest; suporte simultâneo a ambos.
- **Trade-offs:** PHPUnit evita uma camada DSL e dependência adicional; Pest tem
  sintaxe concisa, mas adiciona pacote e convenção sem requisito de produto.
  Suportar ambos duplica convenções sem benefício no baseline vazio.
- **Compatibilidade:** Laravel 13 documenta suporte nativo a PHPUnit e Pest e
  execução por `php artisan test`; Laravel 13 suporta PHP 8.3–8.5.
- **Impacto Wave 0:** define `phpunit.xml`, testes Unit/Feature e comando de CI
  posterior, sem criar esses arquivos nesta tarefa.
- **Fonte oficial:**
  [Laravel 13 Testing](https://laravel.com/docs/13.x/testing) e
  [Laravel 13 releases](https://laravel.com/docs/13.x/releases), consultadas em
  2026-07-11.
- **ADR:** não; escolha reversível de ferramenta dentro da stack já aprovada.

### OD-FND-POSTGRES-001 — PostgreSQL 18.4 Bookworm

- **Necessidade:** banco fixo e reproduzível para migrations e integração.
- **Decisão:** Docker Official Image `postgres:18.4-bookworm` no digest registrado
  na matriz. Manter major 18 durante a Wave 0 e aplicar minors mediante PR que
  atualize digest e reexecute migrations/integração.
- **Alternativas:** PostgreSQL 17.10; tag `18-bookworm`; Alpine.
- **Trade-offs:** 18.4 é a minor corrente e tem suporte upstream até 2030;
  17.10 reduz novidade mas encurta a janela. Tag de major absorve mudança sem
  revisão. Bookworm favorece previsibilidade de libc e diagnóstico; Alpine é
  menor, mas não é requisito para serviço local.
- **Compatibilidade:** Laravel usa PostgreSQL por driver PDO; nenhuma
  incompatibilidade com Laravel 13/PHP 8.4 foi identificada nas fontes oficiais.
- **Impacto Wave 0:** fixa imagem e layout de volume do PostgreSQL 18; a imagem
  oficial registra `PGDATA` versionado em `/var/lib/postgresql/18/docker`.
- **Fontes oficiais:**
  [PostgreSQL versioning](https://www.postgresql.org/support/versioning/) e
  [Docker Official Image postgres](https://hub.docker.com/_/postgres),
  consultadas em 2026-07-11; manifest consultado no mesmo dia.
- **ADR:** não; versão operacional dentro da decisão PostgreSQL existente.

### OD-FND-REDIS-001 — Redis 8.4.4 Trixie

- **Necessidade:** fixar o serviço de cache/locks/filas da Foundation.
- **Decisão:** Docker Official Image `redis:8.4.4-trixie` no digest da matriz.
  Atualizações de patch exigem atualização explícita do digest e smoke tests de
  conexão, cache e lock.
- **Alternativas:** `redis:8.4`; Redis 8.2; Redis 7.4 Bookworm.
- **Trade-offs:** a tag completa impede avanço silencioso; 8.4.4 é a versão
  oficial disponível verificada. 7.4 oferece base mais antiga, mas não há
  requisito que justifique iniciar uma nova base nela. A variante Bookworm não
  existe para 8.4.4 no registry consultado; Trixie é a variante Debian oficial.
- **Compatibilidade:** o contrato do Laravel 13 usa comandos Redis estáveis
  necessários a cache, locks e filas; cliente PHP será configurado pelo
  bootstrap, sem transformar Redis em fonte do domínio.
- **Impacto Wave 0:** fixa somente o serviço e os smoke tests; nomes de filas de
  negócio permanecem fora do escopo.
- **Fontes oficiais:**
  [Redis Docker installation](https://redis.io/docs/latest/operate/oss_and_stack/install/install-stack/docker/),
  [Redis releases](https://redis.io/release/) e
  [Docker Official Image redis](https://hub.docker.com/_/redis), consultadas em
  2026-07-11; manifest consultado no mesmo dia.
- **ADR:** não; versão operacional dentro da decisão Redis existente.

### OD-FND-CADDY-001 — Caddy 2.11.4 Alpine

- **Necessidade:** fixar o reverse proxy local exigido pela Wave 0.
- **Decisão:** Docker Official Image `caddy:2.11.4-alpine` no digest da matriz,
  sem módulos customizados.
- **Alternativas:** imagem Caddy padrão; tag `2.11-alpine`; build `xcaddy`.
- **Trade-offs:** Alpine é adequado ao binário autocontido e reduz a imagem; a
  imagem padrão agrega pouco ao proxy local. Tag parcial é mutável e `xcaddy`
  amplia supply chain sem módulo requerido.
- **Compatibilidade:** Caddy fala HTTP/FastCGI conforme o desenho que o bootstrap
  documentar; não depende de APIs internas do Laravel ou da versão do PHP.
- **Impacto Wave 0:** define apenas proxy local, headers e health; TLS/webhooks de
  produção continuam fora desta execução.
- **Fontes oficiais:** [Caddy docs](https://caddyserver.com/docs/) e
  [Docker Official Image caddy](https://hub.docker.com/_/caddy), consultadas em
  2026-07-11; manifest consultado no mesmo dia.
- **ADR:** não; versão operacional da entrega já requerida.

### OD-FND-PHP-001 — PHP 8.4.22 FPM Bookworm

- **Necessidade:** tornar web e futuros processos CLI reproduzíveis com a mesma
  runtime suportada.
- **Decisão:** imagem própria multi-stage baseada na Docker Official Image
  `php:8.4.22-fpm-bookworm` no digest da matriz. Composer entra por estágio
  separado e dependências de build não permanecem na imagem final. A imagem
  final deve usar usuário não root, OPcache, logs em stdout/stderr,
  `display_errors=Off` fora de desenvolvimento e extensões verificadas pelo
  bootstrap, incluindo `pdo_pgsql`.
- **Alternativas:** PHP-FPM Alpine; imagem oficial usada diretamente sem build;
  PHP 8.5.
- **Trade-offs:** Bookworm/glibc reduz risco de compatibilidade e facilita
  diagnóstico ao custo de tamanho. Alpine/musl é menor, mas desloca risco para
  extensões. Imagem direta não instala extensões/configuração do projeto. PHP
  8.5 é suportado pelo Laravel 13, mas contraria a baseline documental PHP 8.4.
- **Compatibilidade:** Laravel 13 requer PHP >=8.3 e suporta 8.3–8.5; PHP 8.4
  possui suporte de segurança upstream até 2028.
- **Impacto Wave 0:** especifica a base de FND posterior; nenhum Dockerfile foi
  criado aqui.
- **Fontes oficiais:** [Laravel 13 releases](https://laravel.com/docs/13.x/releases),
  [Laravel deployment](https://laravel.com/docs/13.x/deployment),
  [PHP supported versions](https://www.php.net/supported-versions.php) e
  [Docker Official Image php](https://hub.docker.com/_/php), consultadas em
  2026-07-11; manifest consultado no mesmo dia.
- **ADR:** sim; formalizada em `ADR-012-php-runtime-image.md`. A baseline decide
  a versão; o ADR registra a estratégia estrutural e suas consequências; a
  implementação pertence a uma futura tarefa de runtime.

#### Critérios verificáveis do runtime non-root

A futura tarefa de bootstrap/runtime deve provar todos os itens abaixo:

- PHP-FPM inicia e permanece executando como usuário não root;
- `storage/` e `bootstrap/cache/` são graváveis pelo usuário da aplicação e não
  são world-writable;
- PID, quando aplicável, usa caminho gravável sem elevação de privilégio;
- logs chegam a stdout/stderr sem arquivo ou diretório que exija root;
- healthcheck fica healthy com o processo non-root e unhealthy quando o FPM não
  responde;
- `SIGTERM` produz graceful shutdown dentro do timeout documentado;
- imagem/configuração não usa `chmod 777`;
- entrypoint, Compose e runtime não mudam para root como correção improvisada;
- testes devem inspecionar UID/GID efetivos e permissões dos writable paths.

### OD-FND-NODE-001 — Node.js ausente da Wave 0

- **Necessidade:** evitar dependência sem consumidor no bootstrap.
- **Decisão:** não instalar Node.js, npm, Vite ou serviço Node na Wave 0. A
  decisão de versão volta a ser feita quando a primeira tarefa com assets/UI
  tiver contrato READY.
- **Alternativas:** estágio de build isolado; serviço Node local; Node no runtime
  PHP.
- **Trade-offs:** adiar reduz superfície, downloads e CI. Um estágio isolado será
  apropriado quando houver assets. Node no runtime mistura responsabilidades.
- **Compatibilidade:** Laravel documenta Vite para assets, mas a Wave 0 não exige
  build frontend; endpoints e testes PHP não dependem de Node.
- **Impacto Wave 0:** nenhum `package.json` ou build frontend no bootstrap.
- **Fonte oficial:** [Laravel 13 Vite](https://laravel.com/docs/13.x/vite),
  consultada em 2026-07-11.
- **ADR:** não; decisão de escopo reversível.

### OD-FND-CI-001 — GitHub Actions

- **Necessidade:** escolher onde executar o gate inicial.
- **Decisão humana:** o owner declarou em 2026-07-11 que o repositório oficial
  será hospedado no GitHub e a plataforma inicial de CI será GitHub Actions.
- **Decisão técnica:** GitHub Actions executará somente o gate de validação da
  Wave 0 em `pull_request` e push na branch principal. Deploy, publicação de
  imagem e credenciais de ambiente permanecem fora desta fase.
- **Gate inicial:** instalação reproduzível por lock files; validação da base
  agêntica; formatter em modo check; análise estática; testes unitários/feature;
  migrations e smoke tests de PostgreSQL/Redis quando os respectivos artefatos
  existirem; build da imagem e validação de Compose quando forem introduzidos;
  audit de dependências e scan de secrets. Falha em qualquer etapa bloqueia.
- **Segurança:** permissões do `GITHUB_TOKEN` em read-only por padrão; elevar
  apenas por job justificado; nenhuma credencial em eventos de forks; actions de
  terceiros fixadas por SHA completo e revisadas; concorrência deve cancelar
  execução obsoleta do mesmo PR; secrets não são necessários no gate da Wave 0.
- **Alternativas:** GitLab CI, Bitbucket Pipelines ou pipeline agnóstico. Foram
  descartadas porque a decisão explícita do owner fixa GitHub como hospedagem e
  GitHub Actions reduz integração externa para o gate inicial.
- **Trade-offs:** integração nativa reduz configuração e credenciais, mas cria
  dependência do GitHub. Pin por SHA melhora imutabilidade e exige rotina de
  atualização. Serviços efêmeros simplificam isolamento de testes, mas aumentam
  tempo do pipeline.
- **Compatibilidade:** a matriz deve executar PHP 8.4 e os mesmos comandos
  canônicos locais; Node.js não entra enquanto não houver consumidor na Wave 0.
- **Impacto Wave 0:** autoriza um workflow futuro em `.github/workflows/`, mas
  nenhum workflow é criado pela FND-002.
- **Fontes:** decisão explícita do owner em 2026-07-11;
  [GitHub Actions documentation](https://docs.github.com/actions) e
  [GitHub Actions secure use](https://docs.github.com/en/actions/reference/security/secure-use),
  consultadas em 2026-07-11.
- **ADR:** sim; formalizada em `ADR-011-initial-ci-platform.md`.

### OD-FND-ADR008-001 — ADR-008 aceito

- **Necessidade:** formalizar a orquestração inicial.
- **Decisão:** aceitar Docker Compose para local e baseline inicial. Kubernetes
  permanece condicionado aos gatilhos já documentados.
- **Alternativas:** Kubernetes inicial; execução manual de containers; scripts
  sem orquestrador.
- **Trade-offs:** Compose atende bootstrap multi-serviço com menor carga
  operacional. Kubernetes antecipa complexidade fora do MVP. Execução manual
  reduz reprodutibilidade.
- **Impacto Wave 0:** autoriza a tarefa posterior a criar Compose e health-based
  dependency ordering, mas não cria esses artefatos aqui.
- **Fonte oficial:** [Docker Compose](https://docs.docker.com/compose/), consultada
  em 2026-07-11, além da arquitetura local do projeto.
- **ADR:** sim; o próprio ADR-008 foi atualizado para `Aceito`.

### OD-FND-OBS-001 — Limite de observabilidade

- **Necessidade:** cumprir Wave 0 sem antecipar a stack operacional da Wave 8.
- **Decisão:** Wave 0 inclui logs JSON estruturados em stdout/stderr, correlação
  mínima e endpoints separados de liveness/readiness para aplicação,
  PostgreSQL e Redis. SDK/exporter OpenTelemetry, Prometheus, Grafana,
  dashboards, alertas e tracing distribuído ficam fora da Wave 0.
- **Alternativas:** instrumentação OTel mínima agora; stack Prometheus completa;
  nenhum sinal operacional.
- **Trade-offs:** logs+health satisfazem o gate e permitem diagnóstico básico.
  OTel/Prometheus agora ampliariam dependências antes de fluxos instrumentáveis;
  nenhum sinal contradiz entregas explícitas da Wave 0.
- **Impacto Wave 0:** estabelece contrato de sinais, não implementação.
- **Contrato seguro de logging:** aplica integralmente a subseção abaixo e
  `docs/06-security-privacy/021-security-logging.md`.
- **Fontes oficiais:** [Laravel deployment health route](https://laravel.com/docs/13.x/deployment),
  [OpenTelemetry](https://opentelemetry.io/docs/) e
  [Prometheus](https://prometheus.io/docs/), consultadas em 2026-07-11.
- **ADR:** sim; ADR-009 foi aceito com adoção faseada e este limite explícito.

#### Contrato mínimo de logging da Wave 0

- **Allowlist inicial:** `timestamp`, `environment`, `level`, `message`,
  `service`, `request_id`, `correlation_id`, `trace_id`, `span_id`, `job`,
  `queue`, `duration`, `status_code` e `error_class`.
- Identificadores de usuário, tenant, ticket ou Telegram não entram por padrão.
  Inclusão futura exige necessidade operacional documentada, minimização e
  revisão de privacidade.
- **Proibido registrar:** Telegram bot tokens, cabeçalho `Authorization`,
  cookies, identificadores de sessão, CSRF tokens, secrets, passwords, ticket
  codes em texto claro, webhook secrets, payload externo integral sem
  sanitização ou dados pessoais sem necessidade operacional documentada.
- Redaction é obrigatória antes da serialização e do envio ao handler. Chaves
  sensíveis conhecidas devem ser substituídas por marcador constante; não se
  deve preservar prefixo/sufixo do segredo no log técnico.
- Payloads externos usam allowlist e sanitização; o payload original não é
  contexto automático de log.
- Exceptions registram `error_class`, mensagem sanitizada e correlação. Stack
  trace só pode seguir para ambiente/controlador autorizado após passar pelo
  mesmo redactor; request bodies e headers não são anexados automaticamente.
- Teste automatizado deve injetar valores sentinela em headers, cookies,
  sessão, CSRF, bot token, webhook secret, ticket e payload externo, provocar
  log/exception e provar que nenhum sentinela aparece na saída capturada.
- Auditoria de negócio permanece separada dos logs técnicos.

### OD-FND-MIGRATIONS-001 — Somente migrations técnicas justificadas

- **Necessidade:** provar o runner sem antecipar Identity/Tenancy.
- **Decisão:** remover do bootstrap migrations funcionais padrão, incluindo
  `users` e reset de senha. Manter apenas migrations técnicas que tenham
  consumidor na Wave 0 e justificativa no contrato; a migration table gerida
  pelo framework não é schema de domínio. Cache/jobs em banco não são criados
  porque Redis é a baseline. O gate pode ser provado por uma migration técnica
  mínima explicitamente documentada, sem entidade de negócio.
- **Alternativas:** manter todos os defaults; remover todas as migrations; manter
  seletivamente defaults de cache/jobs.
- **Trade-offs:** remoção evita contrato prematuro. Manter defaults cria schema de
  Wave 1 e duplica Redis. Zero migrations não prova adequadamente o gate.
- **Impacto Wave 0:** orienta o bootstrap sem definir tenant, user, role ou
  qualquer regra da Wave 1.
- **Fonte oficial:** [Laravel 13 migrations](https://laravel.com/docs/13.x/migrations),
  consultada em 2026-07-11, e documentação de sequência do projeto.
- **ADR:** não; aplicação da política de migrations existente.

### OD-FND-COMMANDS-001 — Makefile + Composer scripts

- **Necessidade:** oferecer comandos estáveis para pessoas e CI.
- **Decisão:** Makefile é a fachada canônica de alto nível (`make up`, `make
  down`, `make test`, `make analyse`, `make format-check`, `make validate`);
  scripts Composer são a fonte única dos comandos PHP de teste, análise e
  formatter. Targets Make delegam a Composer/Compose, sem duplicar flags.
- **Alternativas:** somente Composer; somente Makefile; ambos duplicados.
- **Trade-offs:** Composer sozinho não orquestra bem containers; Make sozinho
  esconde ferramentas PHP e dificulta uso direto. Delegação combina descoberta
  e portabilidade, exigindo `make` como pré-requisito documentado do host.
- **Impacto Wave 0:** define a interface que bootstrap e CI deverão consumir;
  nenhum Makefile ou manifesto foi criado nesta tarefa.
- **Fontes oficiais:** [Composer scripts](https://getcomposer.org/doc/articles/scripts.md)
  e [GNU Make](https://www.gnu.org/software/make/manual/), consultadas em
  2026-07-11.
- **ADR:** não; convenção operacional local reversível.

## Fora do escopo confirmado

- Nenhum nome, prioridade ou roteamento de fila de negócio foi decidido.
- Nenhuma migration, entidade ou funcionalidade de Identity/Tenancy foi criada.
- Nenhuma aplicação, manifesto, imagem, container, pipeline ou comando foi
  implementado.

## Evidência de resolução do blocker

Em 2026-07-11, o owner definiu explicitamente GitHub como hospedagem oficial e
GitHub Actions como plataforma inicial de CI. Essa decisão substitui o
`UNKNOWN` anterior sobre o provedor; não altera o fato de que o metadata Git
local continua indisponível neste workspace.
