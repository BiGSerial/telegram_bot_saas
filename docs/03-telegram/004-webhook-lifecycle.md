# 004 — Ciclo de vida do webhook

## Métodos

- `setWebhook`
- `getWebhookInfo`
- `deleteWebhook`

## Configuração recomendada

- URL HTTPS exclusiva por bot ou identificador opaco;
- `secret_token`;
- `allowed_updates` explícito;
- `drop_pending_updates` somente em operação consciente;
- limite de conexões conforme capacidade da infraestrutura.

## Fluxo de ativação

1. gerar identificador opaco da rota;
2. gerar secret;
3. armazenar o secret criptografado;
4. chamar `setWebhook`;
5. consultar `getWebhookInfo`;
6. marcar webhook como ativo somente após confirmação.

## Rotação

Ao trocar token, domínio ou secret:

1. pausar novos comandos;
2. reconfigurar webhook;
3. verificar com `getWebhookInfo`;
4. retomar processamento;
5. auditar a operação.

## Remoção

`deleteWebhook` não deve ser usado como rotina de suspensão temporária sem considerar Updates pendentes.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
