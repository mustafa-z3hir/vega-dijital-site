<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$result = $conn->query("
    SELECT admin_logs.*, admins.username
    FROM admin_logs
    LEFT JOIN admins ON admins.id = admin_logs.admin_id
    ORDER BY admin_logs.id DESC LIMIT 200
");

$pageTitle = 'Admin İşlem Logları';
require_once '../includes/admin_header.php';
?>
<table class="table table-bordered admin-table">
  <tr><th>Admin</th><th>İşlem</th><th>Tarih</th></tr>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($row['username'] ?? 'Bilinmiyor') ?></td>
    <td><?= htmlspecialchars($row['action']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
  </tr>
  <?php endwhile; ?>
</table>
<?php require_once '../includes/admin_footer.php'; ?>
