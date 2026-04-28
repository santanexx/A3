<?php
require_once 'layout.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $_SESSION['usuario_id']]);
$tarefa = $stmt->fetch();
if (!$tarefa) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao'] ?? '');
    $status    = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE tarefas SET titulo=?, descricao=?, status=? WHERE id=? AND usuario_id=?");
    $stmt->execute([$titulo, $descricao, $status, $id, $_SESSION['usuario_id']]);
    header("Location: index.php");
    exit;
}
?>

<h2 class="mb-3">Editar Tarefa</h2>

<form method="POST">
  <div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <input type="text" name="titulo" id="titulo" class="form-control" required value="<?= htmlspecialchars($tarefa['titulo']) ?>">
  </div>
  <div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <textarea name="descricao" id="descricao" class="form-control" rows="4"><?= htmlspecialchars($tarefa['descricao']) ?></textarea>
  </div>
  <div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" id="status" class="form-select">
      <option value="pendente"  <?= $tarefa['status'] === 'pendente'  ? 'selected' : '' ?>>Pendente</option>
      <option value="concluida" <?= $tarefa['status'] === 'concluida' ? 'selected' : '' ?>>Concluída</option>
    </select>
  </div>
  <button type="submit" class="btn btn-success">Salvar</button>
  <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once 'layout_footer.php'; ?>
