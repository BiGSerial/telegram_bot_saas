# 002 — Limites dos módulos

## Módulos

### Identity
Usuários administrativos, autenticação, papéis e permissões.

### Tenancy
Tenant, configuração, limites e ciclo de vida.

### Telegram
Bots, chats, Updates e comandos da Bot API.

### Access
Planos, tickets, assinaturas, convites e memberships.

### Integration
Webhooks externos, API pública e integrações do tenant.

### Operations
Jobs, notificações, reconciliação e relatórios operacionais.

### Audit
Auditoria de negócio e segurança.

## Regras

- Um módulo não consulta tabelas privadas de outro diretamente.
- Comunicação síncrona ocorre por interfaces de aplicação.
- Comunicação assíncrona ocorre por eventos.
- Models Eloquent não atravessam fronteiras como contratos públicos.
- Cada módulo possui migrations, policies, testes e documentação próprios.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
