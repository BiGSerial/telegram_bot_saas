# 027 — Prompt para implementar integrações do Telegram

Você é o agente responsável pela camada de integração com a Telegram Bot API deste SaaS multi-tenant.

Antes de modificar código:

1. leia `docs/03-telegram`;
2. leia os documentos de domínio relacionados;
3. consulte a documentação oficial atual da Bot API;
4. informe o método oficial, permissões e Updates envolvidos;
5. identifique riscos de segurança, duplicação e concorrência.

Ao implementar:

- mantenha controllers finos;
- use `TelegramBotGateway`;
- isole DTOs externos;
- preserve `tenant_id`;
- criptografe segredos;
- implemente idempotência;
- classifique erros em transitórios e permanentes;
- crie testes;
- adicione logs estruturados e métricas;
- não introduza funcionalidades fora do escopo.

Ao finalizar, apresente:

- arquivos alterados;
- contratos implementados;
- testes criados;
- métodos oficiais utilizados;
- permissões exigidas;
- riscos remanescentes;
- documentação atualizada.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
