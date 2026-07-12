# 003 — Estrutura de diretórios

## Estrutura recomendada por módulo

```text
Modules/Access/
├── Application/
│   ├── Commands/
│   ├── Queries/
│   ├── DTOs/
│   └── Services/
├── Domain/
│   ├── Entities/
│   ├── Enums/
│   ├── Events/
│   ├── Exceptions/
│   ├── Repositories/
│   ├── Services/
│   └── ValueObjects/
├── Infrastructure/
│   ├── Persistence/
│   ├── Providers/
│   └── External/
├── Presentation/
│   ├── Http/
│   ├── Console/
│   └── Resources/
├── Database/
│   ├── Migrations/
│   └── Factories/
└── Tests/
```

## Convenções

- `Domain` não depende de Laravel.
- `Application` pode depender de contratos, não de implementações externas.
- `Infrastructure` implementa contratos.
- `Presentation` traduz entrada e saída.
- Shared só recebe componentes genuinamente transversais.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
