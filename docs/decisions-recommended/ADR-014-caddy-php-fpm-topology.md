# ADR-014-caddy-php-fpm-topology

## Status

Aceito em 2026-07-12 pela decisão explícita do owner para a FND-004.

## Contexto

A Wave 0 precisa de uma única entrada HTTP e de PHP-FPM interno. Era necessário
definir quem serve `public/`, qual protocolo liga o servidor ao PHP e como manter
paths coerentes sem conceder ao container HTTP acesso à aplicação inteira.

## Decisão

Adotar `Caddy → FastCGI → PHP-FPM`. Caddy serve `public/` com `root` e
`file_server`, e encaminha scripts com `php_fastcgi` para `app:9000`. Não usar
`reverse_proxy app:9000` e não adicionar Nginx.

Caddy acessa somente o conteúdo necessário de `public/`; PHP-FPM acessa a
aplicação completa. Quando os containers enxergarem roots diferentes, a opção
`root` do transporte de `php_fastcgi` declara o caminho visto pelo upstream para
produzir o filename FastCGI coerente.

## Alternativas consideradas

- proxy HTTP direto para `app:9000`: rejeitado porque PHP-FPM recebe FastCGI;
- Nginx adicional: rejeitado por duplicar a camada HTTP sem requisito;
- aplicação inteira compartilhada com Caddy: rejeitada como baseline por ampliar
  acesso sem necessidade operacional.

## Consequências

- Caddy precisa de uma visão somente de `public/`, incluindo arquivos estáticos;
- PHP-FPM precisa da aplicação completa e de `public/index.php` no root upstream;
- paths dos dois containers devem ser definidos e testados explicitamente;
- `/up` deve atravessar Caddy e FastCGI, enquanto FPM permanece sem porta pública;
- a configuração futura deve usar `root`, `php_fastcgi` e `file_server` em conjunto.

## Evidência

- decisão explícita do owner em 2026-07-12;
- `docs/07-devops-infrastructure/006-caddy-reverse-proxy.md`;
- https://caddyserver.com/docs/caddyfile/directives/php_fastcgi (consultada em 2026-07-12);
- https://caddyserver.com/docs/caddyfile/directives/root (consultada em 2026-07-12);
- https://caddyserver.com/docs/caddyfile/directives/file_server (consultada em 2026-07-12).

