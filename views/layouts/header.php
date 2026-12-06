<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title><?= e(shop_name()) ?></title>
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark brand-bg sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= url('') ?>"><img src="images/logo.svg" alt="" width="32" height="32" class="me-2"><?= e(shop_name()) ?></a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= url('') ?>">Catalogue</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('', ['promo' => 1]) ?>">Promotions</a></li>
        <?php if (is_admin()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('admin') ?>">Back office</a></li>
        <?php endif ?>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <a class="btn btn-light btn-sm" href="<?= url('cart') ?>">Panier <span id="cart-count" class="badge text-bg-dark"><?= array_sum($_SESSION['cart'] ?? []) ?></span></a>
        <?php if (current_user()): ?>
          <a class="btn btn-outline-light btn-sm" href="<?= url('orders') ?>">Mes commandes</a>
          <form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?><button class="btn btn-outline-light btn-sm">Déconnexion</button></form>
        <?php else: ?>
          <a class="btn btn-outline-light btn-sm" href="<?= url('login') ?>">Connexion</a>
          <a class="btn btn-outline-light btn-sm" href="<?= url('register') ?>">Inscription</a>
        <?php endif ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4 flex-grow-1">
<?php if (isset($_SESSION['flash'])): [$msg, $type] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($type) ?>"><?= e($msg) ?></div>
<?php endif ?>
