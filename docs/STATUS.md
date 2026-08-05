# Status do Projeto — HUB de Aplicativos

**Última atualização:** 05/08/2026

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

- **Infraestrutura da Fase 1 concluída:** projeto Laravel 12.x criado na raiz, Tailwind CSS + Vite com
  tema Cinematic Noir, `league/commonmark` instalado, `config/config.php` em código (sem `.env` sensível),
  `.htaccess` de proteção na raiz, estrutura MVC base criada, banco local `hub_apps` criado no MySQL e
  migrations padrão do framework aplicadas.
- **Aguarda início:** Fase 2 (banco de dados e persistência) — ainda não há migrations de negócio nem
  seeders de dados obrigatórios.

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

- [ ] Migrations das tabelas de negócio (aplicativos, categorias, plataformas, links, imagens, downloads, relatos, configuracoes, logs_erros)
- [ ] Adaptação da tabela `usuarios` (perfil, status, troca de senha, tentativas, bloqueio)
- [ ] Auditoria (`created_by`/`updated_by`) e soft delete (`deleted_at`)
- [ ] Índices e chaves estrangeiras
- [ ] Seeders (primeiro administrador, categorias fixas, plataformas fixas)
- [ ] Models Eloquent e relacionamentos
- [ ] Execução de `php artisan migrate` e `php artisan db:seed`

**Status: pendente** ⏳ (próxima fase)

### Fase 3 — Autenticação e controle de acesso

**Status: pendente** ⏳

### Fase 4 — Recursos estruturais

**Status: pendente** ⏳

### Fase 5 — CRUD de aplicativos, links e imagens

**Status: pendente** ⏳

### Fase 6 — CRUD de usuários

**Status: pendente** ⏳

### Fase 7 — Catálogo público

**Status: pendente** ⏳

### Fase 8 — Fluxo de download e histórico

**Status: pendente** ⏳

### Fase 9 — Relatos de problemas

**Status: pendente** ⏳

### Fase 10 — Relatórios e dashboard

**Status: pendente** ⏳

### Fase 11 — Exportações CSV

**Status: pendente** ⏳

### Fase 12 — Importação em massa CSV

**Status: pendente** ⏳

### Fase 13 — Configurações globais e logs (telas admin)

**Status: pendente** ⏳

### Fase 14 — Revisão final

**Status: pendente** ⏳

---

## Fase atual

**Fase 2 — Banco de dados e persistência**

## Próximo passo recomendado

- Abrir um novo chat/contexto e solicitar a construção da **Fase 2** usando `docs/PLANO.md`, `docs/FSD.md`
  e `docs/DESIGN.md`: criar as migrations de todas as tabelas de negócio, os seeders obrigatórios
  (primeiro administrador com senha padrão e troca obrigatória, categorias e plataformas fixas) e os
  models Eloquent com relacionamentos; executar `php artisan migrate` e `php artisan db:seed`.

## Decisões e observações

- **Desvio de versão:** FSD define Laravel 11.x; a linha 11.x está bloqueada por avisos de segurança no
  Packagist (CVE-2026-48019 e outros). Aprovado o uso de **Laravel 12.x** (seguro). Detalhes em
  `docs/PLANO.md`.
- **Banco local:** `hub_apps` (MySQL/MariaDB do XAMPP), credenciais em `config/config.php`.
- **Protótipos HTML:** `dashboard_principal/`, `detalhes_do_app/`, `minha_lista/`, `sele_o_de_perfil/`
  mantidos intactos como histórico, fora do fluxo do sistema.
- **Backup/Git:** repositório privado `Portal-wowplay-Apps` (backup seguro do projeto Laravel). O
  repositório `wowplay-apps` já existente foi preservado (conteúdo distinto, não relacionado ao Laravel).
