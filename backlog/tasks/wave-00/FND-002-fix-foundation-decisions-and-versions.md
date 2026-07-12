# FND-002 — Fixar decisões e versões da Foundation

```yaml
task:
  id: FND-002
  title: Fixar decisões e versões da Foundation
  objective: >-
    Produzir uma baseline técnica decidida, versionada e revisável para que o
    bootstrap da Wave 0 possa ser implementado de forma reproduzível, segura e
    compatível com Laravel 13 e PHP 8.4, sem criar a aplicação ou infraestrutura.
  epic: EPIC-000-foundation
  wave: 0
  status: DONE
  change_type:
    - architecture
    - documentation
  skill: solution-architect
  reviewers:
    - backend-architect
    - devops-architect
    - application-security-engineer
    - documentation-engineer
  dependencies:
    hard: [FND-001]
    soft: []
    review: []
  context:
    facts:
      - source: backlog/inventory.md
        supports: aplicação, manifestos, containers, serviços e CI ainda estão ausentes
      - source: backlog/tasks/wave-00/FND-001-validate-project-baseline.md
        supports: FND-001 está DONE e as decisões técnicas da Foundation permanecem abertas
      - source: docs/09-delivery-roadmap/004-wave-0-foundation.md
        supports: Wave 0 exige versões fixadas, PostgreSQL, Redis, Compose, Caddy, testes, CI e comandos documentados
      - source: docs/04-backend/001-backend-stack.md
        supports: baseline PHP 8.4+, Laravel 13, PostgreSQL, Redis, PHPUnit ou Pest, PHPStan/Larastan, Pint e Docker
      - source: docs/07-devops-infrastructure/003-docker-images.md
        supports: imagens devem usar versões fixadas, lock files, usuário não root e não conter secrets
    inferences:
      - statement: decisões abaixo precisam preceder o bootstrap para evitar manifestos e imagens não reproduzíveis
        based_on:
          - backlog/inventory.md
          - docs/09-delivery-roadmap/004-wave-0-foundation.md
    assumptions: []
    unknowns: []
  required_docs:
    - backlog/inventory.md
    - backlog/tasks/wave-00/FND-001-validate-project-baseline.md
    - docs/04-backend/001-backend-stack.md
    - docs/04-backend/021-migrations-and-seeding.md
    - docs/04-backend/023-testing-pyramid.md
    - docs/04-backend/024-code-quality.md
    - docs/07-devops-infrastructure/001-operational-architecture.md
    - docs/07-devops-infrastructure/003-docker-images.md
    - docs/07-devops-infrastructure/004-docker-compose.md
    - docs/07-devops-infrastructure/006-caddy-reverse-proxy.md
    - docs/07-devops-infrastructure/007-php-runtime.md
    - docs/07-devops-infrastructure/009-postgresql-topology.md
    - docs/07-devops-infrastructure/012-redis-architecture.md
    - docs/07-devops-infrastructure/019-ci-pipeline.md
    - docs/07-devops-infrastructure/027-observability-architecture.md
    - docs/09-delivery-roadmap/004-wave-0-foundation.md
    - docs/decisions-recommended/ADR-008-container-orchestration.md
    - docs/decisions-recommended/ADR-009-observability.md
    - docs/decisions-recommended/ADR-011-initial-ci-platform.md
    - docs/decisions-recommended/ADR-012-php-runtime-image.md
    - docs/06-security-privacy/021-security-logging.md
    - docs/08-agentic-development/014-no-assumption-policy.md
    - docs/09-delivery-roadmap/014-task-template.md
  evidence:
    facts:
      - source: backlog/inventory.md
        supports: decisões e versões da Foundation ainda não estão fixadas
      - source: backlog/tasks/wave-00/FND-001-validate-project-baseline.md
        supports: hard dependency FND-001 concluída e revisada
      - source: docs/09-delivery-roadmap/004-wave-0-foundation.md
        supports: bootstrap exige versões fixadas e comandos reproduzíveis
      - source: docs/04-backend/001-backend-stack.md
        supports: tecnologias e alternativas permitidas para a baseline backend
      - source: docs/decisions-recommended/ADR-008-container-orchestration.md
        supports: decisão de Compose ainda possui status Proposto
      - source: docs/decisions-recommended/ADR-009-observability.md
        supports: decisão ampla de observabilidade ainda possui status Proposto
    unknowns: []
  official_references_required:
    - technology: Laravel 13
      urls:
        - https://laravel.com/docs/13.x/testing
        - https://laravel.com/docs/13.x/vite
        - https://laravel.com/docs/13.x/deployment
    - technology: PHP
      urls:
        - https://www.php.net/supported-versions.php
        - https://hub.docker.com/_/php
    - technology: PostgreSQL
      urls:
        - https://www.postgresql.org/support/versioning/
        - https://hub.docker.com/_/postgres
    - technology: Redis
      urls:
        - https://redis.io/docs/latest/operate/oss_and_stack/install/install-stack/docker/
        - https://hub.docker.com/_/redis
    - technology: Caddy
      urls:
        - https://caddyserver.com/docs/
        - https://hub.docker.com/_/caddy
    - technology: Docker Compose
      urls:
        - https://docs.docker.com/compose/
    - technology: GitHub Actions
      urls:
        - https://docs.github.com/actions
  open_decisions:
    - id: OD-FND-TEST-001
      need: escolher o framework de testes inicial compatível com Laravel 13
      alternatives: [PHPUnit, Pest]
      tradeoffs_required: [dependências, integração Laravel, curva de manutenção, ergonomia, extensibilidade]
      recommendation_required: true
      adr_required: false
    - id: OD-FND-POSTGRES-001
      need: fixar versão exata e referência imutável da imagem PostgreSQL
      alternatives: [major tag, major-minor tag, digest]
      tradeoffs_required: [suporte upstream, patches, reprodutibilidade, upgrade, operação]
      recommendation_required: true
      adr_required: false
    - id: OD-FND-REDIS-001
      need: fixar versão exata e referência imutável da imagem Redis
      alternatives: [major tag, major-minor tag, digest]
      tradeoffs_required: [suporte upstream, persistência local, patches, compatibilidade, operação]
      recommendation_required: true
      adr_required: false
    - id: OD-FND-CADDY-001
      need: fixar versão exata e referência imutável da imagem Caddy
      alternatives: [major tag, major-minor tag, digest]
      tradeoffs_required: [patches, módulos, reprodutibilidade, manutenção]
      recommendation_required: true
      adr_required: false
    - id: OD-FND-PHP-001
      need: definir variante, versão e estratégia de build da imagem PHP 8.4
      alternatives: [PHP-FPM Debian, PHP-FPM Alpine, imagem custom multi-stage baseada em imagem oficial]
      tradeoffs_required: [compatibilidade de extensões, segurança, tamanho, depuração, builds reproduzíveis]
      recommendation_required: true
      adr_required: true
    - id: OD-FND-NODE-001
      need: decidir se Node.js é necessário na Wave 0 e onde executará
      alternatives: [adiar para wave de UI, estágio de build isolado, runtime/serviço local dedicado]
      tradeoffs_required: [escopo, superfície de dependências, Vite, CI, reprodutibilidade]
      recommendation_required: true
      adr_required: false
    - id: OD-FND-CI-001
      need: selecionar a plataforma inicial de CI e o limite do pipeline da Wave 0
      alternatives: [GitHub Actions, plataforma externa já adotada e comprovada pelo mantenedor]
      tradeoffs_required: [integração com repositório, segurança, manutenção, cache, serviços PostgreSQL/Redis]
      recommendation_required: true
      adr_required: true
    - id: OD-FND-ADR008-001
      need: decidir status e aplicabilidade do ADR-008 para a Foundation
      alternatives: [aceitar, revisar, substituir, rejeitar com justificativa]
      tradeoffs_required: [escopo MVP, operação local, evolução, custo, reversibilidade]
      recommendation_required: true
      adr_required: true
    - id: OD-FND-OBS-001
      need: delimitar observabilidade da Wave 0 em relação ao ADR-009
      alternatives: [logs estruturados e health apenas, instrumentação OpenTelemetry mínima, stack Prometheus completa]
      tradeoffs_required: [gate da Wave 0, complexidade, valor operacional, manutenção, antecipação da Wave 8]
      recommendation_required: true
      adr_required: true
    - id: OD-FND-MIGRATIONS-001
      need: definir tratamento das migrations padrão geradas pelo Laravel sem antecipar Wave 1
      alternatives: [remover migrations de domínio padrão, manter somente migrations técnicas justificadas, manter defaults para Wave 1]
      tradeoffs_required: [boundary de Identity, reversibilidade, bootstrap, dívida, sequência do roadmap]
      recommendation_required: true
      adr_required: false
    - id: OD-FND-COMMANDS-001
      need: definir interface canônica de comandos locais reproduzíveis
      alternatives: [Composer scripts, Makefile, ambos com uma única fonte canônica]
      tradeoffs_required: [portabilidade, discoverability, duplicação, CI, dependências do host]
      recommendation_required: true
      adr_required: false
  decision_process:
    required_for_each_open_decision:
      - registrar necessidade ligada ao gate da Wave 0
      - consultar e datar documentação oficial aplicável
      - demonstrar compatibilidade com Laravel 13 e PHP 8.4 quando relevante
      - comparar alternativas reais
      - registrar trade-offs de reprodutibilidade, segurança, manutenção, compatibilidade, operação e escopo MVP
      - recomendar uma opção com evidência, sem justificativa estética
      - declarar explicitamente se exige ADR e por quê
  scope:
    in:
      - produzir matriz de decisões técnicas da Foundation
      - fixar versões, variantes e política de pin/digest necessárias ao bootstrap
      - definir test runner, necessidade de Node.js, CI e comandos locais
      - decidir aplicabilidade/status do ADR-008
      - delimitar a observabilidade da Wave 0 frente ao ADR-009
      - definir política para migrations padrão do Laravel
      - atualizar ADRs ou criar ADR estritamente quando a decisão estrutural exigir
    out:
      - inicializar Laravel ou criar composer.json/composer.lock
      - criar Dockerfile, Compose, containers ou Caddyfile
      - configurar ou executar PostgreSQL, Redis ou Caddy
      - criar migrations ou código de aplicação
      - corrigir ou inicializar Git
      - definir convenções de filas de negócio
      - criar ou executar FND-003
      - implementar qualquer capacidade da Wave 1
  expected_areas:
    - docs/decisions-recommended/
    - docs/04-backend/001-backend-stack.md
    - docs/07-devops-infrastructure/
    - docs/09-delivery-roadmap/004-wave-0-foundation.md
    - backlog/tasks/wave-00/FND-002-fix-foundation-decisions-and-versions.md
  deliverables:
    - matriz das onze decisões com fontes oficiais datadas, alternativas, trade-offs e recomendação
    - baseline de versões e referências imutáveis suficiente para o bootstrap
    - ADR-008 com status e aplicabilidade explícitos
    - limite aprovado da observabilidade da Wave 0 e relação explícita com ADR-009
    - registro de ADR para toda decisão estrutural identificada como necessária
    - documentação canônica atualizada sem declarar implementação inexistente
  contracts_affected:
    - docs/07-devops-infrastructure/045-wave-0-technical-baseline.md
    - ADR-008-container-orchestration
    - ADR-009-observability
    - ADR-011-initial-ci-platform
    - ADR-012-php-runtime-image
    - docs/06-security-privacy/021-security-logging.md
  adr_required: true
  security:
    - usar apenas imagens oficiais ou origem formalmente aprovada
    - exigir referência imutável para execução reproduzível sem omitir política de patches
    - impedir inclusão de secrets em imagens, arquivos de decisão ou exemplos
    - avaliar permissões e pinning de dependências/actions da plataforma CI
  observability:
    - definir apenas o mínimo necessário para logs estruturados e health da Wave 0
    - não antecipar dashboards, alertas, tracing completo ou stack operacional da Wave 8 sem decisão explícita
  rollback:
    strategy: >-
      Mudança exclusivamente documental; reverter os documentos de decisão antes
      de qualquer consumidor FND-003, ou emitir ADR substituto se já houver
      consumidores.
  tests_expected:
    - validar existência de todos os documentos e IDs referenciados
    - validar que cada open decision possui fonte oficial, alternativas, trade-offs, recomendação e indicador de ADR
    - validar consistência entre baseline, Wave 0, stack backend, DevOps e ADRs 008/009
    - executar php tools/validate-agentic-base.php
    - confirmar por busca que nenhum composer.json, Dockerfile, Compose, Caddyfile, migration ou código de aplicação foi criado pela tarefa
  acceptance:
    - as onze open decisions possuem conclusão explícita e evidência oficial datada
    - framework de testes é escolhido e compatibilidade com Laravel 13 é demonstrada
    - versões e referências imutáveis de PostgreSQL, Redis e Caddy são fixadas com política de atualização
    - imagem PHP 8.4 possui versão, variante, estratégia de build e compatibilidade de extensões definidas
    - necessidade e posição de Node.js na Wave 0 são decididas sem antecipar UI
    - plataforma e gate mínimo de CI são definidos com controles de supply chain
    - ADR-008 recebe status e aplicabilidade explícitos
    - limite de observabilidade da Wave 0 não contradiz ADR-009 nem antecipa silenciosamente a Wave 8
    - migrations padrão do Laravel recebem tratamento explícito sem criar schema de Wave 1
    - interface de comandos locais possui uma fonte canônica e uso previsto em CI
    - convenção de filas de negócio permanece fora do escopo ou sua inclusão é justificada por evidência de bloqueio
    - nenhum artefato de implementação ou infraestrutura é criado
    - revisão independente das decisões estruturais é registrada
  risks:
    - tags mutáveis podem comprometer reprodutibilidade mesmo com número de versão
    - pin por digest sem política de atualização pode congelar correções de segurança
    - migrations padrão podem antecipar boundaries de Identity/Tenancy
    - CI pode ser escolhida sem evidência do provedor real do repositório
    - observabilidade completa na Wave 0 pode expandir escopo e duplicar Wave 8
    - Alpine versus Debian pode alterar compatibilidade de extensões e operação
    - ADRs propostos podem conflitar com decisões ainda não formalmente aceitas
  evidence_required:
    - caminhos e linhas dos documentos locais utilizados
    - URLs oficiais e data de consulta por decisão
    - matriz de alternativas e trade-offs
    - arquivos alterados
    - resultado do validador agêntico
    - registro de revisão independente
```

