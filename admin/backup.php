<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

if (($_SESSION['role'] ?? '') !== 'SUPER_ADMIN') {
    http_response_code(403);
    die('Bu sayfaya erişim yetkiniz yok.');
}

$backupDir = __DIR__ . '/../backups';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run_backup'])) {
    $fileName = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $filePath = $backupDir . '/' . $fileName;
    $sql = "-- Vega Site yedeği - " . date('Y-m-d H:i:s') . "\n\n";

    $tablesRes = $conn->query("SHOW TABLES");
    while ($tr = $tablesRes->fetch_row()) {
        $table = $tr[0];
        $create = $conn->query("SHOW CREATE TABLE `$table`")->fetch_row();
        $sql .= "DROP TABLE IF EXISTS `$table`;\n" . $create[1] . ";\n\n";

        $rows = $conn->query("SELECT * FROM `$table`");
        while ($row = $rows->fetch_assoc()) {
            $cols = array_map(fn($v) => $conn->real_escape_string($v ?? ''), array_values($row));
            $sql .= "INSERT INTO `$table` VALUES ('" . implode("','", $cols) . "');\n";
        }
        $sql .= "\n";
    }

    file_put_contents($filePath, $sql);
    $message = "Yedek oluşturuldu: $fileName";
}

$files = array_values(array_filter(scandir($backupDir), fn($f) => str_ends_with($f, '.sql')));
rsort($files);

$pageTitle = 'Yedekleme';
require_once '../includes/admin_header.php';
?>
<?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>

<form method="POST" class="mb-4">
  <button class="btn btn-primary" type="submit" name="run_backup" value="1">Yeni Yedek Al</button>
</form>

<table class="table table-bordered admin-table">
  <tr><th>Dosya</th><th>Boyut</th><th></th></tr>
  <?php foreach ($files as $f): ?>
  <tr>
    <td><?= htmlspecialchars($f) ?></td>
    <td><?= round(filesize($backupDir . '/' . $f) / 1024, 1) ?> KB</td>
    <td><a class="btn btn-sm btn-outline-secondary" href="download_backup.php?file=<?= urlencode($f) ?>">İndir</a></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php require_once '../includes/admin_footer.php'; ?>
