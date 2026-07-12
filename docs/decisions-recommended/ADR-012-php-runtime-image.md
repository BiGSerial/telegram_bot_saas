# ADR-012-php-runtime-image

## Status

Aceito em 2026-07-11 pela correção da FND-002.

## Contexto

A Wave 0 exige Laravel 13 em PHP 8.4, execução reproduzível, imagem sem secrets
e runtime com menor privilégio. A imagem oficial precisa receber extensões e
configuração do projeto sem transportar toolchain ou credenciais de build para
o estágio final.

## Decisão

Construir uma imagem própria do projeto por build multi-stage, baseada na Docker
Official Image `php:8.4.22-fpm-bookworm` fixada por versão e digest OCI:

```text
php:8.4.22-fpm-bookworm@sha256:d39ec536545f1f698dc971cd2a0a77424867a27a992dd43b8e82d5cf112b02cb
```

- estágios de build instalam Composer, extensões e dependências necessárias;
- o estágio final recebe somente artefatos e bibliotecas de runtime;
- build args, layers, histórico e imagem final não contêm `.env`, tokens,
  credenciais, chaves ou outros secrets;
- PHP-FPM e processos auxiliares executam como usuário não root no runtime;
- `storage/` e `bootstrap/cache/` são os únicos diretórios Laravel graváveis por
  padrão e recebem ownership/permissões mínimas no build ou entrypoint aprovado;
- PID, quando usado, fica em caminho gravável pelo usuário da aplicação;
- logs são enviados a stdout/stderr sem arquivo que exija root;
- a imagem não retorna a root no runtime como mecanismo de correção;
- `chmod 777` é proibido;
- graceful shutdown deve encaminhar `SIGTERM` ao processo PHP-FPM e concluir
  dentro do timeout definido pela futura tarefa de runtime;
- healthcheck deve provar processo responsivo sem exigir privilégio adicional.

## Compatibilidade

Laravel 13 suporta PHP 8.3–8.5; PHP 8.4 está dentro dessa faixa. A futura imagem
deve instalar e verificar as extensões exigidas pelo Laravel e pela baseline,
incluindo `pdo_pgsql`, além de OPcache para runtime não-development.

## Política de atualização

- manter PHP na série 8.4 enquanto esta decisão estiver vigente;
- avaliar cada patch PHP e base Bookworm publicado;
- atualizar versão e digest em mudança revisada;
- reconstruir sem cache e executar testes, análise estática, smoke test do FPM,
  healthcheck, graceful shutdown e scan da imagem;
- promover o mesmo digest aprovado entre ambientes;
- mudança de minor PHP, distribuição base ou modelo de servidor exige revisão
  deste ADR ou ADR substituto.

## Alternativas consideradas

### PHP-FPM Alpine

Imagem menor, mas musl aumenta risco de compatibilidade e custo de diagnóstico
de extensões. Não há requisito de tamanho que compense esse risco na Foundation.

### Imagem oficial sem customização

Reduz o Dockerfile, mas não materializa extensões, configuração, usuário,
permissões e separação de dependências necessárias ao projeto.

### PHP 8.5

Compatível com Laravel 13, porém contraria a baseline PHP 8.4 já documentada e
não oferece benefício necessário ao MVP.

## Consequências operacionais

- build e scan levam mais tempo do que usar a imagem oficial diretamente;
- ownership e writable paths precisam de testes explícitos;
- dependências de build não ficam disponíveis para diagnóstico no runtime;
- pin por digest entrega reprodutibilidade, mas exige atualização ativa para
  receber patches de segurança;
- execução non-root reduz impacto de comprometimento, mas impede correções
  improvisadas por elevação de privilégio.

## Evidência

- `docs/07-devops-infrastructure/045-wave-0-technical-baseline.md`;
- `docs/07-devops-infrastructure/003-docker-images.md`;
- `docs/07-devops-infrastructure/007-php-runtime.md`;
- https://laravel.com/docs/13.x/releases (consultada em 2026-07-11);
- https://laravel.com/docs/13.x/deployment (consultada em 2026-07-11);
- https://www.php.net/supported-versions.php (consultada em 2026-07-11);
- https://hub.docker.com/_/php (consultada em 2026-07-11).

