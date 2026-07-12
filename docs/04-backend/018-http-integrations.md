# 018 — Integrações HTTP

## Gateways

- `TelegramBotGateway`;
- `ExternalWebhookDispatcher`;
- futuros conectores do tenant.

## Cliente HTTP

- timeout de conexão;
- timeout total;
- retry seletivo;
- circuit breaker lógico;
- métricas;
- tracing;
- mascaramento;
- validação da resposta.

## Testabilidade

O cliente deve aceitar fake ou mock oficial do framework.

## Regra

Não executar integração externa dentro de migration, model event ou accessor.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
