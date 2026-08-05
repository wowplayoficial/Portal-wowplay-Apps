# Plano de Construção — HUB de Aplicativos

**Sistema:** HUB de Aplicativos
**Base:** `docs/FSD.md` (seção 25 — Organização Sugerida da Implementação) e `docs/DESIGN.md`
**Status do documento:** vigente, atualizado conforme o andamento

> Este plano deriva as fases de construção exclusivamente do FSD. Cada fase é concluída
> apenas quando os critérios de pronto são atendidos e registrados em `docs/STATUS.md`.

---

## Visão geral das fases

| Fase | Nome | Foco principal |
| --- | --- | --- |
| 1 | Infraestrutura e base do projeto | Laravel, Tailwind, config em código, proteção de pastas |
| 2 | Banco de dados e persistência | Migrations, seeders, models e relacionamentos |
| 3 | Autenticação e controle de acesso | Login, sessão, recuperação de senha, middlewares |
| 4 | Recursos estruturais | Auditoria básica, soft delete, log de erros, configurações globais |
| 5 | CRUD de aplicativos, links e imagens | Catálogo administrativo |
| 6 | CRUD de usuários | Gestão administrativa de acessos |
| 7 | Catálogo público | Listagem, pesquisa, ordenações, detalhes |
| 8 | Fluxo de download e histórico | Registro antes do redirecionamento |
| 9 | Relatos de problemas | Envio, meus relatos e gestão administrativa |
| 10 | Relatórios e dashboard | Indicadores e relatório de downloads |
| 11 | Exportações CSV | Aplicativos, usuários e histórico de downloads |
| 12 | Importação em massa CSV | Modelo, validação linha a linha, relatório de erros |
| 13 | Configurações globais e logs (telas admin) | Telas administrativas de configuração e erros |
| 14 | Revisão final | Segurança, qualidade e critérios de aceitação do FSD |

---

## Fase 1 — Infraestrutura e base do projeto

**Objetivo:** criar o projeto Laravel na raiz do repositório, instalar dependências, configurar o tema
visual, criar o arquivo de configuração em código e proteger as pastas internas.

**Checklist de tarefas:**
- [x] Instalar Composer globalmente no Windows (dev)
- [x] Criar projeto Laravel na raiz `[Diretório do Projeto - Repositório]`
- [x] Instalar `league/commonmark` via Composer (Markdown leve)
- [x] Instalar dependências npm e configurar Tailwind CSS + Vite com o tema Cinematic Noir do `docs/DESIGN.md`
- [x] Incluir fontes do tema (Archivo Narrow + Inter) via npm
- [x] Criar `config/config.php` com credenciais e parâmetros técnicos em código (sem `.env` sensível)
- [x] Criar `config/config.exemplo.dist` como modelo sem valores reais
- [x] Ajustar `.env` e `.env.example` com apenas valores não sensíveis
- [x] Criar `.htaccess` na raiz bloqueando acesso direto às pastas internas
- [x] Criar estrutura MVC base (`app/Http/Controllers`, `Middleware`, `Requests`, `Models`, `Services`, views)
- [x] Copiar `docs/logo.png` para `public/img/logo.png`
- [x] Configurar `.gitignore` para não versionar `config/config.php`
- [x] Iniciar MySQL local e criar o banco `hub_apps`
- [x] Aplicar migrations padrão do framework (usuários, cache, jobs)
- [x] Validar servidor (`php artisan serve`) e rota inicial

**Critérios de pronto:**
- Aplicação responde via `php artisan serve` na raiz.
- Tema Tailwind compilado sem erros.
- Credenciais não aparecem no `.env`.
- Pastas internas bloqueadas por `.htaccess` e concentradas em `public/index.php`.
- Banco `hub_apps` criado no MySQL local.

