<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$result = $conn->query("SELECT * FROM error_logs ORDER BY id DESC LIMIT 200");

$pageTitle = 'Hata Kayıtları';
require_once '../includes/admin_header.php';
?>
<table class="table table-bordered admin-table">
  <tr><th>Kod</th><th>Sayfa</th><th>IP</th><th>Tarih</th></tr>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><span class="badge bg-danger"><?= (int) $row['error_code'] ?></span></td>
    <td><?= htmlspecialchars($row['page']) ?></td>
    <td><?= htmlspecialchars($row['ip']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
  </tr>
  <?php endwhile; ?>
</table>
<?php require_once '../includes/admin_footer.php'; ?>
