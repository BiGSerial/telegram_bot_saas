# 006 — Ingestão de Updates

## Modelo

Cada Update recebido deve ser persistido antes do processamento assíncrono.

## Chave de idempotência

```text
(bot_id, update_id)
```

## Pipeline

```mermaid
flowchart LR
    Request --> Authenticate
    Authenticate --> Parse
    Parse --> Deduplicate
    Deduplicate --> Persist
    Persist --> Enqueue
    Enqueue --> Respond
```

## Estados

- received;
- queued;
- processing;
- processed;
- ignored;
- retryable_failure;
- permanent_failure.

## Regras

- Update duplicado retorna sucesso sem repetir efeitos.
- Payload inválido não entra na fila.
- Tipo não utilizado pode ser marcado como `ignored`.
- Exceção do handler não apaga o payload original.
- Retries devem preservar correlation e causation IDs.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
