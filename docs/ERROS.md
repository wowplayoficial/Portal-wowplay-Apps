# Registro de Erros e Soluções — HUB de Aplicativos

**Sistema:** HUB de Aplicativos

## Como usar

Sempre que um erro for encontrado e resolvido, registre um novo bloco no topo deste arquivo seguindo o
modelo abaixo. Inclua apenas fatos observados, causa raiz identificada e a solução aplicada. Isso evita
repetir erros conhecidos e ajuda a manter o histórico técnico do projeto.

Modelo de registro:

```text
## <data> - <título curto do erro>

- Sintoma:
- Causa:
- Solução aplicada:
- Como evitar no futuro:
```

## 12/10/2026 - Normalização de formato de datetime na restauração de backup MySQL

- Sintoma: durante a restauração de backup com datas em padrão ISO 8601 (com 'T' e 'Z', ex.: `2026-10-12T19:41:30Z`), ocorria erro `SQLSTATE[22007]: Invalid datetime format: 1292 Incorrect datetime value for column created_at`.
- Causa: o MySQL requer que campos de data/hora sigam o formato padrão `Y-m-d H:i:s`, rejeitando literais ISO 8601 em inserts diretos.
- Solução aplicada: implementada normalização automática no `BackupService::aplicarDadosNoBanco()` que converte qualquer representação de data/hora (`created_at`, `updated_at`, `deleted_at`, `realizado_em`, etc.) para o formato estrito `Y-m-d H:i:s` aceito pelo MySQL.
- Como evitar no futuro: sempre sanitizar e converter campos de data para `date('Y-m-d H:i:s', strtotime($valor))` antes de inserts em lote no MySQL.

---

## 12/10/2026 - Servidor de desenvolvimento Laravel parado na inicialização

- Sintoma: verificação inicial da porta 8000 via `Get-NetTCPConnection` retornou código 1 (sem processo escutando).
- Causa: o comando `php artisan serve` não estava ativo na inicialização da sessão.
- Solução aplicada: executado `php artisan serve --port=8000` em background; porta 8000 verificada e respondendo status 200 via requisição HTTP local.
- Como evitar no futuro: manter a verificação obrigatória de porta e iniciar o processo automaticamente antes de executar qualquer rotina de teste visual ou navegação.

---

## 08/10/2026 - Perda acidental de dados locais por `RefreshDatabase` em teste automatizado e recuperação integral via backup

- Sintoma: aplicativos, links de download e usuários personalizados desapareceram do banco de desenvolvimento local (`hub_apps`).
- Causa: testes de Feature (`UtilidadeCrudTest` e `UtilidadeTest`) incluíam a trait `RefreshDatabase` do Laravel. Como a configuração de testes do projeto roda contra a conexão de banco de desenvolvimento MySQL local, o comando `php artisan test` executou internamente `migrate:fresh`, limpando as tabelas locais.
- Solução aplicada: 
  1. A trait `RefreshDatabase` foi removida de todos os testes de Feature e substituída por `DatabaseTransactions` para impedir limpezas ou truncates no banco de dados.
  2. Localizado o backup integral do sistema do usuário em `C:\Users\CASA\Downloads\configuracoes-hub-apps-2026-08-14-233000.json`.
  3. Executada restauração integral com sucesso de todos os 8 aplicativos, 45 links de download, 8 imagens/ícones físicos em storage, 2 usuários originais, 38 registros de histórico e 3 vídeos tutoriais.
- Como evitar no futuro: JAMAIS usar `RefreshDatabase` em suítes de teste que apontem para o banco de desenvolvimento local; utilizar exclusivamente `DatabaseTransactions` ou banco em memória SQLite isolado.

---

## 09/08/2026 - Testes dependiam do estado do banco real (nomes personalizados)

- Sintoma: ao rodar `php artisan test`, 3 testes pré-existentes falhavam: `DownloadTest::test_passo_metodo_exibe_apenas_metodos_ativos_da_plataforma` e `RelatorioTest::test_agregados_por_usuario_plataforma_e_metodo_exibem_totais` esperavam o texto `AFTV News Downloader`; `RecursosEstruturaisTest::test_configuracoes_service_usa_fallback_para_chave_ausente` esperava `HUB de Aplicativos`.
- Causa: os testes assumiam os valores padrão do seed, mas o banco real foi personalizado pelo usuário: o método `aftv_news` foi renomeado para `Downloader` e o nome do sistema alterado para `Wow Apps`. Os testes rodam contra o banco real (`hub_apps`, com `DatabaseTransactions`), portanto o estado dos dados interferia nas asserções. No caso do fallback de configurações, o serviço `ConfiguracoesService` é registrado como `singleton` no `AppServiceProvider` e mantém cache em memória entre testes da mesma execução.
- Solução aplicada: `DownloadTest` e `RelatorioTest` passaram a usar `LinkDownload::rotulosMetodos()[METODO_AFTV_NEWS]` (rótulo dinâmico vindo do banco) em vez do texto fixo; `RecursosEstruturaisTest` agora remove a chave `nome_sistema` antes, reseta o singleton via `$this->app->forgetInstance(ConfiguracoesService::class)` e compara com `config('config.configuracoes_padrao.nome_sistema')` (fallback real). Também foi tornada robusta a asserção em `MetodoDownloadCrudTest::test_rotulos_de_metodos_incluem_personalizados` com `updateOrCreate` do método padrão dentro do teste.
- Como evitar no futuro: asserções de textos exibidos que vêm do banco devem usar os valores dinâmicos (rótulos via `rotulosMetodos()`, fallbacks via `config()`), nunca strings fixas do seed; ao testar singleton com cache, resetar a instância do container antes do cenário.

---

## 08/08/2026 - Ícones fora de uso mantidos no banco (soft delete) e redimensionamento com falha silenciosa

- Sintoma: o usuário relatou que o ícone aparecia no tamanho original em todas as telas, precisando
  criar a imagem já em 320x320; também pediu que ícones que deixam de ser usados não permanecessem
  armazenados.
- Causa: (1) o `destroy` de imagens usava soft delete (`ExclusaoService::excluir`), mantendo registros
  e arquivos de ícones antigos; cada upload criava um novo registro sem remover os anteriores; (2)
  `ImagemService::redimensionar` verificava `$origem === null`, mas `criarImagem()` declara retorno
  `\GdImage|false` — quando o GD falhava ao decodificar, o `false` não era capturado e o redimensionamento
  não acontecia (fallback gravava o arquivo original).
