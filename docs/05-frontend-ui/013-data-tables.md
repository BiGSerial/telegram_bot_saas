# 013 — Tabelas de dados

## Recursos

- paginação;
- ordenação;
- filtros;
- busca;
- seleção;
- ações por linha;
- estado vazio;
- loading;
- erro;
- exportação quando autorizada.

## Regras

- Cabeçalhos semânticos.
- Colunas essenciais primeiro.
- Ações não devem dominar visualmente.
- Filtros ativos ficam visíveis.
- Estado da tabela pode ser refletido na URL.
- Seleção em lote mostra quantidade e escopo.
- Em mobile, usar scroll controlado ou apresentação em cartões conforme natureza dos dados.

## Performance

Consultas paginadas no servidor. Não carregar milhares de registros para filtrar no navegador.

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
