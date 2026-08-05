# DECISÕES TÉCNICAS DO PROJETO

## 1. Documentos recebidos

- **`PRD.md`**: Recebido e analisado. O documento detalha os requisitos funcionais, escopo da v1, perfis de acesso, fluxos de uso, regras de negócio e pontos abertos.
- **`DESIGN.md`**: Recebido e analisado. O documento estabelece o guia de estilo visual "Cinematic Noir" (Dark Mode), paleta de cores, tipografia (Archivo Narrow + Inter), elevação, componentes e layout responsivo.

## 2. Identificação do sistema

- **Nome do sistema:** HUB de Aplicativos (nome provisório).
- **Objetivo principal:** Centralizar, organizar e disponibilizar links externos de download e distribuição de aplicativos de forma catalogada e auditável.
- **Público usuário:** Usuários pertencentes à organização e Administradores responsáveis pela gestão do catálogo e acessos.
- **Contexto de uso:** Ambiente organizacional com distribuição de aplicativos para múltiplas plataformas (TV Box, Fire Stick / Google TV, Computador, Mobile) via múltiplos métodos (AFTV News Downloader, NTDOWN, Download direto).
- **Resumo funcional:** Catálogo online de aplicativos com pesquisa, filtros por plataforma, ordenação por ranking de downloads, detalhes do aplicativo, acesso a links de download externos, histórico de acessos/downloads, gestão de usuários, importação/exportação e canal para relato de problemas.

## 3. Decisões técnicas confirmadas

### Stack e Framework
- **Framework Backend:** Laravel (PHP 8.2+).
- **Arquitetura:** MVC (Model-View-Controller) nativo do Laravel.
- **Banco de Dados:** MySQL 8.0+.
- **Frontend / Interface:** HTML5, CSS3, JavaScript puro (ES6+) e TailwindCSS (estilizado rigorosamente segundo o design "Cinematic Noir" do `DESIGN.md`).

### Ambientes
- **Ambiente de Desenvolvimento Local:** XAMPP (Apache + PHP + MySQL) com o servidor de desenvolvimento do Laravel executado via CLI (`php artisan serve`).
- **Ambiente de Testes/Homologação:** Não haverá ambiente obrigatório de homologação na nuvem para a v1. Testes e validações serão realizados localmente antes da publicação.
- **Ambiente de Produção:** Hospedagem com PHP e MySQL na Hostnet. O processo de deploy será detalhado em etapa própria.

### Autenticação, Usuários e Permissões (RBAC)
- **Tipo de Autenticação:** Autenticação interna por E-mail e Senha (Hash Bcrypt/Argon2).
- **Recuperação de Senha:** Envio de e-mail com token temporário seguro para redefinição de senha.
- **Perfis de Acesso:**
  1. *Usuário:* Visualizar catálogo, pesquisar, filtrar por plataforma, visualizar detalhes, acessar links de download, registrar relatos de problemas em aplicativos e alterar dados pessoais (nome e senha).
  2. *Administrador:* Acesso total às funcionalidades do Usuário +, cadastro/edição/desativação de aplicativos e links, gestão de usuários (criar, ativar/desativar, redefinir senha), suporte a relatos, importação CSV em massa, exportação de relatórios em CSV e consulta de auditoria/logs.
- **Primeiro Administrador:** Criado automaticamente na instalação/setup inicial via Database Seeder (`admin@hub.local`) com troca obrigatória de senha no primeiro acesso.

### Auditoria e Logs
- **Auditoria Básica:** Rastreabilidade nos registros principais via timestamps (`created_at`, `updated_at`) e autores (`created_by`, `updated_by`).
- **Log de Eventos Administrativos:** Registro em banco de dados das ações críticas efetuadas por Administradores (alteração de links, desativação de usuários, redefinições de senha).
- **Log de Erros:** Registro nativo do Laravel em arquivos de log (`storage/logs/laravel.log`) localizados estritamente fora do diretório público web (`public/`), com contingência em arquivo quando o banco estiver indisponível.
- **Log de Segurança:** Gravação de tentativas de login inválidas, bloqueios de conta e acessos negados.

