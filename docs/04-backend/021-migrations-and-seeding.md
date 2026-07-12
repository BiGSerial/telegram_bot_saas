# 021 — Migrations e seeders

## Migrations

- pequenas;
- reversíveis quando possível;
- sem chamadas externas;
- sem depender de Model mutável;
- índices nomeados;
- mudanças destrutivas em etapas;
- compatibilidade durante deploy rolling.

## Seeders

- dados de desenvolvimento;
- papéis e permissões iniciais;
- catálogos estáveis.

## Produção

Backfills grandes devem ser comandos ou jobs controlados, não migrations bloqueantes.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
