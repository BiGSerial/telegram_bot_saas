# 008 — Transações e efeitos após commit

## Princípio

Mudanças relacionadas devem ser atômicas.

## Exemplo

O resgate do ticket pode envolver:

1. bloquear ticket;
2. validar estado;
3. criar ou renovar assinatura;
4. marcar ticket como resgatado;
5. gravar outbox;
6. commit.

Somente depois do commit:

- criar convite;
- enviar mensagem;
- publicar notificação;
- chamar serviço externo.

## Regras

- Não manter transação aberta durante chamada HTTP.
- Jobs e listeners dependentes do estado novo devem executar após commit.
- Deadlocks recebem retry controlado.
- Falha externa não desfaz silenciosamente estado já confirmado; cria compensação.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
