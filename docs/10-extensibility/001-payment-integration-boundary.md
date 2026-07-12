# Integrações de pagamento — fronteira arquitetural

## Estado

Proposta pós-MVP. Não autoriza implementação até aprovação do ADR e resolução dos unknowns em `PAY-001`.

## Objetivo

Permitir que um tenant conecte provedores externos e use fatos financeiros confirmados como entrada para decisões de acesso. O SaaS não captura PAN/CVV, não custodia fundos e não substitui o processador do provedor.

## Bounded context

`PaymentIntegration` é separado de `Access`, `Telegram` e do billing da própria plataforma.

Responsabilidades internas:

- catálogo de provedores e suas capacidades;
- conexão do tenant com credencial criptografada e identificador de ambiente;
- ingestão imutável de eventos brutos;
- verificação de autenticidade específica do provedor;
- normalização em eventos canônicos;
- deduplicação, ordenação tolerante e reprocessamento;
- consulta e reconciliação quando suportadas;
- auditoria, métricas e health da conexão.

Fora de escopo:

- formulário de cartão próprio;
- persistência de PAN, CVV ou trilha magnética;
- cálculo fiscal sem requisito aprovado;
- regra de concessão de acesso;
- billing da assinatura do próprio SaaS;
- pagamentos Telegram Stars.

## Modelo mínimo

- `PaymentProvider`: código, versão do adapter e capacidades.
- `PaymentConnection`: tenant, provider, ambiente, status e configuração não secreta.
- `PaymentCredential`: referência ao secret, versão e datas de rotação; nunca retornada por API.
- `PaymentEvent`: envelope bruto imutável, hash, external event ID, timestamps e estado de processamento.
- `PaymentTransaction`: visão normalizada de valor, moeda, referência, status e provider transaction ID.
- `PaymentReconciliation`: janela, cursor, resultado e divergências.

Valores monetários usam unidade mínima inteira e código ISO quando aplicável. Payload bruto não é modelo de domínio e possui retenção explícita.

## Contrato do adapter

Um adapter deve declarar capacidades em vez de forçar comportamento uniforme:

```text
verifyWebhook(request): VerifiedWebhook
normalize(verifiedWebhook): CanonicalPaymentEvents
fetchTransaction(externalId): ProviderTransaction | Unsupported
reconcile(cursor, window): ReconciliationPage | Unsupported
testConnection(): ConnectionHealth
```

Respostas externas são não confiáveis: validar schema, tamanho, tipo, status e identidade. Retry ocorre apenas para operações seguras; circuit breaker e rate limit são por conexão.

## Eventos canônicos iniciais

- `PaymentConfirmed@v1`
- `PaymentFailed@v1`
- `PaymentRefunded@v1`
- `PaymentDisputed@v1`
- `PaymentCancelled@v1`

O envelope segue `docs/02-domain/021-domain-events.md`. Evento financeiro nunca atualiza tabela de `Access` diretamente. Um caso de uso de `Access` decide ativação, renovação, suspensão ou revogação usando sua própria política e chave idempotente.

## Fluxo

```text
Provider webhook
→ adapter authentication
→ immutable raw event
→ deduplication
→ normalization
→ canonical event through outbox
→ Access application policy
→ access domain event
→ Telegram command
```

## Segurança obrigatória

- credencial por tenant, provider e ambiente;
- criptografia e referência a secret manager;
- rotação sem revelar valor anterior;
- assinatura e replay protection específicas do provider;
- comparação constante quando aplicável;
- limites de payload, tempo, concorrência e custo;
- egress allowlist; URLs configuráveis exigem proteção SSRF;
- segregação entre sandbox e produção;
- redaction de payloads e credenciais em logs;
- autorização por objeto e auditoria de teste, rotação e reprocessamento;
- threat model por adapter.

## Telegram Stars

Pagamentos de bens e serviços digitais realizados dentro de bots ou Mini Apps seguem as regras do Telegram Stars e não passam pelos adapters aqui definidos. A validação normativa deve ser refeita antes de qualquer implementação.

## Decisões ainda necessárias

- provedores e capacidades prioritários;
- países, moedas e entidades legais;
- retenção de payloads e comprovantes;
- política de refund, dispute e chargeback;
- vínculo entre pagamento, cliente Telegram e assinatura;
- consistência desejada e SLA de reconciliação;
- responsabilidades de suporte e compliance.
