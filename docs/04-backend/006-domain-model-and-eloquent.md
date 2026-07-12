# 006 — Domínio e Eloquent

## Estratégia

Eloquent pode ser usado na persistência, mas não deve concentrar todas as regras.

## Permitido em Models

- casts;
- relacionamentos;
- scopes locais;
- atributos derivados simples;
- proteção de mass assignment;
- integração de persistência.

## Evitar em Models

- chamadas à Bot API;
- envio de notificações;
- abertura de transações;
- regras envolvendo múltiplos agregados;
- acesso implícito ao tenant global;
- observers com processos críticos ocultos.

## Regra

Invariantes vivem em entidades, value objects ou serviços de domínio. Orquestração vive em casos de uso.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
