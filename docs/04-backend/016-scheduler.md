# 016 — Scheduler

## Responsabilidade

O scheduler dispara buscas e comandos periódicos. Não deve conter regra de negócio complexa.

## Tarefas

- localizar assinaturas vencidas;
- reconciliar memberships;
- verificar webhooks;
- verificar capacidades dos bots;
- publicar outbox;
- limpar payloads vencidos;
- gerar métricas agregadas.

## Regras

- prevenção de sobreposição;
- execução em apenas um nó quando necessário;
- lotes pequenos;
- cursor ou checkpoint;
- observabilidade;
- recuperação após interrupção;
- timezone explícito.

## Antipadrão

Um comando diário que carrega todas as assinaturas na memória.

## Referências oficiais

- Laravel Documentation: https://laravel.com/docs/13.x
- Laravel API Documentation: https://api.laravel.com/docs/13.x
- PHP Manual: https://www.php.net/manual/
- PHP Supported Versions: https://www.php.net/supported-versions.php
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Redis Documentation: https://redis.io/docs/latest/

## Regra de precedência

A arquitetura e as regras de domínio deste projeto prevalecem sobre conveniências do framework. A documentação oficial prevalece para comportamento de APIs, componentes e recursos técnicos.
