<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$current = $conn->query("SELECT maintenance_mode, maintenance_message FROM settings WHERE id = 1 LIMIT 1")->fetch_assoc();
$currentMode = (int) ($current['maintenance_mode'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $value = isset($_POST['maintenance']) ? (int) $_POST['maintenance'] : $currentMode;
    $message = trim($_POST['message'] ?? ($current['maintenance_message'] ?? ''));

    $stmt = $conn->prepare("UPDATE settings SET maintenance_mode = ?, maintenance_message = ? WHERE id = 1");
    $stmt->bind_param('is', $value, $message);
    $stmt->execute();

    $action = $value ? 'MAINTENANCE_ON' : 'MAINTENANCE_OFF';
    $stmt = $conn->prepare("INSERT INTO maintenance_logs (admin_id, action, note) VALUES (?, ?, ?)");
    $adminId = (int) $_SESSION['admin_id'];
    $stmt->bind_param('iss', $adminId, $action, $message);
    $stmt->execute();

    header('Location: maintenance.php');
    exit;
}

$logs = $conn->query("
    SELECT maintenance_logs.*, admins.username
    FROM maintenance_logs
    LEFT JOIN admins ON admins.id = maintenance_logs.admin_id
    ORDER BY maintenance_logs.id DESC LIMIT 50
");

$pageTitle = 'Bakım Modu';
require_once '../includes/admin_header.php';
?>
<div class="card mb-4">
  <div class="card-body">
    <p>Mevcut durum:
      <span class="badge <?= $currentMode ? 'bg-danger' : 'bg-success' ?>">
        <?= $currentMode ? 'Bakım modu açık' : 'Bakım modu kapalı' ?>
      </span>
    </p>
    <form method="POST" class="row g-2">
      <div class="col-md-3">
        <select name="maintenance" class="form-select">
          <option value="0" <?= $currentMode === 0 ? 'selected' : '' ?>>Kapalı</option>
          <option value="1" <?= $currentMode === 1 ? 'selected' : '' ?>>Açık</option>
        </select>
      </div>
      <div class="col-md-7">
        <input type="text" name="message" class="form-control" placeholder="Bakım mesajı"
               value="<?= htmlspecialchars($current['maintenance_message'] ?? '') ?>">
      </div>
      <div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Kaydet</button></div>
    </form>
  </div>
</div>

<h5>Geçmiş</h5>
<table class="table table-bordered admin-table">
  <tr><th>Admin</th><th>İşlem</th><th>Not</th><th>Tarih</th></tr>
  <?php while ($row = $logs->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($row['username'] ?? '-') ?></td>
    <td><?= htmlspecialchars($row['action']) ?></td>
    <td><?= htmlspecialchars($row['note']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
  </tr>
  <?php endwhile; ?>
</table>
<?php require_once '../includes/admin_footer.php'; ?>
