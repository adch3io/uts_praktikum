<?php
require_once __DIR__ . '/../config/database.php';
session_start();

if (!isset($_GET['token'])) {
    die('Token tidak ditemukan');
}
$token = $_GET['token'];
$msg = '';

$stmt = $conn->prepare('SELECT id FROM users WHERE reset_token = ?');
$stmt->execute([$token]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    die('Token tidak valid atau sudah digunakan');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    if ($password === '' || $password !== $confirm) {
        $msg = 'Password kosong atau konfirmasi tidak cocok';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET password = ?, reset_token = NULL WHERE id = ?');
        $stmt->execute([$hash, $row['id']]);
        echo '<div class="alert alert-success">Password berhasil direset. <a href="login.php">Login</a></div>';
        exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4 class="card-title">Reset Password</h4>
      <?php if($msg): ?><div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-2"><label class="form-label">Password Baru</label><input class="form-control" type="password" name="password" required></div>
        <div class="mb-2"><label class="form-label">Konfirmasi Password</label><input class="form-control" type="password" name="confirm" required></div>
        <button class="btn btn-primary w-100" type="submit">Simpan</button>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
