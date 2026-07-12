# 020 — Convenções de banco

## Identificadores

- UUID interno;
- IDs Telegram em coluna própria;
- nomes claros;
- FKs explícitas.

## Colunas comuns

- `id`;
- `tenant_id`;
- `created_at`;
- `updated_at`;
- `deleted_at` somente quando necessário;
- `version` para concorrência otimista quando aplicável.

## Índices

Criar índices por consultas reais:

- tenant + status;
- bot + update_id;
- tenant + external_reference;
- assinatura + chat;
- datas de expiração;
- outbox não publicada.

## JSON

Usar JSONB para payload variável, não como desculpa para ausência de modelagem.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
