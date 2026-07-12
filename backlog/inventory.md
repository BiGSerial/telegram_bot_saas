# Baseline inventory — FND-001

## Scope and evidence policy

This inventory records the repository state observed during `FND-001` before
application bootstrap. It does not infer implementation from documentation.

Labels used below:

- `FACT`: directly verified in a file or command output.
- `GAP`: documented target capability not present in the repository.
- `CONFLICT`: observed state incompatible with an expected operational state.
- `OPEN DECISION`: a choice explicitly left unresolved by the available sources.
- `UNKNOWN`: a fact that could not be established from the repository.

Capability classifications follow the task contract: `ABSENT`, `PARTIAL`,
`COMPATIBLE`, `CONFLICTING`, and `LEGACY_TO_REPLACE`.

## Product and target baseline

- **FACT:** The product target is a multi-tenant SaaS for managing customer-owned
  Telegram bots; it is not a payment gateway. Evidence:
  `docs/00-foundation/001-product-vision.md`.
- **FACT:** The target architecture starts as a modular monolith, API-first,
  event-driven and multi-tenant. Evidence:
  `docs/01-architecture/001-overview.md`.
- **FACT:** Wave 0 targets Laravel with fixed versions, PostgreSQL, Redis,
  Compose, local Caddy, a modular skeleton, conventions, initial CI, a test
  runner, static analysis, formatter, health endpoints and structured logging.
  Evidence: `docs/09-delivery-roadmap/004-wave-0-foundation.md`.
- **FACT:** The Wave 0 gate requires the application to start from scratch and
  execute migrations and tests through documented commands. Evidence:
  `docs/09-delivery-roadmap/004-wave-0-foundation.md`.

## Repository structure

### Present

- **FACT / COMPATIBLE:** `docs/` contains the documented product, architecture,
  domain, Telegram, backend, frontend, security, infrastructure, agentic and
  delivery-roadmap sources.
- **FACT / COMPATIBLE:** `.agent/` contains rules, skills, prompts,
  orchestration and `.agent/catalog.json`.
- **FACT / COMPATIBLE:** `backlog/` contains epic contracts and three task files;
  `backlog/tasks/wave-00/FND-001-validate-project-baseline.md` is the only Wave 0
  task file observed.
- **FACT / COMPATIBLE:** `runbooks/` contains deployment, rollback, PostgreSQL
  restore, Redis/queue incident and Telegram backlog procedures.
- **FACT / COMPATIBLE:** `tools/validate-agentic-base.php` exists and is
  executable with the available PHP CLI.

### Absent application paths

The following paths were checked individually and were absent:

`app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`,
`routes/`, `storage/`, `tests/`, and `.github/`.

- **GAP / ABSENT:** no Laravel application skeleton was observed.
- **GAP / ABSENT:** no modules, models, services, actions/use cases,
  controllers or Livewire components were observed.
- **GAP / ABSENT:** no migrations, factories, seeders or application tests were
  observed.
- **GAP / ABSENT:** no CI workflow was observed.
- **FACT:** absence of these paths is not evidence about implementation outside
  this repository.

## Stack: existing versus target

| Capability | Existing state | Documented target | Classification |
| --- | --- | --- | --- |
| PHP | Host CLI `8.4.21` | PHP compatible with the Wave 0/Laravel baseline | `COMPATIBLE` |
| Composer | Host CLI `2.8.9` | Dependency management with fixed versions | `PARTIAL` |
| Laravel | No `artisan`, bootstrap or Composer manifest | Laravel with fixed versions | `ABSENT` |
| PHP dependencies | No `composer.json` or `composer.lock` | Reproducible locked dependencies | `ABSENT` |
| Node.js | Host CLI `v22.17.0` | No exact Wave 0 Node version found in required docs | `PARTIAL` |
| npm | Host CLI `11.4.2` | No exact Wave 0 npm version found in required docs | `PARTIAL` |
| Frontend dependencies | No package manifest or lock file | Frontend is documented for later delivery | `ABSENT` |
| Docker | Host CLI `28.3.1` | Docker-based runtime | `COMPATIBLE` |
| Docker Compose | Host plugin `v2.38.1` | Compose configuration for the project | `PARTIAL` |
| Caddy | No project configuration found | Local Caddy | `ABSENT` |
| PostgreSQL | No project service or configuration found | PostgreSQL | `ABSENT` |
| Redis | No project service or configuration found | Redis | `ABSENT` |
| Test runner | No test directory or configuration found | Test runner | `ABSENT` |
| Static analysis | No PHPStan/Larastan configuration found | Static analysis | `ABSENT` |
| Formatter | No Pint configuration or dependency manifest found | Formatter | `ABSENT` |
| Health endpoints | No application or routes found | Health endpoints | `ABSENT` |
| Structured logging | No application logging configuration found | Structured logging | `ABSENT` |
| CI | No `.github/` or other pipeline configuration found | Initial CI | `ABSENT` |

