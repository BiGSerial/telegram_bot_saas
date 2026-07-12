# 004 — Design tokens

## Categorias

- cores semânticas;
- tipografia;
- espaçamento;
- raios;
- sombras;
- bordas;
- z-index;
- duração de animação;
- breakpoints.

## Cores semânticas

```text
background
surface
surface-muted
text
text-muted
border
primary
success
warning
danger
info
focus
```

## Regra

Componentes usam tokens semânticos, não valores arbitrários repetidos.

## Tailwind CSS 4

Preferir configuração orientada a CSS e tokens centralizados conforme a versão adotada. Não copiar configuração de Tailwind 3 sem revisar o guia de migração.

## Temas

O sistema deve suportar tema claro e escuro sem alterar significado semântico ou reduzir contraste.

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
