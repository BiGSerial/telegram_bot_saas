# 016 — Política de testes para agentes

## Ordem

1. invariantes;
2. casos de uso;
3. integração;
4. API;
5. UI;
6. end-to-end crítico.

## Todo bug

Bug corrigido deve receber teste de regressão quando tecnicamente viável.

## Concorrência

Fluxos de ticket, assinatura, webhook e Update precisam de cenários duplicados ou concorrentes.

## Agentes

Agente implementador escreve testes.

Agente QA revisa lacunas.

## Regra

QA não é o lugar onde a equipe terceiriza responsabilidade por qualidade.
