# Guia de trabalho para agentes

Este arquivo e o ponto de entrada obrigatorio para qualquer agente que trabalhe neste repositorio.

## Ordem de leitura

1. `README.md` — mapa do repositorio e estado atual.
2. `docs/README.md` — indice da documentacao por assunto.
3. `.agent/rules/agent-rules.md` — regras gerais de execucao.
4. `.agent/orchestration/orchestrator.md` — escolha do fluxo de trabalho.
5. `.agent/rules/evidence-and-assumptions.md` — politica contra suposicoes.
6. O `README.md` da area afetada e apenas os documentos necessarios para a tarefa.

## Fonte de verdade

- Produto e regras de negocio: `docs/00-foundation/`.
- Arquitetura e decisoes: `docs/01-architecture/` e `docs/decisions-recommended/`.
- Modelo de dominio: `docs/02-domain/`.
- Integracao Telegram: `docs/03-telegram/`.
- Implementacao: `docs/04-backend/` e `docs/05-frontend-ui/`.
- Seguranca e privacidade: `docs/06-security-privacy/`.
- Operacao: `docs/07-devops-infrastructure/` e `runbooks/`.
- Processo agêntico: `docs/08-agentic-development/` e `.agent/`.
- Planejamento: `docs/09-delivery-roadmap/` e `backlog/`.

## Regra de escopo

Leia primeiro, altere depois. Nao invente requisitos ausentes. Se houver conflito, a regra mais especifica da area vence; decisoes arquiteturais e regras de negocio exigem registro explicito. Preserve mudancas existentes e limite cada entrega ao contrato da tarefa.

## Fluxo minimo

1. Identifique a tarefa e suas dependencias no backlog.
2. Selecione a skill em `.agent/skills/` e o workflow em `.agent/orchestration/`.
3. Registre criterios de aceite antes de implementar.
4. Implemente a menor mudanca completa.
5. Execute os testes e validacoes proporcionais ao risco.
6. Entregue resumo, arquivos alterados, evidencias e riscos residuais.

Nao mova ou duplique fontes de verdade sem atualizar os indices e todas as referencias.

## Protocolo contra alucinacao

- Toda afirmacao sobre o produto deve apontar para um documento, contrato, teste ou decisao do usuario.
- Diferencie explicitamente `FACT`, `INFERENCE`, `ASSUMPTION` e `UNKNOWN` durante o planejamento.
- `ASSUMPTION` nunca pode criar regra de negocio, permissao, estado, campo persistido ou integracao externa.
- Se uma informacao obrigatoria estiver `UNKNOWN`, pare somente a parte bloqueada e registre uma pergunta objetiva.
- Nao declare arquivo, API, teste, migration ou comportamento que nao tenha sido verificado.
- Para APIs externas, valide a documentacao oficial atual antes de implementar.