### Integridade de Dados e Exclusão
- **Política de Exclusão:** Uso obrigatório de *Soft Delete* (`deleted_at` via trait `SoftDeletes` do Eloquent) para Aplicativos, Usuários e Relatos de Problemas, preservando a integridade histórica dos relatórios de downloads.

### Mídias, Arquivos e Links
- **Upload de Imagens:** Permitido apenas para imagens (ícone, banner/capa e galeria de capturas de tela).
  - *Formatos permitidos:* JPG, PNG, WEBP.
  - *Tamanho máximo:* 5MB por arquivo.
  - *Acesso:* Apenas Administradores podem enviar/substituir imagens.
  - *Armazenamento:* Arquivos gravados em sistema de arquivos local (`storage/app/public`), com nomes sanitizados (hashes/slugs) e URLs públicas servidas pelo link simbólico.
- **Arquivos APK / Aplicativos:** **Fora do escopo de armazenamento.** O sistema guardará apenas os links e códigos externos.
- **Links de Download:** Estrutura relacional flexível (1 Aplicativo para N Links), agrupados por Plataforma e por Método (AFTV Downloader, NTDOWN, Download Direto).
- **Links de Demonstração:** YouTube e Google Drive serão campos **100% opcionais** no cadastro do aplicativo.

### Suporte e Relatos de Problemas
- **Fluxo de Status dos Relatos:** `Aberto` (criado pelo usuário) -> `Em Análise` (visualizado pelo admin) -> `Resolvido` / `Cancelado`.

### Relatórios, Importação e Exportação
- **Relatórios:** Telas interativas no painel administrativo com estatísticas e gráficos de downloads.
- **Mais Baixados:** Ranking calculado automaticamente com base no total acumulado histórico de downloads, permitindo filtragem por período de data.
- **Exportações:** Geração de arquivos em formato **CSV** para Usuários, Aplicativos e Histórico de Downloads.
- **Importação em Massa:** Processamento de arquivos **CSV** para cadastro massivo de aplicativos, com validação linha por linha e exibição de relatório final de sucessos/falhas.

### APIs e Integrações Externas
- **APIs e Integrações:** **Nenhuma API pública ou integração ativa com sistemas externos** fará parte da v1.

## 4. Decisões adotadas por padrão

As decisões a seguir foram assumidas como padrão durante a etapa de alinhamento técnico:

- **Ambiente local:** XAMPP com PHP e MySQL locais (`php artisan serve`).
- **Ambiente de testes:** Ausência de ambiente de homologação em nuvem na v1 (validação 100% local antes da publicação).
- **Ambiente de produção:** Hospedagem com PHP e MySQL na Hostnet.
- **RBAC:** Manutenção restrita a 2 perfis (Usuário e Administrador), sem perfis intermediários.
- **Soft Delete:** Adoção de exclusão lógica em todas as entidades principais.
- **Auditoria:** Padrão básico de autoria (`created_by`/`updated_by`) e logs em banco de dados para ações administrativas.
- **Configurações Globais:** Apenas parâmetros essenciais ligados ao PRD (nome do sistema, e-mail de suporte, itens por página, limite de upload de imagens).
- **Uploads:** Formatos JPG/PNG/WEBP com limite de 5MB por arquivo.
- **Exportações:** Exportação exclusiva em formato CSV para listagens de dados.
- **Primeiro Administrador:** Carga inicial automática via Database Seeder.
- **Links de Demonstração:** Campos nulos/opcionais por padrão.
- **Plano de Implementação:** Orientação para a IA codificadora dividir a construção em etapas pequenas, progressivas e testáveis no FSD.

## 5. Stack e ambientes

- **Linguagem Backend:** PHP 8.2+
- **Framework:** Laravel 10.x / 11.x
- **Banco de Dados:** MySQL 8.0+
- **Frontend:** Blade Templates, HTML5, JavaScript Vanilla (ES6+), TailwindCSS
- **Ambiente Local:** XAMPP (MySQL/Apache) + Laravel Artisan Dev Server
- **Ambiente de Homologação:** Não aplicável na v1 (testes locais)
- **Ambiente de Produção:** Hostnet (PHP + MySQL)
- **Estratégia de Deploy:** Processo manual/scripted a ser detalhado em documento específico de deploy.

