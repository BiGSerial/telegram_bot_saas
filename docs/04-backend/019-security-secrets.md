# 019 — Segredos e criptografia

## Segredos

- token do bot;
- webhook secret;
- API keys;
- assinatura HMAC;
- credenciais de infraestrutura.

## Regras

- criptografia em repouso;
- chave fora do banco;
- rotação;
- acesso mínimo;
- mascaramento;
- não expor em exceptions;
- não salvar no frontend;
- não enviar em eventos de domínio.

## Laravel

Usar serviços de criptografia de forma encapsulada. O domínio recebe uma referência segura ou gateway, não conhece `Crypt` diretamente.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
