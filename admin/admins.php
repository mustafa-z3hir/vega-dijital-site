<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

if (($_SESSION['role'] ?? '') !== 'SUPER_ADMIN') {
    http_response_code(403);
    die('Bu sayfaya erişim yetkiniz yok.');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'VIEWER';
    $allowedRoles = ['SUPER_ADMIN', 'ADMIN', 'EDITOR', 'VIEWER'];

    if ($username === '' || strlen($password) < 6 || !in_array($role, $allowedRoles, true)) {
        $error = 'Kullanıcı adı zorunlu, şifre en az 6 karakter olmalı.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO admins (username, password_hash, role) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $username, $hash, $role);
        if ($stmt->execute()) {
            $success = 'Admin oluşturuldu.';
        } else {
            $error = 'Bu kullanıcı adı zaten kayıtlı olabilir.';
        }
    }
}

if (isset($_GET['delete']) && ctype_digit($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id !== (int) $_SESSION['admin_id']) {
        $stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
    header('Location: admins.php');
    exit;
}

$admins = $conn->query("SELECT id, username, role, last_login, created_at FROM admins ORDER BY id ASC");

$pageTitle = 'Admin Kullanıcıları';
require_once '../includes/admin_header.php';
?>

<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<div class="card mb-4">
  <div class="card-body">
    <h5 class="card-title">Yeni Admin Ekle</h5>
    <form method="POST" class="row g-2">
      <div class="col-md-3"><input class="form-control" name="username" placeholder="Kullanıcı adı" required></div>
      <div class="col-md-3"><input class="form-control" type="password" name="password" placeholder="Şifre (min 6)" required></div>
      <div class="col-md-3">
        <select class="form-select" name="role">
          <option value="VIEWER">VIEWER</option>
          <option value="EDITOR">EDITOR</option>
          <option value="ADMIN">ADMIN</option>
          <option value="SUPER_ADMIN">SUPER_ADMIN</option>
        </select>
      </div>
      <div class="col-md-3"><button class="btn btn-primary w-100" type="submit" name="add_admin" value="1">Ekle</button></div>
    </form>
  </div>
</div>

<table class="table table-bordered admin-table">
  <tr><th>ID</th><th>Kullanıcı Adı</th><th>Rol</th><th>Son Giriş</th><th>Oluşturulma</th><th></th></tr>
  <?php while ($row = $admins->fetch_assoc()): ?>
  <tr>
    <td><?= (int) $row['id'] ?></td>
    <td><?= htmlspecialchars($row['username']) ?></td>
    <td><?= htmlspecialchars($row['role']) ?></td>
    <td><?= htmlspecialchars($row['last_login'] ?? '-') ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
    <td>
      <?php if ((int) $row['id'] !== (int) $_SESSION['admin_id']): ?>
      <a class="btn btn-sm btn-outline-danger" href="admins.php?delete=<?= (int) $row['id'] ?>" onclick="return confirm('Silinsin mi?')">Sil</a>
      <?php endif; ?>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php require_once '../includes/admin_footer.php'; ?>
