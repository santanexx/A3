<?php
require_once 'layout.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao'] ?? '');
    $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao, usuario_id) VALUES (?, ?, ?)");
    $stmt->execute([$titulo, $descricao, $_SESSION['usuario_id']]);
    header("Location: index.php");
    exit;
}
?>

<h2 class="mb-3">Nova Tarefa</h2>

<form method="POST">
  <div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <input type="text" name="titulo" id="titulo" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <textarea name="descricao" id="descricao" class="form-control" rows="4"></textarea>
  </div>
  <button type="submit" class="btn btn-success">Salvar</button>
  <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once 'layout_footer.php'; ?>
