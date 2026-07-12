# Fase 6 — Frontend, UX e telas

Esta fase define a arquitetura da interface administrativa do SaaS de gerenciamento de bots do Telegram.

## Implementação de referência

- Blade;
- Livewire 4;
- Tailwind CSS 4;
- Alpine.js para comportamento local;
- Vite para build;
- componentes reutilizáveis;
- interface responsiva;
- acessibilidade como requisito de entrega.

## Objetivo

Construir uma interface operacional clara para:

- administrar tenants e usuários;
- registrar bots;
- conectar canais e grupos;
- configurar planos;
- emitir tickets;
- acompanhar assinaturas;
- tratar falhas;
- consultar auditoria;
- monitorar a integração com Telegram.

## Regra principal

A interface não inventa regras. Ela apresenta estados, solicita comandos e explica consequências. Validação e autorização continuam obrigatórias no backend.