## Execution record

- executed_by_skill: `solution-architect`
- executed_at: `2026-07-11`
- state: `REVIEW`
- baseline: `docs/07-devops-infrastructure/045-wave-0-technical-baseline.md`
- completed_decisions:
  - `OD-FND-TEST-001`
  - `OD-FND-POSTGRES-001`
  - `OD-FND-REDIS-001`
  - `OD-FND-CADDY-001`
  - `OD-FND-PHP-001`
  - `OD-FND-NODE-001`
  - `OD-FND-CI-001`
  - `OD-FND-ADR008-001`
  - `OD-FND-OBS-001`
  - `OD-FND-MIGRATIONS-001`
  - `OD-FND-COMMANDS-001`
- blocker_resolution:
  id: `OD-FND-CI-001`
  evidence_type: `human_owner_decision`
  evidence_date: `2026-07-11`
  evidence: >-
    O owner decidiu explicitamente que o repositório oficial será hospedado no
    GitHub e que a plataforma inicial de CI será GitHub Actions.
  outcome: >-
    GitHub Actions definido para o gate de validação da Wave 0; estratégia
    registrada na baseline e em ADR-011, sem implementação de workflow.
- validation:
  - as onze decisões foram revalidadas e estão resolvidas
  - nenhuma convenção de fila de negócio foi antecipada
  - nenhuma funcionalidade da Wave 1 foi introduzida
  - revisão independente permanece pendente