- Solução aplicada: hard delete para ícones fora de uso — `ImagemService::excluir()` (apaga arquivo +
  `forceDelete`) usado no `destroy`; `ImagemService::removerIconesAnteriores()` remove os ícones
  anteriores ao enviar um novo (cada app mantém apenas o ícone em uso); correção do `redimensionar`
  para capturar `false`. Dados órfãos e duplicados existentes removidos com hard delete.
- Como evitar no futuro: para remoção de imagens/ícones, usar hard delete quando o arquivo acompanha o
  registro (ícones fora de uso não são histórico); ao validar retorno de funções GD, tratar `false`
  (retorno real), não `null`.

---

## 08/08/2026 - Helper `flash()` inexistente no controller de plataformas

- Sintoma: ao enviar ou remover o ícone de uma plataforma, erro 500 —
  `Call to undefined function App\Http\Controllers\Admin\flash()`.
- Causa: o novo `Admin\PlataformaController` usava `flash()->success(...)`,
  mas o projeto **não possui** o pacote/helper global `flash()`; o padrão
  utilizado pelos controllers é `redirect()->back()->with('sucesso', ...)`.
- Solução aplicada: `enviarIcone` e `removerIcone` passaram a retornar
  `redirect()->back()->with('sucesso', '...')`, alinhando ao
  `Admin\ConfiguracaoController`.
- Como evitar no futuro: antes de usar um helper, conferir se ele existe no
  projeto (grep por `function flash` / `composer.json`) e seguir o padrão de
  mensagens dos controllers existentes.

---

## 08/08/2026 - Servidor Laravel parado novamente (ERR_CONNECTION_REFUSED)

- Sintoma: ao acessar `http://127.0.0.1:8000` no navegador, erro
  `ERR_CONNECTION_REFUSED` — "A conexão com 127.0.0.1 foi recusada."
- Causa: o processo `php artisan serve` não estava em execução (nenhum processo
  escutando na porta 8000); o MySQL (`mysqld`) estava ativo.
- Solução aplicada: servidor iniciado em segundo plano com
  `Start-Process php artisan serve` a partir da raiz do projeto; porta 8000
  voltou a responder (HTTP 200 em `/login`).
