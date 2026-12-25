<?php

require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/security.php';

$recentBans = $conn->query("SELECT * FROM bans ORDER BY id DESC LIMIT 10");
$recentErrors = $conn->query("SELECT * FROM error_logs WHERE error_code IN (403,429) ORDER BY id DESC LIMIT 10");

$pageTitle = 'Güvenlik';
require_once '../includes/admin_header.php';
?>

<div class="card mb-4">
  <div class="card-body">
    <h5 class="card-title">Engellenen User-Agent Anahtar Kelimeleri</h5>
    <p class="text-muted mb-2">includes/security.php içindeki isBlockedUserAgent() fonksiyonu bu listeyi kullanır.</p>
    <span class="badge bg-secondary me-1">curl</span>
    <span class="badge bg-secondary me-1">python</span>
    <span class="badge bg-secondary me-1">wget</span>
    <span class="badge bg-secondary me-1">scrapy</span>
    <span class="badge bg-secondary me-1">sqlmap</span>
  </div>
</div>

<h5>Son Banlar</h5>
<table class="table table-bordered admin-table mb-4">
<tr><th>IP</th><th>Sebep</th><th>Bitiş</th></tr>
<?php while($row = $recentBans->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['ip']) ?></td>
<td><?= htmlspecialchars($row['reason']) ?></td>
<td><?= htmlspecialchars($row['banned_until']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<h5>Son 403 / 429 Kayıtları</h5>
<table class="table table-bordered admin-table">
<tr><th>Kod</th><th>Sayfa</th><th>IP</th><th>Tarih</th></tr>
<?php while($row = $recentErrors->fetch_assoc()): ?>
<tr>
<td><?= (int) $row['error_code'] ?></td>
<td><?= htmlspecialchars($row['page']) ?></td>
<td><?= htmlspecialchars($row['ip']) ?></td>
<td><?= htmlspecialchars($row['created_at']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<?php require_once '../includes/admin_footer.php'; ?>