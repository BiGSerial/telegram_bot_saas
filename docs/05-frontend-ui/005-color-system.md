# 005 — Sistema de cores

## Objetivos

- comunicar hierarquia;
- indicar estado;
- preservar contraste;
- funcionar em claro e escuro;
- evitar dependência exclusiva de cor.

## Estados

- sucesso: operação concluída;
- aviso: atenção sem bloqueio imediato;
- perigo: falha, revogação ou ação destrutiva;
- informação: contexto neutro;
- pendente: processamento ou espera;
- inativo: recurso sem operação atual.

## Regras

- Status inclui texto ou ícone além da cor.
- Ações destrutivas não usam a mesma aparência da ação primária.
- Links são reconhecíveis.
- Estados de foco são visíveis.
- Gráficos usam legenda e padrões diferenciáveis.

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
