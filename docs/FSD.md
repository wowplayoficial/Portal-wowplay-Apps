# DOCUMENTO DE ESPECIFICAÇÃO FUNCIONAL (FSD)

**Sistema:** HUB de Aplicativos
**Versão do documento:** 1.0
**Status:** Aprovado para implementação

---

## 1. Visão Geral

### Nome do sistema

HUB de Aplicativos. O nome é provisório e poderá ser alterado posteriormente; ele deve ser centralizado em uma configuração do sistema, e não espalhado no código.

### Objetivo principal

Centralizar, organizar e disponibilizar, em um único ambiente controlado, os links de download de aplicativos que já estão hospedados externamente. O HUB funciona como um catálogo interno de uma organização, permitindo que usuários autenticados encontrem aplicativos, visualizem informações, escolham a plataforma desejada e acessem os meios de download cadastrados.

### Resumo do funcionamento

- Usuários autenticados acessam o catálogo de aplicativos, pesquisam e ordenam os resultados.
- Cada aplicativo possui uma página de detalhes com informações técnicas, imagens, plataformas compatíveis e links de download.
- O usuário escolhe a plataforma e o método de download; o sistema registra cada download no histórico e direciona o usuário para o link externo.
- O sistema não armazena arquivos de aplicativos (APK ou equivalentes). Ele trabalha exclusivamente com links externos cadastrados.
- Usuários podem informar problemas encontrados em aplicativos; o administrador visualiza, responde e altera o status dos relatos.
- Administradores gerenciam aplicativos, links, usuários, relatórios, importações, exportações e configurações globais.
- As categorias e plataformas são fixas: TV Box, Fire Stick / Google TV, Computador e Mobile.

### Público usuário

- **Usuário:** pessoa pertencente à organização que utiliza o HUB para encontrar e baixar aplicativos.
- **Administrador:** responsável pela manutenção do catálogo e pelo gerenciamento de acessos e dados.

### Contexto de uso

Ambiente organizacional que distribui aplicativos para diferentes plataformas (TV Box, Fire Stick / Google TV, Computador e Mobile), com métodos de download via AFTV News Downloader, NTDOWN e link direto. O sistema é interno e restrito a usuários autenticados.

### Observações relevantes para implementação

- A primeira versão atende uma única organização (não é multiempresa).
- Credenciais e parâmetros técnicos sensíveis devem ser armazenados em arquivo de configuração em código (PHP), e não em arquivo `.env`.
- A estrutura do banco de dados deve ser criada e atualizada exclusivamente por migrations controladas.
- As pastas internas do projeto não podem ser acessadas diretamente pelo navegador.
- O primeiro administrador é criado na instalação com senha padrão fixa e troca obrigatória de senha no primeiro acesso.

---

## 2. Documentos do Projeto para Implementação

Para implementar o sistema, a IA codificadora deve usar os seguintes documentos:

- `docs/FSD.md`;
- `docs/DESIGN.md`.

Este documento (`FSD.md`) consolida todas as decisões funcionais e técnicas necessárias para a implementação. O `DESIGN.md` fornece a especificação visual da interface (tema "Cinematic Noir": modo escuro, primária vermelha, tipografia Archivo Narrow + Inter, carrosséis estilo streaming) e deve ser respeitado nas telas.

Nenhum outro documento é necessário para a implementação.

---

## 3. Stack Definida

- **Linguagem de programação:** PHP 8.2+, por meio do framework Laravel 11.x.
- **Banco de dados:** MySQL.
- **Tecnologias de interface:** HTML nas views Blade, CSS com Tailwind CSS e JavaScript quando necessário.
- **Framework principal:** Laravel (rotas, controllers, views Blade e Eloquent ORM).
- **Estilização:** Tailwind CSS, com configuração seguindo o tema do `DESIGN.md` (modo escuro "Cinematic Noir").
- **Padrão arquitetural:** MVC (Model-View-Controller), seguindo o padrão nativo do Laravel.
- **Restrições técnicas:**
  - Não usar arquivo `.env` para armazenar credenciais. Usar arquivo de configuração em código (`config/config.php` ou equivalente).
  - Não incluir APIs, integrações externas, log de segurança ou exportação em Excel/PDF na primeira versão.
  - Não armazenar arquivos de aplicativos (APK).
- **Observações sobre uso local de bibliotecas:** as dependências devem ser instaladas via Composer; a estilização Tailwind pode ser compilada localmente conforme o fluxo padrão do Laravel. Para a descrição formatada do aplicativo em Markdown leve, deve ser usada uma biblioteca instalável via Composer (ex.: `league/commonmark`).

---

## 4. Ambientes do Projeto

### Desenvolvimento local

- XAMPP com PHP e MySQL locais.
- O projeto é executado pelo servidor nativo do Laravel (`php artisan serve`) a partir do `[Diretório do Projeto - Repositório]`.
- O banco de dados local é criado e atualizado por migrations via linha de comando.

### Testes ou homologação

- Não haverá ambiente obrigatório de testes/homologação nesta primeira versão. O sistema será validado localmente antes da publicação.

### Produção

- Hospedagem com suporte a PHP e MySQL (exemplo: Hostnet).
- O processo de deploy será tratado em etapa própria do fluxo e não faz parte deste FSD.

### Observações sobre deploy

- O `[Diretório do Projeto - Repositório]` pode estar dentro da pasta pública de cada ambiente (ex.: `htdocs/nome-do-projeto/` no XAMPP; `www/nome-do-projeto/` na Hostnet; `public_html/nome-do-projeto/` ou equivalente em outras hospedagens). O usuário pode usar subpastas para manter vários sistemas no mesmo XAMPP ou na mesma hospedagem.
- O acesso público deve ocorrer apenas pelo arquivo de entrada da aplicação (`public/index.php` no Laravel). Pastas internas não devem ser acessíveis diretamente por URL.

---

## 5. Arquitetura do Sistema

### Referência de diretório raiz

A raiz do projeto é referenciada neste documento como:

`[Diretório do Projeto - Repositório]`

Esse diretório representa a pasta do projeto versionada no repositório. Ela poderá ser colocada dentro da pasta pública adequada de cada ambiente:

- no XAMPP, normalmente dentro de `htdocs/nome-do-projeto/`;
- na Hostnet, normalmente dentro de `www/nome-do-projeto/`;
- em outras hospedagens, dentro de `public_html/nome-do-projeto/` ou pasta equivalente;
- o usuário poderá usar subpastas para manter vários sistemas no mesmo XAMPP ou na mesma hospedagem.

O FSD não depende de nenhum nome fixo de pasta pública. A referência principal é sempre `[Diretório do Projeto - Repositório]`.

### Padrão arquitetural: MVC

O sistema segue o padrão MVC aplicado conforme o padrão nativo do Laravel:

- **Model:** models Eloquent, responsáveis pelos dados, pelas regras ligadas aos dados e pela comunicação com o banco de dados. Também concentram relacionamentos e scopes.
- **View:** views Blade, responsáveis exclusivamente pela interface que o usuário vê e utiliza. Não devem conter regras de negócio ou consultas ao banco.
- **Controller:** controllers, responsáveis por receber as ações do usuário (via rotas), acionar as regras necessárias (models/serviços) e escolher a resposta ou a tela exibida.

As requisições devem fluir da seguinte forma:

1. O navegador acessa uma rota.
2. A rota direciona para o controller correspondente.
3. O controller valida permissão, recebe os dados, aciona os models/serviços.
4. O controller escolhe a view e envia os dados necessários.

Deve ser preservada a separação clara entre banco de dados, regra de negócio e HTML:

- regras de negócio centrais devem ficar em models ou em classes de serviço, e não nas views;
- controllers não devem conter consultas SQL complexas; devem delegar aos models;
- views não devem acessar o banco diretamente;
- configurações e credenciais ficam em `config/`, carregadas internamente.

### Estrutura de diretórios sugerida

A estrutura a seguir segue o Laravel, adaptada à referência `[Diretório do Projeto - Repositório]`:

```
[Diretório do Projeto - Repositório]/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # controllers (MVC)
│   │   ├── Middleware/         # middleware de autenticação/permissão
│   │   └── Requests/           # classes de validação de formulários
│   ├── Models/                 # models Eloquent
│   ├── Services/               # regras de negócio auxiliares
│   └── ...
├── bootstrap/
├── config/
│   ├── config.php              # arquivo de configuração em código (sem .env)
│   └── ...
├── database/
│   ├── migrations/             # migrations da estrutura do banco
│   ├── seeders/                # dados iniciais obrigatórios
│   └── ...
├── public/
│   └── index.php               # arquivo de entrada da aplicação (front controller)
├── resources/
│   └── views/                  # views Blade (MVC)
├── routes/
│   └── web.php                 # rotas da aplicação
├── storage/                    # logs, cache, uploads protegidos
├── vendor/                     # dependências (Composer)
└── .htaccess                   # proteção adicional, quando o servidor for Apache
```

### Proteção de arquivos internos contra acesso direto pelo navegador

