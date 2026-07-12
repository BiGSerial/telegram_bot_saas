# 012 — Validação

## Camadas

### Sintática
Form Requests validam formato, presença, tamanho e tipos.

### Autorização
Policies e guards verificam capacidade do ator.

### Negócio
Casos de uso e domínio validam invariantes.

### Externa
Gateways confirmam realidade no Telegram ou integração.

## Regras

- Não duplicar regra de negócio apenas no frontend.
- Validação de tenant ocorre antes da resolução do recurso.
- IDs externos são tratados como strings ou inteiros seguros.
- URLs e secrets têm limites de tamanho.
- Payloads JSON recebem schema e tamanho máximo.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
