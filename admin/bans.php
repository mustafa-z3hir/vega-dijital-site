<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$result = $conn->query("
SELECT *
FROM bans
ORDER BY id DESC
");

$pageTitle = 'Ban Yönetimi';
require_once '../includes/admin_header.php';
?>

<table class="table table-bordered admin-table">

<tr>
    <th>IP</th>
    <th>Sebep</th>
    <th>Bitiş Tarihi</th>
    <th>İşlem</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?= htmlspecialchars($row['ip']) ?></td>

<td><?= htmlspecialchars($row['reason']) ?></td>

<td><?= htmlspecialchars($row['banned_until']) ?></td>

<td>
<form action="../api/unban.php" method="POST" class="d-inline">
<input type="hidden" name="ip" value="<?= htmlspecialchars($row['ip']) ?>">
<button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Ban kaldırılsın mı?')">Kaldır</button>
</form>
</td>

</tr>

<?php endwhile; ?>

</table>

<?php require_once '../includes/admin_footer.php'; ?>
