# 017 — Rate limits e controle de vazão

## Princípio

Os limites do Telegram podem variar por método e contexto. Não codificar números mágicos sem referência e margem operacional.

## Controles locais

- rate limit por bot;
- limite por chat;
- limite por usuário;
- fila separada para comandos do Telegram;
- atraso programado;
- prioridade para revogação e segurança;
- circuit breaker em falha sistêmica.

## Resposta 429

Quando a API retornar parâmetros de retry, respeitar o intervalo informado. O job deve ser reagendado sem bloquear o worker.

## Broadcast

Envios em massa não fazem parte do núcleo do MVP. Caso sejam adicionados, exigem fila, segmentação, observabilidade e estratégia específica de throughput.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
