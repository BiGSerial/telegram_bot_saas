# 014 — Mensagens e formatação

## Métodos essenciais

- `sendMessage`
- `editMessageText`
- `deleteMessage`, somente quando necessário
- `answerCallbackQuery`

## Conteúdo

Centralizar templates de:

- boas-vindas;
- ativação confirmada;
- ticket inválido;
- acesso expirado;
- pedido aprovado ou recusado;
- erro temporário;
- instruções de suporte.

## Formatação

Escolher uma estratégia consistente entre entidades formatadas, HTML, MarkdownV2 ou recursos mais recentes. Conteúdo dinâmico deve ser escapado corretamente.

## Botões

Preferir inline keyboard para ações contextuais. Callback data deve carregar identificadores opacos e curtos, nunca segredos ou regras completas.

## Novos recursos

Rich Messages foram adicionadas na Bot API 10.1, mas ficam fora do MVP até avaliação específica.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