**Áreas prováveis alteradas:**
- Raiz do projeto (`.htaccess`, `.env`, `.gitignore`, `composer.json`, `package.json`, `vite.config.js`)
- `config/`, `resources/css`, `resources/js`, `resources/views`, `app/`, `public/img/`
- `docs/PLANO.md`, `docs/STATUS.md`, `docs/ERROS.md`, `AGENTS.md`

**Observações de dependência:**
- Pré-requisito de todas as fases seguintes.
- Decisão registrada: o FSD define Laravel 11.x, mas a linha 11.x está bloqueada por avisos de
  segurança no Packagist; foi aprovado o desvio para Laravel 12.x (seguro), mantendo PHP 8.2+.

---

## Fase 2 — Banco de dados e persistência

**Objetivo:** criar toda a estrutura do banco por migrations e seeders controlados, com models Eloquent
e relacionamentos, conforme a seção 11 do FSD.

**Checklist de tarefas:**
- [ ] Migrations das tabelas: `usuarios`, `aplicativos`, `categorias`, `aplicativo_categoria`,
      `plataformas`, `aplicativo_plataforma`, `links_download`, `imagens_aplicativo`, `downloads`,
      `relatos_problemas`, `configuracoes`, `logs_erros`
- [ ] Adaptar a tabela `usuarios` (substitui `users`), com `senha_hash`, `perfil`, `status`,
      `deve_trocar_senha`, `tentativas_login`, `bloqueado_ate`, `ultimo_login_em`
- [ ] Campos de auditoria (`created_by`, `updated_by`) e soft delete (`deleted_at`) nas entidades aplicáveis
- [ ] Índices e chaves estrangeiras conforme o modelo de dados
- [ ] Seeders: primeiro administrador (senha padrão de `config/config.php` + troca obrigatória),
      categorias fixas e plataformas fixas
- [ ] Models Eloquent e relacionamentos (`Usuario`, `Aplicativo`, `Categoria`, `Plataforma`,
      `LinkDownload`, `ImagemAplicativo`, `Download`, `RelatoProblema`, `Configuracao`, `LogErro`)
- [ ] Executar `php artisan migrate` e `php artisan db:seed`
- [ ] Validar dados semeados (admin, categorias, plataformas)

**Critérios de pronto:**
- `php artisan migrate` aplica todas as migrations sem erro.
- Seed cria o primeiro administrador com senha padrão e `deve_trocar_senha = 1`, além das 4 categorias
  e 4 plataformas fixas.
- Migrations não acessíveis por URL.
- Models resolvem os relacionamentos definidos no FSD.

**Áreas prováveis alteradas:**
- `database/migrations/`, `database/seeders/`, `app/Models/`

**Observações de dependência:**
- Depende da Fase 1 (banco `hub_apps`, conexão configurada).
- Pré-requisito das Fases 3 a 13 (todas usam persistência).

---

## Fase 3 — Autenticação e controle de acesso

**Objetivo:** implementar login, logout, sessão, recuperação de senha, bloqueio por tentativas, troca
obrigatória de senha e o RBAC por perfil (Usuário/Administrador), conforme seções 6, 15 e 16 do FSD.

**Checklist de tarefas:**
- [ ] Login por e-mail e senha (hash seguro) com mensagens seguras
- [ ] Verificações: credenciais inválidas, conta inativa, bloqueio temporário, senha padrão exige troca
- [ ] Contador de tentativas de login e bloqueio temporário de 15 minutos
- [ ] Sessão com tempo definido pela configuração global `tempo_sessao`
- [ ] Logout e encerramento de sessão
- [ ] Recuperação de senha por e-mail (SMTP de `config/config.php`) com mensagem genérica
- [ ] Redefinição de senha via link
- [ ] Troca obrigatória de senha no primeiro acesso (`deve_trocar_senha = 1`) sem opção de pular
- [ ] Middleware de autenticação em todas as rotas, exceto login/recuperação/redefinição
- [ ] Middleware de perfil para rotas administrativas (verificação no backend)
- [ ] Menus por perfil

