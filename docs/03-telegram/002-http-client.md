# 002 — Cliente HTTP da Bot API

## Endpoint

O cliente utiliza o endpoint HTTPS oficial da Bot API e autentica chamadas com o token do bot na URL conforme especificação oficial.

## Abstração

Criar uma interface de domínio:

```text
TelegramBotGateway
```

Implementação inicial:

```text
TelegramHttpBotGateway
```

Controllers e regras de negócio não devem montar URLs ou payloads diretamente.

## Requisitos

- timeout de conexão;
- timeout total;
- retry apenas quando seguro;
- métricas por método;
- correlation ID interno;
- mascaramento do token;
- desserialização tolerante a campos novos;
- validação de `ok`, `result`, `description`, `error_code` e `parameters`.

## Métodos idempotentes e comandos

Consultas podem admitir retry mais amplo. Comandos que criam recursos devem usar controle interno para evitar duplicação lógica.

## Antipadrões

- usar token em log;
- chamar a API diretamente de controllers;
- repetir automaticamente qualquer erro;
- acoplar modelo de domínio ao JSON bruto do Telegram.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
