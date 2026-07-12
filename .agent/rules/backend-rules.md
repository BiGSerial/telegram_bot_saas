# Regras obrigatórias do backend

1. Toda operação pertence a um tenant.
2. Controllers não contêm regra de negócio.
3. Integrações externas ficam atrás de gateways.
4. Nenhum segredo aparece em log ou resposta.
5. Comandos concorrentes devem ser idempotentes.
6. Chamadas HTTP não ocorrem dentro de transações.
7. Eventos dependentes de dados novos são publicados após commit.
8. Jobs possuem timeout, tentativas, backoff e tratamento de falha.
9. APIs usam contratos explícitos.
10. Toda nova regra recebe testes e documentação.
