# 005 — Segurança do webhook do Telegram

## Controles obrigatórios

- HTTPS;
- rota não enumerável;
- validação do secret enviado no cabeçalho;
- limite de tamanho do corpo;
- content type esperado;
- rate limit defensivo;
- persistência idempotente;
- resposta rápida;
- processamento assíncrono.

## Cabeçalho

Quando `setWebhook` utiliza `secret_token`, o Telegram envia o valor no cabeçalho:

```text
X-Telegram-Bot-Api-Secret-Token
```

A comparação deve ser feita de maneira resistente a timing attacks.

## Resposta HTTP

Depois de validar e persistir o Update, responder rapidamente com sucesso. Não executar fluxos demorados dentro da requisição.

## Dados sensíveis

O payload pode conter nomes, usernames, mensagens e identificadores. Aplicar retenção, acesso restrito e redação de logs conforme LGPD.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