Pastas internas como `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `storage/` e `vendor/` não podem ser acessadas diretamente pelo navegador.

O acesso público deve ser concentrado pelo arquivo de entrada da aplicação (`public/index.php` no Laravel). Quando o `[Diretório do Projeto - Repositório]` ficar dentro da pasta pública do servidor (ex.: dentro de `htdocs/` no XAMPP ou de `www/` na Hostnet), a IA codificadora deve aplicar proteção adicional, adequada ao servidor e à stack, como:

- regras de `.htaccess` na raiz do projeto, bloqueando o acesso direto às pastas internas quando o Apache servir a pasta do projeto;
- validações internas e organização de rotas, garantindo que nenhum arquivo interno seja exposto por links diretos, rotas públicas ou referências indevidas.

A aplicação não deve depender exclusivamente de `.htaccess` como única proteção. Além disso:

- o arquivo `config/config.php` (com credenciais) deve ficar dentro do projeto, protegido contra acesso direto por URL, e ser carregado apenas internamente por `require`/`include`/autoload;
- as migrations devem ficar em `database/migrations/`, sem acesso direto pelo navegador;
- arquivos de upload devem ficar em `storage/` (fora da pasta pública) e ser servidos somente por controller.

---

## 6. Escopo Funcional da Primeira Versão

### Módulo: Controle de acesso e usuários

#### Login e autenticação

- **Objetivo:** controlar quem pode acessar o HUB.
- **Usuários envolvidos:** Usuário e Administrador.
- **Ações permitidas:** informar e-mail e senha, entrar no sistema, sair do sistema.
- **Resultado esperado:** apenas usuários autenticados acessam as funcionalidades.
- **Regras relacionadas:** apenas usuários autenticados podem acessar o sistema; existem dois perfis (Usuário e Administrador).

#### Recuperação de senha

- **Objetivo:** permitir que o usuário recupere o acesso.
- **Usuários envolvidos:** Usuário e Administrador.
- **Ações permitidas:** solicitar recuperação por e-mail e definir nova senha.
- **Resultado esperado:** o usuário volta a acessar o sistema com nova senha.

#### Gerenciamento de usuários (administrativo)

- **Objetivo:** controlar os acessos da organização.
- **Usuários envolvidos:** Administrador.
- **Ações permitidas:** criar usuários; criar administradores; ativar ou desativar usuários; redefinir senha de usuários; editar dados básicos.
- **Resultado esperado:** acessos controlados e sempre atualizados.
- **Regras relacionadas:** administradores podem criar outros administradores; usuários podem ser ativados ou desativados; administradores podem redefinir senhas.

#### Perfil do usuário

- **Objetivo:** permitir que o usuário mantenha seus dados pessoais atualizados.
- **Usuários envolvidos:** Usuário e Administrador.
- **Ações permitidas:** alterar nome; alterar senha.
- **Resultado esperado:** dados pessoais atualizados.

### Módulo: Catálogo de aplicativos

#### Cadastro de aplicativos

- **Objetivo:** disponibilizar aplicativos no catálogo.
- **Usuários envolvidos:** Administrador.
- **Ações permitidas:** cadastrar aplicativos; editar aplicativos; ativar ou desativar aplicativos; atualizar informações; gerenciar links de download; gerenciar imagens; excluir aplicativos (soft delete).
- **Informações previstas:** nome, descrição, categorias, plataformas compatíveis, versão disponível, desenvolvedor, data de atualização, tamanho do arquivo, observações, imagens (ícone, capa e galeria) e links de download.
- **Resultado esperado:** o aplicativo fica disponível no catálogo conforme seu status.
- **Regras relacionadas:** apenas administradores cadastram e alteram aplicativos; aplicativos possuem status Ativo/Inativo; um aplicativo pode pertencer a múltiplas categorias; as categorias são fixas (TV Box, Fire Stick / Google TV, Computador, Mobile).

#### Organização por categorias

- **Objetivo:** organizar o catálogo.
- **Usuários envolvidos:** Usuário e Administrador.
- **Ações permitidas:** associar aplicativos a uma ou mais categorias.
- **Resultado esperado:** aplicativos agrupados pelas categorias fixas.

#### Pesquisa e navegação

- **Objetivo:** facilitar a localização de aplicativos.
- **Usuários envolvidos:** Usuário e Administrador.
- **Ações permitidas:** visualizar a lista de aplicativos; pesquisar aplicativos; ordenar resultados.
- **Ordenações definidas:** Alfabética A-Z; Ranking de downloads (mais baixados primeiro, com posição numérica exibida). No ranking, todos os aplicativos ativos são ordenados por quantidade de downloads e a posição é exibida; não há limite de 10 itens.
- **Resultado esperado:** o usuário encontra rapidamente o aplicativo desejado.

### Módulo: Página de detalhes dos aplicativos

- **Objetivo:** apresentar todas as informações do aplicativo.
- **Usuários envolvidos:** Usuário e Administrador.
- **Ações permitidas:** visualizar detalhes; acessar links opcionais de demonstração.
- **Informações exibidas:** nome, descrição formatada, ícone, banner/capa, galeria de imagens, versão disponível, desenvolvedor, data de atualização, tamanho do arquivo, plataformas compatíveis e observações.
- **Links opcionais de demonstração:** YouTube e Google Drive (opcionais no cadastro).
- **Resultado esperado:** o usuário sabe se o aplicativo é compatível com o dispositivo.

### Módulo: Downloads

- **Objetivo:** permitir o acesso ao aplicativo pelo método correto.
- **Usuários envolvidos:** Usuário e Administrador.
- **Ações permitidas:** escolher a plataforma; visualizar os métodos de download disponíveis; selecionar um método.
- **Métodos suportados:** AFTV News Downloader; NTDOWN; Download direto.
- **Resultado esperado:** o sistema registra o download no histórico e o usuário acessa o link externo.
- **Regras relacionadas:** o sistema não armazena arquivos APK; downloads utilizam somente links cadastrados pelo administrador; cada download gera histórico.

### Módulo: Histórico de downloads

- **Objetivo:** acompanhar a utilização dos aplicativos.
- **Usuários envolvidos:** Administrador (consulta).
- **Informações registradas:** usuário, aplicativo, data, hora, plataforma e tipo de download utilizado.
- **Resultado esperado:** histórico completo e confiável para relatórios.

### Módulo: Área de problemas e suporte

- **Objetivo:** permitir que usuários informem problemas e recebam suporte.
- **Usuários envolvidos:** Usuário (envia) e Administrador (gestão).
- **Ações permitidas (Usuário):** registrar problema associado a um aplicativo.
- **Ações permitidas (Administrador):** visualizar relatos; responder relatos; alterar status.
- **Status definidos:** Aberto → Em análise → Resolvido.
- **Informações registradas:** aplicativo, descrição do problema, usuário, data, status e resposta do administrador.
- **Resultado esperado:** problemas acompanhados até a resolução.

### Módulo: Importação e exportação

- **Objetivo:** agilizar a carga de dados e permitir controle administrativo.
- **Usuários envolvidos:** Administrador.
- **Ações permitidas (importar):** baixar modelo de CSV de referência; importar aplicativos em massa via CSV com todos os campos do formulário de aplicativo (incluindo categorias, plataformas e links de download); relatório de erros por linha ao final.
- **Ações permitidas (exportar):** exportar em CSV aplicativos, usuários e histórico de downloads, com todos os campos dos respectivos formulários (imagens não são exportadas em CSV; são gerenciadas somente pela tela).
- **Resultado esperado:** dados importados corretamente e exportações consistentes com os filtros e permissões da tela.
- **Regras relacionadas:** apenas administradores importam e exportam dados; a exportação de usuários nunca inclui senha ou hash.

### Módulo: Relatórios e indicadores

- **Objetivo:** fornecer informações para acompanhamento administrativo.
- **Usuários envolvidos:** Administrador.
- **Consultas previstas:** aplicativos mais baixados; histórico completo de downloads; downloads por usuário; downloads por período; downloads por plataforma; downloads por método; quantidade de aplicativos; quantidade de usuários; aplicativos mais utilizados.
- **Resultado esperado:** o administrador acompanha o uso do HUB.

### Módulo: Configurações globais

- **Objetivo:** permitir ajustes do sistema sem alterar código.
- **Usuários envolvidos:** Administrador.
- **Ações permitidas:** alterar nome do sistema, logo, tempo de sessão, e-mail de contato e limite de tentativas de login.
- **Resultado esperado:** configurações refletidas no sistema imediatamente.

---

## 7. Fora de Escopo

Não fazem parte da primeira versão:

| Funcionalidade | Motivo |
| --- | --- |
| Armazenamento de APKs dentro do sistema | O sistema trabalha apenas com links externos cadastrados |
| Upload direto de aplicativos | Não definido como necessário |
| Mural de avisos/notícias | Retirado do escopo |
| Banner rotativo | Retirado do escopo |
| Favoritos por usuário | Não aprovado para a primeira versão |
| Avaliação por estrelas | O foco é suporte por problemas |
| Comentários públicos entre usuários | Evitar transformar o HUB em rede social |
| Aplicativo mobile próprio | Fora do objetivo inicial |
| Sistema multiempresa | A primeira versão atende uma organização |
| Integrações externas adicionais | Não definidas |
| Log de segurança dedicado | Não confirmado para a primeira versão |
| Exportação em Excel ou PDF | Não confirmada; apenas CSV |
| APIs e integrações externas | Não confirmadas para a primeira versão |
| Recursos avançados de recomendação | Não definidos |

---

## 8. Perfis de Usuário e Permissões

### Usuário

- **Descrição:** pessoa pertencente à organização que utiliza o HUB para encontrar e baixar aplicativos.
- **Permissões:**
  - visualizar e pesquisar aplicativos;
  - visualizar detalhes dos aplicativos;
  - escolher plataforma e realizar downloads;
  - informar problemas encontrados;
  - visualizar seus próprios relatos e respostas;
  - complementar a descrição de seus próprios relatos com status "Aberto";
  - alterar nome;
  - alterar senha;
  - recuperar senha por e-mail.
- **Restrições:**
  - não pode cadastrar ou alterar aplicativos;
  - não pode gerenciar usuários;
  - não pode importar ou exportar dados;
  - não pode acessar relatórios administrativos;
  - não pode alterar configurações globais.
- **Áreas acessíveis:** catálogo, detalhes do aplicativo, downloads, meus relatos, meu perfil.
- **Ações bloqueadas:** administração do catálogo, gestão de usuários, importação/exportação, relatórios, configurações.

### Administrador

- **Descrição:** responsável pela gestão do HUB e manutenção do catálogo.
- **Permissões:** todas as permissões do Usuário, mais:
  - cadastrar, editar, ativar e desativar aplicativos;
  - gerenciar links de download;
  - gerenciar imagens dos aplicativos;
  - importar aplicativos em massa;
  - exportar usuários, aplicativos e histórico de downloads;
  - gerenciar usuários (criar usuários e administradores, ativar/desativar, redefinir senha);
  - visualizar relatórios e indicadores;
  - visualizar e responder relatos, alterando o status;
  - alterar configurações globais;
  - consultar logs de erros (quando disponível via interface interna segura).
- **Restrições:** nenhuma funcionalidade adicional fora do escopo da primeira versão.
- **Áreas acessíveis:** todas.
- **Ações bloqueadas:** nenhuma dentro do escopo da primeira versão.

### Matriz de permissões

| Funcionalidade | Usuário | Administrador |
| --- | --- | --- |
| Visualizar catálogo e pesquisar | Sim | Sim |
| Visualizar detalhes do aplicativo | Sim | Sim |
| Escolher plataforma e baixar | Sim | Sim |
| Enviar relato de problema | Sim | Sim |
| Visualizar meus relatos e respostas | Sim | Sim |
| Complementar descrição de relatos próprios (status Aberto) | Sim | Sim |
| Alterar nome e senha | Sim | Sim |
| Recuperar senha por e-mail | Sim | Sim |
| Cadastrar/editar/ativar/desativar aplicativos | Não | Sim |
| Gerenciar links de download | Não | Sim |
| Gerenciar imagens dos aplicativos | Não | Sim |
| Importar aplicativos (CSV) | Não | Sim |
| Exportar usuários, aplicativos e histórico | Não | Sim |
| Gerenciar usuários | Não | Sim |
| Visualizar relatórios e indicadores | Não | Sim |
| Responder e alterar status de relatos | Não | Sim |
| Alterar configurações globais | Não | Sim |
| Consultar logs de erros | Não | Sim |

---

## 9. Recursos Estruturais do Sistema

### Autenticação

- **Objetivo:** controlar o acesso ao sistema.
- **Onde será aplicado:** em todas as rotas, exceto login, recuperação de senha e redefinição de senha.
- **Comportamento esperado:** login por e-mail e senha; sessão com tempo definido; logout; recuperação de senha por e-mail; bloqueio temporário após limite de tentativas; troca obrigatória de senha no primeiro acesso quando a senha for definida como padrão.
- **Permissões envolvidas:** todos os perfis.
- **Cuidados de segurança:** hash de senha, proteção de rotas, limitação de tentativas e mensagens seguras.
- **Critérios de validação:** usuário sem permissão não acessa rotas protegidas; senha trocada no primeiro acesso remove a obrigatoriedade.

### RBAC (controle de acesso por perfil)

- **Objetivo:** restringir funcionalidades por perfil.
- **Onde será aplicado:** rotas, controllers, menus e ações.
- **Comportamento esperado:** Usuário e Administrador com permissões conforme a matriz da seção 8.
- **Permissões envolvidas:** validação no backend, e não apenas esconder botões na interface.
- **Cuidados de segurança:** verificação de perfil em todas as rotas administrativas.
- **Critérios de validação:** acesso negado retorna mensagem e bloqueio de ação.

### Auditoria básica

- **Objetivo:** registrar quem criou e alterou os registros principais e quando.
- **Onde será aplicado:** registros principais (usuários, aplicativos, categorias, plataformas, links, imagens, relatos e configurações).
- **Comportamento esperado:** campos `created_at`, `created_by`, `updated_at` e `updated_by` preenchidos automaticamente.
- **Permissões envolvidas:** apenas leitura interna; a visualização de auditoria é restrita ao administrador.
- **Cuidados de segurança:** os campos não são editáveis pela interface.
- **Critérios de validação:** toda criação e alteração nos registros principais fica registrada.

### Soft delete

- **Objetivo:** evitar a perda de registros importantes.
- **Onde será aplicado:** usuários, aplicativos, categorias, plataformas, links de download, imagens, relatos de problemas e configurações globais.
- **Comportamento esperado:** registros excluídos ficam ocultos, mas preservados; exclusão definitiva apenas quando confirmada explicitamente.
- **Permissões envolvidas:** exclusão e restauração restritas ao administrador.
- **Cuidados de segurança:** exclusão de registros importantes é registrada na auditoria.
- **Critérios de validação:** registros excluídos não aparecem nas listagens, mas não são removidos do histórico.

### Log de erros

- **Objetivo:** registrar falhas para diagnóstico.
- **Onde será aplicado:** exceções, erros de validação internos, falhas de banco e erros não tratados.
- **Comportamento esperado:** gravação em banco (tabela de logs de erro) com contingência em arquivo fora da pasta pública quando o banco estiver indisponível.
- **Permissões envolvidas:** consulta restrita ao administrador, via interface interna segura.
- **Cuidados de segurança:** mensagens exibidas ao usuário são genéricas e seguras; o detalhe técnico fica no log.
- **Critérios de validação:** erro simulado gera log; erro com banco indisponível gera log em arquivo.

### Configurações globais

- **Objetivo:** permitir ajustes sem alterar código.
- **Onde será aplicado:** nome do sistema, logo, tempo de sessão, e-mail de contato e limite de tentativas de login.
- **Comportamento esperado:** valores armazenados em tabela de configurações, com fallback quando ausentes.
- **Permissões envolvidas:** alteração restrita ao administrador.
- **Cuidados de segurança:** o arquivo de configuração em código (credenciais e parâmetros técnicos) não é editável pela interface.
- **Critérios de validação:** alteração de configuração reflete no sistema imediatamente.

### Uploads e anexos

- **Objetivo:** permitir imagens dos aplicativos (ícone, capa e galeria) e o logo do sistema.
- **Onde será aplicado:** cadastro de aplicativos e configurações globais.
- **Comportamento esperado:** envio exclusivo por administradores; armazenamento em storage protegido; acesso servido via controller, sem exposição pública direta.
- **Permissões envolvidas:** apenas administradores enviam.
- **Cuidados de segurança:** validação de tipo e tamanho, extensão e tipo real do arquivo.
- **Critérios de validação:** arquivos não permitidos ou acima do limite são rejeitados com mensagem clara.

### Exportações

- **Objetivo:** permitir exportar dados em CSV.
- **Onde será aplicado:** usuários, aplicativos e histórico de downloads.
- **Comportamento esperado:** o CSV exportado respeita os mesmos filtros e permissões da tela.
- **Permissões envolvidas:** apenas administradores exportam.
- **Cuidados de segurança:** dados exportados são os mesmos visíveis na tela.
- **Critérios de validação:** o conteúdo do CSV é consistente com a tela.

### APIs e integrações externas

- Não fazem parte da primeira versão. Este recurso não será implementado.

### Log de segurança

- Não faz parte da primeira versão (não confirmado). Eventos sensíveis de segurança, quando ocorrerem, devem ser tratados conforme as regras de autenticação (limite de tentativas) e auditoria básica. A estrutura para um log de segurança futuro não deve ser criada nesta versão.

---

## 10. Entidades do Sistema

### Usuário

- **Nome:** `Usuario`
- **Finalidade:** controlar o acesso ao sistema e representar as pessoas da organização.
- **Principais informações:** nome, e-mail, senha, perfil (Usuário ou Administrador), status (Ativo/Inativo), senha padrão pendente de troca, contador de tentativas de login e data de bloqueio.
- **Relacionamentos funcionais:** possui histórico de downloads; possui relatos de problemas; é referenciado em auditoria (`created_by`/`updated_by`).
- **Regras de criação:** criado pelo administrador (ou pelo seed, no caso do primeiro administrador); e-mail único.
- **Regras de edição:** nome e senha editáveis pelo próprio usuário; perfil, status e senha editáveis pelo administrador.
- **Regras de exclusão:** soft delete; exclusão definitiva apenas quando confirmada explicitamente; usuários com registros vinculados (downloads, relatos) não devem perder esses vínculos.
- **Regras de visualização:** listagem restrita ao administrador; o usuário visualiza apenas seus próprios dados.
- **Soft delete:** sim.
- **Auditoria:** sim.
- **Permissões de acesso:** o próprio usuário; administrador (gestão).
- **Observações:** o primeiro administrador é criado pelo seed da instalação com senha padrão fixa e troca obrigatória no primeiro acesso.

### Aplicativo

- **Nome:** `Aplicativo`
- **Finalidade:** representar os itens disponíveis no HUB.
- **Principais informações:** nome, descrição, versão disponível, desenvolvedor, data de atualização, tamanho do arquivo, observações, status (Ativo/Inativo), links opcionais de demonstração (YouTube e Google Drive).
- **Relacionamentos funcionais:** pertence a múltiplas categorias; compatível com múltiplas plataformas; possui múltiplos links de download; possui múltiplas imagens; possui histórico de downloads; possui relatos de problemas.
- **Regras de criação:** apenas administrador; categorias e plataformas obrigatórias; status inicial Ativo ou Inativo.
- **Regras de edição:** apenas administrador; alterações importantes auditadas.
- **Regras de exclusão:** soft delete; aplicativos inativos não devem ser removidos do histórico; exclusão definitiva apenas quando confirmada explicitamente.
- **Regras de visualização:** todos os usuários autenticados; apenas aplicativos ativos aparecem no catálogo.
- **Soft delete:** sim.
- **Auditoria:** sim.
- **Permissões de acesso:** visualização para todos os perfis; gestão apenas para administrador.
- **Observações:** aplicativos inativos não são removidos do histórico de downloads.

### Categoria

- **Nome:** `Categoria`
- **Finalidade:** organizar os aplicativos.
- **Principais informações:** nome.
- **Relacionamentos funcionais:** muitos-para-muitos com Aplicativo.
- **Regras de criação/edição/exclusão:** categorias são fixas e semeadas na instalação (TV Box, Fire Stick / Google TV, Computador, Mobile); não há CRUD de categorias na interface.
- **Soft delete:** sim (preservação estrutural).
- **Auditoria:** sim.
- **Permissões de acesso:** leitura para todos os perfis.
- **Observações:** um aplicativo pode pertencer a mais de uma categoria.

### Plataforma

- **Nome:** `Plataforma`
- **Finalidade:** indicar a compatibilidade e orientar downloads.
- **Principais informações:** nome.
- **Relacionamentos funcionais:** muitos-para-muitos com Aplicativo (compatibilidade); pertence a links de download; é registrada no histórico de downloads.
- **Regras de criação/edição/exclusão:** plataformas são fixas e semeadas na instalação (TV Box, Fire Stick / Google TV, Computador, Mobile); não há CRUD de plataformas na interface.
- **Soft delete:** sim (preservação estrutural).
- **Auditoria:** sim.
- **Permissões de acesso:** leitura para todos os perfis.
- **Observações:** compartilha o mesmo conjunto fixo de valores das categorias, com papel funcional distinto (compatibilidade e download).

### Link de download

- **Nome:** `LinkDownload`
- **Finalidade:** permitir o acesso ao aplicativo por diferentes métodos.
- **Principais informações:** aplicativo, plataforma, método (AFTV News Downloader, NTDOWN, download direto), URL e status.
- **Relacionamentos funcionais:** pertence a um Aplicativo; pertence a uma Plataforma.
- **Regras de criação:** apenas administrador; método válido; URL válida.
- **Regras de edição:** apenas administrador; URL e método atualizáveis.
- **Regras de exclusão:** soft delete; exclusão definitiva apenas quando confirmada explicitamente.
- **Regras de visualização:** visíveis na página de detalhes conforme plataforma escolhida e status ativo.
- **Soft delete:** sim.
- **Auditoria:** sim.
- **Permissões de acesso:** gestão apenas para administrador.
- **Observações:** é permitido cadastrar múltiplos links do mesmo método para um mesmo aplicativo.

### Imagem do aplicativo

- **Nome:** `ImagemAplicativo`
- **Finalidade:** melhorar a apresentação do aplicativo.
- **Principais informações:** aplicativo, tipo (ícone, capa, galeria), arquivo e ordem de exibição.
- **Relacionamentos funcionais:** pertence a um Aplicativo.
- **Regras de criação:** apenas administrador; tipos e limites conforme regras de upload.
- **Regras de edição:** apenas administrador.
- **Regras de exclusão:** soft delete; exclusão definitiva apenas quando confirmada explicitamente.
- **Regras de visualização:** visíveis na página de detalhes.
- **Soft delete:** sim.
- **Auditoria:** sim.
- **Permissões de acesso:** gestão apenas para administrador.
- **Observações:** o arquivo fica em storage protegido, servido via controller.

### Histórico de download

- **Nome:** `Download`
- **Finalidade:** registrar cada download realizado.
- **Principais informações:** usuário, aplicativo, plataforma, método e data/hora.
- **Relacionamentos funcionais:** pertence a um Usuário; pertence a um Aplicativo; pertence a uma Plataforma.
- **Regras de criação:** cada download gera um registro; não pode ser editado manualmente.
- **Regras de edição:** não há edição.
- **Regras de exclusão:** não se aplica soft delete; é um registro de auditoria de uso.
- **Regras de visualização:** administrador (consultas e relatórios).
- **Soft delete:** não.
- **Auditoria:** não se aplica (o registro é a própria evidência da ação).
- **Permissões de acesso:** administrador.
- **Observações:** usado para relatórios e para o ranking "mais baixados" (baseado na quantidade total de downloads).

### Relato de problema

- **Nome:** `RelatoProblema`
- **Finalidade:** registrar problemas encontrados pelos usuários.
- **Principais informações:** aplicativo, usuário, descrição, data, status e resposta do administrador.
- **Relacionamentos funcionais:** pertence a um Aplicativo; pertence a um Usuário.
- **Regras de criação:** associado a um aplicativo; status inicial Aberto.
- **Regras de edição:** o usuário pode complementar a descrição do próprio relato enquanto o status for "Aberto"; resposta e status são alterados apenas pelo administrador.
- **Regras de exclusão:** soft delete; exclusão definitiva apenas quando confirmada explicitamente.
- **Regras de visualização:** o usuário visualiza seus próprios relatos; o administrador visualiza todos.
- **Soft delete:** sim.
- **Auditoria:** sim.
- **Permissões de acesso:** usuário (próprios relatos); administrador (todos).
- **Observações:** status segue a sequência Aberto → Em análise → Resolvido.

### Configuração global

- **Nome:** `Configuracao`
- **Finalidade:** armazenar configurações editáveis do sistema.
- **Principais informações:** chave e valor.
- **Relacionamentos funcionais:** nenhum.
- **Regras de criação/edição:** apenas administrador, pela tela de configurações.
- **Regras de exclusão:** não há exclusão pela interface; valor ausente usa fallback.
- **Regras de visualização:** apenas administrador.
- **Soft delete:** sim.
- **Auditoria:** sim.
- **Permissões de acesso:** administrador.
- **Observações:** configurações previstas: nome do sistema, logo, tempo de sessão, e-mail de contato e limite de tentativas de login.

### Log de erro

- **Nome:** `LogErro`
- **Finalidade:** registrar erros do sistema para diagnóstico.
- **Principais informações:** nível, mensagem, arquivo, linha, URL, usuário (quando aplicável) e data/hora.
- **Relacionamentos funcionais:** vínculo opcional com Usuário.
- **Regras de criação:** automática pelo tratamento de erros.
- **Regras de edição/exclusão:** não há edição; exclusão apenas administrativa, quando houver rotina definida.
- **Regras de visualização:** administrador.
- **Soft delete:** não.
- **Auditoria:** não se aplica.
- **Permissões de acesso:** administrador.
- **Observações:** possui contingência em arquivo quando o banco está indisponível.

---

## 11. Modelo de Dados Proposto

### Premissas

- Banco de dados MySQL, com conjunto de caracteres `utf8mb4`.
- Chaves primárias `id` (inteiro não assinado, auto-incremento).
- Campos de auditoria: `created_at`, `created_by`, `updated_at`, `updated_by` (referência a usuários quando aplicável).
- Campos de soft delete: `deleted_at` (nullable).
- Tabelas fixas (categorias e plataformas) semeadas na instalação.
- Tabelas padrão do Laravel necessárias para autenticação e sessão fazem parte do modelo e devem ser criadas por migrations: `password_reset_tokens` (tokens temporários de redefinição de senha) e `sessions` (sessões autenticadas). A tabela `usuarios` substitui a tabela `users` padrão do framework.

### Tabelas propostas

#### `usuarios`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `nome` | VARCHAR(150) | Obrigatório |
| `email` | VARCHAR(190) | Único, obrigatório, indexado |
| `senha_hash` | VARCHAR(255) | Hash de senha |
| `perfil` | ENUM('usuario','administrador') | Padrão 'usuario' |
| `status` | ENUM('ativo','inativo') | Padrão 'ativo' |
| `deve_trocar_senha` | TINYINT(1) | 1 quando a senha atual é padrão/gerada |
| `tentativas_login` | TINYINT UNSIGNED | Padrão 0 |
| `bloqueado_ate` | DATETIME NULL | Bloqueio por tentativas |
| `ultimo_login_em` | DATETIME NULL | Último acesso |
| `created_at`, `updated_at` | TIMESTAMP | Auditoria |
| `created_by`, `updated_by` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `deleted_at` | TIMESTAMP NULL | Soft delete |

- Índices: `email` (único), `nome`, `perfil`, `status`, `deleted_at`.

#### `aplicativos`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `nome` | VARCHAR(190) | Obrigatório, indexado |
| `descricao` | TEXT | Obrigatório |
| `versao` | VARCHAR(50) | Obrigatório |
| `desenvolvedor` | VARCHAR(150) | Obrigatório |
| `data_atualizacao` | DATE | Obrigatório |
| `tamanho_arquivo` | VARCHAR(50) NULL | Ex.: "120 MB" |
| `observacoes` | TEXT NULL | Opcional |
| `status` | ENUM('ativo','inativo') | Padrão 'ativo', indexado |
| `link_youtube` | VARCHAR(255) NULL | Demo opcional |
| `link_google_drive` | VARCHAR(255) NULL | Demo opcional |
| `created_at`, `updated_at` | TIMESTAMP | Auditoria |
| `created_by`, `updated_by` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `deleted_at` | TIMESTAMP NULL | Soft delete |

- Índices: `status`, `nome`, `deleted_at`.

#### `categorias`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `nome` | VARCHAR(100) | Único, obrigatório |
| `slug` | VARCHAR(100) | Único, obrigatório |
| `created_at`, `updated_at` | TIMESTAMP | Auditoria |
| `created_by`, `updated_by` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `deleted_at` | TIMESTAMP NULL | Soft delete |

- Dados iniciais: TV Box; Fire Stick / Google TV; Computador; Mobile.

#### `aplicativo_categoria`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `aplicativo_id` | BIGINT UNSIGNED | FK `aplicativos.id` |
| `categoria_id` | BIGINT UNSIGNED | FK `categorias.id` |

- Chave primária composta `(aplicativo_id, categoria_id)`; índices em ambas as colunas. Permite múltiplas categorias por aplicativo.

#### `plataformas`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `nome` | VARCHAR(100) | Único, obrigatório |
| `slug` | VARCHAR(100) | Único, obrigatório |
| `created_at`, `updated_at` | TIMESTAMP | Auditoria |
| `created_by`, `updated_by` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `deleted_at` | TIMESTAMP NULL | Soft delete |

- Dados iniciais: TV Box; Fire Stick / Google TV; Computador; Mobile.

#### `aplicativo_plataforma`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `aplicativo_id` | BIGINT UNSIGNED | FK `aplicativos.id` |
| `plataforma_id` | BIGINT UNSIGNED | FK `plataformas.id` |

- Chave primária composta `(aplicativo_id, plataforma_id)`; índices em ambas as colunas. Indica compatibilidade.

#### `links_download`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `aplicativo_id` | BIGINT UNSIGNED | FK `aplicativos.id`, indexado |
| `plataforma_id` | BIGINT UNSIGNED | FK `plataformas.id`, indexado |
| `metodo` | ENUM('aftv_news','ntdown','direto') | Método de download |
| `url` | VARCHAR(255) | Obrigatório |
| `status` | ENUM('ativo','inativo') | Padrão 'ativo' |
| `ordem` | SMALLINT UNSIGNED | Ordem de exibição |
| `created_at`, `updated_at` | TIMESTAMP | Auditoria |
| `created_by`, `updated_by` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `deleted_at` | TIMESTAMP NULL | Soft delete |

- Índices: `aplicativo_id`, `plataforma_id`, `status`, combinação `(aplicativo_id, plataforma_id, status)`.

#### `imagens_aplicativo`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `aplicativo_id` | BIGINT UNSIGNED | FK `aplicativos.id`, indexado |
| `tipo` | ENUM('icone','capa','galeria') | Tipo da imagem |
| `caminho` | VARCHAR(255) | Caminho no storage protegido |
| `ordem` | SMALLINT UNSIGNED | Ordem de exibição |
| `created_at`, `updated_at` | TIMESTAMP | Auditoria |
| `created_by`, `updated_by` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `deleted_at` | TIMESTAMP NULL | Soft delete |

- Índices: `aplicativo_id`, `tipo`.

#### `downloads`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `usuario_id` | BIGINT UNSIGNED | FK `usuarios.id`, indexado |
| `aplicativo_id` | BIGINT UNSIGNED | FK `aplicativos.id`, indexado |
| `plataforma_id` | BIGINT UNSIGNED | FK `plataformas.id`, indexado |
| `metodo` | ENUM('aftv_news','ntdown','direto') | Método usado |
| `realizado_em` | DATETIME | Data e hora do download, indexado |

- Índices importantes para relatórios e ranking:
  - `(aplicativo_id, realizado_em)` para "mais baixados";
  - `(usuario_id, realizado_em)` para downloads por usuário;
  - `(plataforma_id, realizado_em)` para downloads por plataforma;
  - `(metodo, realizado_em)` para downloads por método;
  - `realizado_em` para filtros por período.
- Tabela imutável: registros não são editados nem excluídos.

#### `relatos_problemas`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `aplicativo_id` | BIGINT UNSIGNED | FK `aplicativos.id`, indexado |
| `usuario_id` | BIGINT UNSIGNED | FK `usuarios.id`, indexado |
| `descricao` | TEXT | Obrigatório |
| `status` | ENUM('aberto','em_analise','resolvido') | Padrão 'aberto', indexado |
| `resposta` | TEXT NULL | Resposta do administrador |
| `respondido_por` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `respondido_em` | DATETIME NULL | Data da resposta |
| `created_at`, `updated_at` | TIMESTAMP | Auditoria |
| `created_by`, `updated_by` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `deleted_at` | TIMESTAMP NULL | Soft delete |

- Índices: `aplicativo_id`, `usuario_id`, `status`, `created_at`, combinação `(aplicativo_id, status)`.

#### `configuracoes`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `chave` | VARCHAR(100) | Único, obrigatório |
| `valor` | TEXT NULL | Valor da configuração |
| `created_at`, `updated_at` | TIMESTAMP | Auditoria |
| `created_by`, `updated_by` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `deleted_at` | TIMESTAMP NULL | Soft delete |

- Chaves previstas: `nome_sistema`, `logo`, `tempo_sessao`, `email_contato`, `limite_tentativas_login`.
- Índices: `chave` (único).

#### `logs_erros`

| Campo | Tipo | Observações |
| --- | --- | --- |
| `id` | BIGINT UNSIGNED PK AUTO_INCREMENT | Chave primária |
| `nivel` | VARCHAR(20) | Ex.: error, warning, critical |
| `mensagem` | TEXT | Mensagem do erro |
| `arquivo` | VARCHAR(255) NULL | Arquivo de origem |
| `linha` | INT UNSIGNED NULL | Linha de origem |
| `url` | VARCHAR(255) NULL | URL da requisição |
| `usuario_id` | BIGINT UNSIGNED NULL | FK `usuarios.id` |
| `created_at` | TIMESTAMP | Data/hora |

- Índices: `nivel`, `created_at`, `usuario_id`.
- Tabela de contingência em arquivo: quando o banco estiver indisponível, o log é gravado em arquivo em `storage/logs/` (fora da pasta pública), seguindo o log nativo do Laravel/Monolog.

### Constraints e integridade

- Chaves estrangeiras nas colunas indicadas, com `ON DELETE` definido de forma coerente (ex.: `RESTRICT`/`CASCADE` conforme o vínculo; registros de histórico e relatos não devem perder vínculos).
- Chave única em `usuarios.email`, `categorias.nome`, `categorias.slug`, `plataformas.nome`, `plataformas.slug`, `configuracoes.chave`.
- Chaves primárias compostas nas tabelas pivô para impedir duplicidade.
- `ENUM` para valores fixos (perfil, status, método, tipo, etc.) garante dados válidos.

### Estratégia de migrations

O projeto deve usar uma arquitetura de migrations para criar e atualizar a estrutura do banco de dados de forma controlada, sem exigir que o usuário crie tabelas, campos e índices manualmente no phpMyAdmin ou outro gerenciador.

- As migrations ficam em `database/migrations/` dentro do `[Diretório do Projeto - Repositório]`.
- Cada migration contempla, quando aplicável: criação de tabelas, campos, chaves primárias, chaves estrangeiras, índices, constraints, campos de auditoria e campos de soft delete.
- Dados iniciais obrigatórios (primeiro administrador, categorias fixas e plataformas fixas) devem ser definidos em seeders.
- **Controle de execução duplicada:** o Laravel mantém nativamente a tabela de controle `migrations` (criada pelo próprio framework), registrando quais migrations já foram executadas. A execução ocorre pelo comando `php artisan migrate`, que aplica apenas as migrations pendentes.
- **Execução segura:** as migrations não devem estar acessíveis pelo navegador. A execução acontece por linha de comando (`php artisan migrate`), que é um meio controlado e fora do acesso web. Não deve existir URL pública para executar migrations.
- A pasta `database/migrations/` deve ser protegida contra acesso direto por URL.
- Após `php artisan migrate`, rodar os seeders (`php artisan db:seed` ou `php artisan migrate --seed`), que criam o primeiro administrador, as categorias e as plataformas.

### Primeiro administrador (seed)

- O seed cria o usuário administrador inicial com:
  - nome `Administrador`;
  - e-mail `admin@hub.local`;
  - senha padrão fixa definida em `config/config.php` (valor padrão da instalação);
  - `perfil = 'administrador'`, `status = 'ativo'` e `deve_trocar_senha = 1`.
- A senha padrão é exibida uma única vez no relatório de instalação (saída do comando de seed).
- No primeiro login, o sistema força a troca de senha antes de liberar o acesso às funcionalidades.

---

## 12. Módulos e Telas

A relação abaixo descreve os módulos e telas. O detalhamento visual (cores, espaçamentos, componentes, carrosséis) deve seguir o `docs/DESIGN.md`. Estados importantes: vazio, erro, sucesso, carregando e sem permissão devem ser tratados com mensagens adequadas.

### Módulo: Acesso

#### Tela: Login

- **Objetivo:** autenticar o usuário.
- **Usuários que acessam:** Usuário e Administrador.
- **Principais ações:** informar e-mail e senha; entrar; ir para recuperação de senha.
- **Principais campos:** e-mail, senha.
- **Mensagens esperadas:** credenciais inválidas; conta inativa; bloqueio por tentativas; senha padrão exige troca.
- **Estados:** erro de validação, erro de autenticação, sucesso (redirecionamento), sem permissão (acesso negado para não autenticados).

#### Tela: Recuperar senha

- **Objetivo:** solicitar redefinição de senha por e-mail.
- **Usuários que acessam:** Usuário e Administrador.
- **Principais ações:** informar e-mail; enviar link de recuperação.
- **Mensagens esperadas:** instruções enviadas (mensagem genérica, mesmo quando o e-mail não existe, para não expor cadastro); erro de envio.

#### Tela: Redefinir senha

- **Objetivo:** definir nova senha a partir do link recebido.
- **Usuários que acessam:** Usuário e Administrador.
- **Principais ações:** informar nova senha e confirmação; salvar.
- **Mensagens esperadas:** link válido/expirado; senha atualizada com sucesso.

### Módulo: Perfil

#### Tela: Meu perfil

- **Objetivo:** permitir a alteração de dados pessoais.
- **Usuários que acessam:** Usuário e Administrador.
- **Principais ações:** alterar nome; alterar senha.
- **Principais campos:** nome, senha atual, nova senha, confirmação.
- **Mensagens esperadas:** dados atualizados; senha alterada; senha atual incorreta.
- **Estado especial:** quando `deve_trocar_senha = 1`, o acesso é redirecionado para a tela de troca obrigatória antes de qualquer outra funcionalidade.

#### Tela: Troca de senha obrigatória

- **Objetivo:** forçar a troca da senha padrão no primeiro acesso.
- **Usuários que acessam:** usuários com `deve_trocar_senha = 1`.
- **Principais ações:** informar senha atual (padrão), nova senha e confirmação; salvar.
- **Mensagens esperadas:** senha trocada com sucesso; nova senha não pode ser igual à padrão (quando aplicável); senha atual incorreta.
- **Estado especial:** sem opção de pular; a troca é pré-requisito para acessar as demais telas.

### Módulo: Catálogo

#### Tela: Lista de aplicativos (home do catálogo)

- **Objetivo:** apresentar os aplicativos disponíveis.
- **Usuários que acessam:** Usuário e Administrador.
- **Principais ações:** navegar pelo catálogo; pesquisar; ordenar.
- **Principais informações exibidas:** aplicativos ativos com imagem de capa, nome, categorias e versão.
- **Filtros e buscas:** busca por nome; ordenação Alfabética A-Z; ordenação por Ranking de downloads (mais baixados primeiro).
- **Mensagens esperadas:** nenhum resultado encontrado; lista carregada.
- **Relação com DESIGN:** layout de carrosséis estilo streaming, cartões com hover.

#### Tela: Detalhes do aplicativo

- **Objetivo:** apresentar todas as informações do aplicativo.
- **Usuários que acessam:** Usuário e Administrador.
- **Principais ações:** visualizar detalhes; escolher plataforma; visualizar métodos de download; baixar; enviar problema; acessar links de demonstração.
- **Principais informações exibidas:** nome, descrição formatada, ícone, capa, galeria, versão, desenvolvedor, data de atualização, tamanho, plataformas compatíveis, observações e links opcionais (YouTube, Google Drive).
- **Observação:** a descrição é exibida com formatação Markdown leve (parágrafos, negrito, listas); não há editor rico na primeira versão.
- **Mensagens esperadas:** aplicativo não encontrado; nenhum método disponível para a plataforma escolhida.
- **Relação com DESIGN:** galeria, hero com gradiente, componentes conforme o tema.

### Módulo: Downloads

#### Tela: Fluxo de download (na página de detalhes)

- **Objetivo:** permitir a escolha da plataforma e do método de download.
- **Usuários que acessam:** Usuário e Administrador.
- **Principais ações:** escolher plataforma; visualizar métodos disponíveis; selecionar método; confirmar download.
- **Mensagens esperadas:** download registrado; link indisponível; redirecionamento para o link externo.
- **Estado especial:** o registro do download ocorre antes do redirecionamento para o link externo.

### Módulo: Problemas e suporte

#### Tela: Enviar problema (a partir do aplicativo)

- **Objetivo:** registrar um problema relacionado a um aplicativo.
- **Usuários que acessam:** Usuário e Administrador.
- **Principais ações:** descrever o problema; enviar.
- **Principais campos:** aplicativo (pré-selecionado), descrição.
- **Mensagens esperadas:** problema enviado com sucesso; descrição obrigatória.

#### Tela: Meus relatos

- **Objetivo:** permitir que o usuário acompanhe seus relatos.
- **Usuários que acessam:** Usuário e Administrador.
- **Principais ações:** visualizar relatos próprios, status e respostas.
- **Principais informações exibidas:** aplicativo, descrição, status, resposta e data.
- **Mensagens esperadas:** nenhum relato encontrado.

#### Tela: Gestão de relatos (administrativa)

- **Objetivo:** gerenciar todos os relatos.
- **Usuários que acessam:** Administrador.
- **Principais ações:** visualizar relatos; filtrar por status; responder; alterar status.
- **Principais campos:** aplicativo, usuário, descrição, status, resposta.
- **Filtros:** status, aplicativo, período.
- **Mensagens esperadas:** resposta salva; status alterado.

### Módulo: Administração — Aplicativos

#### Tela: Lista de aplicativos (administrativa)

- **Objetivo:** gerenciar o catálogo.
- **Usuários que acessam:** Administrador.
- **Principais ações:** cadastrar; editar; ativar/desativar; excluir; importar; exportar CSV; acessar links e imagens.
- **Filtros:** status, categoria, busca.
- **Mensagens esperadas:** nenhum aplicativo encontrado; status alterado.

#### Tela: Formulário de aplicativo

- **Objetivo:** cadastrar ou editar aplicativo.
- **Usuários que acessam:** Administrador.
- **Principais campos:** nome, descrição, categorias (múltiplas), plataformas compatíveis (múltiplas), versão, desenvolvedor, data de atualização, tamanho, observações, links opcionais (YouTube, Google Drive), status.
- **Principais ações:** salvar; salvar e gerenciar imagens; salvar e gerenciar links.
- **Mensagens esperadas:** aplicativo salvo; campos obrigatórios pendentes.

#### Tela: Gestão de imagens do aplicativo

- **Objetivo:** gerenciar ícone, capa e galeria.
- **Usuários que acessam:** Administrador.
- **Principais ações:** enviar imagem; definir tipo e ordem; remover imagem.
- **Mensagens esperadas:** imagem enviada; tipo/tamanho inválido; imagem removida.

#### Tela: Gestão de links do aplicativo

- **Objetivo:** gerenciar links de download.
- **Usuários que acessam:** Administrador.
- **Principais ações:** cadastrar link; definir plataforma, método e URL; ativar/desativar; excluir.
- **Mensagens esperadas:** link salvo; URL inválida.

#### Tela: Importação em massa (CSV)

- **Objetivo:** importar aplicativos em lote.
- **Usuários que acessam:** Administrador.
- **Principais ações:** baixar modelo de CSV de referência; enviar arquivo CSV; visualizar relatório de erros por linha.
- **Formato do CSV de aplicativos (importação e exportação):** as colunas abaixo, na ordem indicada; a mesma estrutura é usada na exportação, permitindo a reimportação dos dados.

| Coluna | Obrigatória | Formato / valores |
| --- | --- | --- |
| `nome` | Sim | Texto |
| `descricao` | Sim | Texto |
| `versao` | Sim | Texto |
| `desenvolvedor` | Sim | Texto |
| `data_atualizacao` | Sim | Data `AAAA-MM-DD` |
| `tamanho_arquivo` | Não | Texto (ex.: "120 MB") |
| `observacoes` | Não | Texto |
| `status` | Não | `ativo` / `inativo` (padrão `ativo`) |
| `link_youtube` | Não | URL |
| `link_google_drive` | Não | URL |
| `categorias` | Sim | Nomes separados por `;` (valores válidos: TV Box; Fire Stick / Google TV; Computador; Mobile) |
| `plataformas` | Sim | Nomes separados por `;` |
| `links_download` | Não | Links separados por `|`; cada link no formato `plataforma;metodo;url`, com método em `aftv_news`, `ntdown` ou `direto` |

- **Regras de importação:** validação linha a linha; linha inválida é registrada no relatório de erros (com número da linha e motivo) e não é importada (transação por linha); dados válidos da linha são importados; o aplicativo é criado com o status da coluna (padrão `ativo`).
- **Limites:** imagens não fazem parte do CSV; após a importação, o administrador adiciona as imagens pela tela de gestão de imagens.
- **Mensagens esperadas:** importação concluída; N linhas importadas; N erros (com linha e motivo); arquivo inválido.

### Módulo: Administração — Usuários

#### Tela: Lista de usuários

- **Objetivo:** gerenciar acessos.
- **Usuários que acessam:** Administrador.
- **Principais ações:** criar; editar; ativar/desativar; redefinir senha; exportar CSV.
- **Filtros:** status, perfil, busca.
- **Mensagens esperadas:** nenhum usuário encontrado; status alterado.

#### Tela: Formulário de usuário

- **Objetivo:** criar ou editar usuário.
- **Usuários que acessam:** Administrador.
- **Principais campos:** nome, e-mail, perfil, status, senha (na criação).
- **Principais ações:** salvar; redefinir senha.
- **Mensagens esperadas:** usuário salvo; e-mail já cadastrado; senha redefinida (com troca obrigatória quando aplicável).

### Módulo: Administração — Relatórios

#### Tela: Dashboard com indicadores

- **Objetivo:** resumir o estado do sistema.
- **Usuários que acessam:** Administrador.
- **Principais informações exibidas:** quantidade de aplicativos; quantidade de usuários; aplicativos mais utilizados.
- **Mensagens esperadas:** carregamento dos indicadores.

#### Tela: Relatório de downloads

- **Objetivo:** acompanhar downloads.
- **Usuários que acessam:** Administrador.
- **Principais informações exibidas:** aplicativos mais baixados; histórico completo; downloads por usuário; downloads por período; downloads por plataforma; downloads por método.
- **Filtros:** período, plataforma, método, usuário, aplicativo.
- **Principais ações:** consultar; exportar CSV.
- **Mensagens esperadas:** nenhum dado para os filtros informados.

### Módulo: Administração — Configurações

#### Tela: Configurações globais

- **Objetivo:** ajustar parâmetros do sistema.
- **Usuários que acessam:** Administrador.
- **Principais campos:** nome do sistema, logo, tempo de sessão, e-mail de contato, limite de tentativas de login.
- **Principais ações:** salvar; alterar logo.
- **Mensagens esperadas:** configurações salvas; validação de e-mail; validação de valores numéricos.

### Módulo: Administração — Logs

#### Tela: Logs de erros

- **Objetivo:** consultar erros registrados para diagnóstico.
- **Usuários que acessam:** Administrador.
- **Principais ações:** visualizar logs; filtrar por nível e período; consultar detalhes (mensagem, arquivo, linha, URL, usuário e data/hora).
- **Mensagens esperadas:** nenhum log encontrado; acesso restrito.
- **Observação:** a consulta pode ser feita por interface interna mínima e/ou por acesso seguro aos arquivos em `storage/logs/`; o detalhe técnico fica no log e nunca é exibido ao usuário final.

---

## 13. Fluxos Funcionais

### Fluxo: Acesso ao sistema

- **Perfil que executa:** Usuário e Administrador.
- **Pré-condições:** usuário cadastrado e ativo.
- **Passo a passo:**
  1. O usuário acessa a tela de login.
  2. O usuário informa e-mail e senha.
  3. O sistema valida o usuário, a senha e o status.
  4. O sistema identifica o perfil e inicia a sessão.
  5. Se `deve_trocar_senha = 1`, o sistema redireciona para a tela de troca obrigatória de senha.
  6. O usuário acessa as funcionalidades disponíveis conforme o perfil.
- **Resultado esperado:** acesso liberado conforme o perfil.
- **Erros possíveis:** credenciais inválidas; conta inativa; bloqueio temporário por tentativas excedidas.
- **Regras de permissão:** apenas usuários autenticados acessam; rotas protegidas por middleware.
- **Logs ou auditoria:** atualização do contador de tentativas; bloqueio temporário registrado; último login atualizado.

### Fluxo: Troca obrigatória de senha (primeiro acesso)

- **Perfil que executa:** qualquer usuário com `deve_trocar_senha = 1` (em especial o primeiro administrador).
- **Pré-condições:** usuário autenticado com senha padrão/gerada.
- **Passo a passo:**
  1. Após o login, o sistema identifica `deve_trocar_senha = 1`.
  2. O sistema bloqueia o acesso às demais telas e exibe a tela de troca de senha.
  3. O usuário informa a senha atual (padrão), a nova senha e a confirmação.
  4. O sistema valida a senha atual e a nova senha.
  5. O sistema salva a nova senha e remove a flag `deve_trocar_senha`.
  6. O usuário é redirecionado para a área principal.
- **Resultado esperado:** o usuário passa a utilizar a senha própria.
- **Erros possíveis:** senha atual incorreta; nova senha não atende aos requisitos; nova senha igual à padrão.
- **Regras de permissão:** todos os perfis; não há opção de pular.
- **Logs ou auditoria:** auditoria de alteração do registro do usuário.

### Fluxo: Buscar e baixar aplicativo

- **Perfil que executa:** Usuário e Administrador.
- **Pré-condições:** usuário autenticado; aplicativo ativo com links cadastrados.
- **Passo a passo:**
  1. O usuário acessa a área de aplicativos.
  2. O usuário pesquisa ou navega pela lista.
  3. O usuário seleciona um aplicativo.
  4. O sistema exibe os detalhes.
  5. O usuário escolhe a plataforma.
  6. O sistema exibe os métodos de download disponíveis para a plataforma.
  7. O usuário seleciona um método.
  8. O sistema registra o download no histórico.
  9. O sistema direciona o usuário para o link externo.
- **Resultado esperado:** download registrado e link externo aberto.
- **Erros possíveis:** nenhum link para a plataforma escolhida; link inativo; falha de registro.
- **Regras de permissão:** todos os perfis autenticados; apenas links ativos são exibidos.
- **Logs ou auditoria:** novo registro em `downloads`.

### Fluxo: Recuperação de senha

- **Perfil que executa:** Usuário e Administrador.
- **Pré-condições:** e-mail cadastrado no sistema.
- **Passo a passo:**
  1. O usuário acessa a tela de recuperação de senha.
  2. O usuário informa o e-mail.
  3. O sistema envia as instruções por e-mail (mensagem genérica para o usuário).
  4. O usuário acessa o link recebido.
  5. O usuário informa e confirma a nova senha.
  6. O sistema atualiza a senha.
- **Resultado esperado:** o usuário volta a acessar com a nova senha.
- **Erros possíveis:** link expirado; senha não atende aos requisitos; falha no envio de e-mail.
- **Regras de permissão:** acesso público à recuperação.
- **Logs ou auditoria:** auditoria de alteração do registro do usuário.

### Fluxo: Cadastro de aplicativo pelo administrador

- **Perfil que executa:** Administrador.
- **Pré-condições:** usuário autenticado como administrador.
- **Passo a passo:**
  1. O administrador acessa a área administrativa.
  2. O administrador seleciona cadastro de aplicativo.
  3. O administrador informa os dados do aplicativo (nome, descrição, categorias, plataformas, versão, desenvolvedor, data de atualização, tamanho, observações, status).
  4. O administrador cadastra imagens (ícone, capa, galeria).
  5. O administrador cadastra links de download (plataforma, método, URL).
  6. O administrador salva as informações.
  7. O sistema disponibiliza o aplicativo conforme o status.
- **Resultado esperado:** aplicativo disponível no catálogo quando ativo.
- **Erros possíveis:** campos obrigatórios pendentes; URLs inválidas; imagens acima do limite.
- **Regras de permissão:** apenas administrador.
- **Logs ou auditoria:** auditoria de criação do aplicativo e registros relacionados.

### Fluxo: Relato de problema

- **Perfil que executa:** Usuário (envio) e Administrador (gestão).
- **Pré-condições:** usuário autenticado; aplicativo existente.
- **Passo a passo:**
  1. O usuário acessa um aplicativo.
  2. O usuário informa um problema encontrado.
  3. O sistema registra o relato com status "Aberto".
  4. O administrador visualiza o problema.
  5. O administrador responde ou altera o status (Em análise, Resolvido).
  6. O usuário acompanha o status e a resposta.
- **Resultado esperado:** problema acompanhado até a resolução.
- **Erros possíveis:** descrição obrigatória ausente; aplicativo inexistente.
- **Regras de permissão:** usuário envia e visualiza os próprios relatos; administrador gerencia todos.
- **Logs ou auditoria:** auditoria de criação e alteração do relato.

### Fluxo: Importação em massa (CSV)

- **Perfil que executa:** Administrador.
- **Pré-condições:** usuário autenticado como administrador; arquivo CSV válido.
- **Passo a passo:**
  1. O administrador acessa a área de importação.
  2. O administrador pode baixar o modelo de CSV de referência.
  3. O administrador seleciona o arquivo CSV.
  4. O sistema processa linha a linha, validando todos os campos do formulário (nome, descrição, versão, desenvolvedor, data de atualização, categorias, plataformas, links de download e demais).
  5. O sistema importa os dados válidos e gera relatório de erros por linha, quando houver.
- **Resultado esperado:** aplicativos importados; erros detalhados por linha.
- **Erros possíveis:** arquivo mal formatado; linhas com dados inválidos.
- **Regras de permissão:** apenas administrador.
- **Logs ou auditoria:** auditoria da importação (registro administrativo importante).

### Fluxo: Exportação (CSV)

- **Perfil que executa:** Administrador.
- **Pré-condições:** usuário autenticado como administrador.
- **Passo a passo:**
  1. O administrador acessa o relatório ou listagem.
  2. O administrador aplica os filtros desejados.
  3. O administrador aciona a exportação.
  4. O sistema gera o CSV com os mesmos dados visíveis na tela.
- **Resultado esperado:** arquivo CSV baixado.
- **Erros possíveis:** nenhum dado para os filtros.
- **Regras de permissão:** apenas administrador.
- **Logs ou auditoria:** não obrigatório para a primeira versão.

---

## 14. Validações e Regras de Negócio

### Módulo: Acesso e usuários

- **Campos obrigatórios:** e-mail e senha no login; nome, e-mail, perfil e status no cadastro de usuário.
- **Formatos válidos:** e-mail válido; senha com no mínimo 8 caracteres.
- **Limites:** limite de tentativas de login configurável; bloqueio temporário fixo de 15 minutos após exceder.
- **Bloqueios:** conta inativa não acessa; usuário desativado não faz login.
- **Regras de status:** usuário Ativo/Inativo.
- **Regras de alteração:** perfil e status alterados apenas por administrador; nome e senha alteráveis pelo próprio usuário.
- **Regras de exclusão:** soft delete; exclusão definitiva apenas com confirmação explícita.
- **Mensagens de erro esperadas:** "Credenciais inválidas."; "Conta inativa."; "Acesso bloqueado temporariamente. Tente novamente mais tarde."; "E-mail já cadastrado."
- **Comportamentos especiais:** senha padrão exige troca obrigatória no primeiro acesso; a nova senha não pode ser igual à senha padrão atual.

### Módulo: Aplicativos

- **Campos obrigatórios:** nome, descrição, versão, desenvolvedor, data de atualização, pelo menos uma categoria e pelo menos uma plataforma compatível.
- **Formatos válidos:** URL válida nos links; data válida em `data_atualizacao`.
- **Limites:** imagens até aproximadamente 5 MB; tipos JPG, PNG e WebP.
- **Bloqueios:** apenas administrador cadastra e altera.
- **Regras de status:** Ativo/Inativo; apenas aplicativos ativos aparecem no catálogo; aplicativos inativos não são removidos do histórico.
- **Regras de alteração:** alterações administrativas importantes auditadas.
- **Regras de exclusão:** soft delete; exclusão definitiva apenas com confirmação explícita.
- **Mensagens de erro esperadas:** "Preencha os campos obrigatórios."; "URL inválida."; "Selecione ao menos uma categoria."; "Selecione ao menos uma plataforma."
- **Comportamentos especiais:** múltiplas categorias; múltiplos links do mesmo método; links de demonstração (YouTube e Google Drive) opcionais; descrição aceita formatação Markdown leve (parágrafos, negrito, listas).

### Módulo: Downloads

- **Regras:** o sistema não armazena arquivos de aplicativos; downloads usam somente links cadastrados pelo administrador; cada download gera histórico; o registro ocorre antes do redirecionamento.
- **Bloqueios:** apenas métodos de download ativos e da plataforma escolhida são exibidos.
- **Mensagens de erro esperadas:** "Nenhum método de download disponível para esta plataforma."
- **Comportamentos especiais:** falha de registro impede o redirecionamento com mensagem segura.

### Módulo: Relatos de problemas

- **Campos obrigatórios:** aplicativo e descrição.
- **Regras de status:** Aberto → Em análise → Resolvido (sequência).
- **Regras de alteração:** resposta e status alterados apenas pelo administrador; o usuário pode complementar a descrição do próprio relato apenas enquanto o status for "Aberto".
- **Mensagens de erro esperadas:** "A descrição do problema é obrigatória."
- **Comportamentos especiais:** o usuário visualiza apenas seus próprios relatos.

### Módulo: Importação e exportação

- **Regras:** apenas administrador; CSV com validação linha a linha; relatório de erros por linha ao final; linha inválida não é importada (transação por linha).
- **Formato de importação/exportação de aplicativos:** colunas conforme a tela "Importação em massa (CSV)" da seção 12; categorias e plataformas por nomes separados por `;`; links de download no formato `plataforma;metodo;url` separados por `|`; `data_atualizacao` em `AAAA-MM-DD`.
- **Obrigatórios na importação:** nome, descrição, versão, desenvolvedor, `data_atualizacao`, pelo menos uma categoria e pelo menos uma plataforma.
- **Validações da importação:** categorias e plataformas devem corresponder aos valores fixos; método de link deve ser `aftv_news`, `ntdown` ou `direto`; URLs dos links devem ser válidas; `status` deve ser `ativo` ou `inativo`.
- **Exportação:** o CSV respeita os filtros e permissões da tela; aplicativos, usuários e histórico de downloads exportam todos os campos dos respectivos formulários; a exportação de usuários nunca inclui senha ou hash.
- **Mensagens de erro esperadas:** "Arquivo inválido."; "Erro na linha N: motivo."

### Módulo: Configurações globais

- **Campos obrigatórios:** nome do sistema e e-mail de contato.
- **Formatos válidos:** e-mail válido; valores numéricos positivos para tempo de sessão e limite de tentativas.
- **Regras:** apenas administrador altera; valor ausente usa fallback.
- **Mensagens de erro esperadas:** "E-mail de contato inválido."; "Informe um valor numérico válido."

---

## 15. Autenticação e Sessão

- **Tipo de autenticação:** e-mail e senha, com hash seguro da senha.
- **Fluxo de login:** usuário informa e-mail e senha; o sistema valida existência, status e credenciais; inicia a sessão; identifica o perfil; redireciona conforme o perfil e a necessidade de troca de senha.
- **Fluxo de logout:** encerra a sessão e redireciona para o login.
- **Recuperação de acesso:** por e-mail, com link de redefinição de senha.
- **Bloqueio por tentativas:** após o limite configurado de tentativas de login inválidas, o acesso é bloqueado temporariamente por 15 minutos; o bloqueio é registrado no registro do usuário.
- **Tempo de sessão:** definido pela configuração global `tempo_sessao`; após expirar, o usuário é direcionado ao login.
- **Proteção de rotas:** rotas protegidas por middleware de autenticação; rotas administrativas protegidas por middleware de perfil (administrador).
- **Comportamento para usuário sem permissão:** acesso negado com mensagem e bloqueio da ação; usuário não autenticado é redirecionado ao login.
- **Troca obrigatória de senha:** usuários com `deve_trocar_senha = 1` são redirecionados para a tela de troca obrigatória; o acesso às demais telas fica bloqueado até a troca.

---

## 16. Controle de Acesso

- **Papéis:** Usuário e Administrador (sem perfis intermediários).
- **Permissões:** conforme a matriz da seção 8.
- **Matriz de acesso:** a matriz de permissões (seção 8) deve ser implementada como regra efetiva.
- **Menus por perfil:** o menu exibe apenas as opções permitidas para o perfil.
- **Telas bloqueadas:** telas administrativas bloqueadas para Usuário.
- **Ações protegidas:** cadastro/edição de aplicativos, links e imagens; gestão de usuários; importação/exportação; relatórios; configurações; gestão de relatos.
- **Validação no backend:** a verificação de permissão ocorre no backend (controllers/middleware), não apenas na interface.
- **Mensagens para acesso negado:** mensagem segura e objetiva, sem expor detalhes técnicos.

---

## 17. Auditoria e Histórico

- **Registros auditados:** usuários, aplicativos, categorias, plataformas, links de download, imagens, relatos de problemas e configurações globais.
- **Ações registradas:** criação e alteração.
- **Campos mínimos:** `created_at`, `created_by`, `updated_at` e `updated_by` (quando aplicável).
- **Quem pode visualizar:** o administrador, quando houver exibição de auditoria na interface.
- **Como a auditoria aparece nos CRUDs:** campos de "criado por", "criado em", "atualizado por" e "atualizado em" exibidos nas telas administrativas de consulta.
- **Regras de retenção:** não definidas para a primeira versão; os dados são preservados nos registros.
- **Observação:** a auditoria é básica (campos nos registros principais), sem tabela separada de trilha de auditoria na primeira versão.

---

## 18. Soft Delete e Exclusões

- **Entidades com soft delete:** usuários, aplicativos, categorias, plataformas, links de download, imagens de aplicativos, relatos de problemas e configurações globais.
- **Entidades sem soft delete:** histórico de downloads (registro imutável de ações).
- **Quem pode excluir:** apenas o administrador.
- **Quem pode restaurar:** apenas o administrador, quando a interface oferecer restauração.
- **Quem pode excluir definitivamente:** apenas o administrador, mediante confirmação explícita.
- **Como registros excluídos aparecem:** não aparecem nas listagens padrão; permanecem no histórico e nos vínculos.
- **Filtros necessários:** filtros administrativos para visualizar/restaurar excluídos, quando a interface oferecer.
- **Cuidados contra exclusão indevida:** exclusão de registros importantes exige confirmação; exclusão definitiva não é padrão; registros de histórico não são excluídos.

---

## 19. Logs

### Log de erros

- **Quais erros serão registrados:** exceções não tratadas, erros de validação internos, falhas de conexão com o banco, erros de processamento (importação, envio de e-mail) e demais erros capturados pelo tratamento de erros.
- **Informações gravadas:** nível (error, warning, critical), mensagem, arquivo, linha, URL da requisição, usuário (quando aplicável) e data/hora.
- **Mensagens seguras para o usuário:** o usuário vê apenas mensagem genérica e segura (ex.: "Ocorreu um erro inesperado. Tente novamente."); o detalhe técnico fica no log.
- **Quem pode consultar:** o administrador, por interface interna protegida e/ou acesso ao storage via meios seguros.
- **Onde será armazenado:** tabela `logs_erros` no banco de dados e arquivo em `storage/logs/` (contingência).
- **Como os logs serão protegidos:** arquivos em `storage/logs/` ficam fora da pasta pública; a consulta exige autenticação e permissão administrativa.
- **Contingência em arquivo:** quando o banco de dados estiver indisponível, a conexão falhar, o erro impedir o registro em banco ou ocorrer falha crítica antes da inicialização completa, o log deve ser gravado em arquivo (log nativo do Laravel/Monolog em `storage/logs/`). O arquivo fica fora da pasta pública, protegido contra acesso direto pela web.

### Log de segurança

- **Status:** não faz parte da primeira versão (não confirmado).
- **Eventos de segurança tratados por outros mecanismos:** login inválido e bloqueio por tentativas são controlados pelo fluxo de autenticação (contador de tentativas e bloqueio temporário); alterações administrativas importantes e exclusões são registradas pela auditoria básica.
- Não deve ser criada estrutura de log de segurança dedicada nesta versão.

---

## 20. Configurações Globais

### Configurações previstas

| Configuração | Valor padrão sugerido | Quem altera | Impacto |
| --- | --- | --- | --- |
| `nome_sistema` | "HUB de Aplicativos" | Administrador | Nome exibido na interface e no cabeçalho |
| `logo` | logo padrão da instalação (arquivo `docs/logo.png`, copiado para a pasta de assets na construção) | Administrador | Imagem exibida no cabeçalho |
| `tempo_sessao` | ex.: 60 minutos | Administrador | Duração da sessão autenticada |
| `email_contato` | e-mail da organização | Administrador | E-mail de contato exibido/exibido em mensagens |
| `limite_tentativas_login` | ex.: 5 | Administrador | Quantidade de tentativas antes do bloqueio |

### Regras

- Apenas o administrador altera as configurações.
- Cada configuração tem validação própria (e-mail válido, valores numéricos positivos, arquivo de imagem válido para o logo).
- **Fallback:** quando uma configuração está ausente, o sistema usa o valor padrão definido em código; isso evita falhas por chave inexistente.
- O impacto de cada configuração é imediato após o salvamento.

### Estratégia de configuração técnica do projeto

- **Sem credenciais no `.env`:** o arquivo `.env` pode conter apenas valores não sensíveis do framework (ex.: `APP_KEY`, `APP_DEBUG`, `APP_URL`). Credenciais e parâmetros técnicos sensíveis (banco de dados e SMTP) não devem ser armazenados em `.env`, pois um erro de configuração do servidor pode expor o conteúdo como texto no navegador; esses dados ficam obrigatoriamente em `config/config.php`.
- **Arquivo de configuração em código:** usar `config/config.php` (ou `config/configuracoes.php`) dentro do `[Diretório do Projeto - Repositório]`, preferencialmente na pasta `config/`.
- **Conteúdo do arquivo de configuração:**
  - dados de conexão com o banco de dados (host, porta, banco, usuário, senha);
  - credenciais SMTP (host, porta, usuário, senha, criptografia, remetente);
  - flags de ativação de logs;
  - parâmetros técnicos internos (fuso horário, URL base, limites técnicos);
  - valores padrão das configurações globais não editáveis pela interface.
- **Acesso ao arquivo:** apenas por carregamento interno do código (`require`, `include`, autoload ou mecanismo equivalente da stack), nunca por URL.
- **Proteção:** o arquivo de configuração e a pasta `config/` não podem ser acessados diretamente pelo navegador. Em servidores Apache pode haver proteção adicional por `.htaccess`, mas a aplicação não deve depender somente disso: o acesso público deve passar pelo `public/index.php`, e arquivos internos não devem ser referenciados por links diretos.

---

## 21. Uploads, Anexos e Arquivos

- **Onde serão usados:** ícone, capa e galeria de imagens dos aplicativos; logo do sistema.
- **Tipos permitidos:** JPG, PNG e WebP.
- **Tamanho máximo:** aproximadamente 5 MB por arquivo.
- **Quem envia:** exclusivamente administradores.
- **Local lógico de armazenamento:** storage protegido (`storage/`), fora da pasta pública; caminhos controlados por tabela de imagens.
- **Permissões:** envio e exclusão apenas por administrador; leitura por usuários autenticados via exibição na interface.
- **Validações:**
  - extensão permitida;
  - tipo real do arquivo (validação do conteúdo, não apenas da extensão);
  - tamanho máximo;
  - tipo de uso (ícone, capa ou galeria) e ordem de exibição.
- **Regras de visualização:** as imagens são servidas via controller, sem exposição pública direta dos arquivos em storage.
- **Regras de download:** não se aplica; as imagens são apenas exibidas.
- **Regras de exclusão:** soft delete do registro de imagem; exclusão definitiva apenas com confirmação explícita; a remoção do registro não deve quebrar exibições históricas.
- **Preservação:** registros vinculados a auditoria ou histórico devem preservar referências coerentes.
- **Riscos de segurança:** upload de arquivos maliciosos disfarçados; acesso direto indevido a arquivos em storage; estouro de tamanho.
- **Proteção contra acesso direto indevido:** storage fora da pasta pública; acesso somente via controller autenticado; validação de extensão e tipo real do arquivo.

---

## 22. Relatórios, Consultas e Exportações

### Relatórios e consultas administrativas

- **Objetivo:** fornecer informações para acompanhamento administrativo.
- **Consultas previstas:**
  - aplicativos mais baixados (ranking, baseado na quantidade total de downloads);
  - histórico completo de downloads;
  - downloads por usuário;
  - downloads por período;
  - downloads por plataforma;
  - downloads por método;
  - indicadores gerais: quantidade de aplicativos, quantidade de usuários e aplicativos mais utilizados.
- **Filtros:**
  - obrigatórios: nenhum (todos podem ser opcionais para facilitar a consulta inicial);
  - opcionais: período, plataforma, método de download, usuário, aplicativo e status.
- **Colunas:** conforme o relatório (ex.: aplicativo, usuário, plataforma, método, data/hora).
- **Permissões:** apenas administrador.
- **Formatos de exportação:** CSV (aplicativos, usuários e histórico de downloads), com todos os campos dos respectivos formulários; imagens não são exportadas em CSV; a exportação de usuários nunca inclui senha ou hash.
- **Consistência entre tela e arquivo exportado:** o CSV deve conter exatamente os dados exibidos na tela, respeitando os mesmos filtros e permissões; a exportação de aplicativos usa o mesmo formato do CSV de importação, permitindo a reimportação dos dados.
- **Regras de segurança:** dados exportados limitados ao que o perfil pode visualizar; apenas administrador exporta.
- **Índices necessários:** os índices da tabela `downloads` (aplicativo, usuário, plataforma, método, `realizado_em`) e índices de listagem (status, nome) garantem desempenho nas consultas, listagens e rankings.

---

## 23. APIs e Integrações Externas

Não fazem parte da primeira versão. O sistema não expõe APIs e não possui integrações externas nesta versão. Não deve ser implementada nenhuma API ou integração além do escopo definido.

---

## 24. Segurança Funcional

- **Proteção de rotas:** todas as rotas protegidas por autenticação, exceto login, recuperação e redefinição de senha; rotas administrativas protegidas por perfil.
- **Validação de permissões no backend:** a verificação de perfil é feita no backend, nunca apenas escondendo elementos da interface.
- **Proteção contra acesso indevido:** pastas internas, arquivo de configuração, migrations e storage protegidos contra acesso direto por URL; acesso concentrado no `public/index.php`.
- **Cuidado com dados sensíveis:** credenciais em `config/config.php` (sem `.env`); senhas com hash; dados de conexão e SMTP nunca exibidos na interface.
- **Cuidado com mensagens de erro:** mensagens exibidas ao usuário são genéricas e seguras; detalhes técnicos vão para os logs.
- **Proteção de uploads:** validação de extensão e tipo real, tamanho máximo, armazenamento protegido e acesso via controller.
- **Proteção de exportações:** apenas administrador; CSV consistente com filtros e permissões.
- **Registro de eventos sensíveis:** criação/edição dos registros principais auditada; tentativas de login e bloqueio controlados.
- **Controle de sessão:** tempo de sessão configurável; limite de tentativas de login; bloqueio temporário.
- **Revisão de segurança recomendada:** ao final da implementação, realizar revisão de segurança antes da publicação, cobrindo rotas, uploads, mensagens de erro e proteção de arquivos internos.

---

## 25. Organização Sugerida da Implementação

A implementação deve ser dividida em etapas pequenas, progressivas e testáveis. O projeto será criado inicialmente em ambiente local (normalmente XAMPP), dentro de `[Diretório do Projeto - Repositório]` (que pode estar em `htdocs/nome-do-projeto/`).

1. Preparação do `[Diretório do Projeto - Repositório]` (criação do projeto Laravel e instalação das dependências via Composer).
2. Criação da estrutura inicial de pastas (controllers, models, views, services, migrations, etc.).
3. Configuração inicial do projeto (framework, Tailwind, autenticação base).
4. Criação do arquivo de configuração em código (`config/config.php`), sem uso de `.env`, com credenciais e parâmetros técnicos.
5. Proteção de pastas internas contra acesso direto pelo navegador (entrada única via `public/index.php` e proteção adicional quando aplicável).
6. Estrutura arquitetural MVC (organização de controllers, models, views e services).
7. Banco de dados (criação do banco no MySQL local).
8. Criação da estrutura de migrations (`database/migrations/`).
9. Criação das migrations de tabelas, campos, índices e constraints.
10. Definição do mecanismo de controle de migrations executadas (tabela `migrations` do Laravel).
11. Seeders: primeiro administrador (senha padrão + troca obrigatória), categorias fixas e plataformas fixas.
12. Autenticação (login, logout, sessão, bloqueio por tentativas, troca obrigatória de senha no primeiro acesso).
13. Recuperação de senha por e-mail (SMTP configurado no arquivo de configuração em código).
14. Controle de acesso (middleware por perfil, rotas protegidas, menus por perfil).
15. Recursos estruturais (auditoria básica, soft delete, log de erros com contingência em arquivo, configurações globais).
16. Entidades principais (models e relacionamentos Eloquent).
17. CRUDs: usuários, aplicativos, links de download, imagens, relatos de problemas e configurações globais.
18. Catálogo público: listagem, pesquisa, ordenação (alfabética e ranking) e página de detalhes.
19. Fluxo de download com registro de histórico.
20. Relatórios e consultas (dashboard e relatório de downloads), com índices adequados.
21. Exportações CSV (aplicativos, usuários e histórico de downloads), com todos os campos dos formulários.
22. Importação em massa CSV de aplicativos com modelo de referência, validação linha a linha e relatório de erros por linha.
23. Logs e contingência (verificação de gravação em banco e em arquivo).
24. Revisão de segurança (rotas, uploads, mensagens de erro, proteção de arquivos internos).
25. Revisão de qualidade (testes dos fluxos principais e critérios de aceitação).
26. Preparação da entrega (verificação dos critérios da seção 26 e documentação da instalação).

---

## 26. Critérios de Aceitação Técnica e Funcional

O sistema será considerado pronto quando:

- Funcionalidades principais implementadas: autenticação, catálogo, detalhes, downloads com histórico, relatos, gestão de usuários e aplicativos, importação/exportação, relatórios e configurações globais.
- Arquitetura MVC definida respeitada, com separação clara de responsabilidades (Models, Views, Controllers).
- Perfil de Usuário e de Administrador com permissões respeitadas em todas as rotas e ações.
- Validações funcionando (campos obrigatórios, formatos, limites, bloqueios).
- Banco de dados coerente com o modelo proposto.
- Índices criados para consultas críticas (histórico de downloads, rankings e listagens).
- Logs de erros funcionando, com contingência em arquivo quando o banco estiver indisponível.
- Auditoria básica funcionando nos registros principais.
- Soft delete funcionando nas entidades aplicáveis, com exclusão definitiva apenas mediante confirmação explícita.
- Telas aderentes ao `docs/DESIGN.md` (tema "Cinematic Noir").
- Erros tratados de forma segura, com mensagens genéricas para o usuário.
- Ausência de funcionalidades inventadas fora deste FSD.
- Revisão de segurança concluída (rotas, uploads, mensagens de erro, arquivos internos).
- Revisão de qualidade concluída (fluxos principais validados).
- Estrutura do projeto organizada a partir do `[Diretório do Projeto - Repositório]`, sem dependência de nomes fixos como `public_html`, `public`, `htdocs` ou `www`.
- Arquivo de configuração em código criado e protegido, sem uso de `.env` para credenciais.
- Credenciais sensíveis não expostas em arquivos acessíveis diretamente pelo navegador.
- Pastas internas protegidas contra acesso direto por URL.
- Migrations criadas para a estrutura do banco de dados.
- Migrations contemplando tabelas, campos, índices e constraints necessários.
- Mecanismo definido para evitar execução duplicada de migrations (tabela `migrations` do Laravel).
- Migrations não acessíveis diretamente pelo navegador.
- Execução de migrations feita por meio controlado e seguro (linha de comando).
- Seed de primeiro administrador com senha padrão fixa e troca obrigatória de senha no primeiro acesso funcionando.
- Categorias e plataformas fixas criadas pelo seed.
- Cada download gera registro no histórico antes do redirecionamento.
- Exportações CSV consistentes com os filtros e permissões da tela, com todos os campos dos formulários (aplicativos, usuários e histórico de downloads).
- Importação CSV de aplicativos funcional, com modelo de referência, validação linha a linha e relatório de erros por linha; linha inválida não é importada.

---

## 27. Pontos Pendentes e Decisões Futuras

- **Importação de outras informações administrativas:** a importação em massa da primeira versão contempla apenas **aplicativos via CSV** (com todos os campos do formulário). A importação de outras informações administrativas não está definida e será tratada em decisão futura; não bloqueia a codificação.
- **Restauração de registros excluídos:** a interface de restauração de registros com soft delete pode ser mínima na primeira versão; a preservação dos dados é garantida, mas a restauração pela interface pode ser adicionada em evolução futura.
- **Envio de e-mail de contato em relatos:** o e-mail de contato configurado pode ser usado futuramente para notificações; não é obrigatório na primeira versão.

Fora os itens acima, **não foram identificadas pendências para iniciar a codificação com base neste FSD.**

---

## 28. Conclusão

Este FSD está **pronto para orientar uma IA codificadora** na implementação do HUB de Aplicativos. Ele consolida as decisões funcionais, técnicas e de dados necessárias, de forma autossuficiente, sem depender de documentos ou conversas anteriores.

Para a implementação, devem ser entregues à IA codificadora os seguintes documentos:

- `docs/FSD.md`;
- `docs/DESIGN.md`.

Nenhum outro documento é necessário para a implementação.
