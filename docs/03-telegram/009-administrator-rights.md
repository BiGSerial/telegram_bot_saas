# 009 — Direitos administrativos

## Princípio

O sistema não deve trabalhar com uma simples flag `is_admin`. Deve verificar direitos granulares.

## Direitos relevantes

Conforme o caso de uso:

- convidar usuários;
- restringir ou remover membros;
- administrar pedidos de entrada;
- consultar informações necessárias;
- publicar ou editar mensagens, se o produto usar essas funções.

## Onboarding do chat

Exibir ao cliente um checklist das permissões requeridas. Depois de o bot ser promovido, consultar o estado real.

## Perda de permissão

- bloquear o comando incompatível;
- marcar o chat com erro de capacidade;
- emitir alerta;
- criar job de reconciliação;
- não fingir que a operação foi concluída.

## Permissões padrão

Os métodos de direitos administrativos padrão do bot podem ajudar no onboarding, mas não substituem a verificação do chat real.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
