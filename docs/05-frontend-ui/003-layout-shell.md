# 003 — Shell da aplicação

## Estrutura

```text
AppShell
├── SkipLink
├── Sidebar
├── Topbar
│   ├── TenantSwitcher
│   ├── GlobalSearch
│   ├── Notifications
│   └── UserMenu
├── Breadcrumbs
├── PageHeader
├── MainContent
└── ToastRegion
```

## Desktop

- sidebar persistente ou recolhível;
- conteúdo com largura adequada à tarefa;
- cabeçalho de página com título, contexto e ação primária;
- ações secundárias agrupadas.

## Mobile

- menu em drawer;
- ações importantes acessíveis sem rolagem excessiva;
- tabelas adaptadas;
- modais extensos convertidos em painel ou página quando necessário.

## Regra

O layout deve preservar contexto de tenant e ambiente visivelmente, reduzindo operações no workspace errado.

## Referências oficiais

- Laravel 13 — Frontend: https://laravel.com/docs/13.x/frontend
- Laravel 13 — Starter Kits: https://laravel.com/docs/13.x/starter-kits
- Livewire 4 — Documentation: https://livewire.laravel.com/docs/4.x
- Livewire 4 — Components: https://livewire.laravel.com/docs/4.x/components
- Tailwind CSS — Documentation: https://tailwindcss.com/docs
- Tailwind CSS — Upgrade Guide: https://tailwindcss.com/docs/upgrade-guide
- Alpine.js — Documentation: https://alpinejs.dev/start-here
- WCAG Overview: https://www.w3.org/WAI/standards-guidelines/wcag/

## Regra de precedência

As regras de produto, domínio, segurança e arquitetura deste repositório prevalecem sobre decisões puramente visuais. A documentação oficial das bibliotecas prevalece para APIs, sintaxe e comportamento técnico.
