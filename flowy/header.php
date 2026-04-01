<?php
// header.php
// Inclui no topo de cada página protegida
require_once __DIR__ . '/session.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Sistema de Gestão</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >
</head>
<body>
  <!-- Navbar principal -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="/">FlowyDateBank</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <?php if (!empty($_SESSION['admin'])): ?>
            <li class="nav-item"><a class="nav-link" href="/Projeto-Flowy/flowy/usuarios/index.php">Usuarios</a></li>
            <li class="nav-item"><a class="nav-link" href="/Projeto-Flowy/flowy/admins/index.php">Admins</a></li>
            <li class="nav-item"><a class="nav-link" href="/Projeto-Flowy/flowy/logout.php">Sair</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <div class="container">
