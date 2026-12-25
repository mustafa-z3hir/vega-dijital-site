<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'])) {
    $allowed = ['NEW', 'IN_PROGRESS', 'COMPLETED'];
    if (in_array($_POST['status'], $allowed, true)) {
        $stmt = $conn->prepare("UPDATE contact_forms SET status = ? WHERE id = ?");
        $id = (int) $_POST['id'];
        $stmt->bind_param('si', $_POST['status'], $id);
        $stmt->execute();
    }
    header('Location: forms.php');
    exit;
}

$result = $conn->query("SELECT * FROM contact_forms ORDER BY id DESC LIMIT 200");

$pageTitle = 'İletişim Formları';
require_once '../includes/admin_header.php';
?>
<div class="mb-3 d-flex gap-2">
  <a href="export_contacts.php" class="btn btn-sm btn-outline-secondary">CSV Dışa Aktar</a>
</div>
<table class="table table-bordered admin-table">
  <tr><th>Ad</th><th>E-posta</th><th>Telefon</th><th>Konu</th><th>Mesaj</th><th>Durum</th><th>Tarih</th></tr>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td><?= htmlspecialchars($row['subject']) ?></td>
    <td style="max-width:280px;"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
    <td>
      <form method="POST" class="d-flex gap-1">
        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
          <?php foreach (['NEW' => 'Yeni', 'IN_PROGRESS' => 'İşlemde', 'COMPLETED' => 'Tamamlandı'] as $val => $label): ?>
            <option value="<?= $val ?>" <?= $row['status'] === $val ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
  </tr>
  <?php endwhile; ?>
</table>
<?php require_once '../includes/admin_footer.php'; ?>
