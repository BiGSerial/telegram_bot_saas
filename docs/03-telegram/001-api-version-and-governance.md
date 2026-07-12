# 001 — Versão da API e governança

## Versão de referência

Bot API 10.1, publicada em 11 de junho de 2026.

## Política de compatibilidade

- Não fixar regras apenas na memória do agente.
- Não assumir que novos campos estarão sempre presentes.
- Ignorar campos desconhecidos durante desserialização.
- Tratar campos opcionais como opcionais.
- Versionar DTOs internos quando houver mudança incompatível.
- Registrar a versão da documentação usada em cada revisão importante.

## Processo de atualização

```mermaid
flowchart LR
    News[Bot API Changelog] --> Impact[Análise de impacto]
    Impact --> ADR[ADR quando estrutural]
    Impact --> Contracts[Atualizar contratos]
    Contracts --> Tests[Atualizar testes]
    Tests --> Deploy[Implantação gradual]
```

## Recursos novos

Uma novidade do Telegram não entra automaticamente no produto. Deve passar por:

1. aderência ao escopo;
2. análise de segurança;
3. análise multi-tenant;
4. impacto em dados e contratos;
5. testes;
6. documentação.

## Fontes normativas

- Bot API: https://core.telegram.org/bots/api
- Bot Features: https://core.telegram.org/bots/features
- Bot API Changelog: https://core.telegram.org/bots/api-changelog
- Bots FAQ: https://core.telegram.org/bots/faq

## Regra de atualização

Esta especificação foi escrita considerando a Bot API 10.1, publicada em 11 de junho de 2026. Antes de implementar ou alterar qualquer integração, o agente deve consultar o changelog oficial e validar a assinatura atual do método.

A documentação local orienta a arquitetura, mas a documentação oficial do Telegram prevalece sobre nomes de campos, tipos, permissões e limites.
