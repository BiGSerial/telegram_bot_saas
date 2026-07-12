# 009 — Arquitetura de componentes

## Camadas

### Primitivos
- button;
- input;
- label;
- badge;
- icon;
- spinner;
- divider.

### Compostos
- field;
- select;
- combobox;
- modal;
- dropdown;
- pagination;
- data table;
- alert.

### Domínio
- bot status card;
- subscription status;
- Telegram permission checklist;
- ticket issuer;
- membership timeline.

## Regra

Componentes de domínio compõem componentes básicos. Não duplicar markup estrutural em cada tela.

## APIs

Props e slots devem ser previsíveis, tipados quando possível e documentados.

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