## 6. Arquitetura obrigatória

- O sistema utilizará estritamente a arquitetura **MVC (Model-View-Controller)** nativa do framework Laravel.
- **Models:** Entidades Eloquent encapsulando regras de negócio, relacionamentos, scopes e traits de audit/soft-delete.
- **Views:** Templates Blade estilizados com TailwindCSS seguindo o design system "Cinematic Noir".
- **Controllers:** Controllers RESTful/Recurso responsáveis pelo fluxo da requisição, validação (Form Requests) e retorno das respostas.
- **Camada de Serviços / Actions:** Extração de lógicas complexas (como importação CSV e registro de downloads) para manter os Controllers enxutos.

## 7. Recursos estruturais definidos

- **Autenticação:** Sim (E-mail/Senha com recuperação via token).
- **RBAC:** Sim (Usuário e Administrador).
- **Auditoria:** Sim (Auditoria básica em tabelas + log de ações sensíveis).
- **Soft Delete:** Sim (Aplicativos, Usuários, Relatos de Problemas).
- **Log de Erros:** Sim (Gravado em `storage/logs/laravel.log` fora da pasta pública web).
- **Log de Segurança:** Sim (Registro de acessos incorretos e bloqueios).
- **Configurações Globais:** Sim (Nome, e-mail de suporte, paginação, limites de upload).
- **Uploads e Anexos:** Sim (Apenas imagens de capa, ícones e galeria dos aplicativos).
- **Exportações:** Sim (Exportação em formato CSV).
- **APIs públicas:** Não.
- **Integrações Externas:** Não (apenas redirecionamento/cópia de links externos).

## 8. Perfis e permissões em nível alto

- **Usuário:**
  - Acesso ao catálogo de aplicativos (pesquisa, ordenação por downloads/nome, categorias por plataforma).
  - Visualização da página de detalhes do aplicativo.
  - Seleção de plataforma e cópia/redirecionamento de links de download (gerando registro de histórico).
  - Cadastro de relatos de problemas vinculados a um aplicativo.
  - Alteração do próprio perfil (nome e senha).
- **Administrador:**
  - Todas as permissões de Usuário.
  - Cadastro, edição, ativação/desativação e exclusão (soft delete) de Aplicativos e Links.
  - Cadastro, edição, ativação/desativação e redefinição de senhas de Usuários.
  - Gestão e resposta de Relatos de Problemas (alteração de status).
  - Execução de Importação em Massa de aplicativos via arquivo CSV.
  - Visualização de Dashboard Estatístico e relatórios de downloads.
  - Exportação de dados em CSV (Usuários, Aplicativos, Histórico de Downloads).
  - Visualização de Logs de Auditoria e Segurança.

## 9. Entidades prováveis em nível alto

O FSD deverá detalhar o modelo de dados com base nas seguintes entidades principais:

1. `User` (Usuários e Administradores)
2. `Category` (Categorias fixas: TV Box, Fire Stick / Google TV, Computador, Mobile)
3. `Application` (Aplicativos cadastrados no catálogo)
4. `ApplicationLink` (Links de download vinculados por plataforma e método)
5. `ApplicationImage` (Imagens da galeria do aplicativo)
6. `DownloadHistory` (Registro dos downloads efetuados por usuários)
7. `ProblemReport` (Relatos de problemas enviados pelos usuários)
8. `AuditLog` (Registro de alterações e ações administrativas sensíveis)
9. `SecurityLog` (Registro de eventos de segurança e autenticação)
10. `GlobalSetting` (Configurações gerais do sistema)

## 10. Módulos, telas e fluxos esperados em nível alto

O FSD deverá detalhar os seguintes módulos funcionais:

