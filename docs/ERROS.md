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
