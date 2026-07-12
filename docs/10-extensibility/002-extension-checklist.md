# Gate de nova extensão

Uma nova integração somente pode gerar tarefas `READY` quando todos os itens aplicáveis estiverem respondidos.

## Produto e domínio

- problema, ator e resultado mensurável;
- dentro e fora de escopo;
- bounded context owner;
- estados, invariantes e erros;
- efeito sobre tenant, planos e limites;
- eventos e contratos versionados.

## Fornecedor

- documentação oficial atual;
- versão e política de mudança;
- autenticação, ambientes e capacidades;
- limites, custos, timeout e disponibilidade;
- comportamento de duplicação, ordenação e retry;
- sandbox, fixtures e testes de contrato.

## Segurança e privacidade

- threat model e trust boundaries;
- dados, finalidade, retenção e subprocessadores;
- secrets, rotação e revogação;
- SSRF, replay, abuso e isolamento de tenant;
- redaction, auditoria e resposta a incidente.

## Operação

- métricas, traces, logs e cardinalidade;
- alertas com owner e runbook;
- reconciliação e recuperação;
- feature flag, rollout e rollback;
- limites de custo e capacidade.

## Governança

- ADR quando estrutural;
- owner skill e revisores existentes no catálogo;
- unknowns resolvidos ou explicitamente bloqueadores;
- tarefas pequenas com dependências e evidências.
