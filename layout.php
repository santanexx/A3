<?php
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
