# Recursos para agentes

Esta pasta contem os mecanismos de execucao. Ela nao substitui a documentacao de produto em `docs/`.

## Como escolher

- `catalog.json`: IDs canônicos de skills, workflows e estados.
- `rules/`: restricoes permanentes. Comece por `agent-rules.md`.
- `skills/`: responsabilidade e limites do especialista escolhido.
- `prompts/`: contratos reutilizaveis para uma atividade especifica.
- `orchestration/`: workflows, gates e passagem de estado entre atividades.

Ordem recomendada: regra geral → workflow → skill → prompt especifico.

Nomes aproximados não são válidos. Antes de delegar ou executar, confirme o identificador no catálogo.

Conteudo antigo e nao canonico fica em `legacy/` apenas para referencia historica; agentes nao devem usa-lo como fonte de verdade.
