# DOCUMENTO DE REQUISITOS DO PRODUTO (PRD)

# HUB de Aplicativos — Documento de Requisitos do Produto

**Nome provisório do sistema:** HUB de Aplicativos
*(Nome poderá ser alterado posteriormente.)*

---

# 1. Visão Geral do Produto

## Descrição resumida

O HUB de Aplicativos será um sistema web criado para centralizar, organizar e disponibilizar links de download de aplicativos já hospedados externamente.

O sistema funcionará como um catálogo interno de aplicativos, permitindo que usuários autenticados encontrem aplicativos disponíveis, visualizem informações, escolham a plataforma desejada e acessem os meios de download cadastrados.

O sistema não armazenará os arquivos dos aplicativos. Ele funcionará como uma central organizada de acesso aos links de distribuição.

## Público principal

O sistema será utilizado por:

* usuários autenticados pertencentes a uma organização;
* administradores responsáveis pela manutenção do catálogo e gerenciamento dos acessos.

## Principal benefício esperado

Criar um ponto único, organizado e controlado para acesso aos aplicativos, reduzindo a dispersão de links e facilitando que usuários encontrem e baixem o aplicativo correto.

## Contexto geral de uso

O HUB será utilizado em um ambiente organizacional onde existe necessidade de distribuir aplicativos para diferentes plataformas:

* TV Box;
* Fire Stick / Google TV;
* Computador;
* Mobile.

Os aplicativos poderão possuir diferentes formas de download:

* AFTV News Downloader;
* NTDOWN;
* link direto para download.

---

# 2. Problema que o Sistema Resolve

Atualmente, os links de aplicativos podem ficar espalhados em diferentes locais, dificultando o acesso organizado pelos usuários.

O sistema pretende reduzir problemas como:

* dificuldade para localizar aplicativos disponíveis;
* perda de tempo procurando links corretos;
* usuários acessando versões ou links inadequados;
* falta de organização do catálogo;
* ausência de controle sobre quais aplicativos estão disponíveis;
* falta de histórico sobre utilização dos aplicativos;
* dificuldade para identificar problemas encontrados pelos usuários;
* dificuldade administrativa para acompanhar downloads e alterações.

O HUB centralizará essas informações em um único ambiente controlado.

---

# 3. Objetivos do Sistema

## Objetivo principal

Centralizar e organizar o acesso aos aplicativos disponíveis em uma organização, oferecendo uma experiência simples para consulta e download.

## Objetivos específicos

* Disponibilizar um catálogo organizado de aplicativos.
* Permitir pesquisa rápida por aplicativos.
* Organizar aplicativos por plataformas.
* Facilitar a escolha do método correto de download.
* Registrar histórico de downloads realizados.
* Permitir controle administrativo do catálogo.
* Permitir gerenciamento de usuários.
* Permitir que usuários informem problemas encontrados.
* Fornecer informações para acompanhamento administrativo.

---

# 4. Personas e Perfis de Usuário

| Perfil        | Descrição simples                                                                      | Principais ações no sistema                                                                                                       | Permissões básicas                                                               |
| ------------- | -------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- |
| Usuário       | Pessoa pertencente à organização que utiliza o HUB para encontrar e baixar aplicativos | Pesquisar aplicativos, visualizar detalhes, escolher plataforma, realizar downloads, informar problemas, atualizar dados pessoais | Visualizar aplicativos, realizar downloads, enviar relatos, alterar nome e senha |
| Administrador | Responsável pela gestão do HUB e manutenção do catálogo                                | Gerenciar aplicativos, usuários, links, relatórios, importações, exportações e suporte                                            | Controle administrativo completo conforme regras definidas                       |

---

# 5. Escopo da Primeira Versão

## 5.1 Controle de acesso e usuários

### Login e autenticação

Permitir que usuários autenticados acessem o HUB.

**Usuários envolvidos:**

* Usuário;
* Administrador.

**Problema resolvido:**
Controlar quem pode acessar os aplicativos disponíveis.

**Regras definidas:**

* Apenas usuários autenticados podem acessar o sistema.
* Existem dois perfis principais:

  * Usuário;
  * Administrador.

---

### Gerenciamento de usuários

Permitir ao administrador:

* criar usuários;
* criar administradores;
* ativar ou desativar usuários;
* redefinir senha de usuários.

Usuários poderão:

* alterar nome;
* alterar senha;
* recuperar senha por e-mail.

