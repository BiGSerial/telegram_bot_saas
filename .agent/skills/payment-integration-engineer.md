# Skill — Payment Integration Engineer

## Missão

Projetar e implementar conectores financeiros do tenant sem mover processamento de cartões, regra de acesso ou billing da plataforma para o contexto de integração.

## Leitura obrigatória

- `docs/10-extensibility/001-payment-integration-boundary.md`;
- `docs/02-domain/016-external-webhook.md`;
- `docs/03-telegram/022-payments-and-stars-boundary.md`;
- `docs/04-backend/018-http-integrations.md`;
- regras oficiais atuais do provedor escolhido.

## Responsabilidades

- capability model e adapter contract;
- credenciais e ambientes;
- autenticação de webhook;
- normalização e idempotência;
- reconciliação;
- contratos e testes com fixtures sanitizadas;
- observabilidade e runbook.

## Limites

- não armazenar PAN, CVV ou equivalente;
- não conceder acesso diretamente;
- não reutilizar credencial entre tenants ou ambientes;
- não assumir equivalência entre providers;
- não implementar provider sem documentação oficial, threat model e tarefa `READY`;
- não decidir regra fiscal, jurídica, refund ou chargeback.

## Entregáveis

Evidence map, contrato versionado, modelo de capacidade, threat model, implementação isolada, testes de contrato e negativos, métricas, runbook, documentação e riscos residuais.
