# AGENTS.md — Contexto do projeto para a IA

**Sistema:** HUB de Aplicativos

## Idioma

- Responda sempre em **português do Brasil**.

## Documentação de referência (ler antes de qualquer trabalho)

- `docs/FSD.md` — especificação funcional e técnica consolidada (fonte da verdade)
- `docs/DESIGN.md` — design system "Cinematic Noir" (tema das telas)
- `docs/INSUMOS.md` — inventário de arquivos de apoio do projeto
- `docs/PLANO.md` — fases de construção do sistema
- `docs/STATUS.md` — estado atual do projeto e checklist por fase
- `docs/ERROS.md` — registro de erros e soluções

Use sempre caminhos relativos à raiz do projeto. Não transforme estes caminhos em links absolutos.
Não use links `file:///`. Não registre caminhos locais da máquina atual neste arquivo.

## Stack, arquitetura e restrições

Extraído de `docs/FSD.md` (com desvio de versão aprovado, ver "Decisões registradas" abaixo):

- **Linguagem:** PHP 8.2+
- **Framework:** Laravel (aprovado o uso da versão 12.x segura, em vez de 11.x bloqueado por avisos de
  segurança; ver `docs/PLANO.md`).
- **Banco de dados:** MySQL (`utf8mb4`); banco local `hub_apps`.
- **Interface:** views Blade + Tailwind CSS + JavaScript quando necessário.
- **Estilização:** Tailwind CSS com o tema "Cinematic Noir" de `docs/DESIGN.md` (modo escuro, primária
  vermelha, tipografia Archivo Narrow + Inter, carrosséis estilo streaming).
- **Markdown leve:** `league/commonmark` (descrição formatada dos aplicativos).
- **Padrão arquitetural:** MVC nativo do Laravel.
- **Gerenciador de dependências:** Composer (PHP) e npm (assets/fontes).

### Restrições técnicas (FSD)

- Não usar `.env` para credenciais: usar `config/config.php` (carregado internamente).
- Não incluir APIs/integrações externas, log de segurança dedicado, exportação em Excel/PDF nem
  armazenamento de APK na primeira versão.
- Estrutura do banco criada e atualizada exclusivamente por migrations controladas.
- Pastas internas não podem ser acessadas diretamente pelo navegador (entrada única via
  `public/index.php` + proteção adicional em `.htaccess` na raiz).
- Primeiro administrador criado na instalação (seed) com senha padrão fixa e troca obrigatória no
  primeiro acesso.
- A primeira versão atende uma única organização (não é multiempresa).
- Auditoria básica (`created_by`/`updated_by`) e soft delete nos registros principais.

## Ambientes

- **Desenvolvimento local:** XAMPP (PHP e MySQL locais); execução com `php artisan serve` a partir do
  repositório; banco local `hub_apps` criado por migrations via linha de comando.
- **Testes/homologação:** não há ambiente obrigatório nesta primeira versão; validação local antes da
  publicação.
- **Produção:** hospedagem com suporte a PHP e MySQL (ex.: Hostnet). O processo de deploy é tratado em
  etapa própria, fora do FSD.

## Estrutura de pastas

Base padrão do Laravel, adaptada à referência `[Diretório do Projeto - Repositório]`:

```
app/
├── Http/
│   ├── Controllers/        # controllers (MVC)
│   │   ├── Auth/           # autenticação (login, recuperação de senha)
│   │   └── Admin/          # funcionalidades administrativas
│   ├── Middleware/         # middlewares de autenticação/permissão
│   └── Requests/           # validação de formulários
├── Models/                 # models Eloquent
├── Services/               # regras de negócio auxiliares
├── Providers/
bootstrap/
config/
├── config.php              # configuração em código (credenciais e parâmetros técnicos)
└── config.exemplo.dist     # modelo sem valores reais (não carregado pelo Laravel)
database/
├── migrations/             # migrations da estrutura do banco
├── seeders/                # dados iniciais obrigatórios
└── factories/
public/
├── index.php               # arquivo de entrada da aplicação
└── img/                    # assets públicos (logo padrão)
resources/
├── views/                  # views Blade (MVC)
│   ├── layouts/
│   ├── components/
│   ├── auth/
│   ├── catalogo/
│   └── admin/
├── css/
└── js/
routes/
└── web.php                 # rotas da aplicação
storage/                    # logs, cache, uploads protegidos
tests/
vendor/                     # dependências (Composer)
.htaccess                   # proteção adicional (servidor Apache)
docs/                       # documentação e apoio do projeto
```