---

# 5.2 Catálogo de aplicativos

## Cadastro de aplicativos

Permitir ao administrador cadastrar aplicativos.

Informações previstas:

* nome;
* descrição;
* categoria;
* plataforma;
* versão disponível;
* desenvolvedor;
* data de atualização;
* tamanho do arquivo;
* observações;
* imagens;
* links de download.

---

## Organização por categorias

As categorias serão fixas:

* TV Box;
* Fire Stick / Google TV;
* Computador;
* Mobile.

Um aplicativo poderá pertencer a mais de uma categoria.

---

## Pesquisa e navegação

Usuários poderão:

* visualizar lista de aplicativos;
* pesquisar aplicativos;
* ordenar resultados.

Ordenações definidas:

* Alfabética A-Z;
* Numérica 1-10.

---

# 5.3 Página de detalhes dos aplicativos

Cada aplicativo terá uma área de detalhes contendo:

* nome;
* descrição formatada;
* ícone;
* banner/capa;
* galeria de imagens;
* versão disponível;
* desenvolvedor;
* data de atualização;
* tamanho do arquivo;
* plataformas compatíveis;
* observações.

Também poderá conter links opcionais de demonstração:

* YouTube;
* Google Drive.

---

# 5.4 Downloads

O usuário poderá:

1. acessar um aplicativo;
2. escolher a plataforma;
3. visualizar os métodos de download disponíveis.

Métodos suportados:

* AFTV News Downloader;
* NTDOWN;
* Download direto.

O sistema deverá registrar cada download realizado.

---

# 5.5 Histórico de downloads

O sistema deverá manter histórico contendo:

* usuário;
* aplicativo;
* data;
* hora;
* plataforma;
* tipo de download utilizado.

---

# 5.6 Administração do catálogo

O administrador poderá:

* cadastrar aplicativos individualmente;
* importar aplicativos em massa;
* editar aplicativos;
* ativar ou desativar aplicativos;
* atualizar informações;
* gerenciar links.

---

# 5.7 Área de problemas e suporte

Usuários poderão registrar problemas relacionados aos aplicativos.

Informações registradas:

* aplicativo;
* descrição do problema;
* usuário;
* data;
* status.

Administrador poderá:

* visualizar relatos;
* responder;
* alterar status.

---

# 5.8 Importação e exportação

Administrador poderá:

## Importar

* aplicativos;
* informações administrativas.

## Exportar

* usuários;
* aplicativos;
* histórico de downloads.

---

# 6. Funcionalidades Fora de Escopo

As funcionalidades abaixo não fazem parte da primeira versão:

| Funcionalidade                          | Motivo                                                     |
| --------------------------------------- | ---------------------------------------------------------- |
| Armazenamento de APKs dentro do sistema | O sistema trabalhará apenas com links externos cadastrados |
| Upload direto de aplicativos            | Não foi definido como necessário                           |
| Mural de avisos/notícias                | Retirado do escopo                                         |
| Banner rotativo                         | Retirado do escopo                                         |
| Favoritos por usuário                   | Não aprovado para primeira versão                          |
| Avaliação por estrelas                  | O foco será suporte por problemas                          |
| Comentários públicos entre usuários     | Evitar transformar o HUB em rede social                    |
| Aplicativo mobile próprio               | Fora do objetivo inicial                                   |
| Sistema multiempresa                    | Primeira versão será para uma organização                  |
| Integrações externas adicionais         | Não definidas                                              |

---

# 7. Regras de Negócio

## Usuários e acesso

1. Apenas usuários autenticados podem acessar o HUB.

2. Existem dois perfis:

   * Usuário;
   * Administrador.

3. Administradores podem criar outros administradores.

4. Usuários podem ser ativados ou desativados.

---

## Aplicativos

5. Apenas administradores podem cadastrar e alterar aplicativos.

6. Aplicativos possuem status:

   * Ativo;
   * Inativo.

7. Aplicativos inativos não devem ser removidos do histórico.

8. Um aplicativo pode pertencer a múltiplas categorias.

9. Categorias disponíveis:

* TV Box;
* Fire Stick / Google TV;
* Computador;
* Mobile.

---

## Downloads

10. O sistema não armazena arquivos APK.

11. Downloads utilizam somente links cadastrados pelo administrador.

12. Cada download deve gerar histórico.

