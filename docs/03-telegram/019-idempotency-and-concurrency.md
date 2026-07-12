# 019 — Idempotência e concorrência

## Pontos críticos

- ingestão de Update;
- resgate de ticket;
- aprovação de join request;
- criação de convite;
- ativação ou renovação;
- remoção de membro;
- processamento de webhook externo.

## Chaves sugeridas

- Update: `(bot_id, update_id)`;
- evento externo: `(endpoint_id, external_event_id)`;
- ticket: hash único;
- comando: `operation_key`;
- callback: token opaco de uso controlado.

## Concorrência

Usar transações, locks de banco ou locks distribuídos em recursos disputados. A ordem lógica deve ser previsível para evitar deadlocks.

## Resultado idempotente

Repetir uma solicitação já concluída deve retornar o estado conhecido, não executar novamente o efeito.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
