# To-Do List — Python + FastAPI + PostgreSQL

Sistema completo de gerenciamento de tarefas (To-Do List) em Python com FastAPI, PostgreSQL, autenticação de usuário, operações CRUD e interface estilizada com Bootstrap 5.

## Stack

- **Python 3.10+**
- **FastAPI** + **Uvicorn**
- **PostgreSQL**
- **psycopg2** para acesso ao banco de dados
- **Jinja2** para templates HTML
- **Bootstrap 5** (via CDN)

## Instalação

### 1. Instalar dependências Python

```bash
pip install -r requirements.txt
```

### 2. Criar o banco de dados PostgreSQL

```bash
psql -U postgres -c "CREATE DATABASE tarefas;"
psql -U postgres -d tarefas -f banco_postgres.sql
```

Isso irá:
- Criar as tabelas `usuarios` e `tarefas`
- Inserir um usuário de teste: **admin** / **123456**

### 3. Configurar a conexão

Edite o arquivo `database.py` caso suas credenciais do PostgreSQL sejam diferentes:

```python
DB_CONFIG = {
    "host": "localhost",
    "dbname": "tarefas",
    "user": "postgres",
    "password": "",
    "port": 5432,
}
```

### 4. Iniciar o servidor

```bash
python main.py
```

Ou diretamente com Uvicorn:

```bash
uvicorn main:app --host 127.0.0.1 --port 8000 --reload
```

Acesse: [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)

### 5. Login de teste

- **Usuário:** admin
- **Senha:** 123456

## Estrutura de Arquivos

```
├── main.py                # App FastAPI com todas as rotas
├── database.py            # Conexão e helpers PostgreSQL (psycopg2)
├── requirements.txt       # Dependências Python
├── banco_postgres.sql     # Script SQL para criação do banco
├── templates/
│   ├── layout.html        # Template base Jinja2 (head + navbar)
│   ├── login.html         # Tela de login
│   ├── index.html         # Listagem de tarefas
│   ├── nova.html          # Cadastro de nova tarefa
│   └── editar.html        # Edição de tarefa existente
└── README.md              # Este arquivo
```

## Rotas

| Método | Rota | Descrição |
|--------|------|-----------|
| GET/POST | `/login` | Tela de login |
| GET | `/logout` | Logout (limpa sessão) |
| GET | `/` | Listagem de tarefas |
| GET/POST | `/nova` | Cadastro de nova tarefa |
| GET/POST | `/editar/{id}` | Edição de tarefa |
| GET | `/concluir/{id}` | Marca tarefa como concluída |
| GET | `/excluir/{id}` | Exclui tarefa |

## Funcionalidades

- Autenticação de usuário com sessão (SessionMiddleware)
- CRUD completo de tarefas (Criar, Ler, Atualizar, Excluir)
- Marcar tarefa como concluída
- Badges coloridos de status (Pendente / Concluída)
- Proteção por sessão em todas as rotas
- Queries parametrizadas (psycopg2) em todas as operações
- Interface responsiva com Bootstrap 5
