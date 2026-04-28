# Plano de Implementação — Sistema To-Do List em PHP

## Objetivo

Implementar um sistema completo de gerenciamento de tarefas (To-Do List) em PHP com autenticação de usuário, operações CRUD de tarefas e interface estilizada com Bootstrap 5. O sistema deve ser criado **do zero, em um único shot**, sem perguntas intermediárias.

---

## Stack e Dependências

- **Linguagem:** PHP 8.x
- **Banco de dados:** MySQL / MariaDB
- **Framework CSS:** Bootstrap 5 via CDN (`https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css`)
- **Autenticação de senha:** MD5 nativa do PHP

---

## Banco de Dados

**Nome do banco:** `tarefas`

### Tabela `usuarios`

```sql
CREATE DATABASE IF NOT EXISTS tarefas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE tarefas;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(100) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL
);

CREATE TABLE tarefas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  titulo VARCHAR(255) NOT NULL,
  descricao TEXT,
  status ENUM('pendente', 'concluida') NOT NULL DEFAULT 'pendente',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Usuário de teste
INSERT INTO usuarios (usuario, senha) VALUES ('admin', MD5('123456'));
```

> **Atenção:** o campo `criado_em` deve ser populado automaticamente pelo banco.

---

## Estrutura de Arquivos

```
/
├── conexao.php
├── login.php
├── logout.php
├── index.php
├── nova.php
├── editar.php
├── concluir.php
├── excluir.php
└── layout.php
```

---

## Implementação Arquivo por Arquivo

### 1. `conexao.php`

- Conectar ao MySQL usando **PDO** (não mysqli).
- Credenciais padrão: host `localhost`, banco `tarefas`, usuário `root`, senha `''` (vazia).
- Definir `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`.
- Exportar a variável `$pdo` para ser usada via `require`.

```php
<?php
$host = 'localhost';
$db   = 'tarefas';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die('Erro na conexão: ' . $e->getMessage());
}
```

---

### 2. `layout.php`

Arquivo de layout reutilizável. **Todas as outras páginas devem incluí-lo no topo** (antes de qualquer HTML) e fechar as tags no rodapé.

**Estrutura:**

```php
<?php
// layout.php
// FRAMEWORK: Bootstrap 5 — https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css
session_start();
require_once 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>To-Do List</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php if (isset($_SESSION['usuario_id'])): ?>
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <span class="navbar-brand">📋 To-Do List</span>
    <span class="text-white me-3">Olá, <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong></span>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
  </div>
</nav>
<?php endif; ?>
<div class="container">
```

O arquivo de layout **não fecha** as tags `</div></body></html>` — isso deve ser feito ao final de cada página que o inclui, ou criar um `layout_footer.php` separado com:

```php
</div><!-- /container -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

> **Alternativa aceita:** usar `ob_start()` / `ob_end_flush()` ou simplesmente duplicar o fechamento nas páginas. O importante é que o `<head>` com o CDN do Bootstrap e a navbar com `$_SESSION['usuario']` estejam presentes em todas as páginas autenticadas.

---

### 3. `login.php`

**Fluxo:**

1. Se `$_SERVER['REQUEST_METHOD'] === 'POST'`:
   - Capturar `$_POST['usuario']` e `$_POST['senha']`.
   - Comparar senha com `MD5($_POST['senha'])` usando prepared statement:
     ```php
     $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ? AND senha = ?");
     $stmt->execute([$usuario, md5($senha)]);
     $user = $stmt->fetch();
     ```
   - Se encontrar o usuário: `$_SESSION['usuario_id'] = $user['id']`, `$_SESSION['usuario'] = $user['usuario']`, redirecionar para `index.php`.
   - Se não encontrar: exibir alerta Bootstrap de erro na mesma página.
2. Exibir formulário HTML estilizado com Bootstrap:
   - Card centralizado na tela (`d-flex justify-content-center align-items-center`, `min-vh-100`).
   - Campos: `usuario` (text, required) e `senha` (password, required).
   - Botão submit com classe `btn btn-primary w-100`.
   - Mensagem de erro com `<div class="alert alert-danger">` quando houver erro.

> **Importante:** `login.php` é a única página que **não** exige sessão e **não** deve incluir o `layout.php` da navbar (pois o usuário ainda não está autenticado). Pode incluir apenas o `<head>` com Bootstrap.

---

### 4. `logout.php`

```php
<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: login.php");
exit;
```

---

### 5. `index.php`

**Fluxo:**

1. Incluir `layout.php` (que já faz `session_start()` e `require conexao.php`).
2. Verificar sessão logo no início: `if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }`.
3. Buscar tarefas do usuário logado:
   ```php
   $stmt = $pdo->prepare("SELECT * FROM tarefas WHERE usuario_id = ? ORDER BY criado_em DESC");
   $stmt->execute([$_SESSION['usuario_id']]);
   $tarefas = $stmt->fetchAll();
   ```
4. Exibir tabela Bootstrap estilizada com as colunas: **Título | Status | Data de Criação | Ações**.
5. Badge de status:
   - `concluida` → `<span class="badge bg-success">Concluída</span>`
   - `pendente` → `<span class="badge bg-warning text-dark">Pendente</span>`
6. Botões de ação por linha:
   - **Editar** → `<a href="editar.php?id=X" class="btn btn-sm btn-primary">Editar</a>`
   - **Concluir** → `<a href="concluir.php?id=X" class="btn btn-sm btn-success">Concluir</a>` (exibir apenas se status for `pendente`)
   - **Excluir** → `<a href="excluir.php?id=X" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</a>`
7. Botão acima da tabela: `<a href="nova.php" class="btn btn-success mb-3">+ Nova Tarefa</a>`.
8. Se não houver tarefas, exibir `<div class="alert alert-info">Nenhuma tarefa cadastrada.</div>`.

---

### 6. `nova.php`

**Fluxo:**

1. Incluir `layout.php` e verificar sessão.
2. Se `POST`:
   ```php
   $titulo   = trim($_POST['titulo']);
   $descricao = trim($_POST['descricao'] ?? '');
   $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao, usuario_id) VALUES (?, ?, ?)");
   $stmt->execute([$titulo, $descricao, $_SESSION['usuario_id']]);
   header("Location: index.php");
   exit;
   ```
   > **Atenção:** o enunciado original tem um bug no `execute` (passa 3 valores mas o SQL tem 2 `?`). A implementação correta deve usar 3 placeholders: `(titulo, descricao, usuario_id)` e executar com `[$titulo, $descricao, $_SESSION['usuario_id']]`.
3. Exibir formulário Bootstrap com:
   - Campo `titulo` (text, required, `form-control`).
   - Campo `descricao` (textarea, `form-control`, rows=4).
   - Botões: **Salvar** (`btn btn-success`) e **Cancelar** (link para `index.php`, `btn btn-secondary`).

---

### 7. `editar.php`

**Fluxo:**

1. Incluir `layout.php` e verificar sessão.
2. Capturar `$id = (int)$_GET['id']`.
3. Buscar tarefa garantindo que pertence ao usuário logado:
   ```php
   $stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?");
   $stmt->execute([$id, $_SESSION['usuario_id']]);
   $tarefa = $stmt->fetch();
   if (!$tarefa) { header("Location: index.php"); exit; }
   ```
4. Se `POST`:
   ```php
   $titulo    = trim($_POST['titulo']);
   $descricao = trim($_POST['descricao'] ?? '');
   $status    = $_POST['status'];
   $stmt = $pdo->prepare("UPDATE tarefas SET titulo=?, descricao=?, status=? WHERE id=? AND usuario_id=?");
   $stmt->execute([$titulo, $descricao, $status, $id, $_SESSION['usuario_id']]);
   header("Location: index.php");
   exit;
   ```
5. Exibir formulário pré-preenchido com `$tarefa['titulo']`, `$tarefa['descricao']` e `<select name="status">` com as opções `pendente` / `concluida`, com `selected` na opção atual:
   ```php
   <option value="pendente"   <?= $tarefa['status'] === 'pendente'  ? 'selected' : '' ?>>Pendente</option>
   <option value="concluida"  <?= $tarefa['status'] === 'concluida' ? 'selected' : '' ?>>Concluída</option>
   ```

---

### 8. `concluir.php`

```php
<?php
require_once 'layout.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("UPDATE tarefas SET status='concluida' WHERE id=? AND usuario_id=?");
$stmt->execute([$id, $_SESSION['usuario_id']]);

header("Location: index.php");
exit;
```

---

### 9. `excluir.php`

```php
<?php
require_once 'layout.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("DELETE FROM tarefas WHERE id=? AND usuario_id=?");
$stmt->execute([$id, $_SESSION['usuario_id']]);

header("Location: index.php");
exit;
```

---

## Regras de Segurança e Boas Práticas

- **Todas as queries** devem usar **prepared statements** com PDO.
- **Nunca** interpolar variáveis diretamente em SQL.
- Todo output HTML de dados do banco deve usar `htmlspecialchars()`.
- A verificação `usuario_id = ?` em `WHERE` deve estar presente em **todas** as queries de tarefas (evita que um usuário acesse tarefas de outro).
- O `session_start()` deve ser chamado **uma única vez** por requisição — o `layout.php` é responsável por isso; as outras páginas não devem chamar novamente.

---

## Critérios de Avaliação (referência)

| Item | Pts |
|---|---|
| `conexao.php` funcional com PDO | 2 |
| Login com MD5 + sessão correta | 4 |
| Logout destruindo sessão | 1 |
| Listagem protegida + badges de status | 7 |
| Inserção com prepared statement | 4 |
| Edição com formulário pré-preenchido | 5 |
| Concluir (UPDATE status) | 2 |
| Exclusão | 2 |
| Layout Bootstrap em todas as páginas | 3 |
| Repositório no GitHub (URL no README) | 1 |
| **Total** | **31** |

---

## Entrega no GitHub

1. Criar repositório público no GitHub com o nome `todo-list-php` (ou similar).
2. Fazer commit de todos os arquivos PHP.
3. Incluir um `README.md` com:
   - Instruções de instalação (criar banco, importar SQL, configurar `conexao.php`).
   - URL do repositório.
4. Colar a URL do repositório na entrega da avaliação.

---

## Checklist Final

- [ ] Banco criado com o script SQL acima
- [ ] `conexao.php` usando PDO
- [ ] `login.php` com MD5 e redirecionamento correto
- [ ] `logout.php` destruindo sessão e redirecionando
- [ ] `index.php` listando tarefas com badges coloridos e botões de ação
- [ ] `nova.php` inserindo com 3 parâmetros (titulo, descricao, usuario_id)
- [ ] `editar.php` com formulário pré-preenchido e select de status
- [ ] `concluir.php` fazendo UPDATE de status para 'concluida'
- [ ] `excluir.php` fazendo DELETE da tarefa
- [ ] `layout.php` incluído em todas as páginas autenticadas
- [ ] Bootstrap 5 aplicado em todos os componentes visuais
- [ ] Repositório no GitHub com URL colada na entrega
