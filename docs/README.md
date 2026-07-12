# Documentacao do Telegram SaaS

Conhecimento canonico do produto e da engenharia. Agentes devem ler apenas as areas relevantes, seguindo a ordem abaixo.

## Mapa por area

| Ordem | Pasta | Conteudo |
| --- | --- | --- |
| 00 | `00-foundation/` | visao, regras, glossario e requisitos |
| 01 | `01-architecture/` | arquitetura e integracoes |
| 02 | `02-domain/` | entidades, eventos e relacionamentos |
| 03 | `03-telegram/` | Telegram Bot API e processamento |
| 04 | `04-backend/` | convencoes e entrega backend |
| 05 | `05-frontend-ui/` | interface, componentes e acessibilidade |
| 06 | `06-security-privacy/` | seguranca, LGPD e gates |
| 07 | `07-devops-infrastructure/` | infraestrutura e operacao |
| 08 | `08-agentic-development/` | protocolo de trabalho dos agentes |
| 09 | `09-delivery-roadmap/` | ondas, gates e sequencia do MVP |
| 10 | `10-extensibility/` | gates e boundaries para extensoes pos-MVP |

Indices de pacotes transversais ficam em `indexes/`; ADRs propostos ficam em `decisions-recommended/`.

## Ordem minima por tipo de tarefa

- Funcionalidade: foundation → dominio → arquitetura → backend/frontend → seguranca → testes.
- Telegram: dominio → `03-telegram/` → backend → seguranca → observabilidade.
- Operacao: `07-devops-infrastructure/` → `../runbooks/`.
- Planejamento: `09-delivery-roadmap/` → `../backlog/` → `.agent/orchestration/`.
- Nova integração: `10-extensibility/` → arquitetura → segurança/privacidade → ADR → backlog.

Referencias oficiais do Telegram estao consolidadas em `03-telegram/000-official-references.md`.
