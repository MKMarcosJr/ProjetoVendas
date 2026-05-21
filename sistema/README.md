# GestãoPro — Sistema de Gestão Comercial

Sistema completo de gestão comercial desenvolvido em PHP, MySQL, HTML e CSS.

## 📋 Requisitos

- PHP 7.4 ou superior (com extensão PDO e pdo_mysql)
- MySQL 5.7 ou superior (ou MariaDB 10.3+)
- Servidor web: Apache, Nginx ou PHP Built-in Server

## 🚀 Instalação

### 1. Banco de Dados
```sql
-- No seu gerenciador MySQL (phpMyAdmin, MySQL Workbench, etc.):
-- Execute o arquivo database.sql
SOURCE /caminho/para/sistema/database.sql;
```

### 2. Configuração do Banco
Edite o arquivo `config/database.php`:
```php
define('DB_HOST', 'localhost');   // Host do MySQL
define('DB_USER', 'root');        // Seu usuário MySQL
define('DB_PASS', '');            // Sua senha MySQL
define('DB_NAME', 'sistema_gestao');
```

### 3. Servidor Web
**Opção A — PHP Built-in (desenvolvimento):**
```bash
cd /caminho/para/sistema
php -S localhost:8080
# Acesse: http://localhost:8080
```

**Opção B — XAMPP/WAMP:**
- Copie a pasta `sistema` para `htdocs/` (XAMPP) ou `www/` (WAMP)
- Acesse: `http://localhost/sistema`

**Opção C — Apache/Nginx:**
- Configure o DocumentRoot apontando para a pasta `sistema`

## 🔑 Acesso Padrão

| Campo | Valor         |
|-------|---------------|
| Email | admin@sistema.com |
| Senha | admin123      |

> ⚠️ Troque a senha do admin após o primeiro acesso!

## 📂 Estrutura do Projeto

```
sistema/
├── index.php              # Tela de Login
├── cadastrousuario.php    # Cadastro de usuário
├── paginainicial.php      # Dashboard / Home
├── cadastroproduto.php    # Cadastro de Produto
├── cadastrocliente.php    # Cadastro de Cliente
├── cadastroequipe.php     # Gestão de Equipe
├── cadastrovendedor.php   # Cadastro de Vendedor
├── cadastrovenda.php      # Registro de Venda
├── relatorios.php         # Relatórios e gráficos
├── logout.php             # Logout
├── config/
│   └── database.php       # Configuração MySQL
├── css/
│   └── style.css          # Estilos globais
├── includes/
│   ├── auth.php           # Verificação de sessão
│   └── navbar.php         # Barra de navegação
├── uploads/               # Imagens enviadas
│   ├── produtos/
│   └── clientes/
└── database.sql           # Script do banco de dados
```

## 🎨 Tecnologias

- **Frontend:** HTML5, CSS3 (variáveis CSS, Grid, Flexbox), JavaScript Vanilla
- **Backend:** PHP 7.4+ com PDO
- **Banco:** MySQL / MariaDB
- **Fontes:** Google Fonts (Syne + DM Sans)
- **Ícones:** Emojis nativos + Flaticon (CDN)

## ✨ Funcionalidades

- ✅ Login / Logout com sessão PHP
- ✅ Cadastro de usuários com criptografia de senha (bcrypt)
- ✅ Dashboard com estatísticas em tempo real
- ✅ CRUD de Produtos com upload de imagem
- ✅ CRUD de Clientes com foto, CPF e tipo
- ✅ Gestão de Equipe com projetos
- ✅ Cadastro de Vendedores com regiões de atuação
- ✅ Registro de Vendas com múltiplos itens e cálculo automático
- ✅ Relatórios com top produtos e clientes
- ✅ Máscaras de CPF, CNPJ e telefone
- ✅ Design responsivo

## 🔒 Segurança

- Senhas armazenadas com `password_hash()` (bcrypt)
- Proteção contra SQL Injection via PDO Prepared Statements
- Proteção de rotas via verificação de sessão
- Escape de output com `htmlspecialchars()`
