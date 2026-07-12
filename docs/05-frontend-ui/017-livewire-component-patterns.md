# 017 — Padrões de componentes Livewire

## Uso recomendado

- filtros;
- paginação;
- formulários;
- ações com validação;
- modais controlados;
- dashboards;
- tabelas;
- atualizações assíncronas.

## Regras

- Propriedades públicas mínimas.
- Dados sensíveis nunca confiados apenas ao estado do componente.
- Autorização executada em cada ação.
- Validação próxima da ação.
- Queries otimizadas.
- Componentes divididos por responsabilidade.
- Eventos usados com parcimônia.
- `wire:key` estável em coleções.
- Loading states específicos.

## Antipadrões

- componente com centenas de linhas e vários fluxos;
- regra de negócio no componente;
- propriedade pública contendo model inteiro sensível;
- polling agressivo sem necessidade.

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
