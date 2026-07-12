# 011 — Formulários

## Componentes

- text input;
- password/secret input;
- textarea;
- select;
- combobox;
- checkbox;
- radio group;
- toggle;
- date/time;
- duration;
- tags;
- code input;
- file input, quando necessário.

## Estrutura do campo

```text
Label
Control
Hint
Validation message
```

## Regras

- Label explícito.
- Obrigatoriedade indicada de forma consistente.
- Erro próximo ao campo e resumo no topo quando útil.
- Valores não são apagados após falha.
- Segredos possuem mostrar/ocultar controlado.
- Campos condicionais mantêm leitura lógica.
- Enter não deve acionar ação destrutiva inesperada.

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