No application capability was classified `LEGACY_TO_REPLACE`: no legacy
application implementation was found. Compatible documentation and agentic
assets must be preserved.

## Infrastructure and executability

- **FACT:** `docker compose config` returned
  `no configuration file provided: not found`.
- **GAP / ABSENT:** no `Dockerfile*`, `compose*.yml`, `compose*.yaml` or
  project container configuration was found.
- **GAP / ABSENT:** database access cannot be established from repository
  configuration because no application, environment example or Compose service
  exists.
- **GAP / ABSENT:** Redis access and queue operation cannot be established for
  the same reason.
- **GAP / ABSENT:** migrations, application startup, tests, analysis, formatter,
  health checks and logging cannot currently be executed as project commands.
- **FACT:** no containers, PostgreSQL or Redis configuration were created or
  modified by `FND-001`.

## Git state

- **FACT:** the `.git/` path exists but contained no entries when inspected.
- **FACT:** `git status --short` returned
  `fatal: not a git repository (or any of the parent directories): .git`.
- **CONFLICT / CONFLICTING:** the working directory is not an operational Git
  repository even though a `.git/` directory exists.
- **UNKNOWN:** whether Git metadata was intentionally omitted by the execution
  environment, lost, or must be restored from another source.
- **FACT:** `FND-001` did not modify or repair Git metadata.

## Security inventory

- **FACT:** a filename-based search found no `.env`, `*.pem`, `*.key` or
  `id_rsa*` files outside `.git/`.
- **UNKNOWN:** a filename search is not a complete secret scan and does not prove
  that arbitrary documentation content contains no credential-like value.
- **FACT:** no secret values were printed or persisted by this inventory.
- **GAP / ABSENT:** no project secret-management, dependency audit or CI secret
  scanning configuration was observed.

## Open decisions preserved

These items are recorded without resolving them:

- **OPEN DECISION:** choose the test runner where project documentation permits
  more than one option.
- **OPEN DECISION:** fix exact project versions or digests for framework,
  services and container images not already fixed by an accepted contract.
- **OPEN DECISION:** select and configure the CI platform.
- **OPEN DECISION:** determine the disposition of the non-operational Git
  metadata from an authoritative source.
- **OPEN DECISION:** decide the exact scope of technical migrations in Wave 0
  without anticipating Identity/Tenancy schema.
- **OPEN DECISION:** formalize proposed architectural decisions where an ADR is
  required before implementation.

## Commands executed and observed results

| Command | Result |
| --- | --- |
| `rg --files -g '!vendor/**' -g '!node_modules/**'` | Listed documentation, agentic assets, backlog, runbooks and validator; no application files |
| Individual existence checks for `app bootstrap config database public resources routes storage tests .github` | Every checked path reported `ABSENT` |
| `find` for Composer/npm lock and manifest files, Docker/Compose files, `.env*`, test/static-analysis/formatter configuration and CI workflows | No matching project file returned |
| `php -v` | PHP CLI `8.4.21` |
| `composer --version` | Composer `2.8.9` |
| `docker --version` | Docker `28.3.1` |
| `docker compose version` | Docker Compose `v2.38.1` |
| `node --version` | Node.js `v22.17.0` |
| `npm --version` | npm `11.4.2` |
| `git --version` | Git `2.43.0` executable available |
| `docker compose config` | Failed because no Compose configuration exists |
| `git status --short` | Failed because the directory is not an operational Git repository |
| Filename search for `.env`, PEM/key and common private-key names | No matching file returned outside `.git/` |
| `php tools/validate-agentic-base.php` before inventory creation | Passed: `Agentic base valid: 29 skills, 7 workflows, 3 tasks.` |

## Acceptance review checklist

- [x] Existing stack and target stack are explicitly distinguished.
- [x] Executed commands and their observed results are recorded.
- [x] Relevant capabilities use the required classification vocabulary.
- [x] Missing files are recorded as gaps, not used to infer an alternative
  implementation.
- [x] Inspected paths are recorded.
- [x] Inventory is persisted at `backlog/inventory.md`.
- [ ] Independent review by `documentation-engineer` completed.

