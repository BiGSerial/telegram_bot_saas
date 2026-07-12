# Fase 9 — Skills e desenvolvimento agêntico

Esta fase define como agentes de IA devem trabalhar no projeto.

## Objetivo

Evitar que um único agente:

- misture arquitetura e implementação sem análise;
- altere vários módulos sem contrato;
- invente regras;
- ignore documentação;
- pule testes;
- crie dívida arquitetural silenciosa.

## Modelo

O projeto utiliza agentes especializados por responsabilidade.

```text
Orchestrator
   |
   +-- Product Analyst
   +-- Solution Architect
   +-- Domain Architect
   +-- Backend Engineer
   +-- Telegram Engineer
   +-- Frontend Engineer
   +-- Security Engineer
   +-- DevOps Engineer
   +-- QA Engineer
   +-- Documentation Engineer
```

O Orchestrator coordena. Especialistas analisam e executam dentro de seus limites.

## Regra central

Nenhum agente recebe autoridade implícita para alterar arquitetura, regras de negócio ou contratos fora de sua skill.