- reviewers_required:
  - `backend-architect`
  - `devops-architect`
  - `application-security-engineer`
  - `documentation-engineer`

## Multidisciplinary independent review

- reviewed_at: `2026-07-11`
- consolidated_result: `CHANGES_REQUESTED`
- resulting_state: `IN_PROGRESS`

### Backend architect opinion

- skill: `backend-architect`
- result: `CHANGES_REQUESTED`
- approved_aspects:
  - Laravel 13 suporta PHP 8.4 e PostgreSQL 18 pela faixa oficial PostgreSQL 10+.
  - PHPUnit e `php artisan test` são suportados oficialmente pelo Laravel 13.
  - Makefile delegando a Composer scripts mantém uma única fonte para comandos PHP.
  - ausência de Node.js e remoção das migrations funcionais padrão preservam o escopo da Wave 0.
  - nenhuma decisão impede o futuro monólito modular.
- findings:
  - id: `FND-002-REV-001`
    severity: `MEDIUM`
    decision: `OD-FND-PHP-001`
    evidence: >-
      O contrato marca adr_required: true para OD-FND-PHP-001 e exige ADR para
      toda decisão estrutural necessária, mas a baseline declara que nenhum ADR
      isolado é necessário e não existe ADR correspondente à estratégia da
      imagem/runtime PHP.
    impact: >-
      A estratégia estrutural de build, runtime e usuário da imagem fica sem o
      histórico, consequências e substituição formal exigidos pelo contrato.
    correction_required: >-
      Criar ADR específico para a estratégia da imagem/runtime PHP ou alterar
      formalmente o contrato com justificativa de por que a baseline satisfaz o
      requisito, mantendo rastreabilidade inequívoca.
