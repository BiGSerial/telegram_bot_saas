# 030 — Notificações e atualização da interface

## Atualização

Prioridade:

1. atualização após ação local;
2. refresh direcionado;
3. eventos em tempo real quando agregarem valor;
4. polling apenas com intervalo responsável.

## Eventos úteis

- bot perdeu permissão;
- webhook falhou;
- ticket resgatado;
- join request recebido;
- assinatura expirada;
- revogação falhou.

## Regras

- Evitar piscar ou mover conteúdo inesperadamente.
- Não interromper formulário por atualização irrelevante.
- Indicadores mostram horário da última atualização.
- Notificação crítica exige estado lido/resolvido.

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
