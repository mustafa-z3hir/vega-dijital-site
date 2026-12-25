<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$result = $conn->query("
SELECT *
FROM visitors
ORDER BY id DESC
LIMIT 100
");

$pageTitle = 'Ziyaretçiler';
require_once '../includes/admin_header.php';
?>

<table class="table table-bordered admin-table">
<tr>
    <th>IP</th>
    <th>OS</th>
    <th>Tarayıcı</th>
    <th>Cihaz</th>
    <th>Şehir</th>
    <th>İşlem</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['ip'] ?? '-') ?></td>
    <td><?= htmlspecialchars($row['os'] ?? '-') ?></td>
    <td><?= htmlspecialchars($row['browser'] ?? '-') ?></td>
    <td><?= htmlspecialchars($row['device'] ?? '-') ?></td>
    <td><?= htmlspecialchars($row['city'] ?? '-') ?></td>
    <td>
        <form action="../api/ban.php" method="POST" class="d-inline">
            <input type="hidden" name="ip" value="<?= htmlspecialchars($row['ip']) ?>">
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bu IP banlansın mı?')">Banla</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>

</table>

<?php require_once '../includes/admin_footer.php'; ?>