- residual_risks:
  - O constraint exato do PHPUnit deve ser compatível com Laravel 13/PHP 8.4 e ficar travado no bootstrap.

### DevOps architect opinion

- skill: `devops-architect`
- result: `APPROVED_WITH_NOTES`
- approved_aspects:
  - tags completas e digests OCI multi-arquitetura tornam as imagens reproduzíveis.
  - PostgreSQL 18.4 Bookworm, Redis 8.4.4 Trixie, Caddy 2.11.4 Alpine e PHP 8.4.22 FPM Bookworm possuem manifests oficiais verificados.
  - distribuições diferentes estão isoladas por container e não criam dependência ABI entre serviços.
  - build PHP multi-stage, Compose inicial, política de patches e gate GitHub Actions são coerentes com a Wave 0.
- findings:
  - id: `FND-002-REV-002`
    severity: `LOW`
    decision: `OD-FND-PHP-001`
    evidence: >-
      A baseline exige usuário não root, mas a execução futura ainda precisará
      demonstrar permissões de diretórios, PID/logs do FPM, porta e healthcheck
      nas arquiteturas suportadas.
    impact: >-
      Uma implementação literal sem ajuste de ownership pode falhar ao iniciar,
      embora a decisão arquitetural seja válida.
    correction_required: >-
      Transformar esses pontos em critérios verificáveis do contrato da futura
      tarefa de bootstrap; nenhuma alteração de decisão é necessária.
