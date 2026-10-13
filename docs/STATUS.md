# Status do Projeto — HUB de Aplicativos

**Última atualização:** 12/10/2026 (Módulo de Backup Completo com Imagens, Ícones, Logos e Configurações)

## Controle de versão (Git/GitHub)

- Git **inicializado** no repositório local (branch `main`) — o projeto não era repositório Git antes.
- `.gitignore` **revisado**: mantido o padrão Laravel e acrescentadas entradas do SO/editor e
  temporários (`Thumbs.db`, `.DS_Store`, `*.log`, `*.bak`, `*.swp`, `*.swo`). `config/config.php`
  (credenciais) e `.env` permanecem ignorados.
- `.gitattributes` **revisado**: mantido `eol=lf` e diffs (PHP/MD/CSS/HTML/Blade) e adicionadas regras
  binárias para imagens e fontes (png, jpg, jpeg, webp, gif, ico, avif, woff/woff2, ttf, eot).
- **Arquivos sensíveis protegidos** (confirmado por `git add --dry-run`): `.env` (APP_KEY),
  `config/config.php` (credenciais), `vendor/`, `node_modules/`, `public/build`, conteúdo de
  `storage/logs/` e caches. Nenhum segredo foi versionado.
- **Commit inicial criado:** `6be760b` — "Estrutura inicial do projeto" (89 arquivos).
- **Repositório GitHub configurado:** `https://github.com/wowplayoficial/Portal-wowplay-Apps`
  (privado, criado manualmente; repositório `wowplay-apps` pré-existente foi preservado).
- **Push realizado:** branch `main` enviada e rastreando `origin/main`.

## Estado atual

- **Backup Completo com Imagens, Ícones, Logos e Configurações (12/10/2026):**
  - Implementado o serviço [`BackupService`](app/Services/BackupService.php) para empacotamento integral:
    - **Exportação Completa (.ZIP):** reúne em um único arquivo compactado o dump estruturado de todas as 14 tabelas do banco em JSON (`dados.json`), metadados (`manifest.json`) e **todos os arquivos físicos de mídia** (`storage/app/private/` incluindo `aplicativos/`, `utilidades/`, `logo/`, `metodos/` e `plataformas/`).
    - **Exportação Apenas Dados (.JSON):** exportação leve apenas do banco e configurações.
    - **Restauração Segura:** suporte para upload de `.zip` (banco + imagens) e `.json` (compatível também com backups anteriores). Possui validação atômica com `SET FOREIGN_KEY_CHECKS=0`, proteção contra Zip Slip / directory traversal, normalização automática de campos datetime para o MySQL e confirmação explícita de segurança.
  - Controller administrativo [`BackupController`](app/Http/Controllers/Admin/BackupController.php) e Form Request [`RestaurarBackupRequest`](app/Http/Requests/RestaurarBackupRequest.php).
  - Rotas registradas: `admin.configuracoes.backup.download`, `admin.configuracoes.backup.download-json` e `admin.configuracoes.backup.restaurar`. Atalho rápido: `admin.backup.index`.
  - Interface no tema **Cinematic Noir** em [`admin/configuracoes/index.blade.php`](resources/views/admin/configuracoes/index.blade.php) com contadores rápidos em tempo real (Apps, Utilidades, Tutoriais, Mídias), botões com efeito shine obrigatório (`app-btn-shine`) e alerta de confirmação.
  - Links diretos adicionados aos menus lateral Desktop e mobile drawer.
  - Suíte de testes [`BackupTest.php`](tests/Feature/Admin/BackupTest.php) criada com 9 testes e 32 asserções passando via `DatabaseTransactions`. Total da suíte: **259 testes e 811 asserções passando**. Assets compilados via `npm run build`.

- **Restauração Integral dos Dados e Blindagem do Banco de Dados (08/10/2026):**
  - Identificada a causa do sumiço dos dados: o uso de `RefreshDatabase` na suíte de testes do módulo de utilidades disparou `migrate:fresh` no banco de dados local `hub_apps`.
  - A trait `RefreshDatabase` foi removida e substituída por `DatabaseTransactions` em todos os testes, blindando o banco contra qualquer limpeza futura.
  - Localizado o arquivo de backup do sistema em `C:\Users\CASA\Downloads\configuracoes-hub-apps-2026-08-14-233000.json`.
  - Todos os 8 aplicativos reais, 45 links de download, 8 imagens/ícones físicos em storage, 2 usuários originais, 38 registros de histórico e 3 tutoriais em vídeo foram integralmente restaurados.


- **Módulo de Utilidades (Aplicativos e Painéis):**
  - Criada a tabela `utilidades` com campos `titulo`, `tipo` (aplicativo/painel), `url`, `imagem_caminho`, `descricao`, `status`, `ordem`, auditoria (`created_by`/`updated_by`) e soft deletes.
  - Model Eloquent `Utilidade` com escopos `ativo`, `tipo` e `filtros`, relacionamentos de auditoria e métodos auxiliares para URL da imagem e rótulos.
  - Serviço `UtilidadeImagemService` para upload, redimensionamento proporcional (320x320) via `ImagemService` e exibição de imagem protegida.
  - Catálogo público para usuários autenticados (`/utilidades` via `UtilidadeController`):
    - Abas interativas instantâneas (**Aplicativos**, **Painéis**, **Todos**).
    - Campo de busca instantânea em tempo real via JavaScript.
    - Grade de cards estilizados no tema **Cinematic Noir** com logos/iniciais proporcionais, badges de tipo e botões de ação ("Abrir aplicativo" / "Acessar painel") com efeito de brilho (*shine/sweep*) e abertura segura em nova aba (`target="_blank" rel="noopener noreferrer"`).
  - Painel administrativo (`/admin/utilidades` via `Admin\UtilidadeController`):
    - CRUD completo com upload/remoção de logos, alteração rápida de status, ordenação e filtros por busca, tipo e status.
  - Seeder inicial `UtilidadeSeeder` pré-populado com os 39 aplicativos/players fornecidos pelo usuário.
  - Links adicionados aos menus lateral Desktop e drawer Mobile.
  - Suíte completa com **250 testes passando** (`php artisan test`) e build de assets compilado (`npm run build`).

- **Módulo Independente de Vídeos Tutoriais Multi-Plataforma com Player Central:**
  - Criada a tabela `videos_tutoriais` (com coluna `plataforma_dispositivo`) e model Eloquent `VideoTutorial` com detecção automática de plataformas de vídeo e geração de embeds.
  - Suporte completo no **Player Central (16:9)** para reprodução de links de múltiplas fontes: **YouTube** (vídeos normais e shorts), **Google Drive** (vídeos em nuvem via preview), **Vimeo**, **Loom**, **Dailymotion**, **Vídeos Diretos HTML5 (.mp4, .webm)** e iframes genéricos.
  - Formulário para cadastro/edição manual de tutoriais com seleção de dispositivo/plataforma (TV Box, Fire Stick, Computador, Mobile, Geral), título, link e descrição.
  - Filtros por termo de busca e por dispositivo alvo na listagem de tutoriais com badges visuais da plataforma de vídeo.
  - Link **"Vídeos Tutoriais"** no menu lateral fixo (desktop) e mobile. Suíte completa com 238 testes passando.

