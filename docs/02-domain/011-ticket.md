# 011 — Ticket de ativação

## Definição

Código emitido pelo tenant para ativar ou renovar acesso. Não representa pagamento.

## Estados

- created
- reserved
- redeemed
- expired
- revoked

## Segurança

- Gerar código com entropia criptográfica.
- Persistir hash do código, não o código puro.
- Exibir o valor integral somente na criação.
- Definir validade, limite de uso e tentativas.
- Aplicar rate limit na validação.

## Fluxo

```mermaid
sequenceDiagram
    participant U as Usuário Telegram
    participant B as Bot
    participant S as SaaS
    U->>B: envia código
    B->>S: validar ticket
    S->>S: verificar hash, status e tenant
    S->>S: criar/renovar assinatura
    S-->>B: ativação confirmada
```

## Invariantes

- Ticket só ativa plano do mesmo tenant.
- Resgate concorrente deve usar transação e lock.
- Ticket revogado ou expirado nunca volta a ser válido.

## Referências oficiais

- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog

> A documentação oficial do Telegram é a fonte normativa para capacidades, parâmetros, permissões e limitações da integração.
