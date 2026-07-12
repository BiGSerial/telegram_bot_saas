# 007 — Repositórios e persistência

## Quando usar repositório

Usar interfaces para agregados importantes e fronteiras que precisam de testes ou desacoplamento.

```php
interface SubscriptionRepository
{
    public function findForUpdate(SubscriptionId $id): ?Subscription;
    public function save(Subscription $subscription): void;
}
```

## Regras

- Repositório trabalha com conceitos do domínio.
- Não criar repositório genérico universal.
- Query Builder pode atender relatórios e read models.
- Toda consulta multi-tenant inclui tenant no predicado.
- Operações concorrentes usam lock apropriado.
- Paginação obrigatória em listas potencialmente grandes.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
