# 015 — Comandos e deep links

## Comandos mínimos

- `/start`
- `/help`
- `/status`
- `/redeem`
- `/cancel`, quando houver fluxo conversacional

## Configuração

Usar métodos de comandos da Bot API para manter escopos e idiomas quando necessário.

## Deep linking

Links com `start` podem transportar parâmetro de até 64 caracteres dentro do conjunto permitido. Para dados binários ou estruturados, usar representação segura como base64url e preferencialmente um identificador opaco.

## Segurança

- nunca colocar token do bot;
- não colocar segredo duradouro;
- usar nonce ou referência curta;
- validar expiração e uso único;
- aplicar rate limit;
- não confiar no parâmetro sem consultar o backend.

## Grupos

`startgroup` pode ajudar no onboarding de bots em grupos, mas o vínculo só é concluído após verificação de identidade e permissões.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
