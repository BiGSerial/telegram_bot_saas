# 003 — Contrato de tarefa agêntica

Toda tarefa deve possuir:

- objetivo;
- contexto;
- escopo;
- fora de escopo;
- documentos relacionados;
- dependências;
- restrições;
- entregáveis;
- critérios de aceite;
- riscos conhecidos.

## Exemplo

```yaml
task:
  id: ACCESS-017
  objective: Implementar resgate de ticket
  module: Access
  skills:
    - domain-architect
    - backend-engineer
    - qa-engineer
  dependencies:
    - ticket-domain
    - subscription-domain
  acceptance:
    - idempotent
    - tenant isolated
    - tested
```

## Regra

Tarefa ambígua deve ser resolvida consultando documentação existente antes de assumir comportamento.
