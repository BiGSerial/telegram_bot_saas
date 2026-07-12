# 021 — Mini Apps

## Status

Opcional e posterior ao MVP.

## Casos de uso possíveis

- onboarding visual;
- painel simplificado para assinante;
- resgate de ticket;
- consulta de status;
- escolha de plano;
- suporte.

## Segurança

Dados de inicialização devem ser validados no backend segundo a documentação oficial. A aplicação não deve confiar apenas nos dados recebidos pelo JavaScript.

## Limite atual do produto

A interface administrativa principal continua sendo o SaaS web. Mini App é uma extensão da experiência do usuário final, não substitui o painel do tenant.

## Evolução

Adoção exige documento específico sobre autenticação, validação de init data, CSP, sessões e privacidade.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
