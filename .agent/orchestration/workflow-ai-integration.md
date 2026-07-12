# Workflow — Integração de IA

1. Product Analyst define atores, canais, transparência, handoff e comportamento esperado.
2. Privacy Engineer define dados, finalidade, retenção e transferências.
3. AI Integration Engineer valida APIs e capacidades oficiais atuais.
4. Domain e Solution Architects definem boundary, contratos e ADR.
5. Security modela prompt injection, exfiltração, tools, abuso e custos.
6. QA cria dataset e métricas de qualidade antes da implementação.
7. Tarefas são decompostas por provider e capacidade.
8. Backend implementa texto sem tools mutáveis atrás de feature flag.
9. Evals, contract tests, tenant tests e failure tests bloqueiam ativação.
10. Operations valida budget alerts, kill switch, fallback e runbook.

Não implementar múltiplos providers, memória, RAG, tools e UI em uma única tarefa.
