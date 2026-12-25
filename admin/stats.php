<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$totalVisitors = $conn->query("SELECT COUNT(*) t FROM visitors")->fetch_assoc()['t'];
$totalPageViews = $conn->query("SELECT COUNT(*) t FROM page_views")->fetch_assoc()['t'];
$totalClicks = $conn->query("SELECT COUNT(*) t FROM clicks")->fetch_assoc()['t'];
$avgTime = $conn->query("SELECT ROUND(AVG(time_spent)) t FROM page_views")->fetch_assoc()['t'] ?? 0;

$topPages = $conn->query("
    SELECT page, COUNT(*) AS views
    FROM page_views
    GROUP BY page
    ORDER BY views DESC
    LIMIT 10
");

$pageTitle = 'İstatistikler';
require_once '../includes/admin_header.php';
?>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card-box blue"><h6>Ziyaretçi</h6><h2><?= $totalVisitors ?></h2></div></div>
  <div class="col-md-3"><div class="card-box green"><h6>Sayfa Görüntüleme</h6><h2><?= $totalPageViews ?></h2></div></div>
  <div class="col-md-3"><div class="card-box orange"><h6>Tıklama</h6><h2><?= $totalClicks ?></h2></div></div>
  <div class="col-md-3"><div class="card-box red"><h6>Ort. Süre (sn)</h6><h2><?= $avgTime ?></h2></div></div>
</div>

<h5>En Çok Görüntülenen Sayfalar</h5>
<table class="table table-bordered admin-table">
  <tr><th>Sayfa</th><th>Görüntülenme</th></tr>
  <?php while ($row = $topPages->fetch_assoc()): ?>
  <tr><td><?= htmlspecialchars($row['page']) ?></td><td><?= (int) $row['views'] ?></td></tr>
  <?php endwhile; ?>
</table>

<p class="text-muted">Daha detaylı grafikler için <a href="analytics.php">Analitik</a> sayfasına bakın.</p>

<?php require_once '../includes/admin_footer.php'; ?>
