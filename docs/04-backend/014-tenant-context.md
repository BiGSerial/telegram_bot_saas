# 014 — Contexto do tenant

## Resolução

O tenant pode ser resolvido por:

- usuário autenticado e workspace selecionado;
- subdomínio;
- token da API;
- endpoint de webhook;
- bot interno associado à rota.

## TenantContext

Criar um objeto de escopo por requisição ou job:

```php
interface TenantContext
{
    public function id(): string;
}
```

## Regras

- Nenhum fallback silencioso para tenant padrão.
- Jobs carregam `tenant_id`.
- Logs incluem `tenant_id`.
- Cache inclui tenant na chave.
- Eventos incluem tenant.
- Comandos CLI multi-tenant exigem seleção explícita ou iteração segura.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
