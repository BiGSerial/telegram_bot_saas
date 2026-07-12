# Workflow — Estado da tarefa

```text
PLANNED
  ↓ refine
READY
  ↓ start
IN_PROGRESS
  ↓ implementation complete
REVIEW
  ├─ changes requested → IN_PROGRESS
  ├─ dependency issue → BLOCKED
  └─ accepted → DONE
```

BLOCKED retorna para READY quando o impedimento é resolvido.