13. O histórico deve registrar usuário, data, hora, aplicativo, plataforma e tipo de download.

---

## Administração

14. Apenas administradores podem importar e exportar dados.

15. Administradores podem redefinir senhas.

16. Alterações administrativas importantes devem possuir registro de auditoria.

---

## Suporte

17. Problemas enviados pelos usuários devem estar associados a um aplicativo.

18. Administradores podem responder e alterar o status dos relatos.

---

# 8. Informações que o Sistema Precisa Controlar

| Informação               | Para que serve no sistema            | Observações importantes                           |
| ------------------------ | ------------------------------------ | ------------------------------------------------- |
| Usuários                 | Controlar acesso ao sistema          | Possuem perfil e status                           |
| Perfis de acesso         | Definir permissões                   | Usuário e Administrador                           |
| Aplicativos              | Representar itens disponíveis no HUB | Cadastro principal do sistema                     |
| Categorias               | Organizar aplicativos                | Categorias fixas                                  |
| Plataformas              | Indicar compatibilidade              | TV Box, Fire Stick/Google TV, Computador e Mobile |
| Links de download        | Permitir acesso aos aplicativos      | AFTV News Downloader, NTDOWN e download direto    |
| Imagens dos aplicativos  | Melhorar apresentação                | Ícone, capa e galeria                             |
| Informações técnicas     | Orientar usuários                    | Versão, desenvolvedor, atualização e tamanho      |
| Histórico de downloads   | Acompanhar utilização                | Registra usuário e ação realizada                 |
| Relatos de problemas     | Permitir suporte                     | Vinculados aos aplicativos                        |
| Auditoria administrativa | Controlar alterações                 | Registra ações importantes                        |

---

# 9. Fluxos Principais de Uso

# Fluxo: Acesso ao sistema

1. O usuário acessa o HUB.
2. O usuário informa seus dados de acesso.
3. O sistema valida o usuário.
4. O sistema identifica o perfil.
5. O usuário acessa as funcionalidades disponíveis.

---

# Fluxo: Buscar e baixar aplicativo

1. O usuário acessa a área de aplicativos.
2. O usuário pesquisa ou navega pela lista.
3. O usuário seleciona um aplicativo.
4. O sistema exibe os detalhes.
5. O usuário escolhe a plataforma.
6. O sistema exibe os métodos de download disponíveis.
7. O usuário seleciona uma opção.
8. O sistema registra o download.
9. O usuário acessa o link externo.

---

# Fluxo: Cadastro de aplicativo pelo administrador

1. O administrador acessa a área administrativa.
2. O administrador seleciona cadastro de aplicativo.
3. O administrador informa os dados do aplicativo.
4. O administrador cadastra links de download.
5. O administrador salva as informações.
6. O sistema disponibiliza o aplicativo conforme regras de publicação.

---

# Fluxo: Relato de problema

1. O usuário acessa um aplicativo.
2. O usuário informa um problema encontrado.
3. O sistema registra o relato.
4. O administrador visualiza o problema.
5. O administrador responde ou altera o status.

---

# Fluxo: Importação e exportação

1. O administrador acessa a área administrativa.
2. O administrador escolhe importar ou exportar.
3. O sistema processa a ação.
4. O sistema disponibiliza ou registra os dados.

---

# 10. Histórias de Usuário

## Usuário

* Como usuário, eu quero pesquisar aplicativos para encontrar rapidamente o que preciso.

* Como usuário, eu quero visualizar detalhes de um aplicativo para saber se ele é compatível com meu dispositivo.

* Como usuário, eu quero escolher o método de download para utilizar a opção disponível para minha plataforma.

* Como usuário, eu quero registrar problemas encontrados para informar dificuldades ao administrador.

* Como usuário, eu quero recuperar minha senha para voltar a acessar o sistema.

---

## Administrador

* Como administrador, eu quero cadastrar aplicativos para disponibilizá-los aos usuários.

* Como administrador, eu quero gerenciar links de download para manter os acessos atualizados.

* Como administrador, eu quero visualizar históricos de downloads para acompanhar utilização.

* Como administrador, eu quero gerenciar usuários para controlar acessos.

* Como administrador, eu quero exportar dados para possuir controle das informações do sistema.

---

# 11. Critérios de Aceitação

## Catálogo de aplicativos

