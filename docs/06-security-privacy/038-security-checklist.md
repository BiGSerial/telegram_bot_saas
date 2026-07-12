# 038 — Checklist geral de segurança

## Identidade

- [ ] MFA privilegiado;
- [ ] rate limit;
- [ ] sessão segura;
- [ ] recuperação robusta;
- [ ] reautenticação crítica.

## Acesso

- [ ] negação por padrão;
- [ ] policy;
- [ ] tenant na consulta;
- [ ] testes negativos;
- [ ] acesso interno auditado.

## Segredos

- [ ] cofre;
- [ ] criptografia;
- [ ] rotação;
- [ ] logs redigidos;
- [ ] scanner.

## APIs e webhooks

- [ ] TLS;
- [ ] autenticação;
- [ ] idempotência;
- [ ] replay;
- [ ] limites;
- [ ] schema.

## Dados

- [ ] inventário;
- [ ] finalidade;
- [ ] retenção;
- [ ] direitos;
- [ ] backup protegido.

## Operação

- [ ] alertas;
- [ ] incident response;
- [ ] restore testado;
- [ ] dependências;
- [ ] gate de release.

## Referências normativas e técnicas

- OWASP ASVS: https://owasp.org/www-project-application-security-verification-standard/
- OWASP Cheat Sheet Series: https://cheatsheetseries.owasp.org/
- OWASP Secrets Management Cheat Sheet: https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html
- Laravel 13 — Authentication: https://laravel.com/docs/13.x/authentication
- Laravel 13 — Authorization: https://laravel.com/docs/13.x/authorization
- Laravel 13 — CSRF: https://laravel.com/docs/13.x/csrf
- Laravel 13 — Encryption: https://laravel.com/docs/13.x/encryption
- Laravel 13 — Hashing: https://laravel.com/docs/13.x/hashing
- Laravel 13 — Rate Limiting: https://laravel.com/docs/13.x/rate-limiting
- Telegram Bot API: https://core.telegram.org/bots/api
- Telegram Webhooks: https://core.telegram.org/bots/webhooks
- LGPD — Lei nº 13.709/2018: https://www.planalto.gov.br/ccivil_03/_ato2015-2018/2018/lei/l13709.htm
- ANPD: https://www.gov.br/anpd/pt-br
- Guia ANPD de segurança da informação: https://www.gov.br/anpd/pt-br/centrais-de-conteudo/materiais-educativos-e-publicacoes/guia-orientativo-sobre-seguranca-da-informacao-para-agentes-de-tratamento-de-pequeno-porte

## Regra de precedência

Requisitos legais devem ser validados com assessoria jurídica competente. Esta documentação orienta engenharia e governança, mas não constitui parecer jurídico. A documentação oficial prevalece para comportamento de APIs e controles técnicos.