- residual_risks:
  - digests precisam de atualização revisada quando patches forem publicados.

### Application security engineer opinion

- skill: `application-security-engineer`
- result: `CHANGES_REQUESTED`
- approved_aspects:
  - imagens oficiais fixadas por digest e lock files reduzem risco de supply chain.
  - GitHub Actions exige SHAs completos, GITHUB_TOKEN read-only e ausência de secrets no gate inicial.
  - imagem PHP non-root, multi-stage e sem dependências de build no runtime segue menor privilégio.
  - observabilidade foi limitada sem exigir controles de produção fora da Wave 0.
- findings:
  - id: `FND-002-REV-003`
    severity: `MEDIUM`
    decision: `OD-FND-OBS-001`
    evidence: >-
      A baseline e ADR-009 exigem logs JSON e correlação, mas não incorporam a
      regra canônica de docs/06-security-privacy/021-security-logging.md que
      proíbe senha, token, secret, cookie, ticket puro e payload pessoal integral.
    impact: >-
      A futura tarefa pode cumprir formalmente logging estruturado e ainda criar
      vazamento de credenciais ou dados pessoais desde o bootstrap.
    correction_required: >-
      Acrescentar ao contrato de observabilidade da Wave 0 redaction/minimização,
      allowlist de campos, proibição explícita dos dados sensíveis documentados e
      evidência de teste de ausência de secrets nos logs.
