# 003 — Registro e validação com getMe

## Objetivo

Confirmar que o token informado pertence a um bot válido e capturar sua identidade atual.

## Fluxo

```mermaid
sequenceDiagram
    participant A as Administrador
    participant S as SaaS
    participant T as Telegram
    A->>S: informa token
    S->>T: getMe
    T-->>S: User do bot
    S->>S: validar duplicidade
    S->>S: criptografar token
    S-->>A: bot registrado
```

## Dados úteis

Persistir apenas campos necessários, como:

- ID do bot;
- username;
- nome;
- capacidades retornadas pelo método;
- data da última verificação.

## Invariantes

- Falha em `getMe` impede ativação.
- O mesmo bot não pode pertencer a tenants diferentes.
- Username pode mudar e não deve ser usado como chave.
- ID numérico do Telegram deve ser armazenado em tipo que suporte valores grandes.
- O token integral não volta para a interface depois de salvo.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
