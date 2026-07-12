# 023 — Estratégia de testes

## Unitários

- value objects;
- enums e transições;
- serviços de domínio;
- classificação de erros;
- regras de autorização.

## Aplicação

- casos de uso;
- transações;
- idempotência;
- eventos;
- compensações.

## Integração

- repositórios;
- PostgreSQL;
- Redis;
- filas;
- cliente HTTP fake.

## Feature

- endpoints;
- middleware;
- policies;
- validação;
- contrato JSON.

## End-to-end

Poucos cenários críticos:

- registrar bot;
- vincular chat;
- resgatar ticket;
- entrar;
- expirar;
- remover.

## Regra

Testes de domínio não devem inicializar o framework sem necessidade.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
