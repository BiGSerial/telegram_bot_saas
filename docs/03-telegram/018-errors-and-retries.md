# 018 — Erros e retries

## Categorias

### Transitórios

- timeout;
- falha de rede;
- indisponibilidade temporária;
- rate limit;
- erro 5xx.

### Permanentes ou de regra

- token inválido;
- bot removido;
- chat inexistente;
- permissão ausente;
- usuário protegido;
- payload inválido.

## Estratégia

```mermaid
flowchart TD
    Error --> Classify
    Classify -->|Transient| Retry
    Classify -->|Rate limit| Schedule
    Classify -->|Permission| DegradeChat
    Classify -->|Invalid token| DisableBot
    Classify -->|Business conflict| Record
```

## Regras

- backoff exponencial com jitter;
- limite de tentativas;
- dead-letter;
- alerta para falha permanente;
- não repetir comando sem avaliar duplicação;
- preservar descrição e código sem expor segredos.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