**Critérios de pronto:**
- Apenas usuários autenticados acessam o sistema.
- Usuário sem permissão recebe acesso negado (mensagem segura + bloqueio).
- Senha padrão exige troca antes de liberar as demais telas.
- Tentativas excedidas geram bloqueio temporário.

**Áreas prováveis alteradas:**
- `routes/web.php`, `app/Http/Controllers/Auth/`, `app/Http/Middleware/`, `app/Http/Requests/`,
  `app/Models/Usuario`, `resources/views/auth/`, `resources/views/layouts/`

**Observações de dependência:**
- Depende da Fase 2 (tabelas `usuarios`, `password_reset_tokens`, `sessions`, `configuracoes`).
- Pré-requisito das Fases 4 a 13 (sessão e permissões).

---

## Fase 4 — Recursos estruturais

**Objetivo:** implementar auditoria básica, soft delete, log de erros com contingência em arquivo e o
serviço de configurações globais com fallback, conforme seções 17 a 21 do FSD.

**Checklist de tarefas:**
- [ ] Auditoria básica: preenchimento automático de `created_by`/`updated_by` nos registros principais
- [ ] Soft delete nas entidades aplicáveis (usuários, aplicativos, categorias, plataformas, links,
      imagens, relatos, configurações)
- [ ] Exclusão definitiva apenas com confirmação explícita
- [ ] Log de erros: gravação em `logs_erros` com contingência em `storage/logs/` quando o banco
      estiver indisponível
- [ ] Mensagens de erro seguras e genéricas para o usuário
- [ ] Serviço de configurações globais (chave/valor) com fallback para valores de `config/config.php`

**Critérios de pronto:**
- Criação/edição de registros principais preenche auditoria.
- Registros excluídos ficam ocultos nas listagens, preservados no histórico.
- Erro simulado gera log; banco indisponível gera log em arquivo.
- Configurações ausentes usam fallback sem falha.

**Áreas prováveis alteradas:**
- `app/Models/`, `app/Services/`, `app/Http/Middleware/`, `bootstrap/app.php`, `config/logging.php`

**Observações de dependência:**
- Depende das Fases 2 e 3.

---

## Fase 5 — CRUD de aplicativos, links e imagens

**Objetivo:** implementar o gerenciamento administrativo do catálogo: aplicativos, links de download e
imagens, conforme o módulo "Administração — Aplicativos" da seção 12 e o fluxo da seção 13.

**Checklist de tarefas:**
- [ ] Lista administrativa de aplicativos com filtros (status, categoria, busca)
- [ ] Formulário de cadastro/edição de aplicativo (nome, descrição, versão, desenvolvedor,
      data de atualização, tamanho, observações, status, links YouTube/Google Drive, múltiplas
      categorias e plataformas)
- [ ] Ativar/desativar aplicativo
- [ ] Gestão de links de download (plataforma, método, URL, status, ordem)
- [ ] Gestão de imagens (ícone, capa, galeria; tipos JPG/PNG/WebP; até ~5 MB; validação de tipo real)
- [ ] Upload para storage protegido, servido via controller
- [ ] Validações e mensagens conforme seção 14
- [ ] Soft delete e auditoria

**Critérios de pronto:**
- Apenas administrador cadastra/altera.
- Aplicativos ativos aparecem no catálogo; inativos ficam ocultos.
- Imagens inválidas ou acima do limite são rejeitadas com mensagem clara.

**Áreas prováveis alteradas:**
- `app/Http/Controllers/Admin/`, `app/Http/Requests/`, `app/Models/`, `app/Services/`,
  `resources/views/admin/`, `routes/web.php`

**Observações de dependência:**
- Depende das Fases 2, 3 e 4.
- Pré-requisito da Fase 7 (catálogo público) e da Fase 12 (importação).

---

