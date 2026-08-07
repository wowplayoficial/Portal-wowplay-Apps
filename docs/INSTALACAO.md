# Guia de Instalação — HUB de Aplicativos

**Sistema:** HUB de Aplicativos
**Versão:** 1.0 (primeira versão)
**Base:** `docs/FSD.md` e `docs/DESIGN.md`

> Este guia descreve a instalação em **desenvolvimento local (XAMPP)** e as
> verificações necessárias para **publicação em produção** (hospedagem com PHP
> e MySQL, ex.: Hostnet).

---

## 1. Requisitos

- **PHP 8.2+** com extensões: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`,
  `zip` e `gd` (necessária para processamento das imagens).
- **Composer** (gerenciador de dependências PHP).
- **Node.js + npm** (compilação dos assets com Vite).
- **MySQL** (5.7+ / MariaDB 10.x) com `utf8mb4`.
- **Git** (opcional, para clonar e versionar).

---

## 2. Instalação em desenvolvimento local (XAMPP)

### 2.1 Obter o código

Clone o repositório (ou copie a pasta do projeto) para dentro da pasta pública
do XAMPP (ex.: `C:\xampp\htdocs\`), mantendo a estrutura do repositório:

```
C:\xampp\htdocs\Hub Apps\
```

### 2.2 Instalar dependências

A partir da raiz do projeto:

```bash
composer install
npm install
```

### 2.3 Configurar o ambiente

1. Copie `config/config.exemplo.dist` para `config/config.php`:

   ```bash
   copy config\config.exemplo.dist config\config.php
   ```

2. Edite `config/config.php` e preencha os valores reais:

   - **banco** — host, porta, banco (`hub_apps`), usuário e senha do MySQL;
   - **smtp** — credenciais do serviço de e-mail (usado na recuperação de senha);
   - **primeiro_administrador** — altere a `senha_padrao` para a senha desejada
     do primeiro acesso (obrigatória a troca no primeiro login);
   - demais parâmetros técnicos (timezone, limites) conforme o ambiente.

   > `config/config.php` **não é versionado** (ignorado pelo Git). O `.env`
   > contém apenas valores não sensíveis do framework (`APP_KEY`, `APP_DEBUG`,
   > `APP_URL`). Nunca coloque credenciais no `.env`.

3. Gere a chave da aplicação (caso ainda não exista no `.env`):

   ```bash
   php artisan key:generate
   ```

### 2.4 Criar o banco de dados

Crie o banco no MySQL (ex.: `hub_apps`, charset `utf8mb4`) e depois aplique as
migrations e os dados iniciais:

```bash
php artisan migrate --seed
```

O seed cria:

- o **primeiro administrador** (e-mail `admin@hub.local` com a senha padrão
  definida em `config/config.php`; a senha é exibida na saída do comando de
  seed) com **troca obrigatória de senha no primeiro acesso**;
- as 4 **categorias** fixas: TV Box, Fire Stick / Google TV, Computador, Mobile;
- as 4 **plataformas** fixas com os mesmos nomes.

### 2.5 Compilar os assets

```bash
npm run dev        # desenvolvimento (watch)
npm run build      # produção
```

### 2.6 Executar o servidor

Com o MySQL do XAMPP iniciado, a partir da raiz do projeto:

```bash
php artisan serve
```

Acesse `http://127.0.0.1:8000` — o sistema redireciona para a tela de login.

---

## 3. Primeiro acesso

1. Acesse `http://127.0.0.1:8000/login`.
2. Entre com o e-mail do administrador e a senha padrão exibida no seed.
3. O sistema força a troca de senha antes de liberar as demais telas.
4. Após a troca, cadastre os aplicativos (ícone, links por plataforma/método),
   usuários e configure o sistema em **Administração → Configurações**.

---

## 4. Verificações para publicação (produção)

Antes de publicar em hospedagem (ex.: Hostnet), confira:

1. **`config/config.php` presente e com os valores de produção** — sem ele a
   aplicação não inicia (o timezone é lido diretamente do arquivo).
2. **`.env` com valores não sensíveis e corretos para produção:**
   - `APP_DEBUG=false` (nunca exponha stack traces);
   - `APP_URL` apontando para o domínio da instalação;
   - opcional: `SESSION_SECURE_COOKIE=true` quando o site usar HTTPS.
3. **Extensão `gd` habilitada** no PHP da hospedagem (processamento de ícones).
4. **Upload do site:** publique o conteúdo do repositório na pasta adequada da
   hospedagem (`www/` na Hostnet, `public_html/` em outras), apontando o
   domínio para a pasta pública `public/` do projeto (ou seguindo o padrão do
   provedor para pastas com entrada única via `public/index.php`).
5. **Proteção de pastas internas:** o `.htaccess` na raiz bloqueia acesso
   direto a `app/`, `config/`, `database/`, `resources/`, `routes/`,
   `storage/`, `vendor/`, `.env`, `.git/`, `node_modules/` etc. Mantenha as
   permissões do Apache com `AllowOverride` habilitado para que as regras
   funcionem, e **não publique** as pastas `.git/` e `node_modules/` no
   servidor.
6. **Servidor de e-mail:** configure o SMTP em `config/config.php` para a
   recuperação de senha funcionar em produção.
7. **Segurança da instalação:** troque a senha padrão do primeiro
   administrador no primeiro acesso; não deixe senha padrão em uso.
8. **Backup:** o banco (`hub_apps`) deve ser incluído na rotina de backup da
   hospedagem; arquivos de upload ficam em `storage/app/private/`.

---

## 5. Comandos úteis

| Comando | Finalidade |
| --- | --- |
| `php artisan migrate` | Aplica migrations pendentes |
| `php artisan db:seed` | Aplica os dados iniciais |
| `php artisan migrate:fresh --seed` | Recria o banco e os dados iniciais (dev) |
| `php artisan serve` | Servidor de desenvolvimento (porta 8000) |
| `npm run dev` / `npm run build` | Compilação dos assets |
| `php artisan test` | Suíte de testes automatizados |
| `php artisan route:list` | Lista as rotas registradas |
| `php artisan optimize:clear` | Limpa caches |
| `php artisan imagens:padronizar` | Regrava imagens existentes no padrão |

---

## 6. Solução de problemas

- **`ERR_CONNECTION_REFUSED` ao acessar `http://127.0.0.1:8000`:** o servidor
  `php artisan serve` não está rodando. Inicie-o a partir da raiz do projeto
  com o MySQL do XAMPP ativo.
- **Erro de conexão com o banco:** confira as credenciais em
  `config/config.php` e se o MySQL está ativo.
- **Testes de upload falham:** verifique se a extensão `gd` está habilitada
  (`php -m`).
- **E-mail de recuperação não chega:** confira o SMTP em `config/config.php` e,
  em desenvolvimento, o driver `MAIL_MAILER=log` grava os e-mails em
  `storage/logs/`.
- Histórico de erros e soluções conhecidas em `docs/ERROS.md`.
