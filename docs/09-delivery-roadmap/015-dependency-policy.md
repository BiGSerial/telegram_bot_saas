# 015 — Política de dependências

## Hard dependency
A tarefa não pode iniciar sem o contrato anterior.

## Soft dependency
Pode iniciar com interface estabilizada.

## Review dependency
Implementação pode ocorrer, mas merge depende da revisão.

## Regras
- dependências são IDs;
- ciclos devem ser eliminados;
- tarefa bloqueada não improvisa contrato;
- mudanças em contrato reabrem consumidores afetados.
