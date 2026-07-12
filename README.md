# Telegram SaaS

Bootstrap mínimo do Laravel 13 para uma plataforma SaaS multi-tenant integrada ao Telegram. A Wave 0 não inclui domínio, frontend Node, filas ou serviços externos.

## Bootstrap local

Pré-requisitos: PHP 8.4 com SQLite, Composer 2 e GNU Make para usar os atalhos `make`. Execute `make setup`; o comando instala o lockfile, cria `.env` a partir de `.env.example`, gera uma `APP_KEY` somente local e prepara a tabela técnica `migrations`. Sem GNU Make, use `composer install && composer setup`. Nenhuma migration de negócio é incluída.

Use `make test`, `make format-check`, `make analyse` ou `make validate`. O endpoint `GET /up` verifica apenas que a aplicação inicializa; PostgreSQL e Redis não são consultados nesta etapa. Os logs estruturados são JSON e aceitam somente contexto técnico explicitamente permitido.

Para iniciar a aplicação local, execute `php artisan serve`. O endereço esperado é `http://127.0.0.1:8000`. Em outro terminal, execute `curl --fail http://127.0.0.1:8000/up`; o resultado esperado é uma resposta HTTP bem-sucedida de liveness, sem informações de PostgreSQL ou Redis. Encerre o servidor com `Ctrl+C`.

## Comece aqui

- Agentes: [`AGENTS.md`](AGENTS.md)
- Documentacao: [`docs/README.md`](docs/README.md)
- Backlog executavel: [`backlog/README.md`](backlog/README.md)
- Operacao e incidentes: [`runbooks/README.md`](runbooks/README.md)
- Recursos de agentes: [`.agent/README.md`](.agent/README.md)

## Estrutura

```text
.
├── AGENTS.md        # contrato global para agentes
├── .agent/          # skills, regras, prompts e workflows
├── backlog/         # epicos de capacidade e tarefas executaveis
├── docs/            # conhecimento do produto e da engenharia
└── runbooks/        # procedimentos operacionais
```

Cada pasta possui um `README.md` que define finalidade, ordem de leitura e proximo passo.

## Validacao da base agêntica

Execute `php tools/validate-agentic-base.php` depois de alterar catálogo, skills, workflows ou contratos de tarefa.