- **Centralização e Enquadramento Proporcional de Ícones Corrigidos:**
  - Corrigido o algoritmo de redimensionamento em [`ImagemService.php`](file:///c:/xampp/htdocs/HubApps/app/Services/ImagemService.php) para usar enquadramento proporcional (*fit/contain*) centralizado com fundo transparente (320x320), eliminando cortes assimétricos e distorções em logos e ícones retangulares/não-quadrados (como o aplicativo FunPlay).
  - Executado o reprocessamento de todos os ícones já armazenados no sistema via comando `php artisan app:reprocessar-icones`.
  - Aplicado `object-contain object-center` com respiro (*padding*) nos containers de ícones dos cards ([`cartao-aplicativo.blade.php`](file:///c:/xampp/htdocs/HubApps/resources/views/components/cartao-aplicativo.blade.php)) e detalhes do aplicativo ([`detalhe.blade.php`](file:///c:/xampp/htdocs/HubApps/resources/views/catalogo/detalhe.blade.php)).
  - Todos os 226 testes passando e assets compilados.

- **Vídeo Tutorial e Demonstração Restaurados:**
  - Restaurada a seção **"Vídeo Tutorial & Demonstração"** nas páginas de detalhes do aplicativo ([`detalhe.blade.php`](file:///c:/xampp/htdocs/HubApps/resources/views/catalogo/detalhe.blade.php)) e na etapa de escolha de método de download ([`stepper-metodo.blade.php`](file:///c:/xampp/htdocs/HubApps/resources/views/catalogo/stepper-metodo.blade.php)).
  - Player de vídeo responsivo (16:9) incorporado automaticamente para links do YouTube (`link_youtube`), com botões diretos para abrir no YouTube e no Google Drive (`link_google_drive`).
  - Renderização da descrição formatada em Markdown leve (`{!! $descricaoHtml !!}`) restaurada no detalhe do aplicativo através do `MarkdownService` no [`CatalogoController.php`](file:///c:/xampp/htdocs/HubApps/app/Http/Controllers/CatalogoController.php).
  - Todos os 226 testes passando e assets compilados.

- **Menu Lateral e Alinhamento da Tela Inicial ajustados:**
  - Implementado **Menu Lateral (Sidebar)** no layout principal (`resources/views/layouts/app.blade.php`), fixo à esquerda no desktop e com drawer off-canvas deslizante com overlay no mobile (`#mobile-sidebar-backdrop` e `#mobile-sidebar`).
  - Navegação lateral completa com rotas de Início, Meus Relatos e todos os módulos de Administração (Painel, Aplicativos, Plataformas, Métodos de Download, Usuários, Relatos, Relatórios, Importação, Configurações e Logs).
  - Reestruturado o card de aplicativos (`resources/views/components/cartao-aplicativo.blade.php`) com container unificado (`bg-surface-container/70`), altura total e botões de ação ("Download direto", "Escolher opção" e "Relatar problema") ancorados na base do card, garantindo alinhamento vertical uniforme em todos os cards da tela inicial e da busca.
  - Ajustada a largura dos cards nos carrosséis (`.app-hub-scroll > article` com `flex: 0 0 220px`) e na grade (`.app-hub-grid` com `minmax(210px, 1fr)`), permitindo que os botões caibam perfeitamente sem quebras de linha desalinhadas.
  - Adicionados botões de navegação lateral suave nos carrosséis da tela inicial.
  - Suíte completa de 226 testes passando (`php artisan test`) e build de assets compilado (`npm run build`).

- **Infraestrutura da Fase 1 concluída:** projeto Laravel 12.x criado na raiz, Tailwind CSS + Vite com
  tema Cinematic Noir, `league/commonmark` instalado, `config/config.php` em código (sem `.env` sensível),
  `.htaccess` de proteção na raiz, estrutura MVC base criada, banco local `hub_apps` criado no MySQL e
  migrations padrão do framework aplicadas.
- **Fase 2 concluída:** banco de dados e persistência criados conforme a seção 11 do FSD — migrations
  das tabelas `usuarios`, `aplicativos`, `categorias`, `aplicativo_categoria`, `plataformas`,
  `aplicativo_plataforma`, `links_download`, `imagens_aplicativo`, `downloads`, `relatos_problemas`,
  `configuracoes` e `logs_erros`, com auditoria (`created_by`/`updated_by`), soft delete (`deleted_at`),
  índices e chaves estrangeiras; seeders do primeiro administrador (senha padrão + troca obrigatória),
  das 4 categorias fixas e das 4 plataformas fixas; models Eloquent com relacionamentos. Banco recriado
  com `php artisan migrate:fresh --seed` e testes de persistência passando.
- **Fase 3 concluída:** autenticação e controle de acesso implementados conforme a seção 12 do FSD —
  login por e-mail e senha (com mensagem genérica e sem revelar e-mail inexistente), logout, sessão com
  tempo configurável via `configuracoes`, bloqueio temporário de 15 minutos após limite de tentativas,
  troca obrigatória de senha no primeiro acesso, recuperação de senha por e-mail (token temporário com
  e-mail simulado em `MAIL_MAILER=log`), middlewares `deve.trocar.senha` e `admin`, views Blade com tema
  Cinematic Noir, tradução de validação em pt_BR e 23 testes passando.
- **Fase 4 concluída:** recursos estruturais implementados conforme as seções 17 a 21 do FSD — auditoria
  básica automática (`created_by`/`updated_by`) via trait `Auditavel` aplicada aos 8 registros principais;
  serviço `ConfiguracoesService` (chave/valor com fallback para `config/config.php` e cache por requisição);
  serviço `LogErroService` (gravação em `logs_erros` com contingência em `storage/logs/` quando o banco
  está indisponível, integrado ao tratamento de exceções em `bootstrap/app.php`); serviço `ExclusaoService`
  (soft delete, restauração e exclusão definitiva somente com confirmação explícita); views de erro
  404/419/500 com mensagens genéricas e seguras no tema Cinematic Noir. Suíte completa com 38 testes
  passando (`php artisan test`).
- **Fase 5 concluída:** CRUD administrativo de aplicativos, links de download e imagens — lista com
  filtros (status, categoria, busca), formulário de cadastro/edição (categorias e plataformas múltiplas,
  links de demonstração, descrição em Markdown leve), ativar/desativar, soft delete; gestão de links
  (cadastrar, editar, ativar/desativar, excluir; plataforma/método/URL/status/ordem); gestão de imagens
  (ícone, capa e galeria; JPG/PNG/WebP até 5 MB com validação de tipo real) com upload para
  `storage/app/private/aplicativos/` (caminho padronizado, sem pasta do id do aplicativo) e exibição via
  controller (`GET /imagens/{imagem}`);
  validações por Form Requests e mensagens da seção 14; rota de exibição acessível a todos os autenticados
  (preparada para o catálogo da Fase 7). Extensão `gd` do PHP habilitada para testes de upload. Suíte
  completa com 60 testes e 188 asserções passando (`php artisan test`).
- **Fase 6 concluída:** CRUD administrativo de usuários — `UsuarioController` (em
  `app/Http/Controllers/Admin/`), Form Requests `UsuarioRequest` (cadastro/edição com e-mail único,
  perfil, status e senha obrigatória na criação) e `RedefinirSenhaUsuarioRequest` (senha mínima de 8
  caracteres com confirmação); lista com filtros (status, perfil, busca por nome/e-mail) via escopo
  `filtros` no model `Usuario`; cadastro com senha definida pelo administrador e troca obrigatória no
  primeiro acesso (`deve_trocar_senha = 1`); ativar/desativar; redefinição de senha que zera tentativas
  e bloqueio e exige nova troca; soft delete e auditoria; proteção de segurança (o administrador não pode
  desativar, excluir nem rebaixar o próprio perfil). Views em `resources/views/admin/usuarios/` (index,
  form, redefinir-senha) no tema Cinematic Noir; card de Usuários habilitado no dashboard administrativo.
  Rotas: `admin.usuarios.*`. Também foram corrigidos 3 testes de contagem da Fase 5 que falhavam por
  assumir banco vazio (ver `docs/ERROS.md`). Suíte completa: **78 testes, 239 asserções** (`php artisan test`).
- **Fase 7 concluída:** catálogo público implementado — `CatalogoController` (em
  `app/Http/Controllers/`) com `index` (home do catálogo) e `detalhe` (página de detalhes); rota `/`
  passou a exibir o catálogo (nome `home` mantido) e nova rota `GET /aplicativos/{aplicativo}`
  (`catalogo.detalhe`); serviço `MarkdownService` (renderização da descrição em Markdown leve com
  `league/commonmark`, com `html_input = escape` e `allow_unsafe_links = false` para segurança);
  componente Blade `cartao-aplicativo` (ícone/capa quadrado com borda "squircle", nome, categorias e
  versão, área clicável mínima de 44x44px) e views `catalogo/index` (busca por nome, ordenação
  Alfabética A-Z e Ranking de downloads com posição numérica, seções "Mais baixados" e por categoria,
  estado vazio) e `catalogo/detalhe` (ícone, nome, desenvolvedor, versão,
  data de atualização, tamanho, categorias, plataformas compatíveis, descrição formatada, observações,
  galeria e links de demonstração YouTube/Google Drive); estilos de Markdown em `resources/css/app.css`.
  **Grade de aplicativos:** a home do catálogo passou de carrosséis estilo streaming para **grade
  responsiva** com as classes `.app-hub-grid` (`repeat(auto-fill, minmax(150px, 1fr))`, gap 16px —
  com media query `max-width: 420px` forçando 2 colunas para o celular ver ao menos 2 cards inteiros e
  perceber a rolagem) e `.app-card`/`.app-card-image` (card com ícone **quadrado 1:1**, `object-fit:
  cover` e `border-radius: 20%` "squircle", `padding: 12px`, `border-radius: 12px`). As descrições
  (nome, categorias e versão) ficam **fora do card clicável**, logo abaixo; o link (`.app-card-link`)
  contém apenas a imagem. A área clicável do card tem **no mínimo 44x44px** (tamanho da ponta do dedo,
  acessibilidade). O mesmo padrão de grade e cards foi aplicado na **tela de gestão de imagens do
  admin** (`admin.aplicativos.imagens`), com o botão "Remover" também em alvo de toque mínimo 44px. O
  componente `carrossel` e o JS de carrossel em `resources/js/app.js` foram removidos. Apenas
  aplicativos ativos aparecem no catálogo; aplicativo inativo ou inexistente no detalhe retorna 404.
  `HomeController`/`home.blade.php` ficaram sem uso após a troca da rota (mantidos como histórico).
  **Ajuste posterior (solicitado pelo usuário):** na tela inicial do catálogo (seções "Mais baixados" e
  por categoria) os cards passaram a ser exibidos em **fileira horizontal com rolagem lateral** via
  classe `.app-hub-scroll` (`display: flex`, `overflow-x: auto`, scrollbar fino, `scroll-snap`) com cada
  card em **160px fixos** (`flex: 0 0 160px`), mantendo o mesmo card quadrado (ícone 1:1) do padrão
  `.app-card`; a grade responsiva `.app-hub-grid` continua em uso nos **resultados de busca**.
  **Imagens padronizadas:** o upload redimensiona com GD (extensão disponível no XAMPP) apenas o
  **ícone** para **320x320** (ajuste "cover" centralizado, com upscale quando a imagem é menor que o
  padrão). **Capa e galeria são gravadas como enviadas, sem processamento** (originais), conforme
  pedido do usuário. As dimensões são expostas em `ImagemService::DIMENSOES_PADRAO` e o critério de
  redimensionamento em `ImagemService::deveRedimensionar()`. Foi criado o comando **`php artisan
  imagens:padronizar`** que regrava imagens já registradas no padrão (aplicado às imagens existentes do
  app S.A Pulse). **Caminho padronizado:** as imagens são gravadas em
  `storage/app/private/aplicativos/` com nome hash único — **sem a pasta do id do aplicativo** — por
  migração de dados (`padronizar_caminhos_imagens`) que moveu os arquivos existentes e atualizou os
  registros (inclusive soft-deleted). O **banner/hero com capa** foi removido do topo da tela de
  detalhes e a **galeria segue o mesmo padrão visual dos cards** (`.app-card` + `.app-card-image`,
  quadrado 1:1; classe `.card-thumbnail` 16:9 removida). Suíte completa:
  **93 testes, 288 asserções** (`php artisan test`) e build de assets sem erros (`npm run build`).
- **Fase 8 concluída:** fluxo de download e histórico implementado — `DownloadController` (em
  `app/Http/Controllers/`) com o método `baixar` que registra cada download na tabela `downloads`
  (usuário, aplicativo, plataforma, método e `realizado_em`) **antes** do redirecionamento para o link
  externo via `redirect()->away`; nova rota `POST /aplicativos/{aplicativo}/baixar`
  (`catalogo.baixar`, autenticada e dentro do middleware `deve.trocar.senha`); Form Request
  `DownloadRequest` (validação de `plataforma_id` e `link_id`); regras de negócio no controller
  (aplicativo inativo retorna 404; o link deve pertencer ao aplicativo, estar **ativo** e corresponder à
  plataforma escolhida, senão mensagem segura "Link indisponível."); falha de registro impede o
  redirecionamento com mensagem segura e registro em log via `LogErroService`; escopo `ativo` no model
  `LinkDownload`; página de detalhes carrega apenas links ativos com plataforma e ganhou a seção
  **"Baixar"** (seleção de plataforma compatível por pílulas, métodos ativos com botão de download por
  método, estados "Nenhum método de download disponível para esta plataforma." e aviso de
  redirecionamento externo); JS de alternância de plataforma em `resources/js/app.js` (com fallback: sem
  JavaScript todos os painéis permanecem visíveis). Sem armazenamento de APK. Suíte completa:
  **103 testes, 314 asserções** (`php artisan test`) e build de assets sem erros (`npm run build`).
- **Fase 9 concluída:** relatos de problemas. `RelatoProblemaController` (raiz) com `meusRelatos`
  (apenas os próprios relatos do usuário autenticado), `criar` e `enviar` (relato vinculado ao
  aplicativo ativo, status inicial "Aberto" e sempre com `usuario_id` do autenticado) e `complementar`
  (append na descrição apenas pelo autor enquanto o status é "Aberto", com data).
  `Admin\RelatoProblemaController` com `index` (filtros status, aplicativo e período), `responder`,
  `atualizar` (resposta + status apenas por administrador; sequência Aberto → Em análise → Resolvido sem
  retrocesso via `podeAvancarPara`) e `destroy` (soft delete via `ExclusaoService`). Model
  `RelatoProblema` ganhou `rotulosStatus`/`rotuloStatus`, `ordemStatus`, `podeAvancarPara`, `complementar`
  e o escopo `filtros`; Form Requests `RelatoProblemaRequest`, `ComplementarRelatoRequest` e
  `RelatoProblemaRespostaRequest`; factory `RelatoProblemaFactory`. Views `relatos/enviar` e
  `relatos/meus-relatos` (formulário de complemento quando "Aberto") e `admin/relatos/index` e
  `admin/relatos/responder` no tema Cinematic Noir. Botão "Enviar problema" na página de detalhes do
  aplicativo, link "Meus relatos" na navbar e card "Relatos" no dashboard administrativo. Rotas
  `relatos.*` e `admin.relatos.*`. Corrigidos 6 testes da Fase 8 (`DownloadTest`) que assumiam banco
  vazio (registro residual de download de teste manual; ver `docs/ERROS.md`). Suíte completa:
  **129 testes, 385 asserções** (`php artisan test`) e build de assets sem erros (`npm run build`).
- **Fase 10 concluída:** relatórios e dashboard implementados conforme as seções 12 e 22 do FSD —
  `RelatorioService` (em `app/Services/`) com consultas agregadas: ranking `maisBaixados` (com posição
  pela quantidade total de downloads), `downloadsPorUsuario`, `downloadsPorPlataforma`,
  `downloadsPorMetodo` (com rótulos de `LinkDownload::rotulosMetodos`) e `totalDownloads`; escopo
  `filtros` no model `Download` (período por `realizado_em`, plataforma, método, usuário e aplicativo —
  todos opcionais); `DashboardController` passou a exibir indicadores (quantidade de aplicativos, de
  usuários, de downloads e top 5 de aplicativos mais utilizados) e a view `admin/dashboard` ganhou os
  cards de indicadores, a lista "Aplicativos mais utilizados" e o card **Relatórios** habilitado; novo
  `Admin\RelatorioController` com a tela `admin/relatorios/index` (filtros, resumo "N downloads
  registrados no período filtrado", ranking, agregados por plataforma/usuário/método, histórico completo
  paginado e estado vazio "Nenhum dado para os filtros informados."); rota `admin.relatorios.index`
  (GET /admin/relatorios) protegida pelos middlewares `auth` + `deve.trocar.senha` + `admin`;
  `DownloadFactory` criada para testes. Suíte completa: **150 testes, 440 asserções** (`php artisan
  test`) e build de assets sem erros (`npm run build`). Erros corrigidos e registrados em
  `docs/ERROS.md` (tipo de coleção no serviço e testes de filtro com selects).
- **Fase 11 concluída:** exportações CSV implementadas conforme as seções 12 e 22 do FSD — novo
  `ExportacaoCsvService` (em `app/Services/`) com os métodos `aplicativos`, `usuarios` e `downloads`,
  gerando arquivos CSV com **separador `;` e BOM UTF-8** (abertura correta no Excel pt-BR) via
  `streamDownload`; colunas do CSV de aplicativos seguem o formato de importação/exportação do FSD
  **adaptado às remoções já aprovadas** (sem `desenvolvedor`, `tamanho_arquivo` e `observacoes`):
  `nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download`
  (categorias e plataformas por nome separados por `;`; links no formato `plataforma;metodo;url`
  separados por `|` — mesmo formato será usado na importação da Fase 12); exportação de usuários com
  colunas `nome;email;perfil;status` (nunca inclui senha ou hash); exportação de downloads com os
  mesmos filtros do relatório (período, plataforma, método, usuário e aplicativo) e colunas
  `aplicativo;usuario;plataforma;metodo;realizado_em` (método com o rótulo exibido na tela e data no
  formato `d/m/Y H:i`). Métodos `exportar` nos controllers `Admin\AplicativoController`,
  `Admin\UsuarioController` e `Admin\RelatorioController`; rotas GET `admin.aplicativos.exportar`,
  `admin.usuarios.exportar` e `admin.relatorios.exportar` protegidas pelos middlewares `auth` +
  `deve.trocar.senha` + `admin`; botões "Exportar CSV" nas telas de listagem de aplicativos e usuários
  e no relatório de downloads (preservando os filtros aplicados). Suíte completa:
  **157 testes, 472 asserções** (`php artisan test`) e build de assets sem erros (`npm run build`).
- **Fase 12 concluída:** importação em massa CSV implementada conforme as seções 12, 13 e 14 do FSD —
  novo `ImportacaoCsvService` (em `app/Services/`) que lê o arquivo com separador detectado pela primeira
  linha (`;` da exportação ou `,`), remove BOM UTF-8, valida o cabeçalho exato
  (`nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download` —
  mesmo formato da exportação, permitindo reimportação) e processa **linha a linha com transação por
  linha**: campos obrigatórios (nome, descrição, versão, data `AAAA-MM-DD`, ao menos uma categoria e uma
  plataforma), status vazio usa padrão `ativo`, URLs de demonstração e de links validadas, categorias e
  plataformas resolvidas por nome (ou slug) das fixas, links no formato `plataforma;metodo;url` separados
  por `|` com método em `aftv_news`/`ntdown`/`direto`; linha inválida gera relatório com **número da
  linha e motivo** e não é importada; falha interna registra log via `LogErroService` com mensagem segura
  no relatório; auditoria via trait `Auditavel` (admin autenticado preenche `created_by`). Novo
  `Admin\ImportacaoController` (tela `index`, processamento `importar` e download do **modelo de
  referência** `modelo`); Form Request `ImportacaoCsvRequest` (apenas administrador; arquivo obrigatório,
  CSV/TXT, até 5 MB); rotas `admin.importacoes.index|importar|modelo` protegidas por `auth` +
  `deve.trocar.senha` + `admin`; view `admin/importacoes/index` no tema Cinematic Noir (instruções do
  formato, botão do modelo, formulário de upload com validação e painel do **resultado da importação**
  com a lista de erros por linha); card **Importação** no dashboard administrativo e botão **Importar
  CSV** na listagem de aplicativos (ao lado de Exportar CSV). Suíte completa:
  **167 testes, 533 asserções** (`php artisan test`) e build de assets sem erros (`npm run build`).
- **Fase 13 concluída:** configurações globais e logs de erros (telas admin) implementadas conforme as
  seções 12 e 13 do FSD — tela **Configurações** (`Admin\ConfiguracaoController` + `ConfiguracoesRequest`)
  para editar nome do sistema, e-mail de contato, tempo de sessão (minutos) e limite de tentativas de
  login (com validação e mensagens em pt_BR; nome aplicado dinamicamente via `AppServiceProvider`;
  tempo de sessão e limite lidos do banco com fallback do `config/config.php`); **logo do sistema**
  (upload JPG/PNG/WebP até 5 MB com validação de tipo real, salva em storage protegido e servida pela
  rota autenticada `GET /logo`, remoção com restauração do padrão `public/img/logo.png`, prévia na
  tela, logo dinâmica no cabeçalho via `ConfiguracoesService::urlLogo()`); tela **Logs de erros**
  (`Admin\LogErroController`) com listagem paginada, badges de nível, filtros por nível e período
  (data início/fim) e detalhes técnicos visíveis apenas ao administrador; cards "Configurações" e
  "Logs de erros" no dashboard administrativo; rotas `admin.configuracoes.*`, `admin.logs.index` e
  `configuracoes.logo` protegidas por `auth` + `deve.trocar.senha` + `admin` (o logo usa `auth`, pois o
  cabeçalho também aparece na troca de senha). Suíte completa: **189 testes, 596 asserções**
  (`php artisan test`) e build de assets sem erros (`npm run build`).
- **Fase 14 concluída:** revisão final de segurança e qualidade, conforme os critérios de aceitação da
  seção 26 do FSD. **Revisão de segurança** (auditoria de código com ferramentas e leitura integral
  dos arquivos sensíveis): sem vulnerabilidades críticas ou altas; XSS, CSRF, SQL injection, uploads
  (tipo real + storage protegido), RBAC no backend, isolamento de dados, sessão, soft delete/auditoria
  e segredos fora do versionamento verificados e corretos. **Correções aplicadas:** (1) `.htaccess` da
  raiz passou a bloquear também `.git/`, `.gitignore`, `.gitattributes` e `node_modules/` (validado via
  Apache local com 403); (2) rate limiting por IP (`throttle:30,1`) nas rotas `POST /login` e
  `POST /esqueci-a-senha`, somando-se ao bloqueio por usuário já existente; (3) URLs de demonstração
  (YouTube/Google Drive) e de links de download restritas a `http(s)` nos Form Requests, alinhando as
  telas ao critério da importação CSV; (4) células do CSV exportado com prefixo de fórmula (`=`, `+`,
  `-`, `@`) neutralizadas com apóstrofo (OWASP CSV Injection); (5) código morto removido com aprovação
  do usuário: `HomeController`, `resources/views/home.blade.php` e `resources/views/welcome.blade.php`.
  **Revisão de qualidade:** MVC respeitado (views sem banco, regras em models/services, validações em
  Form Requests), estados vazio/erro/sucesso tratados, tema Cinematic Noir consistente, sem
  funcionalidades fora do escopo do FSD. **Verificações executadas:** suíte completa
  **189 testes, 596 asserções** (`php artisan test`), `npm run build` sem erros, `php artisan
  route:list` (63 rotas, nenhuma pública além de login/recuperação/redefinição/health) e testes manuais
  via HTTP dos fluxos principais (login 302→home, catálogo 200, detalhes 200, imagens servidas via
  controller 200, download com registro no histórico antes do redirecionamento externo, telas admin
  200, proteção `.htaccess` via Apache com 403). Criado **`docs/INSTALACAO.md`** (guia de instalação em
  XAMPP e verificações para publicação em produção, incluindo `APP_DEBUG=false` e
  `SESSION_SECURE_COOKIE=true` com HTTPS). Achados e decisões registrados em `docs/ERROS.md`.

## Checklist por fase (docs/PLANO.md)

### Fase 1 — Infraestrutura e base do projeto

- [x] Composer instalado globalmente (dev)
- [x] Projeto Laravel criado na raiz `[Diretório do Projeto - Repositório]`
- [x] `league/commonmark` instalado via Composer
- [x] Tailwind CSS + Vite configurados com o tema Cinematic Noir (`docs/DESIGN.md`)
- [x] Fontes Archivo Narrow + Inter incluídas via npm
- [x] `config/config.php` criado (credenciais e parâmetros técnicos em código)
- [x] `config/config.exemplo.dist` criado (modelo sem valores reais)
- [x] `.env` e `.env.example` com apenas valores não sensíveis
- [x] `.htaccess` na raiz bloqueando pastas internas
- [x] Estrutura MVC base criada (`app/Http/Controllers`, `Middleware`, `Requests`, `Models`, `Services`, views)
- [x] `docs/logo.png` copiado para `public/img/logo.png`
- [x] `.gitignore` ajustado para não versionar `config/config.php`
- [x] MySQL local iniciado e banco `hub_apps` criado
- [x] Migrations padrão do framework aplicadas (usuários, cache, jobs)
- [x] Servidor validado (`php artisan serve` respondendo; rota inicial HTTP 200)

**Status: concluída** ✅

### Fase 2 — Banco de dados e persistência

- [x] Migrations das tabelas de negócio (aplicativos, categorias, plataformas, links, imagens, downloads, relatos, configuracoes, logs_erros)
- [x] Adaptação da tabela `usuarios` (perfil, status, troca de senha, tentativas, bloqueio)
- [x] Auditoria (`created_by`/`updated_by`) e soft delete (`deleted_at`)
- [x] Índices e chaves estrangeiras
- [x] Seeders (primeiro administrador, categorias fixas, plataformas fixas)
- [x] Models Eloquent e relacionamentos
- [x] Execução de `php artisan migrate` e `php artisan db:seed`

**Status: concluída** ✅

### Fase 3 — Autenticação e controle de acesso

- [x] Login por e-mail e senha (`Auth/LoginController`), com mensagem genérica de erro
- [x] Logout encerrando a sessão
- [x] Sessão com tempo configurável pela tabela `configuracoes`
- [x] Bloqueio temporário de 15 minutos após limite de tentativas
- [x] Troca obrigatória de senha no primeiro acesso (middleware `deve.trocar.senha`)
- [x] Recuperação de senha por e-mail com token temporário
- [x] Middlewares de autenticação e de perfil (`admin`)
- [x] Views de autenticação com tema Cinematic Noir (`auth/*.blade.php`)
- [x] Tradução de validação em pt_BR (`lang/pt_BR/validation.php`)
- [x] Testes de autenticação (`tests/Feature/AutenticacaoTest.php` — 17 testes)
- [x] Suíte completa verde (`php artisan test` — 23 testes, 89 asserções)

**Status: concluída** ✅

### Fase 4 — Recursos estruturais

- [x] Auditoria básica: trait `Auditavel` preenche `created_by`/`updated_by` automaticamente nos registros principais (usuários, aplicativos, categorias, plataformas, links, imagens, relatos, configurações)
- [x] Soft delete nas entidades aplicáveis (criado na Fase 2; consolidado pelo `ExclusaoService`)
- [x] Exclusão definitiva apenas com confirmação explícita (`ExclusaoService::excluirDefinitivamente`)
- [x] Log de erros: `LogErroService` grava em `logs_erros` com contingência em `storage/logs/` quando o banco está indisponível
- [x] Mensagens de erro seguras e genéricas (views de erro 404/419/500 no tema Noir)
- [x] Serviço de configurações globais (`ConfiguracoesService`) com fallback para `config/config.php`
- [x] Testes de recursos estruturais (`tests/Feature/RecursosEstruturaisTest.php` — 15 testes)
- [x] Suíte completa verde (`php artisan test` — 38 testes, 118 asserções)

**Status: concluída** ✅

### Fase 5 — CRUD de aplicativos, links e imagens

- [x] Lista administrativa de aplicativos com filtros (status, categoria, busca) e estado vazio
- [x] Formulário de cadastro/edição (nome, descrição, versão, desenvolvedor, data de atualização, tamanho,
      observações, status, links YouTube/Google Drive, múltiplas categorias e plataformas)
- [x] Ações do formulário: salvar; salvar e gerenciar imagens; salvar e gerenciar links
- [x] Ativar/desativar aplicativo
- [x] Gestão de links de download (plataforma, método, URL, status, ordem; cadastrar/editar/ativar-desativar/excluir)
- [x] Gestão de imagens (ícone, capa, galeria; JPG/PNG/WebP; até ~5 MB; validação de tipo real)
- [x] Redimensionamento automático no upload com GD para dimensões padrão por tipo (ícone 320x320,
      capa e galeria 1024x576; "cover" centralizado com upscale)
- [x] Classe CSS `.card-thumbnail` (16:9, cover, center) aplicada em cards, detalhe e admin
- [x] Comando `php artisan imagens:padronizar` para regravar imagens existentes no padrão
- [x] Upload para storage protegido (`storage/app/private/aplicativos/`), servido via controller
- [x] Validações e mensagens conforme seção 14 (Form Requests)
- [x] Soft delete e auditoria (`created_by`/`updated_by`)
- [x] Testes de Feature (`tests/Feature/Admin/AplicativoCrudTest.php` — 25 testes)
- [x] Suíte completa verde (`php artisan test` — 60 testes, 188 asserções)

**Status: concluída** ✅

### Fase 6 — CRUD de usuários

- [x] Lista de usuários com filtros (status, perfil, busca por nome/e-mail)
- [x] Formulário de criação/edição (nome, e-mail, perfil, status, senha na criação)
- [x] Ativar/desativar usuário
- [x] Redefinir senha (com troca obrigatória no próximo acesso; zera tentativas e bloqueio)
- [x] E-mail único e validações conforme seção 14 (Form Requests `UsuarioRequest` e `RedefinirSenhaUsuarioRequest`)
- [x] Soft delete e auditoria
- [x] Proteção de segurança: administrador não desativa/exclui/rebaixa o próprio perfil
- [x] Testes de Feature (`tests/Feature/Admin/UsuarioCrudTest.php` — 18 testes)
- [x] Suíte completa verde (`php artisan test` — 78 testes, 239 asserções)

**Status: concluída** ✅

### Fase 7 — Catálogo público

- [x] Lista de aplicativos ativos com capa, nome, categorias e versão
- [x] Busca por nome
- [x] Ordenação Alfabética A-Z
- [x] Ordenação por Ranking de downloads (mais baixados primeiro, posição numérica, sem limite de 10)
- [x] Página de detalhes: nome, descrição formatada, ícone, capa, galeria, versão, desenvolvedor,
      data de atualização, tamanho, plataformas compatíveis, observações, links YouTube/Google Drive
- [x] Renderização de Markdown leve com `league/commonmark` (`MarkdownService`)
- [x] Estados: vazio, sem permissão (redireciona ao login) e 404 para aplicativo inativo/inexistente
- [x] Layout conforme `docs/DESIGN.md` (tema noir) com **grade responsiva** `.app-hub-grid`
      (`minmax(150px, 1fr)`; 2 colunas no celular) e cards `.app-card` com ícone quadrado "squircle";
      descrições fora do card clicável (abaixo) e mesmo padrão na tela admin de imagens
- [x] Acessibilidade: área clicável do card com no mínimo 44x44px (`.app-card-link`)
- [x] Testes de Feature (`tests/Feature/CatalogoTest.php` — 12 testes)
- [x] Suíte completa verde (`php artisan test` — 93 testes, 288 asserções) e `npm run build` sem erros

**Status: concluída** ✅

### Fase 8 — Fluxo de download e histórico

- [x] Seleção de plataforma na página de detalhes (plataformas compatíveis, pílulas com estado ativo)
- [x] Exibição dos métodos ativos disponíveis para a plataforma escolhida (escopo `ativo` no `LinkDownload`)
- [x] Confirmação de download (botão por método dentro do painel da plataforma)
- [x] Registro em `downloads` (usuário, aplicativo, plataforma, método, `realizado_em`) antes do
      redirecionamento (rota `POST /aplicativos/{aplicativo}/baixar`)
- [x] Redirecionamento para o link externo (`redirect()->away`)
- [x] Falha de registro impede o redirecionamento com mensagem segura + log via `LogErroService`
- [x] Tratamento de "nenhum método disponível" e "link indisponível"
- [x] Testes de Feature (`tests/Feature/DownloadTest.php` — 10 testes)
- [x] Suíte completa verde (`php artisan test` — 103 testes, 314 asserções) e `npm run build` sem erros

**Status: concluída** ✅

### Fase 9 — Relatos de problemas

- [x] Envio de problema vinculado a um aplicativo (status inicial "Aberto")
- [x] Listagem "Meus relatos" (apenas próprios) com status e respostas
- [x] Complemento da descrição pelo usuário enquanto o status for "Aberto"
- [x] Gestão administrativa com filtros (status, aplicativo, período)
- [x] Resposta e alteração de status (Aberto → Em análise → Resolvido) apenas por administrador
- [x] Soft delete e auditoria
- [x] Testes de Feature (`tests/Feature/RelatoProblemaTest.php` — 12 testes e
      `tests/Feature/Admin/RelatoProblemaCrudTest.php` — 14 testes)
- [x] Suíte completa verde (`php artisan test` — 129 testes, 385 asserções) e `npm run build` sem erros

**Status: concluída** ✅

### Fase 10 — Relatórios e dashboard

- [x] Dashboard com indicadores (quantidade de aplicativos, quantidade de usuários, total de downloads e aplicativos mais utilizados)
- [x] Relatório de downloads: aplicativos mais baixados (ranking com posição), histórico completo, downloads por usuário, por período, por plataforma e por método
- [x] Filtros: período, plataforma, método, usuário, aplicativo (todos opcionais)
- [x] Consultas apoiadas nos índices da tabela `downloads`
- [x] Acesso restrito ao administrador (middlewares `auth` + `deve.trocar.senha` + `admin`)
- [x] Testes de Feature (`tests/Feature/Admin/RelatorioTest.php` — 15 testes)
- [x] Suíte completa verde (`php artisan test` — 150 testes, 440 asserções) e `npm run build` sem erros

**Status: concluída** ✅

### Fase 11 — Exportações CSV

- [x] Exportação de aplicativos no mesmo formato do CSV de importação (permitindo reimportação), com
      colunas `nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download`
      (adaptado às remoções de `desenvolvedor`, `tamanho_arquivo` e `observacoes`)
- [x] Exportação de usuários (nunca inclui senha ou hash): `nome;email;perfil;status`
- [x] Exportação de histórico de downloads com os mesmos filtros do relatório (período, plataforma,
      método, usuário e aplicativo): `aplicativo;usuario;plataforma;metodo;realizado_em`
- [x] Formato dos arquivos: separador `;` e BOM UTF-8 (Excel pt-BR), via `streamDownload`
- [x] Botões "Exportar CSV" nas telas de aplicativos, usuários e relatório (preservando filtros)
- [x] Acesso restrito ao administrador (rotas dentro dos middlewares `auth` + `deve.trocar.senha` + `admin`)
- [x] Testes de Feature (`tests/Feature/Admin/ExportacaoCsvTest.php` — 7 testes)
- [x] Suíte completa verde (`php artisan test` — 157 testes, 472 asserções) e `npm run build` sem erros

**Status: concluída** ✅

### Fase 12 — Importação em massa CSV

- [x] Serviço `ImportacaoCsvService` (leitura com BOM/separador detectado, validação linha a linha,
      transação por linha, relatório de erros por linha com número e motivo, auditoria)
- [x] Modelo de CSV de referência para download (rota `admin.importacoes.modelo`, com cabeçalho e linha de exemplo)
- [x] Upload e validação do arquivo (Form Request `ImportacaoCsvRequest`: admin, CSV/TXT, até 5 MB)
- [x] Validação linha a linha (campos obrigatórios, categorias/plataformas fixas por nome, métodos de link,
      URLs, status com padrão `ativo`)
- [x] Transação por linha: linha inválida não é importada
- [x] Relatório de erros por linha (número e motivo) exibido na tela após a importação
- [x] Auditoria da importação (`created_by`/`updated_by` via trait `Auditavel`)
- [x] Acesso restrito ao administrador (middlewares `auth` + `deve.trocar.senha` + `admin`)
- [x] Card "Importação" no dashboard e botão "Importar CSV" na listagem de aplicativos
- [x] Formato compatível com a exportação (teste de reimportação do arquivo exportado)
- [x] Testes de Feature (`tests/Feature/Admin/ImportacaoCsvTest.php` — 10 testes)
- [x] Suíte completa verde (`php artisan test` — 167 testes, 533 asserções) e `npm run build` sem erros

**Status: concluída** ✅

### Fase 13 — Configurações globais e logs (telas admin)

- [x] Tela de configurações globais (nome do sistema, e-mail de contato, tempo de sessão e limite de
      tentativas de login) com validação e mensagens em pt_BR (`Admin\ConfiguracaoController` +
      `ConfiguracoesRequest`)
- [x] Impacto imediato das configurações (nome do sistema dinâmico via `AppServiceProvider`; tempo de
      sessão e limite lidos do banco com fallback)
- [x] Logo do sistema: upload (JPG/PNG/WebP até 5 MB, tipo real), armazenamento protegido, exibição via
      rota autenticada `GET /logo`, remoção com restauração do padrão e prévia na tela
- [x] Logo e nome dinâmicos no cabeçalho das telas autenticadas (`ConfiguracoesService::urlLogo()`)
- [x] Tela de consulta de logs de erros com listagem paginada, badges de nível e filtros por nível e
      período (`Admin\LogErroController`)
- [x] Detalhes técnicos exibidos apenas ao administrador (nunca ao usuário final)
- [x] Cards "Configurações" e "Logs de erros" no dashboard administrativo
- [x] Acesso restrito ao administrador (middlewares `auth` + `deve.trocar.senha` + `admin`)
- [x] Testes de Feature (`tests/Feature/Admin/ConfiguracoesTest.php` — 13 testes;
      `tests/Feature/Admin/LogErroTest.php` — 9 testes)
- [x] Suíte completa verde (`php artisan test` — 189 testes, 596 asserções) e `npm run build` sem erros

**Status: concluída** ✅

### Fase 14 — Revisão final

- [x] Revisão de segurança: rotas, uploads, mensagens de erro, proteção de arquivos internos
- [x] Rate limiting por IP no login e na recuperação de senha (`throttle:30,1`)
- [x] `.htaccess` ampliado (bloqueio de `.git/`, `node_modules/` e arquivos de metadados Git)
- [x] URLs de demonstração e de links restritas a `http(s)` nas telas (alinhamento com a importação)
- [x] Neutralização de injeção de fórmula em células do CSV exportado
- [x] Remoção de código morto (HomeController, home.blade.php, welcome.blade.php — aprovação do usuário)
- [x] Revisão de qualidade: testes dos fluxos principais e critérios de aceitação (MVC, validações, estados, tema)
- [x] Verificação de ausência de funcionalidades fora do escopo do FSD
- [x] Documentação da instalação (`docs/INSTALACAO.md`)
- [x] Atualização de `docs/STATUS.md` e `docs/ERROS.md`
- [x] Suíte completa verde (`php artisan test` — 189 testes, 596 asserções) e `npm run build` sem erros
- [x] Testes manuais dos fluxos principais via HTTP (login, catálogo, detalhes, imagens, download com
      registro, telas admin) e proteção `.htaccess` via Apache (403 nas pastas internas)

**Status: concluída** ✅

---

## Fase atual

**Todas as fases do `docs/PLANO.md` (1 a 14) estão concluídas.** O sistema atende aos critérios de
aceitação técnicos e funcionais da seção 26 do FSD.

## Próximo passo recomendado

- A codificação do sistema está **concluída** (Fases 1 a 14). Recomenda-se, antes da publicação:
  1. executar o **prompt de validação de segurança do passo 5** em um novo chat, cobrindo rotas,
     uploads, mensagens de erro e proteção de arquivos internos (verificação independente);
  2. publicar conforme `docs/INSTALACAO.md` (produção: `APP_DEBUG=false`,
     `SESSION_SECURE_COOKIE=true` com HTTPS, `config/config.php` com valores reais, extensão `gd`,
     pastas internas protegidas e `.git/`/`node_modules/` fora do servidor);
  3. configurar o SMTP real em `config/config.php` para a recuperação de senha em produção.

## Decisões e observações

- **Ícones dos métodos de download (09/08/2026):** a pedido do usuário, os métodos de download passaram
  a aceitar **ícone próprio**, exibido no passo "Método" do fluxo de download (stepper), no mesmo padrão
  visual dos ícones de plataforma (cartão com imagem de 56px em círculo via
  `.plataforma-cartao`/`.plataforma-cartao-icone`; a inicial do nome como fallback quando não há ícone).
  Implementação espelhando `PlataformaIconeService`: migration
  `2026_08_09_000001_add_icone_caminho_metodos_download` (coluna `icone_caminho` nullable em
  `metodos_download`), serviço `MetodoDownloadIconeService` (upload JPG/PNG/WebP até 5 MB no storage
  protegido `metodos/`, redimensionamento GD 320x320 pelo `ImagemService` reutilizado, remoção e exibição
  via controller), Form Request `MetodoDownloadIconeRequest` (apenas admin), e rotas
  `admin.metodos.icone` (GET, tela de gestão), `admin.metodos.icone.enviar` (POST), `admin.metodos.icone.remover`
  (DELETE) no grupo admin e `GET /metodos/{metodo}/icone` (`metodos.icone`, autenticada) para servir o
  ícone no catálogo. Conforme o padrão das demais telas de CRUD, o **envio fica na coluna "Ações"** da
  listagem (`admin/metodos/index.blade.php`): link "Ícone" que abre a tela dedicada
  `admin/metodos/icone.blade.php` (upload, prévia e remoção) — o upload embutido na coluna "Ícone" da
  tabela foi removido. A view `catalogo/stepper-metodo.blade.php` passou a exibir o ícone via
  `route('metodos.icone', $metodo)` quando `temIcone()` (helper novo no model `MetodoDownload`), senão a
  inicial. `CatalogoController::escolherMetodo` agora carrega os métodos ativos em coleção `keyBy('valor')`
  para a view. **Testes:** 8 novos em `MetodoDownloadCrudTest` (tela de gestão, envio, exibição pela rota
  autenticada, exigência de autenticação, remoção, rejeição de não-imagem e proibição a usuário comum).
  Também foram **tornados robustos 3 testes pré-existentes** que dependiam do estado do banco real
  (método `aftv_news` renomeado para "Downloader" e sistema renomeado para "Wow Apps"): `DownloadTest`
  e `RelatorioTest` passaram a usar `LinkDownload::rotulosMetodos()` dinamicamente e
  `RecursosEstruturaisTest` limpa a chave e reseta o singleton do `ConfiguracoesService` antes de testar
  o fallback. Suíte completa: **226 testes, 695 asserções** (`php artisan test`). Nenhum erro novo.

- **Ícones com hard delete quando fora de uso (08/08/2026):** a pedido do usuário, ícones que deixam
  de ser usados não são mais mantidos no sistema — a remoção passou a ser **exclusão definitiva**
  (registro + arquivo do storage), em vez de soft delete. Implementação: `ImagemService::excluir()`
  (apaga o arquivo em `storage/app/private` e faz `forceDelete` no registro), usado no
  `Admin\ImagemAplicativoController::destroy` (o `ExclusaoService` deixou de ser injetado nesse
  controller); e `ImagemService::removerIconesAnteriores()` — ao **enviar um novo ícone**, os ícones
  anteriores do aplicativo são removidos com hard delete, de modo que cada aplicativo mantém apenas o
  ícone em uso (o teste `test_novo_upload_substitui_icones_anteriores_com_hard_delete` cobre esse
  comportamento). Também foi corrigida uma robustez no redimensionamento: `ImagemService::redimensionar`
  passou a capturar o retorno `false` (e não `null`) do `criarImagem()`, evitando falha silenciosa ao
  decodificar imagens. Dados existentes limpos: 12 registros órfãos (sem arquivo) e ícones antigos
  duplicados dos apps ativos foram removidos com hard delete. Suíte completa: **219 testes, 676
  asserções** (`php artisan test`). Nenhum erro novo registrado.

- **Métodos de download personalizáveis (08/08/2026):** a pedido do usuário, o administrador agora
  pode **criar, editar, ativar/desativar e excluir métodos de download** além dos padrão (AFTV News
  Downloader, NTDOWN e Download direto). **Desvio aprovado do FSD** (seções 11 e 12 definiam métodos
  fixos). Implementação: nova tabela `metodos_download` (migration `2026_08_08_000002`, com `nome`,
  `valor`/chave único, `status`, `ordem`, auditoria e soft delete), colunas `metodo` de `links_download`
  e `downloads` alteradas de ENUM para `VARCHAR(50)` (migration `2026_08_08_000003`) para aceitar
  valores personalizados, seeder `MetodosDownloadSeeder` com os 3 métodos padrão (registrado no
  `DatabaseSeeder`), model `MetodoDownload` (com scopes/relacionamentos e factory), e
  `LinkDownload::rotulosMetodos()`/`metodosValidos()` dinâmicos (leem do banco, com fallback para os
  padrão). CRUD administrativo em `Admin\MetodoDownloadController` (rotas `admin.metodos.*`), Form
  Request `MetodoDownloadRequest` (nome obrigatório, valor único) e view `admin/metodos/index` no tema
  Noir com lista (nome, valor, ordem, uso, status) e formulários de cadastro/edição inline; card
  "Métodos de download" no dashboard. A tela de links de download passou a listar os métodos ativos do
  banco no select (antes usava lista fixa); a validação do `LinkDownloadRequest` passou a aceitar
  métodos cadastrados; o relatório de downloads e a exportação CSV de downloads usam os rótulos
  dinâmicos; a importação CSV aceita o valor (chave) de métodos personalizados na coluna `links_download`
  (a instrução da tela de importação foi atualizada). O botão "Download direto" do catálogo continua
  usando o método `direto`. Suíte completa: **218 testes, 672 asserções** (`php artisan test`) e
  `npm run build` sem erros. Nenhum erro novo registrado.

- **Download direto usa o método "direto" (08/08/2026):** a pedido do usuário, o botão "Download direto"
  da home do catálogo passou a registrar e redirecionar usando o link ativo com método **`direto`**
  cadastrado pelo administrador, em vez do primeiro método ativo pela ordem. Alteração em
  `DownloadController::baixarDireto` (`where('metodo', LinkDownload::METODO_DIRETO)` + `orderBy('ordem')`).
  Testes atualizados em `DownloadTest` (`test_download_direto_registra_com_metodo_direto_e_redireciona`
  e novo `test_download_direto_usar_metodo_direto_ignorando_ordem`). Suíte completa:
  **209 testes, 648 asserções** (`php artisan test`) e `npm run build` sem erros. Nenhum erro novo.

- **Botão "Relatar problema" na home (08/08/2026):** a pedido do usuário, o componente
  `cartao-aplicativo.blade.php` ganhou, **logo abaixo das ações de download**, o botão **"Relatar
  problema"** (link para `relatos.criar` — tela de envio de relato já existente, preenchida com o
  aplicativo do card). O botão ocupa a largura total do card (classe `.app-btn-relato` em
  `resources/css/app.css`, `width: 100%` + `margin-top: 8px`), segue o padrão `.app-btn app-btn-secundario`
  com o efeito "shine/sweep" no hover e alvo de toque mínimo de 44px, e aparece em todos os usos do card
  (seções "Mais baixados", "Todos os aplicativos" e resultados de busca). Teste novo em `CatalogoTest`
  (`test_card_do_catalogo_exibe_botao_relatar_problema`). Suíte completa: **196 testes, 620 asserções**
  (`php artisan test`) e `npm run build` sem erros. Nenhum erro novo registrado.

- **Efeito "shine/sweep" nos botões (08/08/2026):** a pedido do usuário, foi **implementado** em **todos
  os botões do sistema** o efeito de brilho que atravessa o botão da esquerda para a direita no `:hover`.
  Técnica: pseudo-elemento `::before` com gradiente `linear-gradient` semi-transparente (branco →
  transparente) inclinado a ~45° (skew -25°), animado via `transform: translateX` (keyframes
  `app-btn-shine`). Aplicação **global por CSS** em `resources/css/app.css` (`button`, `.app-btn`,
  `a[class*="app-btn"]`, `a[class*="bg-primary"]` e `a[class*="border-white/20"]` — cobre primários,
  secundários, botões de tabela e as âncoras estilizadas como botão) com `position: relative`,
  `overflow: hidden`, `isolation: isolate`, `pointer-events: none` no brilho e `z-index: 1`; desabilitado
  em `prefers-reduced-motion: reduce`. **Ajuste posterior (pedido do usuário):** o efeito dispara
  **apenas no `:hover`** (passagem única de 0.85s ao passar o mouse) — a variante de repetição contínua
  `.app-btn-shine-continuo` foi removida do CSS e dos CTAs de download. Especificação registrada em
  `docs/DESIGN.md` (seção "Components > Buttons") e regra para a IA no `AGENTS.md` (seção "Interface").
  Suíte completa: **207 testes, 641 asserções** (`php artisan test`)
  e `npm run build` sem erros.

- **Ícones das plataformas (08/08/2026):** a pedido do usuário, a escolha de plataforma do passo 2 do
  fluxo de download passou a exibir **os ícones das plataformas no centro da tela, alinhados na
  horizontal**, no lugar dos botões de texto. Cada plataforma virou um **cartão com ícone redondo**
  (classe `.plataforma-cartao`/`.plataforma-cartao-icone` em `resources/css/app.css`): imagem de 56px em
  círculo (ou a inicial do nome como fallback) e o nome logo abaixo, com hover elevado e estado
  desabilitado (`is-desabilitado`) para plataformas sem métodos de download. O bloco "Escolha a
  plataforma" agora fica **centralizado** entre o cabeçalho do aplicativo e o grid de conteúdo, com o
  botão "Download direto" logo abaixo; no aside permanecem Compatibilidade, Demonstração e Enviar
  problema. Para alimentar esses ícones foi criada a gestão de ícones no admin: migration
  `2026_08_08_000001_add_icone_caminho_plataformas` (coluna `icone_caminho` nullable), serviço
  `PlataformaIconeService` (upload JPG/PNG/WebP até 5 MB no storage protegido `plataformas/`, com
  redimensionamento GD 320x320 pelo `ImagemService` reutilizado, remoção e exibição via controller),
  Form Request `PlataformaIconeRequest` (apenas admin), `Admin\PlataformaController` (index, enviar e
  remover ícone) e as rotas `admin.plataformas.index`, `admin.plataformas.icone.enviar`,
  `admin.plataformas.icone.remover` (admin) e `GET /plataformas/{plataforma}/icone` (`plataformas.icone`,
  autenticada, para servir o ícone no catálogo). Nova view `admin/plataformas/index.blade.php` (cards com
  prévia, upload e remoção) e card "Plataformas" no dashboard administrativo. Model `Plataforma` ganhou
  o helper `temIcone()`. Corrigido durante o desenvolvimento: o controller usava o helper `flash()`
  (inexistente no projeto); passou a usar `redirect()->back()->with('sucesso', ...)`, mesmo padrão do
  `ConfiguracaoController`. Suíte completa: **207 testes, 641 asserções** (`php artisan test`) e
  `npm run build` sem erros. Nenhum erro novo registrado.

- **Fluxo de download com stepper e download direto (08/08/2026):** a pedido do usuário, a página de
  detalhes foi **substituída por um fluxo guiado (stepper) em telas próprias** e os cards da home
  ganharam dois botões de ação. (1) **Botão "Download direto"** no card: registra o download com o
  **primeiro método ativo** do aplicativo (ordem cadastrada) e redireciona para o link externo, sem
  etapas — rota `POST /aplicativos/{aplicativo}/baixar/direto` (`catalogo.baixar.direto`,
  `DownloadController::baixarDireto`), com as mesmas regras de segurança do fluxo normal (app inativo →
  404; sem links → "Nenhum método de download disponível para este aplicativo."; falha de registro →
  mensagem segura + log). (2) **Botão "Escolher opção"** no card: leva ao fluxo stepper.
  **Stepper (3 passos):** Passo 1 "Aplicativo" (concluído), Passo 2 "Plataforma" (escolha da
  plataforma compatível), Passo 3 "Método" (escolha do método e confirmação do download). A rota
  `GET /aplicativos/{aplicativo}` (`catalogo.detalhe`) virou o **Passo 2** do fluxo: informações do
  aplicativo + descrição formatada + "Escolha a plataforma" (botões por plataforma, com a plataforma
  sem links desabilitada) + atalho "Download direto" + Compatibilidade + Demonstração + Enviar problema
  (mantidos). Nova rota `GET /aplicativos/{aplicativo}/plataforma/{plataforma}`
  (`catalogo.stepper.metodo`, `CatalogoController::escolherMetodo`) é o **Passo 3**: lista os métodos
  ativos da plataforma ("Baixar — {método}", POST `catalogo.baixar` que registra antes do
  redirecionamento), com "Trocar plataforma" para voltar; plataforma não compatível retorna 404.
  Componente visual `<x-stepper>` (`resources/views/components/stepper.blade.php`) com indicador de
  passos (concluído ✓ / atual / pendente). CSS novo em `resources/css/app.css` (`.app-card-acoes`,
  `.app-btn`, `.app-btn-primario`, `.app-btn-secundario` — botões com alvo mínimo de 44px). JS de
  alternância de plataforma (`data-baixar-*`) removido do `resources/js/app.js` (sem uso na nova tela;
  sem JS o fluxo continua funcional por navegação entre telas). Testes: `DownloadTest` reescrito
  (plataformas no detalhe, métodos apenas no Passo 3, download direto com/sem links e app inativo,
  plataforma não compatível) e novo teste de stepper em `CatalogoTest`. Suíte completa:
  **196 testes, 614 asserções** (`php artisan test`) e `npm run build` sem erros. Nenhum erro novo
  registrado (apenas o servidor parado do dia, em `docs/ERROS.md`).

- **Fase 14 (concluída, 07/08/2026):** revisão final de segurança e qualidade executada. Correções
  aplicadas: `.htaccess` ampliado (`.git`, `node_modules`), throttle por IP no login/recuperação,
  URLs restritas a `http(s)` nas telas, sanitização de fórmula no CSV exportado e remoção de código
  morto (aprovação do usuário). Criado `docs/INSTALACAO.md`. Itens mantidos por requisito do FSD:
  mensagens de login diferenciadas ("Conta inativa."/"Acesso bloqueado temporariamente.") e senha
  padrão fixa do primeiro administrador (com troca obrigatória). Suíte completa:
  **189 testes, 596 asserções** (`php artisan test`) e `npm run build` sem erros. Detalhes em
  `docs/ERROS.md`.

- **Desvio de versão:** FSD define Laravel 11.x; a linha 11.x está bloqueada por avisos de segurança no
  Packagist (CVE-2026-48019 e outros). Aprovado o uso de **Laravel 12.x** (seguro). Detalhes em
  `docs/PLANO.md`.
- **Banco local:** `hub_apps` (MySQL/MariaDB do XAMPP), credenciais em `config/config.php`.
- **Fase 2 (concluída):** banco recriado do zero via `php artisan migrate:fresh --seed` (estratégia
  aprovada pelo usuário); migrations e models seguem a seção 11 do FSD; testes de persistência criados
  em `tests/Feature/PersistenciaTest.php` (6 testes passando).
- **Primeiro administrador:** criado pelo seed — e-mail `admin@hub.local`, senha padrão exibida na saída
  do comando de seed, com troca obrigatória no primeiro acesso. Para a Fase 3, o usuário de teste no seed
  usa `Admin@2026` e `deve_trocar_senha = true`.
- **Fase 3 (concluída):** 23 testes passando (`php artisan test`), incluindo `AutenticacaoTest` (17
  testes) e ajuste do `ExampleTest` boilerplate para refletir a proteção da raiz. Detalhes técnicos dos
  erros corrigidos em `docs/ERROS.md`.
- **Fase 4 (concluída):** auditoria básica automática via trait `Auditavel` (models com `created_by`/
  `updated_by`), `ConfiguracoesService` com fallback, `LogErroService` com contingência em arquivo e
  integração no `bootstrap/app.php` (exceções HTTP/validação não são registradas, por padrão do
  framework), `ExclusaoService` e views de erro 404/419/500. Suíte completa: **38 testes, 118 asserções**.
  O warning de `use Throwable` sem efeito no `bootstrap/app.php` foi corrigido e registrado em
  `docs/ERROS.md`.
- **Fase 5 (concluída):** CRUD administrativo de aplicativos, links e imagens. Foram criados
  `AplicativoController`, `LinkDownloadController` e `ImagemAplicativoController` (em
  `app/Http/Controllers/Admin/`), os Form Requests `AplicativoRequest`, `LinkDownloadRequest` e
  `ImagemAplicativoRequest`, o serviço `ImagemService` (upload/exibição em `storage/app/private`),
  o escopo `filtros` no model `Aplicativo` e os rótulos de método no `LinkDownload`. Views em
  `resources/views/admin/aplicativos/` (index, form, links, imagens) no tema Cinematic Noir e card de
  acesso no dashboard administrativo. Rotas: `admin.aplicativos.*`, `admin.links.*`, `admin.imagens.*`
  e `imagens.exibir` (autenticada). Factories de `Aplicativo`, `Categoria`, `Plataforma`, `LinkDownload`
  e `ImagemAplicativo`. Suíte completa: **60 testes, 188 asserções** (`php artisan test`). A extensão
   `gd` do PHP foi habilitada no XAMPP para testes de upload (`docs/ERROS.md`).
- **Fase 6 (concluída):** CRUD administrativo de usuários. Foram criados `UsuarioController` (em
  `app/Http/Controllers/Admin/`), os Form Requests `UsuarioRequest` e `RedefinirSenhaUsuarioRequest`,
  o escopo `filtros` no model `Usuario` e as views em `resources/views/admin/usuarios/` (index, form,
  redefinir-senha) no tema Cinematic Noir, com card de Usuários habilitado no dashboard. Rotas:
  `admin.usuarios.*`. No cadastro e na redefinição de senha, `deve_trocar_senha = 1` garante a troca
  obrigatória no próximo acesso. Medidas de segurança: o administrador não pode desativar, excluir nem
  rebaixar o próprio perfil. Também foram corrigidos 3 testes de contagem da Fase 5 que assumiam banco
  vazio (registro em `docs/ERROS.md`). Suíte completa: **78 testes, 239 asserções** (`php artisan test`).
- **Fase 7 (concluída):** catálogo público. `CatalogoController` (index/detalhe), rota `/` agora exibe o
  catálogo e nova rota `catalogo.detalhe`, `MarkdownService` (descrição em Markdown leve), componentes
  `cartao-aplicativo` e `carrossel`, views `catalogo/index` e `catalogo/detalhe` no tema Cinematic Noir.
  Apenas aplicativos ativos aparecem; inativo/inexistente no detalhe retorna 404. `HomeController` e
  `home.blade.php` ficaram sem uso (mantidos como histórico; podem ser removidos em revisão futura).
  Suíte completa: **90 testes, 276 asserções** (`php artisan test`). Nenhum erro novo foi registrado.
- **Fase 8 (concluída):** fluxo de download e histórico. `DownloadController::baixar` registra o download
  em `downloads` antes do `redirect()->away` para o link externo; rota `catalogo.baixar` (POST) dentro
  dos middlewares `auth` + `deve.trocar.senha`; `DownloadRequest` valida `plataforma_id`/`link_id`;
  regras de negócio no controller (app inativo → 404; link inativo, de outro aplicativo ou de plataforma
  divergente → "Link indisponível."); falha de registro → mensagem segura + `LogErroService` (sem
  redirecionamento). Escopo `ativo` adicionado ao model `LinkDownload`; a página de detalhes carrega
  apenas links ativos e exibe a seção "Baixar" (pílulas de plataforma + botões de método por plataforma,
  com JS de alternância e fallback funcional sem JavaScript). Nenhum erro novo foi registrado.
  Suíte completa: **103 testes, 314 asserções** (`php artisan test`).
- **Fase 9 (concluída):** relatos de problemas. Envio vinculado ao aplicativo ativo com status inicial
  "Aberto" (sempre `usuario_id` do autenticado), "Meus relatos" com isolamento por usuário, complemento
  da descrição pelo autor enquanto "Aberto" (com data), gestão administrativa com filtros (status,
  aplicativo, período) e resposta/status apenas por administrador, respeitando a sequência
  Aberto → Em análise → Resolvido sem retrocesso. Foram corrigidos 6 testes da Fase 8 (`DownloadTest`)
  que usavam `assertDatabaseCount('downloads', 0)` e falhavam por um registro residual de download de
  teste manual no banco de desenvolvimento (registro em `docs/ERROS.md`). Suíte completa:
  **129 testes, 385 asserções** (`php artisan test`).
- **Ajuste visual da home (07/08/2026):** a tela inicial do catálogo (seções "Mais baixados" e por
  categoria) exibe os cards em **fileira horizontal com rolagem lateral** (`.app-hub-scroll`, 160px por
  card); a busca continua em grade `.app-hub-grid`. Registro em `docs/ERROS.md`.
- **Cards e ícones no formato do portal de referência (07/08/2026):** a pedido do usuário, os cards de
  aplicativos do catálogo (home, seções e resultados de busca — componente
  `cartao-aplicativo.blade.php`) passaram a seguir o formato do portal de referência enviado: **card
  inteiro clicável** com fundo translúcido `rgba(255,255,255,0.06)`, borda `rgba(255,255,255,0.1)`,
  cantos de 12px (`rounded-xl`), padding 14px/10px e **hover elevado** (fundo 0.12, borda 0.25,
  `translateY(-3px)` e sombra `0 8px 25px rgba(0,0,0,0.3)`); **ícone fixo de 64x64** centralizado com
  cantos de 12px e `object-fit: cover` (classe `.app-card-icone`; fallback com a inicial do app); nome
  truncado, categorias (até 2, como badges) e versão abaixo. O tema **Cinematic Noir** foi mantido
  (fundo #141414, primária vermelha, fontes Archivo Narrow + Inter) — apenas o formato dos cards/ícones
  foi replicado do portal de referência. Classes novas em `resources/css/app.css` (`.app-card-link`,
  `.app-card-icone`); a classe `.app-card-imagem` (formato antigo de imagem preenchendo o card) foi
  removida por não ser mais usada em nenhuma view. Teste `CatalogoTest` ajustado
  (`test_card_do_catalogo_usa_formato_de_icone_padrao` — verifica as classes `app-card-link` e
  `app-card-icone` no lugar do antigo `aspect-ratio` dinâmico; `ImagemService::proporcao` permanece em
  uso na galeria do detalhe). Suíte completa: **168 testes, 537 asserções** (`php artisan test`) e
  `npm run build` sem erros.
- **Tela de imagens do admin no formato do portal de referência (07/08/2026):** a pedido do usuário, a
  tela `admin/aplicativos/{id}/imagens` passou a exibir as miniaturas (ícone, capa e galeria) no mesmo
  formato dos cards do catálogo: card com fundo translúcido e borda (classe `.app-card`, compartilhada
  com o catálogo no `app.css` — `.app-card, .app-card-link`), miniatura fixa de **64x64** com cantos de
  12px (`.app-card-icone`), "Ordem X" e botão "Remover" (alvo mínimo 44px) dentro do card, com hover
  elevado. O aspect-ratio dinâmico foi removido desta tela. Suíte completa:
  **168 testes, 537 asserções** (`php artisan test`) e `npm run build` sem erros.
- **Remoção de Capa e Galeria do sistema (07/08/2026):** a pedido do usuário (imagens não enquadravam
  nos cards), o sistema passou a trabalhar **apenas com o ÍCONE do aplicativo** — os tipos "Capa" e
  "Galeria" foram removidos completamente. Criada a migration
  `2026_08_07_000003_remove_capa_galeria_imagens` que aplica soft delete nos registros existentes dos
  dois tipos, remove os arquivos correspondentes do storage protegido e altera o ENUM da coluna `tipo`
  para `('icone')`. Removidos: constantes `TIPO_CAPA`/`TIPO_GALERIA` do model `ImagemAplicativo`; o
  campo `tipo` do `ImagemAplicativoRequest` (o upload é sempre ícone, controlado pelo controller); a
  seção "Galeria" da página de detalhes do catálogo; o fallback para capa no componente
  `cartao-aplicativo` (sem ícone, o card mostra a inicial do nome); os padrões 1024x576 de
  `ImagemService::DIMENSOES_PADRAO` e o método `ImagemService::proporcao` (sem uso após a remoção da
  galeria). A tela `admin/aplicativos/{id}/imagens` virou "Ícone — {aplicativo}" (formulário sem select
  de tipo, lista "Ícones enviados"). Testes ajustados (`AplicativoCrudTest`: removido teste de capa
  original, campo `tipo` dos payloads, textos da tela). Erro de ENUM da migration corrigido e registrado
  em `docs/ERROS.md`. Suíte completa: **167 testes, 533 asserções** (`php artisan test`) e
  `npm run build` sem erros.
- **Tela de detalhes centralizada (07/08/2026):** a pedido do usuário, a tela `catalogo/detalhe` passou
  a usar **largura limitada e centralizada** (`max-w-5xl` ≈ 1024px com `mx-auto`) em vez de esticar no
  container de 1920px; o cabeçalho (ícone + nome + versão/atualização) e as categorias ficaram
  centralizados horizontalmente; as seções de conteúdo mantiveram o layout em 2 colunas. Suíte completa:
  **167 testes, 533 asserções** (`php artisan test`) e `npm run build` sem erros.
- **Colunas da tela de detalhes invertidas (07/08/2026):** a pedido do usuário, na tela
  `catalogo/detalhe` as **informações do aplicativo** (Baixar, Compatibilidade, Demonstração e
  Encontrou um problema?) agora ficam **à esquerda** e a seção **"Sobre o aplicativo"** (descrição)
  fica **à direita**, ocupando o espaço maior. Suíte completa: **167 testes, 533 asserções**
  (`php artisan test`).
- **Verificação do Laravel (07/08/2026):** foi registrada no `AGENTS.md` a seção "Verificação
  obrigatória do Laravel" — antes de iniciar e ao finalizar qualquer trabalho, verificar o servidor na
  porta 8000 e iniciar com `php artisan serve` se necessário. No dia, o servidor estava parado
  (`ERR_CONNECTION_REFUSED`) e foi reiniciado; ocorrência anotada em `docs/ERROS.md`. Servidor ativo na
  porta 8000 (MySQL e Apache do XAMPP também ativos).
- **Reordenação de links de download (07/08/2026):** a tela `admin/aplicativos/{id}/links` agora
  permite **arrastar e soltar** as linhas da tabela para ajustar a ordem de exibição dos links. Foi
  criada a rota `POST admin.aplicativos.links.reordenar` e o método `reordenar` no
  `Admin\LinkDownloadController` (valida que todos os ids pertencem ao aplicativo e reescreve a coluna
  `ordem` de forma sequencial, com auditoria via trait). Na view `links.blade.php` a coluna "Ordem" foi
  substituída por uma alça de arraste (⠿) e um aviso de que a ordem é salva automaticamente; o JS de
  drag & drop (HTML5, sem dependências) ficou em `resources/js/app.js` e envia a nova ordem por
  `fetch` com token CSRF, com fallback (sem JS a tabela continua funcional). Na primeira versão o
  arraste usava o drag & drop HTML5 nativo em `<tr>`, que não funcionava em alguns navegadores (ex.:
  Firefox); o JS foi reescrito para **pointer events** com `setPointerCapture` (registro em
  `docs/ERROS.md`). Suíte completa:
  **134 testes, 397 asserções** (`php artisan test`).
- **Campos removidos do aplicativo (07/08/2026):** a pedido do usuário, foram removidos
  **completamente** (formulário, catálogo, validação, model e colunas do banco) os campos
  **"Observações"** (`observacoes`, Observação Desenvolvedor) e **"Tamanho do arquivo"**
  (`tamanho_arquivo`) da gestão de aplicativos. Criada a migration
  `2026_08_07_000001_remove_tamanho_observacoes_aplicativos` que dropa as colunas
  `tamanho_arquivo`/`observacoes` da tabela `aplicativos` (o `down` as recria); removidos também do
  `AplicativoRequest`, do `AplicativoController::dados`, do `fillable` do model `Aplicativo`, do
  `AplicativoFactory`, do formulário `admin/aplicativos/form.blade.php` e da página de detalhes do
  catálogo (`catalogo/detalhe.blade.php`). Suíte completa:
  **134 testes, 397 asserções** (`php artisan test`).
- **Campo "Desenvolvedor" removido (07/08/2026):** a pedido do usuário, o campo **"Desenvolvedor"**
  (`desenvolvedor`) também foi removido **completamente** da gestão de aplicativos. Criada a migration
  `2026_08_07_000002_remove_desenvolvedor_aplicativos` que dropa a coluna `desenvolvedor` da tabela
  `aplicativos` (`down` recria); removidos do `AplicativoRequest`, `AplicativoController::dados`,
  `fillable` do model `Aplicativo`, `AplicativoFactory`, formulário
  `admin/aplicativos/form.blade.php`, listagem `admin/aplicativos/index.blade.php` e detalhe do catálogo
  (`catalogo/detalhe.blade.php`). Testes ajustados (`AplicativoCrudTest`, `CatalogoTest`,
  `PersistenciaTest`, `RecursosEstruturaisTest`). Suíte completa:
  **134 testes, 396 asserções** (`php artisan test`).
- **Home do catálogo — todos os aplicativos (07/08/2026):** a pedido do usuário, as seções **por
  categoria** foram removidas da tela inicial. Agora a home exibe "Mais baixados" e a seção **"Todos os
  aplicativos"** com todos os aplicativos ativos em **cards pequenos enfileirados na horizontal**
  (`.app-hub-scroll`). O `CatalogoController` carrega `$todosAplicativos` (ativos, ordem alfabética) e
  a view `catalogo/index.blade.php` não itera mais sobre categorias. Teste `CatalogoTest` ajustado.
  Suíte completa: **134 testes, 396 asserções** (`php artisan test`).
- **Ícones centralizados (07/08/2026):** para o ícone preencher e centralizar de verdade, foi criada a
  classe `.app-card-imagem` em `resources/css/app.css` (`display:block; width:100%; height:100%;
  object-fit:cover; object-position:center;`), aplicada ao ícone/capa no componente
  `cartao-aplicativo.blade.php` e na prévia da tela de imagens do admin
  (`admin/aplicativos/imagens.blade.php`). O ícone da página de detalhes
  (`catalogo/detalhe.blade.php`) teve o **padding removido** (`p-1.5` → sem padding) e passou de
  `object-contain` para `object-cover object-center`. Garantido que o `<img>` é filho direto do
  container escuro (sem tags intermediárias) em todos os pontos (card, prévia do admin e galeria), com
  `width:100%; height:100%` — reforçado com as classes utilitárias `h-full w-full` diretamente em todas
  as `<img>` que usam `app-card-imagem` (necessário para `object-fit: cover` preencher o espaço).
  Suíte completa: **134 testes, 396 asserções** (`php artisan test`) e
  `npm run build` sem erros.
- **Imagens enquadradas no card (07/08/2026):** a pedido do usuário, todos os cards e ícones foram
  refeitos para que a imagem **preencha 100% do card sem cortes**, em qualquer dimensão enviada (não
  apenas 320x320). Causa raiz do problema: `height:100%` não resolve quando a altura do pai vem de
  `aspect-ratio` fixo — a imagem caía para a altura natural e só preenchia o card quando era quadrada.
  Solução definitiva: novo método `ImagemService::proporcao()` (lê `getimagesize` do arquivo no storage
  protegido, com cache por `lastModified`) que retorna a proporção real "largura/altura"; o container do
  card assume `style="aspect-ratio: {L}/{H}"` (com fallback `1/1`) e o `<img>` usa
  `absolute inset-0 h-full w-full object-cover object-center` — com o container na mesma proporção da
  imagem, o `object-cover` preenche tudo sem recortar nada. Aplicado no componente
  `cartao-aplicativo.blade.php`, na prévia de imagens do admin (`admin/aplicativos/imagens.blade.php`) e
  na galeria do detalhe (`catalogo/detalhe.blade.php`). Novo teste em `CatalogoTest` que gera uma imagem
  PNG 400x200 em runtime e verifica que o card renderiza `aspect-ratio: 400/200`. Suíte completa:
  **135 testes, 399 asserções** (`php artisan test`) e `npm run build` sem erros.
- **Fase 10 (concluída):** relatórios e dashboard. `RelatorioService` (mais baixados, por usuário,
  plataforma e método, total), escopo `filtros` no model `Download`, `DashboardController` com
  indicadores, `Admin\RelatorioController` com a tela de relatório (filtros, agregados e histórico
  paginado), card "Relatórios" habilitado no dashboard e `DownloadFactory`. Dois erros registrados em
  `docs/ERROS.md`: tipo de retorno de coleção no `downloadsPorMetodo` (map com stdClass converte para
  `Support\Collection`) e testes de filtro que usavam `assertDontSee` de nomes listados nos selects da
  tela (validados por chaves específicas a partir de então). Suíte completa: **150 testes,
  440 asserções** (`php artisan test`).
- **Fase 11 (concluída):** exportações CSV. `ExportacaoCsvService` (aplicativos, usuários e downloads)
  com separador `;` + BOM UTF-8 via `streamDownload`; métodos `exportar` em `AplicativoController`,
  `UsuarioController` e `RelatorioController` (admin); rotas `admin.aplicativos.exportar`,
  `admin.usuarios.exportar` e `admin.relatorios.exportar`; botões "Exportar CSV" nas três telas
  (preservando filtros). **Formato do CSV de aplicativos (definido nesta fase, usado na Fase 12):**
  `nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download`
  — sem `desenvolvedor`, `tamanho_arquivo` e `observacoes` (campos removidos do sistema); categorias e
  plataformas por nome separados por `;`; `links_download` no formato `plataforma;metodo;url` separados
  por `|`; `data_atualizacao` em `AAAA-MM-DD`; `status` `ativo`/`inativo`; método em `aftv_news`,
  `ntdown` ou `direto`. Usuários: `nome;email;perfil;status` (sem senha/hash). Downloads:
  `aplicativo;usuario;plataforma;metodo;realizado_em` (método com rótulo e data `d/m/Y H:i`, como na
  tela). Suíte completa: **157 testes, 472 asserções** (`php artisan test`). Nenhum erro novo
  registrado.
- **Protótipos HTML:** `dashboard_principal/`, `detalhes_do_app/`, `minha_lista/`, `sele_o_de_perfil/`
  mantidos intactos como histórico, fora do fluxo do sistema.
- **Central de Vídeos Tutoriais (01/10/2026):** módulo dedicado acessível pelo **Menu Principal**
  no menu lateral (desktop e mobile) para todos os usuários cadastrados e administradores.
  Usuários comuns visualizam todos os vídeos ativos no player centralizado no topo com aspect-ratio 16:9
  em tamanho compacto (`max-w-2xl mx-auto`) e podem alternar entre os tutoriais disponíveis.
  Administradores possuem controles extras (cadastro com links de múltiplas plataformas como YouTube,
  Google Drive, Vimeo, Loom, Dailymotion ou MP4, edição, alternância de status e exclusão).
  Suíte completa: **13 testes dedicados em `VideoTutorialTest`** e **239 testes no total**, todos passando com sucesso.
- **Backup/Git:** repositório privado `Portal-wowplay-Apps` (backup seguro do projeto Laravel). O
  repositório `wowplay-apps` já existente foi preservado (conteúdo distinto, não relacionado ao Laravel).