## Fase 6 — CRUD de usuários

**Objetivo:** implementar a gestão administrativa de usuários (criar usuários e administradores,
ativar/desativar, redefinir senha, editar dados), conforme a seção 12.

**Checklist de tarefas:**
- [ ] Lista de usuários com filtros (status, perfil, busca)
- [ ] Formulário de criação/edição (nome, e-mail, perfil, status, senha na criação)
- [ ] Ativar/desativar usuário
- [ ] Redefinir senha (com troca obrigatória quando aplicável)
- [ ] E-mail único e validações conforme seção 14
- [ ] Soft delete e auditoria

**Critérios de pronto:**
- Apenas administrador gerencia usuários.
- E-mail duplicado é rejeitado.
- Redefinição de senha respeita a regra de troca obrigatória.

**Áreas prováveis alteradas:**
- `app/Http/Controllers/Admin/`, `app/Http/Requests/`, `app/Models/Usuario`,
  `resources/views/admin/`, `routes/web.php`

**Observações de dependência:**
- Depende das Fases 2, 3 e 4.
- A exportação de usuários (Fase 11) usa estes dados.

---

## Fase 7 — Catálogo público

**Objetivo:** implementar a home do catálogo, pesquisa, ordenações (Alfabética A-Z e Ranking de
downloads) e a página de detalhes com descrição em Markdown leve, conforme a seção 12 e o DESIGN.

**Checklist de tarefas:**
- [ ] Lista de aplicativos ativos com capa, nome, categorias e versão
- [ ] Busca por nome
- [ ] Ordenação Alfabética A-Z
- [ ] Ordenação por Ranking de downloads (mais baixados primeiro, posição numérica, sem limite de 10)
- [ ] Página de detalhes: nome, descrição formatada, ícone, capa, galeria, versão, desenvolvedor,
      data de atualização, tamanho, plataformas compatíveis, observações, links YouTube/Google Drive
- [ ] Renderização de Markdown leve com `league/commonmark`
- [ ] Estados: vazio, carregando, erro e sem permissão
- [ ] Layout conforme `docs/DESIGN.md` (carrosséis estilo streaming, cartões com hover, tema noir)

**Critérios de pronto:**
- Apenas aplicativos ativos aparecem.
- Ranking ordena por quantidade de downloads e exibe a posição.
- Detalhes exibem a descrição com formatação leve.

**Áreas prováveis alteradas:**
- `app/Http/Controllers/CatalogoController.php` (ou `app/Http/Controllers/` raiz),
  `app/Models/`, `resources/views/catalogo/`, `resources/views/layouts/`, `routes/web.php`

**Observações de dependência:**
- Depende das Fases 2, 3, 4 e 5.
- Pré-requisito da Fase 8 (fluxo de download na página de detalhes).

---

## Fase 8 — Fluxo de download e histórico

**Objetivo:** permitir a escolha de plataforma e método de download, registrar o download no histórico
antes do redirecionamento externo, conforme o módulo Downloads das seções 12 e 13.

**Checklist de tarefas:**
- [ ] Seleção de plataforma na página de detalhes
- [ ] Exibição dos métodos ativos disponíveis para a plataforma
- [ ] Confirmação de download
- [ ] Registro em `downloads` (usuário, aplicativo, plataforma, método, data/hora) antes do
      redirecionamento
- [ ] Redirecionamento para o link externo
- [ ] Falha de registro impede o redirecionamento com mensagem segura
- [ ] Tratamento de "nenhum método disponível" e "link indisponível"

**Critérios de pronto:**
- Cada download gera histórico antes do redirecionamento.
- Apenas links ativos e da plataforma escolhida são exibidos.
- Sem armazenamento de APK.

**Áreas prováveis alteradas:**
- `app/Http/Controllers/` (fluxo de download), `app/Models/Download`, `app/Services/`,
  `resources/views/catalogo/`, `routes/web.php`

