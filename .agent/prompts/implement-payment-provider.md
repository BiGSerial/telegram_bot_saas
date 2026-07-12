# Prompt — Implementar adapter de pagamento

Implemente somente para um provider e uma tarefa `READY`.

Antes de codificar:

1. valide IDs e evidence map;
2. consulte documentação oficial atual do provider;
3. liste capacidades suportadas e não suportadas;
4. confirme autenticação, ambientes, limites e semântica de retry;
5. valide ADR e threat model;
6. confirme que nenhum dado de cartão entra no sistema.

Entregue adapter isolado, configuração por tenant e ambiente, webhook autenticado, normalização, idempotência, fixtures sanitizadas, testes de contrato e negativos, observabilidade, runbook e documentação.

Não invente campos, estados ou equivalência com outro provider. Não atualize `Access` diretamente.
