# 012 — Política de commits para agentes

## Princípio

Um commit deve representar uma mudança coerente.

## Formato sugerido

```text
type(scope): summary
```

Tipos:

- feat
- fix
- refactor
- test
- docs
- chore
- security

## Exemplos

```text
feat(access): add ticket redemption use case
test(access): cover concurrent ticket redemption
docs(telegram): document join request flow
```

## Regras

- não misturar refactor amplo com feature;
- não incluir secrets;
- não alterar lock files sem motivo;
- descrever migration no commit quando relevante.