- residual_risks:
  - scans e actions futuras precisam ser selecionados e revisados antes da implementação do workflow.

### Documentation engineer opinion

- skill: `documentation-engineer`
- result: `CHANGES_REQUESTED`
- approved_aspects:
  - as onze decisões estão presentes, datadas e distinguem decisão de implementação.
  - ADR-008, ADR-009 e ADR-011 possuem status e contexto explícitos.
  - a decisão humana sobre GitHub está rastreada no contrato, baseline e ADR-011.
  - fontes oficiais e alternativas estão registradas; Wave 1 e filas de negócio não foram antecipadas.
- findings:
  - id: `FND-002-REV-004`
    severity: `MEDIUM`
    decision: `OD-FND-PHP-001`
    evidence: >-
      A baseline trata a própria revisão como suficiente para adr_required, em
      conflito com o deliverable do contrato que exige registro de ADR para toda
      decisão estrutural identificada como necessária.
    impact: >-
      A rastreabilidade entre decisão estrutural e catálogo de ADRs fica
      incompleta para um futuro bootstrap.
    correction_required: >-
      Resolver FND-002-REV-001 e atualizar contracts_affected/evidências com todos
      os ADRs realmente produzidos, incluindo ADR-011 e o registro da estratégia PHP.
- residual_risks:
  - backlog/inventory.md permanece um snapshot histórico e não deve ser interpretado como estado atual.

### Consolidated findings

- blockers: []
- high: []
- medium:
  - `FND-002-REV-001`
  - `FND-002-REV-003`
  - `FND-002-REV-004`
- low:
  - `FND-002-REV-002`
- acceptance_not_met:
  - ADR para toda decisão estrutural identificada como necessária
  - baseline de logging segura o suficiente para implementação sem reinterpretar controles
  - revisão independente aceita sem achados impeditivos

## Corrective execution after multidisciplinary review

- corrected_at: `2026-07-11`
- executed_by_skill: `solution-architect`
- resulting_state: `REVIEW`
- review_history_preserved: true
- findings:
  - id: `FND-002-REV-001`
    status: `CORRECTED_PENDING_REVIEW`
    decision: `OD-FND-PHP-001`
    files_changed:
      - `docs/decisions-recommended/ADR-012-php-runtime-image.md`
      - `docs/07-devops-infrastructure/045-wave-0-technical-baseline.md`
      - `backlog/tasks/wave-00/FND-002-fix-foundation-decisions-and-versions.md`
    evidence: >-
      ADR-012 registra a estratégia estrutural do runtime PHP e a baseline agora
      separa explicitamente decisão, ADR e futura implementação.
  - id: `FND-002-REV-002`
    status: `CORRECTED_PENDING_REVIEW`
    decision: `OD-FND-PHP-001`
    files_changed:
      - `docs/decisions-recommended/ADR-012-php-runtime-image.md`
      - `docs/07-devops-infrastructure/045-wave-0-technical-baseline.md`
      - `docs/07-devops-infrastructure/007-php-runtime.md`
    evidence: >-
      Critérios verificáveis cobrem UID/GID non-root, storage, bootstrap/cache,
      PID, stdout/stderr, healthcheck, graceful shutdown, proibição de chmod 777
      e proibição de retorno a root.
  - id: `FND-002-REV-003`
    status: `CORRECTED_PENDING_REVIEW`
    decision: `OD-FND-OBS-001`
    files_changed:
      - `docs/07-devops-infrastructure/045-wave-0-technical-baseline.md`
      - `docs/decisions-recommended/ADR-009-observability.md`
    evidence: >-
      Contrato mínimo define allowlist, minimização, redaction, dados proibidos,
      exceptions/payloads sanitizados e teste automatizado com sentinelas.
  - id: `FND-002-REV-004`
    status: `CORRECTED_PENDING_REVIEW`
    decision: `OD-FND-PHP-001`
    files_changed:
      - `backlog/tasks/wave-00/FND-002-fix-foundation-decisions-and-versions.md`
      - `docs/07-devops-infrastructure/045-wave-0-technical-baseline.md`
      - `docs/decisions-recommended/ADR-012-php-runtime-image.md`
    evidence: >-
      contracts_affected e required_docs agora incluem baseline, ADR-008,
      ADR-009, ADR-011, ADR-012 e política de security logging; a afirmação de
      substituição de ADR pela baseline foi removida.
