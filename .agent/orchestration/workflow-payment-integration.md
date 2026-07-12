# Workflow — Integração de pagamento

1. Product Analyst confirma problema, atores, países, moedas e fora de escopo.
2. Payment Integration Engineer valida documentação oficial e capacidades do provider.
3. Domain Architect define fatos financeiros canônicos e relação com Access.
4. Solution Architect confirma boundary e ADR.
5. Security e Privacy modelam ameaças, dados, secrets, SSRF, replay e retenção.
6. Tarefas são decompostas; nenhuma fica READY com unknown bloqueador.
7. Backend implementa contrato e adapter atrás de feature flag.
8. QA executa contract, negative, duplication, ordering, timeout e tenant tests.
9. Observability e Operations validam métricas, reconciliação e runbook.
10. Documentation registra capacidades reais e limitações.

Não misture cadastro de provider, ingestão, normalização, reconciliação, política de Access e UI em uma única tarefa.
