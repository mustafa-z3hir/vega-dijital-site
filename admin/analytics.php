<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$byPage = $conn->query("
    SELECT page, COUNT(*) AS views, SUM(time_spent) AS total_time
    FROM page_views
    GROUP BY page
    ORDER BY views DESC
    LIMIT 20
");

$byDay = $conn->query("
    SELECT DATE(created_at) AS day, COUNT(*) AS views
    FROM page_views
    GROUP BY DATE(created_at)
    ORDER BY day DESC
    LIMIT 14
");

$pageTitle = 'Analitik';
require_once '../includes/admin_header.php';
?>
<div class="row g-4">
  <div class="col-md-6">
    <h5>Sayfa Bazlı Görüntülenme</h5>
    <table class="table table-bordered admin-table">
      <tr><th>Sayfa</th><th>Görüntülenme</th><th>Toplam Süre (sn)</th></tr>
      <?php while ($row = $byPage->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['page']) ?></td>
        <td><?= (int) $row['views'] ?></td>
        <td><?= (int) $row['total_time'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
  <div class="col-md-6">
    <h5>Son 14 Gün</h5>
    <table class="table table-bordered admin-table">
      <tr><th>Tarih</th><th>Görüntülenme</th></tr>
      <?php while ($row = $byDay->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['day']) ?></td>
        <td><?= (int) $row['views'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
<?php require_once '../includes/admin_footer.php'; ?>
