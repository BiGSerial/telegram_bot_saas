# 013 — Autenticação e autorização

## Painel

- sessão segura;
- cookie `HttpOnly`;
- cookie `Secure`;
- `SameSite`;
- proteção CSRF;
- confirmação de senha para ações críticas;
- MFA planejado.

## API

Tokens com escopos mínimos quando a API pública for disponibilizada.

## Autorização

- Policies por recurso;
- permissões RBAC;
- tenant obrigatório;
- ownership validado;
- negação por padrão.

## Regra crítica

Nunca resolver um recurso globalmente e depois verificar tenant. A consulta inicial deve estar limitada ao tenant autorizado.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
