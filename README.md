# 🏠 Sistema de Cadastro de Pessoas e Imóveis

Sistema MVC em PHP puro para cadastro de pessoas e imóveis, com autenticação, busca e paginação.

---

## 📋 Requisitos

- PHP 8.0+
- MySQL 5.7+
- Apache com `mod_rewrite` habilitado (XAMPP ou WAMP)

---

## 🚀 Instalação (XAMPP/WAMP)

### 1. Copie o projeto

Coloque a pasta `sistema_imoveis` dentro de:

- **XAMPP (Windows):** `C:/xampp/htdocs/sistema_imoveis`
- **WAMP (Windows):** `C:/wamp64/www/sistema_imoveis`
- **Linux/Mac:** `/var/www/html/sistema_imoveis`

### 2. Crie o banco de dados

Abra o **phpMyAdmin** (`http://localhost/phpmyadmin`) e execute o arquivo:

```
sistema_imoveis/database.sql
```

Ou via terminal:

```bash
mysql -u root -p < database.sql
```

### 3. Configure o banco de dados

Edite o arquivo `config/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_imoveis');
define('DB_USER', 'root');   // seu usuário MySQL
define('DB_PASS', '');       // sua senha MySQL
```

### 4. Ajuste a URL da aplicação

No mesmo arquivo `config/config.php`:

```php
// Para XAMPP/WAMP local:
define('APP_URL', 'http://localhost/sistema_imoveis/public');

// Se estiver na raiz:
define('APP_URL', 'http://localhost');
```

### 5. Habilite mod_rewrite (XAMPP)

No arquivo `C:/xampp/apache/conf/httpd.conf`, verifique se está habilitado:

```
LoadModule rewrite_module modules/mod_rewrite.so
```

E procure o bloco `<Directory "C:/xampp/htdocs">` e certifique:

```
AllowOverride All
```

Reinicie o Apache após as alterações.

### 6. Acesse o sistema

```
http://localhost/sistema_imoveis/public
```

---

## 🔐 Credenciais de acesso

| Campo | Valor |
|-------|-------|
| E-mail | `admin@sistema.com` |
| Senha | `admin123` |

---

## 🗂️ Arquitetura MVC

```
sistema_imoveis/
├── app/
│   ├── controllers/
│   │   ├── Controller.php          ← Controller base (métodos utilitários)
│   │   ├── AuthController.php      ← Login / Logout
│   │   ├── DashboardController.php ← Tela inicial com resumo
│   │   ├── PessoaController.php    ← CRUD de Pessoas
│   │   └── ImovelController.php    ← CRUD de Imóveis
│   ├── models/
│   │   ├── Pessoa.php              ← Model com queries PDO
│   │   └── Imovel.php              ← Model com queries PDO
│   └── views/
│       ├── layouts/
│       │   ├── header.php          ← HTML, CSS, sidebar
│       │   ├── footer.php          ← Scripts JS, modal de exclusão
│       │   └── 404.php             ← Página de erro
│       ├── auth/
│       │   └── login.php
│       ├── dashboard/
│       │   └── index.php
│       ├── pessoas/
│       │   ├── index.php           ← Lista com busca e paginação
│       │   └── form.php            ← Formulário criar/editar
│       └── imoveis/
│           ├── index.php           ← Lista com busca e paginação
│           └── form.php            ← Formulário criar/editar
├── config/
│   ├── config.php                  ← Constantes da aplicação
│   └── database.php                ← Classe Database (Singleton PDO)
├── public/
│   ├── index.php                   ← Front Controller (roteador)
│   └── .htaccess                   ← Rewrite rules
├── routes/
│   └── web.php                     ← Mapa de rotas
├── .htaccess                       ← Redireciona para /public
└── database.sql                    ← Script SQL completo
```

---

## ⚙️ Fluxo de uma Requisição

```
Usuário → Apache → .htaccess → public/index.php
                                      ↓
                               Carrega config + autoloader
                                      ↓
                               Lê routes/web.php
                                      ↓
                         Instancia o Controller correto
                                      ↓
                    Controller valida → chama Model → renderiza View
```

---

## 🔒 Segurança implementada

- **PDO com prepared statements** em todas as queries (sem SQL Injection)
- **`htmlspecialchars()`** em todas as saídas (sem XSS)
- **Validação de CPF** com algoritmo oficial no backend
- **Sessões PHP** com `session_regenerate_id()` no login
- **Proteção de rotas** — todas as páginas exigem autenticação
- **FOREIGN KEY** impede exclusão de pessoa com imóveis vinculados
- **`password_verify()`** para comparação segura de senhas

---

## ✨ Funcionalidades

- [x] Login com sessão PHP
- [x] Dashboard com totalizadores
- [x] CRUD completo de Pessoas (criar, listar, editar, excluir)
- [x] CRUD completo de Imóveis (criar, listar, editar, excluir)
- [x] Validação de CPF (algoritmo oficial)
- [x] Validação de duplicidade de CPF
- [x] Busca por nome/CPF (pessoas) e logradouro/proprietário (imóveis)
- [x] Paginação configurável (`ITEMS_PER_PAGE` em config.php)
- [x] Máscara de CPF e telefone com JavaScript
- [x] Modal de confirmação antes de excluir
- [x] Mensagens flash de sucesso e erro
- [x] Inscrição municipal gerada automaticamente (auto incremento)
- [x] Interface responsiva com tema dark moderno
