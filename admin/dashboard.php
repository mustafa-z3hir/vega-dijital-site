<?php

require_once '../includes/auth.php';
require_once '../includes/db.php';

$totalVisitors = $conn->query("SELECT COUNT(*) AS total FROM visitors")->fetch_assoc()['total'];

$totalPageViews = $conn->query("SELECT COUNT(*) AS total FROM page_views")->fetch_assoc()['total'];

$totalClicks = $conn->query("SELECT COUNT(*) AS total FROM clicks")->fetch_assoc()['total'];

$totalBans = $conn->query("
SELECT COUNT(*) AS total
FROM bans
WHERE banned_until > NOW()
")->fetch_assoc()['total'];
$topClicksRes = $conn->query("SELECT element_name, COUNT(*) AS cnt FROM clicks GROUP BY element_name ORDER BY cnt DESC LIMIT 10");

$recentLogins = $conn->query("SELECT admin_logs.*, admins.username FROM admin_logs LEFT JOIN admins ON admins.id = admin_logs.admin_id WHERE admin_logs.action LIKE 'Giriş%' ORDER BY admin_logs.id DESC LIMIT 10");

$pageTitle = 'Panel';
require_once '../includes/admin_header.php';
?>

<div class="row g-3">

    <div class="col-md-3">
        <div class="card-box blue">
            <h6>Toplam Ziyaretçi</h6>
            <h2><?= $totalVisitors ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box green">
            <h6>Sayfa Görüntüleme</h6>
            <h2><?= $totalPageViews ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box orange">
            <h6>Tıklamalar</h6>
            <h2><?= $totalClicks ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box red">
            <h6>Aktif Ban</h6>
            <h2><?= $totalBans ?></h2>
        </div>
    </div>

</div>

<div class="mt-5">

    <h4>Yönetim Menüsü</h4>

    <div class="list-group">

        <a href="visitors.php" class="list-group-item">Ziyaretçiler</a>
        <a href="stats.php" class="list-group-item">İstatistikler</a>
        <a href="analytics.php" class="list-group-item">Analitik</a>
        <a href="bans.php" class="list-group-item">Ban Yönetimi</a>
        <a href="forms.php" class="list-group-item">İletişim Formları</a>
        <a href="logs.php" class="list-group-item">Admin Logları</a>
        <a href="errors.php" class="list-group-item">Hata Kayıtları</a>
        <a href="maintenance.php" class="list-group-item">Bakım Modu</a>
        <a href="settings.php" class="list-group-item">Site Ayarları</a>

    </div>

</div>

<div class="mt-5">

    <h4>Top Tıklanan Butonlar</h4>
    <table class="table table-sm">
        <tr><th>Element</th><th>Say</th></tr>
        <?php while ($r = $topClicksRes->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($r['element_name'] ?: '-') ?></td>
            <td><?= htmlspecialchars($r['cnt']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h4 class="mt-4">Son Admin Girişleri</h4>
    <table class="table table-sm">
        <tr><th>Admin</th><th>Aksiyon</th><th>Tarih</th></tr>
        <?php while ($row = $recentLogins->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['username'] ?? 'Bilinmiyor') ?></td>
            <td><?= htmlspecialchars($row['action']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

<?php require_once '../includes/admin_footer.php'; ?>
