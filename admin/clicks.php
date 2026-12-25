<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$result = $conn->query("SELECT * FROM clicks ORDER BY id DESC LIMIT 200");

$pageTitle = 'Tıklamalar';
require_once '../includes/admin_header.php';
?>
<table class="table table-bordered admin-table">
  <tr><th>Element</th><th>Sayfa</th><th>Tarih</th></tr>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($row['element_name']) ?></td>
    <td><?= htmlspecialchars($row['page']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
  </tr>
  <?php endwhile; ?>
</table>
<?php require_once '../includes/admin_footer.php'; ?>
