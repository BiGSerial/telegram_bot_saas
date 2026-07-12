# Regras obrigatórias de segurança

1. Negar por padrão.
2. Toda consulta de negócio é limitada ao tenant.
3. Toda ação é autorizada no backend.
4. Segredos ficam fora do código e dos logs.
5. Webhooks são autenticados e idempotentes.
6. Entrada é validada e saída codificada.
7. Sessões e cookies usam proteção adequada.
8. Acesso privilegiado é individual, temporário e auditado.
9. Dados possuem finalidade e retenção.
10. Mudanças de alto risco exigem threat model.
11. Incidentes preservam evidências.
12. Release não ignora bloqueador sem aceite formal de risco.
