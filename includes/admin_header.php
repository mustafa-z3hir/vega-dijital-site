<?php
// Ortak admin panel header. Kullanım: $pageTitle degiskenini set edip bu dosyayi include edin.
$pageTitle = $pageTitle ?? 'Admin Panel';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?> | Vega Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
body{background:#f5f7fb;}
.admin-navbar{background:#09213d;}
.admin-navbar .navbar-brand,.admin-navbar .nav-link{color:#f2f7ff !important;}
.admin-navbar .nav-link.active{color:#0dcaf0 !important;font-weight:600;}
.card-box{border-radius:15px;padding:25px;color:#fff;}
.blue{background:#0d6efd;} .green{background:#198754;} .orange{background:#fd7e14;} .red{background:#dc3545;}
table.admin-table{background:#fff;}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg admin-navbar mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">Vega Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Panel</a></li>
        <li class="nav-item"><a class="nav-link" href="visitors.php">Ziyaretçiler</a></li>
        <li class="nav-item"><a class="nav-link" href="stats.php">İstatistikler</a></li>
        <li class="nav-item"><a class="nav-link" href="bans.php">Ban Yönetimi</a></li>
        <li class="nav-item"><a class="nav-link" href="forms.php">Formlar</a></li>
        <li class="nav-item"><a class="nav-link" href="logs.php">Loglar</a></li>
        <li class="nav-item"><a class="nav-link" href="errors.php">Hatalar</a></li>
        <li class="nav-item"><a class="nav-link" href="security.php">Güvenlik</a></li>
        <li class="nav-item"><a class="nav-link" href="maintenance.php">Bakım Modu</a></li>
        <li class="nav-item"><a class="nav-link" href="settings.php">Ayarlar</a></li>
        <?php if (($_SESSION['role'] ?? '') === 'SUPER_ADMIN'): ?>
        <li class="nav-item"><a class="nav-link" href="admins.php">Adminler</a></li>
        <li class="nav-item"><a class="nav-link" href="backup.php">Yedekleme</a></li>
        <li class="nav-item"><a class="nav-link" href="system.php">Sistem</a></li>
        <?php endif; ?>
      </ul>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Çıkış Yap</a>
    </div>
  </div>
</nav>
<div class="container pb-5">
<h3 class="mb-4"><?= htmlspecialchars($pageTitle) ?></h3>
