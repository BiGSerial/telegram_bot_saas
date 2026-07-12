# 017 — Update do Telegram

## Definição

Envelope recebido pelo webhook oficial do bot.

## Campos locais

- bot_id;
- update_id;
- update_type;
- payload;
- received_at;
- processed_at;
- status;
- attempts;
- correlation_id;
- error_code.

## Segurança do webhook

O endpoint deve validar o cabeçalho `X-Telegram-Bot-Api-Secret-Token` quando o webhook tiver sido configurado com `secret_token`.

## Idempotência

Criar restrição única em `(bot_id, update_id)`.

## Processamento

```mermaid
flowchart LR
    HTTP[Webhook HTTPS] --> Validate[Validar rota e secret]
    Validate --> Persist[Persistir Update]
    Persist --> Queue[Publicar job]
    Queue --> Route[Classificar tipo]
    Route --> Handler[Handler idempotente]
    Handler --> Projection[Atualizar projeções]
    Handler --> Audit[Auditoria]
```

## Retenção

Separar payload operacional de longo prazo e logs temporários conforme política de privacidade.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
