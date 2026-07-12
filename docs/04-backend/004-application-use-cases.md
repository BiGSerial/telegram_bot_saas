# 004 — Casos de uso

## Definição

Um caso de uso representa uma intenção completa do sistema, como:

- registrar bot;
- vincular chat;
- emitir ticket;
- resgatar ticket;
- ativar assinatura;
- aprovar entrada;
- revogar acesso.

## Estrutura

```php
final readonly class RedeemTicketCommand
{
    public function __construct(
        public string $tenantId,
        public string $ticketCode,
        public string $telegramUserId,
    ) {}
}
```

```php
interface RedeemTicket
{
    public function handle(RedeemTicketCommand $command): RedeemTicketResult;
}
```

## Regras

- Um caso de uso possui uma responsabilidade de negócio.
- Entrada por DTO tipado.
- Saída explícita.
- Não receber Request do Laravel.
- Não retornar Model Eloquent.
- Transação definida na camada de aplicação.
- Eventos publicados após commit.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