- **Módulo 01: Autenticação e Conta de Usuário** (Login, Recuperação de Senha, Perfil de Usuário).
- **Módulo 02: Catálogo e Navegação** (Home/Dashboard do Usuário, Pesquisa, Filtros por Categoria/Plataforma, Ordenação A-Z e Ranking 1-10 por Downloads).
- **Módulo 03: Detalhes do Aplicativo e Downloads** (Página do Aplicativo, Galeria, Links de Demonstração opcional, Seleção de Plataforma/Método, Geração de Histórico de Download e Acesso ao Link Externo).
- **Módulo 04: Suporte e Relato de Problemas** (Formulário de Relato, Painel de Atendimento do Admin, Troca de Status).
- **Módulo 05: Gestão Administrativa do Catálogo** (CRUD de Aplicativos, Upload de Imagens, Gestão de Links).
- **Módulo 06: Gestão Administrativa de Usuários** (CRUD de Usuários, Redefinição de Senha, Ativação/Desativação).
- **Módulo 07: Importação em Massa** (Upload de CSV, Validação, Processamento e Relatório de Erros).
- **Módulo 08: Relatórios, Dashboards e Exportação** (Métricas de Downloads, Filtros de Período, Exportação CSV).
- **Módulo 09: Auditoria e Logs** (Visualização de eventos sensíveis pelo Admin).

## 11. Alertas para relatórios, consultas, exportações e desempenho

O FSD deverá obrigatoriamente especificar a criação de **índices de banco de dados** para otimização das seguintes consultas frequentes:

- `download_histories`: Índices em `(user_id)`, `(application_id)`, `(created_at)`, `(platform)` e `(download_type)`.
- `applications`: Índices em `(status)`, `(name)` e campos de ordenação.
- `application_links`: Índices em `(application_id)`, `(platform)` e `(method_type)`.
- `problem_reports`: Índices em `(application_id)`, `(status)` e `(user_id)`.
- `users`: Índices em `(email)` e `(role, status)`.

## 12. Alertas para uploads, anexos e arquivos

- **Escopo Exclusivo de Imagens:** O upload se restringe a imagens de ícone, capa/banner e capturas de tela.
- **Proteção contra Upload Maldoso:** O FSD deve prever validação estrita de MIME Type (`image/png`, `image/jpeg`, `image/webp`), renomeação do arquivo para hash aleatório antes da gravação e limite de 5MB por arquivo.
- **Nenhum arquivo APK:** Reforçar no FSD que **não existe armazenamento de binários/APKs** no servidor local.

## 13. Alertas para logs, auditoria e segurança

- **Logs de Erro em Arquivo:** Gravação em `storage/logs/laravel.log`. A pasta `storage` deve permanecer fora do diretório público da web (`public/`).
- **Contingência em Falha de Banco:** Caso o banco de dados esteja inacessível, o Laravel deverá capturar a exceção e registrá-la diretamente no arquivo de log, exibindo ao usuário final apenas uma tela amigável de erro sem expor credenciais ou stack traces.
- **Eventos de Segurança Auditados:** Registrar em log eventos como falhas repetidas de login, alterações de senha por administradores, trocas de permissão de usuário e desativação de aplicativos.

## 14. Itens que não devem ser inventados

Os itens a seguir **não pertencem à v1** do projeto e **não devem ser incluídos ou inventados no FSD**:

- Armazenamento local/upload de arquivos APK de aplicativos.
- Endpoints de API REST públicas ou Webhooks.
- Aplicativo mobile nativo (iOS/Android).
- Sistema de avaliações por estrelas ou comentários públicos entre usuários.
- Lista de favoritos por usuário.
- Mural de avisos ou banners rotativos promocionais.
- Integrações ativas com gateways de pagamento, WhatsApp ou serviços externos.
- Arquitetura multi-tenant/multiempresa.

## 15. Pendências não bloqueantes

Não foram identificadas pendências não bloqueantes para a criação do FSD. Todas as questões funcionais e técnicas foram alinhadas e consolidadas.

## 16. Pronto para o FSD

As decisões técnicas do projeto estão **100% consolidadas e prontas** para servir de base para a elaboração do documento de detalhamento funcional.

**Próxima Etapa:**
Criação do documento **`docs/FSD.md`** (Especificação Funcional e Detalhada do Sistema), com base nos seguintes pilares:
1. `PRD.md` (Requisitos do produto e regras de negócio);
2. `DECISOES_TECNICAS.md` (Decisões de arquitetura, stack e infraestrutura);
3. `DESIGN.md` (Design system "Cinematic Noir" e padrões visuais).
