# Fase 5 — Backend e camada de aplicação

Esta fase define como implementar o backend do SaaS, usando uma arquitetura modular e orientada a casos de uso.

## Implementação de referência

- PHP 8.4 ou versão suportada definida pelo projeto;
- Laravel 13;
- PostgreSQL;
- Redis;
- filas assíncronas;
- API REST versionada;
- integração Telegram atrás de um gateway.

## Objetivo arquitetural

O sistema começa como monólito modular. Módulos compartilham o processo de implantação, mas não devem compartilhar livremente regras, tabelas ou detalhes internos.

## Estrutura resumida

```text
app/
├── Modules/
│   ├── Identity/
│   ├── Tenancy/
│   ├── Telegram/
│   ├── Access/
│   ├── Integration/
│   ├── Operations/
│   └── Audit/
├── Shared/
└── Support/
```

## Regra principal

Controllers recebem requisições. Casos de uso coordenam ações. O domínio protege invariantes. Infraestrutura conversa com banco, Redis, Telegram e serviços externos.
