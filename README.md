# To-Do List em PHP

Sistema completo de gerenciamento de tarefas (To-Do List) em PHP com autenticação de usuário, operações CRUD e interface estilizada com Bootstrap 5.

## Stack

- **PHP 8.x**
- **MySQL / MariaDB**
- **Bootstrap 5** (via CDN)
- **PDO** para acesso ao banco de dados

## Instalação

### 1. Criar o banco de dados

Importe o arquivo `banco.sql` no MySQL:

```bash
mysql -u root -p < banco.sql
```

Ou abra o phpMyAdmin e execute o conteúdo do arquivo `banco.sql`.

Isso irá:
- Criar o banco `tarefas`
- Criar as tabelas `usuarios` e `tarefas`
- Inserir um usuário de teste: **admin** / **123456**

### 2. Configurar a conexão

Edite o arquivo `conexao.php` caso suas credenciais do MySQL sejam diferentes:

```php
$host = 'localhost';
$db   = 'tarefas';
$user = 'root';
$pass = '';
```

### 3. Iniciar o servidor

Utilize o servidor embutido do PHP ou configure via Apache/XAMPP:

```bash
php -S localhost:8000
```

Acesse: [http://localhost:8000/login.php](http://localhost:8000/login.php)

### 4. Login de teste

- **Usuário:** admin
- **Senha:** 123456

## Estrutura de Arquivos

```
├── conexao.php        # Conexão PDO com o MySQL
├── layout.php         # Layout reutilizável (head + navbar)
├── layout_footer.php  # Fechamento do layout (footer)
├── login.php          # Tela de login
├── logout.php         # Logout (destrói sessão)
├── index.php          # Listagem de tarefas
├── nova.php           # Cadastro de nova tarefa
├── editar.php         # Edição de tarefa existente
├── concluir.php       # Marca tarefa como concluída
├── excluir.php        # Exclui tarefa
├── banco.sql          # Script SQL para criação do banco
└── README.md          # Este arquivo
```

## Funcionalidades

- Autenticação de usuário com sessão PHP
- CRUD completo de tarefas (Criar, Ler, Atualizar, Excluir)
- Marcar tarefa como concluída
- Badges coloridos de status (Pendente / Concluída)
- Proteção por sessão em todas as páginas
- Prepared statements PDO em todas as queries
- Interface responsiva com Bootstrap 5
