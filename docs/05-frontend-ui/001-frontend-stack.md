# 001 — Stack do frontend

## Escolhas

| Camada | Tecnologia |
|---|---|
| Renderização | Blade |
| Reatividade de servidor | Livewire 4 |
| CSS | Tailwind CSS 4 |
| Comportamento local | Alpine.js |
| Build | Vite |
| Ícones | biblioteca SVG consistente |
| Gráficos | biblioteca definida por ADR |
| Testes | Livewire tests, feature tests e browser tests críticos |

## Critérios

Livewire será usado para telas administrativas orientadas a formulários, tabelas, filtros, modais e ações de domínio. Alpine será usado para estados puramente visuais e efêmeros.

## Restrições

- Não duplicar o mesmo estado em Livewire e Alpine sem necessidade.
- Não criar SPA apenas por preferência técnica.
- Não inserir JavaScript inline disperso.
- Não utilizar classes Tailwind montadas dinamicamente de modo que escapem da detecção do build.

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
