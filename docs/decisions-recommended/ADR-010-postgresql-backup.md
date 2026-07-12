# ADR-010-postgresql-backup

## Status
Proposto

## Decisão
Adotar inicialmente pg_dump custom e restore testado. Evoluir para base backup e WAL archiving quando o RPO exigir PITR.
