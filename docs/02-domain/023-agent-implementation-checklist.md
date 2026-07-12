# 023 — Checklist para o agente de desenvolvimento

## Antes de implementar

- [ ] Ler o documento da entidade.
- [ ] Identificar agregado e dono da regra.
- [ ] Confirmar isolamento por tenant.
- [ ] Confirmar estado e transições permitidas.
- [ ] Consultar a Bot API oficial para métodos e permissões.
- [ ] Definir idempotência.
- [ ] Definir auditoria.
- [ ] Definir erros transitórios e permanentes.

## Banco

- [ ] UUID interno.
- [ ] IDs externos não usados como PK.
- [ ] FKs e índices.
- [ ] restrições únicas.
- [ ] timestamps e timezone.
- [ ] secrets criptografados ou hashes adequados.

## Código

- [ ] Controller fino.
- [ ] regra em serviço de domínio/use case.
- [ ] integração Telegram atrás de interface.
- [ ] testes unitários de invariantes.
- [ ] testes de integração para persistência.
- [ ] testes de contrato para payloads externos.
- [ ] logs sem credenciais.

## Finalização

- [ ] documentação atualizada.
- [ ] migration reversível.
- [ ] métricas e alertas.
- [ ] evento de domínio quando aplicável.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
