# 001 — Stack do backend

## Stack de referência

| Componente | Escolha |
|---|---|
| Linguagem | PHP 8.4+ |
| Framework | Laravel 13 |
| Banco principal | PostgreSQL |
| Cache e locks | Redis |
| Filas | Redis inicialmente |
| API | REST JSON |
| Autenticação do painel | sessão segura |
| Autenticação de API | token conforme necessidade |
| Testes | PHPUnit ou Pest |
| Análise estática | PHPStan/Larastan |
| Formatação | Laravel Pint |
| Containers | Docker |

## Decisões

- O framework acelera infraestrutura, não define o domínio.
- Recursos experimentais de PHP só entram após análise de compatibilidade.
- Enums nativos representam estados fechados.
- Objetos imutáveis ou `readonly` são preferidos para DTOs e value objects.
- PostgreSQL é a fonte transacional principal.
- Redis não é fonte definitiva de assinaturas ou auditoria.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
