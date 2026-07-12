# 024 — Qualidade de código

## Ferramentas

- Laravel Pint;
- PHPStan/Larastan;
- testes;
- cobertura orientativa;
- análise de dependências;
- scanner de segredos;
- Composer audit.

## Padrões

- `declare(strict_types=1);`
- tipos de parâmetros e retorno;
- enums para estados;
- DTOs imutáveis;
- exceptions específicas;
- métodos curtos e nomeados pelo negócio;
- sem arrays mágicos atravessando camadas.

## Definition of Done

- regra documentada;
- testes;
- análise estática;
- migration revisada;
- observabilidade;
- segurança;
- contrato de API atualizado.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
