# Prompt - Arquiteto

Objetivo:
Projetar um SaaS multi-tenant que coordena bots de Telegram pertencentes aos clientes.

Requisitos:
- Multiempresa (tenant).
- Cada cliente registra seu próprio Bot Token.
- O sistema nunca atua como gateway de pagamento.
- O cliente integra seu próprio webhook de confirmação.
- Cada bot administra canais, grupos, convites temporários, assinaturas, tickets e auditoria.
- Arquitetura modular.
- APIs REST documentadas.
- Eventos desacoplados.
- Filas para processamento.
- Segurança baseada em RBAC.

Considere sempre as limitações e capacidades descritas na documentação oficial do Telegram Bot API.
