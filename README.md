# Moda da Mulher 2.0

Este é um projeto acadêmico desenvolvido na disciplina de Desenvolvimento Web do Curso Técnico em Desenvolvimento de Sistemas Integrado ao Ensino Médio do Instituto Federal do Paraná (IFPR), como parte da formação em Tecnologia da Informação. Trata-se de um e-commerce construído em PHP para venda de roupas e moda feminina, contando com um sistema administrativo completo para o gerenciamento de produtos.

## 📋 Características

- **Catálogo de Produtos**: Exibição dinâmica de produtos com descrições e preços
- **Carrinho de Compras**: Sistema de carrinho interativo com cálculo de totais
- **Painel Administrativo**: Interface para gerenciar produtos, usuários e configurações
- **Autenticação**: Sistema de login para acesso ao painel admin
- **Design Responsivo**: Interface otimizada para desktop e dispositivos móveis

## 🛠️ Tecnologias Utilizadas

- **PHP**: Linguagem de backend
- **MySQL**: Banco de dados relacional
- **HTML & CSS3**: Marcação e estilos
- **JavaScript**: Interatividade frontend
- **Bootstrap**: Framework CSS


## 📦 Pré-requisitos

Antes de instalar, certifique-se de que possui:

- **PHP 7.0 ou superior** instalado
- **MySQL 5.7 ou superior** (ou MariaDB 10.2+)
- **Servidor Web** (Apache com mod_rewrite habilitado, ou Nginx)
- **Composer** (opcional, para gerenciamento de dependências)
- **Terminal/Console** para executar comandos

## 🚀 Instalação

### Passo 1: Clonar ou Baixar o Projeto

```bash
# Clone o repositório (se estiver em um repositório Git)
git clone https://github.com/seu-usuario/moda-da-mulher-2.0.git

# Ou extraia o arquivo ZIP em seu diretório web
unzip moda-da-mulher-2.0.zip
```

### Passo 2: Configurar o Servidor Web

**Para Apache:**
```bash
# Navegue até o diretório do projeto
cd /var/www/html/moda-da-mulher-2.0

# Certifique-se de que as permissões estão corretas
chmod -R 755 .
chmod -R 777 assets/images/produtos  # Diretório para upload de imagens
```

**Para Servidor Embutido do PHP (Desenvolvimento):**
Use o servidor web embutido do PHP para desenvolvimento rápido:
```bash
# Navegue até o diretório do projeto. Por exemplo
cd /var/www/html/moda-da-mulher-2.0

# Inicie o servidor embutido (na porta 8000)
php -S localhost:8000

# Ou especifique uma porta diferente
php -S localhost:9000
```

Depois acesse a aplicação em: `http://localhost:8000/`

> **Nota**: O servidor embutido do PHP é ideal para desenvolvimento e testes. Para produção, use Apache ou Nginx.

### Passo 3: Configurar o Banco de Dados MySQL

#### Opção A: Usando o prompt MySQL

```bash
# Conectar ao MySQL
mysql -u root -p

# Depois execute os comandos SQL abaixo
```

#### Opção B: Executar o arquivo SQL de setup (Recomendado)

```bash
# Navegar até a pasta do projeto
cd /var/www/html/moda-da-mulher-2.0

# Importar o arquivo de banco de dados
mysql -u root -p < database/setup.sql
```

**Ou manualmente, execute no MySQL:**

```sql
CREATE DATABASE IF NOT EXISTS moda_mulher;
USE moda_mulher;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir usuário admin padrão (senha: admin123)
INSERT INTO users (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') ON DUPLICATE KEY UPDATE id=id;

-- Inserir alguns produtos de exemplo
INSERT INTO products (name, description, price, image) VALUES 
('Cropped rosa', 'Cropped rosa lindo e confortável', 59.90, 'cropped-rosa.jpg'),
('Camiseta manga comprida', 'Camiseta manga comprida ideal para o frio', 59.90, 'camiseta-manga-comprida.jpg');
```

