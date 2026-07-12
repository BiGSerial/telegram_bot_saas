# 013 — Modelo de Epic

```yaml
epic:
  id: EPIC-ACCESS
  title: Access Lifecycle
  objective: Gerenciar concessão e revogação de acesso
  dependencies:
    - EPIC-BOTS
    - EPIC-CHATS
    - EPIC-SUBSCRIPTIONS
  owner_skill: domain-architect
  reviewers:
    - telegram-engineer
    - application-security-engineer
  exit_criteria:
    - idempotent
    - observable
    - recoverable
```

Epic agrupa capacidade de produto. Não deve ser usado como tarefa de implementação direta.

## Identidade

O ID canônico de um epic é o nome completo do arquivo sem `.md`, por exemplo `EPIC-080-access-lifecycle`. Tarefas e dependências devem usar esse ID exato, sem abreviações.
