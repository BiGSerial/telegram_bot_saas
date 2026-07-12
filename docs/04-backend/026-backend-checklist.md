# 026 — Checklist do backend

## Arquitetura

- [ ] módulo correto;
- [ ] fronteira respeitada;
- [ ] caso de uso explícito;
- [ ] domínio sem dependência de framework;
- [ ] gateway para integração.

## Dados

- [ ] tenant;
- [ ] transação;
- [ ] índices;
- [ ] concorrência;
- [ ] idempotência;
- [ ] migration segura.

## API

- [ ] validação;
- [ ] policy;
- [ ] resource;
- [ ] status HTTP;
- [ ] erro padronizado;
- [ ] paginação.

## Assíncrono

- [ ] depois do commit;
- [ ] retry;
- [ ] backoff;
- [ ] timeout;
- [ ] dead-letter;
- [ ] métricas.

## Segurança

- [ ] segredos mascarados;
- [ ] autorização;
- [ ] rate limit;
- [ ] logs seguros;
- [ ] auditoria.

## Qualidade

- [ ] testes;
- [ ] análise estática;
- [ ] formatação;
- [ ] documentação;
- [ ] changelog.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
