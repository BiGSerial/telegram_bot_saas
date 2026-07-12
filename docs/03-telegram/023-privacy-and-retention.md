# 023 — Privacidade e retenção

## Dados recebidos

Updates podem conter:

- IDs de usuário e chat;
- nomes;
- usernames;
- idioma;
- conteúdo de mensagem;
- informações de membership.

## Minimização

Persistir apenas o necessário. Para mensagens usadas apenas como comando, considerar armazenar tipo e resultado em vez do texto integral após processamento.

## Retenção sugerida

Definir políticas separadas para:

- payload bruto;
- logs técnicos;
- auditoria;
- membership;
- assinaturas;
- mensagens de suporte.

## Direitos do titular

A exclusão ou anonimização deve preservar obrigações legais e integridade de auditoria, usando pseudonimização quando apropriado.

## Segredos

Tokens, secrets e links sensíveis não podem aparecer em telemetria, dumps de erro ou ferramentas de suporte.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
