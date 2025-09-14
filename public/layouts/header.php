<?php
// public/layouts/header.php
// Deve ser incluído no topo de cada página
// espera $title definido antes do include
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Orçamento Pessoal') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoGXjeQF0giDn72qs6eGNiYbbVYUew+OrCXaRkfj" crossorigin="anonymous">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Meu Orçamento</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <?php if(\Auth::check()): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="budgets.php">Meses</a></li>
          <li class="nav-item"><a class="nav-link" href="entries.php">Lançamentos</a></li>
          <li class="nav-item"><a class="nav-link" href="reports.php">Relatórios</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Sair</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">Registrar</a></li>
        <?php endif ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container my-4">