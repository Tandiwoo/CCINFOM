<?php /* Usage: set $title, then require this file. */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= h($title ?? 'Sari-Sari Store') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-success mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">Sari-Sari Store</a>
    <div class="navbar-nav">
      <a class="nav-link" href="<?= BASE_URL ?>/products/list.php">Products</a>
      <a class="nav-link" href="<?= BASE_URL ?>/suppliers/list.php">Suppliers</a>
      <a class="nav-link" href="<?= BASE_URL ?>/restock/list.php">Restock</a>
      <a class="nav-link" href="<?= BASE_URL ?>/sales/list.php">Sales</a>
      <a class="nav-link" href="<?= BASE_URL ?>/salesdetails/list.php">Sales Details</a>
      <a class="nav-link" href="<?= BASE_URL ?>/reports/index.php">Reports</a>
    </div>
  </div>
</nav>
<div class="container">
<?php if (!empty($_GET['msg'])): ?>
  <div class="alert alert-success"><?= h($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (!empty($_GET['err'])): ?>
  <div class="alert alert-danger"><?= h($_GET['err']) ?></div>
<?php endif; ?>
