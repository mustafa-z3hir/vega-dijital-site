<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

if (($_SESSION['role'] ?? '') !== 'SUPER_ADMIN') {
    http_response_code(403);
    die('Bu sayfaya erişim yetkiniz yok.');
}

$tables = [];
$res = $conn->query("SHOW TABLE STATUS");
while ($row = $res->fetch_assoc()) {
    $tables[] = $row;
}

$pageTitle = 'Sistem Bilgisi';
require_once '../includes/admin_header.php';
?>
<div class="row g-4 mb-4">
  <div class="col-md-4"><div class="card-box blue"><h6>PHP Sürümü</h6><h4><?= htmlspecialchars(PHP_VERSION) ?></h4></div></div>
  <div class="col-md-4"><div class="card-box green"><h6>MySQL Sürümü</h6><h4><?= htmlspecialchars($conn->server_info) ?></h4></div></div>
  <div class="col-md-4"><div class="card-box orange"><h6>Sunucu Yazılımı</h6><h4><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? '-') ?></h4></div></div>
</div>

<h5>Veritabanı Tabloları</h5>
<table class="table table-bordered admin-table">
  <tr><th>Tablo</th><th>Satır Sayısı</th><th>Boyut</th></tr>
  <?php foreach ($tables as $t): ?>
  <tr>
    <td><?= htmlspecialchars($t['Name']) ?></td>
    <td><?= (int) $t['Rows'] ?></td>
    <td><?= round(((int) $t['Data_length'] + (int) $t['Index_length']) / 1024, 1) ?> KB</td>
  </tr>
  <?php endforeach; ?>
</table>
<?php require_once '../includes/admin_footer.php'; ?>