- validation_required:
  - nova revisão independente pelos mesmos reviewers
  - não marcar DONE antes do aceite dos quatro pareceres

## Multidisciplinary independent re-review

- reviewed_at: `2026-07-11`
- consolidated_result: `APPROVED`
- resulting_state: `DONE`
- previous_review_preserved: true
- new_findings: []

### Backend architect re-review

- skill: `backend-architect`
- finding: `FND-002-REV-001`
- status: `RESOLVED`
- evidence:
  - `docs/decisions-recommended/ADR-012-php-runtime-image.md` existe e está Aceito.
  - ADR-012 fixa PHP 8.4.22 FPM Bookworm, build multi-stage, separação build/runtime e non-root.
  - Laravel 13 suporta PHP 8.4 e a baseline não cria schema ou capacidade da Wave 1.
  - baseline referencia ADR-012 e separa decisão, ADR e futura implementação.
- result: `APPROVED`

### DevOps architect re-review

- skill: `devops-architect`
- finding: `FND-002-REV-002`
- status: `RESOLVED`
- evidence:
  - critérios exigem PHP-FPM non-root e inspeção de UID/GID efetivos;
  - `storage/` e `bootstrap/cache/` devem ser graváveis sem world-write;
  - PID e stdout/stderr não podem exigir root;
  - healthcheck e graceful shutdown por SIGTERM são verificáveis;
  - `chmod 777` e retorno a root em runtime são explicitamente proibidos.
- result: `APPROVED`

### Application security engineer re-review

- skill: `application-security-engineer`
- finding: `FND-002-REV-003`
- status: `RESOLVED`
- evidence:
  - baseline define allowlist técnica, minimização e redaction obrigatória;
  - exceptions e payloads externos exigem sanitização antes da emissão;
  - tokens Telegram, Authorization, cookies, sessão, CSRF, passwords, tickets,
    webhook secrets e dados pessoais desnecessários são proibidos;
  - identificadores de usuário, tenant, ticket e Telegram não são permitidos por padrão;
  - teste automatizado com valores sentinela é critério explícito;
  - ADR-009 referencia a política canônica de security logging.
- result: `APPROVED`

### Documentation engineer re-review

- skill: `documentation-engineer`
- finding: `FND-002-REV-004`
- status: `RESOLVED`
- evidence:
  - `contracts_affected` inclui baseline, ADR-008, ADR-009, ADR-011, ADR-012 e security logging;
  - ADR-012 está referenciado em required_docs, baseline e runtime PHP;
  - decisão humana sobre GitHub permanece no contrato, baseline e ADR-011;
  - nenhuma afirmação restante diz que baseline substitui ADR estrutural;
  - execução, primeira revisão, correções e esta re-revisão permanecem no contrato.
- result: `APPROVED`

### Final acceptance

- eleven_decisions_resolved: true
- structural_adrs_recorded: true
- secure_logging_contract_recorded: true
- non_root_runtime_criteria_verifiable: true
- wave_1_not_anticipated: true
- implementation_not_created: true
- independent_review_accepted: true
