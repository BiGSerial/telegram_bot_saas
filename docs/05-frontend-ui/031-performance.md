# 031 — Performance do frontend

## Objetivos

- resposta inicial rápida;
- interações previsíveis;
- payloads pequenos;
- atualizações Livewire localizadas;
- listas paginadas;
- assets otimizados.

## Práticas

- lazy loading de painéis caros;
- debounce em busca;
- eager loading consciente;
- evitar N+1;
- skeleton apenas quando útil;
- imagens e ícones otimizados;
- cache para read models;
- bundle sem bibliotecas redundantes.

## Medição

Registrar tempos de tela, endpoints lentos e componentes com payload excessivo.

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
