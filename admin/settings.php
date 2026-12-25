<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

$stmt = $conn->query("SELECT * FROM settings WHERE id = 1 LIMIT 1");
$current = $stmt->fetch_assoc() ?: [];
$currentMode = (int) ($current['maintenance_mode'] ?? 0);

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteTitle = trim($_POST['site_title'] ?? '');
    $siteEmail = trim($_POST['site_email'] ?? '');
    $sitePhone = trim($_POST['site_phone'] ?? '');
    $maintenance = isset($_POST['maintenance']) ? (int) $_POST['maintenance'] : $currentMode;

    $stmt = $conn->prepare("
        UPDATE settings
        SET site_title = ?, site_email = ?, site_phone = ?, maintenance_mode = ?
        WHERE id = 1
    ");
    $stmt->bind_param('sssi', $siteTitle, $siteEmail, $sitePhone, $maintenance);
    $stmt->execute();

    $success = 'Ayarlar kaydedildi.';
    $current = $conn->query("SELECT * FROM settings WHERE id = 1 LIMIT 1")->fetch_assoc();
    $currentMode = (int) ($current['maintenance_mode'] ?? 0);
}

$pageTitle = 'Site Ayarları';
require_once '../includes/admin_header.php';
?>

<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<form method="POST" class="row g-3" style="max-width:600px;">
  <div class="col-12">
    <label class="form-label">Site Başlığı</label>
    <input class="form-control" name="site_title" value="<?= htmlspecialchars($current['site_title'] ?? '') ?>">
  </div>
  <div class="col-12">
    <label class="form-label">İletişim E-postası</label>
    <input class="form-control" name="site_email" value="<?= htmlspecialchars($current['site_email'] ?? '') ?>">
  </div>
  <div class="col-12">
    <label class="form-label">Telefon</label>
    <input class="form-control" name="site_phone" value="<?= htmlspecialchars($current['site_phone'] ?? '') ?>">
  </div>
  <div class="col-12">
    <label class="form-label">Bakım Modu</label>
    <p class="mb-1">Mevcut durum: <?= $currentMode === 1 ? 'Açık' : 'Kapalı' ?></p>
    <select name="maintenance" class="form-select" style="max-width:220px;">
      <option value="0" <?= $currentMode === 0 ? 'selected' : '' ?>>Kapalı</option>
      <option value="1" <?= $currentMode === 1 ? 'selected' : '' ?>>Açık</option>
    </select>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Kaydet</button>
  </div>
</form>

<?php require_once '../includes/admin_footer.php'; ?>
