<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= BASE_URL ?>">
  <title><?= htmlspecialchars($titulo ?? 'Sistema') ?> — Mercado MK</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/app.css">
</head>
<body>

<?php
$usuario = sessaoUsuario();
$flash   = flashGet();
?>

<!-- SIDEBAR -->
<aside id="sidebar">
  <a class="sidebar-brand" href="<?= BASE_URL ?>/dashboard">
    <div class="brand-icon">🏪</div>
    <div class="brand-text">
      <strong>Mercado MK</strong>
      <span>Mbanza Kongo</span>
    </div>
  </a>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Principal</div>
    <a class="nav-link-item <?= str_contains($_SERVER['REQUEST_URI'],'dashboard') ? 'active' : '' ?>"
       href="<?= BASE_URL ?>/dashboard">
      <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
    </a>
    <a class="nav-link-item <?= str_contains($_SERVER['REQUEST_URI'],'/caixa') ? 'active' : '' ?>"
       href="<?= BASE_URL ?>/caixa">
      <i class="bi bi-cash-stack"></i><span>Caixa</span>
    </a>
    <div class="nav-section-label">Cadastro</div>
    <a class="nav-link-item <?= str_contains($_SERVER['REQUEST_URI'],'vendedores') ? 'active' : '' ?>"
       href="<?= BASE_URL ?>/vendedores">
      <i class="bi bi-people-fill"></i><span>Vendedores</span>
    </a>
    <a class="nav-link-item"
       href="<?= BASE_URL ?>/vendedores/novo">
      <i class="bi bi-person-plus-fill"></i><span>Novo Vendedor</span>
    </a>
    <div class="nav-section-label">Financeiro</div>
    <a class="nav-link-item <?= str_contains($_SERVER['REQUEST_URI'],'relatorios') ? 'active' : '' ?>"
       href="<?= BASE_URL ?>/relatorios">
      <i class="bi bi-bar-chart-fill"></i><span>Relatórios</span>
    </a>
    <a class="nav-link-item <?= str_contains($_SERVER['REQUEST_URI'],'dividas') ? 'active' : '' ?>"
       href="<?= BASE_URL ?>/dividas">
      <i class="bi bi-exclamation-triangle-fill"></i><span>Dívidas</span>
    </a>
    <?php if ($usuario['perfil'] === 'admin'): ?>
    <div class="nav-section-label">Sistema</div>
    <a class="nav-link-item <?= str_contains($_SERVER['REQUEST_URI'],'usuarios') ? 'active' : '' ?>"
       href="<?= BASE_URL ?>/usuarios">
      <i class="bi bi-shield-fill"></i><span>Usuários</span>
    </a>
    <?php endif; ?>
  </nav>
  <div class="sidebar-footer">
    <div class="user-chip">
      <div class="user-avatar"><?= strtoupper(substr($usuario['nome'],0,2)) ?></div>
      <div class="user-info">
        <strong><?= htmlspecialchars($usuario['nome']) ?></strong>
        <span><?= $usuario['perfil'] === 'admin' ? 'Administrador' : 'Operador' ?></span>
      </div>
    </div>
  </div>
</aside>

<!-- HEADER -->
<header id="header">
  <button class="header-toggle" id="sidebar-toggle" title="Menu">
    <i class="bi bi-list"></i>
  </button>
  <div class="page-breadcrumb">
    <h1><?= htmlspecialchars($titulo ?? '') ?></h1>
  </div>
  <div class="header-actions">
    <button class="header-btn" title="Imprimir" onclick="window.print()">
      <i class="bi bi-printer"></i>
    </button>
    <a href="<?= BASE_URL ?>/logout" class="header-btn" title="Sair">
      <i class="bi bi-box-arrow-right"></i>
    </a>
  </div>
</header>

<!-- MAIN -->
<main id="main">

  <?php if ($flash): ?>
  <div class="alert alert-<?= $flash['tipo'] === 'erro' ? 'danger' : 'success' ?> alert-dismissible fade show mb-4" role="alert">
    <?= htmlspecialchars($flash['mensagem']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <?php
  // Renderizar a view interna
  if (isset($view_content)) {
      renderView($view_content, $view_data ?? []);
  }
  ?>
</main>

<div id="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
