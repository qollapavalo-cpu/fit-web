<?php
// components/header.php
require_once __DIR__ . '/../config/db.php';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Fit Web</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Custom -->
  <link rel="stylesheet" href="<?= $BASE_URL ?>/assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light py-3 navbar-glass mb-4">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?= $BASE_URL ?>/pages/index.php">
      <div class="brand-mark">♥</div>
      <div class="ms-2">
        <div class="fw-bold">Fit <span class="fw-semibold">Web</span></div>
        <small class="text-muted">Health · Insight</small>
      </div>
    </a>

    <div class="ms-auto d-flex align-items-center gap-2">
      <a href="<?= $BASE_URL ?>/pages/index.php" class="btn btn-sm btn-outline-secondary">Users</a>
      <a href="<?= $BASE_URL ?>/pages/add_user.php" class="btn btn-sm btn-primary">+ Tambah User</a>
    </div>
  </div>
</nav>

<main class="container">
