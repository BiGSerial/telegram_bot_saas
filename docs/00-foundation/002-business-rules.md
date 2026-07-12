# 002 - Business Rules

## Empresas
Cada empresa é um tenant isolado.

## Bots
Cada bot pertence a apenas uma empresa.

## Usuários
Usuários possuem papéis (Owner, Admin, Operator).

## Canais
Um bot pode administrar diversos canais.

## Convites
Cada convite pode possuir validade, limite de usos e associação a uma assinatura.

## Assinaturas
O sistema controla datas de início, vencimento, renovação e cancelamento.

## Webhooks
O cliente é responsável pela integração de pagamento. O SaaS apenas recebe eventos previamente configurados.

Uma evolução pós-MVP pode cadastrar conexões com provedores e normalizar eventos, desde que permaneça fora do fluxo de captura de cartão e respeite `docs/10-extensibility/001-payment-integration-boundary.md`.

## Auditoria
Toda ação relevante gera log imutável.
