# Sistema de Autenticação de Usuários em PHP

Este é um projeto didático que implementa um sistema completo e seguro de autenticação de usuários (login, cadastro e logout) utilizando PHP com PDO e um banco de dados MySQL. O front-end é estilizado com o framework Bootstrap 5 para uma interface limpa e responsiva.

---

## 🚀 Funcionalidades Principais

-   🔐 **Cadastro de Usuários:** Permite que novos usuários criem uma conta. O sistema verifica se o login já está em uso para evitar duplicatas.
-   🔑 **Login Seguro:** Autenticação de usuários existentes.
-   🛡️ **Hashing de Senhas:** As senhas são armazenadas de forma segura no banco de dados utilizando a função `password_hash()` do PHP, nunca em texto plano.
-   ✅ **Verificação de Senhas:** A validação do login é feita de forma segura com `password_verify()`.
-   📄 **Sessões de Usuário:** O sistema utiliza sessões (`$_SESSION`) para manter o usuário logado enquanto navega pelas páginas protegidas.
-   🚪 **Páginas Protegidas:** Acesso restrito a uma página de menu principal que só pode ser visualizada por usuários autenticados.
-   👋 **Logout:** Funcionalidade para encerrar a sessão do usuário de forma segura.

---

## 🛠️ Tecnologias Utilizadas

-   **Backend:** PHP 8+
-   **Banco de Dados:** MySQL
-   **Conexão com BD:** PDO (PHP Data Objects) para mais segurança e prevenção contra SQL Injection.
-   **Frontend:** HTML5, Bootstrap 5

---

## 📋 Pré-requisitos

Para executar este projeto localmente, você precisará de um ambiente de servidor web com PHP e MySQL. Recomenda-se o uso de um pacote como:
-   [XAMPP](https://www.apachefriends.org/index.html) (para Windows, macOS, Linux)
-   WAMP (para Windows)
-   LAMP (para Linux)

---

## ⚙️ Como Instalar e Executar

Siga os passos abaixo para configurar e rodar o projeto em seu ambiente local.

### 1. Clone o Repositório
```bash
git clone <URL_DO_SEU_REPOSITORIO>
cd <NOME_DA_PASTA_DO_PROJETO>

2. Crie o Banco de Dados e a Tabela
Abra seu gerenciador de banco de dados (como o phpMyAdmin, que vem com o XAMPP).

Crie um novo banco de dados chamado teste.

Execute o seguinte script SQL para criar a tabela usuario:

SQL

CREATE DATABASE IF NOT EXISTS teste CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE teste;

CREATE TABLE IF NOT EXISTS usuario (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  login VARCHAR(50) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL COMMENT 'Armazena o hash da senha'
);
3. Configure a Conexão com o Banco de Dados
Abra o arquivo conexao.php.

Verifique se as credenciais correspondem às do seu ambiente MySQL local. Para a maioria das instalações padrão do XAMPP, as configurações já estarão corretas:

PHP

$host = 'localhost';
$db   = 'teste';
$user = 'root';
$pass = ''; // Senha vazia por padrão no XAMPP
4. Execute o Projeto
Mova a pasta do projeto para o diretório raiz do seu servidor web (geralmente htdocs no XAMPP).

Inicie os serviços Apache e MySQL no painel de controle do seu servidor (ex: XAMPP Control Panel).

Abra seu navegador e acesse a URL: http://localhost/nome-da-pasta-do-projeto/

Pronto! O sistema de login estará funcionando. Você pode criar uma nova conta na página de cadastro e depois fazer o login para acessar o menu principal.

📁 Estrutura dos Arquivos
/
├── index.php         # Página de Login
├── cadastro.php      # Página de Cadastro de novos usuários
├── menuP.php         # Página principal, protegida por sessão
├── logout.php        # Script para encerrar a sessão do usuário
└── conexao.php       # Script de conexão com o banco de dados (PDO)
