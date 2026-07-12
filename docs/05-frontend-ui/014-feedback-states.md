# 014 — Feedback e estados da interface

## Estados obrigatórios

- initial;
- loading;
- refreshing;
- success;
- empty;
- validation error;
- permission denied;
- external service error;
- offline/degraded;
- partial data.

## Feedback

### Toast
Confirmação breve de ação não crítica.

### Inline alert
Problema ou contexto ligado à região.

### Banner
Condição global, como Telegram indisponível ou tenant suspenso.

### Status panel
Falha operacional que exige ação.

## Regra

A interface nunca deve ficar silenciosa após ação. Também não deve declarar sucesso antes da confirmação necessária.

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
