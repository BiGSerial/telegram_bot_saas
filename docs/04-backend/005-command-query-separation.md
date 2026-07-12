# 005 — Separação entre comandos e consultas

## Comandos

Alteram estado:

- `RegisterBot`
- `IssueTicket`
- `ActivateSubscription`
- `RevokeAccess`

## Consultas

Somente leitura:

- `ListBots`
- `GetSubscriptionStatus`
- `SearchAuditEntries`
- `DashboardMetrics`

## Regras

- Consulta não produz efeito colateral.
- Comando não devolve coleções arbitrárias.
- Não é obrigatório adotar infraestrutura CQRS complexa.
- A separação é conceitual e organizacional.
- Read models podem ser otimizados sem contaminar o domínio.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
