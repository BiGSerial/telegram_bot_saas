# 015 — Limites de segurança dos agentes

## Agentes nunca devem

- imprimir secrets;
- copiar `.env` integral;
- incluir tokens em prompts;
- registrar credenciais em documentação;
- desabilitar autorização para testar;
- remover controles sem análise;
- executar operação destrutiva ampla sem filtro.

## Dados reais

Preferir fixtures e dados sintéticos.

## Produção

Comandos de produção devem declarar:

- ambiente;
- impacto;
- pré-condição;
- validação;
- rollback.

## Regra

Rapidez de execução não justifica atravessar um controle de segurança.
