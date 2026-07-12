# Agentes de IA — fronteira arquitetural

## Estado

Proposta pós-MVP. Não autoriza implementação até aprovação de ADR, threat model, privacy review e resolução dos unknowns em `AI-001`.

## Objetivo

Permitir que cada tenant cadastre uma credencial própria e configure um perfil de agente para produzir respostas mais naturais nos bots do Telegram, sem acoplar o domínio a um fornecedor ou permitir ações autônomas implícitas.

## Termos canônicos

- `AiProvider`: fornecedor ou canal de execução.
- `AiConnection`: credencial e ambiente pertencentes ao tenant.
- `AiAgentProfile`: configuração local versionada de comportamento; não significa necessariamente um objeto “agent” remoto.
- `AiModelRef`: identificador configurado e validado no provider; modelos não são enum global permanente.
- `AiConversation`: vínculo local entre bot, chat e contexto permitido.
- `AiTurn`: entrada, saída, uso, latência, resultado de segurança e referências técnicas.
- `AiToolPolicy`: allowlist explícita de ferramentas e aprovações.

“Agent”, “assistant”, “conversation” e “tool” possuem semânticas diferentes entre fornecedores. O domínio local não deve copiar objetos proprietários.

## Providers planejados

### APIs diretas iniciais

- OpenAI;
- Anthropic Claude;
- Google Gemini;
- Mistral AI;
- Cohere.

### Canais empresariais avaliados separadamente

- Azure OpenAI;
- Amazon Bedrock;
- Google Vertex AI.

Cada provider é um adapter independente e declara capacidades. A presença nesta lista não significa suporte implementado. IDs de modelos, endpoints, limites, retenção e disponibilidade devem ser consultados na documentação oficial durante o refinamento.

## Capacidades normalizadas

O adapter pode declarar:

- geração de texto;
- streaming;
- entrada multimodal;
- structured output;
- function/tool calling;
- estado remoto de conversa;
- embeddings e recuperação;
- moderação ou safety controls;
- contagem de tokens ou uso;
- políticas de retenção configuráveis.

Não simular capacidade ausente. O perfil do agente só pode habilitar a interseção entre política local e capacidades reais do provider/modelo.

## Contrato mínimo do adapter

```text
listModels(): ModelCapabilities[]
validateConnection(): ConnectionHealth
respond(AiRequest): AiResponse
stream(AiRequest): AiStream | Unsupported
estimateUsage(AiRequest): UsageEstimate | Unsupported
```

O request canônico contém mensagens permitidas, instruções versionadas, limites, locale, correlation ID e tools autorizadas. A resposta contém texto, finish reason, uso, chamadas de ferramenta propostas, IDs externos redigidos e metadados normalizados.

## Fluxo conversacional inicial

```text
Telegram Update
→ autenticação e deduplicação
→ política: bot/chat/tenant permite IA?
→ minimização e montagem de contexto
→ safety e limites de custo
→ provider adapter
→ validação da resposta
→ Telegram output policy
→ envio da resposta
→ auditoria e métricas sem conteúdo sensível por padrão
```

O MVP da extensão deve responder texto sem ferramentas mutáveis. Ações como banir membro, criar convite, alterar assinatura ou consultar dados privados exigem `AiToolPolicy`, autorização determinística no backend e, quando aplicável, confirmação humana. O modelo apenas propõe uma tool call; nunca concede autorização.

## Configuração do perfil

- nome e descrição;
- provider connection;
- model ref;
- instruções versionadas;
- idioma e tom;
- temperatura ou controles equivalentes somente quando suportados;
- limites de entrada, saída, latência e custo;
- janela e política de memória;
- escopos de bot e chat;
- mensagem de fallback;
- política de handoff humano;
- tools desabilitadas por padrão;
- status draft, active, paused ou archived.

Prompt do sistema é dado de configuração sensível e versionado, mas não é controle de autorização.

## Memória e privacidade

- coletar apenas mensagens necessárias e com finalidade documentada;
- definir retenção local e do provider antes de ativar;
- não enviar token do bot, credenciais, dados de outros tenants ou logs internos;
- separar memória por tenant, bot, chat e identidade quando aplicável;
- permitir exclusão e exportação conforme política;
- registrar consentimento ou base legal quando exigido;
- não persistir raciocínio interno do modelo;
- conteúdo completo não entra em logs operacionais por padrão.

O uso de armazenamento remoto de conversa deve ser uma capacidade explícita. O padrão arquitetural é controlar contexto localmente e enviar apenas o necessário.

## Segurança e abuso

- chave criptografada, nunca recuperável pela UI após salvar;
- conexão por tenant e ambiente, com rotação e revogação;
- prompt injection tratado como entrada não confiável;
- saída do modelo tratada como conteúdo não confiável;
- tools em allowlist com schema, autorização, timeout e idempotência;
- limites por tenant, bot, chat, usuário, turno, tokens e custo;
- proteção contra loops, respostas duplicadas e tempestade de mensagens;
- moderação e políticas de conteúdo configuradas por caso de uso;
- bloqueio de URLs ou anexos não autorizados;
- fallback determinístico em timeout, rate limit e indisponibilidade;
- kill switch por conexão, perfil, bot e tenant.

## Observabilidade e qualidade

- latência, disponibilidade, tokens/unidades e custo estimado;
- respostas bloqueadas, truncadas e degradadas;
- rate limit, timeout, retry e circuit breaker;
- qualidade avaliada por dataset versionado, não por impressão manual;
- alertas de orçamento e consumo anômalo;
- correlation ID entre Telegram Update, turno de IA e mensagem enviada;
- conteúdo e PII fora de labels e logs.

## Fontes oficiais iniciais

- OpenAI Responses API: https://platform.openai.com/docs/api-reference/responses
- Anthropic Messages API: https://platform.claude.com/docs/en/api/messages
- Google Gemini API: https://ai.google.dev/gemini-api/docs
- Mistral Agents e Conversations: https://docs.mistral.ai/studio-api/agents/agents-api
- Cohere Chat API: https://docs.cohere.com/v2/reference/chat

## Unknowns bloqueadores

- primeiros providers realmente suportados;
- conversas privadas, grupos, canais ou combinação;
- quem pode ativar o agente e em quais chats;
- dados permitidos no contexto e prazo de retenção;
- política de conteúdo e handoff humano;
- ferramentas permitidas na primeira versão;
- orçamento, limites e responsabilidade pelo consumo da chave do tenant;
- uso de base de conhecimento/RAG;
- mensagem de transparência para usuários finais;
- requisitos de residência e transferência internacional de dados.
