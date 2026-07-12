# 006 — Decomposição de tarefas

## Tarefa adequada

Uma tarefa agêntica deve produzir um resultado verificável e pequeno o suficiente para revisão.

## Exemplo ruim

```text
Criar todo o sistema de assinaturas.
```

## Exemplo melhor

```text
Definir agregado Subscription.
Criar migrations.
Criar repositório.
Implementar ActivateSubscription.
Implementar ExpireSubscription.
Criar testes.
Expor consultas.
Criar tela.
```

## Critérios

Separar quando houver:

- módulos diferentes;
- migrations complexas;
- integração externa;
- mudança arquitetural;
- mais de um fluxo crítico;
- risco alto.

## Regra

A decomposição deve preservar dependências explícitas.
