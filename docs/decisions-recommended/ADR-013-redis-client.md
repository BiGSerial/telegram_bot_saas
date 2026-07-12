# ADR-013-redis-client

## Status

Aceito em 2026-07-12 pela decisão explícita do owner para a FND-004.

## Contexto

A Foundation precisa conectar Laravel 13 ao Redis. A escolha altera extensões do
runtime, dependências Composer, supply chain e probes. O runtime PHP é uma imagem
própria conforme ADR-012, portanto a instalação de extensão nativa é controlável.

## Decisão

Adotar a extensão nativa PhpRedis como cliente Redis. Manter `phpredis` como valor
de `REDIS_CLIENT` e não adicionar `predis/predis` à baseline inicial.

Qualquer mudança futura de cliente exige revisão deste ADR e análise de impacto.

## Alternativas consideradas

- Predis: dispensa extensão nativa, mas adiciona dependência Composer e é a
  alternativa documentada quando PhpRedis não pode ser instalado.
- PhpRedis: requer instalação no runtime próprio e é o cliente padrão e recomendado
  na documentação do Laravel 13.

## Consequências

- a futura imagem deve instalar, habilitar e provar a extensão PhpRedis;
- o runtime e `composer check-platform-reqs` devem ser validados em conjunto;
- Predis não entra no lockfile por esta decisão;
- cache, locks, rate limiting e filas continuam condicionados a tarefas próprias;
- esta decisão não cria workers, Horizon, filas de negócio ou capacidade Wave 1.

## Evidência

- decisão explícita do owner em 2026-07-12;
- `docs/07-devops-infrastructure/012-redis-architecture.md`;
- https://laravel.com/docs/13.x/redis (consultada em 2026-07-12).

