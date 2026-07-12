# 017 — Cache, locks e rate limit

## Cache

Usar para:

- configurações estáveis;
- capabilities recentes;
- read models;
- resultados custosos;
- sessões.

## Locks

Usar para:

- resgate concorrente;
- ativação duplicada;
- reconciliação do mesmo bot;
- publicação da mesma outbox;
- comando Telegram por recurso sensível.

## Rate limit

Aplicar por:

- IP;
- usuário administrativo;
- tenant;
- bot;
- usuário Telegram;
- endpoint externo.

## Regra

Cache nunca substitui banco transacional. Locks distribuídos precisam de TTL e tratamento de perda.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