### Passo 4: Configurar as Credenciais do Banco de Dados

Abra o arquivo `config/db.php` e verifique/atualize as credenciais:

```php
<?php
$host = 'localhost';        // Host do MySQL (geralmente localhost)
$db_name = 'moda_mulher';   // Nome do banco criado
$username = 'root';          // Usuário MySQL
$password = 'bancodedados';  // Senha MySQL

// ... restante do arquivo
?>
```

**Atualize com suas credenciais:**
- `$host`: Endereço do servidor MySQL (padrão: localhost)
- `$username`: Usuário do MySQL
- `$password`: Senha do MySQL
- `$db_name`: Nome do banco (padrão: moda_mulher)

### Passo 5: Verificar Permissões de Diretórios

```bash
# Diretório para uploads de imagens
chmod -R 755 assets/images/produtos
chmod -R 777 assets/images/produtos/thumb
chmod -R 777 assets/images/produtos/details
```

### Passo 6: Acessar a Aplicação

Abra seu navegador e acesse:

- **Frontend (Loja)**: `http://localhost/moda-da-mulher-2.0/`
- **Painel Admin**: `http://localhost/moda-da-mulher-2.0/admin/`

## 🔐 Credenciais Padrão

Após a instalação, você pode fazer login no painel administrativo com:

- **Usuário**: `admin`
- **Senha**: `admin123`

⚠️ **IMPORTANTE**: Altere a senha padrão imediatamente após o primeiro acesso!

## 📁 Estrutura do Projeto

```
moda-da-mulher-2.0/
├── admin/                  # Painel administrativo
│   ├── auth.php           # Autenticação
│   ├── login.php          # Página de login
│   ├── products.php       # Gerenciamento de produtos
│   ├── product_add.php    # Adicionar produto
│   ├── product_edit.php   # Editar produto
│   ├── product_delete.php # Deletar produto
│   ├── settings.php       # Configurações
│   └── css/, js/          # Assets do admin
├── config/
│   └── db.php             # Configuração do banco de dados
├── database/
│   └── setup.sql          # Script de setup do banco
├── assets/
│   ├── images/            # Imagens de produtos
│   ├── scripts/           # Scripts JavaScript
│   └── styles/            # Folhas de estilo
├── index.php              # Página inicial
├── produtos.php           # Catálogo de produtos
├── produto.php            # Detalhes do produto
├── carrinho.php           # Carrinho de compras
├── header.php             # Cabeçalho (include)
├── footer.php             # Rodapé (include)
└── README.md              # Este arquivo
```

## 🔧 Troubleshooting

### Erro: "Connection failed"
- Verifique se o MySQL está rodando
- Confirme as credenciais em `config/db.php`
- Garanta que o banco de dados foi criado

### Erro: "Table doesn't exist"
- Execute novamente o arquivo `database/setup.sql`
- Verifique se o banco foi selecionado corretamente

### Imagens não aparecem
- Verifique as permissões da pasta `assets/images/`
- Confirme o caminho das imagens nos registros do banco

### Erro 500 Internal Server Error
- Ative o modo debug em `config/db.php`
- Verifique os logs do Apache/Nginx
- Confirme que o PHP está habilitado no servidor

## 📝 Changelog

### Versão 2.0
- Redesign completo da interface
- Novo painel administrativo com Bootstrap
- Sistema melhorado de gestão de produtos
- Carrinho de compras interativo
- Melhor responsividade

## 👥 Sobre este Projeto

Desenvolvido como atividade acadêmica na disciplina de **Desenvolvimento Web**, o objetivo deste projeto foi criar uma aplicação web funcional que demonstrasse os conhecimentos adquiridos em:

- Desenvolvimento backend com PHP
- Design de banco de dados com MySQL
- Criação de interfaces com HTML, CSS e JavaScript
- Boas práticas de segurança e autenticação
- Padrões de desenvolvimento web
- User experience e design responsivo


**Última atualização**: 9 de dezembro de 2025
