<?php
require_once __DIR__.'/../app/config.php';
require_once __DIR__.'/../app/auth.php';
if(!is_logged()){
    header('Location: login.php'); exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Toko Sukses - Sistem</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg" style="background: linear-gradient(90deg,#0e4e94,#0a3c74);">
  <div class="container">
    <a class="navbar-brand text-white d-flex align-items-center" href="index.php">
      <img src="assets/logo.png" alt="Toko Sukses logo">
      <div>
        <div style="font-weight:700">Toko Sukses</div>
        <div style="font-size:12px;opacity:0.9">Sistem Manajemen Penjualan</div>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link text-white" href="index.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="pelanggan.php">Pelanggan</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="produk.php">Produk</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="transaksi.php">Transaksi</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="export_csv.php">Export</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container container-main">
