# ADR-011-initial-ci-platform

## Status

Aceito em 2026-07-11 pela decisão explícita do owner e pela FND-002.

## Contexto

A Wave 0 exige CI inicial. O workspace não continha remote Git nem configuração
de provedor, portanto a escolha permaneceu bloqueada até decisão humana. O owner
definiu GitHub como hospedagem oficial e GitHub Actions como plataforma de CI.

## Decisão

Adotar GitHub Actions para o gate inicial da Wave 0. O pipeline desta fase valida
dependências reproduzíveis, base agêntica, formatter, análise estática, testes,
migrations e integração com PostgreSQL/Redis, além de build/validação dos
artefatos de container quando existirem.

Deploy, publicação de imagem e credenciais de ambientes não pertencem ao gate
inicial e exigem tarefas posteriores.

## Controles

- `GITHUB_TOKEN` read-only por padrão e permissões elevadas somente por job;
- actions externas fixadas em SHA completo e revisadas;
- nenhuma credencial disponibilizada a execução originada de fork;
- nenhum secret necessário no gate da Wave 0;
- lock files obrigatórios;
- falha em formatter, análise, testes, audit ou build bloqueia o gate;
- comandos do pipeline delegam às mesmas interfaces locais da baseline.

## Consequências

- integração direta com o provedor do repositório;
- dependência operacional do GitHub Actions;
- manutenção periódica dos SHAs das actions;
- workflow futuro ficará em `.github/workflows/`, mas não é criado pela FND-002.

## Alternativas consideradas

- GitLab CI ou Bitbucket Pipelines: incompatíveis com a hospedagem decidida sem
  introduzir integração externa adicional;
- pipeline agnóstico: não satisfaz a escolha explícita de plataforma;
- CI externa: sem requisito ou evidência que justifique credenciais adicionais.

## Evidência

- decisão explícita do owner registrada em 2026-07-11;
- `docs/07-devops-infrastructure/045-wave-0-technical-baseline.md`;
- https://docs.github.com/actions (consultada em 2026-07-11);
- https://docs.github.com/en/actions/reference/security/secure-use
  (consultada em 2026-07-11).

