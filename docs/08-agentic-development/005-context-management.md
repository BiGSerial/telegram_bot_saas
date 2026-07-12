# 005 — Gestão de contexto

## Problema

Tarefas grandes degradam quando o agente mantém contexto excessivo e mistura decisões antigas com trabalho atual.

## Estratégia

Cada tarefa deve criar um contexto mínimo:

- objetivo atual;
- módulo;
- entidades;
- contratos;
- arquivos relacionados;
- decisões relevantes.

## Context snapshot

Antes de implementação extensa, produzir:

```text
Goal
Module
Domain rules
Architecture constraints
Affected files
External APIs
Security requirements
Tests
```

## Regra

Não carregar mentalmente o repositório inteiro. Recuperar contexto sob demanda.
