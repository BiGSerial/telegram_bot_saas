# Evidencias e suposicoes

Esta politica e obrigatoria em planejamento, implementacao, revisao e handoff.

## Classes de afirmacao

- `FACT`: verificado em arquivo, teste, execucao, contrato oficial ou decisao registrada.
- `INFERENCE`: conclusao derivada de facts; deve listar os facts que a sustentam.
- `ASSUMPTION`: hipotese reversivel usada apenas para avancar trabalho nao critico.
- `UNKNOWN`: informacao ausente que nao pode ser inferida com seguranca.

## O que exige evidencia

- regra de negocio e transicao de estado;
- permissao e isolamento de tenant;
- schema, campo, evento ou endpoint;
- comportamento de Telegram ou provedor externo;
- resultado de teste, comando, migration ou deploy;
- compatibilidade, conclusao e status de backlog.

## Suposicoes proibidas

Um agente nao pode usar `ASSUMPTION` para:

- adicionar ou remover requisito;
- escolher comportamento financeiro, juridico ou de privacidade;
- definir default destrutivo;
- enfraquecer autenticacao, autorizacao ou isolamento;
- inventar capacidade de API externa;
- marcar tarefa como `DONE`.

## Quando faltar informacao

1. Pesquise nas fontes de verdade locais.
2. Verifique contratos oficiais quando houver integracao externa.
3. Registre o item como `UNKNOWN` e seu impacto.
4. Continue somente partes independentes e reversiveis.
5. Solicite decisao quando alternativas mudarem comportamento observavel ou dados.

## Formato de evidencia

Use caminho e linha, ID de ADR, nome do teste ou comando executado com resultado. Links genericos e memoria do agente nao sao evidencia suficiente.
