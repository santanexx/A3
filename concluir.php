<?php
require_once 'layout.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("UPDATE tarefas SET status='concluida' WHERE id=? AND usuario_id=?");
$stmt->execute([$id, $_SESSION['usuario_id']]);

header("Location: index.php");
exit;