**Observações de dependência:**
- Depende das Fases 2, 3 e 7.
- Pré-requisito das Fases 10 (relatórios) e 11 (exportação do histórico).

---

## Fase 9 — Relatos de problemas

**Objetivo:** implementar envio de problemas pelo usuário, acompanhamento de "Meus relatos" e gestão
administrativa, conforme o módulo "Problemas e suporte" da seção 12.

**Checklist de tarefas:**
- [ ] Envio de problema vinculado a um aplicativo (status inicial "Aberto")
- [ ] Listagem "Meus relatos" (apenas próprios) com status e respostas
- [ ] Complemento da descrição pelo usuário enquanto o status for "Aberto"
- [ ] Gestão administrativa com filtros (status, aplicativo, período)
- [ ] Resposta e alteração de status (Aberto → Em análise → Resolvido) apenas por administrador
- [ ] Soft delete e auditoria

**Critérios de pronto:**
- Usuário visualiza apenas seus próprios relatos.
- Apenas administrador altera resposta/status.
- Sequência de status respeitada.

**Áreas prováveis alteradas:**
- `app/Http/Controllers/` (fluxo de relatos), `app/Http/Controllers/Admin/`,
  `app/Models/RelatoProblema`, `app/Http/Requests/`, `resources/views/`,
  `resources/views/admin/`, `routes/web.php`

**Observações de dependência:**
- Depende das Fases 2, 3 e 4.

---

## Fase 10 — Relatórios e dashboard

**Objetivo:** implementar dashboard com indicadores e relatório de downloads com filtros, conforme o
módulo "Administração — Relatórios" da seção 12 e a seção 22 do FSD.

**Checklist de tarefas:**
- [ ] Dashboard: quantidade de aplicativos, quantidade de usuários, aplicativos mais utilizados
- [ ] Relatório de downloads: aplicativos mais baixados, histórico completo, downloads por usuário,
      por período, por plataforma e por método
- [ ] Filtros: período, plataforma, método, usuário, aplicativo
- [ ] Consultas apoiadas nos índices da tabela `downloads`
- [ ] Acesso restrito ao administrador

**Critérios de pronto:**
- Indicadores corretos conforme os dados.
- Relatório respeita os filtros aplicados.
- Apenas administrador acessa.

**Áreas prováveis alteradas:**
- `app/Http/Controllers/Admin/`, `app/Models/` (scopes/consultas), `app/Services/`,
  `resources/views/admin/`, `routes/web.php`

**Observações de dependência:**
- Depende das Fases 2, 3, 8 e 9.
- Pré-requisito da Fase 11 (exportação do histórico com mesmos filtros).

---

## Fase 11 — Exportações CSV

**Objetivo:** exportar aplicativos, usuários e histórico de downloads em CSV, com todos os campos dos
formulários e respeitando filtros e permissões da tela, conforme as seções 12 e 22 do FSD.

**Checklist de tarefas:**
- [ ] Exportação de aplicativos no mesmo formato do CSV de importação (permitindo reimportação)
- [ ] Exportação de usuários (nunca inclui senha ou hash)
- [ ] Exportação de histórico de downloads com os mesmos filtros do relatório
- [ ] Acesso restrito ao administrador

**Critérios de pronto:**
- Conteúdo do CSV consistente com a tela e os filtros.
- Usuários exportados sem senha/hash.
- Sem exportação em Excel/PDF (fora de escopo).

**Áreas prováveis alteradas:**
- `app/Http/Controllers/Admin/`, `app/Services/`, `resources/views/admin/`, `routes/web.php`

**Observações de dependência:**
- Depende das Fases 5, 6 e 10.

---

## Fase 12 — Importação em massa CSV

**Objetivo:** importar aplicativos em massa via CSV com modelo de referência, validação linha a linha,
transação por linha e relatório de erros, conforme a seção 12 e o fluxo da seção 13.

