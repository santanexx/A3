<?php
// O FRAMEWORK utilizado foi Bootstrap 5 — https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css
// Importado em layout.php (incluído nesta página via require_once)
require_once 'layout.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE usuario_id = ? ORDER BY criado_em DESC");
$stmt->execute([$_SESSION['usuario_id']]);
$tarefas = $stmt->fetchAll();
?>

<h2 class="mb-3">Minhas Tarefas</h2>

<a href="nova.php" class="btn btn-success mb-3">+ Nova Tarefa</a>

<?php if (empty($tarefas)): ?>
  <div class="alert alert-info">Nenhuma tarefa cadastrada.</div>
<?php else: ?>
  <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>Título</th>
        <th>Status</th>
        <th>Data de Criação</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($tarefas as $t): ?>
        <tr>
          <td><?= htmlspecialchars($t['titulo']) ?></td>
          <td>
            <?php if ($t['status'] === 'concluida'): ?>
              <span class="badge bg-success">Concluída</span>
            <?php else: ?>
              <span class="badge bg-warning text-dark">Pendente</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($t['criado_em']) ?></td>
          <td>
            <a href="editar.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
            <?php if ($t['status'] === 'pendente'): ?>
              <a href="concluir.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-success">Concluir</a>
            <?php endif; ?>
            <a href="excluir.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php require_once 'layout_footer.php'; ?>