- Como evitar no futuro: antes de iniciar e ao finalizar qualquer trabalho,
  verificar a porta 8000 (`Get-NetTCPConnection -State Listen -LocalPort 8000`);
  se não houver processo, iniciar com `php artisan serve` e registrar aqui.
  Regra já documentada no `AGENTS.md` (seção "Verificação obrigatória do
  Laravel").

---

## 07/08/2026 - Revisão final (Fase 14): achados de segurança corrigidos

Durante a revisão final de segurança e qualidade (Fase 14), foram identificados e
corrigidos os itens abaixo. Nenhum erro foi reportado por usuário; todos foram
encontrados por auditoria de código.

### 1. Pastas `.git/` e `node_modules/` não bloqueadas no `.htaccess` da raiz

- Sintoma: o `.htaccess` da raiz bloqueava as pastas internas (`app`, `config`,
  `database`, `storage`, `vendor` etc.) e o `.env`, mas não cobria `.git/`,
  `node_modules/`, `.gitignore` e `.gitattributes` — se o projeto fosse publicado
  em pasta servida pelo Apache com esses diretórios presentes, o histórico do
  repositório e as dependências ficariam acessíveis por URL.
- Causa: a lista de regras `RewriteRule ... - [F,L]` estava incompleta.
- Solução aplicada: adicionadas as regras `^\.git(/|$)`, `^\.gitignore$`,
  `^\.gitattributes$` e `^node_modules(/|$)` ao `.htaccess` da raiz. Validado via
  Apache local (`http://localhost/Hub%20Apps/...`): `app/`, `config/`, `docs/`,
  `.env` e `.git/` retornam 403.
- Como evitar no futuro: ao ampliar a estrutura do projeto, conferir o `.htaccess`
  para manter o bloqueio de todas as pastas/arquivos internos; não publicar
  `.git/` e `node_modules/` no servidor.

### 2. Ausência de limite de tentativas por IP no login

- Sintoma: o bloqueio por tentativas existia apenas por usuário
  (`tentativas_login`/`bloqueado_ate`), sem rastreio por IP — permitia força bruta
  distribuída entre vários e-mails e o "sequestro" do bloqueio de uma conta
  conhecida, sem limitação por origem.
- Causa: as rotas `POST /login` e `POST /esqueci-a-senha` não tinham middleware
  `throttle`.
- Solução aplicada: adicionado `middleware('throttle:30,1')` (30 tentativas por
  minuto por IP) nas rotas `login.entrar` e `senha.esqueci.enviar`. O bloqueio por
  usuário (configurável) e o bloqueio por IP agora funcionam em conjunto. O valor
  30 foi escolhido para não interferir nos testes de autenticação (que exercem o
  fluxo de bloqueio de 5 tentativas do mesmo IP de teste).
- Como evitar no futuro: proteger rotas de autenticação pública com `throttle`;
  ao alterar o limite, conferir os testes de Feature que exercitam essas rotas.

### 3. URLs de demonstração e de links aceitavam esquemas perigosos

- Sintoma: `AplicativoRequest` (links YouTube/Google Drive) e `LinkDownloadRequest`
  (URL do link) usavam apenas a regra `url`, que aceita esquemas como `javascript:`
  e `data:`; o CSV de importação já restringia a `http(s)`, criando critério
  divergente.
- Causa: validação incompleta de esquema nos Form Requests das telas.
- Solução aplicada: adicionada a regra `regex:/^https?:\/\//i` aos campos
  `link_youtube`, `link_google_drive` e `url`, com mensagens `URL inválida.` em
  pt_BR — alinhando as telas ao critério da importação.
- Como evitar no futuro: manter o mesmo critério de URL (somente `http/https`) nas
  telas e na importação; revisar campos `url` com testes de esquema inválido.

### 4. Injeção de fórmula em células do CSV exportado

- Sintoma: células do CSV exportado iniciadas por `=`, `+`, `-` ou `@` seriam
  interpretadas como fórmula ao abrir o arquivo no Excel (OWASP CSV Injection).
- Causa: `ExportacaoCsvService::escreverLinha` gravava as células sem neutralizar
  prefixos de fórmula.
- Solução aplicada: células com prefixo de fórmula passam a receber um apóstrofo
  inicial (`'`) via `sanitizarCelula`, aplicado a todas as linhas (cabeçalho e
  dados) das três exportações (aplicativos, usuários e downloads).
- Como evitar no futuro: sempre sanitizar prefixos de fórmula em exportações CSV
  consumidas por planilhas.

### 5. Código morto removido (aprovação do usuário)

- Sintoma: `HomeController`, `resources/views/home.blade.php` e
  `resources/views/welcome.blade.php` não eram referenciados por nenhuma rota
  (a rota `/` aponta para `CatalogoController@index` desde a Fase 7).
- Causa: sobras do boilerplate do framework e da rota inicial anterior.
- Solução aplicada: os 3 arquivos foram removidos com aprovação do usuário
  (decisão registrada em `docs/STATUS.md`).
- Como evitar no futuro: ao substituir rotas/telas, remover os arquivos órfãos na
  mesma fase ou registrá-los como pendência de limpeza.

### Itens avaliados e mantidos (decisões da revisão)

- **Mensagens de login diferenciadas** ("Conta inativa." / "Acesso bloqueado
  temporariamente."): o FSD (seção 14) define essas mensagens explicitamente;
  mantidas, com a enumeração mitigada pelo throttle por IP.
- **Senha padrão fixa do primeiro administrador**: requisito do FSD (seção 11),
  exibida no seed e com troca obrigatória no primeiro acesso; mantida.
- **`APP_DEBUG=true` no desenvolvimento local**: mantido; documentado no
  `docs/INSTALACAO.md` que produção deve usar `APP_DEBUG=false` e
  `SESSION_SECURE_COOKIE=true` com HTTPS.

---



- Sintoma: ao enviar a nova logo na tela de configurações, a validação falhava com "O nome do sistema é
  obrigatório", "Informe o tempo de sessão" e "Informe o limite de tentativas de login", mesmo enviando
  apenas o arquivo de imagem.
- Causa: o Form Request `ConfiguracoesRequest` aplicava as mesmas regras (com campos obrigatórios) para
  o formulário de salvar configurações e para o envio da logo, pois ambos usavam o mesmo request.
- Solução aplicada: as regras ficaram condicionais — quando o request possui o arquivo `logo`
  (`hasFile('logo')`), valida apenas a imagem; caso contrário, valida os demais campos.
- Como evitar no futuro: ao reutilizar um Form Request para formulários diferentes, tornar as regras
  condicionais por contexto (ex.: presença de campo) ou criar requests separados por fluxo.

---

## 07/08/2026 - Teste de estado vazio de logs falhava por dados residuais no banco de desenvolvimento

- Sintoma: o teste de estado vazio dos logs de erros falhava com `assertSee` de "Nenhum log encontrado",
  pois a tela listava registros antigos reais de `logs_erros` do banco local.
- Causa: testes de Feature rodam contra o banco de desenvolvimento (com dados de uso real), e o teste
  assumia incorretamente que a tabela `logs_erros` estaria vazia.
- Solução aplicada: o estado vazio passou a ser validado filtrando por um período sem registros
  (ex.: 2000-01-01 a 2000-01-02), garantindo resultado vazio independente dos dados residuais.
- Como evitar no futuro: não assumir tabela vazia em testes de Feature; para validar estados vazios, usar
  filtros que garantam resultado vazio ou limpar apenas os dados criados pelo próprio teste.

---

## 07/08/2026 - Migration de remoção de capa/galeria falhava com "Data truncated for column 'tipo'"

- Sintoma: ao rodar `php artisan migrate` para aplicar a migration
  `2026_08_07_000003_remove_capa_galeria_imagens` (que altera o ENUM de `tipo` para apenas `icone`),
  ocorria `SQLSTATE[01000]: Warning: 1265 Data truncated for column 'tipo' at row 2`.
- Causa: o `ALTER TABLE ... MODIFY tipo ENUM('icone')` falha quando existem registros com os valores
  antigos (`capa`/`galeria`) na coluna, mesmo que esses registros já tenham recebido soft delete
  (`deleted_at` preenchido) — o valor da coluna continua sendo `capa`/`galeria`.
- Solução aplicada: a migration passou a definir também `tipo = 'icone'` no mesmo `UPDATE` que aplica o
  soft delete aos registros antigos, antes do `ALTER TABLE`. Os registros antigos ficam ocultos
  (`deleted_at` preenchido) e com um valor válido do novo ENUM.
- Como evitar no futuro: ao reduzir valores de uma coluna ENUM em MySQL, garantir que **todos** os
  registros com valores removidos sejam primeiro atualizados para um valor remanescente (ou excluídos);
  apenas marcar soft delete não basta, pois o ALTER valida o valor real da coluna, não o `deleted_at`.

---

## 07/08/2026 - Linhas de CSV em testes de importação com contagem errada de colunas

- Sintoma: ao rodar os testes da Fase 12 (importação CSV), o teste de link com método inválido falhava —
  o relatório de erros vinha com "Número de colunas inválido." em vez do motivo esperado.
- Causa: nos CSVs montados manualmente nos testes, a contagem de colunas estava errada. Em uma linha
  com `N` caracteres `;` contíguos entre dois campos, o `fgetcsv` produz `N-1` campos vazios entre eles
  (ex.: `2026-08-01;;;;Categoria` = 3 campos vazios entre a data e a categoria). O CSV do teste usava
  `;;;` (2 vazios), deslocando o campo `categorias` para `link_google_drive` e resultando em 9 colunas
  em vez de 10.
- Solução aplicada: ajustada a linha do teste para usar `;;;;` (3 campos vazios: status, link do YouTube
  e link do Google Drive) antes de `categorias`, corrigindo a contagem para 10 colunas. O teste passou a
  verificar o erro esperado. Como conferência, foi usado um script de depuração isolado (lendo o CSV com
  `fgetcsv` e rodando o serviço diretamente) antes de rodar a suíte.
- Como evitar no futuro: ao montar linhas de CSV manualmente em testes, contar os campos separados por
  `;` (campos = separadores + 1) e conferir a saída de `fgetcsv` (com `php -r` ou script de depuração)
  antes de rodar a suíte; campos compostos (categorias, plataformas, links) devem estar entre aspas
  duplas quando contiverem `;`, como faz o `fputcsv`.

---

## 07/08/2026 - RelatorioService::downloadsPorMetodo retornava tipo de coleção incompatível

- Sintoma: ao rodar os testes da Fase 10 (relatórios), as páginas de relatório falhavam com erro 500 e
  `TypeError: RelatorioService::downloadsPorMetodo(): Return value must be of type
  Illuminate\Database\Eloquent\Collection, Illuminate\Support\Collection returned`.
- Causa: o método declarava retorno `Illuminate\Database\Eloquent\Collection`, mas o
  `->map()` do Eloquent Collection **converte a coleção para a base**
  (`Illuminate\Support\Collection`, via `toBase()`) quando os itens mapeados não são Models
  (no caso, objetos `stdClass` com método/rótulo/total). Como a classe importada no serviço era a
  Eloquent, o tipo de retorno real (Support) violava a assinatura.
- Solução aplicada: o serviço passou a importar e declarar `Illuminate\Support\Collection` em todos os
  métodos agregados (os demais retornam Eloquent Collection, que é subclasse de Support Collection e
  continua compatível). Removido também o `sortByDesc('total')->values()` desnecessário, pois a query
  já ordena por `orderByDesc('total')` no SQL.
- Como evitar no futuro: ao usar `map()` sobre coleções Eloquent com transformação para `stdClass`
  (itens não-Model), declarar o tipo de retorno como `Illuminate\Support\Collection`; conferir o tipo
  real com `tinker` quando houver erro de tipo de coleção.

---

## 07/08/2026 - Testes de filtro do relatório falhavam porque os selects listam todas as entidades

- Sintoma: os testes HTTP de filtro do relatório (período, plataforma, método, usuário e aplicativo)
  falhavam no `assertDontSee($nomeDoApp)` — o nome do aplicativo excluído do filtro continuava presente
  na página.
- Causa: a tela de relatório exibe `<select>` de filtros que listam **todos** os aplicativos, usuários e
  plataformas (inclusive sem downloads no período). Como o `assertDontSee`/`assertSee` operam sobre o
  HTML inteiro da página, qualquer nome de entidade cadastrada no teste aparecia no select, invalidando
  a asserção de ausência.
- Solução aplicada: os 5 testes de filtro foram reescritos para validar o escopo `filtros` do model
  `Download` por **chaves específicas** (`pluck('aplicativo_id')` + `assertContains`/
  `assertNotContains`), seguindo a orientação já registrada em `docs/ERROS.md` de não usar asserções
  sobre a página inteira quando os selects listam todas as entidades; o teste HTTP por aplicativo
  passou a validar o total exibido ("3 downloads registrados no período filtrado"), determinístico por
  usar aplicativo recém-criado.
- Como evitar no futuro: quando a tela listar entidades em selects, não usar `assertDontSee` de nomes
  dessas entidades; validar filtros por chave/contagem no model e usar textos únicos de conteúdo (ex.:
  total exibido) para asserções de página.

---

## 07/08/2026 - Campos "Desenvolvedor" removido e home do catálogo reorganizada

- Sintoma: pedido do usuário para remover o campo "Desenvolvedor" do formulário Novo aplicativo
  (removido completamente) e para a tela inicial deixar de exibir os aplicativos por categoria,
  mostrando **todos os aplicativos cadastrados** em cards pequenos enfileirados na horizontal.
- Causa: campos/informações considerados desnecessários e preferência por uma listagem única de todos os
  aplicativos na home, no lugar das seções por categoria.
- Solução aplicada: (1) migration `2026_08_07_000002_remove_desenvolvedor_aplicativos` dropa a coluna
  `desenvolvedor` da tabela `aplicativos` (`down` recria); campo removido de `AplicativoRequest`,
  `AplicativoController::dados`, `fillable` do model `Aplicativo`, `AplicativoFactory`, formulário
  `admin/aplicativos/form.blade.php`, listagem `admin/aplicativos/index.blade.php` e detalhe do catálogo.
  (2) No `CatalogoController` foi adicionada a consulta `$todosAplicativos` (ativos, ordem alfabética) e
  removido o carregamento de `$categorias`; a view `catalogo/index.blade.php` agora exibe "Mais baixados"
  e "Todos os aplicativos" em `.app-hub-scroll`. Testes ajustados (`AplicativoCrudTest`, `CatalogoTest`,
  `PersistenciaTest`, `RecursosEstruturaisTest` — removidos os envios/asserts de `desenvolvedor`).
  Migration aplicada; suíte completa: **134 testes, 396 asserções** (`php artisan test`).
- Como evitar no futuro: ao remover colunas, aplicar a migration antes de rodar a suíte (os testes usam
  o mesmo banco MySQL `hub_apps` com `DatabaseTransactions`) e ajustar testes que criam/enviam os campos
  removidos; ao reorganizar a home, atualizar o teste de estrutura da página.

---

## 07/08/2026 - Campos "Observações" e "Tamanho do arquivo" removidos dos aplicativos

- Sintoma: pedido do usuário para remover a opção "Observação Desenvolvedor" do formulário Novo
  aplicativo; em seguida também solicitou remover "Tamanho do arquivo", ambos completamente.
- Causa: campos considerados desnecessários no cadastro e na exibição dos aplicativos.
- Solução aplicada: remoção completa — migration
  `2026_08_07_000001_remove_tamanho_observacoes_aplicativos` dropa as colunas `tamanho_arquivo` e
  `observacoes` da tabela `aplicativos` (`down` as recria); os campos saíram do `AplicativoRequest`
  (regras e mensagens), do `AplicativoController::dados`, do `fillable` do model `Aplicativo`, do
  `AplicativoFactory`, do formulário `admin/aplicativos/form.blade.php` e do detalhe do catálogo
  (`catalogo/detalhe.blade.php`). O teste `AplicativoCrudTest` foi ajustado (removidos os dados desses
  campos). Migration aplicada; suíte completa: **134 testes, 397 asserções** (`php artisan test`) e
  build de assets sem erros (`npm run build`).
- Como evitar no futuro: ao remover campos do formulário e do banco, verificar todos os pontos de uso
  (request, controller, model/fillable, factory, views admin e públicas, testes) e criar migration de
  drop; se houver dados persistidos que devam ser preservados, tratar no `down` ou com migration de
  dados.

---

## 07/08/2026 - Arrastar e soltar dos links não funcionava em alguns navegadores

- Sintoma: na tela de gestão de links de download (`admin/aplicativos/{id}/links`), as linhas não eram
  arrastadas ao segurar a alça ⠿ e mover para cima/baixo (nada acontecia).
- Causa: a primeira versão usava o **HTML5 Drag and Drop nativo em elementos `<tr>`**
  (`linha.draggable = true` + eventos `dragstart`/`dragover`/`dragend`). Arrastar `<tr>` via API nativa
  de drag & drop tem comportamento **inconsistente entre navegadores** (funciona mal sobretudo no
  Firefox e em dispositivos de toque), então o arraste nem iniciava.
- Solução aplicada: o JS de reordenação em `resources/js/app.js` foi reescrito para usar **pointer
  events** (`pointerdown` na alça `[data-link-handle]` → `pointermove`/`pointerup` no `document`), com
  reordenação via `elementFromPoint` + `before()`/`after()` no DOM e persistência por `fetch` com token
  CSRF. O `setPointerCapture` garante o arraste contínuo mesmo fora da alça. O `<span>` da alça ganhou
  `pointer-events-none` para não interferir no hit test. Build de assets sem erros (`npm run build`).
- Como evitar no futuro: para reordenação por arraste em tabelas, usar pointer events (não o drag & drop
  HTML5), principalmente quando se almeja compatibilidade com Firefox e toque.

---

## 07/08/2026 - Servidor Laravel parado (ERR_CONNECTION_REFUSED ao acessar localhost)

- Sintoma: ao abrir o site no navegador apareceu `ERR_CONNECTION_REFUSED` — "Não é possível acessar esse
  site. A conexão com localhost foi recusada."
- Causa: o servidor de desenvolvimento do Laravel (`php artisan serve`, porta 8000) não estava em
  execução. Verificação: `Get-NetTCPConnection -State Listen -LocalPort 8000` não retornou nenhum
  processo; o MySQL (`mysqld`) e o Apache (`httpd`) do XAMPP estavam ativos.
- Solução aplicada: iniciar o servidor com `php artisan serve` a partir da raiz do projeto (com o MySQL
  do XAMPP já iniciado) e acessar via `http://127.0.0.1:8000`.
- Como evitar no futuro: **antes de iniciar e ao finalizar qualquer trabalho**, verificar se o servidor
  Laravel está rodando na porta 8000 (`Get-NetTCPConnection -State Listen -LocalPort 8000`); se não
  estiver, iniciar com `php artisan serve` e registrar a ocorrência aqui (sintoma, causa e solução).
  Regra registrada no `AGENTS.md` na seção "Verificação obrigatória do Laravel".

---

## 06/08/2026 - Testes de download falhavam por registro residual em `downloads`

- Sintoma: ao rodar `php artisan test` na Fase 9, 6 testes da Fase 8 (`DownloadTest`) falhavam com
  `Failed asserting that table [downloads] matches expected entries count of 0. Entries found: 1.` —
  os testes que validavam que nenhum download é registrado em fluxos negados (visitante, app inativo,
  link inativo, link de outro aplicativo, plataforma divergente e falha de registro).
- Causa: os testes usavam `assertDatabaseCount('downloads', 0)`, assumindo banco vazio. Como os testes
  usam `DatabaseTransactions` (rollback apenas do que cada teste cria), um registro residual de
  `downloads` criado por teste manual no navegador após a Fase 8 permanecia no banco de desenvolvimento
  e quebrava as contagens. Mesmo problema conhecido e documentado no registro de 05/08/2026 ("Testes de
  contagem falhavam com dados residuais no banco de desenvolvimento").
- Solução aplicada: os 6 testes de `DownloadTest` foram corrigidos para não dependerem de banco vazio —
  cada um captura `Download::count()` antes da requisição e compara com a contagem após
  (`assertSame($antes, Download::count())`), preservando a intenção de verificar que nenhum registro foi
  criado. Nenhum dado foi apagado do banco de desenvolvimento.
- Como evitar no futuro: em testes de Feature, não usar `assertDatabaseCount` de tabela inteira; usar
  contagem antes/depois quando o objetivo é verificar que nada foi criado, ou checagens por chave
  específica. Registrar testes manuais no navegador em banco de desenvolvimento pode gerar dados
  residuais que quebram esse tipo de asserção.

---

## 06/08/2026 - Hash de senha exibido no lugar do nome do usuário logado

- Sintoma: na tela inicial aparecia `$2y$12$...` (hash bcrypt) em vez do nome do perfil logado na
  navbar.
- Causa: o campo `nome` do usuário administrador (id=1, admin@hub.local) continha o hash da senha —
  dado corrompido por operação manual/script anterior, não pelo código (todos os fluxos de senha
  gravam em `senha_hash`, verificado nos controllers).
- Solução aplicada: campo `nome` do admin corrigido para "Administrador" (nome padrão do
  `config.config.primeiro_administrador`).
- Como evitar no futuro: ao investigar bugs de exibição de credenciais, conferir o estado real dos
  dados no banco antes de mexer nas views; nunca gravar `Hash::make` em colunas de nome.

---

## 06/08/2026 - Capa e galeria sem redimensionamento (originais)

- Sintoma: pedido do usuário para remover o processamento/renderização ao inserir imagens de capa e
  galeria — manter o arquivo como enviado.
- Causa: o upload redimensionava todos os tipos de imagem para dimensões padrão (ícone 320x320, capa e
  galeria 1024x576).
- Solução aplicada: `ImagemService::deveRedimensionar()` define o critério — apenas o **ícone** é
  redimensionado (320x320); **capa e galeria** são gravadas via `file_get_contents` (original). O
  comando `imagens:padronizar` respeita o mesmo critério. Teste da capa ajustado para verificar que as
  dimensões originais (2000x1000) são mantidas.
- Como evitar no futuro: concentrar a regra de redimensionamento em um único ponto (`deveRedimensionar`)
  e consultá-lo no upload e em comandos de regravação.

---

## 06/08/2026 - Erro 500 ao processar PNG com perfil de cor incorreto

- Sintoma: "Internal Server Error" com `ErrorException` em
  `ImagemService::criarImagem()` — `imagecreatefrompng(): gd-png: libpng warning: iCCP: known
  incorrect sRGB profile`.
- Causa: o Laravel eleva warnings do PHP a exceções durante o request; o GD emite esse warning do
  libpng ao carregar PNGs com perfil de cor iCCP incorreto. O warning não impede o carregamento, mas
  quebrava o upload.
- Solução aplicada: suprimir o warning com o operador `@` nas chamadas `imagecreatefrompng()`,
  `imagecreatefromjpeg()` e `imagecreatefromwebp()` em `ImagemService::criarImagem()`.
- Como evitar no futuro: prefixar com `@` chamadas GD que podem emitir warnings do libpng/IM; tratar
  retorno `false` como fallback (já existente).

---

## 06/08/2026 - Caminho das imagens padronizado sem a pasta do id do aplicativo

- Sintoma: as imagens eram gravadas em `storage/app/private/aplicativos/{id}/...` e as URLs de exibição
  continham o id do aplicativo (ex.: `/imagens/154/...`), o que tornava o caminho dependente do
  registro e não padronizado; o usuário pediu que o caminho ficasse apenas nas imagens.
- Causa: `ImagemService::salvar()` montava o caminho com `aplicativos/{id}/` no upload, e os registros
  e arquivos existentes seguiam esse formato.
- Solução aplicada: o caminho passou a ser `aplicativos/{hashName}` (sem a pasta do id) no serviço; foi
  criada a migração de dados `2026_08_06_000001_padronizar_caminhos_imagens` que move os arquivos no
  storage protegido e atualiza o campo `caminho` dos registros (inclusive soft-deleted); a pasta `154`
  vazia foi removida; os testes que montavam caminho com o id foram ajustados para o formato
  padronizado.
- Como evitar no futuro: gravar sempre caminhos estáveis no storage, sem segmento dependente de id; usar
  migração de dados para ajustes de caminho já persistidos.

---

## 06/08/2026 - Tela inicial do catálogo voltou a exibir cards em fileira horizontal

- Sintoma: pedido do usuário para que a **tela inicial** do catálogo exibisse os cards na horizontal
  (em fileira única), ao contrário do layout em grade responsiva `.app-hub-grid` adotado na Fase 7.
- Causa: decisão de layout do usuário — manter os cards do padrão `.app-card` (ícone quadrado 1:1), mas
  dispostos em rolagem horizontal estilo streaming na home, como em lojas de aplicativos e serviços de
  streaming.
- Solução aplicada: criada a classe **`.app-hub-scroll`** em `resources/css/app.css` (`display: flex`,
  `overflow-x: auto`, `gap: 16px`, scrollbar fino, `scroll-snap-type: x proximity`) com cards em largura
  fixa `flex: 0 0 160px` (`scroll-snap-align: start`). Na view `catalogo/index.blade.php`, as seções
  **"Mais baixados"** e **por categoria** trocaram `.app-hub-grid` por `.app-hub-scroll`; a grade
  `.app-hub-grid` permanece apenas nos **resultados de busca**. Nenhuma mudança de lógica, banco ou
  testes; apenas CSS e Blade. Build de assets sem erros (`npm run build`).
- Como evitar no futuro: registrar decisões de layout no `docs/STATUS.md`/`docs/ERROS.md` para não
  "pender" entre layouts; a home usa `.app-hub-scroll` (fileira horizontal) e a busca usa
  `.app-hub-grid` (grade responsiva).

---

## 06/08/2026 - Layout do catálogo alterado de carrossel para grade responsiva

- Sintoma: pedido do usuário para adotar o padrão de lojas de aplicativos na home do catálogo — grade
  de cards com ícone quadrado, em vez dos carrosséis estilo streaming; além disso, garantir que no
  celular o usuário veja de 2 a 2.5 cards inteiros (para perceber a rolagem) e que a área clicável do
  card tenha no mínimo 44x44px (acessibilidade).
- Causa: o layout anterior usava carrosséis horizontais (`carrossel.blade.php` + JS em `app.js`) e o
  card exibia a capa 16:9 como imagem principal; não atendia ao novo padrão visual nem aos requisitos
  de toque/acessibilidade.
- Solução aplicada: criadas as classes **`.app-hub-grid`** (`repeat(auto-fill, minmax(150px, 1fr))`,
  gap 16px; media query `max-width: 420px` forçando `repeat(2, 1fr)` para o celular ver ao menos 2
  cards inteiros), **`.app-card`** (flex column, `padding: 12px`, `border-radius: 12px`), 
  **`.app-card-image`** (`aspect-ratio: 1/1`, `object-fit: cover`, `border-radius: 20%` "squircle") e
  **`.app-card-link`** (`min-width/min-height: 44px`). O componente `cartao-aplicativo` foi reescrito
  para usar o ícone (com fallback para a capa) como imagem quadrada do card, com as **descrições fora
  do link clicável** (nome, categorias e versão logo abaixo da imagem). A home substituiu os carrosséis
  por seções com `.app-hub-grid` (Mais baixados + por categoria); o componente `carrossel` e o JS de
  carrossel foram removidos. Grid de busca unificado com `.app-hub-grid`. O mesmo padrão de grade/cards
  foi aplicado à **tela de gestão de imagens do admin** (`admin.aplicativos.imagens`), incluindo botão
  "Remover" com alvo de toque mínimo 44x44px.
- Como evitar no futuro: para o padrão de cards/grade, usar as classes `.app-hub-grid`, `.app-card`,
  `.app-card-image` e `.app-card-link` definidas em `resources/css/app.css`; não reintroduzir
  carrosséis no catálogo sem solicitação.

---

## 06/08/2026 - Imagens do catálogo exibidas estouradas (dimensões não padronizadas)

- Sintoma: a capa do aplicativo (1024x461) aparecia "estourada" no tamanho natural em todos os locais
  (card da home, página de detalhes e miniaturas do admin), mesmo com HTML/CSS corretos servidos e
  cache limpo em janela anônima. O usuário relatou persistência do problema e pediu validação de um
  padrão proporcional para as imagens.
- Causa: as imagens eram armazenadas exatamente como enviadas, sem padronização de dimensões. Uma
  imagem grande (ex.: 1024x461) dependia exclusivamente do CSS (`aspect-video` + `object-cover`) para
  ser contida; qualquer falha de carregamento/aplicação do CSS no navegador do cliente resultava na
  exibição no tamanho natural, estourando o layout.
- Solução aplicada: (1) o upload passou a redimensionar automaticamente as imagens no servidor com a
  extensão GD (já habilitada no XAMPP), sem nova dependência. Ficou definido o padrão proporcional por
  tipo em `ImagemService::DIMENSOES_PADRAO`: ícone **320x320**; capa e galeria **1024x576** (16:9,
  padrão das views). O redimensionamento usa ajuste "cover" centralizado (preenche e recorta o excesso
  sem deformar), inclusive fazendo upscale quando a imagem original é menor que o padrão (exigência do
  usuário: o padrão deve valer para todas as imagens); formatos JPG/PNG/WebP preservados. (2) Foi
  criada a classe CSS **`.card-thumbnail`** em `resources/css/app.css` (`width:100%; aspect-ratio:
  16/9; object-fit: cover; object-position: center`) e aplicada nos cards do catálogo, no hero e na
  galeria do detalhe e nas miniaturas do admin, garantindo contenção visual em qualquer tela. (3) Foi
  criado o comando **`php artisan imagens:padronizar`** que regrava todas as imagens já registradas
  (aplicado às imagens existentes: ícone e capa do app S.A Pulse agora em 320x320 e 1024x576). O texto
  de ajuda e as opções da tela de gestão de imagens (`resources/views/admin/aplicativos/imagens.blade.php`)
  informam as dimensões por tipo. Foram adicionados 3 testes de redimensionamento em
  `AplicativoCrudTest`. Suíte completa: 93 testes.
- Como evitar no futuro: não depender apenas de CSS para conter imagens de dimensões variadas — manter
  a padronização de dimensões no upload e conferir as constantes em `ImagemService::DIMENSOES_PADRAO`
  sempre que novos tipos de imagem forem criados; rodar `php artisan imagens:padronizar` após mudanças
  no padrão para regravar imagens existentes.

---

## 06/08/2026 - Testes de contagem falhavam com dados residuais no banco de desenvolvimento

- Sintoma: ao rodar `php artisan test`, três testes da Fase 5 falhavam — `PersistenciaTest`
  (`aplicativo escopo ativo`) esperava 1 aplicativo ativo e encontrava 2; dois testes de upload em
  `AplicativoCrudTest` esperavam 0 registros em `imagens_aplicativo` e encontravam 3. Também
  `RecursosEstruturaisTest` (`erro 404 nao gera registro de log`) esperava 0 registros em `logs_erros`
  e encontrava 1.
- Causa: os testes usavam `assertDatabaseCount`/`count()` sobre tabelas inteiras, assumindo banco vazio.
  Como os testes rodam no mesmo banco MySQL de desenvolvimento (`hub_apps`) com `DatabaseTransactions`
  (que apenas faz rollback do que cada teste cria), registros pré-existentes vindos de testes manuais no
  navegador (aplicativo "S.A Pulse" com 3 imagens) e de erros de diagnóstico quebram as contagens.
- Solução aplicada: os testes foram corrigidos para não dependerem de banco vazio — o escopo `ativo`
  passou a verificar que o aplicativo inativo **não** aparece no escopo (em vez de contar o total);
  os uploads inválidos passaram a contar apenas as imagens do aplicativo recém-criado; o teste de 404
  passou a comparar a contagem de logs antes/depois da requisição. Os 3 registros residuais em
  `logs_erros` (gerados por tentativas de `php artisan tinker` com erro de sintaxe, registrados pelo
  handler de exceções) foram removidos como lixo de diagnóstico. Suíte voltou a verde (60 testes na
  Fase 5; 78 com os testes da Fase 6).
- Como evitar no futuro: nos testes de Feature, não assumir tabela vazia; usar registros criados no
  próprio teste (chaves específicas) ou contagem antes/depois quando o objetivo é verificar que nada
  foi criado. Para inspeções via `php artisan tinker --execute` no PowerShell, evitar caracteres
  `$`/`\` não escapados, que geram parse errors registrados pelo handler de exceções.

---

## 06/08/2026 - Extensão GD ausente fazia testes de upload de imagem falharem

- Sintoma: ao rodar `php artisan test --filter=AplicativoCrudTest`, dois testes falhavam com
  `LogicException: GD extension is not installed` em `FileFactory.php` (uso de
  `UploadedFile::fake()->image()`).
- Causa: a extensão `gd` do PHP (XAMPP) não estava habilitada no `C:\xampp\php\php.ini` (linha
  `;extension=gd` comentada), embora o DLL `php_gd.dll` existisse em `C:\xampp\php\ext`.
- Solução aplicada: descomentada a linha `extension=gd` no `php.ini` do XAMPP (mesmo padrão da
  habilitação anterior da extensão `zip`); conferido com `php -m` (extensão `gd` listada) e
  `function_exists('imagecreatetruecolor')` retornando `true`. Testes passaram a verde.
- Como evitar no futuro: em testes que usam `UploadedFile::fake()->image()`, garantir que a extensão
  `gd` esteja habilitada no PHP usado pela CLI; conferir com `php -m`.

---

## 05/08/2026 - Warning "use Throwable" sem efeito no bootstrap/app.php

- Sintoma: ao rodar `php artisan test`, todos os testes emitiam o aviso "The use statement with
  non-compound name 'Throwable' has no effect" apontando para `bootstrap\app.php` (linha 9).
- Causa: o `use Throwable;` foi adicionado ao `bootstrap/app.php` para usar `Throwable` no callback de
  tratamento de exceções; como `Throwable` é uma classe do namespace global, o `use` não tem efeito
  quando o arquivo não possui namespace, e o PHP emite o warning.
- Solução aplicada: removido o `use Throwable;` do `bootstrap/app.php` (a classe global já é resolvida
  automaticamente no callback).
- Como evitar no futuro: em arquivos sem namespace (como `bootstrap/app.php`), não declarar `use` de
  classes do namespace global; o uso direto já funciona.

---

## 05/08/2026 - Redefinição de senha falhava: coluna desconhecida `senha`/`senha_confirmation`

- Sintoma: ao executar os testes de redefinição de senha, o `PasswordBroker` lançava exceção de "unknown
  column" referindo-se a `senha` e `senha_confirmation` na tabela `usuarios`.
- Causa: o `EloquentUserProvider::retrieveByCredentials` (usado pelo broker) ignora apenas chaves que
  contêm "password"; como os campos do formulário usavam nomes em pt-BR (`senha`/`senha_confirmation`),
  essas chaves eram tratadas como colunas e incluídas no `where` da consulta.
- Solução aplicada: em `RedefinirSenhaController`, mapear as credenciais passadas ao broker para as chaves
  padrão do framework (`password`/`password_confirmation`), mantendo os nomes `senha`/`senha_confirmation`
  apenas nos Form Requests e nas views.
- Como evitar no futuro: ao usar `Password::broker()`, passar sempre as chaves `password` e
  `password_confirmation` no array de credenciais, independentemente do nome dos campos de formulário.

---

## 05/08/2026 - Teste de exemplo do framework falhava após criar a autenticação

- Sintoma: `Tests\Feature\ExampleTest` falhava — `GET /` retornava 302 em vez de 200.
- Causa: com a Fase 3, a raiz do sistema passou a exigir autenticação; visitantes são redirecionados ao
  login (comportamento esperado, não um defeito).
- Solução aplicada: o teste boilerplate foi atualizado para verificar o novo comportamento
  (`test_visitante_na_raiz_e_redirecionado_para_login`), garantindo que a raiz redireciona para o login.
- Como evitar no futuro: ao introduzir autenticação que protege a raiz, ajustar/remover testes boilerplate
  que esperavam acesso anônimo.

---

## 05/08/2026 - Eloquent inferia nomes de tabela no plural incorretos para o modelo de dados

- Sintoma: ao criar registros via models, o Eloquent tentava inserir em tabelas como `link_downloads`,
  `imagem_aplicativos`, `relato_problemas`, `configuracaos` e `log_erros` (plural padrão do Laravel),
  resultando em "Base table or view not found".
- Causa: as tabelas do FSD não seguem o plural padrão do Eloquent (`links_download`, `imagens_aplicativo`,
  `relatos_problemas`, `configuracoes`, `logs_erros`), então a inferência automática falha.
- Solução aplicada: definido `protected $table` explicitamente em `LinkDownload`, `ImagemAplicativo`,
  `RelatoProblema`, `Configuracao` e `LogErro` (os demais models coincidem com a convenção).
- Como evitar no futuro: ao criar models para tabelas com nomes fora da convenção de plural do Eloquent,
  declarar sempre `protected $table`.

---

## 05/08/2026 - Avisos de segurança bloqueiam a instalação do Laravel 11.x

- Sintoma: o Composer (2.10.x) recusou `composer create-project laravel/laravel:^11.0` com o erro
  "Your requirements could not be resolved... affected by security advisories" (PKSA-m5cs-t1y6-qpcs,
  PKSA-3r5d-mb8f-1qw9, PKSA-mdq4-51ck-6kdq e outros).
- Causa: o FSD definia Laravel 11.x, mas toda a linha 11.x do `laravel/framework` está sob avisos de
  segurança ativos no Packagist (ex.: CVE-2026-48019 afeta `<12.0.0`). A verificação automática do
  Composer bloqueia a instalação por padrão.
- Solução aplicada: decisão do usuário — desvio aprovado para **Laravel 12.x** (última versão da linha,
  sem avisos de segurança). Registrado em `docs/PLANO.md`, `docs/STATUS.md` e `AGENTS.md`.
- Como evitar no futuro: ao ler o FSD, conferir a segurança das versões no Packagist antes de instalar;
  para versões bloqueadas por advisories, consultar o usuário antes de desviar.

## 05/08/2026 - `php artisan` falhava com "The environment file is invalid!"

- Sintoma: ao rodar `php artisan --version`, o Laravel falhava com
  "Failed to parse dotenv file. Encountered unexpected whitespace at [HUB de Aplicativos]".
- Causa: valor `APP_NAME=HUB de Aplicativos` sem aspas no `.env` — o parser de dotenv não aceita
  espaços em valores sem aspas.
- Solução aplicada: aspas no valor (`APP_NAME="HUB de Aplicativos"`) no `.env` e no `.env.example`.
- Como evitar no futuro: valores com espaços sempre entre aspas no `.env`/`.env.example`.

## 05/08/2026 - Timezone configurado não era aplicado (config carregada em ordem alfabética)

- Sintoma: `config('app.timezone')` retornava `UTC`, embora `config('config.tecnicos.timezone')`
  retornasse `America/Sao_Paulo`.
- Causa: o Laravel carrega os arquivos de `config/` em ordem alfabética; `config/app.php` é carregado
  antes de `config/config.php`, então `config('config.tecnicos.timezone')` ainda não existia no momento
  da leitura.
- Solução aplicada: em `config/app.php`, ler o timezone diretamente do arquivo
  (`(require __DIR__.'/config.php')['tecnicos']['timezone'] ?? 'UTC'`).
- Como evitar no futuro: em `config/app.php`, não depender de `config('config.*')`; ler o valor
  diretamente via `require` do `config/config.php`.

## 05/08/2026 - `config/config.exemplo.php` sobrescrevia a configuração real

- Sintoma: risco de `config/config.exemplo.php` (mesmas chaves de `config.php`) ser carregado pelo
  Laravel e sobrescrever credenciais reais.
- Causa: todo arquivo `*.php` dentro de `config/` é carregado como configuração pelo Laravel; o modelo
  de exemplo tinha o mesmo formato de chaves.
- Solução aplicada: renomeado para `config/config.exemplo.dist` (extensão que o Laravel não carrega).
- Como evitar no futuro: modelos sem valores reais em `config/` devem usar extensão `.dist`, e nunca
  `*.php`.

## 05/08/2026 - Composer não reconhecido no shell

- Sintoma: `composer` não era reconhecido como comando; o `composer.bat` reclamava de PHP ausente.
- Causa: o Composer foi instalado em `C:\ProgramData\ComposerSetup\bin`, mas (1) o PATH da sessão do
  shell não refletia a instalação e (2) o binário PHP do XAMPP não estava no PATH do usuário.
- Solução aplicada: adicionado o diretório do PHP do XAMPP e o diretório do Composer ao PATH do usuário
  (variável de ambiente persistente) e recarregado o PATH na sessão; a extensão `zip` foi habilitada no
  `php.ini` do XAMPP para o Composer extrair pacotes.
- Como evitar no futuro: em novas sessões, recarregar o PATH; verificar `php -m` (extensão `zip`) antes
  de usar o Composer.