* [ ] Usuários conseguem visualizar aplicativos disponíveis.
* [ ] Usuários conseguem pesquisar aplicativos.
* [ ] Usuários conseguem ordenar aplicativos.
* [ ] Aplicativos exibem suas informações cadastradas.
* [ ] Aplicativos respeitam suas categorias.

---

## Downloads

* [ ] Usuário consegue escolher plataforma.
* [ ] Usuário consegue visualizar métodos de download disponíveis.
* [ ] Download realizado gera histórico.
* [ ] Histórico identifica usuário e aplicativo.

---

## Administração

* [ ] Administrador consegue cadastrar aplicativos.
* [ ] Administrador consegue editar aplicativos.
* [ ] Administrador consegue ativar e desativar aplicativos.
* [ ] Administrador consegue gerenciar usuários.
* [ ] Administrador consegue importar e exportar dados.

---

## Suporte

* [ ] Usuário consegue enviar relato.
* [ ] Relato fica associado ao aplicativo correto.
* [ ] Administrador consegue visualizar relatos.
* [ ] Administrador consegue responder relatos.

---

# 12. Consultas, Relatórios e Indicadores

O administrador deverá possuir consultas relacionadas a:

## Downloads

Informações:

* aplicativos mais baixados;
* histórico completo;
* downloads por usuário;
* downloads por período;
* downloads por plataforma;
* downloads por método.

---

## Indicadores gerais

* quantidade de aplicativos;
* quantidade de usuários;
* aplicativos mais utilizados.

---

# 13. Permissões e Segurança Funcional

| Perfil        | Pode fazer                                                                      | Não pode fazer                                                     | Observações                    |
| ------------- | ------------------------------------------------------------------------------- | ------------------------------------------------------------------ | ------------------------------ |
| Usuário       | Visualizar aplicativos, baixar, enviar problemas, alterar dados pessoais        | Cadastrar aplicativos, gerenciar usuários, importar/exportar dados | Acesso limitado ao uso do HUB  |
| Administrador | Gerenciar aplicativos, usuários, relatórios, importações, exportações e suporte | —                                                                  | Possui controle administrativo |

---

# 14. Limitações da Primeira Versão

* Não haverá armazenamento interno de APKs.
* Não haverá aplicativo mobile próprio.
* Não haverá múltiplas organizações.
* Não haverá mural de avisos.
* Não haverá banners rotativos.
* Não haverá favoritos.
* Não haverá avaliações públicas.
* Não haverá recursos avançados de recomendação.
* Não haverá integrações adicionais não definidas.

---

# 15. Pontos Pendentes Antes do FSD

Antes da criação do documento FSD, alguns pontos ainda precisam ser esclarecidos:

1. **Primeiro administrador**

   * Como será criado o primeiro usuário administrador do sistema?

2. **Ordenação numérica 1-10**

   * Representará ranking de downloads?
   * Será uma prioridade definida pelo administrador?
   * Terá outro significado?

3. **Formato da importação em massa**

   * Qual formato será utilizado?
   * Quais informações serão obrigatórias?
   * Como erros de importação serão tratados?

4. **Status dos relatos de problemas**

   * Quais status existirão?
   * Exemplo: aberto, em análise, resolvido.

5. **Links de download**

   * Será permitido cadastrar múltiplos links do mesmo tipo para um aplicativo?

6. **Área de demonstração**

   * Os links de YouTube e Google Drive serão obrigatórios ou opcionais?

7. **Critério de "Mais baixados"**

   * Será baseado apenas na quantidade total ou haverá período de análise?

---

# 16. Resumo Final do PRD

O projeto consiste na criação de um **HUB Web de Aplicativos** para centralizar links de download e facilitar o acesso organizado aos aplicativos de uma organização.

Os principais usuários serão:

* usuários finais, que consultarão e baixarão aplicativos;
* administradores, que controlarão usuários, aplicativos, links e relatórios.

A primeira versão terá como principais recursos:

* autenticação;
* catálogo de aplicativos;
* categorias por plataforma;
* página detalhada de aplicativos;
* múltiplos tipos de download;
* histórico de downloads;
* gerenciamento administrativo;
* importação/exportação;
* área de relatos de problemas.

Ficam fora da primeira versão recursos como:

* armazenamento de APKs;
* banners;
* mural de avisos;
* favoritos;
* avaliações;
* aplicativo mobile próprio.

O projeto está **bem definido funcionalmente e pronto para avançar para o FSD**, após a resolução dos pontos pendentes listados.