As pastas `dashboard_principal/`, `detalhes_do_app/`, `minha_lista/` e `sele_o_de_perfil/` na raiz são
protótipos HTML antigos, mantidos apenas como histórico — não fazem parte do fluxo do sistema.

## Comandos principais

- **Instalar dependências PHP:** `composer install`
- **Instalar dependências npm:** `npm install`
- **Rodar em desenvolvimento:** `php artisan serve` (com o MySQL do XAMPP iniciado)
- **Rodar assets em dev (watch):** `npm run dev`
- **Compilar assets para produção:** `npm run build`
- **Criar/atualizar o banco (migrations):** `php artisan migrate`
- **Aplicar dados iniciais (seeders):** `php artisan db:seed` (ou `php artisan migrate --seed`)
- **Validar rotas:** `php artisan route:list`
- **Limpar caches:** `php artisan optimize:clear`
- **Testes:** `php artisan test` (quando houver testes)

O PATH da sessão de terminal deve incluir o diretório do binário PHP (ex.: o diretório `php` do XAMPP,
que contém `php.exe`) e o diretório do Composer para usar `php` e `composer` diretamente.

## Regras de segurança

Adaptadas à stack Laravel + MySQL conforme `docs/FSD.md`:

- **Injeção em banco:** usar sempre o Eloquent ORM/Query Builder com parâmetros; nunca concatenar
  entradas do usuário em SQL.
- **XSS:** escapar saídas nas views Blade (`{{ }}`); usar `{!! !!}` somente em conteúdo confiável
  (ex.: Markdown renderizado com `league/commonmark`); nunca renderizar HTML de entrada não tratada.
- **CSRF:** usar `@csrf` em todos os formulários POST; manter proteção nativa do Laravel.
- **Senhas:** hash com `Hash`/`bcrypt`; nunca armazenar senha em texto puro; nunca exportar hash.
- **Autenticação/sessão:** rotas protegidas por middleware; sessão com tempo definido pela configuração
  global `tempo_sessao`; bloqueio temporário de 15 minutos após limite de tentativas.
- **Controle de acesso:** validar perfil no backend (controllers/middleware), não apenas esconder
  elementos na interface; apenas administradores acessam rotas administrativas.
- **Isolamento de dados:** não multiempresa nesta versão; usuários visualizam apenas seus próprios
  relatos; administradores gerenciam tudo.
- **Arquivos sensíveis:** credenciais em `config/config.php` (não versionado); arquivos de upload em
  `storage/` (fora da pasta pública), servidos por controller; validação de extensão, tipo real e
  tamanho (~5 MB; JPG/PNG/WebP).
- **Variáveis de ambiente:** `.env` apenas com valores não sensíveis (APP_KEY, APP_DEBUG, APP_URL).
- **Mensagens de erro:** genéricas e seguras para o usuário; detalhe técnico somente nos logs.
- **Logs:** detalhes técnicos em `storage/logs/` e/ou tabela `logs_erros`; consulta restrita ao
  administrador.
- **Validação de entradas:** usar Form Requests/validação do Laravel em todos os formulários.
- **Proteção de pastas:** acesso público concentrado em `public/index.php`; `.htaccess` na raiz bloqueia
  pastas internas; não criar rotas públicas para migrations, config ou storage.
- **Uploads:** apenas administradores enviam; validar extensão e tipo real do arquivo.