**Checklist de tarefas:**
- [ ] Modelo de CSV de referência para download
- [ ] Upload e validação do arquivo
- [ ] Validação linha a linha (campos obrigatórios, categorias/plataformas fixas, métodos de link,
      URLs, status)
- [ ] Transação por linha: linha inválida não é importada
- [ ] Relatório de erros por linha (número e motivo)
- [ ] Auditoria da importação
- [ ] Acesso restrito ao administrador

**Critérios de pronto:**
- Linhas válidas são importadas; inválidas geram relatório com linha e motivo.
- Formato compatível com a exportação (reimportação).

**Áreas prováveis alteradas:**
- `app/Http/Controllers/Admin/`, `app/Services/` (importador), `app/Http/Requests/`,
  `resources/views/admin/`, `routes/web.php`

**Observações de dependência:**
- Depende das Fases 2, 3, 5 e 11 (formato compartilhado).

---

## Fase 13 — Configurações globais e logs de erros (telas admin)

**Objetivo:** implementar a tela de configurações globais (nome, logo, tempo de sessão, e-mail de
contato, limite de tentativas) e a tela de consulta de logs de erros, conforme as seções 12 e 20 do FSD.

**Checklist de tarefas:**
- [ ] Tela de configurações globais com validações (e-mail, valores numéricos, logo)
- [ ] Impacto imediato das configurações salvas
- [ ] Tela de logs de erros com filtros (nível, período) e detalhes
- [ ] Acesso restrito ao administrador

**Critérios de pronto:**
- Alterações refletem imediatamente no sistema.
- Detalhe técnico do log nunca é exibido ao usuário final.

**Áreas prováveis alteradas:**
- `app/Http/Controllers/Admin/`, `app/Models/Configuracao`, `app/Models/LogErro`,
  `resources/views/admin/`, `routes/web.php`

**Observações de dependência:**
- Depende das Fases 3, 4, 5 e 6.

---

## Fase 14 — Revisão final

**Objetivo:** validar segurança, qualidade e os critérios de aceitação técnicos e funcionais da seção 26
do FSD, e preparar a entrega.

**Checklist de tarefas:**
- [ ] Revisão de segurança: rotas, uploads, mensagens de erro, proteção de arquivos internos
- [ ] Revisão de qualidade: testes dos fluxos principais e critérios de aceitação
- [ ] Verificação de ausência de funcionalidades fora do escopo do FSD
- [ ] Documentação da instalação
- [ ] Atualização de `docs/STATUS.md` e `docs/ERROS.md`

**Critérios de pronto:**
- Critérios da seção 26 do FSD atendidos.
- Revisão de segurança e qualidade concluídas.

**Áreas prováveis alteradas:**
- Itens transversais do projeto; sem módulos novos.

**Observações de dependência:**
- Depende de todas as fases anteriores.

---

## Decisões técnicas registradas

- **Desvio de versão (aprovado):** FSD define Laravel 11.x; a linha 11.x está bloqueada por avisos de
  segurança no Packagist (ex.: CVE-2026-48019 afeta `<12.0.0`). Foi aprovado usar Laravel 12.x (seguro),
  mantendo PHP 8.2+, MySQL, Blade, Tailwind e Eloquent.
- **Banco local:** `hub_apps` (MySQL/MariaDB 10.4 do XAMPP).
- **Configuração:** credenciais em `config/config.php` (ignorado pelo Git); `.env` apenas com valores
  não sensíveis; modelo sem valores reais em `config/config.exemplo.dist`.
- **Logo:** `docs/logo.png` copiado para `public/img/logo.png` (insumo confirmado em `docs/INSUMOS.md`).
- **Protótipos HTML:** pastas `dashboard_principal/`, `detalhes_do_app/`, `minha_lista/`,
  `sele_o_de_perfil/` mantidas intactas como histórico, fora do fluxo do sistema.
