# Backlog executavel

`epics/` descreve capacidades; `tasks/` contém as únicas unidades executáveis. Um agente nunca implementa um epic diretamente.

## Ordem

`EPIC-000` → `010` → `020` → `030` → `040/050` → `060/070` → `080` → `090` → `100`

Antes de executar, leia `docs/09-delivery-roadmap/003-implementation-order.md`, o documento da wave correspondente e `.agent/orchestration/mvp-execution.md`.

Nao marque trabalho como concluido sem criterios de aceite e evidencias de teste.

## Seleção determinística

1. Considere somente `tasks/**/*.md`.
2. Filtre `status: READY`.
3. Exclua tarefas com hard dependency diferente de `DONE`.
4. Ordene por wave e ID.
5. Execute exatamente uma tarefa.

Se nenhuma tarefa for elegível, reporte `NO_READY_TASK` e indique o próximo refinamento necessário.