## Protocolo dos arquivos vivos

Antes de iniciar qualquer trabalho:
1. Ler `docs/FSD.md`.
2. Ler `docs/DESIGN.md`.
3. Ler `docs/INSUMOS.md`.
4. Ler `docs/PLANO.md`.
5. Ler `docs/STATUS.md`.
6. Ler `docs/ERROS.md`.

## Verificação obrigatória do Laravel

Sempre antes de iniciar e ao finalizar qualquer trabalho, verificar se o servidor Laravel está rodando:

- Verificar se há processo escutando na porta do desenvolvimento (`php artisan serve` usa a porta 8000):
  `Get-NetTCPConnection -State Listen -LocalPort 8000`.
- Se o servidor não estiver rodando (erro típico no navegador: `ERR_CONNECTION_REFUSED`), iniciar com
  `php artisan serve` a partir da raiz do projeto (com o MySQL do XAMPP iniciado).
- Verificar também que o MySQL (`mysqld`) e, se usado, o Apache do XAMPP estão ativos.
- Anotar no `docs/ERROS.md` qualquer ocorrência de servidor/banco parado (sintoma, causa e solução) e
  registrar o estado no `docs/STATUS.md`, se aplicável.

Use sempre caminhos relativos à raiz do projeto.
Não transformar estes caminhos em links absolutos.
Não usar links `file:///`.
Não registrar caminhos locais da máquina atual dentro do `AGENTS.md`.

Ao terminar qualquer trabalho:
1. Atualizar `docs/STATUS.md`.
2. Registrar erros e soluções em `docs/ERROS.md`, se houver.
3. Informar ao usuário o que foi feito.
4. Informar como testar ou validar a entrega.

## Boas práticas

- Código claro, funções pequenas e nomes descritivos.
- Comentários úteis em português do Brasil quando ajudarem a entender a intenção.
- Sem duplicação desnecessária de código.
- Sem funcionalidades fora do escopo definido no `docs/FSD.md`.
- Manter a separação MVC: regras de negócio em models/services, não em views; controllers delegam
  consultas aos models; views não acessam o banco.

## Interface

Seguir `docs/DESIGN.md` nas telas, componentes, cores, espaçamentos e referências visuais:
tema escuro "Cinematic Noir" (fundo `#141414`), primária vermelha (ex.: `#e50914`/`#ffb4aa`),
tipografia Archivo Narrow (títulos) + Inter (texto), carrosséis estilo streaming, cartões com hover e
estados (vazio, erro, sucesso, carregando, sem permissão) com mensagens adequadas. Exemplos fora de
escopo no DESIGN (favoritos, reprodução de mídia) são apenas ilustrativos e não devem ser implementados.

**Botões — efeito "shine/sweep" obrigatório:** todos os botões do sistema devem aplicar o efeito de
"brilho" que atravessa o botão da esquerda para a direita no `:hover` (pseudo-elemento `::before`/
`::after` com gradiente linear semi-transparente inclinado a ~45° animado via `transform: translateX`).
O efeito dispara **apenas no `:hover`** (sem repetição contínua automática). Respeitar `overflow:
hidden`, alvo de toque mínimo de 44x44px, contraste do texto e `prefers-reduced-motion: reduce`.
Especificação completa em `docs/DESIGN.md` (seção "Components > Buttons").

## Decisões registradas

- **Desvio de versão (aprovado pelo usuário):** FSD define Laravel 11.x, mas a linha 11.x está bloqueada
  por avisos de segurança no Packagist (ex.: CVE-2026-48019). Foi aprovado usar Laravel 12.x (seguro),
  mantendo a stack PHP 8.2+/MySQL/Blade/Tailwind/Eloquent. Registro em `docs/PLANO.md`.
- **Banco local:** `hub_apps` (credenciais em `config/config.php`).
- **Logo:** `docs/logo.png` copiado para `public/img/logo.png`.
