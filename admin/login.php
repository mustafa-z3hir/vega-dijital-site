<?php
require_once '../includes/config.php';

$error = isset($_GET['error']);
$unauthorized = isset($_GET['unauthorized']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Giriş | Vega Dijital</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#09213d;min-height:100vh;display:flex;align-items:center;justify-content:center;font-family:Inter,system-ui,-apple-system,sans-serif;}
.login-card{max-width:380px;width:100%;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.12);backdrop-filter:blur(16px);border-radius:24px;padding:40px;color:#f2f7ff;}
.login-card h1{font-size:1.6rem;margin-bottom:1.5rem;text-align:center;}
.form-control{background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.18);color:#fff;}
.form-control:focus{background:rgba(255,255,255,0.12);color:#fff;box-shadow:none;border-color:#0dcaf0;}
.form-control::placeholder{color:#9bb2d3;}
.btn-cyan{background:#0dcaf0;color:#061228;font-weight:700;}
.btn-cyan:hover{background:#0bb4d6;color:#061228;}
</style>
</head>
<body>

<div class="login-card">
  <h1>Vega Admin Girişi</h1>

  <?php if ($error): ?>
  <div class="alert alert-danger py-2">Kullanıcı adı veya şifre hatalı.</div>
  <?php endif; ?>

  <?php if ($unauthorized): ?>
  <div class="alert alert-warning py-2">Yetkisiz erişim. Lütfen admin olarak giriş yapın.</div>
  <?php endif; ?>

  <form action="../api/login.php" method="POST">
    <div class="mb-3">
      <input class="form-control" name="username" placeholder="Kullanıcı Adı" required autofocus>
    </div>
    <div class="mb-3">
      <input class="form-control" type="password" name="password" placeholder="Şifre" required>
    </div>
    <button type="submit" class="btn btn-cyan w-100">Giriş Yap</button>
  </form>
</div>

</body>
</html>
